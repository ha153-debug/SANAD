@extends('layouts.app')
@section('title','الكفالات')
@section('content')
@include('partials.messages')
<div class="page-header">
    <h1>إدارة الكفالات</h1>
    <a class="button" href="{{ route('sponsorships.create') }}">+ إضافة كفالة</a>
</div>
@include('partials.filters', $search)
<div class="table-container" tabindex="0" role="region" aria-label="جدول النتائج">
    <table>
        <thead><tr><th>الرقم</th><th>اليتيم</th><th>الكفيل</th><th>النوع</th><th>المبلغ</th><th>تاريخ البدء</th><th>تاريخ الانتهاء</th><th>الحالة</th><th>الإجراءات</th></tr></thead>
        <tbody>
        @forelse($sponsorships as $sponsorship)
            <tr>
                <td>{{ $sponsorship->id }}</td>
                <td>{{ $sponsorship->orphan->full_name }}</td>
                <td>{{ $sponsorship->sponsor->user->name }}</td>
                <td>{{ config('sanad.sponsorship_type')[$sponsorship->type] ?? $sponsorship->type }}</td>
                <td>@include('partials.money', ['money' => $sponsorship->amount])</td>
                <td><bdi dir="ltr">{{ $sponsorship->start_date ?? '—' }}</bdi></td>
                <td><bdi dir="ltr">{{ $sponsorship->end_date ?? '—' }}</bdi></td>
                <td><span class="badge {{ $sponsorship->status }}">{{ config('sanad.sponsorship_status')[$sponsorship->status] ?? $sponsorship->status }}</span></td>
                <td><a href="{{ route('sponsorships.show',$sponsorship) }}">عرض</a>
                <a href="{{ route('sponsorships.edit',$sponsorship) }}">تعديل</a>
<form class="delete" method="post" action="{{ route('sponsorships.destroy',$sponsorship) }}" data-confirm="هل تريد حذف الكفالة رقم {{ $sponsorship->id }}؟ لا يمكن التراجع عن الحذف.">
    @csrf
    @method('DELETE')
    <button class="danger">حذف</button>
</form></td>
            </tr>
        @empty
            <tr><td colspan="9">@include('partials.icon',['icon'=>'empty']) {{ $search['filtered'] ? 'لا توجد نتائج مطابقة. جرّب مسح الفلاتر.' : 'لا توجد سجلات لعرضها حاليًا' }}</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@include('partials.pages',['rows'=>$sponsorships])
@endsection
