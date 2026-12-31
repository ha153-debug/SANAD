@extends('layouts.app')
@section('title','لوحة التحكم')
@section('content')
    @include('partials.overview',['prefix'=>''])
    <div class="columns">
        <section class="panel">
            <div class="section-title">
                <h2>أحدث المساعدات</h2>
                <a href="{{ route('aids.index') }}">عرض الكل @include('partials.icon',['icon'=>'arrow'])</a>
            </div>
            <div class="table-container">
                <table>
                    <thead><tr><th>اليتيم</th><th>نوع المساعدة</th><th>التاريخ</th><th>القيمة</th></tr></thead>
                    <tbody>
                    @forelse($recentAids as $aid)
                        <tr>
                            <td><a href="{{ route('aids.show',$aid) }}">{{ $aid->orphan->full_name }}</a></td>
                            <td>{{ config('sanad.aid_type')[$aid->type] ?? $aid->type }}</td>
                            <td><bdi dir="ltr">{{ $aid->aid_date ?? '—' }}</bdi></td>
                            <td>@include('partials.money', ['money' => $aid->value])</td>
                        </tr>
                    @empty
                        <tr><td colspan="4">لم تُسجّل مساعدات بعد</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </section>
        <section class="panel shortcuts">
            <h2>إجراءات سريعة</h2>
            @foreach(['orphans'=>'إضافة يتيم','sponsors'=>'إضافة كفيل','sponsorships'=>'إنشاء كفالة','aids'=>'تسجيل مساعدة','needs'=>'تسجيل احتياج'] as $key=>$label)
                <a href="{{ route($key.'.create') }}">@include('partials.icon',['icon'=>'add']) {{ $label }}</a>
            @endforeach
        </section>
    </div>
@endsection
