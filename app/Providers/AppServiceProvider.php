<?php

namespace App\Providers;

use App\Models\Aid;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('login', function (Request $request) {
            $email = $request->input('email');
            $identifier = is_string($email) ? mb_strtolower(trim($email)) : '';

            return [
                Limit::perMinute(6)->by('ip:'.$request->ip()),
                Limit::perMinute(12)->by('account:'.hash('sha256', $identifier)),
            ];
        });

        View::composer('dashboard', function ($view) {
            $recentAids = Aid::with('orphan:id,full_name')
                ->orderByDesc('aid_date')->orderByDesc('id')->limit(5)->get();

            $view->with('recentAids', $recentAids);
        });
    }
}
