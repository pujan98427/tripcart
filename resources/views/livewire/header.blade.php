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
            max-height: 5000px !important;
            transition: max-height 0.5s ease-in-out;
            animation-iteration-count: infinite;
            animation-direction: alternate;
        }
    </style>
@endpush

<div>
    <div class="bg-base-90 ">
        <div class="container-1320 mx-auto">
            <div class="flex items-center justify-between flex-wrap gap-4">
                <div class="flex items-center [&>*:not(:first-child)]:border-l [&>*:not(:first-child)]:border-base-10 [&>*:not(:first-child)]:pl-3 [&>*:not(:first-child)]:ml-3">
                    <div class="inline-flex items-center gap-2 text-tc_xs text-[rgb(var(--white-color))]">
                        <span class="inline-block align-middle">
                            <svg width="18" height="19" viewBox="0 0 18 19" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <mask id="mask0_2229_9007" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0" width="18" height="19">
                            <rect y="0.5" width="18" height="18" fill="#D9D9D9"/>
                            </mask>
                            <g mask="url(#mask0_2229_9007)">
                            <path d="M3.00195 15.501C2.58945 15.501 2.23633 15.3541 1.94258 15.0604C1.64883 14.7666 1.50195 14.4135 1.50195 14.001V5.00098C1.50195 4.58848 1.64883 4.23535 1.94258 3.9416C2.23633 3.64785 2.58945 3.50098 3.00195 3.50098H15.002C15.4145 3.50098 15.7676 3.64785 16.0613 3.9416C16.3551 4.23535 16.502 4.58848 16.502 5.00098V14.001C16.502 14.4135 16.3551 14.7666 16.0613 15.0604C15.7676 15.3541 15.4145 15.501 15.002 15.501H3.00195ZM9.00195 10.251L15.002 6.50098V5.00098L9.00195 8.75098L3.00195 5.00098V6.50098L9.00195 10.251Z" fill="#2A85FF"/>
                            </g>
                            </svg>
                            
                        </span>
                        <p>email@domain.com</p>
                    </div>
                    
                    <div class="inline-flex items-center gap-2 text-tc_xs  text-[rgb(var(--white-color))]">
                        <span class="inline-block align-middle"><svg width="18" height="19" viewBox="0 0 18 19"
                                fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M16.95 18.4822C14.8667 18.4822 12.8083 18.028 10.775 17.1197C8.74167 16.2113 6.89167 14.9238 5.225 13.2572C3.55833 11.5905 2.27083 9.74051 1.3625 7.70718C0.454167 5.67384 0 3.61551 0 1.53218C0 1.23218 0.1 0.982178 0.3 0.782178C0.5 0.582178 0.75 0.482178 1.05 0.482178H5.1C5.33333 0.482178 5.54167 0.561344 5.725 0.719678C5.90833 0.878011 6.01667 1.06551 6.05 1.28218L6.7 4.78218C6.73333 5.04884 6.725 5.27384 6.675 5.45718C6.625 5.64051 6.53333 5.79884 6.4 5.93218L3.975 8.38218C4.30833 8.99884 4.70417 9.59468 5.1625 10.1697C5.62083 10.7447 6.125 11.2988 6.675 11.8322C7.19167 12.3488 7.73333 12.828 8.3 13.2697C8.86667 13.7113 9.46667 14.1155 10.1 14.4822L12.45 12.1322C12.6 11.9822 12.7958 11.8697 13.0375 11.7947C13.2792 11.7197 13.5167 11.6988 13.75 11.7322L17.2 12.4322C17.4333 12.4988 17.625 12.6197 17.775 12.7947C17.925 12.9697 18 13.1655 18 13.3822V17.4322C18 17.7322 17.9 17.9822 17.7 18.1822C17.5 18.3822 17.25 18.4822 16.95 18.4822Z"
                                    fill="#2A85FF" />
                            </svg>
                        </span>
                        <p>(+12) 123 456 7890</p>
                    </div>
                </div>
                <div class="flex items-center gap-8">
                    <div class="flex items-center gap-8  ">
                        <a href=" "
                            aria-label="link"
                            class="text-[rgb(var(--white-color))] hover:text-[rgb(var(--primary-color-100))] text-tc_xs">
                            <x-svgs.FacebookSvg />
                        </a>
                        <a href=""
                            aria-label="link"
                            class="text-[rgb(var(--white-color))] hover:text-[rgb(var(--primary-color-100))] text-tc_xs">
                            <x-svgs.TwitterSvg />
                        </a>
                      
                        <a href=""
                            aria-label="link"   
                            class="text-[rgb(var(--white-color))] hover:text-[rgb(var(--primary-color-100))]">
                            <x-svgs.InstagramSvg />
                        </a>
    
                    </div>
                    <a href="" aria-label="link" class="  inline-block group  w-full text-[rgb(var(--white-color))]   font-medium transition-all  bg-gradient-custom   py-3.5 px-6 ">
                        Departure Calendar  <span class="inline-block transition-all ease-in-out ml-0 group-hover:ml-1">
                            <svg width="14" height="10" viewBox="0 0 14 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M1.66732 5.06641H12.334M12.334 5.06641L8.33399 9.06641M12.334 5.06641L8.33399 1.06641" stroke="currentcolor" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                                
                        </span>
                    </a>
                </div>

            </div>
        </div>
        
    </div>
    <header class="container-1320 mx-auto">
        <nav class="flex items-center justify-between  py-4 " aria-label="Global">
            <div class="flex lg:flex-1">
                <livewire:site-branding main />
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
                                    <a href="{{ $navigation['link'] }}"
                                        aria-label="link"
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
                                                        aria-label="link"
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
                                                                    aria-label="link"
                                                                    class="px-3.5 py-2 block hover:text-[rgb(var(--primary-color-100))]">{{ $thirdLevel['name'] }}</a>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                @else
                                                    <a href="{{ $secondLevel['link'] }}"
                                                        aria-label="link"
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
                <div class=" ">
                    <a href="#"
                        aria-label="link"
                        class="group inline-flex items-center gap-2 text-[rgb(var(--white-color))] rounded-full bg-gradient-custom  font-medium transition-all     px-5 py-3">
                        Customized Tours
                        <x-svgs.ArrowLongRightSvg />
                    </a>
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
                                                <a href="{{ $navigation['link'] }}"
                                                    aria-label="link"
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
                                                                                aria-label="link"
                                                                                class=" py-2 inline-block hover:text-[rgb(var(--primary-color-100))]">{{ $thirdLevel['name'] }}</a>
                                                                        </li>
                                                                    @endforeach
                                                                </ul>
                                                            @else
                                                                <a href="{{ $secondLevel['link'] }}"
                                                                    aria-label="link"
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
                                    aria-label="link"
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

    </header>
</div>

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
