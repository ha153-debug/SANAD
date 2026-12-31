<?php

namespace App\Http\Controllers;

use App\Models\Orphan;
use App\Support\Arabic;
use Illuminate\Http\Request;

class OrphanController extends Controller
{
    public function index()
    {
        [$orphans, $search] = DirectoryFilters::results(Orphan::query(), 'orphans');

        return view('orphans', compact('orphans', 'search'));
    }

    public function create()
    {
        return $this->form(new Orphan);
    }

    public function edit(Orphan $orphan)
    {
        return $this->form($orphan);
    }

    private function form(Orphan $orphan)
    {
        return view('orphan-form', [
            'orphan' => $orphan,

        ]);
    }

    public function show(Orphan $orphan)
    {
        $orphan->load([
            'sponsorships' => fn ($query) => $query->with('sponsor.user')->latest('id'),
            'needs' => fn ($query) => $query->latest('id'),
            'aids' => fn ($query) => $query->latest('id'),
        ]);

        return view('orphan-show', compact('orphan'));
    }

    public function store(Request $request)
    {
        return $this->save($request, new Orphan);
    }

    public function update(Request $request, Orphan $orphan)
    {
        return $this->save($request, $orphan);
    }

    private function save(Request $request, Orphan $orphan)
    {
        $request->merge(['guardian_phone' => Arabic::digits($request->input('guardian_phone'))]);
        $birth = ['required', 'date_format:Y-m-d', 'before_or_equal:today'];
        // The age limit applies to new files and changed dates, so older files stay editable.
        if ($request->input('birth_date') !== $orphan->birth_date) {
            $birth[] = 'after:'.today()->subYears(config('sanad.max_age'))->toDateString();
        }
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:255', 'regex:/\pL/u'],
            'birth_date' => $birth,
            'gender' => 'required|in:male,female',
            'guardian_name' => ['required', 'string', 'max:255', 'regex:/\pL/u'],
            'guardian_phone' => 'required|regex:/^[+]?[0-9]{7,20}$/',
            'area' => 'required|string|max:255',
            'status' => 'required|in:active,inactive',
        ], [
            'full_name.regex' => 'يجب أن يحتوي الاسم على حروف.',
            'guardian_name.regex' => 'يجب أن يحتوي اسم ولي الأمر على حروف.',
            'birth_date.after' => 'يجب أن يكون عمر اليتيم أقل من '.Arabic::years(config('sanad.max_age')).'.',
        ], ['full_name' => 'الاسم الكامل', 'birth_date' => 'تاريخ الميلاد', 'gender' => 'الجنس', 'guardian_name' => 'ولي الأمر', 'guardian_phone' => 'هاتف ولي الأمر', 'area' => 'المنطقة', 'status' => 'الحالة']);

        $orphan->fill($data)->save();

        return to_route('orphans.index')->with('success', 'تم الحفظ بنجاح');
    }

    public function destroy(Orphan $orphan)
    {
        if ($orphan->sponsorships()->exists() || $orphan->needs()->exists() || $orphan->aids()->exists()) {
            return to_route('orphans.index')->withErrors(['delete' => 'تعذّر الحذف لوجود سجلات مرتبطة.']);
        }
        $orphan->delete();

        return to_route('orphans.index')->with('success', 'تم الحذف بنجاح');
    }
}
