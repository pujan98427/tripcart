<div class="trip-map overflow-hidden">
    <h2 class="text-4xl title">{{ $map["title"] }}</h2>
    <div class="mt-8 trip--map__container content">
        @if ($map["map_type"] === "iframe")
            {!! $map["iframe"] !!}
        @else
            @if ($map["map_image"])
                <img
                    loading="lazy"
                    src="{{ $map["map_image"] }}"
                    alt="{{ $map["title"] }}"
                    title="{{ $map["title"] }}"
                />
            @endif
        @endif
    </div>
</div>
