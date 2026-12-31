@extends('layouts.app')
@section('title','الاحتياجات')
@section('content')
@include('partials.messages')
    <div class="details">
        <h1>الاحتياجات #{{ $need->id }}</h1>
        <p><strong>اليتيم</strong> — {{ $need->orphan->full_name }}</p>
        <p><strong>النوع</strong> — {{ config('sanad.need_type')[$need->type] ?? $need->type }}</p>
        <p><strong>الوصف</strong> — {{ $need->description }}</p>
        <p><strong>الأولوية</strong> — {{ config('sanad.need_priority')[$need->priority] ?? $need->priority }}</p>
        <p><strong>الحالة</strong> — {{ config('sanad.need_status')[$need->status] ?? $need->status }}</p>
        <p><strong>تاريخ التبليغ</strong> — {{ $need->reported_at }}</p>
        <a href="{{ route('needs.index') }}">العودة للقائمة</a>
        <a href="{{ route('needs.edit',$need) }}">تعديل</a>
<form class="delete" method="post" action="{{ route('needs.destroy',$need) }}" data-confirm="تأكيد حذف السجل؟">
    @csrf
    @method('DELETE')
    <button class="danger">حذف</button>
</form>
    </div>
@endsection
