@if($paginator->hasPages())
<div class="pager">
    <span>Menampilkan {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} dari {{ $paginator->total() }}</span>
    <div class="pager-links">
        @if($paginator->onFirstPage())<span class="pager-disabled">← Sebelumnya</span>@else<a href="{{ $paginator->previousPageUrl() }}">← Sebelumnya</a>@endif
        <span>Hal. {{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
        @if($paginator->hasMorePages())<a href="{{ $paginator->nextPageUrl() }}">Berikutnya →</a>@else<span class="pager-disabled">Berikutnya →</span>@endif
    </div>
</div>
@endif
