@extends('layouts.app')
@section('title','الاحتياجات')
@section('content')
@include('partials.messages')
    <div class="details">
        <h1>الاحتياج #{{ $need->id }}</h1>
        <p><strong>اليتيم</strong> — {{ $need->orphan->full_name }}</p>
        <p><strong>النوع</strong> — {{ config('sanad.need_type')[$need->type] ?? $need->type }}</p>
        <p><strong>الوصف</strong> — {{ $need->description }}</p>
        <p><strong>الأولوية</strong> — <span class="badge {{ $need->priority }}">{{ config('sanad.need_priority')[$need->priority] ?? $need->priority }}</span></p>
        <p><strong>الحالة</strong> — <span class="badge {{ $need->status }}">{{ config('sanad.need_status')[$need->status] ?? $need->status }}</span></p>
        <p><strong>تاريخ التبليغ</strong> — <bdi dir="ltr">{{ $need->reported_at ?? '—' }}</bdi></p>
        <a href="{{ route('needs.index') }}">العودة للقائمة</a>
        <a href="{{ route('needs.edit',$need) }}">تعديل</a>
<form class="delete" method="post" action="{{ route('needs.destroy',$need) }}" data-confirm="هل تريد حذف الاحتياج رقم {{ $need->id }}؟ لا يمكن التراجع عن الحذف.">
    @csrf
    @method('DELETE')
    <button class="danger">حذف</button>
</form>
    </div>
@endsection
