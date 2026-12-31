@extends('layouts.sponsor')
@section('title','الكفالات')
@section('content')
<div class="page-header"><h1>الكفالات</h1><span>عرض فقط</span></div>
<div class="table-container">
<table>
    <thead><tr><th>رمز اليتيم</th><th>النوع</th><th>المبلغ</th><th>تاريخ البدء</th><th>تاريخ الانتهاء</th><th>الحالة</th></tr></thead>
    <tbody>
    @forelse($rows as $row)
        <tr>
            <td><a href="{{ url('/sponsor/orphans/'.$row->orphan_id) }}">OR-{{ $row->orphan_id }}</a></td>
            <td>{{ config('sanad.sponsorship_type')[$row->type] ?? '—' }}</td>
            <td>{{ $row->amount ?? '—' }}</td>
            <td>{{ $row->start_date ?? '—' }}</td>
            <td>{{ $row->end_date ?? '—' }}</td>
            <td><span class="badge {{ $row->status }}">{{ config('sanad.sponsorship_status')[$row->status] ?? '—' }}</span></td>
        </tr>
    @empty
        <tr><td colspan="6">@include('partials.icon',['icon'=>'empty']) لا توجد سجلات لعرضها حاليًا</td></tr>
    @endforelse
    </tbody>
</table>
</div>
@include('partials.pages')
@endsection
