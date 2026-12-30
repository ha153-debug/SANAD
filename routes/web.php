<?php

use Illuminate\Support\Facades\Route;

$demoOrphan = [
    'id' => 1,
    'full_name' => 'أحمد محمد',
    'birth_date' => '2016-05-12',
    'gender' => 'male',
    'gender_label' => 'ذكر',
    'guardian_name' => 'محمد أحمد',
    'guardian_phone' => '0590000000',
    'area' => 'خان يونس',
    'status' => 'active',
    'status_label' => 'نشط',
];

Route::get('/', function () {
    return view('home');
});
Route::get('/login', function () {
    return view('login');
});
Route::get('/dashboard', function () {
    return view('dashboard');
});
Route::get('/orphans', function () use ($demoOrphan) {
    return view('orphans', ['orphan' => $demoOrphan]);
});
Route::get('/orphans/create', function () {
    return view('orphan-create');
});Route::get('/orphans/{id}/edit', function ($id) use ($demoOrphan) {
    return view('orphan-edit', ['orphan' => $demoOrphan]);
});Route::get('/orphans/{id}', function ($id) use ($demoOrphan) {
    return view('orphan-show', ['orphan' => $demoOrphan]);
});Route::get('/sponsors', function () {
    return view('sponsors');
});Route::get('/sponsors/create', function () {
    return view('sponsor-create');
});Route::get('/sponsors/{id}/edit', function ($id) {
    return view('sponsor-edit');
});

Route::get('/sponsors/{id}', function ($id) {
    return view('sponsor-show');
});

Route::get('/sponsorships', function () {
    return view('sponsorships');
});
Route::get('/sponsorships/create', function () {
    return view('sponsorship-create');
});
Route::get('/sponsorships/{id}/edit', function ($id) {
    return view('sponsorship-edit');
});
Route::get('/sponsorships/{id}', function ($id) {
    return view('sponsorship-show');
});

Route::get('/needs', function () {
    return view('needs');
});
Route::get('/needs/create', function () {
    return view('need-create');
});
Route::get('/needs/{id}/edit', function ($id) {
    return view('need-edit');
});
Route::get('/needs/{id}', function ($id) {
    return view('need-show');
});

Route::get('/aids', function () {
    return view('aids');
});
Route::get('/aids/create', function () {
    return view('aid-create');
});
Route::get('/aids/{id}/edit', function ($id) {
    return view('aid-edit');
});
Route::get('/aids/{id}', function ($id) {
    return view('aid-show');
});

Route::get('/reports', function () {
    return view('reports');
});

Route::get('/sponsor/dashboard', function () {
    return view('sponsor-portal-dashboard');
});
Route::get('/sponsor/sponsorships', function () {
    return view('sponsor-portal-sponsorships');
});
Route::get('/sponsor/orphans', function () {
    return view('sponsor-portal-orphans');
});
Route::get('/sponsor/orphans/{id}', function ($id) {
    return view('sponsor-portal-orphan-show', ['id' => $id]);
});
Route::get('/sponsor/needs', function () {
    return view('sponsor-portal-needs');
});
Route::get('/sponsor/aids', function () {
    return view('sponsor-portal-aids');
});
