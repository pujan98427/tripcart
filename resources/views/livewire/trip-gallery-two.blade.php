<div>
    <div class="relative trip-gallery container-1320 mx-auto trip-gallery-two md:mt-2">
        <div
            class="md:grid md:grid-cols-12 gap-2 first:row-span-2   [&>*:not(:first-child)]:col-span-4 max-[767px]:[&>*:not(:first-child)]:hidden max-[767px]:before:content-[''] max-[767px]:before:bg-[rgb(var(--white-color))] max-[767px]:before:top-[calc(100%_-_24px)] max-[767px]:before:left-0 max-[767px]:before:w-full max-[767px]:before:absolute max-[767px]:before:rounded-tl-[32px] max-[767px]:before:h-8 max-[767px]:before:z-[10] max-[767px]:before:rounded-tr-[32px] gallery-images"
        >
            @foreach ($slide_galleries->slice(0, 3) as $index => $gallery)
                <a
                    class="relative image-link group first:row-span-2 first:col-span-8 max-h-[282px] first:max-h-[569px] main-image {{ $index >= 3 ? "hidden" : "" }}"
                    aria-label="link"
                    data-images="{{ json_encode($galleries->pluck("image")->toArray()) }}"
                    data-image-detail="{{ json_encode($gallery) }}"
                >
                    @if ($index > 0 && isset($gallery["thumbnail_image"]))
                        <img
                            @if(\Agent::isMobile()) loading="lazy" @endif
                        class="w-full thumbnail  max-[767px]:max-h-[414px] object-cover cursor-pointer tour-image h-[280px]{{ $index === 1 ? " md:rounded-tr-xl" : "" }} {{ $index === 2 ? " md:rounded-br-xl" : "" }}"
                            src="{{ $gallery["thumbnail_image"] }}"
                            width="{{ $gallery["image_width"] }}"
                            height="{{ $gallery["image_height"] }}"
                            alt="{{ ucwords(str_replace("-", " ", $gallery["image_title"] ?? $gallery["image_caption"])) }}"
                            title="{{ ucwords(str_replace("-", " ", $gallery["image_caption"] ?? $gallery["image_title"])) }}"
                        />
                    @else
                        <img
                            class="w-full thumbnail md:rounded-l-xl max-[767px]:max-h-[414px] object-cover cursor-pointer tour-image h-full"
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
    const FSLIGHTBOX_PATH = "{{ asset('js/fslightbox.js') }}";

    async function loadFsLightbox() {
        // Return if already loaded
        if (window.FsLightbox) {
            return Promise.resolve();
        }
        
        // Return existing promise if already loading
        if (fsLightboxLoading) {
            return new Promise((resolve) => {
                const checkLoaded = setInterval(() => {
                    if (window.FsLightbox) {
                        clearInterval(checkLoaded);
                        resolve();
                    }
                }, 100);
            });
        }

        fsLightboxLoading = true;

        // First check if the file exists
        try {
            const fileCheck = await fetch(FSLIGHTBOX_PATH, { method: 'HEAD' });
            if (!fileCheck.ok) {
                throw new Error(`FsLightbox file not found at ${FSLIGHTBOX_PATH}`);
            }
        } catch (error) {
            fsLightboxLoading = false;
            throw new Error(`Failed to verify FsLightbox file: ${error.message}`);
        }

        return new Promise((resolve, reject) => {
            const script = document.createElement('script');
            script.src = FSLIGHTBOX_PATH;
            
            script.onload = () => {
                let attempts = 0;
                const maxAttempts = 50; // 2.5 seconds maximum wait
                
                const checkFsLightbox = setInterval(() => {
                    attempts++;
                    if (window.FsLightbox) {
                        clearInterval(checkFsLightbox);
                        fsLightboxLoading = false;
                        resolve();
                    } else if (attempts >= maxAttempts) {
                        clearInterval(checkFsLightbox);
                        fsLightboxLoading = false;
                        reject(new Error('FsLightbox failed to initialize after loading'));
                    }
                }, 50);
            };
            
            script.onerror = () => {
                fsLightboxLoading = false;
                reject(new Error(`Failed to load FsLightbox from ${FSLIGHTBOX_PATH}`));
            };
            
            document.head.appendChild(script);
        });
    }

    async function openGallery(images, imageDetail = '') {
        try {
            await loadFsLightbox();
            
            let startIndex = 0;
            let imageSources = Array.isArray(images) ? images : JSON.parse(images);

            if (imageDetail) {
                const imageToFind = typeof imageDetail === 'string' ? 
                    imageDetail : 
                    (typeof imageDetail === 'object' && imageDetail.image ? imageDetail.image : null);
                
                if (imageToFind) {
                    const index = imageSources.indexOf(imageToFind);
                    if (index !== -1) {
                        startIndex = index;
                    }
                }
            }

            if (!imageSources || imageSources.length === 0) {
                throw new Error('No valid images provided');
            }

            const lightbox = new FsLightbox();
            lightbox.props.sources = imageSources;
            lightbox.props.startIndex = startIndex;
            lightbox.open();

        } catch (error) {
            console.error('Error loading gallery:', error);
            // Show user-friendly error message
            const errorMessage = error.message.includes('not found') ? 
                'Gallery viewer not available. Please try again later.' :
                'Failed to load gallery. Please try again.';
            alert(errorMessage);
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        // Preload check for FsLightbox file
        fetch(FSLIGHTBOX_PATH, { method: 'HEAD' })
            .catch(error => console.warn('FsLightbox may not be available:', error));

        // Preloading the featured image
        const imagegalleries = @json($galleries);
        if (Object.keys(imagegalleries).length > 0) {
            const preloadFeaturedImage = document.createElement('link');
            preloadFeaturedImage.rel = 'preload';
            preloadFeaturedImage.as = 'image';
            preloadFeaturedImage.href = imagegalleries[0].image;
            document.head.appendChild(preloadFeaturedImage);
        }

        // Use event delegation for all gallery-related clicks
        document.addEventListener('click', async function(e) {
            const target = e.target.closest('.image-link, .gallery-btn');
            if (!target) return;

            e.preventDefault();
            
            try {
                const originalCursor = target.style.cursor;
                target.style.cursor = 'wait';
                
                const images = target.dataset.images;
                const imageDetail = target.dataset.imageDetail;
                
                if (!images) {
                    throw new Error('No images data found');
                }

                await openGallery(
                    JSON.parse(images),
                    imageDetail ? JSON.parse(imageDetail) : null
                );
                
                target.style.cursor = originalCursor;
            } catch (error) {
                console.error('Error handling click:', error);
                target.style.cursor = '';
            }
        });

        // Handle Livewire events
        document.addEventListener('livewire:init', () => {
            Livewire.on('slideshowgallery', async () => {
                const openGalleryBtn = document.getElementById('openGallery');
                if (openGalleryBtn?.dataset.images) {
                    try {
                        const images = JSON.parse(openGalleryBtn.dataset.images);
                        await openGallery(images);
                    } catch (error) {
                        console.error('Error handling slideshow:', error);
                    }
                }
            });
        });
    });
</script>

