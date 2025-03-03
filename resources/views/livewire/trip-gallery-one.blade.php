<div>
    <div class="relative trip-gallery container-1320 mx-auto trip-gallery-one mt-2">
        <div
            class="md:grid md:grid-cols-12 gap-2 first:row-span-2 [&>*:nth-child(2)]:col-span-6  [&>*:not(:first-child,:nth-child(2))]:col-span-3 max-[767px]:[&>*:not(:first-child)]:hidden max-[767px]:before:content-[''] max-[767px]:before:bg-[rgb(var(--white-color))] max-[767px]:before:top-[calc(100%_-_24px)] max-[767px]:before:left-0 max-[767px]:before:w-full max-[767px]:before:absolute max-[767px]:before:rounded-tl-[32px] max-[767px]:before:h-8 max-[767px]:before:z-[10] max-[767px]:before:rounded-tr-[32px] gallery-images"
        >
            @foreach ($slide_galleries->slice(0, 4) as $index => $gallery)
                <a
                    class="relative image-link group first:row-span-2 first:col-span-6 max-h-[282px] first:max-h-[569px] main-image {{ $index >= 4 ? "hidden" : "" }}"
                    aria-label="link"
                    data-images="{{ json_encode($galleries->pluck("image")->toArray()) }}"
                    data-image-detail="{{ json_encode($gallery) }}"
                >
                    @if ($index > 1   && isset($gallery["thumbnail_image"]))
                        <img
                            @if(\Agent::isMobile()) loading="lazy" @endif
                        class="w-full thumbnail rounded-xl max-[767px]:max-h-[414px] object-cover cursor-pointer tour-image h-[280px]"
                            src="{{ $gallery["thumbnail_image"] }}"
                            width="{{ $gallery["image_width"] }}"
                            height="{{ $gallery["image_height"] }}"
                            alt="{{ ucwords(str_replace("-", " ", $gallery["image_title"] ?? $gallery["image_caption"])) }}"
                            title="{{ ucwords(str_replace("-", " ", $gallery["image_caption"] ?? $gallery["image_title"])) }}"
                        />
                    @else
                        <img
                            class="w-full thumbnail rounded-xl max-[767px]:max-h-[414px] object-cover cursor-pointer tour-image h-full"
                            src="{{ \Agent::isMobile() && isset($gallery['mobile_thumbnail']) && $gallery['mobile_thumbnail'] ? $gallery["mobile_thumbnail"] : $gallery["image"] }}"
                            width="{{ $gallery["image_width"] }}"
                            height="{{ $gallery["image_height"] }}"
                            alt="{{ ucwords(str_replace("-", " ", $gallery["image_title"] ?? $gallery["image_caption"])) }}"
                            title="{{ ucwords(str_replace("-", " ", $gallery["image_caption"] ?? $gallery["image_title"])) }}"
                        />
                    @endif

                    <span
                        class="absolute top-2/4 left-2/4 group-hover:auto group-hover:scale-100 scale-[0.75] -translate-y-[calc(50%_-_10px)] group-hover:opacity-100 group-hover:visibility-100 -translate-x-2/4 group-hover:-translate-y-2/4 bg-[rgb(var(--white-color))] w-16 h-16 rounded-full flex items-center justify-center opacity-0 visibility-0 cursor-pointer z-[1] custom-transition"
                    >
                        <svg
                            width="24"
                            height="24"
                            viewBox="0 0 24 24"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path
                                d="M21 21L16.65 16.65M11 8V14M8 11H14M19 11C19 15.4183 15.4183 19 11 19C6.58172 19 3 15.4183 3 11C3 6.58172 6.58172 3 11 3C15.4183 3 19 6.58172 19 11Z"
                                stroke="currentcolor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>
                    </span>
                </a>
            @endforeach
        </div>
        @if ($galleries->count() > 0)
            <button
                id="openGallery"
                class="absolute open-gallery bottom-10 right-4 shadow-1 md:bottom-6 md:right-10 bg-[rgb(var(--white-color))] inline-flex text-[rgb(var(--base-color-100))] items-center gap-4 text-tc_xs rounded-lg px-6 py-3 hover:text-[rgb(var(--white-color))] hover:bg-[rgb(var(--primary-color-100))] gallery-btn"
                data-images="{{ json_encode($galleries->pluck("image")->toArray()) }}"
                aria-label="Show all photos"
            >
                <span>
                    <svg
                        width="21"
                        height="21"
                        viewBox="0 0 21 21"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            d="M14.25 18.4158H6.52614C6.0213 18.4158 5.76887 18.4158 5.65199 18.3159C5.55056 18.2293 5.49674 18.0994 5.50721 17.9664C5.51927 17.8132 5.69776 17.6347 6.05474 17.2777L13.1405 10.1919C13.4705 9.8619 13.6355 9.69689 13.8258 9.63507C13.9932 9.58069 14.1735 9.58069 14.3408 9.63507C14.5311 9.69689 14.6961 9.8619 15.0261 10.1919L18.25 13.4158V14.4158M14.25 18.4158C15.6501 18.4158 16.3502 18.4158 16.885 18.1433C17.3554 17.9036 17.7378 17.5212 17.9775 17.0507C18.25 16.516 18.25 15.8159 18.25 14.4158M14.25 18.4158H7.25C5.84987 18.4158 5.1498 18.4158 4.61502 18.1433C4.14462 17.9036 3.76217 17.5212 3.52248 17.0507C3.25 16.516 3.25 15.8159 3.25 14.4158V7.41577C3.25 6.01564 3.25 5.31557 3.52248 4.7808C3.76217 4.31039 4.14462 3.92794 4.61502 3.68826C5.1498 3.41577 5.84987 3.41577 7.25 3.41577H14.25C15.6501 3.41577 16.3502 3.41577 16.885 3.68826C17.3554 3.92794 17.7378 4.31039 17.9775 4.7808C18.25 5.31557 18.25 6.01564 18.25 7.41577V14.4158M9.5 7.9991C9.5 8.91958 8.75381 9.66577 7.83333 9.66577C6.91286 9.66577 6.16667 8.91958 6.16667 7.9991C6.16667 7.07863 6.91286 6.33244 7.83333 6.33244C8.75381 6.33244 9.5 7.07863 9.5 7.9991Z"
                            stroke="currentcolor"
                            stroke-width="1.67"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>
                </span>
                {{ $translations['Show all photos'] }}
            </button>
        @endif
    </div>
</div>
<script>
    let fsLightboxLoading = false;
    let fsLightboxLoaded = false;

    // Force HTTPS using multiple methods
    const FSLIGHTBOX_PATH = (() => {
        // Get the current protocol (http: or https:)
        const protocol = window.location.protocol;
        const baseUrl = "{{ config('app.url') }}";
        const assetPath = "{{ asset('js/fslightbox.js') }}";
        
        // If we're on HTTPS, ensure the script URL is HTTPS
        if (protocol === 'https:') {
            // Try using the full URL first
            return `${baseUrl}/js/fslightbox.js`.replace('http://', 'https://');
        }
        return assetPath;
    })();

    // Fallback CDN URL if local script fails
    const FSLIGHTBOX_CDN = "https://cdnjs.cloudflare.com/ajax/libs/fslightbox/3.4.1/index.min.js";

    async function loadFsLightbox() {
        if (fsLightboxLoaded || window.FsLightbox) {
            fsLightboxLoaded = true;
            return Promise.resolve();
        }
        
        if (fsLightboxLoading) {
            return new Promise((resolve) => {
                const checkLoaded = setInterval(() => {
                    if (window.FsLightbox) {
                        clearInterval(checkLoaded);
                        fsLightboxLoaded = true;
                        resolve();
                    }
                }, 100);
            });
        }

        fsLightboxLoading = true;

        return new Promise((resolve, reject) => {
            const loadScript = (src) => {
                const script = document.createElement('script');
                script.src = src;
                
                script.onload = () => {
                    let attempts = 0;
                    const maxAttempts = 50;
                    
                    const checkFsLightbox = setInterval(() => {
                        attempts++;
                        if (window.FsLightbox) {
                            clearInterval(checkFsLightbox);
                            fsLightboxLoading = false;
                            fsLightboxLoaded = true;
                            resolve();
                        } else if (attempts >= maxAttempts) {
                            clearInterval(checkFsLightbox);
                            if (src !== FSLIGHTBOX_CDN) {
                                // Try CDN if local file fails
                                loadScript(FSLIGHTBOX_CDN);
                            } else {
                                fsLightboxLoading = false;
                                reject(new Error('FsLightbox failed to initialize'));
                            }
                        }
                    }, 50);
                };
                
                script.onerror = () => {
                    if (src !== FSLIGHTBOX_CDN) {
                        // Try CDN if local file fails
                        loadScript(FSLIGHTBOX_CDN);
                    } else {
                        fsLightboxLoading = false;
                        reject(new Error('Failed to load FsLightbox'));
                    }
                };
                
                document.head.appendChild(script);
            };

            loadScript(FSLIGHTBOX_PATH);
        });
    }


    async function openGallery(images, imageDetail = '') {
        try {
            await loadFsLightbox();
            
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
        } catch (error) {
            console.error('Error loading gallery:', error);
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        // Preloading the featured image
        const imagegalleries = @json($galleries);
        if (Object.keys(imagegalleries).length > 0) {
            const preloadFeaturedImage = document.createElement('link');
            preloadFeaturedImage.rel = 'preload';
            preloadFeaturedImage.as = 'image';
            preloadFeaturedImage.href = imagegalleries[0].image;
            document.head.appendChild(preloadFeaturedImage);
        }

        // Event delegation for image links
        const targets = document.querySelectorAll('.image-link');
        if (targets) {
            targets.forEach((target) => {
                target.addEventListener('click', function () {
                    const images = JSON.parse(target.dataset.images);
                    const imageDetail = target.dataset.imageDetail
                        ? JSON.parse(target.dataset.imageDetail)
                        : null;
                    openGallery(images, imageDetail);
                });
            });
        }

        // Event listener for "Show all photos" button
        const showAllPhotosButtons = document.querySelectorAll('.gallery-btn');
        if (showAllPhotosButtons) {
            showAllPhotosButtons.forEach((showAllPhotosButton) => {
                showAllPhotosButton.addEventListener('click', function () {
                    const images = JSON.parse(showAllPhotosButton.dataset.images);
                    const imageDetail = showAllPhotosButton.dataset.imageDetail
                        ? JSON.parse(showAllPhotosButton.dataset.imageDetail)
                        : null;
                    openGallery(images, imageDetail);
                });
            });
        }

        // Handle Livewire events
        document.addEventListener('livewire:init', () => {
            Livewire.on('slideshowgallery', () => {
                document.getElementById('openGallery').click();
            });
        });
    });
</script>

