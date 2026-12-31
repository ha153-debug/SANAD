<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | سند</title>
    <link rel="stylesheet" href="{{ asset('sanad.css') }}">
    <script defer src="{{ asset('sanad.js') }}"></script>
</head>
<body>
    @php($portal = request()->is('sponsor/*'))
    <a class="skip" href="#main">انتقل إلى المحتوى</a>
    @include($portal ? 'partials.sponsor-sidebar' : 'partials.sidebar')
    <div class="workspace">
        <header class="top">
            <button class="menu" aria-controls="sidebar" aria-expanded="false" aria-label="القائمة الرئيسية">@include('partials.icon',['icon'=>'menu'])</button>
            <strong>{{ $portal ? 'بوابة الكفيل' : 'لوحة الإدارة' }}</strong>
            <span class="date">@include('partials.icon',['icon'=>'calendar']) {{ now()->locale('ar')->translatedFormat('l، j F Y') }}</span>
            <div class="identity"><b>{{ mb_substr(auth()->user()->name,0,1) }}</b>
                <div>
                    <bdi>{{ auth()->user()->name }}</bdi>
                    @php($roleLabel = $portal ? 'كفيل' : 'مسؤول النظام')
                    @if(auth()->user()->name !== $roleLabel)
                        <small>{{ $roleLabel }}</small>
                    @endif
                </div>
            </div>
        </header>
        <main id="main">@yield('content')</main>
    </div>
</body>
</html>
