@props(['items'])
@if ($items->hasPages())
    <nav aria-label="Halaman" class="mt-12 flex items-center justify-center gap-4">
        @if ($items->previousPageUrl())
            <a href="{{ $items->previousPageUrl() }}" rel="prev" class="btn btn-line">Sebelumnya</a>
        @endif
        <span class="tabular-nums">{{ $items->currentPage() }} dari {{ $items->lastPage() }}</span>
        @if ($items->nextPageUrl())
            <a href="{{ $items->nextPageUrl() }}" rel="next" class="btn btn-line">Berikutnya</a>
        @endif
    </nav>
@endif
