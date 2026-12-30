@extends('layouts.sponsor')

@section('title', 'احتياجات الأيتام')

@section('content')
    <div class="page-header"><h1>احتياجات الأيتام المكفولين</h1><span>عرض فقط</span></div>
    <div class="table-container">
        <table>
            <thead><tr><th>رمز اليتيم</th><th>نوع الاحتياج</th><th>الوصف</th><th>الأولوية</th><th>الحالة</th><th>تاريخ التبليغ</th></tr></thead>
            <tbody><tr><td>OR-001</td><td>تعليمي</td><td>قرطاسية مدرسية</td><td>عالية</td><td>مفتوح</td><td>2026-01-01</td></tr></tbody>
        </table>
    </div>
@endsection
