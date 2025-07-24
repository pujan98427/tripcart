<div class="faq-wrapper">
    <div class="flex items-center justify-between mb-10">
        <h2 class="text-tc_4xl faq-title">{{ $sectionTitle }}</h2>
        <div
            class="flex items-center gap-2"
            x-data="{ enable_faq_switch: false }"
        >
            <span
                class="text-[rgb(var(--base-color-80))] text-tc_xs font-medium whitespace-nowrap expand-btn"
            >
                {{ $translations['expand-all'] }}
            </span>
            {{-- <livewire:switch-toggle :component="'faq'"/> --}}
            <button
                type="button"
                @click="enable_faq_switch = !enable_faq_switch; $dispatch('state-show-all-faqs', enable_faq_switch)"
                class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-all duration-200 ease-in-out focus:outline-none"
                :class="{'bg-[rgb(var(--primary-color-100))]': enable_faq_switch, 'bg-primary-10': !enable_faq_switch}"
                role="switch"
                :aria-checked="enable_faq_switch"
            >
                <span
                    aria-hidden="true"
                    :class="{ 'translate-x-5':enable_faq_switch, 'translate-x-0': !enable_faq_switch}"
                    class="pointer-events-none will-change-transform inline-block h-5 w-5 transform rounded-full bg-[rgb(var(--white-color))] shadow ring-0 transition duration-200 ease-in-out"
                ></span>
            </button>
        </div>
    </div>

    <div class="space-y-4">
        @foreach ($faqs as $faq)
            @if (in_array($faq["type"], ["faq", "global-faq"]))
                <livewire:accordion
                    :activeAccordion="$expandItinerary"
                    :title="$faq['title']"
                    :description="$faq['description']"
                />
                @if (! $loop->last)
                    <div
                        class="border-b border-[rgb(var(--base-color-20))] my-4"
                    ></div>
                @endif
            @else
                <div>
                    <p
                        class="bg-base-20 font-medium text-center text-tc_lg rounded-lg px-4 md:px-6 py-2.5 mb-4"
                    >
                        {{ $faq["title"] }}
                    </p>
                    @foreach ($faq["child"] as $child_faq)
                        <div class="">
                            <livewire:accordion
                                :activeAccordion="$expandItinerary"
                                :title="$child_faq['title']"
                                :description="$child_faq['description']"
                            />
                            @if (! $loop->last)
                                <div
                                    class="border-b border-[rgb(var(--base-color-20))] my-4"
                                ></div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @endif
        @endforeach
    </div>
</div>
