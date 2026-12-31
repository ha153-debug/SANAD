@extends('layouts.sponsor')
@section('title','تفاصيل اليتيم')
@section('content')
<div class="details">
    <h1>تفاصيل اليتيم المكفول</h1>
    <p class="notice">المعلومات المعروضة محدودة لحماية خصوصية اليتيم.</p>
    <p><strong>رمز اليتيم</strong> OR-{{ $child->id }}</p>
    <p><strong>الجنس</strong> {{ config('sanad.orphan_gender')[$child->gender] }}</p>
    <p><strong>العمر</strong> {{ \App\Support\Arabic::years((int) \Carbon\Carbon::parse($child->birth_date)->age) }}</p>
    <section class="related">
        <h2>كفالتي</h2>
        @foreach($sponsorships as $item)
            <div><span>{{ config('sanad.sponsorship_type')[$item->type] ?? '—' }} · @include('partials.money', ['money' => $item->amount])</span> <span>من <bdi dir="ltr">{{ $item->start_date }}</bdi>@if($item->end_date) إلى <bdi dir="ltr">{{ $item->end_date }}</bdi>@endif</span></div>
        @endforeach
    </section>
    <section class="related">
        <h2>الاحتياجات</h2>
        @forelse($needs as $item)
            <div><span>{{ config('sanad.need_type')[$item->type] ?? '—' }} · <bdi dir="ltr">{{ $item->reported_at }}</bdi></span> <span><span class="badge {{ $item->priority }}">{{ config('sanad.need_priority')[$item->priority] ?? '—' }}</span> <span class="badge {{ $item->status }}">{{ config('sanad.need_status')[$item->status] ?? '—' }}</span></span></div>
        @empty
            <span class="none">لا توجد احتياجات مسجلة.</span>
        @endforelse
    </section>
    <section class="related">
        <h2>المساعدات المرتبطة بكفالتك</h2>
        @forelse($aids as $item)
            <div><span>{{ config('sanad.aid_type')[$item->type] ?? '—' }} · @include('partials.money', ['money' => $item->value])</span> <bdi dir="ltr">{{ $item->aid_date }}</bdi></div>
        @empty
            <span class="none">لا توجد مساعدات مرتبطة بكفالتك بعد.</span>
        @endforelse
    </section>
    <a href="{{ url('/sponsor/orphans') }}">العودة للأيتام</a>
</div>
@endsection
