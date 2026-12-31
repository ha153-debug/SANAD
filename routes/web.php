<?php

use App\Http\Controllers\AidController;
use App\Http\Controllers\AssistantController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\NeedController;
use App\Http\Controllers\OrphanController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SponsorController;
use App\Http\Controllers\SponsorshipController;
use App\Http\Middleware\Role;
use App\Models\Aid;
use App\Models\Need;
use App\Models\Orphan;
use App\Models\Sponsor;
use App\Models\Sponsorship;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home');
Route::view('/login', 'login')->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'auth.session', Role::class.':admin'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard', ['counts' => [
            'orphans' => Orphan::count(), 'sponsors' => Sponsor::count(),
            'sponsorships' => Sponsorship::active()->count(),
            'needs' => Need::count(), 'aids' => Aid::count(),
        ]]);
    })->name('dashboard');
    Route::resources(['orphans' => OrphanController::class, 'sponsors' => SponsorController::class,
        'sponsorships' => SponsorshipController::class, 'needs' => NeedController::class, 'aids' => AidController::class]);
    Route::get('/reports', [ReportController::class, 'index'])->name('reports');
    Route::get('/reports/print', [ReportController::class, 'print'])->name('reports.print');
    Route::get('/reports/export', [ReportController::class, 'export'])->middleware('throttle:20,1')->name('reports.export');
    Route::get('/assistant', [AssistantController::class, 'index'])->name('assistant');
    Route::post('/assistant', [AssistantController::class, 'ask'])->middleware('throttle:30,1')->name('assistant.ask');
});
Route::prefix('sponsor')->middleware(['auth', 'auth.session', Role::class.':sponsor'])->group(function () {
    Route::get('orphans/{id}', [PortalController::class, 'show'])->whereNumber('id');
    Route::get('{page}', [PortalController::class, 'index'])->whereIn('page', ['dashboard', 'orphans', 'needs', 'sponsorships', 'aids']);
});
