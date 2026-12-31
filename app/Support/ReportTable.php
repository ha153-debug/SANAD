<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

/** The columns and totals of each report, shared by the printed page and the Excel file. */
class ReportTable
{
    public const TITLES = ['orphans' => 'الأيتام', 'sponsors' => 'الكفلاء', 'sponsorships' => 'الكفالات', 'needs' => 'الاحتياجات', 'aids' => 'المساعدات'];

    /** Heading => cell type. */
    public static function columns(string $report): array
    {
        return ['الرقم' => 'number'] + match ($report) {
            'orphans' => ['الاسم الكامل' => 'text', 'تاريخ الميلاد' => 'date', 'الجنس' => 'text', 'المنطقة' => 'text', 'الحالة' => 'text'],
            'sponsors' => ['الاسم' => 'text', 'البريد الإلكتروني' => 'text', 'الهاتف' => 'text', 'الحالة' => 'text'],
            'sponsorships' => ['اليتيم' => 'text', 'الكفيل' => 'text', 'النوع' => 'text', self::amount('المبلغ') => 'money', 'تاريخ البدء' => 'date', 'تاريخ الانتهاء' => 'date', 'الحالة' => 'text'],
            'needs' => ['اليتيم' => 'text', 'النوع' => 'text', 'الأولوية' => 'text', 'الحالة' => 'text', 'تاريخ التبليغ' => 'date'],
            'aids' => ['اليتيم' => 'text', 'الكفالة' => 'text', 'الاحتياج' => 'text', 'النوع' => 'text', self::amount('القيمة') => 'money', 'تاريخ المساعدة' => 'date'],
        };
    }

    public static function row(string $report, $row): array
    {
        $label = fn (string $field) => config('sanad.'.rtrim($report, 's').'_'.$field)[$row->$field] ?? $row->$field;

        return [$row->id, ...match ($report) {
            'orphans' => [$row->full_name, $row->birth_date, $label('gender'), $row->area, $label('status')],
            'sponsors' => [$row->user?->name, $row->user?->email, $row->phone, $label('status')],
            'sponsorships' => [$row->orphan?->full_name, $row->sponsor?->user?->name, $label('type'), $row->amount, $row->start_date, $row->end_date, $label('status')],
            'needs' => [$row->orphan?->full_name, $label('type'), $label('priority'), $label('status'), $row->reported_at],
            'aids' => [
                $row->orphan?->full_name,
                $row->sponsorship ? $row->sponsorship->sponsor->user->name.' · #'.$row->sponsorship_id : null,
                $row->need ? (config('sanad.need_type')[$row->need->type] ?? 'احتياج').' · '.Str::limit($row->need->description, 60) : null,
                $label('type'), $row->value, $row->aid_date,
            ],
        }];
    }

    /** Totals over every matching record, not only the page on screen. */
    public static function totals(string $report, Builder $query): array
    {
        $sum = fn (string $column, ?string $type = null) => (float) (clone $query)->when($type, fn ($rows) => $rows->where('type', $type))->sum($column);

        return match ($report) {
            // A monthly amount repeats, so it is not added to one-time amounts.
            'sponsorships' => ['مجموع المبالغ الشهرية' => $sum('amount', 'monthly'), 'مجموع مبالغ المرة الواحدة' => $sum('amount', 'one_time')],
            'aids' => ['مجموع قيمة المساعدات' => $sum('value')],
            default => [],
        };
    }

    private static function amount(string $name): string
    {
        return $name.' ('.config('sanad.currency').')';
    }
}
