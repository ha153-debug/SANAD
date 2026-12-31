<aside id="sidebar">
    @include('partials.brand')
    <nav aria-label="القائمة الرئيسية">
        @foreach($links as $key=>$label)
            <a href="{{ url($prefix.$key) }}" @if(request()->is($prefix.$key,$prefix.$key.'/*')) aria-current="page" @endif>
                @include('partials.icon',['icon'=>$key]) {{ $label }}
            </a>
        @endforeach
    </nav>
    <form method="post" action="{{ route('logout') }}">
        @csrf
        <button>@include('partials.icon',['icon'=>'logout']) تسجيل الخروج</button>
    </form>
</aside>
