@if ($paginator->hasPages())
  <nav class="pagination-nav" aria-label="Navigasi Halaman">
    <p class="field-hint">
      Menampilkan halaman {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}
      (total {{ $paginator->total() }} data)
    </p>
    <ul class="pagination-list">
      @if ($paginator->onFirstPage())
        <li><span class="is-disabled" aria-disabled="true">Sebelumnya</span></li>
      @else
        <li><a href="{{ $paginator->previousPageUrl() }}" rel="prev">Sebelumnya</a></li>
      @endif

      @foreach ($elements as $element)
        @if (is_string($element))
          <li><span class="is-disabled">{{ $element }}</span></li>
        @endif

        @if (is_array($element))
          @foreach ($element as $page => $url)
            @if ($page == $paginator->currentPage())
              <li><span class="is-active" aria-current="page">{{ $page }}</span></li>
            @else
              <li><a href="{{ $url }}">{{ $page }}</a></li>
            @endif
          @endforeach
        @endif
      @endforeach

      @if ($paginator->hasMorePages())
        <li><a href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya</a></li>
      @else
        <li><span class="is-disabled" aria-disabled="true">Berikutnya</span></li>
      @endif
    </ul>
  </nav>
@endif
