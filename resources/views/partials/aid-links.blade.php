@if($association === 'sponsorship')
    @if($aid->sponsorship)
        <a href="{{ route('sponsorships.show', $aid->sponsorship) }}">{{ $aid->sponsorship->sponsor->user->name }} · #{{ $aid->sponsorship_id }}</a>
    @else
        دون كفالة مرتبطة
    @endif
@elseif($aid->need)
    <a href="{{ route('needs.show', $aid->need) }}">{{ config('sanad.need_type')[$aid->need->type] ?? 'احتياج' }} · {{ Str::limit($aid->need->description, 36) }}</a>
@else
    دون احتياج مرتبط
@endif
