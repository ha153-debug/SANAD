@extends('layouts.app')
@section('title','الأيتام')
@section('content')
@include('partials.messages')
    <div class="details">
        <h1>الأيتام #{{ $orphan->id }}</h1>
        <p><strong>الاسم الكامل</strong> — {{ $orphan->full_name }}</p>
        <p><strong>تاريخ الميلاد</strong> — {{ $orphan->birth_date }}</p>
        <p><strong>الجنس</strong> — {{ config('sanad.orphan_gender')[$orphan->gender] ?? $orphan->gender }}</p>
        <p><strong>ولي الأمر</strong> — {{ $orphan->guardian_name }}</p>
        <p><strong>هاتف ولي الأمر</strong> — {{ $orphan->guardian_phone }}</p>
        <p><strong>المنطقة</strong> — {{ $orphan->area }}</p>
        <p><strong>الحالة</strong> — {{ config('sanad.orphan_status')[$orphan->status] ?? $orphan->status }}</p>
        <a href="{{ route('orphans.index') }}">العودة للقائمة</a>
        <a href="{{ route('orphans.edit',$orphan) }}">تعديل</a>
<form class="delete" method="post" action="{{ route('orphans.destroy',$orphan) }}" data-confirm="تأكيد حذف السجل؟">
    @csrf
    @method('DELETE')
    <button class="danger">حذف</button>
</form>
    </div>
@endsection
