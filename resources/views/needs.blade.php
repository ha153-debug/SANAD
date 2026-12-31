@extends('layouts.app')
@section('title','الاحتياجات')
@section('content')
@include('partials.messages')
<div class="page-header">
    <h1>إدارة الاحتياجات</h1>
    <a class="button" href="{{ route('needs.create') }}">+ إضافة احتياج</a>
</div>
<div class="table-container">
    <table>
        <thead><tr><th>الرقم</th><th>اليتيم</th><th>النوع</th><th>الأولوية</th><th>الحالة</th><th>تاريخ التبليغ</th><th>الإجراءات</th></tr></thead>
        <tbody>
        @forelse($needs as $need)
            <tr>
                <td>{{ $need->id }}</td>
                <td>{{ $need->orphan->full_name }}</td>
                <td>{{ config('sanad.need_type')[$need->type] ?? $need->type }}</td>
                <td><span class="badge {{ $need->priority }}">{{ config('sanad.need_priority')[$need->priority] ?? $need->priority }}</span></td>
                <td><span class="badge {{ $need->status }}">{{ config('sanad.need_status')[$need->status] ?? $need->status }}</span></td>
                <td>{{ $need->reported_at }}</td>
                <td><a href="{{ route('needs.show',$need) }}">عرض</a>
                <a href="{{ route('needs.edit',$need) }}">تعديل</a>
<form class="delete" method="post" action="{{ route('needs.destroy',$need) }}" data-confirm="تأكيد حذف السجل؟">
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
@include('partials.pages',['rows'=>$needs])
@endsection
