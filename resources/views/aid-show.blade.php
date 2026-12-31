@extends('layouts.app')
@section('title','المساعدات')
@section('content')
@include('partials.messages')
    <div class="details">
        <h1>المساعدات #{{ $aid->id }}</h1>
        <p><strong>اليتيم</strong> — {{ $aid->orphan->full_name }}</p>
        <p><strong>الكفالة</strong> — {{ $aid->sponsorship_id ?? '—' }}</p>
        <p><strong>الاحتياج</strong> — {{ $aid->need_id ?? '—' }}</p>
        <p><strong>النوع</strong> — {{ config('sanad.aid_type')[$aid->type] ?? $aid->type }}</p>
        <p><strong>القيمة</strong> — {{ $aid->value }}</p>
        <p><strong>تاريخ المساعدة</strong> — {{ $aid->aid_date }}</p>
        <p><strong>ملاحظات</strong> — {{ $aid->notes }}</p>
        <a href="{{ route('aids.index') }}">العودة للقائمة</a>
        <a href="{{ route('aids.edit',$aid) }}">تعديل</a>
<form class="delete" method="post" action="{{ route('aids.destroy',$aid) }}" data-confirm="تأكيد حذف السجل؟">
    @csrf
    @method('DELETE')
    <button class="danger">حذف</button>
</form>
    </div>
@endsection
