@extends('layouts.app')

@section('title', 'تفاصيل الكفالة')

@section('content')
    <div class="details">
        <h1>تفاصيل الكفالة</h1>
        <p><strong>الرقم:</strong> 1</p>
        <p><strong>اليتيم:</strong> يتيم تجريبي</p>
        <p><strong>الكفيل:</strong> كفيل تجريبي</p>
        <p><strong>نوع الكفالة:</strong> شهرية</p>
        <p><strong>المبلغ:</strong> 100</p>
        <p><strong>تاريخ البداية:</strong> 2026-01-01</p>
        <p><strong>تاريخ النهاية:</strong> غير محدد</p>
        <p><strong>الحالة:</strong> نشطة</p>
        <a class="button" href="/sponsorships/1/edit">تعديل الكفالة</a>
        <a class="button secondary" href="/sponsorships">العودة للقائمة</a>
    </div>
@endsection
