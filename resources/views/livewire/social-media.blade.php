<div
    class="social-media hidden lg:block my-8 lg:my-0 lg:absolute lg:h-full lg:top-0 lg:-left-[5px] lg:z-[9998] laptop-xl:-left-[60px] 2xl:-left-[80px]"
>
    <div class="sticky top-14 mt-14">
        <div class="flex flex-row flex-wrap lg:flex-col gap-4">
            @foreach ($socialMedia as $platform => $url)
                <a
                    href="{{ $url }}"
                    target="_blank"
                    class="translate-x-0 translate-y-0 hover:translate-x-1 focus-visible:translate-x-1 transition duration-200 ease-in-out cursor-pointer text-[rgb(var(--base-color-100))] group relative"
                    title="{{ $translations["Share on"] }} {{ ucfirst($platform) }}"
                >
                    <div
                        class="flex items-center justify-center bg-[rgb(var(--white-color))] aspect-square h-10 w-10 rounded-full shadow-[0px_4px_8px_0px_#0000001A]"
                    >
                        @switch($platform)
                            @case("facebook")
                                <x-svgs.FacebookColorSvg />

                                @break
                            @case("twitter")
                                <x-svgs.TwitterSvg />

                                @break
                            @case("linkedin")
                                <x-svgs.LinkedInBrandSvg />

                                @break
                            @case("whatsapp")
                                <x-svgs.WhatsappSvg />

                                @break
                            @case("pinterest")
                                <x-svgs.PinterestSvg />

                                @break
                            @case("telegram")
                                <x-svgs.TelegramSvg />

                                @break
                            @case("reddit")
                                <x-svgs.RedditSvg />

                                @break
                            @case("email")
                                <x-svgs.EmailColorSvg />

                                @break
                        @endswitch
                        <div
                            class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-x-0 group-focus-visible:visible group-focus-visible:opacity-100 group-focus-visible:scale-100 group-focus-visible:translate-x-0 scale-[0.75] translate-x-[19px] left-[calc(100%_+_20px)] top-1/2 -translate-y-1/2 w-max max-w-[250px] sm:max-w-[300px] shadow-9 px-3 py-2 bg-[rgb(var(--base-color-100))] rounded-lg block custom-transition leading-4"
                        >
                            <span
                                class="border-[6px] -left-3 top-1/2 -translate-y-1/2 inline-block drop-shadow-1 absolute border-transparent border-r-base-90"
                            ></span>
                            <span
                                class="text-tc_xs text-[rgb(var(--white-color))] font-semibold text-[12px]"
                            >
                                {{ $translations["Share on"] }}
                                {{ ucfirst($platform) }}
                            </span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</div>
