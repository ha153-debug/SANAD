<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>سند | منصة إدارة كفالات الأيتام</title>
    <link rel="stylesheet" href="{{ asset('home.css') }}">
</head>
<body id="top">
<header>
    <div class="wrap bar">
        <a href="#top" aria-label="سند، الرئيسية">@include('partials.brand')</a>
        <nav aria-label="أقسام الصفحة">
            <a href="#about">عن المنصة</a>
            <a href="#services">الخدمات</a>
            <a href="#privacy">الخصوصية</a>
        </nav>
        <a class="button" href="{{ route('login') }}">تسجيل الدخول @include('partials.icon', ['icon' => 'arrow'])</a>
    </div>
</header>
<main>
    <section class="hero">
        <div class="wrap">
            <div class="label">منصة سند لإدارة كفالات الأيتام</div>
            <h1>معًا نصنع مستقبلًا <span>أفضل للأيتام</span></h1>
            <p>نساعد الجمعيات والكفلاء في قطاع غزة على متابعة الكفالات وتنسيق المساعدات وفق احتياجات كل طفل.</p>
            <a class="button" href="{{ route('login') }}">تسجيل الدخول @include('partials.icon', ['icon' => 'arrow'])</a>
        </div>
    </section>
    <div class="wrap">
        <section id="about">
            <div>
                <div class="label">عن المنصة</div>
                <h2>رعاية تبدأ بفهم الاحتياج</h2>
            </div>
            <p>تجمع سند سجلات الكفالات والاحتياجات والمساعدات في مكان واحد. يستطيع فريق الجمعية معرفة ما وصل إلى الطفل وما زال يحتاج إليه، ويتابع الكفيل من بوابته رعاية من يكفلهم.</p>
        </section>
        <section id="services">
            <h2>خدمات سند</h2>
            <div class="grid">
                @foreach ([
                    ['orphans', 'إدارة الأيتام', 'تنظيم ملفات الأطفال وتحديث بيانات الرعاية.'],
                    ['sponsorships', 'الكفالات', 'ربط الكفيل بالطفل ومتابعة حالة الكفالة.'],
                    ['needs', 'الاحتياجات', 'تحديد احتياجات كل طفل وترتيبها حسب الأولوية.'],
                    ['aids', 'المساعدات', 'توثيق المساعدات النقدية والعينية وتاريخ تقديمها.'],
                    ['reports', 'التقارير', 'مراجعة نشاط الجمعية خلال فترة يحددها الفريق.'],
                ] as [$icon, $title, $description])
                    <article>
                        @include('partials.icon', ['icon' => $icon])
                        <h3>{{ $title }}</h3>
                        <p>{{ $description }}</p>
                    </article>
                @endforeach
            </div>
        </section>
        <section id="privacy">
            @include('partials.icon', ['icon' => 'lock'])
            <div>
                <h2>خصوصية الأطفال وأمان البيانات</h2>
                <p>تبقى ملفات الأطفال والتقارير داخل المنصة. بعد تسجيل الدخول، تحدّد صلاحيات الحساب ما يمكن لصاحبه عرضه أو تعديله.</p>
            </div>
        </section>
    </div>
</main>
<footer class="wrap bar">
    @include('partials.brand')
    <small>© منصة سند لإدارة كفالات الأيتام</small>
    <a href="#top">العودة للأعلى ↑</a>
</footer>
</body>
</html>
