<!DOCTYPE html>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="{{ asset('home.css') }}">
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>منصة سند</title>
</head>
<body>

    <nav>
        <strong>سند | SANAD</strong>

        <div>
            <a href="{{ url('/') }}">الرئيسية</a>
            <a href="#about">عن المنصة</a>
        </div>
        <a href="{{ url('/login') }}">تسجيل الدخول</a>
    </nav>

    <section class="hero">
        <h1>سند | SANAD</h1>
        <h2>منصة إدارة كفالات الأيتام</h2>
        <p>نحو مستقبل أفضل للأيتام في قطاع غزة.</p>
    </section>

    <section id="about">
        <h2>عن المنصة</h2>
        <p>منصة تساعد الجمعية على تنظيم الكفالات والمساعدات ومتابعة احتياجات الأيتام.</p>
    </section>

</body>
</html>
