@extends('layouts.app')

@section('title', 'تفاصيل الكفيل')

@section('content')
    <div class="details">
        <h1>تفاصيل الكفيل</h1>
        <p><strong>الرقم:</strong> 1</p>
        <p><strong>الاسم الكامل:</strong> كفيل تجريبي</p>
        <p><strong>البريد الإلكتروني:</strong> example@test.com</p>
        <p><strong>رقم الهاتف:</strong> 0590000000</p>
        <p><strong>الحالة:</strong> نشط</p>
        <a class="button" href="/sponsors/1/edit">تعديل البيانات</a>
        <a class="button secondary" href="/sponsors">العودة للقائمة</a>
    </div>
@endsection
