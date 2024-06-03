@extends("layouts.master", ['class' => 'category'])

<style>
    :root {
        --section-spacing: 40px 0 0 0;
    }

    @media screen and (min-width: 767px) {
        :root {
            --section-spacing: 96px 0 0 0;
        }
    }
    .header-bg {
        background: url(/images/background.png) lightgray 50% / cover no-repeat;
    }
    .has-featured-image :is(.title,.description,.breadcrumb span a){
        color:rgb(var(--white-color))
    }
    .has-featured-image :is(.breadcrumb span a:hover){
        color:rgb(var(--primary-color-100))
    }
</style>

@section("title")
    {{ $category->title }}
@endsection

@section("content")
    @livewire('header', ['navigations' => $navigations])

    <div class="">
        <div
            class="header-bg {{$category->featured_image ? 'has-featured-image' :''}} "
            style="{{ $category->featured_image ? "background-image: linear-gradient(0deg, rgba(0, 0, 0, 0.30) 0%, rgba(0, 0, 0, 0.30) 100%),url( $category->featured_image );  " : "" }}"
        >
            <div class="container-1320 mx-auto pt-6">
                @if ($breadcrumb_settings["enabled"])
                    <livewire:bread-crumb
                        :breadcrumbs="$breadcrumbs"
                        :breadcrumb_settings="$breadcrumb_settings"
                    />
                @endif
            </div>
            <div
                class="w-[min(calc(100%_-_32px),_873px)] mx-auto text-center pt-8 pb-16 md:pt-14 md:pb-24"
            >
                <h1 class="text-6xl title ">{{ $category->title }}</h1>
                <p class="mt-4 description">Welcome to the gateway of unforgettable journeys! Discover a curated selection of meticulously crafted tour packages designed to fulfill every traveler's wanderlust dreams.</p>
            </div>
        </div>

        <div class="container-1320 mx-auto">
            {{-- Trip Info Section --}}
            <div
                class="grid md:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-[22px] mt-8 md:mt-14"
            >
                @foreach ($posts as $post)
                    <div>
                        <figure class='max-h-[284px] overflow-hidden'>
                            @if ($post->featured_image)
                                <a
                                    href="{{ route("page.show", ["account" => $domain, "slug" => $post->slug]) }}/"
                                >
                                    <img
                                        src="{{ $post->featured_image }}"
                                        width="100%"
                                        class="rounded-t-2xl"
                                        alt=""
                                        srcset=""
                                    />
                                </a>
                            @else
                                <div
                                    class="rounded-t-2xl bg-[rgba(var(--primary-color-20),1)]"
                                    style="aspect-ratio: 13.5 / 9"
                                ></div>
                            @endif
                        </figure>
                        <div
                            class="px-6 pt-4 pb-8 border border-[rgb(var(--base-color-30))] rounded-b-2xl"
                        >
                             <div class="">
                             <span class="inline-flex items-center gap-2">
                             @foreach ($post->postCategories as $postCategory)
                             <a href="{{ route("category.index", ["account"=> $domain, "slug" => $postCategory->slug]) }}/" class="rounded-[30px] px-4 inline-block bg-primary-20 text-[rgb(var(--primary-color-100))] text-sm font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]">{{ $postCategory->title }}</a>
                             @endforeach
                             </span>
                             </div>
                            <h3 class="text-xl mt-4">
                                <a
                                    href="{{ route("page.show", ["account" => $domain, "slug" => $post->slug]) }}/"
                                    class="hover:text-[rgb(var(--primary-color-100))]"
                                >
                                    {{ $post->title }}
                                </a>
                            </h3>
                            <p class="mt-2 text-lg">
                                @if ($post->short_description)
                                    {!! $post->short_description !!}...
                                @endif
                            </p>
                            <a
                                href="{{ route("page.show", ["account" => $domain, "slug" => $post->slug]) }}/"
                                class="mt-3 inline-flex items-center gap-1 font-semibold text-[rgb(var(--primary-color-100))] hover:text-primary-90 group"
                            >
                                Read more
                                <span
                                    class="inline-block transition-all ease-in-out ml-0 group-hover:ml-1"
                                >
                                    <svg
                                        width="14"
                                        height="10"
                                        viewBox="0 0 14 10"
                                        fill="none"
                                        xmlns="http://www.w3.org/2000/svg"
                                    >
                                        <path
                                            d="M1.66732 5.06641H12.334M12.334 5.06641L8.33399 9.06641M12.334 5.06641L8.33399 1.06641"
                                            stroke="#2A85FF"
                                            stroke-width="1.67"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                        />
                                    </svg>
                                </span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8">
                {{-- {{ $paginated_posts->onEachSide(1)->links('livewire.pagination') }} --}}
                {{ $paginated_posts->onEachSide(1)->links() }}
            </div>
        </div>
    </div>
@endsection
