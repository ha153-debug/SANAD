@extends('layouts.app')
@section('title','المساعدات')
@section('content')
@include('partials.messages')
    <div class="details">
        <h1>المساعدة #{{ $aid->id }}</h1>
        <p><strong>اليتيم</strong> <a href="{{ route('orphans.show', $aid->orphan) }}">{{ $aid->orphan->full_name }}</a></p>
        <p><strong>الكفالة</strong> @include('partials.aid-links', ['association' => 'sponsorship'])</p>
        <p><strong>الاحتياج</strong> @include('partials.aid-links', ['association' => 'need'])</p>
        <p><strong>النوع</strong> {{ config('sanad.aid_type')[$aid->type] ?? $aid->type }}</p>
        <p><strong>القيمة</strong> @include('partials.money', ['money' => $aid->value])</p>
        <p><strong>تاريخ المساعدة</strong> <bdi dir="ltr">{{ $aid->aid_date ?? '—' }}</bdi></p>
        <p><strong>ملاحظات</strong> {{ $aid->notes ?? '—' }}</p>
        <a href="{{ route('aids.index') }}">العودة للقائمة</a>
        <a href="{{ route('aids.edit',$aid) }}">تعديل</a>
<form class="delete" method="post" action="{{ route('aids.destroy',$aid) }}" data-confirm="هل تريد حذف المساعدة رقم {{ $aid->id }}؟ لا يمكن التراجع عن الحذف.">
    @csrf
    @method('DELETE')
    <button class="danger">حذف</button>
</form>
    </div>
@endsection
