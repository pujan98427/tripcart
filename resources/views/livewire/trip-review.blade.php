<div class="review-wrapper scroll-mt-16" id="review">
    <h2 class="text-tc_4xl review-title">
        {{ $review_label ?: "Travelers' Reviews" }}
    </h2>
    <div class="space-y-10 mt-8 md:space-y-[76px]" >
        {{-- trip advisor --}}
        @if ($tripadvisor_reviews)
            <div class="space-y-6 scroll-mt-16" id="tripadvisor-review">
                <div class="flex items-center gap-4" lazy >
                    <div
                        class="w-16 h-16 flex items-center justify-center rounded-full text-white bg-[#00AA6C]"
                    >
                        <span class="text-tc_2xl font-semibold">
                            {{ $tripadvisor_reviews["average_rating"] }}
                        </span>
                    </div>
                    <div class="">
                        <strong
                            class="font-semibold block text-[rgb(var(--base-color-100))]"
                        >
                            <x-svgs.TripadvisorFullSvg />
                        </strong>
                        <div class="flex items-center gap-2">
                            <span class="relative">
                                <span class="whitespace-nowrap -space-x-[2px]">
                                    @for ($i = 0; $i < 5; $i++)
                                        <span
                                            class="inline-block rounded-full align-middle h-[16px] w-[16px] bg-base-30"
                                        ></span>
                                    @endfor
                                </span>
                                <span
                                    class="absolute top-0 left-0 -space-x-[2px] overflow-hidden whitespace-nowrap text-[#00AA6C]"
                                    style="width: {{ ($tripadvisor_reviews["average_rating"] / 5) * 100 }}%;"
                                    >
                                    @for ($i = 0; $i < $tripadvisor_reviews['average_rating']; $i++)
                                        <span
                                            class="inline-block rounded-full align-middle h-[16px] bg-[#00AA6C] w-[16px]"
                                        ></span>
                                    @endfor
                                </span>
                            </span>
                            <span>
                                <a
                                    href="{{ $tripadvisor_reviews['review_link'] }}"
                                    aria-label="link"
                                    target="_blank"
                                    rel="noopener noreferrer nofollow"
                                    class="border-b leading-[1.2] border-[rgb(var(--base-color-100))] text-[rgb(var(--base-color-100))]"
                                >
                                    {{ $tripadvisor_reviews["review_count"] }}
                                    {{ $tripadvisor_reviews["review_count"] > 1 ? translation('reviews') : translation('review') }}
                                </a>
                            </span>
                        </div>
                    </div>
                </div>

                <div
                    class="space-y-6 border border-base-20 shadow-6 rounded-[32px] p-6" lazy
                >
                    @foreach ($tripadvisorData as $tripadvisor_review)
                        <div class="" >
                            <div class="flex gap-4 items-center">
                                <img
                                    loading="lazy"
                                    class="rounded-full w-16 h-16"
                                    src="{{ $tripadvisor_review['user_avatar'] }}"
                                    alt="avatar"
                                    width="120"
                                    height="120"
                                    
                                />
                                <div class="">
                                    <div
                                        class="flex gap-1 sm:gap-4 sm:items-center flex-col sm:flex-row"
                                    >
                                        <strong
                                            class="font-semibold text-[rgb(var(--base-color-100))]"
                                        >
                                            {{ $tripadvisor_review['username']}}
                                        </strong>
                                        <span class="relative">
                                            <span class="whitespace-nowrap -space-x-[2px]">
                                                @for ($i = 0; $i < $tripadvisor_review['rating']; $i++)
                                                    <span
                                                        class="inline-block rounded-full align-middle h-[16px] bg-[#00AA6C] w-[16px]"
                                                    ></span>
                                                @endfor
                                            </span>
                                        </span>
                                    </div>
                                    <span class="inline-block mt-0.5">
                                        {{ \Carbon\Carbon::parse($tripadvisor_review['review_time'])->format("M d, Y") }}
                                    </span>
                                </div>
                            </div>
                            <div class="mt-6">
                                <h3 class="text-tc_lg">
                                    {{ $tripadvisor_review['title'] }}
                                </h3>
                                <div class="space-y-4 mt-4">
                                    <p>{{ $tripadvisor_review['description'] }}</p>
                                </div>
                                @if ($tripadvisor_review["images"])
                                    <div class="mt-3 grid grid-cols-4 md:grid-cols-6 gap-2">
                                        @foreach ($tripadvisor_review["images"] as $image)
                                            <figure>
                                                <img loading="lazy" src="{{ $image["image_path"] }}" alt="image" class="w-full rounded h-full object-cover aspect-square"  width="550"
                                                height="414" >
                                            </figure>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="border-t border-base-30"></div>
                    @endforeach

                    <div
                        class="flex items-center flex-wrap justify-between gap-4"
                    >
                        <x-button
                            link="true"
                            href="{{ $tripadvisor_reviews['review_link'] }}"
                            target="_blank"
                            rel="noopener noreferrer nofollow"
                            class="flex !rounded-[50px] items-center gap-2.5 !border-[#00AA6C] !bg-[#00AA6C] !text-white hover:opacity-90 py-3.5 px-6 font-semibold"
                        >
                            <span>
                                <x-svgs.TripadvisorSvg />
                            </span>
                            {{ translation('write-a-review') }}
                        </x-button>
                        @if ($currentTripadvisorIndex < count($tripadvisor_reviews["reviews"]))
                            <button
                                wire:click="loadMoreData('tripadvisor')"
                                class="text-tc_xs font-medium text-base-50 hover:text-[rgb(var(--primary-color-100))] underline underline-offset-4 hover:underline-offset-[6px] inline-flex items-center gap-2"
                                wire:loading.attr="disabled"
                                wire:target="loadMoreData('tripadvisor')"
                            >
                                <span wire:loading.delay wire:target="loadMoreData('tripadvisor')">
                                    <x-svgs.SpinnerSvg class="animate-spin" />
                                </span>
                                {{ translation('load-more-reviews') }}
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        {{-- google review --}}
        @if ($google_reviews)
            <div class="space-y-6 scroll-mt-16" id="google-review">
                <div class="flex items-center gap-4" lazy >
                    <div
                        class="w-16 h-16 flex items-center justify-center rounded-full bg-[#FBBC05]"
                    >
                        <span
                            class="text-[rgba(var(--base-color-100))] text-tc_2xl font-semibold"
                        >
                            {{ $google_reviews["average_rating"] }}
                        </span>
                    </div>
                    <div class="">
                        <strong
                            class="font-semibold block text-[rgb(var(--base-color-100))]"
                        >
                            <x-svgs.GoogleFullLogoSvg />
                        </strong>
                        <div
                            class="flex gap-2 sm:gap-4 items-center flex-wrap flex-row"
                        >
                            <span class="text-[rgb(var(--base-color-100))]">
                                {{ $google_reviews["average_rating"] }} {{ translation('stars') }}
                            </span>
                            <span class="relative">
                                <span class="whitespace-nowrap text-base-30 -space-x-[4px]">
                                    @for ($i = 0; $i < 5 ; $i++)
                                        <span class="inline-block align-middle">
                                            <x-svgs.StarSvg />
                                        </span>
                                    @endfor
                                </span>
                                <span
                                    class="absolute top-0 left-0 -space-x-[4px] overflow-hidden whitespace-nowrap text-[#FEC84B]"
                                    style="width: {{ ($google_reviews['average_rating'] / 5) * 100 }}%;"
                                >
                                    @for ($i = 0; $i < $google_reviews['average_rating'] ; $i++)
                                        <span class="inline-block align-middle">
                                            <x-svgs.StarSvg />
                                        </span>
                                    @endfor
                                </span>
                            </span>
                            <span>
                                <a
                                    href="{{ $google_reviews['review_link'] }}"
                                    aria-label="link"
                                    target="_blank"
                                    rel="noopener noreferrer nofollow"
                                    class="border-b leading-[1.2] border-[rgb(var(--base-color-100))] text-[rgb(var(--base-color-100))]"
                                >
                                    {{ $google_reviews["review_count"] }}
                                    {{ $google_reviews["review_count"] > 1 ? translation('reviews') : translation('review') }}
                                </a>
                            </span>
                        </div>
                    </div>
                </div>

                <div
                    class="space-y-6 border border-base-20 shadow-6 rounded-[32px] p-6" lazy
                >
                    @foreach ($googleData as $google_review)
                        <div class="" >
                            <div class="flex items-center gap-4">
                                <img
                                    loading="lazy"
                                    class="rounded-full w-16 h-16"
                                    src="{{ $google_review["user_avatar"] }}"
                                    alt="avatar"
                                     width="120"
                                    height="120"
                                    
                                />
                                <div class="">
                                    <div
                                        class="flex gap-1 sm:gap-4 sm:items-center flex-col sm:flex-row"
                                    >
                                        <strong
                                            class="font-semibold text-[rgb(var(--base-color-100))]"
                                        >
                                            {{ $google_review["username"] }}
                                        </strong>
                                        <span class="relative">
                                            <span
                                                class="whitespace-nowrap text-[#FBBC05] -space-x-[4px]"
                                            >
                                                @for ($i = 0; $i < $google_review['rating']; $i++)
                                                    <span
                                                        class="inline-block align-middle"
                                                    >
                                                        <x-svgs.StarSvg />
                                                    </span>
                                                @endfor
                                            </span>
                                        </span>
                                    </div>
                                    <span class="inline-block mt-0.5">
                                        {{ \Carbon\Carbon::parse($google_review["review_time"])->format("M d, Y") }}
                                    </span>
                                </div>
                            </div>
                            <div class="mt-6">
                                <div class="space-y-4 mt-4">
                                    <p>{{ $google_review["description"] }}</p>
                                </div>
                            </div>
                            @if ($google_review["images"])
                                    <div class="image-wrapper mt-3 grid grid-cols-4 md:grid-cols-6 gap-2">
                                        @foreach ($google_review["images"] as $image)
                                            <figure>
                                                <img loading="lazy" src="{{ $image["image_path"] }}" alt="image" class="size-full rounded object-cover aspect-square"  width="550"
                                                height="414"> 
                                            </figure>
                                        @endforeach
                                    </div>
                                @endif
                        </div>
                        <div class="border-t border-base-30"></div>
                    @endforeach

                    <div
                        class="flex items-center flex-wrap justify-between gap-4"
                    >
                        <x-button
                            link="true"
                            aria-label="link"
                            :href="$google_reviews['review_link']"
                            target="_blank"
                            rel="noopener noreferrer nofollow"
                            class="flex !rounded-[50px] items-center gap-2.5 !border-[#FBBC05] !bg-[#FBBC05] !text-base-100 hover:opacity-90 py-3.5 px-6 font-semibold"
                        >
                            <span>
                                <x-svgs.GoogleSvg />
                            </span>
                            {{ translation('write-a-review-on-google') }}
                        </x-button>
                        @if ($currentGoogleIndex < count($google_reviews["reviews"]))
                            <button
                                wire:click="loadMoreData('google')"
                                class="text-tc_xs font-medium text-base-50 hover:text-[rgb(var(--primary-color-100))] underline underline-offset-4 hover:underline-offset-[6px] inline-flex items-center gap-2"
                                wire:loading.attr="disabled"
                                wire:target="loadMoreData('google')"
                            >
                                <span wire:loading.delay wire:target="loadMoreData('google')">
                                    <x-svgs.SpinnerSvg class="animate-spin" />
                                </span>
                                {{ translation('load-more-reviews') }}
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        {{-- trust pilot --}}
        @if ($trustpilot_reviews)
            <div class="space-y-6 scroll-mt-16" id="trustpilot-review">
                <div class="flex items-center gap-4" lazy >
                    <div
                        class="w-16 h-16 flex items-center justify-center rounded-full bg-[#29B062]"
                    >
                        <span class="text-white text-tc_2xl font-semibold">
                            {{ $trustpilot_reviews["average_rating"] }}
                        </span>
                    </div>
                    <div class="">
                        <strong
                            class="font-semibold block text-[rgb(var(--base-color-100))]"
                        >
                            <x-svgs.TrustPilotFullSvg />
                        </strong>
                        <div class="flex items-center flex-wrap gap-2">
                            <span class="text-[rgb(var(--base-color-100))]">
                                {{ $trustpilot_reviews["average_rating"] }}
                                {{ translation('stars') }}
                            </span>
                            <span class="relative">
                                <span class="whitespace-nowrap text-base-30">
                                    @for ($i = 0; $i < 5; $i++)
                                        <span class="inline-block align-middle">
                                            <x-svgs.TrustPilotStarSvg />
                                        </span>
                                    @endfor
                                </span>
                                <span
                                    class="absolute top-0 left-0 overflow-hidden whitespace-nowrap text-[#29B062]"
                                    style="width: {{ ($trustpilot_reviews['average_rating'] / 5) * 100 }}%;"
                                    >
                                    @for ($i = 0; $i < $trustpilot_reviews['average_rating']; $i++)
                                        <span class="inline-block align-middle">
                                            <x-svgs.TrustPilotStarSvg />
                                        </span>
                                    @endfor
                                </span>
                            </span>
                            <a
                                href="{{ $trustpilot_reviews['review_link'] }}"
                                aria-label="link"
                                target="_blank"
                                rel="noopener noreferrer nofollow"
                                class="border-b leading-[1.2] border-[rgb(var(--base-color-100))] text-[rgb(var(--base-color-100))]"
                            >
                                {{ $trustpilot_reviews["review_count"] }}
                                {{ $trustpilot_reviews["review_count"] > 1 ? translation('reviews') : translation('review') }}
                            </a>
                        </div>
                    </div>
                </div>

                <div
                    class="space-y-6 border border-base-20 shadow-6 rounded-[32px] p-6" lazy
                >
                    @foreach ($trustpilotData as $trustpilot_review)
                        <div class="">
                            <div class="flex items-center gap-4">
                                
                                <img
                                    loading="lazy"
                                    class="rounded-full w-16 h-16"
                                    src="{{ $trustpilot_review["user_avatar"] }}"
                                    alt="avatar"
                                    width="120"
                                    height="120"
                                />
                                <div class="">
                                    <div
                                        class="flex gap-2 sm:gap-4 sm:items-center flex-col sm:flex-row"
                                    >
                                        <strong
                                            class="font-semibold text-[rgb(var(--base-color-100))]"
                                        >
                                            {{ $trustpilot_review["username"] }}
                                        </strong>
                                        <span class="relative">
                                            <span
                                                class="whitespace-nowrap text-[#29B062]"
                                            >
                                                @for ($i = 0; $i < $trustpilot_review['rating']; $i++)
                                                    <span
                                                        class="inline-block align-middle"
                                                    >
                                                        <x-svgs.TrustPilotStarSvg />
                                                    </span>
                                                @endfor
                                            </span>
                                        </span>
                                    </div>
                                    <span class="inline-block mt-0.5">
                                        {{ \Carbon\Carbon::parse($trustpilot_review["review_time"])->format("M d, Y") }}
                                    </span>
                                </div>
                            </div>
                            <div class="mt-6">
                                <h3 class="text-tc_lg">
                                    {{ $trustpilot_review["title"] }}
                                </h3>
                                <div class="space-y-4 mt-4">
                                    <p>
                                        {{ $trustpilot_review["description"] }}
                                    </p>
                                </div>
                                @if ($trustpilot_review["images"])
                              
                                    <div class="mt-3 grid grid-cols-4 md:grid-cols-6 gap-2">
                                        @foreach ($trustpilot_review["images"] as $image)
                                        
                                        <figure>
                                            <img loading="lazy" src="{{ $image["image_path"] }}" alt="image" class="w-full rounded h-full object-cover aspect-square"   width="550"
                                            height="414">

                                        </figure>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="border-t border-base-30"></div>
                    @endforeach

                    <div
                        class="flex items-center flex-wrap justify-between gap-4"
                    >
                        <x-button
                            link="true"
                            href="{{ $trustpilot_reviews['review_link'] }}"
                            target="_blank"
                            rel="noopener noreferrer nofollow"
                            class="flex !rounded-[50px] items-center gap-2.5 !border-[#00AA6C] hover:opacity-90 !text-white !bg-[#00AA6C] py-3.5 px-6 font-semibold"
                        >
                            <span>
                                <x-svgs.TrustpilotSvg />
                            </span>
                            {{ translation('write-a-review-on-trustpilot') }}
                        </x-button>
                        @if ($currentTrustpilotIndex < count($trustpilot_reviews["reviews"]))
                            <button
                                wire:click="loadMoreData('trustpilot')"
                                class="text-tc_xs font-medium text-base-50 hover:text-[rgb(var(--primary-color-100))] underline underline-offset-4 hover:underline-offset-[6px] inline-flex items-center gap-2"
                                wire:loading.attr="disabled"
                                wire:target="loadMoreData('trustpilot')"
                            >
                                <span wire:loading.delay wire:target="loadMoreData('trustpilot')">
                                    <x-svgs.SpinnerSvg class="animate-spin" />
                                </span>
                                {{ translation('load-more-reviews') }}
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>
