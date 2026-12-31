<?php

namespace App\Http\Controllers;

use App\Models\Aid;
use App\Models\Need;
use App\Models\Orphan;
use App\Models\Sponsor;
use App\Models\Sponsorship;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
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
        $reports = [];
        foreach ($queries as $name => $query) {
            if ($request->filled('report_type') && $filters['report_type'] !== $name) {
                continue;
            }
            if ($request->filled('report_status') && $name !== 'aids') {
                $query->whereIn('status', $statuses[$filters['report_status']]);
            }
            if ($request->filled('from_date')) {
                $query->whereDate('created_at', '>=', $filters['from_date']);
            }
            if ($request->filled('to_date')) {
                $query->whereDate('created_at', '<=', $filters['to_date']);
            }
            $reports[$name] = $query->orderByDesc('id')->paginate(15, ['*'], $name.'_page')->withQueryString();
        }

        return view('reports', compact('reports'));
    }
}
