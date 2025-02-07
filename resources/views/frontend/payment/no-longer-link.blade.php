@extends("layouts.master", ["class" => "link-expired"])
@section("meta")
    @include("frontend.partials.meta-headers", ["section_title" => "Link Expired"])
@endsection

@section("content")
    @inject("navigations", "App\Services\Navigations\InjectNavigation")
    @php
        $menus = $navigations->menus();
    @endphp

    @if (count($menus))
        <div class="border-b border-[rgb(var(--base-color-30))]">
            @livewire("header", ["navigations" => $menus])
        </div>
    @endif

    <div
        class="my-16 md:my-32 flex items-center justify-center flex-column min-h-[calc(_100vh_-_(var(--checkoutHeaderHeight)_+_(var(--checkoutFooterHeight))))]"
    >
        <div class="text-center max-w-[550px] m-auto">
            <span class="inline-block">
                <svg
                    width="56"
                    height="57"
                    viewBox="0 0 56 57"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg"
                >
                    <path
                        d="M28.0003 19.5824V28.9157M28.0003 38.2491H28.0237M51.3337 28.9157C51.3337 41.8024 40.887 52.2491 28.0003 52.2491C15.1137 52.2491 4.66699 41.8024 4.66699 28.9157C4.66699 16.0291 15.1137 5.5824 28.0003 5.5824C40.887 5.5824 51.3337 16.0291 51.3337 28.9157Z"
                        stroke="#F04438"
                        stroke-width="3"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                    />
                </svg>
            </span>
            <h2 class="text-tc_5xl mt-6">
                {{ $translations["Link Expired!"] }}
            </h2>
            <p class="mt-2">
                {{ $translations["The link is no longer available for the payment. Please contact the website administrator."] }}
            </p>
            <a
                href="{{ $home }}"
                aria-label="link"
                class="inline-flex text-tc_sm items-center font-semibold relative before:content-[''] before:absolute before:border-b before:w-full before:h-1 before:border-base-100 before:left-0 before:-bottom-1 hover:before:-bottom-1.5 before:block hover:text-[rgb(var(--primary-color-100))] hover:before:border-[rgb(var(--primary-color-100))] before:transition-all before:duration-300 before:ease-in-out mt-6"
            >
                {{ $translations["Go back to home"] }}
                <span class="ml-1.5">
                    <svg
                        width="17"
                        height="17"
                        viewBox="0 0 17 17"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            d="M3.16634 8.91577H13.833M13.833 8.91577L9.83301 12.9158M13.833 8.91577L9.83301 4.91577"
                            stroke="currentcolor"
                            stroke-width="1.67"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>
                </span>
            </a>
        </div>
    </div>
@endsection
