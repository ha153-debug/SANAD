@extends('layouts.sponsor')
@section('title','الأيتام')
@section('content')
<div class="page-header"><h1>الأيتام</h1><span>عرض فقط</span></div>
<div class="table-container">
<table>
    <thead><tr><th>رمز اليتيم</th><th>الجنس</th><th>الحالة</th></tr></thead>
    <tbody>
    @forelse($rows as $row)
        <tr>
            <td><a href="{{ url('/sponsor/orphans/'.$row->id) }}">OR-{{ $row->id }}</a></td>
            <td>{{ config('sanad.orphan_gender')[$row->gender] ?? '—' }}</td>
            <td><span class="badge {{ $row->status }}">{{ config('sanad.orphan_status')[$row->status] ?? '—' }}</span></td>
        </tr>
    @empty
        <tr><td colspan="3">@include('partials.icon',['icon'=>'empty']) لا توجد سجلات لعرضها حاليًا</td></tr>
    @endforelse
    </tbody>
</table>
</div>
@include('partials.pages')
@endsection
