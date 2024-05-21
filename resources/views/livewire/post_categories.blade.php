@extends("layouts.master")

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
</style>

@section("title")
    Archives
@endsection

@section("content")
    @livewire('header', ['navigations' => $navigations])

    <div class="">
        <div
            class="header-bg"
            style="
                background-image: url({{ $categories->first()->featured_image ?? "" }});
                background-blend-mode: overlay;
            "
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
                class="w-[min(calc(100%_-_32px),_873px)] mx-auto pt-8 pb-16 md:pt-14 md:pb-24"
            >
                <h1 class="text-6xl text-center">Archive</h1>
            </div>
        </div>
        <div class="md:mt-4">
            <div class="container-1320 mx-auto">
                {{-- Trip Info Section --}}
                <div
                    class="grid md:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-[22px] mt-8 md:mt-14"
                >
                    @foreach ($categories as $category)
                        <div>
                            <figure>
                                @if ($category->featured_image)
                                    <a
                                        href="{{ route("archive.show", ["account" => $domain, "slug" => $category->slug]) }}"
                                    >
                                        <img
                                            src="{{ $category->featured_image }}"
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
                                {{-- <div class=""> --}}
                                {{-- <span class="inline-flex items-center gap-2"> --}}
                                {{-- @foreach ($category->postCategories as $categoryCategory) --}}
                                {{-- <a href="" class="rounded-[30px] px-4 inline-block bg-primary-20 text-[rgb(var(--primary-color-100))] text-sm font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]">{{ $categoryCategory->title }}</a> --}}
                                {{-- @endforeach --}}
                                {{-- </span> --}}
                                {{-- </div> --}}
                                <h2 class="text-xl mt-4">
                                    <a
                                        href="{{ route("archive.show", ["account" => $domain, "slug" => $category->slug]) }}"
                                        class="hover:text-[rgb(var(--primary-color-100))]"
                                    >
                                        {{ $category->title }}
                                    </a>
                                </h2>
                                <p class="mt-2 text-lg">
                                    @foreach ($category->blocks as $block)
                                        @switch($block["type"])
                                            @case("paragraph")
                                                <p>
                                                    {!! Illuminate\Support\Str::limit($block["data"]["text"], 55) !!}...
                                                </p>

                                                @break
                                                {{-- Add more cases for other block types --}}
                                            @default
                                                {{-- Do nothing --}}
                                        @endswitch
                                        @if ($block["type"] == "paragraph")
                                            @break
                                        @endif
                                    @endforeach
                                </p>
                                <a
                                    href="{{ route("archive.show", ["account" => $domain, "slug" => $category->slug]) }}"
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
                    {{ $paginated_categories->onEachSide(1)->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
