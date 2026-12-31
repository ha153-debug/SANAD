@extends('layouts.app')
@section('title','المساعدات')
@section('content')
@include('partials.messages')
    <form class="form-card" method="post" action="{{ $aid->exists ? route('aids.update',$aid) : route('aids.store') }}">
        <h1>{{ $aid->exists ? 'تعديل' : 'إضافة' }} مساعدة</h1>
        @csrf
        @if($aid->exists)
            @method('PUT')
        @endif
        <div class="field">
            <label for="orphan_id">اليتيم</label>
        <select id="orphan_id" name="orphan_id" required>
            <option value="">اختر</option>
            @foreach($orphans as $item)
                <option value="{{ $item->id }}" @selected(old('orphan_id', $aid->orphan_id) == $item->id)>{{ $item->id }} — {{ $item->full_name }}</option>
            @endforeach
        </select>
            @error('orphan_id') <small class="error">{{ $message }}</small> @enderror
        </div>
        <div class="field">
            <label for="sponsorship_id">الكفالة</label>
        <select id="sponsorship_id" name="sponsorship_id" >
            <option value="">بدون ارتباط</option>
            @foreach($sponsorships as $item)
                <option data-child="{{ $item->orphan_id }}" value="{{ $item->id }}" @selected(old('sponsorship_id', $aid->sponsorship_id) == $item->id)>{{ $item->id }} — {{ $item->orphan->full_name }} — {{ $item->sponsor->user->name }}</option>
            @endforeach
        </select>
            @error('sponsorship_id') <small class="error">{{ $message }}</small> @enderror
        </div>
        <div class="field">
            <label for="need_id">الاحتياج</label>
        <select id="need_id" name="need_id" >
            <option value="">بدون ارتباط</option>
            @foreach($needs as $item)
                <option data-child="{{ $item->orphan_id }}" value="{{ $item->id }}" @selected(old('need_id', $aid->need_id) == $item->id)>{{ $item->id }} — {{ $item->orphan->full_name }} — {{ Str::limit($item->description,40) }}</option>
            @endforeach
        </select>
            @error('need_id') <small class="error">{{ $message }}</small> @enderror
        </div>
        <div class="field">
            <label for="type">النوع</label>
        <select id="type" name="type" required>
            <option value="">اختر</option>
            @foreach(config('sanad.aid_type') as $key => $label)
                <option value="{{ $key }}" @selected(old('type', $aid->type) == $key)>{{ $label }}</option>
            @endforeach
        </select>
            @error('type') <small class="error">{{ $message }}</small> @enderror
        </div>
        <div class="field">
            <label for="value">القيمة ({{ config('sanad.currency') }}، مطلوبة للنقدية)</label>
        <input id="value" name="value"  type="number" value="{{ old('value', $aid->value) }}" step="0.01" min="0.01">
            @error('value') <small class="error">{{ $message }}</small> @enderror
        </div>
        <div class="field">
            <label for="aid_date">تاريخ المساعدة</label>
        <input id="aid_date" name="aid_date" required type="date" value="{{ old('aid_date', $aid->aid_date) }}" >
            @error('aid_date') <small class="error">{{ $message }}</small> @enderror
        </div>
        <div class="field">
            <label for="notes">ملاحظات</label>
        <textarea id="notes" name="notes"  rows="4">{{ old('notes', $aid->notes) }}</textarea>
            @error('notes') <small class="error">{{ $message }}</small> @enderror
        </div>
        <p><button>حفظ</button> <a class="button secondary" href="{{ route('aids.index') }}">إلغاء</a></p>
    </form>
@endsection
