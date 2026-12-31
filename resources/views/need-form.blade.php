@extends('layouts.app')
@section('title','الاحتياجات')
@section('content')
@include('partials.messages')
    <form class="form-card" method="post" action="{{ $need->exists ? route('needs.update',$need) : route('needs.store') }}">
        <h1>{{ $need->exists ? 'تعديل' : 'إضافة' }} احتياج</h1>
        @csrf
        @if($need->exists)
            @method('PUT')
        @endif
        <div class="field">
            <label for="orphan_id">اليتيم</label>
        <select id="orphan_id" name="orphan_id" required>
            <option value="">اختر</option>
            @foreach($orphans as $item)
                <option value="{{ $item->id }}" @selected(old('orphan_id', $need->orphan_id) == $item->id)>{{ $item->id }} — {{ $item->full_name }}</option>
            @endforeach
        </select>
            @error('orphan_id') <small class="error">{{ $message }}</small> @enderror
        </div>
        <div class="field">
            <label for="type">النوع</label>
        <select id="type" name="type" required>
            <option value="">اختر</option>
            @foreach(config('sanad.need_type') as $key => $label)
                <option value="{{ $key }}" @selected(old('type', $need->type) == $key)>{{ $label }}</option>
            @endforeach
        </select>
            @error('type') <small class="error">{{ $message }}</small> @enderror
        </div>
        <div class="field">
            <label for="description">الوصف</label>
        <textarea id="description" name="description" required rows="4">{{ old('description', $need->description) }}</textarea>
            @error('description') <small class="error">{{ $message }}</small> @enderror
        </div>
        <div class="field">
            <label for="priority">الأولوية</label>
        <select id="priority" name="priority" required>
            <option value="">اختر</option>
            @foreach(config('sanad.need_priority') as $key => $label)
                <option value="{{ $key }}" @selected(old('priority', $need->priority) == $key)>{{ $label }}</option>
            @endforeach
        </select>
            @error('priority') <small class="error">{{ $message }}</small> @enderror
        </div>
        <div class="field">
            <label for="status">الحالة</label>
        <select id="status" name="status" required>
            <option value="">اختر</option>
            @foreach(config('sanad.need_status') as $key => $label)
                <option value="{{ $key }}" @selected(old('status', $need->status) == $key)>{{ $label }}</option>
            @endforeach
        </select>
            @error('status') <small class="error">{{ $message }}</small> @enderror
        </div>
        <div class="field">
            <label for="reported_at">تاريخ التبليغ</label>
        <input id="reported_at" name="reported_at" required type="date" value="{{ old('reported_at', $need->reported_at) }}" >
            @error('reported_at') <small class="error">{{ $message }}</small> @enderror
        </div>
        <p><button>حفظ</button> <a class="button secondary" href="{{ route('needs.index') }}">إلغاء</a></p>
    </form>
@endsection
