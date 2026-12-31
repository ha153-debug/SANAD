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
        return view('sponsor-portal-orphan-show', ['child' => $this->children()->findOrFail($id, ['id', 'gender', 'birth_date'])]);
    }
}
