@extends('layouts.sponsor')
@section('title','لوحة التحكم')
@section('content')
    @include('partials.overview',['prefix'=>'sponsor/'])
    <div class="notice">
        @include('partials.icon',['icon'=>'lock'])
        لحماية الخصوصية، تظهر رموز الأيتام بدلًا من أسمائهم. تشمل هذه الصفحة كفالاتك السارية فقط.
    </div>
    @unless($counts['sponsorships'])
        <p class="panel empty">لا توجد كفالات نشطة حاليًا.</p>
    @endunless
@endsection
