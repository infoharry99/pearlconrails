@if ($paginator->hasPages())
  <div class="pagination-wrap">
    <div style="font-size:12.5px;color:var(--muted);">
      Showing {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} of {{ $paginator->total() }}
    </div>
    <div class="pagination-links">
      @if ($paginator->onFirstPage())
        <span class="page-btn is-disabled">&laquo; Prev</span>
      @else
        <a href="{{ $paginator->previousPageUrl() }}" class="page-btn">&laquo; Prev</a>
      @endif

      @foreach ($paginator->getUrlRange(max(1, $paginator->currentPage() - 2), min($paginator->lastPage(), $paginator->currentPage() + 2)) as $page => $url)
        @if ($page == $paginator->currentPage())
          <span class="page-btn is-active">{{ $page }}</span>
        @else
          <a href="{{ $url }}" class="page-btn">{{ $page }}</a>
        @endif
      @endforeach

      @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}" class="page-btn">Next &raquo;</a>
      @else
        <span class="page-btn is-disabled">Next &raquo;</span>
      @endif
    </div>
  </div>
@endif
