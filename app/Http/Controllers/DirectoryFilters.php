<?php

namespace App\Http\Controllers;

use App\Support\Arabic;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class DirectoryFilters
{
    public static function results(Builder|HasMany $query, string $table, bool $portal = false): array
    {
        [$fields, $date, $dateLabel, $hint] = match ($table) {
            'orphans' => [['status', 'gender'], null, null, 'اسم اليتيم أو المنطقة'],
            'sponsors' => [['status'], null, null, 'اسم الكفيل'],
            'sponsorships' => [['status', 'type'], 'start_date', 'بدء الكفالة', 'اسم اليتيم أو الكفيل'],
            'needs' => [['status', 'type', 'priority'], 'reported_at', 'التبليغ', 'اسم اليتيم أو وصف الاحتياج'],
            'aids' => [['type'], 'aid_date', 'المساعدة', 'اسم اليتيم أو الكفيل'],
        };
        $rules = [
            'q' => $portal ? ['nullable', 'string', 'regex:/^(OR-)?[0-9]{1,18}$/iD'] : ['nullable', 'string', 'max:80'],
            'page' => ['sometimes', 'integer', 'between:1,1000000'],
        ];
        $options = [];
        foreach ($fields as $field) {
            $options[$field] = config('sanad.'.rtrim($table, 's').'_'.$field);
            $rules[$field] = ['bail', 'nullable', 'string', Rule::in(array_keys($options[$field]))];
        }
        if ($date) {
            $rules['from'] = ['bail', 'nullable', 'string', 'date_format:Y-m-d'];
            $rules['to'] = ['bail', 'nullable', 'string', 'date_format:Y-m-d'];
            if (is_string(request()->query('from')) && request()->filled('from')) {
                $rules['to'][] = 'after_or_equal:from';
            }
        }
        $validator = Validator::make(request()->query(), $rules);
        if ($validator->fails()) {
            throw ValidationException::withMessages([
                'filters' => $portal ? 'راجع رمز اليتيم والفلاتر وترتيب التاريخين.' : 'راجع الفلاتر وترتيب التاريخين وطول البحث (٨٠ حرفًا كحد أقصى).',
            ])->redirectTo(request()->url());
        }
        $filters = $validator->validated();
        unset($filters['page']);
        foreach ($fields as $field) {
            if (isset($filters[$field])) {
                $query->where($field, $filters[$field]);
            }
        }
        foreach (['from' => '>=', 'to' => '<='] as $key => $operator) {
            if ($date && isset($filters[$key])) {
                $query->where($date, $operator, $filters[$key]);
            }
        }

        if ($portal) {
            $hint = 'رمز اليتيم (OR- متبوعًا بالرقم)';
        }
        if (isset($filters['q'])) {
            if ($portal) {
                $id = preg_replace('/^OR-/i', '', $filters['q']);
                $query->where($table === 'orphans' ? 'id' : 'orphan_id', $id);
            } else {
                self::search($query, $table, $filters['q']);
            }
        }
        $rows = $query->orderByDesc('id')->paginate(15)->appends($filters);

        $filtered = (bool) array_filter($filters, 'is_string');

        return [$rows, compact('options', 'filters', 'hint', 'dateLabel', 'filtered')];
    }

    private static function search(Builder $query, string $table, string $term): void
    {
        $pattern = Arabic::pattern($term);
        $like = fn ($builder, string $column, string $boolean = 'and') => $builder
            ->whereRaw(Arabic::foldColumn($column)." LIKE ? ESCAPE '!'", [$pattern], $boolean);
        $name = fn ($user) => $like($user, 'name');
        $query->where(function ($group) use ($table, $name, $like) {
            if ($table === 'orphans') {
                $like($group, 'full_name');
                $like($group, 'area', 'or');
            } elseif ($table === 'sponsors') {
                $group->whereHas('user', $name);
            } else {
                $group->whereHas('orphan', fn ($child) => $like($child, 'full_name'));
                match ($table) {
                    'needs' => $like($group, 'description', 'or'),
                    'sponsorships' => $group->orWhereHas('sponsor.user', $name),
                    'aids' => $group->orWhereHas('sponsorship.sponsor.user', $name),
                };
            }
        });
    }
}
