@extends('layouts.sponsor')

@section('title', 'مساعدات الأيتام')

@section('content')
    <div class="page-header"><h1>المساعدات المرتبطة بالأيتام</h1><span>عرض فقط</span></div>
    <div class="table-container">
        <table>
            <thead><tr><th>رمز اليتيم</th><th>نوع المساعدة</th><th>القيمة</th><th>تاريخ المساعدة</th><th>الارتباط</th></tr></thead>
            <tbody><tr><td>OR-001</td><td>غذائية</td><td>150</td><td>2026-01-01</td><td>مستقلة</td></tr></tbody>
        </table>
    </div>
@endsection
