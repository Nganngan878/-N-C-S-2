@if ($paginator->hasPages())
    <nav class="pagination" role="navigation" aria-label="Phân trang">
        <div class="pagination-inner">
            @if ($paginator->onFirstPage())
                <span class="page-link disabled" aria-disabled="true">‹</span>
            @else
                <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Trang trước">‹</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="page-link disabled">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span class="page-link active" aria-current="page">{{ $page }}</span>
                        @else
                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Trang sau">›</a>
            @else
                <span class="page-link disabled" aria-disabled="true">›</span>
            @endif
        </div>
    </nav>
@endif
