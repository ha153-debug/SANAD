<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} | سند</title>
    <link rel="stylesheet" href="{{ asset('sanad.css') }}">
</head>
<body class="error-page">
    <main>
        @include('partials.brand')
        <p class="error-code">{{ $code }}</p>
        <h1>{{ $title }}</h1>
        <p>{{ $message }}</p>
        <a class="button" href="{{ url($code === 419 ? '/login' : '/') }}">
            {{ $code === 419 ? 'العودة لتسجيل الدخول' : 'العودة للرئيسية' }}
        </a>
    </main>
</body>
</html>
