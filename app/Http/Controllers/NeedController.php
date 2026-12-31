<?php

namespace App\Http\Controllers;

use App\Models\Need;
use App\Models\Orphan;
use Illuminate\Http\Request;

class NeedController extends Controller
{
    public function index()
    {
        [$needs, $search] = DirectoryFilters::results(Need::with(['orphan']), 'needs');

        return view('needs', compact('needs', 'search'));
    }

    public function create()
    {
        return $this->form(new Need);
    }

    public function edit(Need $need)
    {
        return $this->form($need);
    }

    private function form(Need $need)
    {
        return view('need-form', [
            'need' => $need,
            'orphans' => Orphan::orderBy('full_name')->get(),

        ]);
    }

    public function show(Need $need)
    {
        return view('need-show', compact('need'));
    }

    public function store(Request $request)
    {
        return $this->save($request, new Need);
    }

    public function update(Request $request, Need $need)
    {
        return $this->save($request, $need);
    }

    private function save(Request $request, Need $need)
    {
        $data = $request->validate([
            'orphan_id' => 'bail|required|integer|min:1|exists:orphans,id',
            'type' => 'required|in:medical,education,health,food,clothing,other',
            'description' => 'required|string|max:3000',
            'priority' => 'required|in:high,medium,low',
            'status' => 'required|in:pending,open,in_progress,completed',
            'reported_at' => 'required|date_format:Y-m-d|before_or_equal:today',
        ], [], ['orphan_id' => 'اليتيم', 'type' => 'النوع', 'description' => 'الوصف', 'priority' => 'الأولوية', 'status' => 'الحالة', 'reported_at' => 'تاريخ التبليغ']);
        if ($need->exists && ($need->orphan_id != $data['orphan_id']) && $need->aids()->exists()) {
            return back()->withErrors(['orphan_id' => 'لا يمكن تغيير أطراف سجل مرتبط بمساعدات.'])->withInput($data);
        }
        $need->fill($data)->save();

        return to_route('needs.index')->with('success', 'تم الحفظ بنجاح');
    }

    public function destroy(Need $need)
    {
        if ($need->aids()->exists()) {
            return to_route('needs.index')->withErrors(['delete' => 'تعذّر الحذف لوجود سجلات مرتبطة.']);
        }
        $need->delete();

        return to_route('needs.index')->with('success', 'تم الحذف بنجاح');
    }
}
