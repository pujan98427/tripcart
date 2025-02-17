@foreach ($reviews["data"] as $review)
    <div class="pt-6 sm:inline-block sm:w-full">
        <figure
            class="rounded-2xl border border-[rgb(var(--base-color-30))] p-6"
        >
            <div class="flex items-center gap-4 sm:flex-row flex-col">
                <div class="flex items-center gap-2">
                    <span class="relative">
                        <span class="whitespace-nowrap -space-x-[2px]">
                            @for ($i = 0; $i < (float)$review['rating']; $i++)
                                <span
                                    class="inline-block rounded-full align-middle h-[16px] w-[16px] bg-base-30"
                                ></span>
                            @endfor
                        </span>
                        <span
                            class="absolute top-0 left-0 -space-x-[2px] overflow-hidden whitespace-nowrap text-[#00AA6C]"
                            style="width: calc(4 / 5) * 100%"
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
            <blockquote class="text-[rgb(var(--base-color-70))] reset mt-4">
                <p>{{ $review["description"] }}</p>
            </blockquote>
            <figcaption class="mt-6 flex items-center gap-x-4">
                <img
                    class="size-16 rounded-full"
                    src="{{ $review["user_avatar"] }}"
                    alt="{{ $review["username"] }}"
                />
                <div>
                    <div
                        class="font-semibold text-[rgb(var(--base-color-100))]"
                    >
                        {{ $review["username"] }}
                    </div>
                    <div class="text-tc_sm text-[rgb(var(--base-color-70))]">
                        {{ $review["review_time_formatted"] }}
                    </div>
                </div>
            </figcaption>
        </figure>
    </div>
@endforeach
