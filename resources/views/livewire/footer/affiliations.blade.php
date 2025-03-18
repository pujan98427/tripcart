<div>
    @if ($affiliations)
        <div class="flex items-center flex-wrap gap-4 affiliations">
            @foreach ($affiliations as $affiliation)
                @if ($affiliation[0]->value)
                    <figure class="{{ $imageSize }}">
                        <a
                            class="inline-block"
                            href="{{ $affiliation[2]->value ? $affiliation[2]->value : "#" }}"
                            target="_blank"
                            aria-label="{{ $affiliation[1]->value }}"
                        >
                            <img
                                loading="lazy"
                                src="{{ $affiliation[0]->value ? $affiliation[0]->value->path : null }}"
                                alt="{{ $affiliation[1]->value }}"
                                width="{{ property_exists($affiliation[0]->value,'width')? $affiliation[0]->value->width : '188' }}"
                                height="{{ property_exists($affiliation[0]->value,'height')? $affiliation[0]->value->height : '27' }}"
                                title="{{ $affiliation[1]->value }}"
                                crossOrigin ="anonymous"
                            />
                        </a>
                    </figure>
                @endif
            @endforeach
        </div>
    @endif
</div>
