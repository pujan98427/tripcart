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
    class="mt-10 md:mt-24 blog-section blog-one"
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
                    class="mt-2 md:mt-4 text-center lg:text-tc_lg textarea-content font-medium text-[rgb(var(--base-color-60))] section-description max-w-[870px] mx-auto {{ $animation == 'none' ? '' : $animation . '-animation' }} {{ $animation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}"
                    @if ($animation != 'none') style="--animation-delay: {{ $animationDelay*1 }}ms;" @endif
                >
                    {!! nl2br(e($layout_settings[1]->value)) !!}
                </p>
            @endif
        </div>
    @endif

    <div
        class="container-1320 mx-auto grid md:grid-cols-2 gap-5 md:gap-8 lg:gap-14 mt-8 md:mt-14"
    >
        @if ($posts->count() > 0)
            <div class=" {{ $animation == 'none' ? '' : $animation . '-animation' }} {{ $animation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}"
                @if ($animation != 'none') style="--animation-delay: {{ $animationDelay*2 }}ms;" @endif
            >
                <div class=" ">
                    <figure class="relative blog-thumbnail">
                        <a
                            href="{{ route("page.show", ["slug" => $posts->first()->slug]) }}/"
                            aria-label="link"
                        >
                            @if ($posts->first()->featured_image)
                                <img
                                    loading="lazy"
                                    src="{{ $posts->first()->featured_image }}"
                                    class="rounded-2xl max-h-[411px] w-full object-cover"
                                    width="{{$posts->first()->galleries->first()->width}}"
                                    alt="{{ $posts->first()->title }}"
                                    height="{{$posts->first()->galleries->first()->height}}"
                                />
                            @else
                                <img
                                    loading="lazy"
                                    src="{{ "/images/blocks/blog/blog-l-3.jpg" }}"
                                    alt="blog fallback image"
                                    class="rounded-2xl fallback-img"
                                    width="632"
                                    height="421"
                                />
                            @endif
                        </a>
                        <div class="absolute top-6 left-6">
                            <div
                                class="flex items-center flex-wrap gap-2 category-list"
                            >
                                @foreach ($posts->first()->postCategories as $category)
                                    <a
                                        href="{{ route("category.index", ["slug" => $category->slug]) }}/"
                                        aria-label="link"
                                        class="rounded-[30px] px-4 inline-block bg-[rgba(var(--white-color),0.8)] text-[rgb(var(--text-color-100))] text-tc_xs font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]"
                                    >
                                        {{ $category->title }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </figure>
                    <div class="pt-6 px-6">
                        <h3 class="text-tc_4xl">
                            <a
                                href="{{ route("page.show", ["slug" => $posts->first()->slug]) }}/"
                                aria-label="link"
                                class="hover:text-[rgb(var(--primary-color-100))]"
                            >
                                {{ $posts->first()->title }}
                            </a>
                        </h3>
                        @if ($posts->first()->short_description)
                            <p class="mt-2">
                                {{ $posts->first()->short_description }}
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        @endif

        <div class="space-y-6 sm:space-y-8">
            @foreach ($posts as $index => $post)
                @if ($index !== 0)
                    <div class="flex items-center {{ $cardAnimation == 'none' ? '' : $cardAnimation . '-animation' }} {{ $cardAnimation == 'none' ? '' : 'animation-duration-' . $animationSpeed }}"
                        @if ($cardAnimation != 'none') style="--animation-delay: {{ $animationDelay*($loop->index+2) }}ms;" @endif
                    >
                        <figure
                            class="max-w-[135px] md:max-w-[202px] h-[135px] rounded-2xl overflow-hidden w-full"
                        >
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
                                        class="rounded-2xl w-full h-full object-cover"
                                        alt="{{ $post->title }}"
                                        width="{{$post->galleries->first()->width}}"
                                        height="{{$post->galleries->first()->height}}"
                                    />
                                @else
                                    <img
                                        loading="lazy"
                                        src="{{ "/images/blocks/blog/blog-" . strval($index) . ".jpg" }}"
                                        alt="blog fallback image"
                                        class="rounded-2xl"
                                        width="202"
                                        height="133"
                                    />
                                @endif
                            </a>
                        </figure>
                        <div class="px-6 flex-1">
                            @if ($post->postCategories->count() > 0)
                                <div class="inline-flex items-center gap-6">
                                    <div
                                        class="flex items-center flex-wrap gap-2 category-list"
                                    >
                                        @foreach ($post->postCategories as $category)
                                            <a
                                                href="{{ route("category.index", ["slug" => $category->slug]) }}/"
                                                aria-label="link"
                                                class="rounded-[30px] px-4 inline-block bg-[rgba(var(--primary-color-100),0.2)] text-[rgb(var(--primary-color-100))] text-tc_xs font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]"
                                            >
                                                {{ $category->title }}
                                            </a>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <h2
                                class="text-tc_lg blog-title {{ $post->postCategories->count() > 0 ? "mt-3" : "" }}"
                            >
                                <a
                                    href="{{ route("page.show", ["slug" => $post->slug]) }}/"
                                    aria-label="link"
                                    class="hover:text-[rgb(var(--primary-color-100))]"
                                >
                                    {{ $post->title }}
                                </a>
                            </h2>
                        </div>
                    </div>
                @endif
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
