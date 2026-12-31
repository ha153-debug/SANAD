@extends('layouts.app')
@section('title','المساعدات')
@section('content')
@include('partials.messages')
<div class="page-header">
    <h1>إدارة المساعدات</h1>
    <a class="button" href="{{ route('aids.create') }}">+ إضافة مساعدة</a>
</div>
@include('partials.filters', $search)
<div class="table-container" tabindex="0" role="region" aria-label="جدول النتائج">
    <table>
        <thead><tr><th>الرقم</th><th>اليتيم</th><th>الكفالة</th><th>الاحتياج</th><th>النوع</th><th>القيمة</th><th>تاريخ المساعدة</th><th>الإجراءات</th></tr></thead>
        <tbody>
        @forelse($aids as $aid)
            <tr>
                <td>{{ $aid->id }}</td>
                <td><a href="{{ route('orphans.show', $aid->orphan) }}">{{ $aid->orphan->full_name }}</a></td>
                <td>@include('partials.aid-links', ['association' => 'sponsorship'])</td>
                <td>@include('partials.aid-links', ['association' => 'need'])</td>
                <td>{{ config('sanad.aid_type')[$aid->type] ?? $aid->type }}</td>
                <td>@include('partials.money', ['money' => $aid->value])</td>
                <td><bdi dir="ltr">{{ $aid->aid_date ?? '—' }}</bdi></td>
                <td><a href="{{ route('aids.show',$aid) }}">عرض</a>
                <a href="{{ route('aids.edit',$aid) }}">تعديل</a>
<form class="delete" method="post" action="{{ route('aids.destroy',$aid) }}" data-confirm="هل تريد حذف المساعدة رقم {{ $aid->id }}؟ لا يمكن التراجع عن الحذف.">
    @csrf
    @method('DELETE')
    <button class="danger">حذف</button>
</form></td>
            </tr>
        @empty
            <tr><td colspan="8">@include('partials.icon',['icon'=>'empty']) {{ $search['filtered'] ? 'لا توجد نتائج مطابقة. جرّب مسح الفلاتر.' : 'لا توجد سجلات لعرضها حاليًا' }}</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@include('partials.pages',['rows'=>$aids])
@endsection
