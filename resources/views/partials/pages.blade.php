@if($rows->hasPages())
    <nav class="pages" aria-label="صفحات النتائج">
        @if($rows->previousPageUrl()) <a href="{{ $rows->previousPageUrl() }}">السابق</a> @endif
        صفحة {{ $rows->currentPage() }} من {{ $rows->lastPage() }}
        @if($rows->nextPageUrl()) <a href="{{ $rows->nextPageUrl() }}">التالي</a> @endif
    </nav>
@endif
