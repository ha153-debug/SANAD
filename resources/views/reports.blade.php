@extends('layouts.app')

@section('title', 'التقارير')



@section('content')
    <div class="page-header">
        <h1>التقارير</h1>
        <div class="report-actions">
            <a class="button secondary" href="{{ route('reports.print', request()->query()) }}">طباعة أو PDF</a>
            <a class="button" href="{{ route('reports.export', request()->query()) }}">تنزيل Excel</a>
        </div>
    </div>

    @include('partials.messages')
    <form class="report-filter" method="get" action="{{ url('/reports') }}">
        <div class="filter-grid">
            <label>نوع التقرير
                <select name="report_type">
                    <option value="">كل التقارير</option>
                    @foreach(\App\Support\ReportTable::TITLES as $key=>$title)
                        <option value="{{ $key }}" @selected(request('report_type')==$key)>{{ $title }}</option>
                    @endforeach
                </select>
            </label>
            <label>الحالة
                <select name="report_status">
                    <option value="">كل الحالات</option>
                    @foreach($statuses as $key=>$title)
                        <option value="{{ $key }}" @selected(request('report_status')==$key)>{{ $title }}</option>
                    @endforeach
                </select>
            </label>
            <label>من تاريخ الإدخال<input name="from_date" type="date" value="{{ request('from_date') }}"></label>
            <label>إلى تاريخ الإدخال<input name="to_date" type="date" value="{{ request('to_date') }}"></label>
        </div>
        <p>لا ينطبق فلتر الحالة على المساعدات.</p>
        <button>تطبيق الفلاتر</button> <a href="{{ url('/reports') }}">مسح الفلاتر</a>
    </form>
    @isset($reports['orphans'])
    <section class="report-section">
        <h2>تقرير الأيتام ({{ $reports['orphans']->total() }})</h2>
        <div class="table-container"><table>
            <thead><tr><th>الرقم</th><th>الاسم الكامل</th><th>تاريخ الميلاد</th><th>الجنس</th><th>المنطقة</th><th>الحالة</th></tr></thead>
            <tbody>
            @forelse($reports['orphans'] as $row)
                <tr>
                    <td><a href="{{ route('orphans.show',$row) }}">{{ $row->id }}</a></td>
                    <td>{{ $row->full_name ?? '—' }}</td>
                    <td><bdi dir="ltr">{{ $row->birth_date ?? '—' }}</bdi></td>
                    <td>{{ config('sanad.orphan_gender')[$row->gender] ?? $row->gender }}</td>
                    <td>{{ $row->area ?? '—' }}</td>
                    <td><span class="badge {{ $row->status }}">{{ config('sanad.orphan_status')[$row->status] ?? $row->status }}</span></td>
                </tr>
            @empty
                <tr><td colspan="6">@include('partials.icon',['icon'=>'empty']) لا توجد نتائج تطابق الفلاتر المحددة</td></tr>
            @endforelse
            </tbody>
        </table></div>
        @include('partials.pages',['rows'=>$reports['orphans']])
    </section>
    @endisset
    @isset($reports['sponsors'])
    <section class="report-section">
        <h2>تقرير الكفلاء ({{ $reports['sponsors']->total() }})</h2>
        <div class="table-container"><table>
            <thead><tr><th>الرقم</th><th>الاسم</th><th>البريد الإلكتروني</th><th>الهاتف</th><th>الحالة</th></tr></thead>
            <tbody>
            @forelse($reports['sponsors'] as $row)
                <tr>
                    <td><a href="{{ route('sponsors.show',$row) }}">{{ $row->id }}</a></td>
                    <td>{{ $row->user->name ?? '—' }}</td>
                    <td>{{ $row->user->email ?? '—' }}</td>
                    <td>{{ $row->phone ?? '—' }}</td>
                    <td><span class="badge {{ $row->status }}">{{ config('sanad.sponsor_status')[$row->status] ?? $row->status }}</span></td>
                </tr>
            @empty
                <tr><td colspan="5">@include('partials.icon',['icon'=>'empty']) لا توجد نتائج تطابق الفلاتر المحددة</td></tr>
            @endforelse
            </tbody>
        </table></div>
        @include('partials.pages',['rows'=>$reports['sponsors']])
    </section>
    @endisset
    @isset($reports['sponsorships'])
    <section class="report-section">
        <h2>تقرير الكفالات ({{ $reports['sponsorships']->total() }})</h2>
        <div class="table-container"><table>
            <thead><tr><th>الرقم</th><th>اليتيم</th><th>الكفيل</th><th>النوع</th><th>المبلغ</th><th>تاريخ البدء</th><th>تاريخ الانتهاء</th><th>الحالة</th></tr></thead>
            <tbody>
            @forelse($reports['sponsorships'] as $row)
                <tr>
                    <td><a href="{{ route('sponsorships.show',$row) }}">{{ $row->id }}</a></td>
                    <td>{{ $row->orphan?->full_name ?? '—' }}</td>
                    <td>{{ $row->sponsor->user->name ?? '—' }}</td>
                    <td>{{ config('sanad.sponsorship_type')[$row->type] ?? $row->type }}</td>
                    <td>@include('partials.money', ['money' => $row->amount])</td>
                    <td><bdi dir="ltr">{{ $row->start_date ?? '—' }}</bdi></td>
                    <td><bdi dir="ltr">{{ $row->end_date ?? '—' }}</bdi></td>
                    <td><span class="badge {{ $row->status }}">{{ config('sanad.sponsorship_status')[$row->status] ?? $row->status }}</span></td>
                </tr>
            @empty
                <tr><td colspan="8">@include('partials.icon',['icon'=>'empty']) لا توجد نتائج تطابق الفلاتر المحددة</td></tr>
            @endforelse
            </tbody>
        </table></div>
        <p class="totals">
            @foreach($totals['sponsorships'] as $label => $amount)
                <span>{{ $label }}: <strong>{{ number_format($amount, 2) }} {{ config('sanad.currency') }}</strong></span>
            @endforeach
        </p>
        @include('partials.pages',['rows'=>$reports['sponsorships']])
    </section>
    @endisset
    @isset($reports['needs'])
    <section class="report-section">
        <h2>تقرير الاحتياجات ({{ $reports['needs']->total() }})</h2>
        <div class="table-container"><table>
            <thead><tr><th>الرقم</th><th>اليتيم</th><th>النوع</th><th>الأولوية</th><th>الحالة</th><th>تاريخ التبليغ</th></tr></thead>
            <tbody>
            @forelse($reports['needs'] as $row)
                <tr>
                    <td><a href="{{ route('needs.show',$row) }}">{{ $row->id }}</a></td>
                    <td>{{ $row->orphan?->full_name ?? '—' }}</td>
                    <td>{{ config('sanad.need_type')[$row->type] ?? $row->type }}</td>
                    <td><span class="badge {{ $row->priority }}">{{ config('sanad.need_priority')[$row->priority] ?? $row->priority }}</span></td>
                    <td><span class="badge {{ $row->status }}">{{ config('sanad.need_status')[$row->status] ?? $row->status }}</span></td>
                    <td><bdi dir="ltr">{{ $row->reported_at ?? '—' }}</bdi></td>
                </tr>
            @empty
                <tr><td colspan="6">@include('partials.icon',['icon'=>'empty']) لا توجد نتائج تطابق الفلاتر المحددة</td></tr>
            @endforelse
            </tbody>
        </table></div>
        @include('partials.pages',['rows'=>$reports['needs']])
    </section>
    @endisset
    @isset($reports['aids'])
    <section class="report-section">
        <h2>تقرير المساعدات ({{ $reports['aids']->total() }})</h2>
        <div class="table-container"><table>
            <thead><tr><th>الرقم</th><th>اليتيم</th><th>الكفالة</th><th>الاحتياج</th><th>النوع</th><th>القيمة</th><th>تاريخ المساعدة</th></tr></thead>
            <tbody>
            @forelse($reports['aids'] as $row)
                <tr>
                    <td><a href="{{ route('aids.show',$row) }}">{{ $row->id }}</a></td>
                    <td>{{ $row->orphan?->full_name ?? '—' }}</td>
                    <td>@include('partials.aid-links', ['aid' => $row, 'association' => 'sponsorship'])</td>
                    <td>@include('partials.aid-links', ['aid' => $row, 'association' => 'need'])</td>
                    <td>{{ config('sanad.aid_type')[$row->type] ?? $row->type }}</td>
                    <td>@include('partials.money', ['money' => $row->value])</td>
                    <td><bdi dir="ltr">{{ $row->aid_date ?? '—' }}</bdi></td>
                </tr>
            @empty
                <tr><td colspan="7">@include('partials.icon',['icon'=>'empty']) لا توجد نتائج تطابق الفلاتر المحددة</td></tr>
            @endforelse
            </tbody>
        </table></div>
        <p class="totals">
            @foreach($totals['aids'] as $label => $amount)
                <span>{{ $label }}: <strong>{{ number_format($amount, 2) }} {{ config('sanad.currency') }}</strong></span>
            @endforeach
        </p>
        @include('partials.pages',['rows'=>$reports['aids']])
    </section>
    @endisset
@endsection
