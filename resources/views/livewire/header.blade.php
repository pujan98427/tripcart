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
<div>
    <header class="container-1320 mx-auto">
        <nav class="flex items-center justify-between  py-4 " aria-label="Global">
            <div class="flex lg:flex-1">
                <livewire:site-branding main />
            </div>
            <div class="flex lg:hidden">
                <button type="button"
                    class="-m-2.5 inline-flex items-center justify-center rounded-md p-2.5 text-base-100"
                    wire:click="toggleMenu">
                    <span class="sr-only">Open main menu</span>
                    <x-svgs.Bars3IconSvg />
                </button>
            </div>
            <div class="hidden lg:flex lg:items-center lg:gap-x-8">
                <div class="lg:flex  lg:gap-x-8 ">
                    <ul class="lg:flex lg:gap-x-8 desktop-menu">
                        @foreach($navigations as $navigation)
                        <li class="relative group {{ isset($navigation['items']) ? 'has-children' : '' }}">
                            @if(isset($navigation['href']))
                            <a href="{{ $navigation['href'] }}"
                                class="group-hover:text-primary-100 hover:text-primary-100">{{ $navigation['name']
                                }}</a>
                            @else
                            <span class="inline-flex items-center gap-1 hover:text-primary-100 cursor-pointer">
                                {{ $navigation['name'] }}
                                @if(isset($navigation['items']))
                                <span class="inline-block rotate-180">
                                    <x-svgs.ChevronDownSvg />
                                </span>
                                @endif
                            </span>
                            @if(isset($navigation['items']))
                            <ul
                                class="sub-menu opacity-0 invisible absolute top-full left-0 z-10 bg-white p-2 shadow-8 min-w-[230px]">
                                @foreach($navigation['items'] as $itemKey => $itemValue)
                                <li class="relative group  {{ is_array($itemValue) ? 'has-children' : '' }}">
                                    @if(is_array($itemValue))
                                    <a href="#"
                                        class="px-3.5 py-2 flex justify-between items-center hover:text-primary-100">
                                        {{ $itemKey }}
                                        <span class="inline-block rotate-90">
                                            <x-svgs.ChevronDownSvg />
                                        </span>
                                    </a>
                                    <ul
                                        class="sub-menu opacity-0 invisible absolute z-10 bg-white shadow-8 p-2 min-w-[230px]">
                                        @foreach($itemValue as $subItemKey => $subItemValue)
                                        <li class="relative group  {{ is_array($subItemValue) ? 'has-children' : '' }}">
                                            @if(is_array($subItemValue))
                                            <a href="#"
                                                class="px-3.5 py-2 flex justify-between items-center hover:text-primary-100">
                                                {{ $subItemKey }}
                                                <span class="inline-block rotate-90">
                                                    <x-svgs.ChevronDownSvg />
                                                </span>
                                            </a>

                                            <ul
                                                class="sub-menu opacity-0 invisible absolute z-10 bg-white shadow-8 p-2 min-w-[230px]">
                                                @foreach($subItemValue as $subSubItem)
                                                <li>
                                                    <a href="#" class="px-3.5 py-2 block hover:text-primary-100">{{
                                                        $subSubItem }}</a>
                                                </li>
                                                @endforeach
                                            </ul>
                                            @else
                                            <a href="#" class="px-3.5 py-2 block hover:text-primary-100">{{
                                                $subItemValue }}</a>
                                            @endif
                                        </li>
                                        @endforeach
                                    </ul>
                                    @else
                                    <a href="#" class="px-3.5 py-2 block hover:text-primary-100">{{ $itemValue }}</a>
                                    @endif
                                </li>
                                @endforeach
                            </ul>
                            @endif
                            @endif
                        </li>
                        @endforeach
                    </ul>

                </div>
                <div class=" ">
                    <a href="#"
                        class="group inline-flex items-center gap-2 text-white rounded-full bg-gradient-custom  font-medium transition-all     px-5 py-3">
                        Customized Tours
                        <x-svgs.ArrowLongRightSvg />
                    </a>
                </div>
            </div>

        </nav>
        @if($isOpen)
        <div class="lg:hidden">
            <div class="fixed inset-0 z-50 bg-base-90/20" wire:click="toggleMenu"></div>
            <div
                class="fixed inset-y-0 right-0 z-[9999] w-full overflow-y-auto transition-all ease-in-out duration-300 bg-white px-6 py-6 sm:max-w-sm  sm:ring-1 sm:ring-gray-900/10 {{ $isOpen ? 'translate-x-0' : 'translate-x-100' }} ">
                <div class="flex items-center justify-end">

                    <button type="button" class="-m-2.5 rounded-md p-2.5 text-base-100" wire:click="toggleMenu">
                        <span class="sr-only">Close menu</span>
                        <x-svgs.CrossSvg aria-hidden="true" />
                    </button>
                </div>
                <div class="mt-6 flow-root">
                    <div class="-my-6 divide-y divide-gray-500/10">
                        <div class="space-y-2 py-6">
                            <ul class="mobile-menu">
                                @foreach($navigations as $navigation)
                                <li class="relative group {{ isset($navigation['items']) ? 'has-children' : '' }}">
                                    @if(isset($navigation['href']))
                                    <a href="{{ $navigation['href'] }}"
                                        class="inline-block py-2 group-hover:text-primary-100 hover:text-primary-100">{{
                                        $navigation['name'] }}</a>
                                    @else
                                    <span
                                        class="py-2 flex items-center justify-between gap-1 hover:text-primary-100 cursor-pointer">
                                        {{ $navigation['name'] }}
                                        @if(isset($navigation['items']))
                                        <span class="inline-block rotate-180 menu-toggle">
                                            <x-svgs.ChevronDownSvg />
                                        </span>
                                        @endif
                                    </span>
                                    @if(isset($navigation['items']))
                                    <ul class="sub-menu  ">
                                        @foreach($navigation['items'] as $itemKey => $itemValue)
                                        <li class="relative group  {{ is_array($itemValue) ? 'has-children' : '' }}">
                                            @if(is_array($itemValue))

                                            <a href="#"
                                                class=" py-2 flex justify-between items-center hover:text-primary-100">
                                                {{ $itemKey }}
                                            </a>
                                            <span class="inline-block rotate-180 absolute top-5 right-0 menu-toggle">
                                                <x-svgs.ChevronDownSvg />
                                            </span>
                                            <ul class="sub-menu ">
                                                @foreach($itemValue as $subItemKey => $subItemValue)
                                                <li
                                                    class="relative group  {{ is_array($subItemValue) ? 'has-children' : '' }}">
                                                    @if(is_array($subItemValue))
                                                    <a href="#"
                                                        class=" py-2 flex justify-between items-center hover:text-primary-100">
                                                        {{ $subItemKey }}

                                                    </a>
                                                    <span
                                                        class="inline-block rotate-180 absolute top-5 right-0 menu-toggle">
                                                        <x-svgs.ChevronDownSvg />
                                                    </span>
                                                    <ul class="sub-menu ">
                                                        @foreach($subItemValue as $subSubItem)
                                                        <li>
                                                            <a href="#"
                                                                class=" py-2 inline-block hover:text-primary-100 ">{{
                                                                $subSubItem }}</a>
                                                        </li>
                                                        @endforeach
                                                    </ul>
                                                    @else
                                                    <a href="#" class=" py-2 inline-block hover:text-primary-100">{{
                                                        $subItemValue }}</a>
                                                    @endif
                                                </li>
                                                @endforeach
                                            </ul>
                                            @else
                                            <a href="#" class=" py-2 inline-block hover:text-primary-100">{{ $itemValue
                                                }}</a>
                                            @endif
                                        </li>
                                        @endforeach
                                    </ul>
                                    @endif
                                    @endif
                                </li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="py-6">
                            <a href="#"
                                class="group  inline-flex items-center gap-2 text-white rounded-full bg-gradient-custom    font-medium transition-all     px-5 py-3">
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
    document.addEventListener('handleNavigation', function() {
        
        setTimeout(() => {
            console.log(document.querySelectorAll('.mobile-menu .has-children'));
            document.querySelectorAll('.mobile-menu .has-children').forEach(element => {
            element.querySelector('.menu-toggle').addEventListener('click', event => {
                event.preventDefault();
                event.stopPropagation();
                console.log('pujan');

                let innerLists = element.querySelector('ul');
                if (innerLists) {
                if (!innerLists.classList.contains("show-list")) {
                    document.querySelector("ul").querySelectorAll("ul").forEach(elm => {
                    if (!isDescendant(elm, element)) {
                        elm.classList.remove("show-list")
                    }
                    });
                }
                innerLists.classList.toggle("show-list");
                }
            });
        });

        function isDescendant(parent, child) {
        let node = child.parentNode;
        while (node != null) {
            if (node === parent) {
            return true;
            }
            node = node.parentNode;
        }
        return false;
        }
        }, 1000);
        
        
    });
</script>
@endpush