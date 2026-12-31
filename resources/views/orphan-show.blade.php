@extends('layouts.app')
@section('title','الأيتام')
@section('content')
@include('partials.messages')
    <div class="details">
        <h1>ملف اليتيم #{{ $orphan->id }}</h1>
        <p><strong>الاسم الكامل</strong> — {{ $orphan->full_name }}</p>
        <p><strong>تاريخ الميلاد</strong> — <bdi dir="ltr">{{ $orphan->birth_date ?? '—' }}</bdi></p>
        <p><strong>الجنس</strong> — {{ config('sanad.orphan_gender')[$orphan->gender] ?? $orphan->gender }}</p>
        <p><strong>ولي الأمر</strong> — {{ $orphan->guardian_name }}</p>
        <p><strong>هاتف ولي الأمر</strong> — {{ $orphan->guardian_phone }}</p>
        <p><strong>المنطقة</strong> — {{ $orphan->area }}</p>
        <p><strong>الحالة</strong> — <span class="badge {{ $orphan->status }}">{{ config('sanad.orphan_status')[$orphan->status] ?? $orphan->status }}</span></p>
        <a href="{{ route('orphans.index') }}">العودة للقائمة</a>
        <a href="{{ route('orphans.edit',$orphan) }}">تعديل</a>
<form class="delete" method="post" action="{{ route('orphans.destroy',$orphan) }}" data-confirm="هل تريد حذف ملف اليتيم رقم {{ $orphan->id }}؟ لا يمكن التراجع عن الحذف.">
    @csrf
    @method('DELETE')
    <button class="danger">حذف</button>
</form>
    </div>
@endsection
