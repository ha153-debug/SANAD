@extends('layouts.app')

@section('title', 'إضافة كفيل جديد')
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

        input,
        select {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
            font-family: inherit;
        }

        input:focus,
        select:focus {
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

<h1>إضافة كفيل جديد</h1>

<form>

    <label>الاسم الكامل</label>
    <input type="text" name="name">
    <br><br>

    <label>البريد الإلكتروني</label>
    <input type="email" name="email">
    <br><br>

    <label>كلمة المرور</label>
    <input type="password" name="password">
    <br><br>

    <label>رقم الهاتف</label>
    <input type="tel" name="phone">
    <br><br>

    <label>الحالة</label>
    <select name="status">
        <option value="active">نشط</option>
        <option value="inactive">غير نشط</option>
    </select>
    <br><br>

    <button type="button" disabled>إضافة الكفيل</button>

    <a href="/sponsors">إلغاء</a>

</form>

@endsection

