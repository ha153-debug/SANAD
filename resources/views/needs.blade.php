@extends('layouts.app')
@section('title','الاحتياجات')
@section('content')
@include('partials.messages')
<div class="page-header">
    <h1>إدارة الاحتياجات</h1>
    <a class="button" href="{{ route('needs.create') }}">+ إضافة احتياج</a>
</div>
@include('partials.filters', $search)
<div class="table-container" tabindex="0" role="region" aria-label="جدول النتائج">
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
                <td><bdi dir="ltr">{{ $need->reported_at ?? '—' }}</bdi></td>
                <td><a href="{{ route('needs.show',$need) }}">عرض</a>
                <a href="{{ route('needs.edit',$need) }}">تعديل</a>
<form class="delete" method="post" action="{{ route('needs.destroy',$need) }}" data-confirm="هل تريد حذف الاحتياج رقم {{ $need->id }}؟ لا يمكن التراجع عن الحذف.">
    @csrf
    @method('DELETE')
    <button class="danger">حذف</button>
</form></td>
            </tr>
        @empty
            <tr><td colspan="7">@include('partials.icon',['icon'=>'empty']) {{ $search['filtered'] ? 'لا توجد نتائج مطابقة. جرّب مسح الفلاتر.' : 'لا توجد سجلات لعرضها حاليًا' }}</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@include('partials.pages',['rows'=>$needs])
@endsection
