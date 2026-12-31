@extends('layouts.app')
@section('title','الأيتام')
@section('content')
@include('partials.messages')
    <form class="form-card" method="post" action="{{ $orphan->exists ? route('orphans.update',$orphan) : route('orphans.store') }}">
        <h1>{{ $orphan->exists ? 'تعديل' : 'إضافة' }} يتيم</h1>
        @csrf
        @if($orphan->exists)
            @method('PUT')
        @endif
        <div class="field">
            <label for="full_name">الاسم الكامل</label>
        <input id="full_name" name="full_name" required type="text" value="{{ old('full_name', $orphan->full_name) }}" >
            @error('full_name') <small class="error">{{ $message }}</small> @enderror
        </div>
        <div class="field">
            <label for="birth_date">تاريخ الميلاد</label>
        <input id="birth_date" name="birth_date" required type="date" value="{{ old('birth_date', $orphan->birth_date) }}" >
            @error('birth_date') <small class="error">{{ $message }}</small> @enderror
        </div>
        <div class="field">
            <label for="gender">الجنس</label>
        <select id="gender" name="gender" required>
            <option value="">اختر</option>
            @foreach(config('sanad.orphan_gender') as $key => $label)
                <option value="{{ $key }}" @selected(old('gender', $orphan->gender) == $key)>{{ $label }}</option>
            @endforeach
        </select>
            @error('gender') <small class="error">{{ $message }}</small> @enderror
        </div>
        <div class="field">
            <label for="guardian_name">ولي الأمر</label>
        <input id="guardian_name" name="guardian_name" required type="text" value="{{ old('guardian_name', $orphan->guardian_name) }}" >
            @error('guardian_name') <small class="error">{{ $message }}</small> @enderror
        </div>
        <div class="field">
            <label for="guardian_phone">هاتف ولي الأمر</label>
        <input id="guardian_phone" name="guardian_phone" required type="tel" value="{{ old('guardian_phone', $orphan->guardian_phone) }}" >
            @error('guardian_phone') <small class="error">{{ $message }}</small> @enderror
        </div>
        <div class="field">
            <label for="area">المنطقة</label>
        <input id="area" name="area" required type="text" value="{{ old('area', $orphan->area) }}" >
            @error('area') <small class="error">{{ $message }}</small> @enderror
        </div>
        <div class="field">
            <label for="status">الحالة</label>
        <select id="status" name="status" required>
            <option value="">اختر</option>
            @foreach(config('sanad.orphan_status') as $key => $label)
                <option value="{{ $key }}" @selected(old('status', $orphan->status) == $key)>{{ $label }}</option>
            @endforeach
        </select>
            @error('status') <small class="error">{{ $message }}</small> @enderror
        </div>
        <p><button>حفظ</button> <a class="button secondary" href="{{ route('orphans.index') }}">إلغاء</a></p>
    </form>
@endsection
