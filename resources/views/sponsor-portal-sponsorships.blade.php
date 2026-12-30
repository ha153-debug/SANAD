@extends('layouts.sponsor')

@section('title', 'كفالاتي')

@section('content')
    <div class="page-header"><h1>كفالاتي</h1><span>عرض الكفالات الخاصة بحسابك فقط</span></div>
    <div class="table-container">
        <table>
            <thead><tr><th>رقم الكفالة</th><th>رمز اليتيم</th><th>نوع الكفالة</th><th>المبلغ</th><th>تاريخ البداية</th><th>الحالة</th></tr></thead>
            <tbody>
                <tr><td>1</td><td>OR-001</td><td>شهرية</td><td>100</td><td>2026-01-01</td><td>نشطة</td></tr>
                <tr><td>2</td><td>OR-002</td><td>لمرة واحدة</td><td>250</td><td>2026-02-01</td><td>مكتملة</td></tr>
            </tbody>
        </table>
    </div>
@endsection
