@extends('layouts.app')

@section('title', 'إدارة الكفلاء')

@section('content')
    <div class="page-header">
        <h1>إدارة الكفلاء</h1>
        <a class="button" href="/sponsors/create">+ إضافة كفيل</a>
    </div>
    <div class="table-container">
        <table>
            <thead><tr><th>الرقم</th><th>اسم الكفيل</th><th>البريد الإلكتروني</th><th>رقم الهاتف</th><th>الحالة</th><th>الإجراءات</th></tr></thead>
            <tbody><tr><td>1</td><td>كفيل تجريبي</td><td>example@test.com</td><td>0590000000</td><td>نشط</td><td><a href="/sponsors/1">عرض</a><a href="/sponsors/1/edit">تعديل</a></td></tr></tbody>
        </table>
    </div>
@endsection
