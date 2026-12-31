@extends('layouts.app')
@section('title','الكفلاء')
@section('content')
@include('partials.messages')
    <div class="details">
        <h1>الكفلاء #{{ $sponsor->id }}</h1>
        <p><strong>الاسم</strong> — {{ $sponsor->user?->name }}</p>
        <p><strong>البريد الإلكتروني</strong> — {{ $sponsor->user?->email }}</p>
        <p><strong>الهاتف</strong> — {{ $sponsor->phone }}</p>
        <p><strong>الحالة</strong> — {{ config('sanad.sponsor_status')[$sponsor->status] ?? $sponsor->status }}</p>
        <a href="{{ route('sponsors.index') }}">العودة للقائمة</a>
        <a href="{{ route('sponsors.edit',$sponsor) }}">تعديل</a>
<form class="delete" method="post" action="{{ route('sponsors.destroy',$sponsor) }}" data-confirm="تأكيد حذف السجل وحساب الدخول المرتبط به؟">
    @csrf
    @method('DELETE')
    <button class="danger">حذف</button>
</form>
    </div>
@endsection
