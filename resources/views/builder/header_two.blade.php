@push('styles')
    <style>
        :root{
            --heading-h1-size: {{$h1Size}};
            --heading-h2-size: {{$h2Size}};
            --heading-h3-size: {{$h3Size}};
            --heading-h4-size: {{$h4Size}};
            --heading-h5-size: {{$h5Size}};
            --heading-h6-size: {{$h6Size}};
            --text-base: {{$bodyTextSize}};
            --travelSaas-fontFamily: {{$bodyFontFamily}};
            --travelSaas-heading-fontFamily: {{$headingFontFamily}};
            --button-font-size: {{$btnFontSize}};
            --button-border-radius-top: {{$btnBorderRadiusTop}};
            --button-border-radius-right: {{$btnBorderRadiusRight}};
            --button-border-radius-bottom: {{$btnBorderRadiusBottom}};
            --button-border-radius-left: {{$btnBorderRadiusLeft}};
            --button-font-color: {{$btnFontColor}};
            --button-bg-color: {{$btnBgColor}};
            --button-border-color: {{$btnBorderColor}};
            --button-hover-font-color: {{$btnHoverFontColor}};
            --button-hover-bg-color: {{$btnHoverBgColor}};
            --button-hover-border-color: {{$btnHoverBorderColor}};
            --base-color-100: {{$headingColor}};
            --base-color-70: {{$bodyColor}};
            --primary-color-100: {{$brandColor}};
            --enable-scroll-to-top: {{$isScrollToTopEnabled}};
            --scroll-to-top-bg-color: {{$scrollToTopBgColor}};
            --scroll-to-top-size: {{$scrollToTopSize}};
            --scroll-to-top-right-offset: {{$scrollToTopRightOffset}};
            --scroll-to-top-bottom-offset: {{$scrollToTopBottomOffset}};
        }

        .has-children:hover>.sub-menu {
            opacity: 1;
            visibility: visible;
        }

        .desktop-menu ul ul {
            left: 100%;
            right: auto;
            top: 0;
        }

        .mobile-menu,
        .mobile-menu ul {
            list-style: none;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        .mobile-menu ul {
            margin-left: 15px;
            transition: max-height .3s ease-in-out;
        }

        .mobile-menu ul ul {

            margin-left: 15px;
            transition: max-height .3s ease-in-out;
        }

        .mobile-menu li ul {
            max-height: 0 !important;
            transition: max-height 0.5s ease-in-out;
            animation-iteration-count: infinite;
            animation-direction: alternate;
        }

        .mobile-menu ul ul ul {

            margin-left: 15px;
            transition: max-height 0.3s ease-out;
        }

        .mobile-menu .sub-menu.show-list {
            max-height: 500px !important;
            transition: max-height 0.5s ease-in-out;
            animation-iteration-count: infinite;
            animation-direction: alternate;
        }
    </style>
@endpush

<header class="relative">
    <div class="">
        <div class="container-1320 mx-auto">
            <div
                class="flex items-center justify-between flex-wrap gap-4 py-5"
            >
                <!-- logo -->
                <livewire:site-branding :site_logo="$siteLogo" />
                <!-- contact & social icon -->
                <div
                    class="flex items-center [&>*:not(:first-child)]:border-l [&>*:not(:first-child)]:border-[rgb(var(--base-color-30))] [&>*:not(:first-child)]:pl-3 [&>*:not(:first-child)]:ml-3"
                >
                    <div
                        class="flex items-center [&>*:not(:first-child)]:border-l [&>*:not(:first-child)]:border-[rgb(var(--base-color-30))] [&>*:not(:first-child)]:pl-3 [&>*:not(:first-child)]:ml-3"
                    >
                        <div
                            class="inline-flex items-center gap-2 text-sm text-[var(--topHeaderTextColor)]"
                        >
                            <span class="inline-block align-middle text-[var(--topHeaderIconColor)]"
                                >
                                <x-svgs.PhoneSvg />
                            </span>
                            <p>(+12) 123 456 7890</p>
                        </div>
                        <div
                            class="inline-flex items-center gap-2 text-sm text-[var(--topHeaderTextColor)]"
                        >
                            <span class="inline-block align-middle  text-[var(--topHeaderIconColor)]">
                                <x-svgs.EmailSvg />
                            </span>
                            <p>email@domain.com</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-8 text-lg">
                        <a
                            class="text-[rgb(var(--base-color-90))] hover:text-[rgb(var(--primary-color-100))] text-sm"
                            href=" "
                        >
                        <x-svgs.FacebookSvg />
                        </a>
                        <a
                            class="text-[rgb(var(--base-color-90))] hover:text-[rgb(var(--primary-color-100))] text-sm"
                            href=""
                        >
                        <x-svgs.TwitterSvg />
                        </a>

                        <a
                            class="text-[rgb(var(--base-color-90))] hover:text-[rgb(var(--primary-color-100))]"
                            href=""
                        >
                        <x-svgs.InstagramSvg />
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="bg-[var(--bottomBackgroundColor)]">
        <div class="container-1320 mx-auto">
            <nav aria-label="Global" class=" ">
                <div class="flex lg:hidden">
                    <button
                        class="-m-2.5 inline-flex items-center justify-center rounded-md p-2.5 text-[rgb(var(--base-color-100))]"
                        type="button"
                    >
                        <span class="sr-only">Open main menu</span>
                        <x-svgs.Bars3IconSvg />
                    </button>
                </div>
                <div
                    class="hidden lg:flex lg:items-center lg:justify-between lg:gap-x-8"
                >
                    <div class="lg:flex lg:gap-x-8">
                        <ul class="lg:flex lg:gap-x-8 desktop-menu">
                            @foreach ($navigations as $navigation)
                                <li class="relative group {{ count($navigation['links']) ? 'has-children' : '' }}">
                                    @if (count($navigation['links']) < 1)
                                        <a href="{{ $navigation['link'] }}"
                                            class="group-hover:text-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--primary-color-100))]">{{ $navigation['name'] }}</a>
                                    @else
                                        <span class="inline-flex group items-center gap-2 hover:text-[rgb(var(--primary-color-100))] cursor-pointer">
                                            {{ $navigation['name'] }}
                                            <span class="inline-block rotate-180 text-base-90 group-hover:text-[rgb(var(--primary-color-100))]">
                                                <x-svgs.ChevronDownSvg />
                                            </span>
                                        </span>
                                        <ul
                                            class="sub-menu opacity-0 rounded-lg invisible absolute top-full right-0 z-10 bg-[rgb(var(--white-color))]  shadow-8 min-w-[230px]">
                                            @foreach ($navigation['links'] as $secondLevel)
                                                <li
                                                    class="relative group  {{ count($secondLevel['links']) ? 'has-children' : '' }}">
                                                    @if (count($secondLevel['links']) > 0)
                                                        <a href="{{ $secondLevel['link'] }}"
                                                            class="px-3.5 py-2 flex justify-between items-center hover:text-[rgb(var(--primary-color-100))]">
                                                            {{ $secondLevel['name'] }}
                                                            <span class="inline-block rotate-90 text-base-90">
                                                                <x-svgs.ChevronDownSvg />
                                                            </span>
                                                        </a>
                                                        <ul
                                                            class="sub-menu opacity-0 rounded-lg invisible absolute z-10 bg-[rgb(var(--white-color))] shadow-8  min-w-[230px]">
                                                            @foreach ($secondLevel['links'] as $thirdLevel)
                                                                <li class="relative group">
                                                                    <a href="{{ $thirdLevel['link'] }}"
                                                                        class="px-3.5 py-2 block hover:text-[rgb(var(--primary-color-100))]">{{ $thirdLevel['name'] }}</a>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    @else
                                                        <a href="{{ $secondLevel['link'] }}"
                                                            class="px-3.5 py-2 block hover:text-[rgb(var(--primary-color-100))]">{{ $secondLevel['name'] }}</a>
                                                    @endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <a
                        class="inline-block group text-white font-medium transition-all bg-gradient-custom py-3.5 px-6"
                        href=""
                    >
                        Departure Calendar
                        <span
                            class="inline-block transition-all ease-in-out ml-2.5 group-hover:ml-3"
                        >
                            <svg
                                width="16"
                                height="9"
                                viewBox="0 0 16 9"
                                fill="none"
                                xmlns="http://www.w3.org/2000/svg"
                            >
                                <path
                                    d="M12.01 3.5H0V5.5H12.01V8.5L16 4.5L12.01 0.5V3.5Z"
                                    fill="white"
                                />
                            </svg>
                        </span>
                    </a>
                </div>
            </nav>
            @if ($isOpen)
            <div class="lg:hidden">
                <div class="fixed inset-0 z-50 bg-base-90/20" wire:click="toggleMenu"></div>
                <div
                    class="fixed inset-y-0 right-0 z-[9999] w-full overflow-y-auto transition-all ease-in-out duration-300 bg-[rgb(var(--white-color))] px-6 py-6 sm:max-w-sm  sm:ring-1 sm:ring-gray-900/10 {{ $isOpen ? 'translate-x-0' : 'translate-x-100' }} ">
                    <div class="flex items-center justify-end">

                        <button type="button" class="-m-2.5 rounded-md p-2.5 text-[rgb(var(--base-color-100))]" wire:click="toggleMenu">
                            <span class="sr-only">Close menu</span>
                            <x-svgs.CrossSvg aria-hidden="true" />
                        </button>
                    </div>
                    <div class="mt-6 flow-root">
                        <div class="-my-6 divide-y divide-[rgb(var(--base-color-20))]">
                            <div class="space-y-2 py-6">
                                <ul class="mobile-menu">
                                    @foreach ($navigations as $navigation)
                                        <li class="relative group {{ count($navigation['links']) ? 'has-children' : '' }}"
                                            @if (count($navigation['links'])) x-data="{ showSubmenu: false }" @endif>
                                            @if (count($navigation['links']) < 1)
                                                <a href="{{ $navigation['link'] }}"
                                                    class="inline-block py-2 group-hover:text-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--primary-color-100))]">{{ $navigation['name'] }}</a>
                                            @else
                                                <span
                                                    class="py-2 flex items-center justify-between gap-1 hover:text-[rgb(var(--primary-color-100))] cursor-pointer"
                                                    x-on:click="showSubmenu = !showSubmenu">
                                                    {{ $navigation['name'] }}
                                                    <span class="inline-block rotate-180 menu-toggle">
                                                        <x-svgs.ChevronDownSvg />
                                                    </span>
                                                </span>
                                                <ul class="sub-menu" :class="showSubmenu ? 'show-list' : ''">
                                                    @foreach ($navigation['links'] as $secondLevel)
                                                        <li class="relative group  {{ count($secondLevel['links']) ? 'has-children' : '' }}"
                                                            @if (count($secondLevel['links'])) x-data="{ secondSubmenu: false }" @endif>
                                                            @if (count($secondLevel['links']) > 0)
                                                                <span
                                                                    class="py-2 flex items-center justify-between gap-1 hover:text-[rgb(var(--primary-color-100))] cursor-pointer"
                                                                    x-on:click="secondSubmenu = !secondSubmenu">
                                                                    {{ $secondLevel['name'] }}
                                                                    <span class="inline-block rotate-180 menu-toggle">
                                                                        <x-svgs.ChevronDownSvg />
                                                                    </span>
                                                                </span>
                                                                <ul class="sub-menu"
                                                                    :class="secondSubmenu ? 'show-list' : ''">
                                                                    @foreach ($secondLevel['links'] as $thirdLevel)
                                                                        <li class="relative group">
                                                                            <a href="{{ $thirdLevel['link'] }}"
                                                                                class=" py-2 inline-block hover:text-[rgb(var(--primary-color-100))]">{{ $thirdLevel['name'] }}</a>
                                                                        </li>
                                                                    @endforeach
                                                                </ul>
                                                            @else
                                                                <a href="{{ $secondLevel['link'] }}"
                                                                    class=" py-2 inline-block hover:text-[rgb(var(--primary-color-100))]">{{ $secondLevel['name'] }}</a>
                                                            @endif
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                            <div class="py-6">
                                <a href="#"
                                    class="group  inline-flex items-center gap-2 text-[rgb(var(--white-color))] rounded-full bg-gradient-custom    font-medium transition-all     px-5 py-3">
                                    Customized Tours
                                    <x-svgs.ArrowLongRightSvg />
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
        </div>
    </div>
</header>

@push('scripts')
    <script>
        // document.addEventListener('handleNavigation', function() {
        //     setTimeout(() => {
        //         function isDescendant(parent, child) {
        //             let node = child.parentNode;
        //             while (node != null) {
        //                 if (node === parent) {
        //                     return true;
        //                 }
        //                 node = node.parentNode;
        //             }
        //             return false;
        //         }
        //     }, 1000);
        // });
    </script>
@endpush
