@extends('layouts.sponsor')
@section('title','الأيتام')
@section('content')
<div class="page-header"><h1>الأيتام</h1><span>عرض فقط</span></div>
@include('partials.messages')
@include('partials.filters', $search)
<div class="table-container" tabindex="0" role="region" aria-label="جدول النتائج">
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
        <tr><td colspan="3">@include('partials.icon',['icon'=>'empty']) {{ $search['filtered'] ? 'لا توجد نتائج مطابقة. جرّب مسح الفلاتر.' : 'لا توجد سجلات لعرضها حاليًا' }}</td></tr>
    @endforelse
    </tbody>
</table>
</div>
@include('partials.pages')
@endsection
