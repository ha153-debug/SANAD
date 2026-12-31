@extends('layouts.sponsor')
@section('title','تفاصيل اليتيم')
@section('content')
<div class="details">
    <h1>تفاصيل اليتيم المكفول</h1>
    <p class="notice">المعلومات المعروضة محدودة لحماية خصوصية اليتيم.</p>
    <p>رمز اليتيم — OR-{{ $child->id }}</p>
    <p>الجنس — {{ config('sanad.orphan_gender')[$child->gender] }}</p>
    <p>العمر — {{ \Carbon\Carbon::parse($child->birth_date)->age }} سنة</p>
    <a href="{{ url('/sponsor/orphans') }}">العودة للأيتام</a>
</div>
@endsection
