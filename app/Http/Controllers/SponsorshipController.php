<?php

namespace App\Http\Controllers;

use App\Models\Orphan;
use App\Models\Sponsor;
use App\Models\Sponsorship;
use Illuminate\Http\Request;

class SponsorshipController extends Controller
{
    public function index()
    {
        [$sponsorships, $search] = DirectoryFilters::results(Sponsorship::with(['orphan', 'sponsor.user']), 'sponsorships');

        return view('sponsorships', compact('sponsorships', 'search'));
    }

    public function create()
    {
        return $this->form(new Sponsorship);
    }

    public function edit(Sponsorship $sponsorship)
    {
        return $this->form($sponsorship);
    }

    private function form(Sponsorship $sponsorship)
    {
        return view('sponsorship-form', [
            'sponsorship' => $sponsorship,
            'orphans' => Orphan::orderBy('full_name')->get(),
            'sponsors' => Sponsor::with('user')->get(),

        ]);
    }

    public function show(Sponsorship $sponsorship)
    {
        return view('sponsorship-show', compact('sponsorship'));
    }

    public function store(Request $request)
    {
        return $this->save($request, new Sponsorship);
    }

    public function update(Request $request, Sponsorship $sponsorship)
    {
        return $this->save($request, $sponsorship);
    }

    private function save(Request $request, Sponsorship $sponsorship)
    {
        $data = $request->validate([
            'orphan_id' => 'bail|required|integer|min:1|exists:orphans,id',
            'sponsor_id' => 'bail|required|integer|min:1|exists:sponsors,id',
            'type' => 'required|in:monthly,one_time',
            'amount' => 'required|numeric|decimal:0,2|min:0.01|max:99999999.99',
            'start_date' => 'required|date_format:Y-m-d',
            'end_date' => 'nullable|date_format:Y-m-d|after_or_equal:start_date',
            'status' => 'required|in:active,paused,completed',
        ], [], ['orphan_id' => 'اليتيم', 'sponsor_id' => 'الكفيل', 'type' => 'النوع', 'amount' => 'المبلغ', 'start_date' => 'تاريخ البدء', 'end_date' => 'تاريخ الانتهاء', 'status' => 'الحالة']);
        if ($sponsorship->exists && ($sponsorship->orphan_id != $data['orphan_id'] || $sponsorship->sponsor_id != $data['sponsor_id']) && $sponsorship->aids()->exists()) {
            return back()->withErrors(['orphan_id' => 'لا يمكن تغيير أطراف سجل مرتبط بمساعدات.'])->withInput($data);
        }
        $sponsorship->fill($data)->save();

        return to_route('sponsorships.index')->with('success', 'تم الحفظ بنجاح');
    }

    public function destroy(Sponsorship $sponsorship)
    {
        if ($sponsorship->aids()->exists()) {
            return to_route('sponsorships.index')->withErrors(['delete' => 'تعذّر الحذف لوجود سجلات مرتبطة.']);
        }
        $sponsorship->delete();

        return to_route('sponsorships.index')->with('success', 'تم الحذف بنجاح');
    }
}
