<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تسجيل الدخول | سند</title>
    <link rel="stylesheet" href="{{ asset('sanad.css') }}">
    <script defer src="{{ asset('sanad.js') }}"></script>
</head>
<body class="login">
    <main>
        <section>
            @include('partials.brand')
            <h1>تسجيل الدخول</h1>
            <p>أدخل بيانات حسابك للوصول إلى منصة سند.</p>
            @if($errors->any())
                <div role="alert">تعذّر تسجيل الدخول. تحقق من البريد وكلمة المرور وحالة الحساب.</div>
            @endif
            <form method="post" action="{{ route('login') }}">
                @csrf
                <label for="email">البريد الإلكتروني</label>
                <input id="email" type="email" name="email" required dir="ltr" autocomplete="username" value="{{ old('email') }}">
                <label for="password">كلمة المرور</label>
                <div class="password">
                    <input id="password" name="password" type="password" required autocomplete="current-password">
                    <button type="button" hidden aria-controls="password">إظهار</button>
                </div>
                <button type="submit">تسجيل الدخول @include('partials.icon',['icon'=>'arrow'])</button>
            </form>
            <a href="{{ url('/') }}">العودة إلى الرئيسية</a>
        </section>
        <div class="scene"><h2>معًا نرعى الأيتام</h2><p>منصة سند لإدارة الكفالات والمساعدات</p></div>
    </main>
</body>
</html>
