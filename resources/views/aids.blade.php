@extends('layouts.app')
@section('title','المساعدات')
@section('content')
@include('partials.messages')
<div class="page-header">
    <h1>إدارة المساعدات</h1>
    <a class="button" href="{{ route('aids.create') }}">+ إضافة مساعدة</a>
</div>
<div class="table-container">
    <table>
        <thead><tr><th>الرقم</th><th>اليتيم</th><th>الكفالة</th><th>الاحتياج</th><th>النوع</th><th>القيمة</th><th>تاريخ المساعدة</th><th>الإجراءات</th></tr></thead>
        <tbody>
        @forelse($aids as $aid)
            <tr>
                <td>{{ $aid->id }}</td>
                <td>{{ $aid->orphan->full_name }}</td>
                <td>{{ $aid->sponsorship_id ?? '—' }}</td>
                <td>{{ $aid->need_id ?? '—' }}</td>
                <td>{{ config('sanad.aid_type')[$aid->type] ?? $aid->type }}</td>
                <td>{{ $aid->value }}</td>
                <td>{{ $aid->aid_date }}</td>
                <td><a href="{{ route('aids.show',$aid) }}">عرض</a>
                <a href="{{ route('aids.edit',$aid) }}">تعديل</a>
<form class="delete" method="post" action="{{ route('aids.destroy',$aid) }}" data-confirm="تأكيد حذف السجل؟">
    @csrf
    @method('DELETE')
    <button class="danger">حذف</button>
</form></td>
            </tr>
        @empty
            <tr><td colspan="8">@include('partials.icon',['icon'=>'empty']) لا توجد سجلات لعرضها حاليًا</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@include('partials.pages',['rows'=>$aids])
@endsection
