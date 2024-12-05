<div
    class=""
    x-data="manageMobileNavigation"
    x-init="init"
    @click.outside="closeNav"
>
    <div class="flex items-center justify-between lg:hidden">
        @if ($siteLogo || $siteTitle || $siteTagline)
            <livewire:site-branding
                :sticky_menu="true"
                :site_logo="$siteLogo"
                :site_title="$siteTitle"
                :site_tagline="$siteTagline"
                :show_site_title="$showSiteTitle"
                :show_site_tagline="$showSiteTagline"
                :site_logo_width="$siteLogoWidth"
            />
        @endif

        <div class=""></div>
        <button
            type="button"
            class="inline-flex items-center justify-center rounded-md p-2.5 text-[rgb(var(--base-color-100))] hover:text-[rgb(var(--primary-color-100))]"
            @click="toggleNav"
            aria-label="menu"
        >
            <span class="sr-only">Open main menu</span>
            <x-svgs.Bars3IconSvg />
        </button>
    </div>
    <div
        x-show="activeNav"
        x-transition:enter="transition ease-out duration-500 origin-top"
        x-transition:enter-start=" translate-x-0 opacity-0 scale-90"
        x-transition:enter-end="translate-x-100 opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-500 origin-top"
        x-transition:leave-start="translate-x-100 opacity-100 scale-100"
        x-transition:leave-end="translate-x-0 opacity-0 scale-90"
        x-cloak
        class="lg:hidden overflow-y-auto"
    >
        <div
            class="fixed left-0 inset-y-0 z-[9999] w-full h-screen bg-[rgb(var(--white-color))] px-6 py-6 sm:max-w-sm sm:ring-1 sm:ring-gray-900/10"
        >
            <div class="flex items-center justify-end">
                <button
                    type="button"
                    class="-m-2.5 rounded-md p-2.5 text-[rgb(var(--base-color-100))]"
                    @click="toggleNav"
                    aria-label="close menu"
                >
                    <span class="sr-only">Close menu</span>
                    <x-svgs.CrossSvg aria-hidden="true" />
                </button>
            </div>
            <div class="mt-6 flow-root">
                <div class="-my-6 divide-y divide-[rgb(var(--base-color-20))]">
                    <div class="space-y-2 py-6">
                        <ul class="mobile-menu font-medium" role="list">
                            @foreach ($mobileNavigations as $navigation)
                                <li
                                    class="relative group text-base-90 {{ count($navigation["links"]) ? "has-children" : "" }}"
                                    @if (count($navigation['links'])) x-data="{ showSubmenu: false }" @endif
                                >
                                    @if (count($navigation["links"]) < 1)
                                        <a
                                            href="{{ $navigation["link"] }}"
                                            class="inline-block py-2 group-hover:text-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--primary-color-100))]"
                                            aria-label="{{ $navigation["link"] }}"
                                        >
                                            {{ $navigation["name"] }}
                                        </a>
                                    @else
                                        <span
                                            class="py-2 flex items-center justify-between gap-1 hover:text-[rgb(var(--primary-color-100))] cursor-pointer"
                                        >
                                            <a
                                                href="{{ $navigation["link"] }}"
                                                class="inline-block py-2 group-hover:text-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--primary-color-100))]"
                                                aria-label="{{ $navigation["link"] }}"
                                            >
                                                {{ $navigation["name"] }}
                                            </a>
                                            <span
                                                class="inline-block rotate-180 menu-toggle"
                                                x-on:click="showSubmenu = !showSubmenu"
                                            >
                                                <x-svgs.ChevronDownSvg />
                                            </span>
                                        </span>
                                        <ul
                                            class="sub-menu"
                                            :class="showSubmenu ? 'show-list' : ''"
                                            role="list"
                                        >
                                            @foreach ($navigation["links"] as $secondLevel)
                                                <li
                                                    class="relative group {{ count($secondLevel["links"]) ? "has-children" : "" }}"
                                                    @if (count($secondLevel['links'])) x-data="{ secondSubmenu: false }" @endif
                                                >
                                                    @if (count($secondLevel["links"]) > 0)
                                                        <span
                                                            class="py-2 flex items-center justify-between gap-1 hover:text-[rgb(var(--primary-color-100))] cursor-pointer"
                                                        >
                                                            <a
                                                                href="{{ $secondLevel["link"] }}"
                                                                class="py-2 inline-block hover:text-[rgb(var(--primary-color-100))]"
                                                                aria-label="{{ $secondLevel["name"] }}"
                                                            >
                                                                {{ $secondLevel["name"] }}
                                                            </a>
                                                            <span
                                                                class="inline-block rotate-180 menu-toggle"
                                                                x-on:click="secondSubmenu = !secondSubmenu"
                                                            >
                                                                <x-svgs.ChevronDownSvg />
                                                            </span>
                                                        </span>
                                                        <ul
                                                            class="sub-menu"
                                                            :class="secondSubmenu ? 'show-list' : ''"
                                                            role="list"
                                                        >
                                                            @foreach ($secondLevel["links"] as $thirdLevel)
                                                                <li
                                                                    class="relative group text-tc_sm"
                                                                >
                                                                    <a
                                                                        href="{{ $thirdLevel["link"] }}"
                                                                        class="py-2 inline-block hover:text-[rgb(var(--primary-color-100))]"
                                                                        aria-label="{{ $thirdLevel["link"] }}"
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
                                                            aria-label="{{ $secondLevel["name"] }}"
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
                </div>
            </div>
            <div class="mt-10 space-y-8">
                <div class="">
                    @if ($contactEmail || $contactPhone)
                        <livewire:header.contact
                            :contact_email="$contactEmail"
                            :contact_phone="$contactPhone"
                            :mobile_button="true"
                        />
                    @endif
                </div>
                <div class="">
                    @if ($buttonLabel)
                        <livewire:header.button
                            :button_label="$buttonLabel"
                            :button_url="$buttonUrl ?? '#'"
                            :mobile_button="true"
                        />
                    @endif
                </div>
                <div class="">
                    <livewire:header.social-icon
                        :mobile_button="true"
                        :social_icons="$socialIcons"
                        :social_icon_urls="$socialIconUrls"
                    />
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function manageMobileNavigation() {
        return {
            activeNav: false,
            init() {
                // console.log('Navigation initialized');
            },
            toggleNav() {
                this.activeNav = !this.activeNav;
                if (this.activeNav) {
                    console.log('activeNav', this.activeNav);
                    document.body.classList.add('overflow-hidden');
                } else {
                    console.log('activeNav', this.activeNav);
                    document.body.classList.remove('overflow-hidden');
                }
            },
            closeNav() {
                this.activeNav = false;
                document
                    .querySelector('body')
                    .classList.remove('overflow-hidden');
            },
        };
    }
</script>
