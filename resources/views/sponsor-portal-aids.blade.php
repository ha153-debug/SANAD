@extends('layouts.sponsor')
@section('title','المساعدات')
@section('content')
<div class="page-header"><h1>المساعدات</h1><span>عرض فقط</span></div>
<div class="table-container">
<table>
    <thead><tr><th>رمز اليتيم</th><th>النوع</th><th>القيمة</th><th>تاريخ المساعدة</th></tr></thead>
    <tbody>
    @forelse($rows as $row)
        <tr>
            <td><a href="{{ url('/sponsor/orphans/'.$row->orphan_id) }}">OR-{{ $row->orphan_id }}</a></td>
            <td>{{ config('sanad.aid_type')[$row->type] ?? '—' }}</td>
            <td>{{ $row->value ?? '—' }}</td>
            <td>{{ $row->aid_date ?? '—' }}</td>
        </tr>
    @empty
        <tr><td colspan="4">@include('partials.icon',['icon'=>'empty']) لا توجد سجلات لعرضها حاليًا</td></tr>
    @endforelse
    </tbody>
</table>
</div>
@include('partials.pages')
@endsection
