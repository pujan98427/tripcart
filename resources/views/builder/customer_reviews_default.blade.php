@php
    function getSetting($settings, $index, $option = null, $default = null) {
        if (!$settings || !isset($settings[$index])) {
            return $default;
        }
        
        if ($option && isset($settings[$index]->options->$option)) {
            return $settings[$index]->options->$option->value;
        }
        
        return $settings[$index]->value ?? $default;
    }
@endphp

<style>
    [id='userBlockLayout-{{ $componentIndex }}'] {
        --sectionBackgroundColor: {{ getSetting($style_settings, 1, null, "#ffffff") }};
        --textColor: {{ getSetting($style_settings, 2, null, "#111322") }};
        --reviewsPerRow: {{ getSetting($layout_settings, 4, null, "3") }};
        --marginTop: {{ getSetting($style_settings, 4, 'top', "96") }}px;
        --marginBottom: {{ getSetting($style_settings, 4, 'bottom', "96") }}px;
        --paddingTop: {{ getSetting($style_settings, 3, 'top', "16") }}px;
        --paddingRight: {{ getSetting($style_settings, 3, 'right', "0") }}px;
        --paddingBottom: {{ getSetting($style_settings, 3, 'bottom', "16") }}px;
        --paddingLeft: {{ getSetting($style_settings, 3, 'left', "0") }}px;
    }

    .review-item {
        opacity: 0;
        transform: translateY(50px);
        transition: opacity 0.2s ease, transform 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .review-item.visible {
        opacity: 1;
        transform: translateY(0);
    }
</style>

<div id="userBlockLayout-{{ $componentIndex }}" class="max-md:m-[var(--section-spacing)] md:mt-[var(--marginTop)] md:mb-[var(--marginBottom)] relative customer-reviews-section">
    <div class="bg-[var(--sectionBackgroundColor)] py-6 md:pt-[var(--paddingTop)] md:pb-[var(--paddingBottom)] md:pr-[var(--paddingRight)] md:pl-[var(--paddingLeft)] relative">
        <div class="container-1320 mx-auto">
            @if (getSetting($layout_settings, 0))
            <h2 class="text-center text-tc_5xl section-title max-w-[870px] mx-auto !text-[var(--textColor)]" >
                {{ getSetting($layout_settings, 0) }}
            </h2>
            @endif
            @if (getSetting($layout_settings, 1))
            <p
                class="mt-2 sm:mt-4 text-center textarea-content text-[var(--textColor)] lg:text-tc_lg font-medium section-description max-w-[870px] mx-auto">
                {!! nl2br(e(getSetting($layout_settings, 1))) !!}
            </p>
            @endif
        </div>
        @if ($reviews && count($reviews) !== 0)
        <div
            class="container-1320 mx-auto mt-8 sm:mt-14">
            <div x-data="{ selectedTab: '{{ isset($reviews['Tripadvisor']) && $reviews['Tripadvisor']->count() ? 'Tripadvisor' : (isset($reviews['Google']) && $reviews['Google']->count() ? 'Google' : (isset($reviews['Trustpilot']) && $reviews['Trustpilot']->count() ? 'Trustpilot' : '')) }}' }">
                @if ($reviews && count($reviews) > 1)
                <div
                    x-on:keydown.right.prevent="$focus.wrap().next()"
                    x-on:keydown.left.prevent="$focus.wrap().previous()"
                    class="overflow-hidden">
                    <div class="flex gap-3 space-x-1 rounded-[60px] bg-[#FAFAFB] border border-[rgb(var(--base-color-30))] p-1 max-w-[874px] mx-auto snap-x snap-mandatory flex-nowrap overflow-auto">
                        @foreach ($reviews as $key => $review)
                        <button x-on:click="selectedTab = '{{ $key }}'" x-bind:aria-selected="selectedTab === '{{ $key }}'" x-bind:tabindex="selectedTab === '{{ $key }}' ? '0' : '-1'" x-bind:class="selectedTab === '{{ $key }}' ? 'bg-white shadow-2 text-[rgb(var(--base-color-100))]' : 'text-[rgba(var(--base-color-100),0.5)] hover:bg-white hover:shadow-2 hover:text-[rgb(var(--base-color-100))]'" class="snap-center whitespace-nowrap w-full rounded-[60px] py-2 px-4 text-sm flex items-center justify-center gap-2 focus:bg-white" type="button" role="tab" aria-controls="tabpanel{{ $key }}">
                            @if ($key == "Google")
                            <x-svgs.GoogleColorSvg />
                            @elseif ($key == "Tripadvisor")
                            <x-svgs.TripadvisorColorSvg />
                            @elseif ($key == "Trustpilot")
                            <x-svgs.TrustpilotColorSvg />
                            @endif
                            <span class="font-semibold leading-5 capitalize">{{ $key }}</span>
                            <span class="rounded-2xl bg-[#FAFAFA] px-2 border font-medium border-[rgb(var(--base-color-30))] text-tc_xs">{{ round($reviews[$key]->avg('rating'), 1) }}</span>
                        </button>
                        @endforeach
                    </div>
                </div>
                @endif
                <div class="mt-10">
                    @foreach ($reviews as $key => $review)
                    <div x-cloak x-show="selectedTab === '{{ $key }}'"
                        x-data="{
                            currentSlideIndex: 1,
                            slides: @js($review),
                            previous() {
                                if (this.currentSlideIndex > 1) {
                                    this.currentSlideIndex = this.currentSlideIndex - 1
                                } else {
                                    this.currentSlideIndex = this.slides.length
                                }
                            },
                            next() {
                                if (this.currentSlideIndex < this.slides.length) {
                                    this.currentSlideIndex = this.currentSlideIndex + 1
                                } else {
                                    this.currentSlideIndex = 1
                                }
                            },
                            animateItems() {
                                const items = this.$el.querySelectorAll('.review-item');
                                items.forEach((item, index) => {
                                    item.classList.remove('visible');
                                    setTimeout(() => {
                                        item.classList.add('visible');
                                    }, index * 50);
                                });
                            }
                        }"
                        x-init="
                            $nextTick(() => {
                                animateItems();
                            })
                        "
                        x-effect="selectedTab === '{{ $key }}' && animateItems()"
                        id="tabpanel{{ $key }}"
                        role="tabpanel"
                        aria-label="tab{{ $key }}"
                        class="relative w-full overflow-hidden">
                        <!-- Previous button -->
                        <button x-show="slides.length > 1" type="button" class="sm:hidden  h-[calc(100%-32px)] absolute outline-none btn-prev -left-0 top-0 z-[1] flex w-8 text-[rgb(var(--primary-color-100))] !bg-transparent items-center justify-center border-0 bg-none p-0 text-center" aria-label="previous slide" x-on:click="previous()">
                            <span
                                class="flex items-center justify-center -rotate-90 [&>svg]:w-5 [&>svg]:h-5">
                                <x-svgs.ChevronDownSvg />
                            </span>
                            <span
                                class="sr-only">
                                {{ $translations['Previous'] }}
                            </span>
                        </button>
                        <!-- Next button -->
                        <button x-show="slides.length > 1" type="button" class="sm:hidden h-[calc(100%-32px)] absolute outline-none btn-next -right-0 top-0 z-[1] flex w-8 text-[rgb(var(--primary-color-100))] !bg-transparent items-center justify-center border-0 bg-none p-0 text-center" aria-label="next slide" x-on:click="next()">
                            <span
                                class="flex items-center rounded-full rotate-90 [&>svg]:w-5 [&>svg]:h-5">
                                <x-svgs.ChevronDownSvg />
                            </span>
                            <span
                                class="sr-only">
                                {{ $translations['Next'] }}
                            </span>
                        </button>
                        <!-- Reviews slides -->
                        <div class="relative w-full sm:columns-2 gap-[22px] lg:columns-[var(--reviewsPerRow)]">
                            <template x-for="(item, index) in slides" :key="index">
                                <div x-show="currentSlideIndex === index + 1"
                                    class="sm:!block review-item">
                                    <div class="p-8 sm:p-6 bg-white border border-[rgb(var(--base-color-30))] rounded-3xl space-y-5 break-inside-avoid-column mb-[22px]">
                                        <div class="flex gap-3 items-center">
                                            <img :src="item.user_avatar" alt="avatar" class="rounded-full w-12 h-12 aspect-square" loading="lazy" width="48" height="48">
                                            <div class="flex flex-col gap-0.5">
                                                <span class="text-base text-[rgb(var(--base-color-100))] font-semibold leading-7" x-text="item.username"></span>
                                                <div class="relative" x-html="item.rating_html"></div>
                                            </div>
                                        </div>
                                        <div class="space-y-2" x-show="item.title || item.description">
                                            <h3 class="text-base font-semibold leading-7" x-show="item.title" x-text="item.title"></h3>
                                            <p class="font-normal" x-show="item.description" x-text="item.description"></p>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                        <!-- Indicators -->
                        <div x-show="slides.length > 1" class="sm:hidden flex justify-center items-center flex-wrap">
                            <template x-for="(slide, index) in slides" :key="index">
                                <button class="mx-[3px] box-content rounded-full h-3 w-3 flex-initial cursor-pointer transition-colors shadow-2"
                                    x-on:click="currentSlideIndex = index + 1"
                                    :class="[currentSlideIndex === index + 1 ? 'bg-[rgba(var(--primary-color-100),1)]' : 'bg-[rgba(var(--primary-color-100),0.4)]']"
                                    :aria-label="'slide ' + (index + 1)"></button>
                            </template>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @if (getSetting($layout_settings, 6) && getSetting($layout_settings, 5) )
              <div class="mt-8 sm:mt-14 text-center max-w-[326px] w-full mx-auto">
                  <x-button 
                      link="true" 
                      href="{{ getSetting($layout_settings, 6, null, '#') }}" 
                      outline="{{ getSetting($style_settings, 0) === 'ghost' }}" 
                      class="inline-block relative w-full overflow-hidden py-3.5 px-6 section-btn"
                  >
                      {{ getSetting($layout_settings, 5) }}
                  </x-button>
              </div>
            @endif
        </div>
        @endif
    </div>
</div>