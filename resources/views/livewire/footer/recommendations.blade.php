<div>
    @if ($recommendations)
        <div
            class="flex items-center flex-wrap gap-4 recommendations {{ $classes }}"
        >
            @foreach ($recommendations as $recommendation)
                @if ($recommendation && $recommendation[0] && $recommendation[1] && $recommendation[2])
                <figure class="{{ $imageSize }}">
                    <a
                        href="{{ $recommendation[2]->value ? $recommendation[2]->value : "#" }}"
                        target="_blank"
                        aria-label="{{ $recommendation[1]->value }}"
                    >
                        <img
                            loading="lazy"
                            src="{{ $recommendation[0]->value ? $recommendation[0]->value->path : null }}"
                            alt="{{ $recommendation[1]->value }}"
                            width="{{ property_exists($recommendation[0]->value,'width')? $recommendation[0]->value->width : '188' }}"
                            height="{{ property_exists($recommendation[0]->value,'height')? $recommendation[0]->value->height : '40' }}"
                            title="{{ $recommendation[1]->value }}"
                        />
                    </a>
                </figure>
                @endif
            @endforeach
        </div>
    @endif
</div>
