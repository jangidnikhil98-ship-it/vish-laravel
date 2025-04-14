@if ($paginator->hasPages())
<div class="pabenation-nexting">
    {{-- Previous Page Link --}}
    <div class="previous-page">
        <ul>
            @if ($paginator->onFirstPage())
            <li class="disabled"><span> <img src="{{ asset('img/frontend/pagenation-arrow.svg') }}" alt="arrow"
                        class="img-fluid"> Previous </span></li>
            @else
            <li>
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev">
                    <img src="{{ asset('img/frontend/pagenation-arrow.svg') }}" alt="arrow" class="img-fluid">
                    <span> Previous </span>
                </a>
            </li>
            @endif
        </ul>
    </div>

    {{-- Pagination Elements --}}
    <div class="previous-page list-user-data">
        <ul>
            @foreach ($elements as $element)
            {{-- "Three Dots" Separator --}}
            @if (is_string($element))
            <li class="disabled"><span>{{ $element }}</span></li>
            @endif

            {{-- Array of Links --}}
            @if (is_array($element))
            @foreach ($element as $page => $url)
            @if ($page == $paginator->currentPage())
            <li class="active"><a href="javascript:void(0);">{{ $page }}</a></li>
            @else
            <li><a href="{{ $url }}">{{ $page }}</a></li>
            @endif
            @endforeach
            @endif
            @endforeach
        </ul>
    </div>

    {{-- Next Page Link --}}
    <div class="previous-page">
        <ul>
            @if ($paginator->hasMorePages())
            <li>
                <a href="{{ $paginator->nextPageUrl() }}" rel="next">
                    <span> Next </span>
                    <img src="{{ asset('img/frontend/pagenation-arrow.svg') }}" alt="arrow" class="img-fluid img-next">
                </a>
            </li>
            @else
            <li class="disabled">
                <span> Next </span>
                <img src="{{ asset('img/frontend/pagenation-arrow.svg') }}" alt="arrow" class="img-fluid img-next">
            </li>
            @endif
        </ul>
    </div>
</div>
@endif