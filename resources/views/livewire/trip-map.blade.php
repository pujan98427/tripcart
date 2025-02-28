<style>
    .map-container {
        iframe {
            width: 100%;
        }
        .youtube-container {
            position: relative;
            width: 100%;
            padding-bottom: 56.25%; /* 16:9 Aspect Ratio */
            background: #000;
        }
        .youtube-container {
            iframe {
                position: absolute;
                inset: 0;
            }
        }

        .youtube-thumbnail {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        .youtube-thumb-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            position: absolute;
            top: 0;
            left: 0;
        }

        .play-button {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 68px;
            height: 48px;
            background-color: rgb(230, 33, 23);
            border-radius: 14px;
            border: none;
            cursor: pointer;
            z-index: 2;
            transition: all 0.2s cubic-bezier(0, 0, 0.2, 1);
        }

        .play-button::before {
            content: '';
            border-style: solid;
            border-width: 11px 0 11px 19px;
            border-color: transparent transparent transparent #fff;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-45%, -50%);
        }

        /* Hover effects */
        .play-button:hover {
            /* YouTube red */
            background-color: rgba(230, 33, 23, 0.8);
        }

        /* Optional: Add overlay on thumbnail hover */
        .youtube-container:hover .youtube-thumbnail::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.1);
        }
    }
</style>
@php
    function getYoutubeVideoId($url)
    {
        // Extract video ID from different YouTube URL formats
        $videoId = "";

        if (preg_match('/youtube\.com\/embed\/([^"?&\\/]+)/', $url, $matches)) {
            $videoId = $matches[1];
        } elseif (preg_match("/youtube\.com\/watch\?v=([^&]+)/", $url, $matches)) {
            $videoId = $matches[1];
        } elseif (preg_match('/youtu\.be\/([^"?&\\/]+)/', $url, $matches)) {
            $videoId = $matches[1];
        }

        return $videoId;
    }

    function getYoutubeThumbnails($videoId)
    {
        return [
            "maxres" => "https://img.youtube.com/vi/{$videoId}/maxresdefault.jpg",
            "high" => "https://img.youtube.com/vi/{$videoId}/hqdefault.jpg",
            "medium" => "https://img.youtube.com/vi/{$videoId}/mqdefault.jpg",
            "standard" => "https://img.youtube.com/vi/{$videoId}/sddefault.jpg",
            "default" => "https://img.youtube.com/vi/{$videoId}/default.jpg",
        ];
    }
@endphp

<div
    class="trip-map overflow-hidden"
    x-data="{
        isVisible: false,
        imageHeight: 400,
        init() {
            const img = new Image()
            img.src = '{{ $map["map_image"] }}'
            img.onload = () => {
                const containerWidth = this.$el.offsetWidth
                const aspectRatio = img.height / img.width
                this.imageHeight = containerWidth * aspectRatio
            }
            const observer = new IntersectionObserver((entries) => {
                if (entries[0].isIntersecting) {
                    this.isVisible = true
                    observer.disconnect()
                }
            })
            observer.observe(this.$el)
        },
    }"
>
    <h2 class="text-4xl title">{{ $map["title"] }}</h2>
    <div class="mt-8 trip--map__container content">
        @if ($map["map_type"] === "iframe")
            <div class="map-container" lazy>
                @if ($map["map_type"] === "iframe")
                    @php
                        // Check if the iframe contains YouTube
                        $isYoutube = str_contains(strtolower($map["iframe"]), "youtube.com");

                        if ($isYoutube) {
                            // Extract YouTube URL from iframe
                            preg_match('/src="([^"]+)"/', $map["iframe"], $matches);
                            $youtubeUrl = $matches[1] ?? "";

                            // Get video ID and thumbnails
                            $videoId = getYoutubeVideoId($youtubeUrl);
                            $thumbnails = getYoutubeThumbnails($videoId);

                            // Use picture element for responsive thumbnails
                            $thumbnail = $thumbnails["maxres"];
                            $fallbackThumbnail = $thumbnails["high"];
                        }
                    @endphp

                    @if ($isYoutube)
                        <div
                            class="youtube-container relative pb-[75%]"
                            data-youtube-url="{{ $youtubeUrl }}"
                        >
                            <picture
                                class="youtube-thumbnail absolute inset-0"
                                onclick="loadYoutubeVideo(this)"
                            >
                                <img
                                    src="{{ $thumbnail }}"
                                    alt="Video thumbnail"
                                    class="youtube-thumb-img"
                                    loading="lazy"
                                />
                            </picture>
                            <button
                                class="play-button"
                                onclick="loadYoutubeVideo(this)"
                                aria-label="Play video"
                            ></button>
                        </div>
                        <script>
                            window.loadYoutubeVideo = function (button) {
                                const container =
                                    button.closest('.youtube-container');
                                const youtubeUrl = container.dataset.youtubeUrl;

                                // Create iframe
                                const iframe = document.createElement('iframe');
                                let videoUrl = youtubeUrl;
                                if (!videoUrl.includes('autoplay=1')) {
                                    videoUrl +=
                                        (videoUrl.includes('?') ? '&' : '?') +
                                        'autoplay=1&mute=1';
                                }
                                iframe.setAttribute('src', videoUrl);
                                iframe.setAttribute('frameborder', '0');
                                iframe.setAttribute(
                                    'allow',
                                    'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture',
                                );
                                iframe.setAttribute('allowfullscreen', '');
                                iframe.style.width = '100%';
                                iframe.style.height = '100%';

                                // Replace thumbnail with iframe
                                container.innerHTML = '';
                                container.appendChild(iframe);
                            };
                        </script>
                    @else
                    <div class="iframe-container" lazy>
                        <div 
                            class="lazy-iframe"
                            data-iframe='@json($map["iframe"])'
                        ></div>
                    </div>

                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const lazyIframes = document.querySelectorAll('.lazy-iframe');
                            
                            const observer = new IntersectionObserver((entries) => {
                                entries.forEach(entry => {
                                    if (entry.isIntersecting) {
                                        try {
                                            // Parse the JSON-encoded iframe HTML
                                            const iframeHTML = JSON.parse(entry.target.dataset.iframe);
                                            entry.target.innerHTML = iframeHTML;
                                            observer.unobserve(entry.target);
                                        } catch (error) {
                                            console.error('Error loading iframe:', error);
                                        }
                                    }
                                });
                            }, {
                                rootMargin: '50px' // Load when within 50px of viewport
                            });
                        
                            lazyIframes.forEach(iframe => observer.observe(iframe));
                        });
                        </script>

                      
                    @endif
                @endif
            </div>
        @else
            @if ($map["map_image"])
                <template x-if="!isVisible">
                    <div
                        class="animate-pulse bg-gray-200 w-full h-[400px]"
                        :style="`height: ${imageHeight}px`"
                    ></div>
                </template>
                <template x-if="isVisible">
                    <img
                        loading="lazy"
                        src="{{ $map["map_image"] }}"
                        alt="{{ $map["title"] }}"
                        title="{{ $map["title"] }}"
                        width="{{ $map["map_image_width"] }}"
                        height="{{ $map["map_image_height"] }}"
                    />
                </template>
            @endif
        @endif
    </div>
</div>
