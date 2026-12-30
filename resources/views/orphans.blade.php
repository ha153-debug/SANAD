@extends('layouts.app')

@section('title', 'إدارة الأيتام')

@section('content')
    <div class="page-header">
        <h1>إدارة الأيتام</h1>
        <a class="button" href="/orphans/create">+ إضافة يتيم</a>
    </div>
    <div class="table-container">
        <table>
            <thead><tr><th>الرقم</th><th>اسم اليتيم</th><th>تاريخ الميلاد</th><th>الجنس</th><th>المنطقة</th><th>الحالة</th><th>الإجراءات</th></tr></thead>
            <tbody><tr><td>{{ $orphan['id'] }}</td><td>{{ $orphan['full_name'] }}</td><td>{{ $orphan['birth_date'] }}</td><td>{{ $orphan['gender_label'] }}</td><td>{{ $orphan['area'] }}</td><td>{{ $orphan['status_label'] }}</td><td><a href="/orphans/{{ $orphan['id'] }}">عرض</a><a href="/orphans/{{ $orphan['id'] }}/edit">تعديل</a></td></tr></tbody>
        </table>
    </div>
@endsection
