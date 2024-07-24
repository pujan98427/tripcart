@extends('layouts.master', ['class' => 'single-post'])
@section('meta')
    @include('frontend.partials.meta-headers', ['section_title' => 'Posts'])
@endsection
<style>
    :root {
        --section-spacing: 40px 0 0 0;
    }

    @media screen and (min-width: 767px) {
        :root {
            --section-spacing: 96px 0 0 0;
        }
    }

    .ce-block__content {
        position: relative;
        max-width: none;
        margin: 0 auto;
        -webkit-transition: background-color .15s ease;
        transition: background-color .15s ease;
    }

    .editorjs {
        width: 60%;
        margin-left: 20%;
        border: 2px solid #f1f3f5;
        box-sizing: border-box;
    }
</style>
@section('content')
    <div class="shadow-11">
        @livewire('header', ['navigations' => $navigations])
    </div>

    <div class="page-banner ">
        <div class="container-1320 mx-auto pt-6">
            @if ($breadcrumb_settings['enabled'])
                <livewire:bread-crumb :breadcrumbs="$breadcrumbs" :breadcrumb_settings="$breadcrumb_settings" />
            @endif

        </div>
        <div class=" w-[min(calc(100%_-_32px),_873px)]  mx-auto pt-8  md:pt-20  text-center">
        <span class="flex items-center flex-wrap justify-center gap-2 mb-2 category-list">
            @foreach ($post->postCategories as $postCategory)
                <a href="{{ route("category.index", ["slug" => $postCategory->slug]) }}/"
                   class="rounded-[30px] px-4 min-w-fit inline-block bg-[rgba(var(--primary-color-100),0.2)] text-[rgb(var(--primary-color-100))] text-sm
                font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]">{{
                $postCategory->title }}</a>
            @endforeach
        </span>
            <h1 class="text-48 title ">{{ $post->title }}</h1>
            
        
            <div
                class="mt-4 inline-flex items-center flex-col md:flex-row gap-3 text-[rgba(var(--base-color-80),1)] [&>*:not(:first-child)]:before-[''] [&>*:not(:first-child)]:before:w-1.5 [&>*:not(:first-child)]:before:h-1.5 [&>*:not(:first-child)]:before:bg-[rgba(var(--base-color-80),0.4)] [&>*:not(:first-child)]:before:rounded-full [&>*:not(:first-child)]:before:align-middle [&>*:not(:first-child)]:before:inline-block  [&>*:not(:first-child)]:before:mr-2 post-author">
                @if ($post->author)
                    <span>
                Written by: <a
                            class="author text-[rgba(var(--base-color-80),1)] hover:text-[rgba(var(--primary-color-100),1)]"
                            href="{{ route("author.index", ["username" => $post->author->slug ??
                    $post->author->id]) }}/">{{ $post->author->full_name }}</a>
            </span>
                @endif
                <span>
                Updated on {{ $post->updated_at->format("M d, Y") }}
            </span>

            </div>
            </span>
        </div>
        @if ($post->featured_image)
            <figure class="container-1320 mx-auto mt-10 md:mt-14 text-center feature-img">

                <img src="{{ $post->featured_image }}" class="rounded-[32px] mx-auto" alt="" srcset="">
                {{-- @else
                <img src="https://img.freepik.com/free-photo/three-woman-tourists-friends-travel-around-khao-sok-national-park-vacation-thailand-sailing-asian-boat-lake-sunny-day-with-amazing-view_343596-1252.jpg?t=st=1715579290~exp=1715582890~hmac=a0054a19eec3356bb0e333d9077743d50b4ec34734963fe4ab52f6b4ba4ff752&w=1380"
                    class="rounded-[32px]" alt="" srcset=""> --}}
            </figure>
        @endif

    </div>
    <div class="w-[min(calc(100%_-_32px),_873px)]  mx-auto mt-8  md:mt-11">
        @if($post->description)
            <div class="editor-content  description">
                <div id="editorjs"></div>
                <textarea type="hidden" id="blocks" class="hidden" name="blocks"
                        hidden>{{ old('blocks', $post->description ?? '') }}</textarea>
            </div>
        @endif

        {{-- pagination --}}
        <div class="mt-8">
            <div class="border-t border-[rgb(var(--base-color-30))] mb-6"></div>
            <div class="flex">
                @if($previous_post)
                    <div class=" flex-1 prev-post">

                        <a href="{{ route("page.show", ["slug" => $previous_post->slug]) }}"
                           class="font-semibold bg-[rgb(var(--base-color-20))] text-sm hover:text-[rgb(var(--white-color))] hover:bg-[rgb(var(--primary-color-100))] shadow-1 rounded-lg py-2 px-3.5 inline-flex items-center gap-2 btn">
                            <x-svgs.ArrowLeftSvg />
                            Previous
                        </a>

                            <a class="font-semibold text-[rgb(var(--base-color-100))] hover:text-[rgb(var(--primary-color-100))] text-xl max-w-[356px] mt-6 block title" href="{{ route("page.show", ["slug" => $previous_post->slug]) }}"
                               class="hover:text-[rgb(var(--primary-color-100))]">
                                {{ $previous_post->title }}
                            </a>

                    </div>
                @endif
                @if($next_post)
                    <div class="text-right flex-1 next-post">
                        <a href="{{ route("page.show", ["slug" => $next_post->slug]) }}"
                           class="font-semibold bg-[rgb(var(--base-color-20))] text-sm hover:text-[rgb(var(--white-color))] hover:bg-[rgb(var(--primary-color-100))] shadow-1 rounded-lg py-2 px-3.5 inline-flex items-center gap-2 ml-auto btn">
                            Next
                            <span class="rotate-180">
                                <x-svgs.ArrowLeftSvg />
                            </span>
                        </a>


                            <a class="font-semibold text-[rgb(var(--base-color-100))] hover:text-[rgb(var(--primary-color-100))] text-xl  max-w-[356px] mt-6 ml-auto block title" href="{{ route("page.show", ["slug" => $next_post->slug]) }}"
                               class="hover:text-[rgb(var(--primary-color-100))]">
                                {{ $next_post->title}}
                            </a>


                    </div>
                @endif
            </div>
        </div>
        {{-- author --}}
        {{-- show author section if bio is available--}}
        @if($post->author && $post->author->bio)
            <div
                class="bg-[rgba(var(--primary-color-100),0.1)] mt-12 rounded-2xl p-6  md:p-12  flex flex-col md:flex-row gap-4 md:items-center md:gap-8 w-full author-detail">
                <figure class='overflow-hidden mx-auto avatar'>
                    @if($post->author->avatar)
                        <img  class="rounded-full w-[120px] h-[120px]  object-center  border-5 border-[rgb(var(--white-color))]  object-cover"
                             src="{{ $post->author->avatar }}" alt="">
                    @else
                        <div class="rounded-full bg-[rgba(var(--primary-color-100),0.2)] w-[120px] h-[120px] object-cover fallback-avatar"></div>
                    @endif
                </figure>
                <div class="flex-1 text-center md:text-left">
                    <h2 class="text-3xl usename"> {{ $post->author->full_name ?? $post->author->username }} </h2>
                    <p class="mt-2 text-lg bio">{{ $post->author->bio }}</p>
                    @if($post->author->facebook_link || $post->author->twitter_link || $post->author->linkedin_link || $post->author->youtube_link || $post->author->instagram_link )
                    <div
                        class="flex items-center justify-center md:justify-start gap-2 mt-6 socials"
                    >
                        @if ($post->author->facebook_link )
                            <a
                                target="_blank"
                                href="{{ $post->author->facebook_link }}"
                                class="w-11 h-11 rounded-full border flex items-center justify-center border-[rgb(var(--base-color-30))]  hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] hover:border-[rgb(var(--primary-color-100))] facebook"
                            >
                                <x-svgs.FacebookSvg />
                            </a>
                        @endif

                        @if ($post->author->twitter_link)
                            <a
                                target="_blank"
                                href="{{ $post->author->twitter_link }}"
                                class="w-11 h-11 rounded-full border flex items-center justify-center border-[rgb(var(--base-color-30))]  hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] hover:border-[rgb(var(--primary-color-100))] twitter"
                            >
                                <x-svgs.TwitterSvg />
                            </a>
                        @endif

                        @if ($post->author->linkedin_link)
                            <a
                                target="_blank"
                                href="{{ $post->author->linkedin_link }}"
                                class="w-11 h-11 rounded-full border flex items-center justify-center border-[rgb(var(--base-color-30))]  hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] hover:border-[rgb(var(--primary-color-100))] linkedin"
                            >
                                <x-svgs.LinkedInSvg />
                            </a>
                        @endif

                        @if ($post->author->youtube_link)
                            <a
                                target="_blank"
                                href="{{ $post->author->youtube_link }}"
                                class="w-11 h-11 rounded-full border flex items-center justify-center border-[rgb(var(--base-color-30))]  hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] hover:border-[rgb(var(--primary-color-100))] youtube"
                            >
                                <x-svgs.YoutubeSvg />
                            </a>
                        @endif

                        @if ($post->author->instagram_link)
                            <a
                                target="_blank"
                                href="{{ $post->author->instagram_link }}"
                                class="w-11 h-11 rounded-full border flex items-center justify-center border-[rgb(var(--base-color-30))]  hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] hover:border-[rgb(var(--primary-color-100))] instagram"
                            >
                                <x-svgs.InstagramSvg />
                            </a>
                        @endif

                    </div>
                    @endif
                </div>
            </div>
        @endif

    </div>
    @if ($related_posts->count())
        <div class="container-1320 mx-auto mt-10 md:mt-24 related-posts">
            {{-- related posts --}}
            <h2 class="text-center text-6xl mb-10 md:mb-16 title">Related Posts</h2>
            <div
                class="flex justify-center flex-wrap gap-5 md:gap-[22px] posts"
            >
                @foreach ($related_posts as $post)
                    <div class="md:max-w-[420px] w-full ">
                        <figure class="max-h-[284px] overflow-hidden post-thumbnail">
                            <a
                                href="{{ route("page.show", ["slug" => $post->slug]) }}/"
                            >
                                @if ($post->featured_image)
                                    <img
                                        src="{{ $post->featured_image }}"
                                        width="100%"
                                        class="rounded-t-2xl"
                                        alt=""
                                        srcset=""
                                    />
                                @else
                                <img 
                                src="/images/blocks/blog/blog-2.jpg"
                                alt="blog fallback image"
                                class="rounded-t-2xl fallback-img "
                            />
                                @endif
                            </a>
                        </figure>
                        <div
                            class="p-6  border border-[rgb(var(--base-color-30))] rounded-b-2xl"
                        >
                            <div class="">
                            <span class="inline-flex items-center flex-wrap gap-2 post-category-list">
                                 @foreach ($post->postCategories as $postCategory)
                                    <a href="{{ route("category.index", ["slug" => $postCategory->slug]) }}/"
                                       class="rounded-[30px] px-4 inline-block bg-[rgba(var(--primary-color-100),0.2)] text-[rgb(var(--primary-color-100))] text-sm font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]">{{ $postCategory->title }}</a>
                                @endforeach
                            </span>
                            </div>
                            <h3 class="text-xl mt-4 break-words post-title">
                                <a
                                    href="{{ route("page.show", ["slug" => $post->slug])}}/"
                                    class="hover:text-[rgb(var(--primary-color-100))]"
                                >
                                    {{ $post->title }}
                                </a>
                            </h3>

                            <a
                                href="{{ route("page.show", ["slug" => $post->slug]) }}/"
                                class="mt-3 inline-flex items-center gap-1 font-semibold text-[rgb(var(--primary-color-100))] hover:text-primary-90 group post-btn"
                            >
                                Read more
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
        </div>
    @endif

@endsection
@if($seo->is_post_schema_enabled)
    @php
         $type = issetVal($seoMataHeaders["type"] ?? "");
         $title = issetVal($seoMataHeaders["title"] ?? "");
         $description = issetVal($seoMataHeaders["description"] ?? "");
         $canonical_url = issetVal($seoMataHeaders["canonical_url"] ?? url()->current());
    @endphp
    @push('scripts')
        <script type="application/ld+json">
            {
                "@context": "http://schema.org",
                "@type": "{{ $type }}",
        "name": "{{ $title }}",
        "url": "{{ $canonical_url }}",
        "description": "{{ $description }}",
        "provider": {
            "@type": "Organization",
            "name": "{{ $title }}"
        }
    }
        </script>
    @endpush
@endif
@vite('resources/js/editor.js')
