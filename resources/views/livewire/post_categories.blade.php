@extends("layouts.master", ["class" => "category"])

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

    .has-featured-image
        :is(
            .title,
            .breadcrumb-icon,
            .description,
            .breadcrumb span a,
            .breadcrumb span
        ) {
        color: rgb(var(--white-color));
    }
    .has-featured-image :is(.breadcrumb span a:hover) {
        color: rgb(var(--primary-color-100));
    }
</style>
@endpush
@section('meta')
    @include('frontend.partials.meta-headers', ['section_title' => ucwords($category->title)])
@endsection

@section("content")
    @livewire("header")

    <div class="">
        <div
            class="header-bg bg-base-10{{ $category->featured_image ? " has-featured-image" : "" }}"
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
                <h1 class="text-tc_6xl title">{{ $category->title }}</h1>
{{--                <p class="mt-4 description">{{ $category->description }}</p>--}}
                <p class="mt-4 description">
                    @include('components.editor-description', ['content' => $category->description])
                </p>
            </div>
        </div>

        <div class="container-1320 mx-auto">
            {{-- Trip Info Section --}}
            <div
                class="grid md:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-[22px] mt-8 md:mt-14"
            >
                @foreach ($posts as $post)
                    <div>
                        <figure class="aspect-[4/3] overflow-hidden">
                            <a
                                href="{{ route("page.show", ["slug" => $post->slug]) }}/"
                                aria-label="link"
                            >
                                @if ($post->featured_image)
                                    <img
                                        loading="lazy"
                                        src="{{ $post->featured_image }}"
                                        width="100%"
                                        class="rounded-t-2xl w-full h-full object-cover"
                                        alt="{{ $post->defaultImage->image->alt_text }}"
                                        srcset=""
                                        width="{{ $post->defaultImage->image->width }}"
                                        height="{{ $post->defaultImage->image->height }}"
                                    />
                                @else
                                    <img
                                        loading="lazy"
                                        src="/images/blocks/blog/blog-0.jpg"
                                        alt="blog fallback image"
                                        width="425"
                                        height="319"
                                        class="rounded-t-2xl fallback-img w-full h-full object-cover"
                                    />
                                @endif
                            </a>
                        </figure>
                        <div
                            class="px-6 pt-4 pb-8 border border-[rgb(var(--base-color-30))] rounded-b-2xl"
                        >
                            <div class="">
                                <span
                                    class="inline-flex items-center flex-wrap gap-2"
                                >
                                    @foreach ($post->postCategories as $postCategory)
                                        @if ($postCategory->parent_id)
                                            <a
                                                href="{{ route("child_category.index", ["parentSlug" => $postCategory->parentPostCategory->slug, "slug" => $postCategory->slug]) }}/"
                                                aria-label="link"
                                                class="rounded-[30px] px-4 min-w-fit inline-block bg-[rgba(var(--primary-color-100),0.2)] text-[rgb(var(--primary-color-100))] text-tc_xs font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]"
                                            >
                                                {{ $postCategory->title }}
                                            </a>
                                        @else
                                            <a
                                                href="{{ route("category.index", ["slug" => $postCategory->slug]) }}/"
                                                aria-label="link"
                                                class="rounded-[30px] px-4 min-w-fit inline-block bg-[rgba(var(--primary-color-100),0.2)] text-[rgb(var(--primary-color-100))] text-tc_xs font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]"
                                            >
                                                {{ $postCategory->title }}
                                            </a>
                                        @endif
                                    @endforeach
                                </span>
                            </div>
                            <h2 class="text-tc_lg mt-4">
                                <a
                                    href="{{ route("page.show", ["slug" => $post->slug]) }}/"
                                    aria-label="link"
                                    class="hover:text-[rgb(var(--primary-color-100))]"
                                >
                                    {{ $post->title }}
                                </a>
                            </h2>
                            <p class="mt-2">
                                @if ($post->short_description)
                                        {!! $post->short_description !!}...
                                @endif
                            </p>
                            <a
                                href="{{ route("page.show", ["slug" => $post->slug]) }}/"
                                aria-label="link"
                                class="mt-3 text-tc_sm inline-flex items-center gap-1 font-semibold text-[rgb(var(--primary-color-100))] hover:text-primary-90 group"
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
                {{ $paginated_posts->onEachSide(1)->links() }}
            </div>
        </div>
    </div>
@endsection
