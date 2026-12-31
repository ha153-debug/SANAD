<?php

namespace App\Http\Controllers;

use App\Models\Aid;
use App\Models\Need;
use App\Models\Orphan;

class PortalController extends Controller
{
    private function contracts()
    {
        return auth()->user()->sponsor->sponsorships()->active();
    }

    private function children()
    {
        return Orphan::whereIn('id', $this->contracts()->select('orphan_id'));
    }

    public function index(string $page)
    {
        $queries = [
            'orphans' => $this->children()->select('id', 'gender', 'status'),
            'sponsorships' => $this->contracts()->select('orphan_id', 'type', 'amount', 'start_date', 'end_date', 'status'),
            'needs' => Need::select('orphan_id', 'type', 'priority', 'status', 'reported_at')->whereIn('orphan_id', $this->contracts()->select('orphan_id')),
            'aids' => Aid::select('orphan_id', 'type', 'value', 'aid_date')
                ->whereHas('sponsorship', fn ($query) => $query->whereColumn('sponsorships.orphan_id', 'aids.orphan_id'))
                ->whereIn('sponsorship_id', $this->contracts()->select('id'))
                ->whereIn('orphan_id', $this->contracts()->select('orphan_id')),
        ];
        if ($page === 'dashboard') {
            $counts = [];
            foreach ($queries as $key => $query) {
                $counts[$key] = $query->count();
            }

            return view('sponsor-portal-dashboard', compact('counts'));
        }

        [$rows, $search] = DirectoryFilters::results($queries[$page], $page, true);

        return view('sponsor-portal-'.$page, compact('rows', 'search'));
    }

    public function show(string $id)
    {
        $child = $this->children()->findOrFail($id, ['id', 'gender', 'birth_date']);

        // Free text (need descriptions, aid notes) is never selected here: it may identify the child.
        return view('sponsor-portal-orphan-show', [
            'child' => $child,
            'sponsorships' => $this->contracts()->where('orphan_id', $child->id)->latest('id')->get(['type', 'amount', 'start_date', 'end_date']),
            'needs' => Need::where('orphan_id', $child->id)->latest('id')->get(['type', 'priority', 'status', 'reported_at']),
            'aids' => Aid::where('orphan_id', $child->id)
                ->whereIn('sponsorship_id', $this->contracts()->where('orphan_id', $child->id)->select('id'))
                ->latest('id')->get(['type', 'value', 'aid_date']),
        ]);
    }
}
