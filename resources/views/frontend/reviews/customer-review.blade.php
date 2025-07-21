<div>
    @if(isset($selectedReviews) && !empty($selectedReviews))
    <div class="border-b border-[rgb(var(--base-color-20))]">
        <nav aria-label="review-tabs" class="-mb-px flex justify-center">
            @foreach ($selectedReviews as $index => $review)
                <a
                    class="inline-flex items-center border-b px-4 sm:px-16 py-3 text-sm font-semibold capitalize !no-underline {{ $reviews["selectedReview"] === $review ? "tab-active text-[rgb(var(--primary-color-100))] border-[rgb(var(--primary-color-100))] border-b-2" : "border-transparent hover:border-[rgb(var(--primary-color-100))] !text-[rgb(var(--base-color-80))] hover:!text-[rgb(var(--primary-color-100))]" }}"
                    href="{{ Route::currentRouteName() == "page.show" ? "?type=" . $review : "javascript:void(0)" }}"
                >
                    {{ $review }}
                </a>
            @endforeach
        </nav>
    </div>
    <div class="pt-7 lg:pt-14 w-full mx-auto">
        <div>
            <div class="mx-auto">
                <div class="flex justify-center">
                    <div
                        class="flex items-center gap-4 p-6 rounded-full bg-base-10"
                    >
                        <div
                            class="w-16 h-16 flex items-center justify-center rounded-full text-white bg-[#00AA6C]"
                        >
                            <span class="text-tc_2xl font-semibold">
                                {{ $reviews["average_rating"] }}
                            </span>
                        </div>
                        <div
                            class="flex items-center gap-4 sm:flex-row flex-col"
                        >
                            <div
                                class="flex items-center"
                            >
                                @if ($reviews["selectedReview"] == "google")
                                    <x-svgs.GoogleFullLogoSvg />
                                @elseif ($reviews["selectedReview"] == "tripadvisor")
                                    <x-svgs.TripadvisorFullSvg />
                                @elseif ($reviews["selectedReview"] == "trustpilot")
                                    <x-svgs.TrustPilotFullSvg />
                                @endif
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="relative">
                                    @if ($reviews["selectedReview"] == "google")
                                        <x-custom-review.google-rating
                                            :rating="$reviews['average_rating']"
                                        />
                                    @elseif ($reviews["selectedReview"] == "tripadvisor")
                                        <x-custom-review.tripadvisor-rating
                                            :rating="$reviews['average_rating']"
                                        />
                                    @elseif ($reviews["selectedReview"] == "trustpilot")
                                        <x-custom-review.trustpilot-rating
                                            :rating="$reviews['average_rating']"
                                        />
                                    @endif
                                </div>
                                <span
                                    class="underline-offset-4 text-tc_sm underline text-[rgb(var(--base-color-80))]"
                                >
                                    {{ $reviews["total_reviews"] }} reviews
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mt-12">
                    <div
                        class="mt-6 sm:columns-2 gap-6 lg:columns-3"
                        id="reviews-container"
                    >
                        @foreach ($reviews["data"] as $review)
                        <div
                            class="space-y-6 w-full mt-6 sm:inline-block rounded-2xl border border-[rgb(var(--base-color-20))] p-6">
                            <div>
                                <div class="flex items-center gap-2 mb-4">
                                    <div class="relative">
                                        @if ($reviews["selectedReview"] == "google")
                                        <x-custom-review.google-rating
                                            :rating="(float)$review['rating']" />
                                        @elseif ($reviews["selectedReview"] == "tripadvisor")
                                        <x-custom-review.tripadvisor-rating
                                            :rating="(float)$review['rating']" />
                                        @elseif ($reviews["selectedReview"] == "trustpilot")
                                        <x-custom-review.trustpilot-rating
                                            :rating="(float)$review['rating']" />
                                        @endif
                                    </div>
                                    <span
                                        class="leading-[1.2] text-tc_sm text-[rgb(var(--base-color-100))]">
                                        ({{ (float)$review["rating"] }})
                                    </span>
                                </div>
                                @if ($review["title"])
                                <h2 class="!text-tc_base font-semibold text-[rgb(var(--base-color-100))] mb-2 leading-7">
                                    {{ $review["title"] }}
                                </h2>
                                @endif
                                @if ($review["description"])
                                <div
                                    x-data="{
                                            expanded: false,
                                            wordCount: '{{ str_word_count($review["description"]) }}',
                                        }">
                                    <p
                                        :class="{ 'line-clamp-5': !expanded } "
                                    >
                                        {{ $review["description"] }}
                                    </p>
                                    <label
                                        x-show="wordCount >= 50"
                                        class="flex items-center cursor-pointer mt-4">
                                        <input
                                            type="checkbox"
                                            class="sr-only"
                                            x-model="expanded" />
                                        <span
                                            class="underline-offset-4 text-tc_sm hover:underline-offset-[6px] underline text-[rgb(var(--base-color-100))] hover:text-[rgb(var(--primary-color-100))] transition-all duration-300"
                                            x-show="!expanded">
                                            Read More
                                        </span>
                                        <span
                                            class="underline-offset-4 text-tc_sm hover:underline-offset-[6px] underline text-[rgb(var(--base-color-100))] hover:text-[rgb(var(--primary-color-100))] transition-all duration-300"
                                            x-show="expanded">
                                            Read Less
                                        </span>
                                    </label>
                                </div>
                                @endif
                            </div>
                            @if ($review["images"] && count($review["images"]) > 0)
                            <div class="mt-3 grid grid-cols-2 md:grid-cols-4 gap-1">
                                @foreach ($review["images"] as $image)
                                <figure>
                                    <img src="{{ $image["image_path"] }}" alt="image" class="size-full rounded object-cover aspect-square" width="550" height="414" loading="lazy">
                                </figure>
                                @endforeach
                            </div>
                            @endif
                            <div class="flex items-center gap-x-4">
                                <img
                                    class="size-16 rounded-full"
                                    src="{{ $review["user_avatar"] }}"
                                    alt="{{ $review["username"] }}" />
                                <div>
                                    <div
                                        class="font-semibold text-[rgb(var(--base-color-100))]">
                                        {{ $review["username"] }}
                                    </div>
                                    <div
                                        class="text-tc_sm text-[rgb(var(--base-color-70))]">
                                        {{ $review["review_time_formatted"]??\Carbon\Carbon::parse($review["review_time"])->format('M d, Y') }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @if ($reviews["has_more_pages"])
                        <div class="mt-12 text-center">
                            <x-button
                                id="load-more-btn"
                                data-selected-review="{{ $reviews['selectedReview'] }}"
                                onclick="loadMoreReviews()"
                                class="px-6 py-2.5"
                            >
                                Load More...
                            </x-button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="text-center">
        <p class="text-tc_base text-[rgb(var(--base-color-100))]">
            No reviews found
        </p>
    </div>
    @endif
</div>
