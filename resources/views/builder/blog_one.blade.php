@if ($style_settings && $style_settings[1] && $style_settings[1]->value)
    <style>
        {{ $style_settings[1]->value }}
    </style>
@endif

<div id="userBlockLayout-{{ $componentIndex }}" class="mt-10 md:mt-24">
    <h2 class="text-center text-6xl">
        {{ $layout_settings && $layout_settings[0] && $layout_settings[0]->value ? $layout_settings[0]->value : "Latest Articles" }}
    </h2>
    <p
        class="mt-2 md:mt-4 text-center lg:text-xl font-medium text-[rgb(var(--base-color-60))]"
    >
        {{ $layout_settings && $layout_settings[1] && $layout_settings[1]->value ? $layout_settings[1]->value : "" }}
    </p>
    <div
        class="container-1320 mx-auto grid md:grid-cols-2 gap-5 md:gap-8 lg:gap-14 mt-8 md:mt-14"
    >
        @if ($posts->count() > 0)
            <div class="">
                <div class=" ">
                    <figure class="relative">
                        @if ($posts->first()->featured_image)
                            <img
                                src="{{ $posts->first()->featured_image }}"
                                class="rounded-t-2xl"
                                alt="{{ $posts->first()->title }}"
                            />
                        @else
                            <div
                                class="rounded-2xl bg-[rgba(var(--primary-color-100),0.2)] aspect-video"
                            ></div>
                        @endif
                        <div class="absolute top-6 left-6">
                            <span class="inline-flex items-center gap-2">
                                @foreach ($posts->first()->postCategories as $category)
                                    <a
                                        href="{{ route("category.index", ["slug" => $category->slug]) }}/"
                                        class="rounded-[30px] px-4 inline-block bg-[rgba(var(--white-color),0.8)] text-[rgb(var(--text-color-100))] text-sm font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]"
                                    >
                                        {{ $category->title }}
                                    </a>
                                @endforeach
                            </span>
                        </div>
                    </figure>
                    <div class="pt-6 px-6">
                        <h2 class="text-3xl">
                            <a
                                href="{{ route("page.show", ["slug" => $posts->first()->slug]) }}/"
                                class="hover:text-[rgb(var(--primary-color-100))]"
                            >
                                {{ $posts->first()->title }}
                            </a>
                        </h2>
                        <p class="mt-2 text-lg">
                            {{ $posts->first()->short_description }}
                        </p>
                    </div>
                </div>
            </div>
        @endif

        <div class="space-y-8">
            @foreach ($posts as $index=>$post)
                @if ($index !== 0)
                    <div class="flex items-center">
                        <figure
                            class="max-w-[202px] h-[135px] rounded-2xl overflow-hidden {{ $post->featured_image ? "" : "w-full" }}"
                        >
                            @if ($post->featured_image)
                                <img
                                    src="{{ $post->featured_image }}"
                                    class="rounded-t-2xl"
                                    alt="{{ $post->title }}"
                                />
                            @else
                                <div
                                    class="w-full rounded-2xl bg-[rgba(var(--primary-color-100),0.2)] h-full"
                                ></div>
                            @endif
                        </figure>
                        <div class="px-6 flex-1">
                            <div class="inline-flex items-center gap-6">
                                <span class="inline-flex items-center gap-2">
                                    @foreach ($post->postCategories as $category)
                                        <a
                                            href="{{ route("category.index", ["slug" => $category->slug]) }}/"
                                            class="rounded-[30px] px-4 inline-block bg-[rgba(var(--primary-color-100),0.2)] text-[rgb(var(--primary-color-100))] text-sm font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]"
                                        >
                                            {{ $category->title }}
                                        </a>
                                    @endforeach
                                </span>
                            </div>
                            <h2 class="text-xl mt-3">
                                <a
                                    href="{{ route("page.show", ["slug" => $post->slug]) }}/"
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
    <div class="mt-8 md:mt-14 text-center max-w-[326px] w-full mx-auto">
        <a
            class="inline-block group relative w-full overflow-hidden rounded-lg font-medium transition-all py-3.5 px-6 {{ $style_settings && $style_settings[0] && $style_settings[0]->value && $style_settings[0]->value == "filled" ? "border-2 text-[rgba(var(--button-font-color),1)] bg-[rgba(var(--button-bg-color),1)] border-[rgba(var(--button-border-color),1)] hover:bg-[rgba(var(--button-hover-bg-color),1)] hover:text-[rgba(var(--button-hover-font-color),1)] hover:border-[rgba(var(--button-hover-border-color),1)]" : "border-2 text-[rgba(var(--button-hover-font-color),1)] bg-[rgba(var(--button-hover-bg-color),1)] border-[rgba(var(--button-hover-border-color),1)] hover:bg-[rgba(var(--button-bg-color),1)] hover:text-[rgba(var(--button-font-color),1)] hover:border-[rgba(var(--button-border-color),1)]" }}"
            href="{{ $layout_settings && $layout_settings[5] && $layout_settings[5]->value ? $layout_settings[5]->value : "/$seoPostSlug/" }}"
        >
            {{ $layout_settings && $layout_settings[4] && $layout_settings[4]->value ? $layout_settings[4]->value : "View All Articles" }}
        </a>
    </div>
</div>
