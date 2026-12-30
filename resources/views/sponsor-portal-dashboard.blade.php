@extends('layouts.sponsor')

@section('title', 'لوحة تحكم الكفيل')

@section('content')
    <div class="page-header">
        <h1>لوحة تحكم الكفيل</h1>
        <span>مرحبًا بك، كفيل تجريبي</span>
    </div>

    <div class="notice">هذه البوابة للعرض فقط. يمكنك متابعة كفالاتك والاطلاع على المعلومات المسموح بها عن الأيتام.</div>

    <div class="card-grid">
        <div class="card"><h3>كفالاتي</h3><h2>2</h2></div>
        <div class="card"><h3>الأيتام المكفولون</h3><h2>2</h2></div>
        <div class="card"><h3>الكفالات النشطة</h3><h2>1</h2></div>
        <div class="card"><h3>الاحتياجات المفتوحة</h3><h2>1</h2></div>
    </div>

    <h2>ملخص حالة الكفالات</h2>
    <div class="table-container">
        <table>
            <thead><tr><th>رقم الكفالة</th><th>رمز اليتيم</th><th>النوع</th><th>المبلغ</th><th>الحالة</th></tr></thead>
            <tbody>
                <tr><td>1</td><td>OR-001</td><td>شهرية</td><td>100</td><td>نشطة</td></tr>
                <tr><td>2</td><td>OR-002</td><td>لمرة واحدة</td><td>250</td><td>مكتملة</td></tr>
            </tbody>
        </table>
    </div>
@endsection
