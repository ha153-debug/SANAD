@extends('layouts.app')
@section('title','الكفلاء')
@section('content')
@include('partials.messages')
    <div class="details">
        <h1>ملف الكفيل #{{ $sponsor->id }}</h1>
        <p><strong>الاسم</strong> — {{ $sponsor->user?->name }}</p>
        <p><strong>البريد الإلكتروني</strong> — {{ $sponsor->user?->email }}</p>
        <p><strong>الهاتف</strong> — {{ $sponsor->phone }}</p>
        <p><strong>الحالة</strong> — <span class="badge {{ $sponsor->status }}">{{ config('sanad.sponsor_status')[$sponsor->status] ?? $sponsor->status }}</span></p>
        <a href="{{ route('sponsors.index') }}">العودة للقائمة</a>
        <a href="{{ route('sponsors.edit',$sponsor) }}">تعديل</a>
<form class="delete" method="post" action="{{ route('sponsors.destroy',$sponsor) }}" data-confirm="هل تريد حذف ملف الكفيل رقم {{ $sponsor->id }} وحساب الدخول المرتبط به؟ لا يمكن التراجع عن الحذف.">
    @csrf
    @method('DELETE')
    <button class="danger">حذف</button>
</form>
    </div>
@endsection
