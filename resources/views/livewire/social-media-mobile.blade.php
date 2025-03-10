<div
    x-data="{ isOpen: false }"
    class="social-media-mobile lg:hidden cursor-pointer fixed right-[var(--scroll-to-top-right-offset)] bottom-[calc(var(--scroll-to-top-bottom-offset)_+_50px)] z-[9999]"
>
    <label
        for="share-toggle"
        class="cursor-pointer relative z-10 flex items-center justify-center bg-[rgb(var(--base-color-80))] text-[rgb(var(--white-color))] aspect-square h-10 w-10 rounded-full shadow-[0px_4px_8px_0px_#0000001A]"
    >
        <input
            type="checkbox"
            id="share-toggle"
            x-model="isOpen"
            class="sr-only"
        />
        <x-svgs.ShareSvg class="w-5 h-5" />
    </label>
    @foreach ($socialMedia as $platform => $url)
        <a
            href="{{ $url }}"
            target="_blank"
            x-bind:style="
                isOpen
                    ? `transform: translateY(-${55 * {{ $loop->iteration }}}px) scale(1)`
                    : 'transform: scale(0.8)'
            "
            class="cursor-pointer text-[rgb(var(--base-color-100))] absolute top-0 transition-all duration-300 ease-in-out"
            title="{{ $translations["Share on"] }} {{ ucfirst($platform) }}"
        >
            <div
                class="flex items-center justify-center bg-[rgb(var(--white-color))] aspect-square h-10 w-10 rounded-full transition-shadow"
                :class="{ 'shadow-[0px_4px_8px_0px_#0000001A]': isOpen }"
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
            </div>
        </a>
    @endforeach
</div>
