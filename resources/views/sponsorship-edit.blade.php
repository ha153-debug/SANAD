@extends('layouts.app')

@section('title', 'تعديل الكفالة')

@section('content')
    <h1>تعديل بيانات الكفالة</h1>

    <form class="form-card">
        <label for="orphan_id">اليتيم</label>
        <select id="orphan_id" name="orphan_id">
            <option value="1">يتيم تجريبي</option>
        </select>

        <label for="sponsor_id">الكفيل</label>
        <select id="sponsor_id" name="sponsor_id">
            <option value="1">كفيل تجريبي</option>
        </select>

        <label for="type">نوع الكفالة</label>
        <select id="type" name="type">
            <option value="monthly" selected>شهرية</option>
            <option value="one_time">لمرة واحدة</option>
        </select>

        <label for="amount">المبلغ</label>
        <input id="amount" type="number" name="amount" value="100" min="0">

        <label for="start_date">تاريخ البداية</label>
        <input id="start_date" type="date" name="start_date" value="2026-01-01">

        <label for="end_date">تاريخ النهاية</label>
        <input id="end_date" type="date" name="end_date">

        <label for="status">الحالة</label>
        <select id="status" name="status">
            <option value="active" selected>نشطة</option>
            <option value="paused">متوقفة</option>
            <option value="completed">منتهية</option>
        </select>

        <br>
        <button type="button" disabled>حفظ التعديلات</button>
        <a class="button secondary" href="/sponsorships">إلغاء</a>
    </form>
@endsection
