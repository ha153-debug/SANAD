@extends('layouts.app')
@section('title','الأيتام')
@section('content')
@include('partials.messages')
<div class="page-header">
    <h1>إدارة الأيتام</h1>
    <a class="button" href="{{ route('orphans.create') }}">+ إضافة يتيم</a>
</div>
<div class="table-container">
    <table>
        <thead><tr><th>الرقم</th><th>الاسم الكامل</th><th>تاريخ الميلاد</th><th>الجنس</th><th>المنطقة</th><th>الحالة</th><th>الإجراءات</th></tr></thead>
        <tbody>
        @forelse($orphans as $orphan)
            <tr>
                <td>{{ $orphan->id }}</td>
                <td>{{ $orphan->full_name }}</td>
                <td>{{ $orphan->birth_date }}</td>
                <td>{{ config('sanad.orphan_gender')[$orphan->gender] ?? $orphan->gender }}</td>
                <td>{{ $orphan->area }}</td>
                <td><span class="badge {{ $orphan->status }}">{{ config('sanad.orphan_status')[$orphan->status] ?? $orphan->status }}</span></td>
                <td><a href="{{ route('orphans.show',$orphan) }}">عرض</a>
                <a href="{{ route('orphans.edit',$orphan) }}">تعديل</a>
<form class="delete" method="post" action="{{ route('orphans.destroy',$orphan) }}" data-confirm="تأكيد حذف السجل؟">
    @csrf
    @method('DELETE')
    <button class="danger">حذف</button>
</form></td>
            </tr>
        @empty
            <tr><td colspan="7">@include('partials.icon',['icon'=>'empty']) لا توجد سجلات لعرضها حاليًا</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@include('partials.pages',['rows'=>$orphans])
@endsection
