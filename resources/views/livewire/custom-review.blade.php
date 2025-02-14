<div x-data="reviewTab" x-init="init">
    <div>
        <div class="border-b border-[rgb(var(--base-color-20))]">
            <nav aria-label="review-tabs" class="-mb-px flex justify-center">
                @foreach ($selectedReviews as $index => $review)
                    <button
                        class="inline-flex items-center border-b px-4 sm:px-16 py-3 text-sm font-semibold capitalize"
                        :class="{
                            'tab': true,
                            'tab-active text-[rgb(var(--primary-color-100))] border-[rgb(var(--primary-color-100))] border-b-2': '{{ $selectedReview }}' === '{{ $review }}',
                            'border-transparent hover:border-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--primary-color-100))]': '{{ $selectedReview }}' !== '{{ $review }}'
                        }"
                        wire:click="setSelectedReview('{{ $review }}')"
                    >
                        {{ $review }} {{ $selectedReview }}
                    </button>
                @endforeach
            </nav>
        </div>

        <div class="pt-7 lg:pt-12 container-1320 mx-auto">
            <div wire:transition.scale.90.origin.center.top.duration.500ms>
                <div class="mx-auto">
                    <div class="flex justify-center">
                        <div
                            class="flex items-center gap-4 p-6 rounded-full bg-base-10"
                        >
                            <div
                                class="w-16 h-16 flex items-center justify-center rounded-full text-white bg-[#00AA6C]"
                            >
                                <span class="text-tc_2xl font-semibold">
                                    4.7
                                </span>
                            </div>
                            <div
                                class="flex items-center gap-4 sm:flex-row flex-col"
                            >
                                <strong
                                    class="font-semibold block text-[rgb(var(--base-color-100))]"
                                >
                                    <x-svgs.TripadvisorFullSvg />
                                </strong>
                                <div class="flex items-center gap-2">
                                    <span class="relative">
                                        <span
                                            class="whitespace-nowrap -space-x-[2px]"
                                        >
                                            @for ($i = 0; $i < 5; $i++)
                                                <span
                                                    class="inline-block rounded-full align-middle h-[16px] w-[16px] bg-base-30"
                                                ></span>
                                            @endfor
                                        </span>
                                        <span
                                            class="absolute top-0 left-0 -space-x-[2px] overflow-hidden whitespace-nowrap text-[#00AA6C]"
                                            style="width: calc(4 / 5) * 100%"
                                        >
                                            @for ($i = 0; $i < 5; $i++)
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
                                            111 reviews
                                        </a>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-12">
                        <div class="-mt-6 sm:columns-2 gap-6 lg:columns-3">
                            @php
                                $testimonials = [
                                    [
                                        "description" => [
                                            "TripCart made our vacation planning so easy and stress-free. We found the best deals and had an amazing
                                                                                                            time! Highly recommend using TripCart for all your travel needs.",
                                        ],
                                        "image" => "https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
                                        "name" => "Emily Johnson",
                                        "date" => "July 15, 2023",
                                    ],
                                    [
                                        "description" => [
                                            "Thanks to TripCart, we discovered hidden gems we would have never found on our own. The customer service
                                                                                                            was exceptional and very responsive.",
                                        ],
                                        "image" => "https://images.unsplash.com/photo-1500648767791-00dcc994a43e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
                                        "name" => "Michael Brown",
                                        "date" => "August 10, 2023",
                                    ],
                                    [
                                        "description" => [
                                            "TripCart's recommendations were spot on. We had the best vacation ever! The booking process was seamless
                                                                                                            and very user-friendly.",
                                        ],
                                        "image" => "https://images.unsplash.com/photo-1529626455594-4ff0802cfb7e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
                                        "name" => "Sarah Wilson",
                                        "date" => "September 5, 2023",
                                    ],
                                    [
                                        "description" => [
                                            "We saved so much money and time using TripCart. Everything was perfectly organized.
                                                                                                            Will definitely use TripCart again for our next trip.",
                                        ],
                                        "image" => "https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
                                        "name" => "David Lee",
                                        "date" => "October 20, 2023",
                                    ],
                                    [
                                        "description" => [
                                            "TripCart provided us with an unforgettable travel experience. The itinerary was perfect.
                                                                                                            The app is very intuitive and easy to use.",
                                        ],
                                        "image" => "https://images.unsplash.com/photo-1544005313-94ddf0286df2?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
                                        "name" => "Laura Martinez",
                                        "date" => "November 12, 2023",
                                    ],
                                    [
                                        "description" => [
                                            "Our family trip was a huge success thanks to TripCart. Everything went smoothly.
                                                                                                            The travel tips and guides were very helpful.",
                                        ],
                                        "image" => "https://images.unsplash.com/photo-1517841905240-472988babdf9?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
                                        "name" => "James Anderson",
                                        "date" => "December 1, 2023",
                                    ],
                                ];
                            @endphp

                            @foreach ($testimonials as $testimonial)
                                <div class="pt-6 sm:inline-block sm:w-full">
                                    <figure
                                        class="rounded-2xl border border-[rgb(var(--base-color-30))] p-6"
                                    >
                                        <div
                                            class="flex items-center gap-4 sm:flex-row flex-col"
                                        >
                                            <div
                                                class="flex items-center gap-2"
                                            >
                                                <span class="relative">
                                                    <span
                                                        class="whitespace-nowrap -space-x-[2px]"
                                                    >
                                                        @for ($i = 0; $i < 5; $i++)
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
                                                        @for ($i = 0; $i < 5; $i++)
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
                                            @foreach ($testimonial["description"] as $paragraph)
                                                <p>{{ $paragraph }}</p>
                                            @endforeach
                                        </blockquote>
                                        <figcaption
                                            class="mt-6 flex items-center gap-x-4"
                                        >
                                            <img
                                                class="size-16 rounded-full"
                                                src="{{ $testimonial["image"] }}"
                                                alt="{{ $testimonial["name"] }}"
                                            />
                                            <div>
                                                <div
                                                    class="font-semibold text-[rgb(var(--base-color-100))]"
                                                >
                                                    {{ $testimonial["name"] }}
                                                </div>
                                                <div
                                                    class="text-tc_sm text-[rgb(var(--base-color-70))]"
                                                >
                                                    {{ $testimonial["date"] }}
                                                </div>
                                            </div>
                                        </figcaption>
                                    </figure>
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-12 text-center">
                            <x-button class="px-6 py-2.5">
                                Load More...
                            </x-button>
                        </div>
                    </div>

                    {{-- scrolling animation test --}}
                    <div
                        class="testimonial-container relative overflow-hidden h-64 mt-12"
                    >
                        <div
                            class="testimonial-list animate-scroll -mt-6 sm:columns-2 gap-6 lg:columns-3"
                        >
                            @php
                                $testimonial1s = [
                                    [
                                        "description" => [
                                            "TripCart made our vacation planning so easy and stress-free. We found the best deals and had an amazing
                                                                                                            time! Highly recommend using TripCart for all your travel needs.",
                                        ],
                                        "image" => "https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
                                        "name" => "Emily Johnson",
                                        "date" => "July 15, 2023",
                                    ],
                                    [
                                        "description" => [
                                            "Thanks to TripCart, we discovered hidden gems we would have never found on our own. The customer service
                                                                                                            was exceptional and very responsive.",
                                        ],
                                        "image" => "https://images.unsplash.com/photo-1500648767791-00dcc994a43e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
                                        "name" => "Michael Brown",
                                        "date" => "August 10, 2023",
                                    ],
                                    [
                                        "description" => [
                                            "TripCart's recommendations were spot on. We had the best vacation ever! The booking process was seamless
                                                                                                            and very user-friendly.",
                                        ],
                                        "image" => "https://images.unsplash.com/photo-1529626455594-4ff0802cfb7e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
                                        "name" => "Sarah Wilson",
                                        "date" => "September 5, 2023",
                                    ],
                                    [
                                        "description" => [
                                            "We saved so much money and time using TripCart. Everything was perfectly organized.
                                                                                                            Will definitely use TripCart again for our next trip.",
                                        ],
                                        "image" => "https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
                                        "name" => "David Lee",
                                        "date" => "October 20, 2023",
                                    ],
                                    [
                                        "description" => [
                                            "TripCart provided us with an unforgettable travel experience. The itinerary was perfect.
                                                                                                            The app is very intuitive and easy to use.",
                                        ],
                                        "image" => "https://images.unsplash.com/photo-1544005313-94ddf0286df2?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
                                        "name" => "Laura Martinez",
                                        "date" => "November 12, 2023",
                                    ],
                                    [
                                        "description" => [
                                            "Our family trip was a huge success thanks to TripCart. Everything went smoothly.
                                                                                                            The travel tips and guides were very helpful.",
                                        ],
                                        "image" => "https://images.unsplash.com/photo-1517841905240-472988babdf9?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
                                        "name" => "James Anderson",
                                        "date" => "December 1, 2023",
                                    ],
                                    [
                                        "description" => [
                                            "TripCart made our vacation planning so easy and stress-free. We found the best deals and had an amazing
                                                                                                            time! Highly recommend using TripCart for all your travel needs.",
                                        ],
                                        "image" => "https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
                                        "name" => "Emily Johnson",
                                        "date" => "July 15, 2023",
                                    ],
                                    [
                                        "description" => [
                                            "Thanks to TripCart, we discovered hidden gems we would have never found on our own. The customer service
                                                                                                            was exceptional and very responsive.",
                                        ],
                                        "image" => "https://images.unsplash.com/photo-1500648767791-00dcc994a43e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
                                        "name" => "Michael Brown",
                                        "date" => "August 10, 2023",
                                    ],
                                    [
                                        "description" => [
                                            "TripCart's recommendations were spot on. We had the best vacation ever! The booking process was seamless
                                                                                                            and very user-friendly.",
                                        ],
                                        "image" => "https://images.unsplash.com/photo-1529626455594-4ff0802cfb7e?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
                                        "name" => "Sarah Wilson",
                                        "date" => "September 5, 2023",
                                    ],
                                    [
                                        "description" => [
                                            "We saved so much money and time using TripCart. Everything was perfectly organized.
                                                                                                            Will definitely use TripCart again for our next trip.",
                                        ],
                                        "image" => "https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
                                        "name" => "David Lee",
                                        "date" => "October 20, 2023",
                                    ],
                                    [
                                        "description" => [
                                            "TripCart provided us with an unforgettable travel experience. The itinerary was perfect.
                                                                                                            The app is very intuitive and easy to use.",
                                        ],
                                        "image" => "https://images.unsplash.com/photo-1544005313-94ddf0286df2?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
                                        "name" => "Laura Martinez",
                                        "date" => "November 12, 2023",
                                    ],
                                    [
                                        "description" => [
                                            "Our family trip was a huge success thanks to TripCart. Everything went smoothly.
                                                                                                            The travel tips and guides were very helpful.",
                                        ],
                                        "image" => "https://images.unsplash.com/photo-1517841905240-472988babdf9?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80",
                                        "name" => "James Anderson",
                                        "date" => "December 1, 2023",
                                    ],
                                ];
                            @endphp

                            @foreach ($testimonial1s as $testimonial1)
                                <div
                                    class="testimonial-item pt-6 sm:inline-block sm:w-full"
                                >
                                    <figure
                                        class="rounded-2xl border border-[rgb(var(--base-color-30))] p-6"
                                    >
                                        <div
                                            class="flex items-center gap-4 sm:flex-row flex-col"
                                        >
                                            <div
                                                class="flex items-center gap-2"
                                            >
                                                <span class="relative">
                                                    <span
                                                        class="whitespace-nowrap -space-x-[2px]"
                                                    >
                                                        @for ($i = 0; $i < 5; $i++)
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
                                                        @for ($i = 0; $i < 5; $i++)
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
                                            @foreach ($testimonial1["description"] as $paragraph)
                                                <p>{{ $paragraph }}</p>
                                            @endforeach
                                        </blockquote>
                                        <figcaption
                                            class="mt-6 flex items-center gap-x-4"
                                        >
                                            <img
                                                class="size-16 rounded-full"
                                                src="{{ $testimonial1["image"] }}"
                                                alt="{{ $testimonial1["name"] }}"
                                            />
                                            <div>
                                                <div
                                                    class="font-semibold text-[rgb(var(--base-color-100))]"
                                                >
                                                    {{ $testimonial1["name"] }}
                                                </div>
                                                <div
                                                    class="text-tc_sm text-[rgb(var(--base-color-70))]"
                                                >
                                                    {{ $testimonial1["date"] }}
                                                </div>
                                            </div>
                                        </figcaption>
                                    </figure>
                                </div>
                            @endforeach
                        </div>
                        <div
                            class="pointer-events-none absolute inset-x-0 top-0 h-32 bg-gradient-to-b from-gray-50"
                        ></div>
                        <div
                            class="pointer-events-none absolute inset-x-0 bottom-0 h-32 bg-gradient-to-t from-gray-50"
                        ></div>
                    </div>

                    <style>
                        .testimonial-container {
                            position: relative;
                            overflow: hidden;
                            height: 694px; /* Adjust height as needed */
                        }

                        .testimonial-list {
                            animation: scroll 30s linear infinite;
                        }

                        @keyframes scroll {
                            0% {
                                transform: translateY(0%);
                            }
                            100% {
                                transform: translateY(-50%);
                            }
                        }

                        .testimonial-item {
                            flex: none;
                            min-height: 100%;
                        }
                    </style>
                </div>
            </div>
        </div>
    </div>
</div>
