@extends('layouts.sponsor')

@section('title', 'الأيتام المكفولون')

@section('content')
    <div class="page-header"><h1>الأيتام المكفولون</h1><span>بيانات عامة ومسموح بعرضها فقط</span></div>
    <div class="notice">لخصوصية الأيتام، لا يتم عرض الاسم الكامل أو رقم الهاتف أو العنوان أو أي مستندات شخصية.</div>
    <div class="table-container">
        <table>
            <thead><tr><th>رمز اليتيم</th><th>الفئة العمرية</th><th>الجنس</th><th>المنطقة العامة</th><th>الحالة</th><th>التفاصيل</th></tr></thead>
            <tbody>
                <tr><td>OR-001</td><td>10 - 12 سنة</td><td>ذكر</td><td>منطقة تجريبية</td><td>نشط</td><td><a href="/sponsor/orphans/1">عرض</a></td></tr>
                <tr><td>OR-002</td><td>13 - 15 سنة</td><td>أنثى</td><td>منطقة تجريبية</td><td>نشط</td><td><a href="/sponsor/orphans/2">عرض</a></td></tr>
            </tbody>
        </table>
    </div>
@endsection
