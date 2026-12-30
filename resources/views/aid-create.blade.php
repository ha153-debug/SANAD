@extends('layouts.app')

@section('title', 'إضافة مساعدة')

@section('content')
    <h1>إضافة مساعدة جديدة</h1>

    <form class="form-card">
        <label for="orphan_id">اليتيم <span>*</span></label>
        <select id="orphan_id" name="orphan_id" required>
            <option value="1">1 - يتيم تجريبي</option>
        </select>

        <label for="type">نوع المساعدة</label>
        <select id="type" name="type">
            <option value="food">غذائية</option>
            <option value="health">صحية</option>
            <option value="education">تعليمية</option>
            <option value="clothing">ملابس</option>
            <option value="other">أخرى</option>
        </select>

        <label for="value">قيمة المساعدة</label>
        <input id="value" type="number" name="value" min="0" placeholder="مثال: 150">

        <label for="aid_date">تاريخ المساعدة</label>
        <input id="aid_date" type="date" name="aid_date">

        <label for="notes">ملاحظات</label>
        <textarea id="notes" name="notes" rows="4" placeholder="اكتب ملاحظات إضافية"></textarea>

        <label for="sponsorship_id">الكفالة <small>(اختياري)</small></label>
        <select id="sponsorship_id" name="sponsorship_id">
            <option value="">بدون ارتباط بكفالة</option>
            <option value="1">1 - كفالة تجريبية</option>
        </select>

        <label for="need_id">الاحتياج <small>(اختياري)</small></label>
        <select id="need_id" name="need_id">
            <option value="">بدون ارتباط باحتياج</option>
            <option value="1">1 - احتياج تعليمي تجريبي</option>
        </select>

        <br>
        <button type="button" disabled>حفظ المساعدة</button>
        <a class="button secondary" href="/aids">إلغاء</a>
    </form>
@endsection
