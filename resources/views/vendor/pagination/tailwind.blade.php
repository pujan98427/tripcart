@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex items-center justify-between space-x-2">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <a
                    aria-label="link"
                    class="bg-base-20 rounded text-tc_xs font-semibold flex-nowrap inline-flex items-center justify-center text-[rgb(var(--base-color-100))] hover:bg-[rgb(var(--primary-color-100))]shadow-1 px-3.5 py-2 opacity-50"
                    disabled>
            <span class="inline-block mr-3 ">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10.6668 6.00001H1.3335M1.3335 6.00001L6.00016 10.6667M1.3335 6.00001L6.00016 1.33334"
                          stroke="currentcolor" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </span>
                <span class=""> {{ $translations["Previous"] ?? "Previous" }} </span>
            </a>
        @else
            <a
                    href="{{ $paginator->previousPageUrl() }}"
                    aria-label="link"
                    class="bg-base-20 rounded text-tc_xs cursor-pointer font-semibold flex-nowrap inline-flex items-center justify-center text-[rgb(var(--base-color-100))] hover:bg-[rgb(var(--primary-color-100))]shadow-1 px-3.5 py-2 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] ">
                <span class="inline-block mr-3 ">
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M10.6668 6.00001H1.3335M1.3335 6.00001L6.00016 10.6667M1.3335 6.00001L6.00016 1.33334"
                              stroke="currentcolor" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </span>
                    <span class=""> {{ $translations["Previous"] ?? "Previous" }} </span>
            </a>

        @endif

        {{-- Pagination Elements --}}
        <div class="flex space-x-1">
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-4 py-2 text-gray-500">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    <div class=" hidden gap-1 md:flex justify-center items-center ">
                        @foreach ($elements as $element)
                            {{-- "Three Dots" Separator --}}
                            @if (is_string($element))
                                <span aria-disabled="true">
                                <span
                                        class="relative inline-flex items-center   text-tc_xs font-medium text-[rgb(var(--base-color-100))]   cursor-default leading-5">{{ $element }}</span>
                            </span>
                            @endif

                            {{-- Array Of Links --}}
                            @if (is_array($element))
                                @foreach ($element as $page => $url)
                                    @if ($page == $paginator->currentPage())
                                        <span aria-current="page">
                                        <span
                                                class="bg-[rgb(var(--primary-color-100))] text-[rgb(var(--white-color))]  px-4 py-2 relative inline-flex items-center  rounded  text-tc_xs font-medium  cursor-default leading-5">{{ $page }}</span>
                                    </span>
                                    @else
                                        <a href="{{ $url }}"

                                           aria-label="link"
                                           class="cursor-pointer hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] relative inline-flex items-center rounded  px-4 py-2  text-tc_xs font-medium   leading-5 focus:z-10 focus:outline-none focus:ring     transition ease-in-out duration-150"
                                           title="{{ __('Go to page :page', ['page' => $page]) }}">
                                            {{ $page }}
                                        </a>
                                    @endif
                                @endforeach
                            @endif
                        @endforeach
                    </div>
                @endif
            @endforeach
        </div>

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a
                    aria-label="link"
                    href="{{ $paginator->nextPageUrl() }}"
                    class="bg-base-20 shadow-1 text-tc_xs font-semibold cursor-pointer rounded px-3.5 py-2 inline-flex flex-nowrap items-center text-[rgb(var(--base-color-100))] hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] ">
                <span class="">{{ $translations["Next"] ?? "Next" }}</span>

                <span class="inline-block ml-3">
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                                d="M1.3335 6.00001H10.6668M10.6668 6.00001L6.00016 1.33334M10.6668 6.00001L6.00016 10.6667"
                                stroke="currentcolor" stroke-width="1.66667" stroke-linecap="round"
                                stroke-linejoin="round" />
                    </svg>
                </span>
            </a>
        @else
            <a
                    aria-label="link"
                    class="bg-base-20 shadow-1 text-tc_xs font-semibold rounded px-3.5 py-2 inline-flex flex-nowrap items-center text-[rgb(var(--base-color-100))] opacity-50"
                    disabled>
                <span class="">{{ $translations["Next"] ?? "Next" }}</span>

                <span class="inline-block ml-3">
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                                d="M1.3335 6.00001H10.6668M10.6668 6.00001L6.00016 1.33334M10.6668 6.00001L6.00016 10.6667"
                                stroke="currentcolor" stroke-width="1.66667" stroke-linecap="round"
                                stroke-linejoin="round" />
                    </svg>
                </span>
            </a>
        @endif
    </nav>
@endif
