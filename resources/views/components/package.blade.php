@push('styles')
    <style>
        .package-content ol ,
        .package-content ul {
            list-style: none;
        }
        .package-content ol ,
        .package-content ul {
            margin-left: 0;
            padding-left:0;
            list-style: none;
        }

        .package-content ol li ,
        .package-content ul li {
            position: relative;
            padding: 0 0  0 24px;

        }
        .package-content ul li:not(:first-child) ,
        .package-content ol li:not(:first-child) {
            margin-top: 4px;
        }

        .package-content ol li::before ,
        .package-content ul li::before {
            background-color: #58c27d;
            -webkit-mask-image: url("data:image/svg+xml,%3Csvg width='12' height='9' viewBox='0 0 12 9' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M10.6667 1.5L4.25004 7.91667L1.33337 5' stroke='%2312B76A' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E%0A");
            mask-image: url("data:image/svg+xml,%3Csvg width='12' height='9' viewBox='0 0 12 9' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M10.6667 1.5L4.25004 7.91667L1.33337 5' stroke='%2312B76A' stroke-width='1.5' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E%0A");
        }
        .package-content ol li::before ,
        .package-content ul li::before {
            -webkit-mask-size: contain;
            mask-size: contain;
            -webkit-mask-repeat: no-repeat;
            mask-repeat: no-repeat;
            width: 14px;
            height: 14px;
            content: '';
            position: absolute;
            top: 6px;
            left: 0;
        }

        .package-item input:checked+.package-label .package-title-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .package-item input:checked+.package-label .checkIcon {
            display: block;
        }

        .package-item input:checked+.package-label .package-dash-border {
            border-color: rgb(var(--base-color-100));
        }

        .package-item input:checked+.package-label :is(.checkIcon, .package-title) {
            color: white;
        }

        .packages .codex-editor__redactor {
            margin-right: 0;
        }

        [x-cloak] {
            display: none !important;
        }

        .small-scroll {
            scrollbar-width: thin;
            scrollbar-color: rgba(var(--primary-color-100),0.1) transparent;
            -webkit-overflow-scrolling: touch;
            scroll-behavior: smooth;
            -ms-overflow-style: none;
        }

        .small-scroll::-webkit-scrollbar {
            height: 6px;
        }

        .small-scroll::-webkit-scrollbar-track {
            background: transparent;
        }

        .small-scroll::-webkit-scrollbar-thumb {
            background-color: rgba(var(--primary-color-100),0.1);
            border-radius: 20px;
        }

        /* Smooth dragging styles */
        .draggable-container {
            scroll-behavior: smooth;
            -webkit-overflow-scrolling: touch;
            user-select: none;
            -webkit-user-select: none;
            -moz-user-select: none;
            -ms-user-select: none;
        }

        .draggable-container.dragging {
            scroll-behavior: auto;
            cursor: grabbing !important;
        }

        .draggable-container.dragging * {
            pointer-events: none;
        }

        .draggable-container.dragging .gallery-thumbnail {
            pointer-events: auto;
        }

        .gallery-thumbnail {
            transition: transform 0.2s ease;
        }

        .gallery-thumbnail:hover {
            transform: scale(1.05);
        }

        .gallery-thumbnail:active {
            transform: scale(0.98);
        }
    </style>
@endpush
<div x-data="{
    selectedPackage: $store.packageStore.selectedPackage
}" x-init="$store.packageStore.setSelectedPackage(@js($packages->where('is_default')->first() ?? $packages->first()))">
    <h2 class="text-tc_4xl mb-8 package-main-title">{{ translation('choose-a-package') }}</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4 package-container">
        @foreach ($packages as $package)
            <div class="package-item">
                <input type="radio" name="package" class="peer sr-only" id="package-{{ $package->id }}"
                    x-on:change="$store.packageStore.setSelectedPackage(@js($package))"
                    :checked="$store.packageStore.selectedPackage?.id === {{ $package->id }}">
                <label for="package-{{ $package->id }}"
                    class="cursor-pointer border block border-[rgba(var(--primary-color-100),0.08)] transition-all duration-300 bg-[rgba(var(--primary-color-100),0.08)] package-label peer-checked:bg-[rgb(var(--primary-color-100))] rounded-xl peer-checked:border-[rgb(var(--primary-color-100))] hover:border-[rgb(var(--primary-color-100))] focus-visible:border-[rgb(var(--primary-color-100))]">
                    <div class="package-title-wrapper transition-all duration-300 px-4 py-3.5 relative">
                        <h3 class="text-tc_sm text-center font-semibold package-title">
                            {{ $package->name }}
                        </h3>
                        @if ($package->label)
                            <span
                                class="bg-alert-yellow absolute -top-2.5 left-4 text-white text-[12px] font-semibold leading-5 px-3 rounded-[50px]">
                                {{ $package->label }}
                            </span>
                        @endif
                        <span class="hidden checkIcon transition-all duration-300">
                            <x-svgs.CheckCircleSvg />
                        </span>
                    </div>

                    <div class="bg-white py-4 rounded-b-xl">
                        <div class="px-4 space-y-1">
                            @foreach ($package->tripPrices as $tripPrice)
                                <div class="flex items-start gap-2">
                                    <span class="text-tc_xxs font-medium whitespace-nowrap leading-6">{{ translation('from') }}</span>
                                    @if ($tripPrice->crossed_price)
                                        <del
                                            class="text-tc_xs text-alert-red leading-6">{{ formatCurrency($tripPrice->crossed_price)  }}</del>
                                    @endif
                                    <span class="text-tc_xs font-bold text-[rgb(var(--base-color-100))] leading-6">
                                        {{ formatCurrency($tripPrice->selling_price) }}
                                        /{{ $tripPrice->TripPriceCategory && $tripPrice->TripPriceCategory->label=='Adult' ? translation('adult') : ($tripPrice->TripPriceCategory && $tripPrice->TripPriceCategory->label=='Child' ? translation('child') : $tripPrice->TripPriceCategory->label) }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                        @php
                            $hasHighlights = checkEditorNodeHasValue($package?->highlights);
                        @endphp
                       @if ($hasHighlights)
                            <div
                                class="border-t border-dashed border-[rgba(var(--base-color-100),0.16)] package-dash-border mt-4 mb-2">
                            </div>
                          
                       @endif
                        @if ($hasHighlights)
                        <div class="editor-content package-content px-4 text-tc_xs">
{{--                            <ul class="text-tc_xs px-4">--}}
{{--                                @foreach ($package->highlights?->blocks[0]->data->items ?? [] as $item)--}}
{{--                                    <li class="leading-[1.7]">--}}
{{--                                        {{ $item }}--}}
{{--                                    </li>--}}
{{--                                @endforeach--}}
{{--                            </ul>--}}
                            <div id="editorJsPackageHighlight{{ $package->id }}"></div>
                            <textarea type="hidden" id="blocksPackageHighlight{{ $package->id }}" class="hidden" name="blocks" hidden>{{ $package->highlights }}</textarea>
                        </div>
                        @endif

                    </div>
                </label>
            </div>
        @endforeach
    </div>

    @foreach ($packages as $package)
    @php
        $hasGallery = $package?->galleries?->count() > 0;
        $hasDescription = checkEditorNodeHasValue($package?->description);
    @endphp
    @if($hasGallery || $hasDescription)
        <div class="mt-6">
            <div x-show="$store.packageStore.selectedPackage?.id === {{ $package->id }}" x-cloak
                class="flex border border-[rgb(var(--base-color-20))] p-2 rounded-2xl flex-col md:flex-row">
                @if ($hasGallery)
                    <div class="w-full md:max-w-[320px] lg:max-w-[250px] xl:max-w-[320px] ">
                        <div id="packageCarousel-{{ $package->id }}"
                            class="relative w-full group z-[1] slider-wrapper" data-te-carousel-init
                            data-te-ride="false">
                            <!-- Carousel items -->
                            <div class="relative w-full after:clear-both after:block after:content-['']">
                                @foreach ($package->galleries as $gallery)
                                    <div class="relative rounded-2xl float-left -mr-[100%] w-full !transform-none {{ $loop->index > 0 ? 'opacity-0' : '' }} transition-opacity duration-[600ms] ease-in-out motion-reduce:transition-none after:content-[''] after:absolute after:w-full after:bg-gradient-to-t after:from-black/40 to-transparent after:rounded-b-2xl after:h-[68px] after:bottom-0"
                                        {{ $loop->index < 1 ? 'data-te-carousel-active' : '' }} data-te-carousel-fade
                                        data-te-carousel-item>
                                        <figure class="rounded-2xl pt-[100%] size-full img-wrapper">

                                            @if ((\Agent::isMobile() && $loop->index > 0) || (\Agent::isDesktop() && $loop->index > 1))
                                                <img loading="lazy" src="{{ $gallery['image'] }}"
                                                    class="rounded-2xl thumbnail top-0 left-0 absolute align-top object-cover h-full block w-full"
                                                    alt="{{ $gallery['image_title'] ?? '' }}"
                                                    width="{{ $gallery['image_width'] }}"
                                                    height="{{ $gallery['image_height'] }}" />
                                            @else
                                                <img src="{{ $gallery['image'] }}"
                                                    class="rounded-2xl thumbnail top-0 left-0 absolute align-top object-cover h-full block w-full"
                                                    alt="{{ $gallery['image_title'] ?? '' }}"
                                                    width="{{ $gallery['image_width'] }}"
                                                    height="{{ $gallery['image_height'] }}" />
                                            @endif
                                        </figure>

                                        <!-- Lightbox button -->

                                        <button class="absolute bottom-2 left-2 z-[10] image-link"
                                            data-images="{{ json_encode($package->galleries->pluck('image')->toArray()) }}"
                                            data-image-detail="{{ json_encode($gallery) }}">
                                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M13.3333 6.66667L17.5 2.5M17.5 2.5H13.3333M17.5 2.5V6.66667M6.66667 6.66667L2.5 2.5M2.5 2.5L2.5 6.66667M2.5 2.5L6.66667 2.5M6.66667 13.3333L2.5 17.5M2.5 17.5H6.66667M2.5 17.5L2.5 13.3333M13.3333 13.3333L17.5 17.5M17.5 17.5V13.3333M17.5 17.5H13.3333"
                                                    stroke="white" stroke-width="1.66667" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>
                                        </button>
                                    </div>
                                @endforeach
                                @if ($package->galleries->count() > 1)
                                    <!-- Show all images button -->
                                    <button
                                        class="absolute bottom-2 right-2 z-[1] gallery-btn bg-white text-[rgb(var(--base-color-100))] rounded-full px-3 py-0.5 font-medium text-tc_xs leading-5"
                                        data-images="{{ json_encode($package->galleries->pluck('image')->toArray()) }}"
                                        aria-label="Show all photos">
                                        + {{ $package->galleries->count() }} {{ translation('photos') }}
                                    </button>
                                @endif
                                @if ($package->galleries->count() > 1)
                                    <!--Carousel controls - prev item-->
                                    <button
                                        class="absolute outline-none btn-prev opacity-0 -translate-x-2 group-hover:opacity-100 group-hover:translate-x-0 left-0 top-1/2 -translate-y-1/2 z-[1] flex w-[15%] text-[rgb(var(--base-color-100))] hover:text-[rgb(var(--primary-color-100))] !bg-transparent items-center justify-center border-0 bg-none p-0 text-center transition-all duration-300 ease-[cubic-bezier(0.25,0.1,0.25,1.0)] hover:no-underline hover:outline-none focus:no-underline focus:outline-none motion-reduce:transition-none"
                                        type="button" data-te-target="#packageCarousel-{{ $package->id }}"
                                        data-te-slide="prev">
                                        <span
                                            class="flex items-center justify-center h-[40px] w-[40px] backdrop-blur-md bg-white/90 rounded-full -rotate-90">
                                            <x-svgs.ChevronDownSvg />
                                        </span>
                                        <span
                                            class="!absolute !-m-px !h-px !w-px !overflow-hidden !whitespace-nowrap !border-0 !p-0 ![clip:rect(0,0,0,0)]">
                                            {{ translation('previous') }}
                                        </span>
                                    </button>
                                    <!--Carousel controls - next item-->
                                    <button
                                        class="absolute outline-none btn-next opacity-0 translate-x-1 group-hover:opacity-100 group-hover:translate-x-0 right-0 text-[rgb(var(--base-color-100)] hover:text-[rgb(var(--primary-color-100))] top-1/2 -translate-y-1/2 z-[1] flex w-[15%] items-center justify-center border-0 bg-none p-0 text-center !bg-transparent transition-all duration-300 ease-[cubic-bezier(0.25,0.1,0.25,1.0)] hover:no-underline hover:opacity-90 hover:outline-none focus:no-underline focus:opacity-90 focus:outline-none motion-reduce:transition-none"
                                        type="button" data-te-target="#packageCarousel-{{ $package->id }}"
                                        data-te-slide="next">
                                        <span
                                            class="flex items-center justify-center h-[40px] w-[40px] backdrop-blur-md bg-white/90 rounded-full rotate-90">
                                            <x-svgs.ChevronDownSvg />
                                        </span>
                                        <span
                                            class="!absolute !-m-px !h-px !w-px !overflow-hidden !whitespace-nowrap !border-0 !p-0 ![clip:rect(0,0,0,0)]">
                                            {{ translation('next') }}
                                        </span>
                                    </button>
                                @endif
                            </div>
                            <!-- Carousel indicators -->
                            @if ($package->galleries->count() > 1)
                                <div class="mt-2">
                                    <div title="Drag to scroll"
                                        x-data="{
                                            isDragging: false,
                                            startX: 0,
                                            scrollLeft: 0,
                                            startY: 0,
                                            isHorizontalDrag: false,
                                            startDrag(e) {
                                                this.isDragging = true;
                                                this.startX = e.type.includes('touch') ? e.touches[0].pageX : e.pageX;
                                                this.startY = e.type.includes('touch') ? e.touches[0].pageY : e.pageY;
                                                this.scrollLeft = $el.scrollLeft;
                                                this.isHorizontalDrag = false;
                                                $el.classList.add('dragging');
                                                $el.style.scrollBehavior = 'auto';
                                            },
                                            endDrag() {
                                                this.isDragging = false;
                                                this.isHorizontalDrag = false;
                                                $el.classList.remove('dragging');
                                                $el.style.scrollBehavior = 'smooth';
                                            },
                                            drag(e) {
                                                if (!this.isDragging) return;
                                                
                                                const currentX = e.type.includes('touch') ? e.touches[0].pageX : e.pageX;
                                                const currentY = e.type.includes('touch') ? e.touches[0].pageY : e.pageY;
                                                
                                                const deltaX = Math.abs(currentX - this.startX);
                                                const deltaY = Math.abs(currentY - this.startY);
                                                
                                                // Determine if this is a horizontal drag
                                                if (!this.isHorizontalDrag && deltaX > 10 && deltaX > deltaY) {
                                                    this.isHorizontalDrag = true;
                                                    e.preventDefault();
                                                }
                                                
                                                if (this.isHorizontalDrag) {
                                                    e.preventDefault();
                                                    const walk = (currentX - this.startX) * 1.2;
                                                    $el.scrollLeft = this.scrollLeft - walk;
                                                }
                                            }
                                        }"
                                        @mousedown="startDrag($event)"
                                        @mouseup="endDrag()"
                                        @mouseleave="endDrag()"
                                        @mousemove="drag($event)"
                                        @touchstart="startDrag($event)"
                                        @touchend="endDrag()"
                                        @touchmove="drag($event)"
                                        class="flex items-center space-x-2 overflow-x-auto overflow-y-hidden small-scroll cursor-grab active:cursor-grabbing select-none draggable-container"
                                        style="scroll-behavior: smooth;"
                                >
                                    @foreach ($package->galleries as $gallery)
                                        <button
                                            class="rounded-lg overflow-hidden cursor-pointer w-[74px] h-[74px] shrink-0 gallery-thumbnail"
                                            type="button" data-te-target="#packageCarousel-{{ $package->id }}"
                                            data-te-slide-to="{{ $loop->index }}" data-te-carousel-active
                                            aria-current="{{ $loop->index < 1 ? 'true' : 'false' }}"
                                            aria-label="Slide {{ $loop->index + 1 }}">
                                            <img loading="lazy" class="object-cover size-full aspect-square"
                                                src="{{ $gallery['image'] }}"
                                                alt="{{ $gallery['image_title'] ?? '' }}"
                                                width="{{ $gallery['image_width'] }}"
                                                height="{{ $gallery['image_height'] }}" />
                                        </button>
                                    @endforeach
                                </div>
                                

                                </div>
                            @endif
                        </div>
                    </div>
                @endif
                <div class="flex-1 md:px-8 py-6">
                    <h3 class="text-tc_xl font-semibold" x-text="$store.packageStore.selectedPackage?.name">selected
                        package title</h3>
                    <div class="mt-2">
                        <div id="editorJsPackage{{ $package->id }}"></div>
                        <textarea type="hidden" id="blocksPackage{{ $package->id }}" class="hidden" name="blocks" hidden>{{ $package->description }}</textarea>
                    </div>
                    <x-button link="true" href="#availability" class="mt-4 py-2.5 px-6 inline-block">
                        {{ translation('choose-a-date') }}
                    </x-button>
                </div>
            </div>
        </div>
        @endif
    @endforeach
</div>

@push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('packageStore', {
                selectedPackage: null,
                setSelectedPackage(package) {
                    this.selectedPackage = package;
                }
            });
        });

        window.editors = window.editors || [];
        //     push includes and excludes editor to window.editors
        @foreach ($packages as $package)
            window.editors.push({
                editorId: "editorJsPackage{{ $package->id }}",
                blocksId: "blocksPackage{{ $package->id }}"
            });
        window.editors.push({
            editorId: "editorJsPackageHighlight{{ $package->id }}",
            blocksId: "blocksPackageHighlight{{ $package->id }}"
        });
        @endforeach

    </script>
    @push('delayed-scripts')
        loadScript("{{ Vite::asset('resources/js/carousel.js') }}?v={{ config('app.app_version') }}", "carousel");
    @endpush
@endpush
