@extends('layouts.app')

@section('title', 'إضافة احتياج')

@section('content')
    <h1>إضافة احتياج جديد</h1>

    <form class="form-card">
        <label for="orphan_id">رقم اليتيم</label>
        <select id="orphan_id" name="orphan_id">
            <option value="1">1 - يتيم تجريبي</option>
        </select>

        <label for="type">نوع الاحتياج</label>
        <select id="type" name="type">
            <option value="education">تعليمي</option>
            <option value="health">صحي</option>
            <option value="food">غذائي</option>
            <option value="clothing">ملابس</option>
            <option value="other">آخر</option>
        </select>

        <label for="description">الوصف</label>
        <textarea id="description" name="description" rows="4" placeholder="اكتب وصف الاحتياج"></textarea>

        <label for="priority">الأولوية</label>
        <select id="priority" name="priority">
            <option value="high">عالية</option>
            <option value="medium">متوسطة</option>
            <option value="low">منخفضة</option>
        </select>

        <label for="status">الحالة</label>
        <select id="status" name="status">
            <option value="open">مفتوح</option>
            <option value="in_progress">قيد المعالجة</option>
            <option value="completed">مكتمل</option>
        </select>

        <label for="reported_at">تاريخ التبليغ</label>
        <input id="reported_at" type="date" name="reported_at">

        <br>
        <button type="button" disabled>حفظ الاحتياج</button>
        <a class="button secondary" href="/needs">إلغاء</a>
    </form>
@endsection
