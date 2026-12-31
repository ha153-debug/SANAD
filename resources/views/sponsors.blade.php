@extends('layouts.app')
@section('title','الكفلاء')
@section('content')
@include('partials.messages')
<div class="page-header">
    <h1>إدارة الكفلاء</h1>
    <a class="button" href="{{ route('sponsors.create') }}">+ إضافة كفيل</a>
</div>
@include('partials.filters', $search)
<div class="table-container" tabindex="0" role="region" aria-label="جدول النتائج">
    <table>
        <thead><tr><th>الرقم</th><th>الاسم</th><th>البريد الإلكتروني</th><th>الهاتف</th><th>الحالة</th><th>الإجراءات</th></tr></thead>
        <tbody>
        @forelse($sponsors as $sponsor)
            <tr>
                <td>{{ $sponsor->id }}</td>
                <td>{{ $sponsor->user?->name }}</td>
                <td>{{ $sponsor->user?->email }}</td>
                <td>{{ $sponsor->phone }}</td>
                <td><span class="badge {{ $sponsor->status }}">{{ config('sanad.sponsor_status')[$sponsor->status] ?? $sponsor->status }}</span></td>
                <td><a href="{{ route('sponsors.show',$sponsor) }}">عرض</a>
                <a href="{{ route('sponsors.edit',$sponsor) }}">تعديل</a>
<form class="delete" method="post" action="{{ route('sponsors.destroy',$sponsor) }}" data-confirm="هل تريد حذف ملف الكفيل رقم {{ $sponsor->id }} وحساب الدخول المرتبط به؟ لا يمكن التراجع عن الحذف.">
    @csrf
    @method('DELETE')
    <button class="danger">حذف</button>
</form></td>
            </tr>
        @empty
            <tr><td colspan="6">@include('partials.icon',['icon'=>'empty']) {{ $search['filtered'] ? 'لا توجد نتائج مطابقة. جرّب مسح الفلاتر.' : 'لا توجد سجلات لعرضها حاليًا' }}</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@include('partials.pages',['rows'=>$sponsors])
@endsection
