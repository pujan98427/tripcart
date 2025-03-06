@push("styles")
<style>
    .package-content ul {
        list-style: none;
    }

    .package-content ul {
        margin-left: 0;
    }

    .package-content ul li {
        position: relative;
        padding-left: 24px;
    }

    .package-content ul li::before {
        background-color: #58c27d;
        -webkit-mask-image: url("data:image/svg+xml,%3Csvg width='18' height='14' viewBox='0 0 18 14' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M17 1.91577L6 12.9158L1 7.91577' stroke='%2358C27D' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E%0A");
        mask-image: url("data:image/svg+xml,%3Csvg width='18' height='14' viewBox='0 0 18 14' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M17 1.91577L6 12.9158L1 7.91577' stroke='%2358C27D' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E%0A");
    }

    .package-content ul li::before {
        -webkit-mask-size: contain;
        mask-size: contain;
        -webkit-mask-repeat: no-repeat;
        mask-repeat: no-repeat;
        width: 14px;
        height: 14px;
        content: '';
        position: absolute;
        top: 16px;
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

    /* @media(min-width:767px){
           .package-content  ul li::before{
               top:10px;
           }
       }  */

    [x-cloak] {
        display: none !important;
    }

    .small-scroll {
        scrollbar-width: thin;
        scrollbar-color: rgb(var(--primary-color-100)) transparent;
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
        background-color: rgb(var(--primary-color-100));
        border-radius: 20px;
    }
</style>
@endpush

<div x-data="{
    selectedPackage: $store.packageStore.selectedPackage
}"
    x-init="$store.packageStore.setSelectedPackage(@js($packages->first()))">
    <h2 class="text-tc_4xl mb-8 package-main-title">Choose a Package</h2>

    <div
        class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 package-container">
        @foreach ($packages as $package)
        <div class="package-item">
            <input
                type="radio"
                name="package"
                class="peer sr-only"
                id="package-{{ $package->id }}"
                x-on:change="$store.packageStore.setSelectedPackage(@js($package))"
                :checked="$store.packageStore.selectedPackage?.id === {{ $package->id }}">
            <label for="package-{{ $package->id }}"
                class="cursor-pointer border block border-[rgba(var(--primary-color-100),0.08)] transition-all duration-300 bg-[rgba(var(--primary-color-100),0.08)] package-label peer-checked:bg-[rgb(var(--primary-color-100))] rounded-xl peer-checked:border-[rgb(var(--primary-color-100))] hover:border-[rgb(var(--primary-color-100))] focus-visible:border-[rgb(var(--primary-color-100))]">
                <div class="package-title-wrapper transition-all duration-300 px-4 py-3.5 relative">
                    <h3
                        class="text-tc_sm text-center font-semibold package-title">
                        {{ $package->name }}
                    </h3>
                    @if($package->label)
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
                        @foreach($package->tripPrices as $tripPrice)
                        <div class="flex items-center gap-1 leading-6 ">
                            <span class="text-tc_xxs font-medium">From</span>
                            @if($tripPrice->crossed_price)
                            <del class="text-tc_sm text-alert-red">{{ $tripPrice->crossed_price }}</del>
                            @endif
                            <strong
                                class="text-tc_sm text-[rgb(var(--base-color-100))]">
                                {{ $tripPrice->selling_price }} /{{ $tripPrice->TripPriceCategory?->label }}
                            </strong>
                        </div>
                        @endforeach
                    </div>
                    @if($package->highlights?->blocks[0]->data->items)
                    <div
                        class="border-t border-dashed border-[rgba(var(--base-color-100),0.16)] package-dash-border mt-4 mb-2"></div>
                    @endif
                    <div class="editor-content package-content">
                        <ul class="text-tc_xs px-4">
                            @foreach(($package->highlights?->blocks[0]->data->items ?? []) as $item)
                            <li class="leading-[1.7]">
                                {{ $item }}
                            </li>
                            @endforeach
                        </ul>
                    </div>

                </div>
            </label>
        </div>
        @endforeach
    </div>

    @foreach($packages as $package)
    <div class="mt-6">
        <div
            x-show="$store.packageStore.selectedPackage?.id === {{ $package->id }}"
            x-cloak
            class="flex border border-[rgb(var(--base-color-20))] p-2 rounded-2xl">
            @if($package->galleries->count() > 0)
            <div class="max-w-[320px]" x-data="initCarousel($el)" x-init="init()">
                <figure class="rounded-xl">
                    <img
                        class="rounded-xl h-[320px] w-full object-cover cursor-pointer gallery-image"
                        src="{{ $package->galleries->first()['image'] }}"
                        alt=""
                        data-images="{{ json_encode($package->galleries->pluck('image')->toArray()) }}"
                        data-image-detail="{{ json_encode($package->galleries->first()) }}" />
                </figure>
                @if($package->galleries->count() > 1)
                <div class="mt-2">
                    <figure class="flex items-center space-x-2 overflow-x-auto small-scroll">
                        @foreach($package->galleries as $gallery)
                        <img
                            class="rounded-lg w-[74px] h-[74px] object-cover cursor-pointer gallery-image"
                            src="{{ $gallery['image'] }}"
                            alt=""
                            data-images="{{ json_encode($package->galleries->pluck('image')->toArray()) }}"
                            data-image-detail="{{ json_encode($gallery) }}" />
                        @endforeach
                    </figure>
                </div>
                @endif
            </div>
            @endif
            <div class="flex-1 px-8 py-6">
                <h3 class="text-tc_xl font-semibold" x-text="$store.packageStore.selectedPackage?.name">selected package title</h3>
                <div class="mt-2">
                    <div id="editorJsPackage{{$package->id}}"></div>
                    <textarea type="hidden" id="blocksPackage{{$package->id}}" class="hidden" name="blocks"
                        hidden>{{ $package->description }}</textarea>
                </div>
                <x-button link="true" href="#availability" class="mt-4 py-2.5 px-6 inline-block">
                    Choose a date
                </x-button>
            </div>
        </div>
    </div>
    @endforeach
</div>

@push("scripts")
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
    @foreach($packages as $package)
    window.editors.push({
        editorId: "editorJsPackage{{$package->id}}",
        blocksId: "blocksPackage{{$package->id}}"
    }, );
    @endforeach

    function isScriptLoaded(src) {
        return document.querySelector(`script[src="${src}"]`) !== null;
    }

    function initCarousel(carousel) {
        function load() {
            return new Promise(resolve => {
                const promises = [];

                // Load livewire.js
                const livewirePromise = new Promise(res => {
                    const script = document.createElement('script');
                    script.type = 'module';
                    script.src = "{{ Vite::asset('resources/js/livewire.js') }}";
                    script.async = true;
                    script.onload = res;
                    document.head.appendChild(script);
                });
                promises.push(livewirePromise);

                // Check and load fslightbox.js if not already loaded
                const fslightboxSrc = "{{ asset('js/fslightbox.js') }}";
                if (!isScriptLoaded(fslightboxSrc)) {
                    const fslightboxPromise = new Promise(res => {
                        const script = document.createElement('script');
                        script.src = fslightboxSrc;
                        script.async = true;
                        script.onload = res;
                        document.head.appendChild(script);
                    });
                    promises.push(fslightboxPromise);
                }

                // Resolve when all scripts are loaded
                Promise.all(promises).then(resolve);
            });
        }

        return {
            init() {
                
                // Create the external script loader function
                const initExternalScript = () => {
                    // Disconnect the observer once triggered
                    if (this.observer) {
                        this.observer.disconnect();
                        this.observer = null;
                    }

                    load().then(() => {
                        this.lightbox();
                    });
                }
                
                // Create and setup IntersectionObserver
                this.observer = new IntersectionObserver((entries) => {
                    const [entry] = entries;
                    if (entry.isIntersecting) {
                        initExternalScript();
                    }
                }, {
                    root: null,
                    rootMargin: '0px',
                    threshold: 0.1 // Trigger when 10% of element is visible
                });
                
                // Start observing the carousel
                this.observer.observe(carousel);
            },
            lightbox() {
                const galleryImages = document.querySelectorAll('.gallery-image');
                galleryImages.forEach(image => {
                    image.addEventListener('click', function() {
                        const images = JSON.parse(image.dataset.images);
                        const imageDetail = JSON.parse(image.dataset.imageDetail);
                        openGallery(images, imageDetail);
                    });
                });

                function openGallery(images, imageDetail = '') {
                    let startIndex = 0;

                    if (imageDetail) {
                        const index = images.indexOf(imageDetail.image);
                        if (index !== -1) {
                            startIndex = index;
                        }
                    }

                    var lightbox = new FsLightbox();
                    lightbox.props.sources = images;
                    lightbox.props.startIndex = startIndex;
                    lightbox.open(startIndex);
                }
            }
        }
    }
</script>
@endpush