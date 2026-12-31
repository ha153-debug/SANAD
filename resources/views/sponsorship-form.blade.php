@extends('layouts.app')
@section('title','الكفالات')
@section('content')
@include('partials.messages')
    <form class="form-card" method="post" action="{{ $sponsorship->exists ? route('sponsorships.update',$sponsorship) : route('sponsorships.store') }}">
        <h1>{{ $sponsorship->exists ? 'تعديل' : 'إضافة' }} كفالة</h1>
        @csrf
        @if($sponsorship->exists)
            @method('PUT')
        @endif
        <div class="field">
            <label for="orphan_id">اليتيم</label>
        <select id="orphan_id" name="orphan_id" required>
            <option value="">اختر</option>
            @foreach($orphans as $item)
                <option value="{{ $item->id }}" @selected(old('orphan_id', $sponsorship->orphan_id) == $item->id)>{{ $item->id }} — {{ $item->full_name }}</option>
            @endforeach
        </select>
            @error('orphan_id') <small class="error">{{ $message }}</small> @enderror
        </div>
        <div class="field">
            <label for="sponsor_id">الكفيل</label>
        <select id="sponsor_id" name="sponsor_id" required>
            <option value="">اختر</option>
            @foreach($sponsors as $item)
                <option value="{{ $item->id }}" @selected(old('sponsor_id', $sponsorship->sponsor_id) == $item->id)>{{ $item->id }} — {{ $item->user->name }}</option>
            @endforeach
        </select>
            @error('sponsor_id') <small class="error">{{ $message }}</small> @enderror
        </div>
        <div class="field">
            <label for="type">النوع</label>
        <select id="type" name="type" required>
            <option value="">اختر</option>
            @foreach(config('sanad.sponsorship_type') as $key => $label)
                <option value="{{ $key }}" @selected(old('type', $sponsorship->type) == $key)>{{ $label }}</option>
            @endforeach
        </select>
            @error('type') <small class="error">{{ $message }}</small> @enderror
        </div>
        <div class="field">
            <label for="amount">المبلغ ({{ config('sanad.currency') }})</label>
        <input id="amount" name="amount" required type="number" value="{{ old('amount', $sponsorship->amount) }}" step="0.01" min="0.01">
            @error('amount') <small class="error">{{ $message }}</small> @enderror
        </div>
        <div class="field">
            <label for="start_date">تاريخ البدء</label>
        <input id="start_date" name="start_date" required type="date" value="{{ old('start_date', $sponsorship->start_date) }}" >
            @error('start_date') <small class="error">{{ $message }}</small> @enderror
        </div>
        <div class="field">
            <label for="end_date">تاريخ الانتهاء</label>
        <input id="end_date" name="end_date"  type="date" value="{{ old('end_date', $sponsorship->end_date) }}" >
            @error('end_date') <small class="error">{{ $message }}</small> @enderror
        </div>
        <div class="field">
            <label for="status">الحالة</label>
        <select id="status" name="status" required>
            <option value="">اختر</option>
            @foreach(config('sanad.sponsorship_status') as $key => $label)
                <option value="{{ $key }}" @selected(old('status', $sponsorship->status) == $key)>{{ $label }}</option>
            @endforeach
        </select>
            @error('status') <small class="error">{{ $message }}</small> @enderror
        </div>
        <p><button>حفظ</button> <a class="button secondary" href="{{ route('sponsorships.index') }}">إلغاء</a></p>
    </form>
@endsection
