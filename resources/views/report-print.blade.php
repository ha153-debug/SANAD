<!doctype html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>تقرير سند {{ today()->toDateString() }}</title>
    <link rel="stylesheet" href="{{ asset('sanad.css') }}">
    <script defer src="{{ asset('sanad.js') }}"></script>
</head>
<body class="print-page">
    <div class="print-actions">
        <button type="button" id="print">طباعة أو حفظ PDF</button>
        <a class="button secondary" href="{{ route('reports', request()->query()) }}">العودة إلى التقارير</a>
    </div>
    <header>
        @include('partials.brand')
        <div>
            <h1>تقرير منصة سند</h1>
            <p>تاريخ الإصدار: <bdi dir="ltr">{{ today()->toDateString() }}</bdi></p>
            @foreach($summary as $label => $value)
                <p>{{ $label }}: <bdi>{{ $value }}</bdi></p>
            @endforeach
        </div>
    </header>
    <main>
        @foreach($tables as $table)
            <section>
                <h2>{{ $table['title'] }} ({{ $table['count'] }})</h2>
                @if($table['count'] > $limit)
                    <p>يعرض هذا التقرير أحدث {{ $limit }} سجل. استخدم ملف Excel للحصول على كل السجلات.</p>
                @endif
                <table>
                    <thead><tr>@foreach($table['columns'] as $heading => $type)<th>{{ $heading }}</th>@endforeach</tr></thead>
                    <tbody>
                    @forelse($table['rows'] as $row)
                        <tr>
                            @foreach(array_values($table['columns']) as $index => $type)
                                <td><bdi>{{ $row[$index] === null ? '—' : ($type === 'money' ? number_format((float) $row[$index], 2) : $row[$index]) }}</bdi></td>
                            @endforeach
                        </tr>
                    @empty
                        <tr><td colspan="{{ count($table['columns']) }}">لا توجد سجلات</td></tr>
                    @endforelse
                    </tbody>
                </table>
                @foreach($table['totals'] as $label => $amount)
                    <p class="total">{{ $label }}: <strong>{{ number_format($amount, 2) }} {{ config('sanad.currency') }}</strong></p>
                @endforeach
            </section>
        @endforeach
    </main>
    <footer>يحتوي التقرير على بيانات أطفال. احفظه في مكان آمن ولا تشاركه إلا مع المخوّلين.</footer>
</body>
</html>
