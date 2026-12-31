<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class Role
{
    public function handle(Request $request, Closure $next, string $role)
    {
        app()->setLocale('ar');
        $user = $request->user();
        if ($user->role !== $role) {
            logger()->warning('auth.access_denied', ['user_id' => $user->id, 'route' => $request->route()->getName()]);
            abort(403);
        }
        if ($role === 'sponsor') {
            abort_unless($user->sponsor?->status === 'active', 403);
        }

        return $next($request);
    }
}
