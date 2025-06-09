@if ($style_settings && $style_settings[5] && $style_settings[5]->value)
    <style>
        {{ $style_settings[5]->value }}
    </style>
@endif
@php
    $animation = $style_settings && $style_settings[1] && $style_settings[1]->value ? $style_settings[1]->value : "none";
    $animationSpeed = $style_settings && $style_settings[2] && $style_settings[2]->value ? $style_settings[2]->value : "slow";
    $animationDelay = $style_settings && $style_settings[3] && $style_settings[3]->value ? floatval($style_settings[3]->value) : 0;
    $cardAnimation = $style_settings && $style_settings[4] && $style_settings[4]->value ? $style_settings[4]->value : "none";
@endphp
<div
    id="userBlockLayout-{{ $componentIndex }}"
    class="mt-10 md:mt-24 blog-section blog-default"
>
    @if (($layout_settings && $layout_settings[0] && $layout_settings[0]->value) || ($layout_settings && $layout_settings[1] && $layout_settings[1]->value))
        <div class="container-1320 mx-auto">
            @if ($layout_settings && $layout_settings[0] && $layout_settings[0]->value)
                <h2
                    class="text-center text-tc_5xl section-title max-w-[870px] mx-auto {{ $animation == 'none' ? '' : $animation . '-animation' }} {{ $animation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}"
                    @if ($animation != 'none') style="--animation-delay: {{ $animationDelay*0 }}ms;" @endif
                    >
                    {{ $layout_settings[0]->value }}
                </h2>
            @endif

            @if ($layout_settings && $layout_settings[1] && $layout_settings[1]->value)
                <p
                    class="mt-2 md:mt-4 text-center textarea-content lg:text-tc_lg font-medium text-[rgb(var(--base-color-60))] section-description max-w-[870px] mx-auto {{ $animation == 'none' ? '' : $animation . '-animation' }} {{ $animation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}"
                    @if ($animation != 'none') style="--animation-delay: {{ $animationDelay*1 }}ms;" @endif
                >
                    {!! nl2br(e($layout_settings[1]->value)) !!}
                </p>
            @endif
        </div>
    @endif

    <div class="container-1320 mx-auto mt-8 md:mt-14">
        <div class="flex flex-wrap justify-center gap-5 md:gap-[22px]">
            @foreach ($posts as $index => $post)
                <div
                    class="sm:max-w-[calc(50%_-_15px)] lg:max-w-[calc(33.33%_-_15px)] {{ $cardAnimation == 'none' ? '' : $cardAnimation . '-animation' }} {{ $cardAnimation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}"
                    @if ($animation != 'none') style="--animation-delay: {{ $animationDelay*($loop->index+2) }}ms;" @endif
                >
                    <figure class="aspect-[4/3] overflow-hidden blog-thumbnail">
                        <a
                            href="{{ route("page.show", ["slug" => $post->slug]) }}/"
                            aria-label="link"
                        >
                            @if ($post->featured_image)
                                <img
                                    loading="lazy"
                                    @if(count($post->galleries) > 0 && $post->galleries->first() && $post->galleries->first()->mobile_thumbnail)
                                        src="{{ $post->galleries->first()->mobile_thumbnail }}"
                                    @else
                                        src="{{ $post->featured_image }}"
                                    @endif
                                    class="rounded-t-2xl object-cover w-full h-full"
                                    alt="{{ $post->defaultImage->image->alt_text }}"
                                    width="{{ $post->defaultImage->image->width }}"
                                    height="{{ $post->defaultImage->image->height }}"
                                />
                            @else
                                <img
                                    loading="lazy"
                                    src="{{ "/images/blocks/blog/blog-" . strval($index) . ".jpg" }}"
                                    alt="blog fallback image"
                                    class="rounded-t-lg fallback-img w-full h-full"
                                    width="402"
                                    height="301"
                                />
                            @endif
                        </a>
                    </figure>
                    <div
                        class="px-6 pt-4 pb-8 border border-[rgb(var(--base-color-30))] rounded-b-2xl"
                    >
                        <div
                            class="flex items-center flex-wrap gap-2 category-list"
                        >
                            @foreach ($post->postCategories as $category)
                                <a
                                    href="{{ route("category.index", ["slug" => $category->slug]) }}/"
                                    class="rounded-[30px] min-w-fit px-4 inline-block bg-[rgba(var(--primary-color-100),0.2)] text-[rgb(var(--primary-color-100))] text-tc_xs font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]"
                                    aria-label="link"
                                >
                                    {{ $category->title }}
                                </a>
                            @endforeach
                        </div>
                        <h3 class="text-tc_lg mt-4 blog-title">
                            <a
                                aria-label="link"
                                href="{{ route("page.show", ["slug" => $post->slug]) }}/"
                                class="hover:text-[rgb(var(--primary-color-100))]"
                            >
                                {{ $post->title }}
                            </a>
                        </h3>
                        <p class="mt-2 blog-description">
                            {{ $post->short_description }}
                        </p>
                        @if ($layout_settings && $layout_settings[3] && $layout_settings[3]->value)
                            <a
                                href="{{ route("page.show", ["slug" => $post->slug]) }}/"
                                class="mt-3 text-tc_sm inline-flex items-center gap-1 font-semibold text-[rgb(var(--primary-color-100))] group blog-btn"
                                aria-label="link"
                            >
                                {{ $layout_settings[3]->value }}
                                <span
                                    class="inline-block transition-all ease-in-out ml-0 group-hover:ml-1 icon"
                                >
                                    <x-svgs.ArrowRightSvg />
                                </span>
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @if ($layout_settings && $layout_settings[4] && $layout_settings[4]->value)
        <div class="mt-8 md:mt-14 text-center max-w-[326px] w-full mx-auto px-4 {{ $animation == 'none' ? '' : $animation . '-animation' }} {{ $animation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}"
            @if ($animation != 'none') style="--animation-delay: {{ $animationDelay }}ms;" @endif
        >
            <x-button
                link="true"
                href='{{ $layout_settings && $layout_settings[5] && $layout_settings[5]->value?$layout_settings[5]->value:"/$seoPostSlug/" }}'
                outline="{{$style_settings && $style_settings[0] && $style_settings[0]->value && $style_settings[0]->value == 'ghost'}}"
                class="inline-block relative w-full overflow-hidden py-3.5 px-6 section-btn"
            >
                {{ $layout_settings[4]->value }}
            </x-button>
        </div>
        @endif
</div>
