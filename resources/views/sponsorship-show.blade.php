@extends('layouts.app')
@section('title','الكفالات')
@section('content')
@include('partials.messages')
    <div class="details">
        <h1>الكفالات #{{ $sponsorship->id }}</h1>
        <p><strong>اليتيم</strong> — {{ $sponsorship->orphan->full_name }}</p>
        <p><strong>الكفيل</strong> — {{ $sponsorship->sponsor->user->name }}</p>
        <p><strong>النوع</strong> — {{ config('sanad.sponsorship_type')[$sponsorship->type] ?? $sponsorship->type }}</p>
        <p><strong>المبلغ</strong> — {{ $sponsorship->amount }}</p>
        <p><strong>تاريخ البدء</strong> — {{ $sponsorship->start_date }}</p>
        <p><strong>تاريخ الانتهاء</strong> — {{ $sponsorship->end_date }}</p>
        <p><strong>الحالة</strong> — {{ config('sanad.sponsorship_status')[$sponsorship->status] ?? $sponsorship->status }}</p>
        <a href="{{ route('sponsorships.index') }}">العودة للقائمة</a>
        <a href="{{ route('sponsorships.edit',$sponsorship) }}">تعديل</a>
<form class="delete" method="post" action="{{ route('sponsorships.destroy',$sponsorship) }}" data-confirm="تأكيد حذف السجل؟">
    @csrf
    @method('DELETE')
    <button class="danger">حذف</button>
</form>
    </div>
@endsection
