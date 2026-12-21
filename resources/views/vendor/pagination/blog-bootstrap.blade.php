@if ($paginator->hasPages())
<nav aria-label="Sayfa gezinme">
    <ul class="pagination justify-content-center mb-0">
        <li class="page-item {{ $paginator->onFirstPage() ? 'disabled' : '' }}">
            @if ($paginator->onFirstPage())<span class="page-link" aria-hidden="true">&lsaquo;</span>@else<a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Önceki sayfa">&lsaquo;</a>@endif
        </li>
        @foreach ($elements as $element)
            @if (is_string($element))<li class="page-item disabled"><span class="page-link">{{ $element }}</span></li>@endif
            @if (is_array($element))
                @foreach ($element as $page => $url)
                    <li class="page-item {{ $page == $paginator->currentPage() ? 'active' : '' }}"><a class="page-link" href="{{ $url }}" @if($page == $paginator->currentPage()) aria-current="page" @endif>{{ $page }}</a></li>
                @endforeach
            @endif
        @endforeach
        <li class="page-item {{ $paginator->hasMorePages() ? '' : 'disabled' }}">
            @if ($paginator->hasMorePages())<a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Sonraki sayfa">&rsaquo;</a>@else<span class="page-link" aria-hidden="true">&rsaquo;</span>@endif
        </li>
    </ul>
</nav>
@endif
