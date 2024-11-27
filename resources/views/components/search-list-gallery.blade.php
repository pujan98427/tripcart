@assets
<link rel="stylesheet" href="{{ secure_asset('/css/glider.min.css') }}" />
<style>
    .noUi-target {
        --range-height: 8px;
        --range-radius: 4px;
        --inner-bg: #E5E5E5;
        --slider-handle-height: 24px;
        --slider-handle-width: 24px;
        --slider-handle-bg box-shadow: 0px 4px 8px -2px rgba(16, 24, 40, 0.1), 0px 2px 4px -2px rgba(16, 24, 40, 0.06);
        --slider-handle-border: 1.5px solid var(--primary-color, #2A85FF);
    }

    .noUi-target {
        border-radius: var(--range-radius);
        background: var(--inner-bg);
        border: 0;
    }

    .noUi-horizontal .noUi-handle {
        top: -9px;
    }

    .noUi-horizontal,
    .noUi-connects {
        height: var(--range-height);
    }

    .noUi-connect {
        background: var(--primary-color, #2A85FF);
        border-radius: var(--range-radius);
    }

    .noUi-target .noUi-handle:after,
    .noUi-handle:before {
        display: none;
    }

    .noUi-handle {
        cursor: grab;
        background: var(--slider-handle-bg, #fff) !important;
        border: var(--slider-handle-border, 0) !important;
        border-radius: 9999px;
        height: var(--slider-handle-height, 16px) !important;
        /* right: calc(var(--slider-handle-width, 16px)/2*-1);
        top: calc((var(--slider-handle-height, 16px) - var(--slider-height, 6px))/2*-1 + -1px); */
        width: var(--slider-handle-width, 16px) !important;
    }

    .noUi-handle .noUi-active {
        cursor: grabbing;
    }

    .slider {
        position: absolute !important;
    }

    .glider-dots {
        user-select: none;
    }

    .glider-dot {
        display: block;
        cursor: pointer;
        color: #ccc;
        border-radius: 999px;
        background: rgba(255, 255, 255, 0.5);
        width: 12px;
        height: 12px;
        margin: 7px
    }

    .glider-dot:focus, .glider-dot:hover {
        background: #fff
    }

    .glider-dot.active {
        background: #fff
    }
</style>
@endassets
<div>
    <figure
        class="overflow-hidden rounded-2xl  pt-[75%] w-full h-full ">
        @if ($galleries->isNotEmpty())
            <div
                id="glider-{{ $tripId }}"
                class="slider  absolute top-0  overflow-hidden rounded-2xl  w-full h-full">
                @foreach ($galleries as $image)
                    <img
                        class="rounded-2xl  align-top w-full h-full object-cover"
                        loading="lazy"
                        src="{{ Storage::url( DIRECTORY_SEPARATOR . storageOrigin('gallery', $userId) . DIRECTORY_SEPARATOR . $image->image) }}"
                        width="321" height="250" alt="gallery image">
                @endforeach
            </div>
        @else
            <div
                class="absolute top-0  overflow-hidden rounded-2xl  w-full h-full">
                <img
                    loading="lazy"
                    class="rounded-2xl"
                    src="https://placehold.co/321x250"
                    width="321" height="250"
                    alt="gallery image">
            </div>
        @endif

        <span role="tablist"
              class="pagination flex flex-wrap justify-center m-0 p-0 absolute bottom-4 w-full"></span>
        <div
            class="absolute inset-0  px-4 z-10 flex items-center justify-between">
            <buttonswe_trip_activities
                class="slider-prev text-[rgb(var(--white-color))] hover:text-[rgb(var(--primary-color-100))]">
                <svg width="8" height="14" viewBox="0 0 8 14"
                     fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M7 13L1 7L7 1" stroke="currentcolor"
                          stroke-width="2" stroke-linecap="round"
                          stroke-linejoin="round" />
                </svg>
            </buttonswe_trip_activities>
            <button
                class="slider-next text-[rgb(var(--white-color))] hover:text-[rgb(var(--primary-color-100))]">
                <svg width="8" height="14" viewBox="0 0 8 14"
                     fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M1 13L7 7L1 1" stroke="currentcolor"
                          stroke-width="2" stroke-linecap="round"
                          stroke-linejoin="round" />
                </svg>
            </button>
        </div>
    </figure>
</div>
@push('scripts')
    <script src="{{ secure_asset('/js/glider.min.js') }}"></script>
    <script>
        window.addEventListener('contentChanged', event => {
            document.querySelectorAll('.slider').forEach(function(sliderContainer) {
                new Glider(sliderContainer, {
                    slidesToShow: 1,
                    loop: true,
                    slidesToScroll: 1,
                    draggable: true,
                    rewind: true,
                    duration: 0.5,
                    dots: '.pagination',
                    arrows: {
                        prev: '.slider-prev',
                        next: '.slider-next'
                    }
                });
            });
        });

        // document.addEventListener('livewire:load', function() {
        //     Livewire.hook('message.processed', (message, component) => {
        //         document.querySelectorAll('.slider').forEach(function(sliderContainer) {
        //             console.log('sliderContainer', sliderContainer);
        //             new Glider(sliderContainer, {
        //                 slidesToShow: 1,
        //                 loop: true,
        //                 slidesToScroll: 1,
        //                 draggable: true,
        //                 rewind: true,
        //                 duration: 0.5,
        //                 dots: '.pagination',
        //                 arrows: {
        //                     prev: '.slider-prev',
        //                     next: '.slider-next'
        //                 }
        //             });
        //         });
        //     });
        // });
    </script>
@endpush
