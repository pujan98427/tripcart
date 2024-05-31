@push("styles")
    <style>
        .has-children:hover > .sub-menu {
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
            transition: max-height 0.3s ease-in-out;
        }

        .mobile-menu ul ul {
            margin-left: 15px;
            transition: max-height 0.3s ease-in-out;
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
        .site-header {
            --siteTitleFontSize:{{ $siteTitleFont }};
            --siteTaglineFontSize:{{$siteTaglineFont}};
            --siteNavigationMenuFontSize:{{$siteNavigationMenuFont}};
            --siteTitleColor:{{ $siteTitleColor }};
            --siteTaglineColor:{{ $siteTaglineColor }};
            --topHeaderBackgroundColor:{{ $topBackgroundColor }};
            --headerIconTextColor: {{ $topTextColor}};
            --headerIconColor: {{ $topIconColor}};
            --headerIconTextColor: {{ $topTextColor}};
            --socialIconColor: {{ $topSocialColor}};
            --mainHeaderBackgroundColor:{{ $mainBackgroundColor }};
            --mainHeaderTextColor:{{ $mainBackgroundTextColor }};
            --header-nav-text-color:{{ $navigationMenuColor }};
            --headerButtonBackgroundColor:{{ $buttonBackgroundColor }};
            --headerButtonTextColor:{{ $buttonTextColor }};
        }
    </style>
@endpush

<header class="relative site-header">
    <div class="bg-[rgb(var(--topHeaderBackgroundColor))]  hidden md:block">
        <div class="container-1320 mx-auto">
            <div class="flex items-center justify-between flex-wrap gap-4 py-5">
                @if ($siteLogo || $siteTitle || $siteTagline)
                    <livewire:site-branding :site_logo="$siteLogo" :site_title="$siteTitle" :site_tagline="$siteTagline" :show_site_title="$showSiteTitle" :show_site_tagline="$showSiteTagline" />
                @endif
                <div class="flex items-center gap-4">
                    @if ($contact_email || $contact_phone)
                        <livewire:header.contact :contact_email="$contact_email" :contact_phone="$contact_phone" />
                    @endif
                    <div class="">
                        @if ($button_label)
                            <livewire:header.button radius="true" :button_label="$button_label" :button_url="$button_url" />
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="bg-[rgb(var(--mainHeaderBackgroundColor))]">
        <div class="container-1320 mx-auto">
            <nav aria-label="Global" class="flex items-center justify-between">
                <div class="flex lg:hidden">
                    <button
                        class="-m-2.5 inline-flex items-center justify-center rounded-md p-2.5 text-[rgb(var(--base-color-100))]"
                        type="button"
                    >
                        <span class="sr-only">Open main menu</span>
                        <x-svgs.Bars3IconSvg />
                    </button>
                </div>
                <div class="hidden lg:flex lg:items-center lg:gap-x-8">
                    <div class="lg:flex  lg:gap-x-8 ">
                        <ul class="lg:flex lg:gap-x-8 desktop-menu">
                            @foreach ($navigations as $navigation)
                                <li class="relative group {{ count($navigation['links']) ? 'has-children' : '' }}">
                                    @if (count($navigation['links']) < 1)
                                        <a href="{{ $navigation['link'] }}"
                                            class="group-hover:text-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--primary-color-100))] {{ $render_page=='header_four' ? 'px-4 py-6 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]':'group-hover:text-[rgb(var(--primary-color-100))]' }}"
                                            >{{ $navigation['name'] }}</a>
                                    @else
                                        <span class="inline-flex group items-center gap-2 hover:text-[rgb(var(--primary-color-100))] cursor-pointer {{ $render_page=='header_four' ? 'px-4 py-6 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]':'hover:text-[rgb(var(--primary-color-100))]' }}">
                                            {{ $navigation['name'] }}
                                            <span class="inline-block rotate-180 text-base-90 group-hover:text-[rgb(var(--primary-color-100))] {{ $render_page=='header_four' ? ' group-hover:text-[rgb(var(--white-color))]':'group-hover:text-[rgb(var(--primary-color-100))]' }}">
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
                </div>
                <div class="hidden lg:flex items-center gap-8 text-lg">
                    <livewire:header.social-icon :social_icons="$social_icons" :social_icon_urls="$social_icon_urls"/>
                </div>
            </nav>
            @if ($isOpen)
                <div class="lg:hidden">
                    <div
                        class="fixed inset-0 z-50 bg-base-90/20"
                        wire:click="toggleMenu"
                    ></div>
                    <div
                        class="fixed inset-y-0 right-0 z-[9999] w-full overflow-y-auto transition-all ease-in-out duration-300 bg-[rgb(var(--white-color))] px-6 py-6 sm:max-w-sm sm:ring-1 sm:ring-gray-900/10 {{ $isOpen ? "translate-x-0" : "translate-x-100" }}"
                    >
                        <div class="flex items-center justify-end">
                            <button
                                type="button"
                                class="-m-2.5 rounded-md p-2.5 text-[rgb(var(--base-color-100))]"
                                wire:click="toggleMenu"
                            >
                                <span class="sr-only">Close menu</span>
                                <x-svgs.CrossSvg aria-hidden="true" />
                            </button>
                        </div>
                        <div class="mt-6 flow-root">
                            <div
                                class="-my-6 divide-y divide-[rgb(var(--base-color-20))]"
                            >
                                <div class="space-y-2 py-6">
                                    <ul class="mobile-menu">
                                        @foreach ($navigations as $navigation)
                                            <li
                                                class="relative group {{ count($navigation["links"]) ? "has-children" : "" }}"
                                                @if (count($navigation['links'])) x-data="{ showSubmenu: false }" @endif
                                            >
                                                @if (count($navigation["links"]) < 1)
                                                    <a
                                                        href="{{ $navigation["link"] }}"
                                                        class="inline-block py-2 group-hover:text-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--primary-color-100))]"
                                                    >
                                                        {{ $navigation["name"] }}
                                                    </a>
                                                @else
                                                    <span
                                                        class="py-2 flex items-center justify-between gap-1 hover:text-[rgb(var(--primary-color-100))] cursor-pointer"
                                                        x-on:click="showSubmenu = !showSubmenu"
                                                    >
                                                        {{ $navigation["name"] }}
                                                        <span
                                                            class="inline-block rotate-180 menu-toggle"
                                                        >
                                                            <x-svgs.ChevronDownSvg />
                                                        </span>
                                                    </span>
                                                    <ul
                                                        class="sub-menu"
                                                        :class="showSubmenu ? 'show-list' : ''"
                                                    >
                                                        @foreach ($navigation['links'] as $secondLevel)
                                                            <li
                                                                class="relative group {{ count($secondLevel["links"]) ? "has-children" : "" }}"
                                                                @if (count($secondLevel['links'])) x-data="{ secondSubmenu: false }" @endif
                                                            >
                                                                @if (count($secondLevel["links"]) > 0)
                                                                    <span
                                                                        class="py-2 flex items-center justify-between gap-1 hover:text-[rgb(var(--primary-color-100))] cursor-pointer"
                                                                        x-on:click="secondSubmenu = !secondSubmenu"
                                                                    >
                                                                        {{ $secondLevel["name"] }}
                                                                        <span
                                                                            class="inline-block rotate-180 menu-toggle"
                                                                        >
                                                                            <x-svgs.ChevronDownSvg />
                                                                        </span>
                                                                    </span>
                                                                    <ul
                                                                        class="sub-menu"
                                                                        :class="secondSubmenu ? 'show-list' : ''"
                                                                    >
                                                                        @foreach ($secondLevel['links'] as $thirdLevel)
                                                                            <li
                                                                                class="relative group"
                                                                            >
                                                                                <a
                                                                                    href="{{ $thirdLevel["link"] }}"
                                                                                    class="py-2 inline-block hover:text-[rgb(var(--primary-color-100))]"
                                                                                >
                                                                                    {{ $thirdLevel["name"] }}
                                                                                </a>
                                                                            </li>
                                                                        @endforeach
                                                                    </ul>
                                                                @else
                                                                    <a
                                                                        href="{{ $secondLevel["link"] }}"
                                                                        class="py-2 inline-block hover:text-[rgb(var(--primary-color-100))]"
                                                                    >
                                                                        {{ $secondLevel["name"] }}
                                                                    </a>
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
                                    <a
                                        href="#"
                                        class="group inline-flex items-center gap-2 text-[rgb(var(--white-color))] rounded-full bg-gradient-custom font-medium transition-all px-5 py-3"
                                    >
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
