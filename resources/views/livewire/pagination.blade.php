@php
if (! isset($scrollTo)) {
    $scrollTo = 'body';
}

$scrollIntoViewJsSnippet = ($scrollTo !== false)
    ? <<<JS
       (\$el.closest('{$scrollTo}') || document.querySelector('{$scrollTo}')).scrollIntoView()
    JS
    : '';
@endphp
<div>
    @if ($paginator->hasPages())
        <nav role="navigation" aria-label="Pagination Navigation" class="md:bg-white flex justify-between items-center leading-5 text-[rgb(var(--base-color-100))] md:border md:border-[rgb(var(--base-color-30))] md:rounded md:divide-x-[1px] md:divide-[rgb(var(--base-color-30))] md:mx-auto md:w-fit md:shadow-1">
            @if ($paginator->onFirstPage())
                <button
                    aria-label="link"
                    class="flex items-center gap-2 justify-center bg-white cursor-pointer font-semibold text-tc_xs leading-5 text-[rgb(var(--base-color-70))] hover:bg-[rgb(var(--primary-color-100))] shadow-1 px-4 py-2.5 h-full hover:text-white border rounded border-[rgb(var(--base-color-30))] md:border-none md:rounded-s md:rounded-e-none" disabled>
            <span class="inline-block">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10.6668 6.00001H1.3335M1.3335 6.00001L6.00016 10.6667M1.3335 6.00001L6.00016 1.33334"
                          stroke="currentcolor" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </span>
                    <span class=""> {{ $translations["Previous"] ?? "Previous" }} </span>
                </button>
            @else
                <a wire:click="previousPage"
                @click="{{ $scrollIntoViewJsSnippet }}"
                    aria-label="link"
                    class="flex items-center gap-2 justify-center bg-white cursor-pointer font-semibold text-tc_xs leading-5 text-[rgb(var(--base-color-70))] hover:bg-[rgb(var(--primary-color-100))] shadow-1 px-4 py-2.5 h-full hover:text-white border rounded border-[rgb(var(--base-color-30))] md:border-none md:rounded-s md:rounded-e-none">
            <span class="inline-block">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10.6668 6.00001H1.3335M1.3335 6.00001L6.00016 10.6667M1.3335 6.00001L6.00016 1.33334"
                          stroke="currentcolor" stroke-width="1.66667" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </span>
                    <span class=""> {{ $translations["Previous"] ?? "Previous" }} </span>
                </a>
            @endif
            <div class="hidden md:flex justify-center items-center divide-x-[1px] divide-[rgb(var(--base-color-30))]">
                @foreach ($elements as $element)
                    {{-- "Three Dots" Separator --}}
                    @if (is_string($element))
                        <span aria-disabled="true">
                                <span
                                    class="text-[rgb(var(--base-color-70))] shadow-1 font-semibold text-tc_xs w-10 h-10 flex justify-center items-center">{{ $element }}</span>
                            </span>
                    @endif

                    {{-- Array Of Links --}}
                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page">
                                        <span
                                            class="bg-[rgb(var(--base-color-20))] text-[rgb(var(--base-color-100))] shadow-1 font-semibold text-tc_xs w-10 h-10 flex justify-center items-center">{{ $page }}</span>
                                    </span>
                            @else
                                <a wire:click="gotoPage({{ $page }})"
                                @click="{{ $scrollIntoViewJsSnippet }}"
                                    aria-label="link"
                                    class="text-[rgb(var(--base-color-70))] cursor-pointer shadow-1 font-semibold text-tc_xs w-10 h-10 flex justify-center items-center hover:bg-base-20 hover:text-[rgb(var(--base-color-100))] hover:shadow-1 :z-10 focus:outline-none focus:ring transition ease-in-out duration-150"
                                   title="{{ __('Go to page :page', ['page' => $page]) }}">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            </div>


            @if ($paginator->onLastPage())
                <button
                    aria-label="link"
                    class="flex items-center gap-2 justify-center bg-white cursor-pointer font-semibold text-tc_xs leading-5 text-[rgb(var(--base-color-70))] hover:bg-[rgb(var(--primary-color-100))] shadow-1 px-4 py-2.5 h-full hover:text-white border rounded border-[rgb(var(--base-color-30))] md:border-none md:rounded-e md:rounded-s-none" disabled>
                    <span class="">{{ $translations["Next"] ?? "Next" }}</span>

                    <span class="inline-block">
                    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M1.3335 6.00001H10.6668M10.6668 6.00001L6.00016 1.33334M10.6668 6.00001L6.00016 10.6667"
                            stroke="currentcolor" stroke-width="1.66667" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </span>
                </button>
            @else
                <a wire:click="nextPage"
                    aria-label="link"
                    @click="{{ $scrollIntoViewJsSnippet }}"
                    class="flex items-center gap-2 justify-center bg-white cursor-pointer font-semibold text-tc_xs leading-5 text-[rgb(var(--base-color-70))] hover:bg-[rgb(var(--primary-color-100))] shadow-1 px-4 py-2.5 h-full hover:text-white border rounded border-[rgb(var(--base-color-30))] md:border-t-0 md:border-r-0 md:border-b-0 md:rounded-e md:rounded-s-none">
                    <span class="">{{ $translations["Next"] ?? "Next" }}</span>

                    <span class="inline-block">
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
