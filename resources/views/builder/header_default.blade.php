@push('styles')
    <style>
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
@section('meta')
<link rel="icon" type="image/png" sizes="32x32" href="{{ $siteFavicon }}">
@endsection
<div>
    <div class="bg-base-90 ">
        <div class="container-1320 mx-auto">
            <div class="flex items-center justify-between flex-wrap gap-4">
                <div class="flex items-center [&>*:not(:first-child)]:border-l [&>*:not(:first-child)]:border-base-10 [&>*:not(:first-child)]:pl-3 [&>*:not(:first-child)]:ml-3">
                    @if ($contact_email)
                        <div class="inline-flex items-center gap-2 text-sm text-[rgb(var(--white-color))]">
                            <span class="inline-block align-middle">
                                <x-svgs.EmailSvg />
                            </span>
                            <p>{{ $contact_email }}</p>
                        </div>
                    @endif
                    @if ($contact_phone)
                        <div class="inline-flex items-center gap-2 text-sm  text-[rgb(var(--white-color))]">
                            <span class="inline-block align-middle"><x-svgs.PhoneSvg />
                            </span>
                            <p>{{ $contact_phone }}</p>
                        </div>
                    @endif
                </div>
                <div class="flex items-center gap-8">
                    <div class="flex items-center gap-8 text-lg">
                        @foreach ($social_icons as $social_icon)
                            @if ($social_icon == 'facebook')
                                <a href="{{ $social_icon_urls->$social_icon->value }}"
                                    class="text-[rgb(var(--white-color))] hover:text-[rgb(var(--primary-color-100))] text-sm">
                                    <x-svgs.FacebookSvg />
                                </a>
                            @elseif ($social_icon == 'twitter')
                                <a href="{{ $social_icon_urls->$social_icon->value }}"
                                    class="text-[rgb(var(--white-color))] hover:text-[rgb(var(--primary-color-100))] text-sm">
                                    <x-svgs.TwitterSvg />
                                </a>
                            @elseif ($social_icon == 'instagram')
                                <a href="{{ $social_icon_urls->$social_icon->value }}"
                                    class="text-[rgb(var(--white-color))] hover:text-[rgb(var(--primary-color-100))]">
                                    <x-svgs.InstagramSvg />
                                </a>
                            @elseif ($social_icon == 'linkedin')
                                <a href="{{ $social_icon_urls->$social_icon->value }}"
                                    class="text-[rgb(var(--white-color))] hover:text-[rgb(var(--primary-color-100))]">
                                    <x-svgs.LinkedInSvg />
                                </a>
                            @elseif ($social_icon == 'youtube')
                                <a href="{{ $social_icon_urls->$social_icon->value }}"
                                    class="text-[rgb(var(--white-color))] hover:text-[rgb(var(--primary-color-100))]">
                                    <x-svgs.YoutubeSvg />
                                </a>
                            @elseif ($social_icon == 'tripadvisor')
                                <a href="{{ $social_icon_urls->$social_icon->value }}"
                                    class="text-[rgb(var(--white-color))] hover:text-[rgb(var(--primary-color-100))]">
                                    <x-svgs.TripadvisorSvg />
                                </a>
                            @elseif ($social_icon == 'trustpilot')
                                <a href="{{ $social_icon_urls->$social_icon->value }}"
                                    class="text-[rgb(var(--white-color))] hover:text-[rgb(var(--primary-color-100))]">
                                    <x-svgs.TrustpilotSvg />
                                </a>
                            @endif
                        @endforeach
                    </div>
                    @if ($button_label)
                        <a href="{{ $button_url }}" class="  inline-block group  w-full text-[rgb(var(--white-color))]   font-medium transition-all  bg-gradient-custom   py-3.5 px-6 ">
                            {{ $button_label }}  <span class="inline-block transition-all ease-in-out ml-0 group-hover:ml-1">
                                <svg width="14" height="10" viewBox="0 0 14 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M1.66732 5.06641H12.334M12.334 5.06641L8.33399 9.06641M12.334 5.06641L8.33399 1.06641" stroke="currentcolor" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                            </span>
                        </a>
                    @endif
                </div>

            </div>
        </div>
    </div>
    <header class="container-1320 mx-auto">
        <nav class="flex items-center justify-between  py-4 " aria-label="Global">
            <div class="flex lg:flex-1">
                <livewire:site-branding :site_logo="$siteLogo" />
            </div>
            <div class="flex lg:hidden">
                <button type="button"
                    class="-m-2.5 inline-flex items-center justify-center rounded-md p-2.5 text-[rgb(var(--base-color-100))]"
                    wire:click="toggleMenu">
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
                                    <a href="{{ defaultHeaderLink($navigation['link']) }}"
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
                                                <a href="{{ defaultHeaderLink($navigation['link']) }}"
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
                        </div>
                    </div>
                </div>
            </div>
        @endif

    </header>
</div>