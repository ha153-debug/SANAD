@extends('layouts.app')

@section('title', 'تعديل بيانات الكفيل')

@section('content')
    <h1>تعديل بيانات الكفيل</h1>
    <form class="form-card">
        <label>الاسم الكامل</label>
        <input type="text" name="name" value="كفيل تجريبي">
        <label>البريد الإلكتروني</label>
        <input type="email" name="email" value="example@test.com">
        <label>رقم الهاتف</label>
        <input type="tel" name="phone" value="0590000000">
        <label>الحالة</label>
        <select name="status"><option>نشط</option><option>غير نشط</option></select>
        <br><br>
        <button type="button" disabled>حفظ التعديلات</button>
        <a class="button secondary" href="/sponsors">إلغاء</a>
    </form>
@endsection
