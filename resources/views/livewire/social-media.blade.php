
<div  x-data="{ 
    isOpen: false,
    isVisible: false,
checkVisibility() {
    const tripDetailContainer = document.querySelector('.trip-detail-container'); // Get the trip section
    const footer = document.querySelector('footer'); // Get the footer section

    if (!tripDetailContainer) return; // Exit if the trip section doesn't exist

    const rect = tripDetailContainer.getBoundingClientRect();
    const footerRect = footer?.getBoundingClientRect(); // Ensure footer exists

    // Check if trip section is fully in view
     const isEntering = rect.top <= 0;
    
    // Check if footer is in view (to hide when reaching the footer)
    const isLeaving =  footerRect.top<= 0;

    this.isVisible = isEntering && !isLeaving; // Show only when in trip section and not in footer

    if (!this.isVisible) {
        this.isOpen = false; // Close mobile share buttons when out of view
    }
},

    init() {
        setTimeout(() => this.checkVisibility(), 500); // Delay for DOM readiness
        window.addEventListener('scroll', () => this.checkVisibility());
        window.addEventListener('resize', () => this.checkVisibility());
    }
}"
   
    class="social-media fixed transition-all duration-300 ease-in-out lg:absolute right-[var(--scroll-to-top-right-offset)] bottom-[calc(var(--scroll-to-top-bottom-offset)_+_50px)] lg:right-[unset] lg:bottom-[unset]  lg:my-0  lg:h-full lg:top-0 lg:left-0 lg:z-[9998]  "
    :class="{ 'translate-x-0 opacity-100': isVisible, 'translate-x-20 opacity-0': !isVisible }"
      x-show="isVisible"
      x-cloak
      @click.outside="isOpen = false"
>
    <label
        for="share-toggle"
        class="cursor-pointer lg:hidden relative z-10 flex items-center justify-center bg-[rgb(var(--base-color-80))] text-[rgb(var(--white-color))] aspect-square h-10 w-10 rounded-full shadow-[0px_4px_8px_0px_#0000001A]"
    >
        <input
            type="checkbox"
            id="share-toggle"
            x-model="isOpen"
            class="sr-only text-[rgb(var(--white-color))]"
        />
        <x-svgs.ShareSvg class="w-5 h-5 text-[rgb(var(--white-color))]" />
    </label>
    <div class="lg:sticky lg:top-14 lg:mt-14">
        <div class="flex flex-row flex-wrap lg:flex-col    ">
            @foreach ($socialMedia as $platform => $url)
                <a
                    href="{{ $url }}"
                    target="_blank"
                    class="lg:translate-x-0 lg:translate-y-0 last:lg:border-b lg:border-t lg:border-x  lg:border-[rgb(var(--base-color-30))] lg:hover:translate-x-1 lg:focus-visible:translate-x-1 transition-all duration-200 ease-in-out cursor-pointer text-[rgb(var(--base-color-100))] group absolute top-0 lg:relative max-lg:scale-[0.8] "
                    title="{{ $translations["Share on"] }} {{ ucfirst($platform) }}"
                    x-bind:style="isOpen ? `transform: translateY(-${45 * {{ $loop->iteration }}}px) scale(1)` : ''"
                >
                    <div
                        class="flex items-center justify-center  aspect-square bg-[rgb(var(--white-color))] h-10 w-10 lg:max-laptop-xl:h-8  lg:max-laptop-xl:w-8  lg:max-laptop-xl:scale-[0.8] transition-shadow rounded-full lg:rounded-none {{ ucfirst($platform) }}"
                       :class="{ 'shadow-[0px_4px_8px_0px_#0000001A]': isOpen }"
                        >
                        @switch($platform)
                            @case("facebook")
                                <x-svgs.FacebookColorSvg class="" />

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
                            class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-x-0 group-focus-visible:visible group-focus-visible:opacity-100 group-focus-visible:scale-100 group-focus-visible:translate-x-0 scale-[0.75] translate-x-[19px] left-[calc(100%_+_20px)] top-1/2 -translate-y-1/2 w-max max-w-[250px] sm:max-w-[300px] shadow-9 px-3 py-2 bg-[rgb(var(--base-color-100))] rounded-lg lg:block hidden custom-transition leading-4"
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
