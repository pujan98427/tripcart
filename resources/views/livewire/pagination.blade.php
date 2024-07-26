<div>
    @if ($paginator->hasPages())
        <div class="  text-tc_xs text-[rgb(var(--base-color-100))] flex justify-between items-center flex-wrap gap-4">
            @if ($paginator->onFirstPage())
                <a
                    class="bg-base-20 rounded-lg  font-semibold flex-nowrap inline-flex items-center justify-center text-[rgb(var(--base-color-100))] hover:bg-[rgb(var(--primary-color-100))]shadow-1 px-3.5 py-2">
            <span class="inline-block mr-3 ">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10.6668 6.00001H1.3335M1.3335 6.00001L6.00016 10.6667M1.3335 6.00001L6.00016 1.33334"
                          stroke="currentcolor" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </span>
                    <span class=""> Previous </span>
                </a>
            @else
                <a wire:click="previousPage"
                   class="bg-base-20 rounded-lg cursor-pointer font-semibold flex-nowrap inline-flex items-center justify-center text-[rgb(var(--base-color-100))] hover:bg-[rgb(var(--primary-color-100))]shadow-1 px-3.5 py-2 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] ">
            <span class="inline-block mr-3 ">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10.6668 6.00001H1.3335M1.3335 6.00001L6.00016 10.6667M1.3335 6.00001L6.00016 1.33334"
                          stroke="currentcolor" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </span>
                    <span class=""> Previous </span>
                </a>
            @endif
            <div class="space-x-2 hidden md:flex justify-center items-center ">
                @foreach ($elements as $element)
                    {{-- "Three Dots" Separator --}}
                    @if (is_string($element))
                        <span aria-disabled="true">
                                <span
                                    class="relative inline-flex items-center px-4 py-2 -ml-px text-tc_xs font-medium text-gray-700 bg-[rgb(var(--white-color))] border border-gray-300 cursor-default leading-5">{{ $element }}</span>
                            </span>
                    @endif

                    {{-- Array Of Links --}}
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page">
                                        <span
                                            class="bg-[rgb(var(--primary-color-100))] text-[rgb(var(--white-color))] relative inline-flex items-center px-4 rounded-lg py-2 -ml-px text-tc_xs font-medium border border-[rgb(var(--primary-color-100))] cursor-default leading-5">{{ $page }}</span>
                                    </span>
                            @else
                                <a wire:click="gotoPage({{ $page }})"
                                   class="cursor-pointer hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] relative inline-flex items-center rounded-lg px-4 py-2 -ml-px text-tc_xs font-medium text-gray-700 bg-[rgb(var(--white-color))] border border-gray-300 leading-5 focus:z-10 focus:outline-none focus:ring ring-gray-300 focus:border-blue-300 active:bg-[rgb(var(--base-color-20))] active:text-gray-700 transition ease-in-out duration-150"
                                   title="{{ __('Go to page :page', ['page' => $page]) }}">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            </div>


            @if ($paginator->onLastPage())
                <a
                    class="bg-base-20 shadow-1 font-semibold rounded-lg px-3.5 py-2 inline-flex flex-nowrap items-center text-[rgb(var(--base-color-100))]">
                    <span class="">Next</span>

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
                <a wire:click="nextPage"
                   class="bg-base-20 shadow-1 font-semibold cursor-pointer rounded-lg px-3.5 py-2 inline-flex flex-nowrap items-center text-[rgb(var(--base-color-100))] hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] ">
                    <span class="">Next</span>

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
        </div>
    @endif
</div>
