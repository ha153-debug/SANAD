@extends('layouts.sponsor')
@section('title','المساعدات')
@section('content')
<div class="page-header"><h1>المساعدات</h1><span>عرض فقط</span></div>
@include('partials.messages')
@include('partials.filters', $search)
<div class="table-container" tabindex="0" role="region" aria-label="جدول النتائج">
<table>
    <thead><tr><th>رمز اليتيم</th><th>النوع</th><th>القيمة</th><th>تاريخ المساعدة</th></tr></thead>
    <tbody>
    @forelse($rows as $row)
        <tr>
            <td><a href="{{ url('/sponsor/orphans/'.$row->orphan_id) }}">OR-{{ $row->orphan_id }}</a></td>
            <td>{{ config('sanad.aid_type')[$row->type] ?? '—' }}</td>
            <td>@include('partials.money', ['money' => $row->value])</td>
            <td><bdi dir="ltr">{{ $row->aid_date ?? '—' }}</bdi></td>
        </tr>
    @empty
        <tr><td colspan="4">@include('partials.icon',['icon'=>'empty']) {{ $search['filtered'] ? 'لا توجد نتائج مطابقة. جرّب مسح الفلاتر.' : 'لا توجد سجلات لعرضها حاليًا' }}</td></tr>
    @endforelse
    </tbody>
</table>
</div>
@include('partials.pages')
@endsection
