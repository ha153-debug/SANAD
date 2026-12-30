@extends('layouts.app')

@section('title', 'التقارير')

@section('styles')
    <style>
        .report-links { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 22px; }
        .report-links a { background: white; color: #176b52; padding: 9px 13px; border-radius: 6px; text-decoration: none; border: 1px solid #d6e5df; }
        .report-filter { background: white; padding: 18px; border-radius: 10px; margin-bottom: 24px; box-shadow: 0 3px 10px #00000010; }
        .filter-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; align-items: end; }
        .filter-grid label { margin-top: 0; }
        .report-section { margin-top: 30px; scroll-margin-top: 20px; }
        .report-section h2 { color: #176b52; font-size: 22px; }
        .report-summary { color: #666; margin-top: -8px; }
        @media (max-width: 768px) { .filter-grid { grid-template-columns: 1fr; } .report-links a { flex: 1 1 45%; text-align: center; } }
    </style>
@endsection

@section('content')
    <div class="page-header">
        <h1>التقارير</h1>
        <span>عرض التقارير داخل النظام</span>
    </div>

    <div class="report-links">
        <a href="#orphans-report">تقرير الأيتام</a>
        <a href="#sponsors-report">تقرير الكفلاء</a>
        <a href="#sponsorships-report">تقرير الكفالات</a>
        <a href="#needs-report">تقرير الاحتياجات</a>
        <a href="#aids-report">تقرير المساعدات</a>
    </div>

    <div class="card-grid">
        <div class="card"><h3>الأيتام</h3><h2>2</h2></div>
        <div class="card"><h3>الكفلاء</h3><h2>1</h2></div>
        <div class="card"><h3>الكفالات النشطة</h3><h2>1</h2></div>
        <div class="card"><h3>الاحتياجات المفتوحة</h3><h2>1</h2></div>
        <div class="card"><h3>المساعدات</h3><h2>1</h2></div>
    </div>

    <div class="report-filter">
        <h2>فلاتر التقارير</h2>
        <div class="filter-grid">
            <div>
                <label for="report_type">نوع التقرير</label>
                <select id="report_type" name="report_type">
                    <option>كل التقارير</option>
                    <option>الأيتام</option>
                    <option>الكفلاء</option>
                    <option>الكفالات</option>
                    <option>الاحتياجات</option>
                    <option>المساعدات</option>
                </select>
            </div>
            <div>
                <label for="report_status">الحالة</label>
                <select id="report_status" name="report_status">
                    <option>كل الحالات</option>
                    <option>نشط / مفتوح</option>
                    <option>مكتمل</option>
                    <option>متوقف</option>
                </select>
            </div>
            <div>
                <label for="from_date">من تاريخ</label>
                <input id="from_date" type="date" name="from_date">
            </div>
            <div>
                <label for="to_date">إلى تاريخ</label>
                <input id="to_date" type="date" name="to_date">
            </div>
        </div>
        <br>
        <button type="button" disabled>تطبيق الفلاتر</button>
        <small>الفلاتر جاهزة للتفعيل عند ربط قاعدة البيانات.</small>
    </div>

    <section id="orphans-report" class="report-section">
        <h2>تقرير الأيتام</h2>
        <p class="report-summary">إجمالي الأيتام: 2 | الأيتام النشطون: 2</p>
        <div class="table-container"><table><thead><tr><th>الرقم</th><th>تاريخ الميلاد</th><th>الجنس</th><th>المنطقة</th><th>الحالة</th></tr></thead><tbody><tr><td>1</td><td>2016-05-12</td><td>ذكر</td><td>منطقة تجريبية</td><td>نشط</td></tr></tbody></table></div>
    </section>

    <section id="sponsors-report" class="report-section">
        <h2>تقرير الكفلاء</h2>
        <p class="report-summary">إجمالي الكفلاء: 1 | الكفلاء النشطون: 1</p>
        <div class="table-container"><table><thead><tr><th>الرقم</th><th>اسم الكفيل</th><th>البريد الإلكتروني</th><th>الهاتف</th><th>الحالة</th></tr></thead><tbody><tr><td>1</td><td>كفيل تجريبي</td><td>example@test.com</td><td>0590000000</td><td>نشط</td></tr></tbody></table></div>
    </section>

    <section id="sponsorships-report" class="report-section">
        <h2>تقرير الكفالات</h2>
        <p class="report-summary">إجمالي الكفالات: 2 | الكفالات النشطة: 1</p>
        <div class="table-container"><table><thead><tr><th>الرقم</th><th>اليتيم</th><th>الكفيل</th><th>النوع</th><th>المبلغ</th><th>الحالة</th></tr></thead><tbody><tr><td>1</td><td>OR-001</td><td>كفيل تجريبي</td><td>شهرية</td><td>100</td><td>نشطة</td></tr><tr><td>2</td><td>OR-002</td><td>كفيل تجريبي</td><td>لمرة واحدة</td><td>250</td><td>مكتملة</td></tr></tbody></table></div>
    </section>

    <section id="needs-report" class="report-section">
        <h2>تقرير الاحتياجات</h2>
        <p class="report-summary">إجمالي الاحتياجات: 1 | الاحتياجات المفتوحة: 1</p>
        <div class="table-container"><table><thead><tr><th>الرقم</th><th>رقم اليتيم</th><th>النوع</th><th>الأولوية</th><th>الحالة</th><th>تاريخ التبليغ</th></tr></thead><tbody><tr><td>1</td><td>1</td><td>تعليمي</td><td>عالية</td><td>مفتوح</td><td>2026-01-01</td></tr></tbody></table></div>
    </section>

    <section id="aids-report" class="report-section">
        <h2>تقرير المساعدات</h2>
        <p class="report-summary">إجمالي المساعدات: 1 | قيمة المساعدات التجريبية: 150</p>
        <div class="table-container"><table><thead><tr><th>الرقم</th><th>النوع</th><th>القيمة</th><th>تاريخ المساعدة</th><th>رقم اليتيم</th><th>الارتباط</th></tr></thead><tbody><tr><td>1</td><td>غذائية</td><td>150</td><td>2026-01-01</td><td>1</td><td>مستقلة</td></tr></tbody></table></div>
    </section>
@endsection
