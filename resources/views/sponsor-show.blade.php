@extends('layouts.app')
@section('title','الكفلاء')
@section('content')
@include('partials.messages')
    <div class="details">
        <h1>ملف الكفيل #{{ $sponsor->id }}</h1>
        <p><strong>الاسم</strong> {{ $sponsor->user?->name }}</p>
        <p><strong>البريد الإلكتروني</strong> {{ $sponsor->user?->email }}</p>
        <p><strong>الهاتف</strong> {{ $sponsor->phone }}</p>
        <p><strong>الحالة</strong> <span class="badge {{ $sponsor->status }}">{{ config('sanad.sponsor_status')[$sponsor->status] ?? $sponsor->status }}</span></p>
        <section class="related">
            <h2>الكفالات ({{ $sponsor->sponsorships->count() }})</h2>
            @forelse($sponsor->sponsorships as $item)
                <a href="{{ route('sponsorships.show', $item) }}"><span>{{ $item->orphan->full_name }} · {{ config('sanad.sponsorship_type')[$item->type] ?? $item->type }} · @include('partials.money', ['money' => $item->amount])</span> <span class="badge {{ $item->status }}">{{ config('sanad.sponsorship_status')[$item->status] ?? $item->status }}</span></a>
            @empty
                <span class="none">لا توجد كفالات لهذا الكفيل.</span>
            @endforelse
        </section>
        <a href="{{ route('sponsors.index') }}">العودة للقائمة</a>
        <a href="{{ route('sponsors.edit',$sponsor) }}">تعديل</a>
<form class="delete" method="post" action="{{ route('sponsors.destroy',$sponsor) }}" data-confirm="هل تريد حذف ملف الكفيل رقم {{ $sponsor->id }} وحساب الدخول المرتبط به؟ لا يمكن التراجع عن الحذف.">
    @csrf
    @method('DELETE')
    <button class="danger">حذف</button>
</form>
    </div>
@endsection
