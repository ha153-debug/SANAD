@extends('layouts.app')

@section('title', 'تفاصيل المساعدة')

@section('content')
    <div class="details">
        <h1>تفاصيل المساعدة</h1>
        <p><strong>الرقم:</strong> 1</p>
        <p><strong>النوع:</strong> غذائية</p>
        <p><strong>القيمة:</strong> 150</p>
        <p><strong>تاريخ المساعدة:</strong> 2026-01-01</p>
        <p><strong>الملاحظات:</strong> مساعدة تجريبية مستقلة.</p>
        <p><strong>رقم اليتيم:</strong> 1 - يتيم تجريبي</p>
        <p><strong>رقم الكفالة:</strong> بدون ارتباط</p>
        <p><strong>رقم الاحتياج:</strong> بدون ارتباط</p>
        <a class="button" href="/aids/1/edit">تعديل المساعدة</a>
        <a class="button secondary" href="/aids">العودة للقائمة</a>
    </div>
@endsection
