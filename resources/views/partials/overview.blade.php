<section class="hero">
    <h1>مرحبًا، <bdi>{{ auth()->user()->name }}</bdi></h1>
    <p>{{ $prefix ? 'تابع كفالاتك واحتياجات الأيتام المكفولين.' : 'إليك نظرة عامة على الكفالات والمساعدات في سند.' }}</p>
</section>
<h2>ملخص {{ $prefix ? 'كفالاتي' : 'لوحة التحكم' }}</h2>
<div class="stats">
    @foreach($counts as $key => $count)
        <a class="stat {{ $key }}" href="{{ url($prefix.$key) }}">
            <span>@include('partials.icon',['icon'=>$key])</span>
            @include('partials.icon',['icon'=>'arrow'])
            <strong>{{ number_format($count) }}</strong>
            {{ ['orphans'=>'الأيتام','sponsors'=>'الكفلاء','sponsorships'=>'الكفالات النشطة','needs'=>'الاحتياجات','aids'=>'المساعدات'][$key] }}
        </a>
    @endforeach
</div>
