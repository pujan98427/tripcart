<div
    x-data="{ showAll: false }"
    class="bg-base-10 trip-info border border-[rgb(var(--base-color-30))] py-6 px-6 lg:px-8 lg:py-10 rounded-3xl grid grid-cols-2 md:grid-cols-3 gap-10 mt-8 {{ isset($tripInfos) && $tripInfos && count($tripInfos) > 0 ? "" : "hidden" }}"
>
    @foreach ($tripInfos as $tripInfo)
        @if ($tripInfo["value"])
            @if ($tripInfo["name"] == "Duration" && $tripType == "single day")
                @if ($hours || $minutes)
                    <div class="flex gap-3 tripInfo-item">
                        <div class="text-[rgb(var(--base-color-60))]">
                            @if ($tripInfo["slug"] == "difficulty")
                                @switch($tripInfo["icon"])
                                    @case("Easy")
                                        <x-svgs.EasyIcon />

                                        @break
                                    @case("Medium")
                                        <x-svgs.MediumIcon />

                                        @break
                                    @case("Hard")
                                        <x-svgs.HardIcon />

                                        @break
                                    @case("Challenging")
                                        <x-svgs.MediumIcon />

                                        @break
                                    @default
                                @endswitch
                            @else
                                @if ($tripInfo["icon"] || $tripInfo["icon"] === "0")
                                    <svg
                                        width="18"
                                        height="18"
                                        viewBox="{{ $tripInfo["viewBox"] }}"
                                        fill="currentcolor"
                                    >
                                        <path
                                            d="{{ $tripInfo["path"] }}"
                                            stroke="currentcolor"
                                            stroke-width="2"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                        ></path>
                                    </svg>
                                @endif
                            @endif
                        </div>
                        <div class="inline-flex flex-col">
                            <strong
                                class="text-[rgb(var(--base-color-100))] text-tc_xs title"
                            >
                                {{ $tripInfo["name"] }}
                            </strong>
                            <p
                                class="text-[rgb(var(--base-color-80))] text-tc_sm mt-0.5 value"
                            >
                                {{ $hours ? "$hours hrs" : "" }}
                                {{ $minutes ? "$minutes min" : "" }}
                            </p>
                        </div>
                    </div>
                @endif
            @else
                <div class="flex gap-3 tripInfo-item flex-[1_0_30%] transition-all duration-300 ease-in">
                    <div class="text-[rgb(var(--base-color-60))]">
                        @if ($tripInfo["slug"] == "difficulty")
                            @switch($tripInfo["icon"])
                                @case("Easy")
                                    <x-svgs.EasyIcon />

                                    @break
                                @case("Medium")
                                    <x-svgs.MediumIcon />

                                    @break
                                @case("Hard")
                                    <x-svgs.HardIcon />

                                    @break
                                @case("Challenging")
                                    <x-svgs.MediumIcon />

                                    @break
                                @default
                            @endswitch
                        @else
                            @if ($tripInfo["icon"] || $tripInfo["icon"] === "0")
                                <svg
                                    width="18"
                                    height="18"
                                    viewBox="{{ $tripInfo["viewBox"] }}"
                                    fill="currentcolor"
                                >
                                    <path
                                        d="{{ $tripInfo["path"] }}"
                                        stroke="currentcolor"
                                        stroke-width="2"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    ></path>
                                </svg>
                            @endif
                        @endif
                    </div>
                    <div class="inline-flex flex-col">
                        <strong
                            class="text-[rgb(var(--base-color-100))] text-tc_xs title"
                        >
                            {{ $tripInfo["name"] }}
                        </strong>
                        @if (is_array($tripInfo["value"]))
                            @if ($tripInfo["slug"] == "destination" || $tripInfo["slug"] == "activities")
                                {{-- Show Less Section --}}
                                <span
                                    class="info-show-less transition-opacity duration-100"
                                >
                                    @foreach (array_slice($tripInfo["value"], 0, 2) as $index => $item)
                                        <a
                                            class="hover:text-[rgb(var(--primary-color-100))] text-tc_sm inline-block outline-none animate-item"
                                            aria-label="link"
                                            href="{{ trailSlash($tripInfo["link"][$index]) }}"
                                        >
                                            {{ $item }}{{ $loop->last ? "" : ", " }}
                                        </a>
                                    @endforeach

                                    @if (count($tripInfo["value"]) > 2)
                                        @php
                                            $remainingCount = count($tripInfo["value"]) - 2;
                                        @endphp

                                        <button
                                            class="show-more-btn text-[rgb(var(--primary-color-100))] inline-block text-tc_sm hover:text-[rgba(var(--primary-color-100),0.9)] font-normal transition-colors duration-200"
                                            onclick="toggleInfo(this, true)"
                                        >
                                            +{{ $remainingCount }}
                                            {{ $translations["more"] }}
                                        </button>
                                    @endif
                                </span>

                                {{-- Show More Section --}}
                                <span
                                    class="info-show-more transition-opacity duration-100 opacity-0"
                                    style="display: none"
                                >
                                    @foreach ($tripInfo["value"] as $index => $item)
                                        <a
                                            class="hover:text-[rgb(var(--primary-color-100))] text-tc_sm inline-block outline-none animate-item"
                                            aria-label="link"
                                            href="{{ trailSlash($tripInfo["link"][$index]) }}"
                                        >
                                            {{ $item }}{{ $loop->last ? "" : ", " }}
                                        </a>
                                    @endforeach

                                    <button
                                        class="show-less-btn text-[rgb(var(--primary-color-100))] inline-block text-tc_sm hover:text-[rgba(var(--primary-color-100),0.9)] font-normal transition-colors duration-200"
                                        onclick="toggleInfo(this, false)"
                                    >
                                        {{ $translations["show less"] }}
                                    </button>
                                </span>
                            @endif

                            <span
                                class="text-[rgb(var(--base-color-80))] text-tc_sm flex flex-wrap mt-0.5 value"
                            >
                                @foreach ($tripInfo["value"] as $index => $item)
                                    @if ($tripInfo["slug"] !== "destination" && $tripInfo["slug"] !== "activities")
                                        <span class="inline-block">
                                            {{ $item }}
                                        </span>
                                    @endif

                                    @if (! $loop->last)
                                        @if ($tripInfo["slug"] == "age-range" || $tripInfo["slug"] == "group-size")
                                            -
                                        @endif
                                    @endif

                                    @if ($loop->last && $tripInfo["name"] == "Age Range")
                                            &nbsp;{{ $translations["years"] }}
                                    @endif
                                @endforeach
                            </span>
                        @else
                            @if ($tripInfo["slug"] == "difficulty")
                                <div
                                    class="text-[rgb(var(--base-color-80))] text-tc_sm mt-0.5 value flex gap-1 items-center"
                                >
                                    {{ $tripInfo["value"] }}
                                    @if ($tripInfo["tooltip"])
                                        <span
                                            class="cursor-pointer text-[rgb(var(--base-color-50))] group relative"
                                        >
                                            <x-svgs.TooltipSvg />

                                            <span
                                                class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] max-md:right-[-20px] md:left-1/2 md:-translate-x-1/2 w-max max-w-[280px] sm:max-w-[490px] shadow-9 p-5 text-[rgb(var(--white-color))] bg-[rgb(var(--base-color-90))] font-normal text-[16px] bottom-[calc(100%_+_20px)] rounded-lg block custom-transition"
                                            >
                                                <span
                                                    class="border-[12px] -bottom-6 inline-block drop-shadow-1 absolute max-md:right-[8%] md:left-1/2 md:-translate-x-1/2 border-transparent border-t-base-90"
                                                ></span>
                                                <span>
                                                    {{ $tripInfo["tooltip"] }}
                                                </span>
                                            </span>
                                        </span>
                                    @endif
                                </div>
                            @else
                                <p
                                    class="text-[rgb(var(--base-color-80))] text-tc_sm mt-0.5 value"
                                >
                                    {{ $tripInfo["value"] }}
                                </p>
                            @endif
                        @endif
                    </div>
                </div>
            @endif
        @endif
    @endforeach
    @if (isset($customCategory) && !empty($customCategory))
        @foreach ($customCategory as $category)
            @if (isset($category['subcategories']) && !empty($category['subcategories']))
            <div class="flex gap-3 tripInfo-item flex-[1_0_30%] transition-all duration-300 ease-in">
                <div class="text-[rgb(var(--base-color-60))]">
                    @if ($category['iconDetails'])
                        <svg
                            width="18"
                            height="18"
                            viewBox="{{ $category['iconDetails']['viewBox'] }}"
                            fill="currentcolor"
                        >
                            <path
                                d="{{ $category['iconDetails']['path'] }}"
                                stroke="currentcolor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            ></path>
                        </svg>
                    @endif
                </div>
                <div class="inline-flex flex-col">
                    <strong class="text-[rgb(var(--base-color-100))] text-tc_xs title">
                        {{ $category['title'] }}
                    </strong>
                    <div class="text-[rgb(var(--base-color-80))] text-tc_sm mt-0.5 value">
                        {{-- Show Less Section --}}
                        <span class="info-show-less transition-opacity duration-100">
                            @foreach (array_slice($category['subcategories'], 0, 3) as $subCategory)
                                <span class="inline-block animate-item">
                                    {{ $subCategory['name'] }}
                                    @if (!$loop->last), @endif
                                </span>
                            @endforeach

                            @if (count($category['subcategories']) > 3)
                                @php
                                    $remainingCount = count($category['subcategories']) - 3;
                                @endphp
                                <button class="show-more-btn text-[rgb(var(--primary-color-100))] inline-block text-tc_sm hover:text-[rgba(var(--primary-color-100),0.9)] font-normal transition-colors duration-200"
                                    onclick="toggleInfo(this, true)">
                                    +{{ $remainingCount }}
                                    {{ $translations["more"] }}
                                </button>
                            @endif
                        </span>

                        {{-- Show More Section --}}
                        <span class="info-show-more transition-opacity duration-100 opacity-0"
                            style="display: none">
                            @foreach ($category['subcategories'] as $subCategory)
                                <span class="inline-block animate-item">
                                    {{ $subCategory['name'] }}
                                    @if (!$loop->last), @endif
                                </span>
                            @endforeach

                            <button class="show-less-btn text-[rgb(var(--primary-color-100))] inline-block text-tc_sm hover:text-[rgba(var(--primary-color-100),0.9)] font-normal transition-colors duration-200"
                                onclick="toggleInfo(this, false)">
                                {{ $translations["show less"] }}
                            </button>
                        </span>
                    </div>
                </div>
            </div>
            @endif
        @endforeach
    @endif
</div>
@push('styles')
<style>
    .animate-item {
        opacity: 0;
        transform: translateY(10px);
        transition: opacity 0.3s ease, transform 0.3s ease;
    }
    .animate-item.visible {
        opacity: 1;
        transform: translateY(0);
    }
</style>
@endpush
@push('scripts')
<script>
    function toggleInfo(button, showMore) {
        const wrapper = button.closest('.info-show-less, .info-show-more');
        const parentContainer = wrapper.parentElement;

        const lessSection = parentContainer.querySelector('.info-show-less');
        const moreSection = parentContainer.querySelector('.info-show-more');

        if (showMore) {
            // Hide less section
            lessSection.style.opacity = '0';
            lessSection.querySelectorAll('.animate-item').forEach((item) => {
                item.classList.remove('visible');
            });

            setTimeout(() => {
                lessSection.style.display = 'none';
                moreSection.style.display = 'inline';

                // Show more section with staggered animation
                setTimeout(() => {
                    moreSection.style.opacity = '1';
                    animateItems(moreSection);
                }, 50);
            }, 100);
        } else {
            // Hide more section
            moreSection.style.opacity = '0';
            moreSection.querySelectorAll('.animate-item').forEach((item) => {
                item.classList.remove('visible');
            });

            setTimeout(() => {
                moreSection.style.display = 'none';
                lessSection.style.display = 'inline';

                // Show less section with staggered animation
                setTimeout(() => {
                    lessSection.style.opacity = '1';
                    animateItems(lessSection);
                }, 50);
            }, 300);
        }
    }

    function animateItems(container) {
        const items = container.querySelectorAll('.animate-item');
        items.forEach((item, index) => {
            item.classList.remove('visible');
            setTimeout(() => {
                item.classList.add('visible');
            }, index * 50);
        });
    }

    // Initial animation on page load
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.info-show-less').forEach((section) => {
            animateItems(section);
        });
    });
</script>
@endpush