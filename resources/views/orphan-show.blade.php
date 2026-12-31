@extends('layouts.app')
@section('title','الأيتام')
@section('content')
@include('partials.messages')
    <div class="details">
        <h1>ملف اليتيم #{{ $orphan->id }}</h1>
        <p><strong>الاسم الكامل</strong> {{ $orphan->full_name }}</p>
        <p><strong>تاريخ الميلاد</strong> <bdi dir="ltr">{{ $orphan->birth_date ?? '—' }}</bdi></p>
        <p><strong>الجنس</strong> {{ config('sanad.orphan_gender')[$orphan->gender] ?? $orphan->gender }}</p>
        <p><strong>ولي الأمر</strong> {{ $orphan->guardian_name }}</p>
        <p><strong>هاتف ولي الأمر</strong> {{ $orphan->guardian_phone }}</p>
        <p><strong>المنطقة</strong> {{ $orphan->area }}</p>
        <p><strong>الحالة</strong> <span class="badge {{ $orphan->status }}">{{ config('sanad.orphan_status')[$orphan->status] ?? $orphan->status }}</span></p>
        <section class="related">
            <h2>الكفالات ({{ $orphan->sponsorships->count() }})</h2>
            @forelse($orphan->sponsorships as $item)
                <a href="{{ route('sponsorships.show', $item) }}"><span>{{ $item->sponsor->user->name }} · {{ config('sanad.sponsorship_type')[$item->type] ?? $item->type }} · @include('partials.money', ['money' => $item->amount])</span> <span class="badge {{ $item->status }}">{{ config('sanad.sponsorship_status')[$item->status] ?? $item->status }}</span></a>
            @empty
                <span class="none">لا توجد كفالات لهذا اليتيم.</span>
            @endforelse
        </section>
        <section class="related">
            <h2>الاحتياجات ({{ $orphan->needs->count() }})</h2>
            @forelse($orphan->needs as $item)
                <a href="{{ route('needs.show', $item) }}"><span>{{ config('sanad.need_type')[$item->type] ?? $item->type }} · {{ Str::limit($item->description, 60) }}</span> <span class="badge {{ $item->status }}">{{ config('sanad.need_status')[$item->status] ?? $item->status }}</span></a>
            @empty
                <span class="none">لا توجد احتياجات مسجلة.</span>
            @endforelse
        </section>
        <section class="related">
            <h2>المساعدات ({{ $orphan->aids->count() }})</h2>
            @forelse($orphan->aids as $item)
                <a href="{{ route('aids.show', $item) }}"><span>{{ config('sanad.aid_type')[$item->type] ?? $item->type }} · @include('partials.money', ['money' => $item->value])</span> <bdi dir="ltr">{{ $item->aid_date }}</bdi></a>
            @empty
                <span class="none">لا توجد مساعدات مسجلة.</span>
            @endforelse
        </section>
        <a href="{{ route('orphans.index') }}">العودة للقائمة</a>
        <a href="{{ route('orphans.edit',$orphan) }}">تعديل</a>
<form class="delete" method="post" action="{{ route('orphans.destroy',$orphan) }}" data-confirm="هل تريد حذف ملف اليتيم رقم {{ $orphan->id }}؟ لا يمكن التراجع عن الحذف.">
    @csrf
    @method('DELETE')
    <button class="danger">حذف</button>
</form>
    </div>
@endsection
