
<div>
   
    <div class="hidden lg:flex lg:items-center lg:gap-x-8">
        <div class="lg:flex  lg:gap-x-8 ">
            <ul class="lg:flex lg:gap-x-8 desktop-menu">
                @foreach ($navigations as $navigation)
                    <li class="relative group {{ count($navigation['links']) ? 'has-children' : '' }}">
                        @if (count($navigation['links']) < 1)
                            <a href="{{ defaultHeaderLink($navigation['link']) }}"
                            class="text-[rgb(var(--header-nav-text-color))]   text-[clamp(16px,45.07vw,var(--siteNavigationMenuFontSize))] {{ $layout =='header_four'?' inline-block px-4 py-6 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]':'group-hover:text-[rgb(var(--primary-color-100))]' }}"
                            >{{ $navigation['name'] }} </a>
                        @else
                            <span class="inline-flex group items-center gap-2 text-[rgb(var(--header-nav-text-color))]  cursor-pointer text-[clamp(16px,45.07vw,var(--siteNavigationMenuFontSize))] {{ $layout =='header_four'?'inline-block px-4 py-6 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]':'hover:text-[rgb(var(--primary-color-100))]' }}">
                                {{ $navigation['name'] }}
                                <span class="inline-block rotate-180 text-[rgb(var(--header-nav-text-color))] {{ $layout =='header_four'?' group-hover:text-[rgb(var(--white-color))]':'group-hover:text-[rgb(var(--primary-color-100))]' }}">
                                    <x-svgs.ChevronDownSvg />
                                </span>
                            </span>
                            <ul
                                class="sub-menu opacity-0 rounded-lg invisible absolute top-full right-0 z-10 bg-[rgb(var(--white-color))]  shadow-8 min-w-[230px]">
                                @foreach ($navigation['links'] as $secondLevel)
                                    <li
                                        class="relative group  {{ count($secondLevel['links']) ? 'has-children' : '' }}">
                                        @if (count($secondLevel['links']) > 0)
                                            <a href="{{ defaultHeaderLink($secondLevel['link']) }}"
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
                                                        <a href="{{ defaultHeaderLink($thirdLevel['link']) }}"
                                                            class="px-3.5 py-2 block hover:text-[rgb(var(--primary-color-100))]">{{ $thirdLevel['name'] }}</a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <a href="{{ defaultHeaderLink($secondLevel['link']) }}"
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
</div>