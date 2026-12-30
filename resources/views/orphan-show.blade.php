@extends('layouts.app')

@section('title', 'تفاصيل اليتيم')

@section('styles')
<style>

        .details {
            background-color: white;
            max-width: 600px;
            margin: auto;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px #00000015;
        }

        h1 {
            color: #176b52;
            text-align: center;
        }

        p {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        main a {
            color: #176b52;
            text-decoration: none;
            margin-left: 20px;
        }
</style>
@endsection

@section('content')

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تفاصيل اليتيم - سند</title>

    <style>

    </style>
</head>
<body>

    <div class="details">

        <h1>تفاصيل اليتيم</h1>

        <p><strong>الرقم:</strong> {{ $orphan['id'] }}</p>
        <p><strong>الاسم الكامل:</strong> {{ $orphan['full_name'] }}</p>
        <p><strong>تاريخ الميلاد:</strong> {{ $orphan['birth_date'] }}</p>
        <p><strong>الجنس:</strong> {{ $orphan['gender_label'] }}</p>
        <p><strong>اسم ولي الأمر:</strong> {{ $orphan['guardian_name'] }}</p>
        <p><strong>رقم الهاتف:</strong> {{ $orphan['guardian_phone'] }}</p>
        <p><strong>المنطقة:</strong> {{ $orphan['area'] }}</p>
        <p><strong>الحالة:</strong> {{ $orphan['status_label'] }}</p>

        <a href="/orphans/{{ $orphan['id'] }}/edit">تعديل البيانات</a>
        <a href="/orphans">عودة للقائمة</a>

    </div>

</body>
</html>

@endsection
