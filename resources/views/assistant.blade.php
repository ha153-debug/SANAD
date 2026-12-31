@extends('layouts.app')
@section('title','المساعد الذكي')
@section('content')
<div class="page-header"><h1>المساعد الذكي</h1><span>قراءة فقط</span></div>
@include('partials.messages')
<section class="assistant">
    <div id="answers" role="log" aria-live="polite" aria-label="المحادثة">
        <div class="reply"><p>اسألني عن الأيتام والكفلاء والكفالات والاحتياجات والمساعدات، أو اكتب اسمًا للوصول إلى ملفه.</p></div>
        @isset($answer)
            <p class="question">{{ $question }}</p>
            <div class="reply">
                <p>{{ $answer['text'] }}</p>
                @if($answer['items'])
                    <ul>
                        @foreach($answer['items'] as $item)
                            <li><a href="{{ $item['url'] }}">{{ $item['label'] }}</a></li>
                        @endforeach
                    </ul>
                @endif
            </div>
        @endisset
    </div>
    <form id="ask" method="post" action="{{ route('assistant.ask') }}">
        @csrf
        <div class="suggestions" aria-label="أسئلة مقترحة">
            @foreach(\App\Support\Assistant::SUGGESTIONS as $suggestion)
                <button type="button" class="secondary" data-ask="{{ $suggestion }}">{{ $suggestion }}</button>
            @endforeach
        </div>
        <label for="question">سؤالك</label>
        <div class="ask-row">
            <input id="question" name="question" required maxlength="200" autocomplete="off" placeholder="مثال: من الأيتام بلا كفالة سارية؟">
            <button>اسأل</button>
        </div>
    </form>
    <p class="hint">يجيب المساعد من قاعدة بيانات سند مباشرة، ولا يرسل أي بيانات خارجها.</p>
</section>
@endsection
