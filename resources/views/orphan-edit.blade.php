@extends('layouts.app')

@section('title', 'تعديل بيانات اليتيم')

@section('styles')
<style>
    h1 {
        text-align: center;
        color: #176b52;
    }

    form {
        background-color: white;
        max-width: 600px;
        margin: auto;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 4px 15px #00000015;
    }

    label {
        display: block;
        font-weight: bold;
        color: #333;
    }

    input, select {
        width: 100%;
        padding: 12px;
        margin-top: 8px;
        border: 1px solid #ccc;
        border-radius: 6px;
        box-sizing: border-box;
        font-family: inherit;
    }

    input:focus, select:focus {
        outline: 2px solid #176b52;
    }

    button {
        background-color: #176b52;
        color: white;
        padding: 12px 25px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
    }

    main a {
        color: #555;
        text-decoration: none;
        margin-right: 15px;
    }
</style>
@endsection

@section('content')

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>تعديل بيانات اليتيم - سند</title>

</head>
<body>

<h1>تعديل بيانات اليتيم</h1>
    <form>

        <label>الاسم الكامل</label>
<input type="text" name="full_name" value="{{ $orphan['full_name'] }}">        <br><br>

        <label>تاريخ الميلاد</label>
<input type="date" name="birth_date" value="{{ $orphan['birth_date'] }}">        <br><br>

        <label>الجنس</label>
        <select name="gender">
            <option value="male" @selected($orphan['gender'] === 'male')>ذكر</option>
            <option value="female" @selected($orphan['gender'] === 'female')>أنثى</option>
        </select>
        <br><br>

        <label>اسم ولي الأمر</label>
<input type="text" name="guardian_name" value="{{ $orphan['guardian_name'] }}">        <br><br>

        <label>رقم هاتف ولي الأمر</label>
<input type="tel" name="guardian_phone" value="{{ $orphan['guardian_phone'] }}">        <br><br>

        <label>المنطقة</label>
<input type="text" name="area" value="{{ $orphan['area'] }}">        <br><br>

        <label>الحالة</label>
        <select name="status">
            <option value="active" @selected($orphan['status'] === 'active')>نشط</option>
            <option value="inactive" @selected($orphan['status'] === 'inactive')>غير نشط</option>
        </select>
        <br><br>

        <button type="button">حفظ البيانات</button>

        <a href="/orphans">إلغاء</a>

    </form>

</body>
</html>

@endsection




