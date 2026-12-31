@extends('layouts.app')
@section('title','الكفالات')
@section('content')
@include('partials.messages')
    <div class="details">
        <h1>الكفالة #{{ $sponsorship->id }}</h1>
        <p><strong>اليتيم</strong> {{ $sponsorship->orphan->full_name }}</p>
        <p><strong>الكفيل</strong> {{ $sponsorship->sponsor->user->name }}</p>
        <p><strong>النوع</strong> {{ config('sanad.sponsorship_type')[$sponsorship->type] ?? $sponsorship->type }}</p>
        <p><strong>المبلغ</strong> @include('partials.money', ['money' => $sponsorship->amount])</p>
        <p><strong>تاريخ البدء</strong> <bdi dir="ltr">{{ $sponsorship->start_date ?? '—' }}</bdi></p>
        <p><strong>تاريخ الانتهاء</strong> <bdi dir="ltr">{{ $sponsorship->end_date ?? '—' }}</bdi></p>
        <p><strong>الحالة</strong> <span class="badge {{ $sponsorship->status }}">{{ config('sanad.sponsorship_status')[$sponsorship->status] ?? $sponsorship->status }}</span></p>
        <a href="{{ route('sponsorships.index') }}">العودة للقائمة</a>
        <a href="{{ route('sponsorships.edit',$sponsorship) }}">تعديل</a>
<form class="delete" method="post" action="{{ route('sponsorships.destroy',$sponsorship) }}" data-confirm="هل تريد حذف الكفالة رقم {{ $sponsorship->id }}؟ لا يمكن التراجع عن الحذف.">
    @csrf
    @method('DELETE')
    <button class="danger">حذف</button>
</form>
    </div>
@endsection
