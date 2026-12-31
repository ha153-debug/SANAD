<?php

namespace App\Http\Controllers;

use App\Models\Aid;
use App\Models\Need;
use App\Models\Orphan;
use App\Models\Sponsor;
use App\Models\Sponsorship;
use App\Support\ReportTable;
use App\Support\Xlsx;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    private const PRINT_LIMIT = 500;

    private const STATUSES = ['active' => 'نشط أو مفتوح', 'completed' => 'مكتمل', 'paused' => 'متوقف أو غير نشط'];

    public function index(Request $request)
    {
        [$queries] = $this->filtered($request);
        $reports = $totals = [];
        foreach ($queries as $name => $query) {
            $totals[$name] = ReportTable::totals($name, $query);
            $reports[$name] = $query->orderByDesc('id')->paginate(15, ['*'], $name.'_page')->withQueryString();
        }

        return view('reports', compact('reports', 'totals') + ['statuses' => self::STATUSES]);
    }

    /** Every matching record on one page, to print or save as PDF from the browser. */
    public function print(Request $request)
    {
        [$queries, $filters] = $this->filtered($request);
        $tables = [];
        foreach ($queries as $name => $query) {
            $tables[] = [
                'title' => ReportTable::TITLES[$name],
                'columns' => ReportTable::columns($name),
                'count' => (clone $query)->count(),
                'totals' => ReportTable::totals($name, $query),
                'rows' => $query->orderByDesc('id')->limit(self::PRINT_LIMIT)->get()->map(fn ($row) => ReportTable::row($name, $row)),
            ];
        }
        $summary = array_filter([
            'الحالة' => self::STATUSES[$filters['report_status'] ?? ''] ?? null,
            'من تاريخ الإدخال' => $filters['from_date'] ?? null,
            'إلى تاريخ الإدخال' => $filters['to_date'] ?? null,
        ]);

        return view('report-print', compact('tables', 'summary') + ['limit' => self::PRINT_LIMIT]);
    }

    /** Excel workbook with one sheet for each report. */
    public function export(Request $request)
    {
        [$queries] = $this->filtered($request);
        $sheets = [];
        foreach ($queries as $name => $query) {
            $sheets[] = [
                'name' => ReportTable::TITLES[$name],
                'columns' => ReportTable::columns($name),
                'totals' => ReportTable::totals($name, $query),
                'rows' => $query->lazyByIdDesc(200)->map(fn ($row) => ReportTable::row($name, $row)),
            ];
        }

        return response(Xlsx::build($sheets), 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="sanad-report-'.today()->toDateString().'.xlsx"',
        ]);
    }

    /** Validated filters and one query for each requested report. */
    private function filtered(Request $request): array
    {
        $queries = [
            'orphans' => Orphan::query(),
            'sponsors' => Sponsor::with('user'),
            'sponsorships' => Sponsorship::with(['sponsor.user', 'orphan:id,full_name']),
            'needs' => Need::with('orphan:id,full_name'),
            'aids' => Aid::with(['orphan:id,full_name', 'need', 'sponsorship.sponsor.user']),
        ];
        $filters = $request->validate([
            'report_type' => 'bail|nullable|string|in:orphans,sponsors,sponsorships,needs,aids',
            'report_status' => 'bail|nullable|string|in:active,completed,paused',
            'from_date' => 'bail|nullable|string|date_format:Y-m-d',
            'to_date' => 'bail|nullable|string|date_format:Y-m-d'.($request->filled('from_date') ? '|after_or_equal:from_date' : ''),
        ], ['to_date.after_or_equal' => 'يجب ألا يسبق تاريخ النهاية تاريخ البداية.'], ['from_date' => 'من تاريخ', 'to_date' => 'إلى تاريخ']);
        $statuses = ['active' => ['active', 'pending', 'open', 'in_progress'], 'completed' => ['completed'], 'paused' => ['paused', 'inactive']];
        if ($request->filled('report_type')) {
            $queries = array_intersect_key($queries, [$filters['report_type'] => true]);
        }
        foreach ($queries as $name => $query) {
            if ($request->filled('report_status') && $name !== 'aids') {
                $query->whereIn('status', $statuses[$filters['report_status']]);
            }
            if ($request->filled('from_date')) {
                $query->whereDate('created_at', '>=', $filters['from_date']);
            }
            if ($request->filled('to_date')) {
                $query->whereDate('created_at', '<=', $filters['to_date']);
            }
        }

        return [$queries, $filters];
    }
}
