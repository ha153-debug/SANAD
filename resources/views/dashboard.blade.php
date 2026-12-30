@extends('layouts.app')

@section('title', 'لوحة التحكم')

@section('content')
    <h1>لوحة التحكم</h1>
    <p>مرحبًا بك في نظام إدارة كفالات الأيتام.</p>
    <div class="card-grid">
        <div class="card"><h3>عدد الأيتام</h3><h2>2</h2></div>
        <div class="card"><h3>عدد الكفلاء</h3><h2>1</h2></div>
        <div class="card"><h3>الكفالات النشطة</h3><h2>1</h2></div>
        <div class="card"><h3>المساعدات</h3><h2>1</h2></div>
    </div>
@endsection
