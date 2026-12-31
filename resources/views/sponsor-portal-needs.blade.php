@extends('layouts.sponsor')
@section('title','الاحتياجات')
@section('content')
<div class="page-header"><h1>الاحتياجات</h1><span>عرض فقط</span></div>
<div class="table-container">
<table>
    <thead><tr><th>رمز اليتيم</th><th>النوع</th><th>الأولوية</th><th>الحالة</th><th>تاريخ التبليغ</th></tr></thead>
    <tbody>
    @forelse($rows as $row)
        <tr>
            <td><a href="{{ url('/sponsor/orphans/'.$row->orphan_id) }}">OR-{{ $row->orphan_id }}</a></td>
            <td>{{ config('sanad.need_type')[$row->type] ?? '—' }}</td>
            <td><span class="badge {{ $row->priority }}">{{ config('sanad.need_priority')[$row->priority] ?? '—' }}</span></td>
            <td><span class="badge {{ $row->status }}">{{ config('sanad.need_status')[$row->status] ?? '—' }}</span></td>
            <td>{{ $row->reported_at ?? '—' }}</td>
        </tr>
    @empty
        <tr><td colspan="5">@include('partials.icon',['icon'=>'empty']) لا توجد سجلات لعرضها حاليًا</td></tr>
    @endforelse
    </tbody>
</table>
</div>
@include('partials.pages')
@endsection
