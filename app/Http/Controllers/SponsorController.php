<?php

namespace App\Http\Controllers;

use App\Models\Sponsor;
use App\Models\User;
use App\Support\Arabic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class SponsorController extends Controller
{
    public function index()
    {
        [$sponsors, $search] = DirectoryFilters::results(Sponsor::with(['user']), 'sponsors');

        return view('sponsors', compact('sponsors', 'search'));
    }

    public function create()
    {
        return $this->form(new Sponsor);
    }

    public function edit(Sponsor $sponsor)
    {
        return $this->form($sponsor);
    }

    private function form(Sponsor $sponsor)
    {
        return view('sponsor-form', [
            'sponsor' => $sponsor,

        ]);
    }

    public function show(Sponsor $sponsor)
    {
        $sponsor->load(['user', 'sponsorships' => fn ($query) => $query->with('orphan')->latest('id')]);

        return view('sponsor-show', compact('sponsor'));
    }

    public function store(Request $request)
    {
        return $this->save($request, new Sponsor);
    }

    public function update(Request $request, Sponsor $sponsor)
    {
        return $this->save($request, $sponsor);
    }

    private function save(Request $request, Sponsor $sponsor)
    {
        $request->merge(['phone' => Arabic::digits($request->input('phone'))]);
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['bail', 'required', 'string', 'max:255', 'email', Rule::unique('users')->ignore($sponsor->user_id)],
            'password' => [
                'bail', $sponsor->exists ? 'nullable' : 'required', 'string', 'min:8', 'max:72',
                function ($attribute, $value, $fail) {
                    if (str_contains($value, "\0") || (config('hashing.driver') === 'bcrypt' && strlen($value) > 72)) {
                        $fail('اختر كلمة مرور صالحة لا تتجاوز 72 بايت.');
                    }
                },
            ],
            'phone' => 'required|regex:/^[+]?[0-9]{7,20}$/',
            'status' => 'required|in:active,inactive',
        ], [], ['name' => 'الاسم', 'email' => 'البريد الإلكتروني', 'password' => 'كلمة المرور', 'phone' => 'الهاتف', 'status' => 'الحالة']);

        DB::transaction(function () use ($sponsor, $data) {
            $user = $sponsor->exists ? $sponsor->user : new User;
            abort_if($user->exists && $user->role !== 'sponsor', 403);
            $user->name = $data['name'];
            $user->email = $data['email'];
            $user->role = 'sponsor';
            if (! empty($data['password'])) {
                $user->password = Hash::make($data['password']);
            }
            $user->save();
            $sponsor->user_id = $user->id;
            $sponsor->phone = $data['phone'];
            $sponsor->status = $data['status'];
            $sponsor->save();
        });

        return to_route('sponsors.index')->with('success', 'تم الحفظ بنجاح');
    }

    public function destroy(Sponsor $sponsor)
    {
        if ($sponsor->sponsorships()->exists()) {
            return to_route('sponsors.index')->withErrors(['delete' => 'تعذّر الحذف لوجود سجلات مرتبطة.']);
        }
        DB::transaction(function () use ($sponsor) {
            $user = $sponsor->user;
            abort_unless($user->role === 'sponsor', 403);
            $sponsor->delete();
            $user->delete();
        });

        return to_route('sponsors.index')->with('success', 'تم الحذف بنجاح');
    }
}
