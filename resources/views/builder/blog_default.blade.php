@if ($style_settings && $style_settings[1] && $style_settings[1]->value)
    <style>
        {{ $style_settings[1]->value }}
    </style>
@endif
<div id="userBlockLayout-{{$componentIndex}}" class="mt-10 md:mt-24 ">
    <h2 class=" text-center text-6xl ">
        {{ $layout_settings && $layout_settings[0] && $layout_settings[0]->value?$layout_settings[0]->value:"Travelling With Our Thoughts" }}
    </h2>
    <p class="mt-2 md:mt-4 text-center lg:text-xl font-medium">{{ $layout_settings && $layout_settings[1] && $layout_settings[1]->value?$layout_settings[1]->value:"Recent Articles" }}</p>
    <div class="container-1320 mx-auto grid md:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-[22px] mt-8 md:mt-14">
        @foreach ($posts as $post)
            <div class="">
                <figure>
                    @if ($post->featured_image)
                        <img
                        src="{{ $post->featured_image }}"
                        class="rounded-t-2xl" alt="{{ $post->title }}">
                    @else
                        <div
                            class="rounded-t-lg bg-[rgba(var(--primary-color-20),1)] aspect-video"
                        ></div>
                    @endif
                </figure>
                <div class="px-6 pt-4 pb-8 border border-[rgb(var(--base-color-30))] rounded-b-2xl">
                    <div class=" inline-flex items-center gap-6">
                        <span class="inline-flex items-center gap-2">
                            @foreach ($post->postCategories as $category)
                                <a href="{{ route("category.index", ["slug" => $category->slug]) }}/" class="rounded-[30px] px-4 inline-block bg-primary-20 text-[rgb(var(--primary-color-100))] text-sm font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]">
                                    {{ $category->title }}
                                </a>
                            @endforeach
                        </span>
                    </div>
                    <h2 class="text-3xl mt-4 ">
                        <a href="{{ route("page.show", ["slug" => $post->slug]) }}/" class="hover:text-[rgb(var(--primary-color-100))]">{{ $post->title }}</a>
                    </h2>
                    <p class="mt-2 text-lg">
                        {{ $post->short_description }}
                    </p>
                    <a href="{{ route("page.show", ["slug" => $post->slug]) }}/" class="mt-3 inline-flex items-center gap-1 font-semibold text-[rgb(var(--primary-color-100))] hover:text-primary-90 group">
                        {{
                        $layout_settings &&
                        $layout_settings[3] &&
                        $layout_settings[3]->value
                            ? $layout_settings[3]->value
                            : "Read More"
                        }}
                        <span class="inline-block transition-all ease-in-out ml-0 group-hover:ml-1">
                            <svg width="14" height="10" viewBox="0 0 14 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M1.66732 5.06641H12.334M12.334 5.06641L8.33399 9.06641M12.334 5.06641L8.33399 1.06641" stroke="#2A85FF" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                        </span>
                    </a>
                </div>
            </div>
        @endforeach
    </div>
    <div class="mt-8 md:mt-14 text-center max-w-[326px] w-full mx-auto">
        <a
            class="inline-block group relative w-full overflow-hidden rounded-lg font-medium transition-all py-3.5 px-6
            {{ $style_settings && $style_settings[0] && $style_settings[0]->value && $style_settings[0]->value=='filled'?'border-2 text-[rgba(var(--button-font-color),1)] bg-[rgba(var(--button-bg-color),1)] border-[rgba(var(--button-border-color),1)] hover:bg-[rgba(var(--button-hover-bg-color),1)] hover:text-[rgba(var(--button-hover-font-color),1)] hover:border-[rgba(var(--button-hover-border-color),1)]':'border-2 text-[rgba(var(--button-hover-font-color),1)] bg-[rgba(var(--button-hover-bg-color),1)] border-[rgba(var(--button-hover-border-color),1)] hover:bg-[rgba(var(--button-bg-color),1)] hover:text-[rgba(var(--button-font-color),1)] hover:border-[rgba(var(--button-border-color),1)]' }}"
            href="{{ $layout_settings && $layout_settings[5] && $layout_settings[5]->value?$layout_settings[5]->value:'#' }}"
        >
            {{ $layout_settings && $layout_settings[4] && $layout_settings[4]->value?$layout_settings[4]->value:"View All Articles" }}
        </a
        >
    </div>
</div>
