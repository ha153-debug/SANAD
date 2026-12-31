@extends('layouts.app')
@section('title','الكفالات')
@section('content')
@include('partials.messages')
<div class="page-header">
    <h1>إدارة الكفالات</h1>
    <a class="button" href="{{ route('sponsorships.create') }}">+ إضافة كفالة</a>
</div>
<div class="table-container">
    <table>
        <thead><tr><th>الرقم</th><th>اليتيم</th><th>الكفيل</th><th>النوع</th><th>المبلغ</th><th>تاريخ البدء</th><th>تاريخ الانتهاء</th><th>الحالة</th><th>الإجراءات</th></tr></thead>
        <tbody>
        @forelse($sponsorships as $sponsorship)
            <tr>
                <td>{{ $sponsorship->id }}</td>
                <td>{{ $sponsorship->orphan->full_name }}</td>
                <td>{{ $sponsorship->sponsor->user->name }}</td>
                <td>{{ config('sanad.sponsorship_type')[$sponsorship->type] ?? $sponsorship->type }}</td>
                <td>{{ $sponsorship->amount }}</td>
                <td>{{ $sponsorship->start_date }}</td>
                <td>{{ $sponsorship->end_date }}</td>
                <td><span class="badge {{ $sponsorship->status }}">{{ config('sanad.sponsorship_status')[$sponsorship->status] ?? $sponsorship->status }}</span></td>
                <td><a href="{{ route('sponsorships.show',$sponsorship) }}">عرض</a>
                <a href="{{ route('sponsorships.edit',$sponsorship) }}">تعديل</a>
<form class="delete" method="post" action="{{ route('sponsorships.destroy',$sponsorship) }}" data-confirm="تأكيد حذف السجل؟">
    @csrf
    @method('DELETE')
    <button class="danger">حذف</button>
</form></td>
            </tr>
        @empty
            <tr><td colspan="9">@include('partials.icon',['icon'=>'empty']) لا توجد سجلات لعرضها حاليًا</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@include('partials.pages',['rows'=>$sponsorships])
@endsection
