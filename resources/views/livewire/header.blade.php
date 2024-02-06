
<div>
    <header class="container-1320 mx-auto">
        <nav class="flex items-center justify-between  py-4 " aria-label="Global">
            <div class="flex lg:flex-1">
                <livewire:site-branding main/>
            </div>
            <div class="flex lg:hidden">
                <button type="button" class="-m-2.5 inline-flex items-center justify-center rounded-md p-2.5 text-base-100"
                        wire:click="toggleMenu">
                    <span class="sr-only">Open main menu</span>
                    <x-svgs.Bars3IconSvg/>
                </button>
            </div>
            <div class="hidden lg:flex lg:items-center lg:gap-x-8">
                <div class=" lg:flex  lg:gap-x-8">
                    @foreach($navigations as $navigation)
                        <a  href="{{$navigation['href']}}" class=" leading-7 text-base-90">{{$navigation['name']}}</a>
                    @endforeach
                </div>
                <div class=" ">
                    <a href="#" class="group border-2 inline-flex items-center gap-2 text-white rounded-full border-primary-100 bg-primary-100  font-medium transition-all hover:border-primary-100/90   hover:bg-primary-100/90  px-5 py-3">
                        
                            Customized Tours <x-svgs.ArrowLongRightSvg />
                       
                    </a>
                  
                </div>
            </div>

        </nav>
        @if($isOpen)
        <div  class="lg:hidden" >
            <div class="fixed inset-0 z-50 bg-base-90/20" wire:click="toggleMenu" ></div>
            <div
                class="fixed inset-y-0 right-0 z-50 w-full overflow-y-auto transition-all ease-in-out duration-300 bg-white px-6 py-6 sm:max-w-sm sm:ring-1 sm:ring-gray-900/10 {{ $isOpen ? 'translate-x-0' : 'translate-x-100' }} ">
                <div class="flex items-center justify-end">
                  
                    <button type="button" class="-m-2.5 rounded-md p-2.5 text-base-100" 
                    wire:click="toggleMenu">
                        <span class="sr-only">Close menu</span>
                        <x-svgs.CrossSvg aria-hidden="true" />
                    </button>
                </div>
                <div class="mt-6 flow-root">
                    <div class="-my-6 divide-y divide-gray-500/10">
                        <div class="space-y-2 py-6">
                            @foreach($navigations as $navigation)
                            <a href="{{$navigation['href']}}"
                               class="-mx-3 block rounded-lg px-3 py-2 text-base leading-7 text-base-90 hover:bg-gray-50">{{ $navigation['name'] }}</a>
                            @endforeach
                        </div>
                        <div class="py-6">
                            <a href="#" class="group relative  overflow-hidden text-sm inline-block rounded-full border-2 text-white px-5 py-3 border-primary-100 bg-primary-100  font-medium transition-all  hover:bg-white hover:text-primary-100">
                             <span class="absolute inset-0 rounded-full border-0 border-white transition-all duration-100 ease-linear group-hover:border-[25px] group-hover:z-[1]"></span>
                                <span class="relative z-[1] inline-flex items-center gap-2">
                                 Customized Tours <x-svgs.ArrowLongRightSvg/>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </header>

</div>
