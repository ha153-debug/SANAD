<form class="directory" method="get" action="{{ request()->url() }}" role="search">
    <label>بحث
        <input type="search" name="q" maxlength="80" value="{{ $filters['q'] ?? '' }}" placeholder="{{ $hint }}" aria-label="بحث حسب {{ $hint }}">
    </label>
    @foreach($options as $field => $choices)
        <label>{{ ['status'=>'الحالة', 'type'=>'النوع', 'priority'=>'الأولوية', 'gender'=>'الجنس'][$field] }}
            <select name="{{ $field }}">
                <option value="">الكل</option>
                @foreach($choices as $key => $label)
                    <option value="{{ $key }}" @selected(($filters[$field] ?? null) === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
    @endforeach
    @if($dateLabel)
        <label>{{ $dateLabel }} من
            <input type="date" name="from" value="{{ $filters['from'] ?? '' }}">
        </label>
        <label>حتى
            <input type="date" name="to" value="{{ $filters['to'] ?? '' }}" aria-label="{{ $dateLabel }} حتى">
        </label>
    @endif
    <div class="filter-actions">
        <button type="submit">بحث</button>
        <a href="{{ request()->url() }}">مسح الفلاتر</a>
    </div>
</form>
