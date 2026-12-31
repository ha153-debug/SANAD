<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'bail|required|string|max:255|email',
            'password' => 'bail|required|string|max:4096',
        ]);

        $password = $credentials['password'];
        $validLength = config('hashing.driver') !== 'bcrypt' || strlen($password) <= 72;
        if ($validLength && ! str_contains($password, "\0") && Auth::attempt($credentials)) {
            $user = Auth::user();
            if ($user->role === 'admin' || ($user->role === 'sponsor' && $user->sponsor?->status === 'active')) {
                $request->session()->forget(['_old_input', 'errors', 'url.intended', '_previous']);
                $request->session()->regenerate(true);
                // Bind even the first request after login to the current password.
                $request->session()->put('password_hash_web', Auth::guard('web')->hashPasswordForCookie($user->getAuthPassword()));
                Log::info('auth.login', ['user_id' => $user->id]);

                return redirect($user->role === 'admin' ? '/dashboard' : '/sponsor/dashboard');
            }
            $this->logout($request);
        }

        Log::warning('auth.login_failed');

        return redirect('/login')->withErrors(['email' => 'تعذّر تسجيل الدخول. تحقق من بياناتك وحالة الحساب.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Log::info('auth.logout', ['user_id' => Auth::id()]);
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
