@extends('layouts.master', ['class' => 'posts'])

@push("styles")
    <style>
        :root {
            --section-spacing: 40px 0 0 0;
        }

        @media screen and (min-width: 767px) {
            :root {
                --section-spacing: 96px 0 0 0;
            }
        }
    </style>
@endpush
@section("meta")
    @include("frontend.partials.meta-headers", ["section_title" => "Blog"])
@endsection

@section("content")
    @livewire("header")

    <div class="">
        <div class="header-bg bg-base-10">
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
                <h1 class="text-tc_6xl text-center">{{ issetVal(isset($seoMataHeaders["title"]) && $seoMataHeaders["title"] ? $seoMataHeaders["title"]: "Blog") }}</h1>
            </div>
        </div>
        <div class=" ">
            <div class="container-1320 mx-auto">
                {{-- Trip Info Section --}}
                <div
                    class="grid md:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-[22px] mt-8 md:mt-14"
                >
                    @foreach ($posts as $index => $post)
                        <div>
                            <figure class="aspect-[4/3] overflow-hidden">
                                <a
                                    href="{{ route("page.show", ["slug" => $post->slug]) }}/"
                                    aria-label="link"
                                >
                                    @if ($post->featured_image)
                                        @if((\Agent::isMobile() && $index > 0) || (\Agent::isDesktop() && $index > 2))
                                            <img
                                                loading="lazy"
                                                src="{{ $post && $post->galleries && count($post->galleries) > 0 && $post->galleries->first() && $post->galleries->first()->mobile_thumbnail ? asset($post->galleries->first()->mobile_thumbnail) : $post->featured_image }}"
                                                width="100%"
                                                class="rounded-t-2xl w-full h-full object-cover"
                                                alt="{{ $post->defaultImage->image->alt_text }}"
                                                width="425"
                                                height="319"
                                            />
                                        @else
                                            <img
                                                src="{{ $post && $post->galleries && count($post->galleries) > 0 && $post->galleries->first() && $post->galleries->first()->mobile_thumbnail ? asset($post->galleries->first()->mobile_thumbnail) : $post->featured_image }}"
                                                width="100%"
                                                class="rounded-t-2xl w-full h-full object-cover"
                                                alt="{{ $post->defaultImage->image->alt_text }}"
                                                width="425"
                                                height="319"
                                            />
                                        @endif
                                    @else
                                        @if((\Agent::isMobile() && $index > 0) || (\Agent::isDesktop() && $index > 2))
                                            <img
                                                loading="lazy"
                                                src="/images/blocks/blog/blog-2.jpg"
                                                alt="blog fallback image"
                                                class="rounded-t-2xl w-full h-full fallback-img"
                                                width="425"
                                                height="319"
                                            />
                                        @else
                                            <img
                                                src="/images/blocks/blog/blog-2.jpg"
                                                alt="blog fallback image"
                                                class="rounded-t-2xl w-full h-full fallback-img"
                                                width="425"
                                                height="319"
                                            />
                                        @endif
                                    @endif
                                </a>
                            </figure>
                            <div
                                class="px-6 pt-4 pb-8 border border-[rgb(var(--base-color-30))] rounded-b-2xl"
                            >
                                <div class="flex items-center flex-wrap gap-2">
                                    @foreach ($post->postCategories as $postCategory)
                                        @if ($postCategory->parent_id)
                                            <a
                                                href="{{ route("child_category.index", ["parentSlug" => $postCategory->parentPostCategory->slug, "slug" => $postCategory->slug]) }}/"
                                                class="rounded-[30px] min-w-fit px-4 inline-block bg-[rgba(var(--primary-color-100),0.2)] text-[rgb(var(--primary-color-100))] text-tc_xs font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]"
                                                aria-label="link"
                                            >
                                                {{ $postCategory->title }}
                                            </a>
                                        @else
                                            <a
                                                href="{{ route("category.index", ["slug" => $postCategory->slug]) }}/"
                                                class="rounded-[30px] min-w-fit px-4 inline-block bg-[rgba(var(--primary-color-100),0.2)] text-[rgb(var(--primary-color-100))] text-tc_xs font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]"
                                                aria-label="link"
                                            >
                                                {{ $postCategory->title }}
                                            </a>
                                        @endif
                                    @endforeach
                                </div>
                                <h2 class="text-tc_lg mt-4">
                                    <a
                                        href="{{ route("page.show", ["slug" => $post->slug]) }}/"
                                        class="hover:text-[rgb(var(--primary-color-100))]"
                                        aria-label="link"
                                    >
                                        {{ $post->title }}
                                    </a>
                                </h2>
                                @if ($post->short_description)
                                    <p class="mt-2">
                                        {!! $post->short_description !!}...
                                    </p>
                                @endif

                                <a
                                    href="{{ route("page.show", ["slug" => $post->slug]) }}/"
                                    class="mt-3 text-tc_sm inline-flex items-center gap-1 font-semibold text-[rgb(var(--primary-color-100))] hover:text-[rgba(var(--primary-color-100),0.9)] group"
                                    aria-label="link"
                                >
                                    {{ $translations["Read More"] }}
                                    <span
                                        class="inline-block transition-all ease-in-out ml-0 group-hover:ml-1"
                                    >
                                        <x-svgs.ArrowRightSvg />
                                    </span>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{-- {{ $paginated_posts->onEachSide(1)->links('livewire.pagination') }} --}}
                    {{ $paginated_posts->withPath(request()->url())->onEachSide(1)->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
