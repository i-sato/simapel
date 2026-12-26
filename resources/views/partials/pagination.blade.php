<nav class="pagination" aria-label="Navigasi halaman">
    <span class="muted">Halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>
    <div class="row">
        @if ($paginator->onFirstPage())
            <span class="btn btn-outline" aria-disabled="true">Sebelumnya</span>
        @else
            <a class="btn btn-outline" href="{{ $paginator->previousPageUrl() }}" rel="prev">Sebelumnya</a>
        @endif
        @if ($paginator->hasMorePages())
            <a class="btn btn-outline" href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya</a>
        @else
            <span class="btn btn-outline" aria-disabled="true">Berikutnya</span>
        @endif
    </div>
</nav>
