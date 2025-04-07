@if ($style_settings && $style_settings[1] && $style_settings[1]->value)
<style>
{{ $style_settings[1]->value }}
</style>
@endif

<div class="m-[var(--section-spacing)] relative customer-reviews-section">
    <div class="container-1320 mx-auto">
        @if ($layout_settings && $layout_settings[0] && $layout_settings[0]->value)
        <h2 class="text-center text-tc_5xl section-title max-w-[870px] mx-auto">
            {{ $layout_settings[0]->value }}
        </h2>
        @endif
        @if ($layout_settings && $layout_settings[1] && $layout_settings[1]->value)
        <p
            class="mt-2 md:mt-4 text-center textarea-content lg:text-tc_lg font-medium section-description max-w-[870px] mx-auto">
            {!! nl2br(e($layout_settings[1]->value)) !!}
        </p>
        @endif
    </div>
    <div
        class="container-1320 mx-auto mt-8 md:mt-14">
        <div x-data="{ selectedTab: '{{ $reviews['tripadvisor']->count() ? 'tripadvisor' : ($reviews['google']->count() ? 'google' : ($reviews['trustpilot']->count() ? 'trustpilot' : 'tripadvisor')) }}' }">
            <div
                x-on:keydown.right.prevent="$focus.wrap().next()"
                x-on:keydown.left.prevent="$focus.wrap().previous()"
                class="flex space-x-1 rounded-[60px] bg-[rgba(var(--base-color-100),0.02)] border border-bg-[rgb(var(--base-color-30))] p-1 max-w-[874px] mx-auto">
                @foreach ($reviews as $key => $review)
                <button x-on:click="selectedTab = '{{ $key }}'" x-bind:aria-selected="selectedTab === '{{ $key }}'" x-bind:tabindex="selectedTab === '{{ $key }}' ? '0' : '-1'" x-bind:class="selectedTab === '{{ $key }}' ? 'bg-white shadow-1 text-[rgb(var(--base-color-100))]' : 'text-[rgba(var(--base-color-100),0.5)] hover:bg-white hover:shadow-1 hover:text-[rgb(var(--base-color-100))]'" class="w-full rounded-[60px] py-2 text-sm flex items-center justify-center gap-2 focus:bg-white" type="button" role="tab" aria-controls="tabpanel{{ $key }}">
                    @if ($key == "google")
                    <x-svgs.GoogleSvg />
                    @elseif ($key == "tripadvisor")
                    <x-svgs.TripadvisorSvg />
                    @elseif ($key == "trustpilot")
                    <x-svgs.TrustpilotSvg />
                    @endif
                    <span class="font-semibold leading-5 capitalize">{{ $key }}</span>
                    <span class="rounded-2xl bg-[#FAFAFA] px-2 border border-base-30">{{ round($reviews[$key]->avg('rating'), 1) }}</span>
                </button>
                @endforeach
            </div>
            <div class="mt-10">
                @foreach ($reviews as $key => $review)
                <div x-cloak x-show="selectedTab === '{{ $key }}'" id="tabpanel{{ $key }}" role="tabpanel" aria-label="tab{{ $key }}" class="sm:columns-2 gap-[22px] lg:columns-3 relative">
                    @foreach ($review as $item)
                    <div class="p-6 bg-white border border-base-30 rounded-3xl space-y-5 break-inside-avoid-column mb-[22px]">
                        <div class="flex gap-3 items-center">
                            <img src="{{ $item->user_avatar }}" alt="avatar" class="rounded-full w-12 h-12 aspect-square" loading="lazy" width="48" height="48">
                            <div class="flex flex-col gap-0.5">
                                <span class="text-base text-[rgb(var(--base-color-100))] font-semibold leading-7" v-if="item.username">{{ $item->username }}</span>
                                <div class="relative">
                                    @if ($key == "google")
                                    <x-custom-review.google-rating
                                        :rating="(float)$item['rating']" />
                                    @elseif ($key == "tripadvisor")
                                    <x-custom-review.tripadvisor-rating
                                        :rating="(float)$item['rating']" />
                                    @elseif ($key == "trustpilot")
                                    <x-custom-review.trustpilot-rating
                                        :rating="(float)$item['rating']" />
                                    @endif
                                </div>
                            </div>
                        </div>
                        @if ($item->title || $item->description)
                        <div class="space-y-2">
                            @if ($item->title)
                            <h3 class="text-base font-semibold leading-7">
                                {{ $item->title }}
                            </h3>
                            @endif
                            @if ($item->description)
                            <p class="font-normal">
                                {{ $item->description }}
                            </p>
                            @endif
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @if ($layout_settings && $layout_settings[4] && $layout_settings[4]->value)
    <div class="mt-2.5 md:mt-14 text-center max-w-[326px] w-full mx-auto">
        <x-button link="true" href="{{ $layout_settings && $layout_settings[6] && $layout_settings[6]->value?$layout_settings[6]->value:'#' }}" outline="{{$style_settings && $style_settings[0] && $style_settings[0]->value && $style_settings[0]->value == 'ghost'}}" class="inline-block relative w-full overflow-hidden py-3.5 px-6 section-btn">
            {{ $layout_settings[5]->value }}
        </x-button>
    </div>
    @endif
</div>