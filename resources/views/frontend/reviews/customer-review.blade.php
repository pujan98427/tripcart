<div>
    <div class="border-b border-[rgb(var(--base-color-20))]">
        <nav aria-label="review-tabs" class="-mb-px flex justify-center">
            @foreach ($selectedReviews as $index => $review)
                <a
                    class="inline-flex items-center border-b px-4 sm:px-16 py-3 text-sm font-semibold capitalize {{ $reviews['selectedReview'] === $review ? "tab-active text-[rgb(var(--primary-color-100))] border-[rgb(var(--primary-color-100))] border-b-2" : "border-transparent hover:border-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--primary-color-100))]" }}"
                    href="{{ Route::currentRouteName()=='page.show' ? '?type='.$review : 'javascript:void(0)' }}"
                >
                    {{ $review }}
                </a>
            @endforeach
        </nav>
    </div>

    <div class="pt-7 lg:pt-12 container-1320 mx-auto">
        <div>
            <div class="mx-auto">
                <div class="flex justify-center">
                    <div
                        class="flex items-center gap-4 p-6 rounded-full bg-base-10"
                    >
                        <div
                            class="w-16 h-16 flex items-center justify-center rounded-full text-white bg-[#00AA6C]"
                        >
                            <span class="text-tc_2xl font-semibold">{{$reviews['average_rating']}}</span>
                        </div>
                        <div
                            class="flex items-center gap-4 sm:flex-row flex-col"
                        >
                            <strong
                                class="font-semibold block text-[rgb(var(--base-color-100))]"
                            >
                            @if($reviews['selectedReview']=='google')
                                <x-svgs.GoogleFullLogoSvg />
                            @elseif($reviews['selectedReview']=='tripadvisor')
                                <x-svgs.TripadvisorFullSvg />
                            @elseif($reviews['selectedReview']=='trustpilot')
                                <x-svgs.TrustPilotFullSvg />
                            @endif
                            </strong>
                            <div class="flex items-center gap-2">
                                <span class="relative">
                                    <span
                                        class="whitespace-nowrap -space-x-[2px]"
                                    >
                                        @for ($i = 0; $i < $reviews['average_rating']; $i++)
                                            <span
                                                class="inline-block rounded-full align-middle h-[16px] w-[16px] bg-base-30"
                                            ></span>
                                        @endfor
                                    </span>
                                    <span
                                        class="absolute top-0 left-0 -space-x-[2px] overflow-hidden whitespace-nowrap text-[#00AA6C]"
                                        style="width: calc(4 / 5) * 100%"
                                    >
                                        @for ($i = 0; $i < $reviews['average_rating']; $i++)
                                            <span
                                                class="inline-block rounded-full align-middle h-[16px] bg-[#00AA6C] w-[16px]"
                                            ></span>
                                        @endfor
                                    </span>
                                </span>
                                <span>
                                    <a
                                        aria-label="link"
                                        target="_blank"
                                        rel="noopener noreferrer nofollow"
                                        class="border-b leading-[1.2] text-tc_sm border-[rgb(var(--base-color-100))] text-[rgb(var(--base-color-100))]"
                                    >
                                        {{$reviews['total_reviews']}} reviews
                                    </a>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-12">
                    <div class="mt-6 sm:columns-2 gap-6 lg:columns-3" id="reviews-container">
                        @foreach ($reviews['data'] as $review)
                            <div class="pt-6 sm:inline-block sm:w-full">
                                <figure
                                    class="rounded-2xl border border-[rgb(var(--base-color-30))] p-6"
                                >
                                    <div
                                        class="flex items-center gap-4 sm:flex-row flex-col"
                                    >
                                        <div class="flex items-center gap-2">
                                            <span class="relative">
                                                <span
                                                    class="whitespace-nowrap -space-x-[2px]"
                                                >
                                                    @for ($i = 0; $i < (float)$review['rating']; $i++)
                                                        <span
                                                            class="inline-block rounded-full align-middle h-[16px] w-[16px] bg-base-30"
                                                        ></span>
                                                    @endfor
                                                </span>
                                                <span
                                                    class="absolute top-0 left-0 -space-x-[2px] overflow-hidden whitespace-nowrap text-[#00AA6C]"
                                                    style="
                                                        width: calc(4 / 5) *
                                                            100%;
                                                    "
                                                >
                                                    @for ($i = 0; $i < (float)$review['rating']; $i++)
                                                        <span
                                                            class="inline-block rounded-full align-middle h-[16px] bg-[#00AA6C] w-[16px]"
                                                        ></span>
                                                    @endfor
                                                </span>
                                            </span>
                                            <span>
                                                <span
                                                    class="leading-[1.2] text-tc_sm text-[rgb(var(--base-color-100))]"
                                                >
                                                    (5)
                                                </span>
                                            </span>
                                        </div>
                                    </div>
                                    <blockquote
                                        class="text-[rgb(var(--base-color-70))] reset mt-4"
                                    >
                                            <p>{{ $review["description"] }}</p>
                                    </blockquote>
                                    <figcaption
                                        class="mt-6 flex items-center gap-x-4"
                                    >
                                        <img
                                            class="size-16 rounded-full"
                                            src="{{ $review['user_avatar'] }}"
                                            alt="{{ $review['username'] }}"
                                        />
                                        <div>
                                            <div
                                                class="font-semibold text-[rgb(var(--base-color-100))]"
                                            >
                                                {{ $review["username"] }}
                                            </div>
                                            <div
                                                class="text-tc_sm text-[rgb(var(--base-color-70))]"
                                            >
                                                {{ $review["review_time_formatted"] }}
                                            </div>
                                        </div>
                                    </figcaption>
                                </figure>
                            </div>
                        @endforeach
                    </div>
                    @if($reviews['has_more_pages'])
                        <div class="mt-12 text-center">
                            <x-button id="load-more-btn" data-selected-review="{{ $reviews['selectedReview'] }}" onclick="loadMoreReviews()" class="px-6 py-2.5">Load More...</x-button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>