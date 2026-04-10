@if ($paginator->hasPages())
    <nav class="d-flex justify-content-between justify-items-center">
        <div class="flex-sm-fill d-sm-flex align-items-sm-center justify-content-sm-center">
            <div>
                <ul class="pagination mb-0">
                    {{-- <li class="page-item disabled" aria-disabled="true">
                        <span class="page-link" aria-hidden="true">Page {{ $paginator->currentPage() }}/{{ $paginator->lastPage() }}</span>
                    </li> --}}

                    @if ($paginator->onFirstPage())
                        <li class="page-item disabled" aria-disabled="true" aria-label="@lang('pagination.previous')">
                            <span class="page-link" aria-hidden="true">&lsaquo;</span>
                        </li>
                    @else
                        {{-- <li class="page-item">
                            <a class="page-link" href="{{ $paginator->url(1) }}" rel="prev">&lsaquo;</a>
                        </li> --}}
                        <li class="page-item">
                            <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev"
                                aria-label="@lang('pagination.previous')">&lsaquo;</a>
                        </li>
                    @endif

                    @foreach ($elements as $element)
                        @if (is_string($element))
                            <li class="page-item disabled" aria-disabled="true"><span
                                    class="page-link">{{ $element }}</span></li>
                        @endif

                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <li class="page-item active" aria-current="page"><span
                                            class="page-link">{{ $page }}</span></li>
                                @else
                                    <li class="page-item"><a class="page-link"
                                            href="{{ $url }}">{{ $page }}</a></li>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    @if ($paginator->hasMorePages())
                        <li class="page-item">
                            <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next"
                                aria-label="@lang('pagination.next')">&rsaquo;</a>
                        </li>
                        {{-- <li class="page-item">
                            <a class="page-link" href="{{ $paginator->url($paginator->lastPage()) }}" rel="next">Last</a>
                        </li> --}}
                    @endif
                </ul>
            </div>
        </div>
    </nav>
@endif
