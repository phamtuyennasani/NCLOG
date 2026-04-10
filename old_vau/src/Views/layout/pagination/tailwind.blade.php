@if ($paginator->hasPages())
    <nav role="navigation" class="flex flex-1 items-center justify-between">
        <div class="flex flex-1 justify-between sm:hidden">
            @if ($paginator->onFirstPage())
                <span
                    class="!border-main-3 relative inline-flex cursor-default items-center rounded-md border bg-[#fff] px-4 py-2 text-sm font-medium leading-5 text-gray-500">
                    previous
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}"
                    class="!border-main-3 relative inline-flex items-center rounded-md border bg-[#fff] px-4 py-2 text-sm font-medium leading-5 text-gray-700 ring-gray-300 transition duration-150 ease-in-out hover:text-gray-500 focus:border-blue-300 focus:outline-none focus:ring active:bg-gray-100 active:text-gray-700">
                    previous
                </a>
            @endif

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}"
                    class="!border-main-3 relative ml-3 inline-flex items-center rounded-md border bg-[#fff] px-4 py-2 text-sm font-medium leading-5 text-gray-700 ring-gray-300 transition duration-150 ease-in-out hover:text-gray-500 focus:border-blue-300 focus:outline-none focus:ring active:bg-gray-100 active:text-gray-700">
                    next
                </a>
            @else
                <span
                    class="!border-main-3 relative ml-3 inline-flex cursor-default items-center rounded-md border bg-[#fff] px-4 py-2 text-sm font-medium leading-5 text-gray-500">
                    next
                </span>
            @endif
        </div>

        <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
            <div>
                <p class="xxl:text-vw-[14] mb-0 text-[14px] leading-5 text-gray-700">
                    Hiên thị
                    @if ($paginator->firstItem())
                        <span class="font-medium">{{ $paginator->firstItem() }}</span>
                        đến
                        <span class="font-medium">{{ $paginator->lastItem() }}</span>
                    @else
                        {{ $paginator->count() }}
                    @endif
                    của
                    <span class="font-medium">{{ $paginator->total() }}</span>
                    kết quả
                </p>
            </div>

            <div>
                <span class="relative z-0 inline-flex rounded-md">
                    @if ($paginator->onFirstPage())
                        <span aria-disabled="true">
                            <span
                                class="!border-main-3 text-main-1 relative inline-flex cursor-default items-center rounded-l-md border bg-[#fff] px-2 py-2 text-sm font-medium leading-5"
                                aria-hidden="true">
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                            </span>
                        </span>
                    @else
                        <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                            class="!border-main-3 !text-main-1 hover:!text-main-3 active:bg-main-4 relative inline-flex items-center rounded-l-md border bg-[#fff] px-2 py-2 text-sm font-medium leading-5 active:!text-white">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                        </a>
                    @endif
                    @foreach ($elements as $element)
                        @if (is_string($element))
                            <span aria-disabled="true">
                                <span
                                    class="!border-main-3 relative -ml-px inline-flex cursor-default items-center border bg-[#fff] px-4 py-2 text-sm font-medium leading-5 text-gray-700">{{ $element }}</span>
                            </span>
                        @endif
                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <span aria-current="page">
                                        <span
                                            class="bg-main-3 !border-main-3 relative -ml-px inline-flex cursor-default items-center border px-3 py-2 text-sm font-medium leading-5 text-white">{{ $page }}</span>
                                    </span>
                                @else
                                    <a href="{{ $url }}"
                                        class="!border-main-3 hover:!text-main-3 active:!bg-main-4 !text-main-1 relative -ml-px inline-flex items-center border bg-[#fff] px-3 py-2 text-sm font-medium leading-5 active:!text-white">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach
                        @endif
                    @endforeach
                    @if ($paginator->hasMorePages())
                        <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                            class="!border-main-3 !text-main-1 hover:!text-main-3 active:bg-main-4 relative -ml-px inline-flex items-center rounded-r-md border bg-[#fff] px-2 py-2 text-sm font-medium leading-5 focus:z-10 active:!text-white">
                            <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                    clip-rule="evenodd" />
                            </svg>
                        </a>
                    @else
                        <span aria-disabled="true">
                            <span
                                class="!border-main-3 text-main-1 hover:text-main-3 relative -ml-px inline-flex items-center rounded-r-md border bg-[#fff] px-2 py-2 text-sm font-medium leading-5 focus:z-10"
                                aria-hidden="true">
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                                        clip-rule="evenodd" />
                                </svg>
                            </span>
                        </span>
                    @endif
                </span>
            </div>
        </div>
    </nav>
@endif
