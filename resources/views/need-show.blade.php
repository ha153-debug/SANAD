@extends('layouts.app')

@section('title', 'تفاصيل الاحتياج')

@section('content')
    <div class="details">
        <h1>تفاصيل الاحتياج</h1>
        <p><strong>الرقم:</strong> 1</p>
        <p><strong>رقم اليتيم:</strong> 1</p>
        <p><strong>النوع:</strong> تعليمي</p>
        <p><strong>الوصف:</strong> قرطاسية مدرسية</p>
        <p><strong>الأولوية:</strong> عالية</p>
        <p><strong>الحالة:</strong> مفتوح</p>
        <p><strong>تاريخ التبليغ:</strong> 2026-01-01</p>
        <a class="button" href="/needs/1/edit">تعديل الاحتياج</a>
        <a class="button secondary" href="/needs">العودة للقائمة</a>
    </div>
@endsection
