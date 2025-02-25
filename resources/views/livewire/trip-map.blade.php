<style>
    .map-container {
        iframe {
            width: 100%;
        }
    }
</style>
<div class="trip-map overflow-hidden" x-data="{ 
    isVisible: false,
    imageHeight: 400,
    init() {
      const img = new Image();
        img.src = '{{ $map["map_image"] }}';
        img.onload = () => {
            const containerWidth = this.$el.offsetWidth;
            const aspectRatio = img.height / img.width;
            this.imageHeight = containerWidth * aspectRatio;
        };
        const observer = new IntersectionObserver((entries) => {
            if (entries[0].isIntersecting) {
                this.isVisible = true;
                observer.disconnect();
            }
        });
        observer.observe(this.$el);
    }
}">
    <h2 class="text-4xl title">{{ $map["title"] }}</h2>
    <div class="mt-8 trip--map__container content">
        
        @if ($map["map_type"] === "iframe")
        <div class="map-container" lazy>
            {!! $map["iframe"] !!}
        </div>
            
        @else
            @if ($map["map_image"])
            <template x-if="!isVisible">
                <div class="animate-pulse bg-gray-200 w-full h-[400px] "  :style="`height: ${imageHeight}px`"></div>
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
