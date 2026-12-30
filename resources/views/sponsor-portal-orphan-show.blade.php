@extends('layouts.sponsor')

@section('title', 'تفاصيل اليتيم')

@section('content')
    <div class="details">
        <h1>تفاصيل اليتيم المكفول</h1>
        <div class="notice">المعلومات المعروضة محدودة لحماية خصوصية اليتيم.</div>

        @if ($id == 2)
            <p><strong>رمز اليتيم:</strong> OR-002</p>
            <p><strong>الفئة العمرية:</strong> 13 - 15 سنة</p>
            <p><strong>الجنس:</strong> أنثى</p>
            <p><strong>المنطقة العامة:</strong> منطقة تجريبية</p>
            <p><strong>الحالة:</strong> نشط</p>
        @else
            <p><strong>رمز اليتيم:</strong> OR-001</p>
            <p><strong>الفئة العمرية:</strong> 10 - 12 سنة</p>
            <p><strong>الجنس:</strong> ذكر</p>
            <p><strong>المنطقة العامة:</strong> منطقة تجريبية</p>
            <p><strong>الحالة:</strong> نشط</p>
        @endif

        <a href="/sponsor/needs">عرض الاحتياجات</a> |
        <a href="/sponsor/aids">عرض المساعدات</a> |
        <a href="/sponsor/orphans">العودة للأيتام</a>
    </div>
@endsection
