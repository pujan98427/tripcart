<div class="review-wrapper">
    <h2 class="text-tc_4xl review-title">Traveler's Reviews</h2>
    <div class="space-y-10 md:space-y-[76px]">
        <div class="space-y-6 mt-8">
            @foreach (range(1, 3) as $i)
                <div class="border border-base-20 shadow-6 rounded-[32px] p-6">
                    <div class="flex items-center gap-4">
                        <img
                            class="rounded-full w-16 h-16"
                            src="/images/avatar.png"
                            alt="avatar"
                            widht="64"
                            height="64"
                        />
                        <div class="">
                            <div class="flex gap-4 items-center">
                                <strong
                                    class="font-semibold text-[rgb(var(--base-color-100))]"
                                >
                                    Andreas Karlsson
                                </strong>
                                <span class="relative">
                                    <span
                                        class="space-x-0.5 whitespace-nowrap text-base-30"
                                    >
                                        @for ($i = 0; $i < 5; $i++)
                                            <span
                                                class="inline-block align-middle"
                                            >
                                                <x-svgs.StarSvg />
                                            </span>
                                        @endfor
                                    </span>
                                    <span
                                        class="absolute top-0 left-0 space-x-0.5 overflow-hidden whitespace-nowrap text-[#FEC84B]"
                                        style="width: 50%"
                                    >
                                        @for ($i = 0; $i < 5; $i++)
                                            <span
                                                class="inline-block align-middle"
                                            >
                                                <x-svgs.StarSvg />
                                            </span>
                                        @endfor
                                    </span>
                                </span>
                                <span class="text-[rgb(var(--base-color-100))]">
                                    (5)
                                </span>
                            </div>
                            <span class="inline-block mt-0.5">
                                Sweden, 19th May 2023
                            </span>
                        </div>
                    </div>
                    <div class="mt-6">
                        <h3 class="text-tc_2xl">
                            Had the best experience on the EBC trek!
                        </h3>
                        <div class="space-y-4 mt-4">
                            <p>
                                I had the best time trekking to Everest Base
                                Camp with my wonderful guide Narayan and porter
                                Lak Kubir Rai!Not only was the weather
                                incredible and the views amazing (despite being
                                so late in the season), Narayan took such good
                                care of me!
                            </p>
                            <p>
                                I would definitely go trekking with Narayan and
                                Magical Nepal again!Thank you, Shakti, see you
                                again! :)
                            </p>
                        </div>
                        <div class="relative mt-6">
                            <div
                                class="sm:grid sm:grid-cols-2 md:grid-cols-4 max-[640px]:flex max-[640px]:item-center gap-2 max-[640px]:overflow-x-auto sm:overflow-hidden"
                            >
                                @for ($i = 0; $i < 4; $i++)
                                    <a
                                        class="relative group max-h-[150px] max-[640px]:min-w-[207px]"
                                    >
                                        <img
                                            class="w-full h-full object-cover cursor-pointer rounded-2xl"
                                            src="/images/blocks/blog/blog-0.jpg"
                                        />
                                        <span
                                            class="absolute top-2/4 left-2/4 group-hover:auto group-hover:scale-100 scale-[0.75] -translate-y-[calc(50%_-_10px)] group-hover:opacity-100 group-hover:visibility-100 -translate-x-2/4 group-hover:-translate-y-2/4 bg-[rgb(var(--white-color))] w-[64px] h-[64px] rounded-full flex items-center justify-center opacity-0 visibility-0 cursor-pointer z-[1] transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
                                        >
                                            <svg
                                                width="24"
                                                height="24"
                                                viewBox="0 0 24 24"
                                                fill="none"
                                                xmlns="http://www.w3.org/2000/svg"
                                            >
                                                <path
                                                    d="M21 21L16.65 16.65M11 8V14M8 11H14M19 11C19 15.4183 15.4183 19 11 19C6.58172 19 3 15.4183 3 11C3 6.58172 6.58172 3 11 3C15.4183 3 19 6.58172 19 11Z"
                                                    stroke="currentcolor"
                                                    stroke-width="2"
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                />
                                            </svg>
                                        </span>
                                    </a>
                                @endfor
                            </div>

                            <button
                                class="absolute bottom-4 right-4 shadow-1 bg-[rgb(var(--white-color))] inline-flex text-[rgb(var(--base-color-100))] items-center gap-1 text-tc_xs rounded-2xl px-3 py-2 hover:text-[rgb(var(--white-color))] hover:bg-[rgb(var(--primary-color-100))]"
                            >
                                <span>+ 3</span>
                                photos
                            </button>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        {{-- trip advisor --}}
        <div class="space-y-6">
            <div class="flex items-center gap-4">
                <div
                    class="w-16 h-16 flex items-center justify-center rounded-full bg-[#FBBC05]"
                >
                    <span
                        class="text-[rgba(var(--base-color-100))] text-tc_2xl"
                    >
                        5.0
                    </span>
                </div>
                <div class="">
                    <strong
                        class="font-semibold block text-[rgb(var(--base-color-100))]"
                    >
                        <x-svgs.TripadvisorTextSvg />
                    </strong>
                    <div class="flex items-center gap-2">
                        <span class="relative">
                            <span class="space-x-0.5 whitespace-nowrap">
                                @for ($i = 0; $i < 5; $i++)
                                    <span
                                        class="inline-block rounded-full align-middle h-[14px] bg-base-30 w-[14px]"
                                    ></span>
                                @endfor
                            </span>
                            <span
                                class="absolute top-0 left-0 space-x-0.5 overflow-hidden whitespace-nowrap text-[#00AA6C]"
                                style="width: 50%"
                            >
                                @for ($i = 0; $i < 5; $i++)
                                    <span
                                        class="inline-block rounded-full align-middle bg-[#00AA6C] w-[14px] h-[14px]"
                                    ></span>
                                @endfor
                            </span>
                        </span>
                        <span
                            class="border-b border-[rgb(var(--base-color-100))] text-[rgb(var(--base-color-100))]"
                        >
                            124 reviews
                        </span>
                    </div>
                </div>
            </div>

            <div
                class="space-y-6 border border-base-20 shadow-6 rounded-[32px] p-6"
            >
                @foreach (range(1, 3) as $i)
                    <div class="">
                        <div class="flex items-center gap-4">
                            <img
                                class="rounded-full w-16 h-16"
                                src="/images/avatar.png"
                                alt="avatar"
                                widht="64"
                                height="64"
                            />
                            <div class="">
                                <div class="flex gap-4 items-center">
                                    <strong
                                        class="font-semibold text-[rgb(var(--base-color-100))]"
                                    >
                                        Andreas Karlsson
                                    </strong>
                                    <span class="relative">
                                        <span
                                            class="space-x-0.5 whitespace-nowrap"
                                        >
                                            @for ($i = 0; $i < 5; $i++)
                                                <span
                                                    class="inline-block rounded-full align-middle h-[14px] bg-base-30 w-[14px]"
                                                ></span>
                                            @endfor
                                        </span>
                                        <span
                                            class="absolute top-0 left-0 space-x-0.5 overflow-hidden whitespace-nowrap text-[#00AA6C]"
                                            style="width: 50%"
                                        >
                                            @for ($i = 0; $i < 5; $i++)
                                                <span
                                                    class="inline-block rounded-full align-middle bg-[#00AA6C] w-[14px] h-[14px]"
                                                ></span>
                                            @endfor
                                        </span>
                                    </span>
                                    <span
                                        class="text-[rgb(var(--base-color-100))]"
                                    >
                                        (5)
                                    </span>
                                </div>
                                <span class="inline-block mt-0.5">
                                    Jun 21 , 2023
                                </span>
                            </div>
                        </div>
                        <div class="mt-6">
                            <h3 class="text-tc_2xl">
                                Had the best experience on the EBC trek!
                            </h3>
                            <div class="space-y-4 mt-4">
                                <p>
                                    I had the best time trekking to Everest Base
                                    Camp with my wonderful guide Narayan and
                                    porter Lak Kubir Rai!Not only was the
                                    weather incredible and the views amazing
                                    (despite being so late in the season),
                                    Narayan took such good care of me!
                                </p>
                                <p>
                                    I would definitely go trekking with Narayan
                                    and Magical Nepal again!Thank you, Shakti,
                                    see you again! :)
                                </p>
                            </div>
                            <div class="relative mt-6">
                                <div
                                    class="sm:grid sm:grid-cols-2 md:grid-cols-4 max-[640px]:flex max-[640px]:item-center gap-2 max-[640px]:overflow-x-auto sm:overflow-hidden"
                                >
                                    @for ($i = 0; $i < 4; $i++)
                                        <a
                                            class="relative group max-h-[150px] max-[640px]:min-w-[207px]"
                                        >
                                            <img
                                                class="w-full h-full object-cover cursor-pointer rounded-2xl"
                                                src="/images/blocks/blog/blog-0.jpg"
                                            />
                                            <span
                                                class="absolute top-2/4 left-2/4 group-hover:auto group-hover:scale-100 scale-[0.75] -translate-y-[calc(50%_-_10px)] group-hover:opacity-100 group-hover:visibility-100 -translate-x-2/4 group-hover:-translate-y-2/4 bg-[rgb(var(--white-color))] w-[64px] h-[64px] rounded-full flex items-center justify-center opacity-0 visibility-0 cursor-pointer z-[1] transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
                                            >
                                                <svg
                                                    width="24"
                                                    height="24"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    xmlns="http://www.w3.org/2000/svg"
                                                >
                                                    <path
                                                        d="M21 21L16.65 16.65M11 8V14M8 11H14M19 11C19 15.4183 15.4183 19 11 19C6.58172 19 3 15.4183 3 11C3 6.58172 6.58172 3 11 3C15.4183 3 19 6.58172 19 11Z"
                                                        stroke="currentcolor"
                                                        stroke-width="2"
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                    />
                                                </svg>
                                            </span>
                                        </a>
                                    @endfor
                                </div>

                                <button
                                    class="absolute bottom-4 right-4 shadow-1 bg-[rgb(var(--white-color))] inline-flex text-[rgb(var(--base-color-100))] items-center gap-1 text-tc_xs rounded-2xl px-3 py-2 hover:text-[rgb(var(--white-color))] hover:bg-[rgb(var(--primary-color-100))]"
                                >
                                    <span>+ 3</span>
                                    photos
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="border-t border-base-30"></div>
                @endforeach

                <div class="flex items-center justify-between gap-4">
                    <x-button
                        link="true"
                        class="flex rounded-[40px] items-center gap-2.5 !border-[#00AA6C] !bg-[#00AA6C] !text-white hover:opacity-90 py-3.5 px-6"
                    >
                        <span>
                            <x-svgs.TripadvisorSvg />
                        </span>
                        Write a Review
                    </x-button>
                    <button
                        class="text-tc_xs font-medium text-base-50 hover:text-[rgb(var(--primary-color-100))] underline underline-offset-4 hover:underline-offset-[6px]"
                    >
                        Load More Reviews
                    </button>
                </div>
            </div>
        </div>
        {{-- google review --}}
        <div class="space-y-6">
            <div class="flex items-center gap-4">
                <div
                    class="w-16 h-16 flex items-center justify-center rounded-full bg-[#FBBC05]"
                >
                    <span
                        class="text-[rgba(var(--base-color-100))] text-tc_2xl"
                    >
                        5.0
                    </span>
                </div>
                <div class="">
                    <strong
                        class="font-semibold block text-[rgb(var(--base-color-100))]"
                    >
                        <x-svgs.GoogleTextLogoSvg />
                    </strong>
                    <div class="flex items-center gap-2">
                        <span class="text-[rgb(var(--base-color-100))]">
                            5.0 Stars
                        </span>
                        <span class="relative">
                            <span
                                class="space-x-0.5 whitespace-nowrap text-[#FBBC05]"
                            >
                                @for ($i = 0; $i < 5; $i++)
                                    <span class="inline-block align-middle">
                                        <x-svgs.StarSvg />
                                    </span>
                                @endfor
                            </span>
                        </span>
                        <span
                            class="border-b border-[rgb(var(--base-color-100))] text-[rgb(var(--base-color-100))]"
                        >
                            124 reviews
                        </span>
                    </div>
                </div>
            </div>

            <div
                class="space-y-6 border border-base-20 shadow-6 rounded-[32px] p-6"
            >
                @foreach (range(1, 3) as $i)
                    <div class="">
                        <div class="flex items-center gap-4">
                            <img
                                class="rounded-full w-16 h-16"
                                src="/images/avatar.png"
                                alt="avatar"
                                widht="64"
                                height="64"
                            />
                            <div class="">
                                <div class="flex gap-4 items-center">
                                    <strong
                                        class="font-semibold text-[rgb(var(--base-color-100))]"
                                    >
                                        Andreas Karlsson
                                    </strong>
                                    <span class="relative">
                                        <span
                                            class="space-x-0.5 whitespace-nowrap text-[#FBBC05]"
                                        >
                                            @for ($i = 0; $i < 5; $i++)
                                                <span
                                                    class="inline-block align-middle"
                                                >
                                                    <x-svgs.StarSvg />
                                                </span>
                                            @endfor
                                        </span>
                                    </span>
                                    <span
                                        class="text-[rgb(var(--base-color-100))]"
                                    >
                                        (5)
                                    </span>
                                </div>
                                <span class="inline-block mt-0.5">
                                    Jun 21 , 2023
                                </span>
                            </div>
                        </div>
                        <div class="mt-6">
                            <h3 class="text-tc_2xl">
                                Had the best experience on the EBC trek!
                            </h3>
                            <div class="space-y-4 mt-4">
                                <p>
                                    I had the best time trekking to Everest Base
                                    Camp with my wonderful guide Narayan and
                                    porter Lak Kubir Rai!Not only was the
                                    weather incredible and the views amazing
                                    (despite being so late in the season),
                                    Narayan took such good care of me!
                                </p>
                                <p>
                                    I would definitely go trekking with Narayan
                                    and Magical Nepal again!Thank you, Shakti,
                                    see you again! :)
                                </p>
                            </div>
                            <div class="relative mt-6">
                                <div
                                    class="sm:grid sm:grid-cols-2 md:grid-cols-4 max-[640px]:flex max-[640px]:item-center gap-2 max-[640px]:overflow-x-auto sm:overflow-hidden"
                                >
                                    @for ($i = 0; $i < 4; $i++)
                                        <a
                                            class="relative group max-h-[150px] max-[640px]:min-w-[207px]"
                                        >
                                            <img
                                                class="w-full h-full object-cover cursor-pointer rounded-2xl"
                                                src="/images/blocks/blog/blog-0.jpg"
                                            />
                                            <span
                                                class="absolute top-2/4 left-2/4 group-hover:auto group-hover:scale-100 scale-[0.75] -translate-y-[calc(50%_-_10px)] group-hover:opacity-100 group-hover:visibility-100 -translate-x-2/4 group-hover:-translate-y-2/4 bg-[rgb(var(--white-color))] w-[64px] h-[64px] rounded-full flex items-center justify-center opacity-0 visibility-0 cursor-pointer z-[1] transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
                                            >
                                                <svg
                                                    width="24"
                                                    height="24"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    xmlns="http://www.w3.org/2000/svg"
                                                >
                                                    <path
                                                        d="M21 21L16.65 16.65M11 8V14M8 11H14M19 11C19 15.4183 15.4183 19 11 19C6.58172 19 3 15.4183 3 11C3 6.58172 6.58172 3 11 3C15.4183 3 19 6.58172 19 11Z"
                                                        stroke="currentcolor"
                                                        stroke-width="2"
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                    />
                                                </svg>
                                            </span>
                                        </a>
                                    @endfor
                                </div>

                                <button
                                    class="absolute bottom-4 right-4 shadow-1 bg-[rgb(var(--white-color))] inline-flex text-[rgb(var(--base-color-100))] items-center gap-1 text-tc_xs rounded-2xl px-3 py-2 hover:text-[rgb(var(--white-color))] hover:bg-[rgb(var(--primary-color-100))]"
                                >
                                    <span>+ 3</span>
                                    photos
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="border-t border-base-30"></div>
                @endforeach

                <div class="flex items-center justify-between gap-4">
                    <x-button
                        link="true"
                        class="flex rounded-[40px] items-center gap-2.5 !border-[#FBBC05] !bg-[#FBBC05] !text-base-100 hover:opacity-90 py-3.5 px-6"
                    >
                        <span>
                            <x-svgs.GoogleSvg />
                        </span>
                        Write a Review on Google
                    </x-button>
                    <button
                        class="text-tc_xs font-medium text-base-50 hover:text-[rgb(var(--primary-color-100))] underline underline-offset-4 hover:underline-offset-[6px]"
                    >
                        Load More Reviews
                    </button>
                </div>
            </div>
        </div>

        {{-- trust pilot --}}
        <div class="space-y-6">
            <div class="flex items-center gap-4">
                <div
                    class="w-16 h-16 flex items-center justify-center rounded-full bg-[#29B062]"
                >
                    <span class="text-white text-tc_2xl">5.0</span>
                </div>
                <div class="">
                    <strong
                        class="font-semibold block text-[rgb(var(--base-color-100))]"
                    >
                        <x-svgs.TrustPilotTextSvg />
                    </strong>
                    <div class="flex items-center gap-2">
                        <span class="text-[rgb(var(--base-color-100))]">
                            5.0 Stars
                        </span>
                        <span class="relative">
                            <span
                                class="space-x-0.5 whitespace-nowrap text-base-30"
                            >
                                @for ($i = 0; $i < 5; $i++)
                                    <span class="inline-block align-middle">
                                        <x-svgs.TrustPilotStarSvg />
                                    </span>
                                @endfor
                            </span>
                        </span>
                        <span
                            class="border-b border-[rgb(var(--base-color-100))] text-[rgb(var(--base-color-100))]"
                        >
                            124 reviews
                        </span>
                    </div>
                </div>
            </div>

            <div
                class="space-y-6 border border-base-20 shadow-6 rounded-[32px] p-6"
            >
                @foreach (range(1, 3) as $i)
                    <div class="">
                        <div class="flex items-center gap-4">
                            <img
                                class="rounded-full w-16 h-16"
                                src="/images/avatar.png"
                                alt="avatar"
                                widht="64"
                                height="64"
                            />
                            <div class="">
                                <div class="flex gap-4 items-center">
                                    <strong
                                        class="font-semibold text-[rgb(var(--base-color-100))]"
                                    >
                                        Andreas Karlsson
                                    </strong>
                                    <span class="relative">
                                        <span
                                            class="space-x-0.5 whitespace-nowrap text-base-30"
                                        >
                                            @for ($i = 0; $i < 5; $i++)
                                                <span
                                                    class="inline-block align-middle"
                                                >
                                                    <x-svgs.TrustPilotStarSvg />
                                                </span>
                                            @endfor
                                        </span>
                                    </span>
                                    <span
                                        class="text-[rgb(var(--base-color-100))]"
                                    >
                                        (5)
                                    </span>
                                </div>
                                <span class="inline-block mt-0.5">
                                    Jun 21 , 2023
                                </span>
                            </div>
                        </div>
                        <div class="mt-6">
                            <h3 class="text-tc_2xl">
                                Had the best experience on the EBC trek!
                            </h3>
                            <div class="space-y-4 mt-4">
                                <p>
                                    I had the best time trekking to Everest Base
                                    Camp with my wonderful guide Narayan and
                                    porter Lak Kubir Rai!Not only was the
                                    weather incredible and the views amazing
                                    (despite being so late in the season),
                                    Narayan took such good care of me!
                                </p>
                                <p>
                                    I would definitely go trekking with Narayan
                                    and Magical Nepal again!Thank you, Shakti,
                                    see you again! :)
                                </p>
                            </div>
                            <div class="relative mt-6">
                                <div
                                    class="sm:grid sm:grid-cols-2 md:grid-cols-4 max-[640px]:flex max-[640px]:item-center gap-2 max-[640px]:overflow-x-auto sm:overflow-hidden"
                                >
                                    @for ($i = 0; $i < 4; $i++)
                                        <a
                                            class="relative group max-h-[150px] max-[640px]:min-w-[207px]"
                                        >
                                            <img
                                                class="w-full h-full object-cover cursor-pointer rounded-2xl"
                                                src="/images/blocks/blog/blog-0.jpg"
                                            />
                                            <span
                                                class="absolute top-2/4 left-2/4 group-hover:auto group-hover:scale-100 scale-[0.75] -translate-y-[calc(50%_-_10px)] group-hover:opacity-100 group-hover:visibility-100 -translate-x-2/4 group-hover:-translate-y-2/4 bg-[rgb(var(--white-color))] w-[64px] h-[64px] rounded-full flex items-center justify-center opacity-0 visibility-0 cursor-pointer z-[1] transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
                                            >
                                                <svg
                                                    width="24"
                                                    height="24"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    xmlns="http://www.w3.org/2000/svg"
                                                >
                                                    <path
                                                        d="M21 21L16.65 16.65M11 8V14M8 11H14M19 11C19 15.4183 15.4183 19 11 19C6.58172 19 3 15.4183 3 11C3 6.58172 6.58172 3 11 3C15.4183 3 19 6.58172 19 11Z"
                                                        stroke="currentcolor"
                                                        stroke-width="2"
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                    />
                                                </svg>
                                            </span>
                                        </a>
                                    @endfor
                                </div>

                                <button
                                    class="absolute bottom-4 right-4 shadow-1 bg-[rgb(var(--white-color))] inline-flex text-[rgb(var(--base-color-100))] items-center gap-1 text-tc_xs rounded-2xl px-3 py-2 hover:text-[rgb(var(--white-color))] hover:bg-[rgb(var(--primary-color-100))]"
                                >
                                    <span>+ 3</span>
                                    photos
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="border-t border-base-30"></div>
                @endforeach

                <div class="flex items-center justify-between gap-4">
                    <x-button
                        link="true"
                        class="flex rounded-[40px] items-center gap-2.5 !border-[#00AA6C] hover:opacity-90 !text-white !bg-[#00AA6C] py-3.5 px-6"
                    >
                        <span>
                            <x-svgs.TrustpilotSvg />
                        </span>
                        Write a Review on Trustpilot
                    </x-button>
                    <button
                        class="text-tc_xs font-medium text-base-50 hover:text-[rgb(var(--primary-color-100))] underline underline-offset-4 hover:underline-offset-[6px]"
                    >
                        Load More Reviews
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
