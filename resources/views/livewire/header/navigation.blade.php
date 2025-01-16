<style>
    .desktop-menu ul {
        top: calc(100% + 50px);
    }
    .desktop-menu > li.has-children:hover > .sub-menu {
        top: 100%;
    }

    .desktop-menu ul li.has-children:hover .sub-menu,
    .desktop-menu ul ul li.has-children:hover .sub-menu {
        top: 0;
    }
    .desktop-menu .has-children .sub-menu {
        transition:
            all 0.3s ease, scale 0s ease;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        scale: 0;
    }
    .has-children:hover > .sub-menu {
        opacity: 1;
        visibility: visible;
        transition:all 0.3s ease, scale 0s ease;
        scale: 1;
    }
    .desktop-menu:not(.header_four,.header_two) ul ul {
        left: 100%;
        right: auto;
    }
    .desktop-menu ul ul {
        top: 100%;
    }

    .desktop-menu.header_two ul ul ,
    .desktop-menu.header_four ul ul {
        right: -100%;
        left: auto;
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
    .desktop-menu.header_two > li.has-children:hover > .sub-menu ,
    .desktop-menu.header_four > li.has-children:hover > .sub-menu {
        left: 0;
        right: auto;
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

    
    .header_three.desktop-menu  li:nth-last-child(2) ul li .icon-arrow,
    .header_three.desktop-menu  li:last-child ul li .icon-arrow,
    .header_default.desktop-menu  li:nth-last-child(2) ul li .icon-arrow,
    .header_default.desktop-menu  li:last-child ul li .icon-arrow{
        transform: rotate(-90deg);
    }
    .header_three.desktop-menu  li:nth-last-child(2) ul li .sub-menu ,
    .header_three.desktop-menu  li:last-child ul li .sub-menu,
    .header_default.desktop-menu  li:nth-last-child(2) ul li .sub-menu ,
    .header_default.desktop-menu  li:last-child ul li .sub-menu {
        left: auto;
        right: 100%;
    }
</style>
<div>
    @if ($sticky_menu)
        <div class="hidden lg:block">
            <ul
                class="lg:flex desktop-menu sticky-menu header_default font-medium lg:gap-x-8 "
            >
                @foreach ($navigations as $navigation)
                    <li
                        class="relative group py-1 {{ count($navigation["links"]) ? "has-children" : "" }}"
                    >
                        @if (count($navigation["links"]) < 1)
                            <a
                                href="{{ $navigation["link"] ? str_replace('//','/', "$navigation[link]/") : ($navigation["custom_link"] ?: "#") }}"
                                aria-label=" {{ $navigation["name"] }}"
                                class="text-[clamp(16px,5vw,var(--siteNavigationMenuFontSize))] text-base-100 group-hover:[rgb(var(--primary-color-100))]"
                            >
                                {{ $navigation["name"] }}
                            </a>
                        @else
                            <a
                                href="{{ $navigation["link"] ? "$navigation[link]/" : ($navigation["custom_link"] ?: "#") }}"
                                aria-label=" {{ $navigation["name"] }}"
                                class="text-[clamp(16px,5vw,var(--siteNavigationMenuFontSize))]  group   text-base-100"
                            >
                                {{ $navigation["name"] }}
                                <span
                                    class="inline-block icon-arrow  rotate-180 text-base-100 all duration-300 ease-in-out group-hover:rotate-0 group-hover:text-[rgb(var(--primary-color-100))] pr-1"
                                >
                                    <x-svgs.ChevronDownSvg />
                                </span>
                            </a>
                            <ul
                                class="sub-menu opacity-0    divide-y divide-solid divided-base-30 invisible absolute right-0 z-10 bg-[rgb(var(--white-color))] shadow-8 w-[var(--siteNavigationSubMenuWidth,_344px)] text-[rgb(var(--navigationSubMenuColor))]"
                                role="list"
                                >
                                @foreach ($navigation["links"] as $secondLevel)
                                    <li
                                        class="relative group {{ count($secondLevel["links"]) ? "has-children" : "" }}"
                                    >
                                        @if (count($secondLevel["links"]) > 0)
                                            <a
                                                href="{{ $secondLevel["link"] ? "$secondLevel[link]/" : ($secondLevel["custom_link"] ?: "#") }}"
                                                class="px-6 py-3.5 text-tc_sm flex justify-between bg-[rgb(var(--white-color))] hover:bg-[rgba(var(--primary-color-100),0.1)] items-center hover:text-[rgb(var(--primary-color-100))]"
                                                aria-label="  {{ $secondLevel["name"] }}"
                                            >
                                                {{ $secondLevel["name"] }}
                                                <span
                                                    class="inline-block rotate-90 icon-arrow text-base-100"
                                                >
                                                    <x-svgs.ChevronDownSvg />
                                                </span>
                                            </a>
                                            <ul
                                                class="sub-menu  divide-y divide-solid divided-base-30 opacity-0 font-semibold invisible absolute z-10 bg-[rgb(var(--white-color))] shadow-8  w-[var(--siteNavigationSubMenuWidth,_344px)] "
                                            role="list"
                                                >
                                                @foreach ($secondLevel["links"] as $thirdLevel)
                                                    <li class="relative group">
                                                        <a
                                                            href="{{ $thirdLevel["link"] ? "$thirdLevel[link]/" : ($thirdLevel["custom_link"] ?: "#") }}"
                                                            class="px-6 py-3.5 text-tc_sm block bg-[rgb(var(--white-color))] hover:bg-[rgba(var(--primary-color-100),0.1)] hover:text-[rgb(var(--primary-color-100))]"
                                                            aria-label="{{ $thirdLevel["name"] }}"
                                                        >
                                                            {{ $thirdLevel["name"] }}
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <a
                                                href="{{ $secondLevel["link"] ? "$secondLevel[link]/" : ($secondLevel["custom_link"] ?: "#") }}"
                                                class="px-6 py-3.5 block text-tc_sm font-semibold hover:text-[rgb(var(--primary-color-100))] "
                                                aria-label="link"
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
    @else
        <div class="hidden lg:block">
            <ul
                class="lg:flex desktop-menu font-medium {{ $layout }} {{ $layout == "header_four" ? " " : "lg:gap-x-8" }}"
            >
                @foreach ($navigations as $navigation)
                    <li
                        class="relative group {{ count($navigation["links"]) ? "has-children" : "" }}"
                    >
                        @if (count($navigation["links"]) < 1)
                            <a
                                href="{{ $navigation["link"] ? str_replace('//','/', "$navigation[link]/") : ($navigation["custom_link"] ?: "#") }}"
                                aria-label=" {{ $navigation["name"] }}"
                                class="text-[rgb(var(--header-nav-text-color))]  text-[clamp(16px,5vw,var(--siteNavigationMenuFontSize))] {{ $layout == "header_four" ? " inline-block px-4 py-6 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]" : "group-hover:text-[rgb(var(--primary-color-100))]" }}"
                            >
                                @if (isset($navigation["gid"]) && strpos($navigation["gid"], ":id/client") !== false)
                                <span class="inline-block align-text-top mr-1">
                                    <x-svgs.UserCircleSvg />
                                </span>
                                @endif
                                {{ $navigation["name"] }}
                            </a>
                        @else
                            <a
                                href="{{ $navigation["link"] ? "$navigation[link]/" : ($navigation["custom_link"] ?: "#") }}"
                                aria-label=" {{ $navigation["name"] }}"
                                class="text-[rgb(var(--header-nav-text-color))] text-[clamp(16px,5vw,var(--siteNavigationMenuFontSize))] {{ $layout == "header_four" ? " inline-block px-4 py-6 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]" : "group-hover:text-[rgb(var(--primary-color-100))]" }}"
                            >
                                {{ $navigation["name"] }}
                                <span
                                    class="inline-block icon-arrow pr-1 rotate-180 group-hover:rotate-0 transition-all duration-300 ease-in-out text-[rgb(var(--header-nav-text-color))] {{ $layout == "header_four" ? " group-hover:text-[rgb(var(--white-color))]" : "group-hover:text-[rgb(var(--primary-color-100))]" }}"
                                >
                                    <x-svgs.ChevronDownSvg />
                                </span>
                            </a>
                            <ul
                                class="sub-menu opacity-0  font-semibold divide-y divided-base-30 divide-solid invisible absolute right-0 z-10 bg-[rgb(var(--white-color))] shadow-8 w-[var(--siteNavigationSubMenuWidth,_344px)] text-[rgb(var(--navigationSubMenuColor))]"
                                role="list"
                                >
                                @foreach ($navigation["links"] as $secondLevel)
                                    <li
                                        class="relative group {{ count($secondLevel["links"]) ? "has-children" : "" }}"
                                    >
                                        @if (count($secondLevel["links"]) > 0)
                                            <a
                                                href="{{ $secondLevel["link"] ? "$secondLevel[link]/" : ($secondLevel["custom_link"] ?: "#") }}"
                                                class="px-6 py-3.5 flex  justify-between text-tc_sm items-center  bg-[rgb(var(--white-color))] hover:bg-[rgba(var(--primary-color-100),0.1)] hover:text-[rgb(var(--primary-color-100))]"
                                                aria-label="  {{ $secondLevel["name"] }}"
                                            >
                                                {{ $secondLevel["name"] }}
                                                <span
                                                    class="inline-block rotate-90 icon-arrow  "
                                                >
                                                    <x-svgs.ChevronDownSvg />
                                                </span>
                                            </a>
                                            <ul
                                                class="sub-menu opacity-0  divide-y font-semibold divide-solid divided-base-30 invisible absolute z-10 bg-[rgb(var(--white-color))] shadow-8 w-[var(--siteNavigationSubMenuWidth,_344px)]"
                                            role="list"
                                                >
                                                @foreach ($secondLevel["links"] as $thirdLevel)
                                                    <li class="relative group">
                                                        <a
                                                            href="{{ $thirdLevel["link"] ? "$thirdLevel[link]/" : ($thirdLevel["custom_link"] ?: "#") }}"
                                                            class="px-6 py-3.5 block text-tc_sm  bg-[rgb(var(--white-color))] hover:bg-[rgba(var(--primary-color-100),0.1)] hover:text-[rgb(var(--primary-color-100))]"
                                                            aria-label="{{ $thirdLevel["name"] }}"
                                                        >
                                                            {{ $thirdLevel["name"] }}
                                                        </a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <a
                                                href="{{ $secondLevel["link"] ? "$secondLevel[link]/" : ($secondLevel["custom_link"] ?: "#") }}"
                                                aria-label="link"
                                                class="px-6 py-3.5 text-tc_sm font-semibold block bg-[rgb(var(--white-color))] hover:bg-[rgba(var(--primary-color-100),0.1)] hover:text-[rgb(var(--primary-color-100))]"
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
    @endif
</div>
