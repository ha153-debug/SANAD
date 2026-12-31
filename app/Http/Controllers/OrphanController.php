<?php

namespace App\Http\Controllers;

use App\Models\Orphan;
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
        $data = $request->validate([
            'full_name' => 'required|string|max:255',
            'birth_date' => 'required|date_format:Y-m-d|before_or_equal:today',
            'gender' => 'required|in:male,female',
            'guardian_name' => 'required|string|max:255',
            'guardian_phone' => 'required|regex:/^[+]?[0-9]{7,20}$/',
            'area' => 'required|string|max:255',
            'status' => 'required|in:active,inactive',
        ], [], ['full_name' => 'الاسم الكامل', 'birth_date' => 'تاريخ الميلاد', 'gender' => 'الجنس', 'guardian_name' => 'ولي الأمر', 'guardian_phone' => 'هاتف ولي الأمر', 'area' => 'المنطقة', 'status' => 'الحالة']);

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
