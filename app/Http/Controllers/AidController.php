<?php

namespace App\Http\Controllers;

use App\Models\Aid;
use App\Models\Need;
use App\Models\Orphan;
use App\Models\Sponsorship;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AidController extends Controller
{
    public function index()
    {
        [$aids, $search] = DirectoryFilters::results(Aid::with(['orphan', 'need', 'sponsorship.sponsor.user']), 'aids');

        return view('aids', compact('aids', 'search'));
    }

    public function create()
    {
        return $this->form(new Aid);
    }

    public function edit(Aid $aid)
    {
        return $this->form($aid);
    }

    private function form(Aid $aid)
    {
        return view('aid-form', [
            'aid' => $aid,
            'orphans' => Orphan::orderBy('full_name')->get(),

            'needs' => Need::with('orphan')->get(), 'sponsorships' => Sponsorship::with('orphan', 'sponsor.user')->get(),
        ]);
    }

    public function show(Aid $aid)
    {
        return view('aid-show', compact('aid'));
    }

    public function store(Request $request)
    {
        return $this->save($request, new Aid);
    }

    public function update(Request $request, Aid $aid)
    {
        return $this->save($request, $aid);
    }

    private function save(Request $request, Aid $aid)
    {
        // Validate existing links too when a partial update omits them.
        $request->mergeIfMissing(['sponsorship_id' => $aid->sponsorship_id, 'need_id' => $aid->need_id]);
        $data = $request->validate([
            'orphan_id' => 'bail|required|integer|min:1|exists:orphans,id',
            'sponsorship_id' => ['bail', 'nullable', 'integer', 'min:1', Rule::exists('sponsorships', 'id')->where('orphan_id', (int) $request->input('orphan_id'))],
            'need_id' => ['bail', 'nullable', 'integer', 'min:1', Rule::exists('needs', 'id')->where('orphan_id', (int) $request->input('orphan_id'))],
            'type' => 'required|in:cash,in_kind,education,health,food,clothing,other',
            'value' => 'nullable|required_if:type,cash|numeric|decimal:0,2|min:0.01|max:99999999.99',
            'aid_date' => 'required|date_format:Y-m-d|before_or_equal:today',
            'notes' => 'nullable|string|max:3000',
        ], [], ['orphan_id' => 'اليتيم', 'sponsorship_id' => 'الكفالة', 'need_id' => 'الاحتياج', 'type' => 'النوع', 'value' => 'القيمة', 'aid_date' => 'تاريخ المساعدة', 'notes' => 'ملاحظات']);

        $aid->fill($data)->save();

        return to_route('aids.index')->with('success', 'تم الحفظ بنجاح');
    }

    public function destroy(Aid $aid)
    {

        $aid->delete();

        return to_route('aids.index')->with('success', 'تم الحذف بنجاح');
    }
}
