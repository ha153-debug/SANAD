@extends('layouts.app')
@section('title','الكفلاء')
@section('content')
@include('partials.messages')
    <form class="form-card" method="post" action="{{ $sponsor->exists ? route('sponsors.update',$sponsor) : route('sponsors.store') }}">
        <h1>{{ $sponsor->exists ? 'تعديل' : 'إضافة' }} كفيل</h1>
        @csrf
        @if($sponsor->exists)
            @method('PUT')
        @endif
        <div class="field">
            <label for="name">الاسم</label>
        <input id="name" name="name" required type="text" value="{{ old('name', $sponsor->user?->name) }}" >
            @error('name') <small class="error">{{ $message }}</small> @enderror
        </div>
        <div class="field">
            <label for="email">البريد الإلكتروني</label>
        <input id="email" name="email" required type="email" value="{{ old('email', $sponsor->user?->email) }}" >
            @error('email') <small class="error">{{ $message }}</small> @enderror
        </div>
        <div class="field">
            <label for="password">كلمة المرور {{ $sponsor->exists ? '(اتركها فارغة للاحتفاظ بالحالية)' : '(٨ أحرف على الأقل)' }}</label>
        <input id="password" name="password" @required(!$sponsor->exists) type="password" autocomplete="new-password" >
            @error('password') <small class="error">{{ $message }}</small> @enderror
        </div>
        <div class="field">
            <label for="phone">الهاتف</label>
        <input id="phone" name="phone" required type="tel" value="{{ old('phone', $sponsor->phone) }}" >
            @error('phone') <small class="error">{{ $message }}</small> @enderror
        </div>
        <div class="field">
            <label for="status">الحالة</label>
        <select id="status" name="status" required>
            <option value="">اختر</option>
            @foreach(config('sanad.sponsor_status') as $key => $label)
                <option value="{{ $key }}" @selected(old('status', $sponsor->status) == $key)>{{ $label }}</option>
            @endforeach
        </select>
            @error('status') <small class="error">{{ $message }}</small> @enderror
        </div>
        <p><button>حفظ</button> <a class="button secondary" href="{{ route('sponsors.index') }}">إلغاء</a></p>
    </form>
@endsection
