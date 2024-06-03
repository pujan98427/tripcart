@extends('layouts.master', ['class' => 'single-post'])
@section('title')
    Posts
@endsection
{{--<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@editorjs/editorjs@latest/dist/editor.css">--}}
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

    <div class=" ">
        <div class="container-1320 mx-auto pt-6">
            @if ($breadcrumb_settings['enabled'])
                <livewire:bread-crumb :breadcrumbs="$breadcrumbs" :breadcrumb_settings="$breadcrumb_settings" />
            @endif

        </div>
        <div class=" w-[min(calc(100%_-_32px),_873px)]  mx-auto pt-8  md:pt-20  text-center">
        <span class="inline-flex items-center justify-center gap-2 mb-2">
            @foreach ($post->postCategories as $postCategory)
                <a href="{{ route("category.index", ["account"=> $domain, "slug" => $postCategory->slug]) }}/"
                   class="rounded-[30px] px-4 inline-block bg-primary-20 text-[rgb(var(--primary-color-100))] text-sm
                font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]">{{
                $postCategory->title }}</a>
            @endforeach
        </span>
            <h1 class="text-48">{{ $post->title }}</h1>
            <div
                class="mt-4 inline-flex items-center flex-col md:flex-row gap-3 text-[rgba(var(--base-color-80),1)] [&>*:not(:first-child)]:before-[''] [&>*:not(:first-child)]:before:w-1.5 [&>*:not(:first-child)]:before:h-1.5 [&>*:not(:first-child)]:before:bg-[rgba(var(--base-color-40),1)] [&>*:not(:first-child)]:before:rounded-full [&>*:not(:first-child)]:before:align-middle [&>*:not(:first-child)]:before:inline-block  [&>*:not(:first-child)]:before:mr-2">
                @if ($post->author)
                    <span>
                        Written by: <a
                                    class="author text-[rgba(var(--base-color-80),1)] hover:text-[rgba(var(--primary-color-100),1)]"
                                    href="{{ route("author.index", ["account"=> $domain, "username" => $post->author->username ??
                            $post->author->id]) }}/">{{ $post->author->username ?? ($post->author->first_name . ' '.
                            $post->author->last_name) }}</a>
                    </span>
                @endif
                <span>
                    Updated on {{ $post->updated_at->format("M d, Y") }}
                </span>

            </div>
            </span>
        </div>
        @if ($post->featured_image)
            <figure class="container-1320 mx-auto mt-10 md:mt-14 text-center">

                <img src="{{ $post->featured_image }}" class="rounded-[32px] mx-auto" alt="" srcset="">
                {{-- @else
                <img src="https://img.freepik.com/free-photo/three-woman-tourists-friends-travel-around-khao-sok-national-park-vacation-thailand-sailing-asian-boat-lake-sunny-day-with-amazing-view_343596-1252.jpg?t=st=1715579290~exp=1715582890~hmac=a0054a19eec3356bb0e333d9077743d50b4ec34734963fe4ab52f6b4ba4ff752&w=1380"
                    class="rounded-[32px]" alt="" srcset=""> --}}
            </figure>
        @endif

    </div>
    <div class="w-[min(calc(100%_-_32px),_873px)]  mx-auto mt-8  md:mt-11 ">
        @if($post->description)
            <div class="editor-content text-lg">
                <div id="editorjs"></div>
                <textarea type="hidden" id="blocks" class="hidden" name="blocks"
                        hidden>{{ old('blocks', $post->description ?? '') }}</textarea>
            </div>
        @endif
        {{-- @include('frontend.partials.editor_content', ['editorData' => $post->blocks])--}}
        {{-- <editor-js-read-only :editor-data="{{ json_encode($post->blocks) }}"></editor-js-read-only>--}}
        {{-- pagination --}}
        <div class="mt-8">
            <div class="border-t border-[rgb(var(--base-color-30))] mb-6"></div>
            <div class="flex ">
                @if($previous_post)
                    <div class=" flex-1 ">
                       
                        <a href="{{ route("page.show", ["account" => $domain, "slug" => $previous_post->slug]) }}"
                           class="font-semibold bg-[rgb(var(--base-color-20))] text-sm hover:text-[rgb(var(--white-color))] hover:bg-[rgb(var(--primary-color-100))] shadow-1 rounded-lg py-2 px-3.5 inline-flex items-center gap-2 ">
                            <x-svgs.ArrowLeftSvg />
                            Previous
                        </a>
                      
                            <a class="font-semibold text-[rgb(var(--base-color-100))] text-xl max-w-[356px] mt-6 block" href="{{ route("page.show", ["account" => $domain, "slug" => $previous_post->slug]) }}"
                               class="hover:text-[rgb(var(--primary-color-100))]">
                                {{ $previous_post->title }}
                            </a>
                     
                    </div>
                @endif
                @if($next_post)
                    <div class="text-right flex-1 ">
                        <a href="{{ route("page.show", ["account" => $domain, "slug" => $next_post->slug]) }}"
                           class="font-semibold bg-[rgb(var(--base-color-20))] text-sm hover:text-[rgb(var(--white-color))] hover:bg-[rgb(var(--primary-color-100))] shadow-1 rounded-lg py-2 px-3.5 inline-flex items-center gap-2 ml-auto">
                            Next
                            <span class="rotate-180">
                                <x-svgs.ArrowLeftSvg />
                            </span>
                        </a>
                      
                        
                            <a class="font-semibold text-[rgb(var(--base-color-100))] text-xl  max-w-[356px] mt-6 ml-auto block" href="{{ route("page.show", ["account" => $domain, "slug" => $next_post->slug]) }}"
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
                class="bg-[rgb(var(--primary-color-10))] mt-12 rounded-2xl p-6  md:p-12  flex flex-col md:flex-row gap-4 md:gap-8 w-full">
                <figure class='max-h-[284px] overflow-hidden mx-auto'>
                    @if($post->author->avatar)
                    <a href=""
                    target="_blank"
                    href="{{ $post->author->facebook_link }}">
                        <img class="rounded-full border-5 border-[rgb(var(--white-color))] w-[120px] h-[120px]"
                             src="{{ $post->author->avatar }}" alt="">

                    </a>
                    @else
                        <img class="rounded-full border-5 border-[rgb(var(--white-color))] w-[120px] h-[120px]"
                             src="https://img.freepik.com/free-photo/three-woman-tourists-friends-travel-around-khao-sok-national-park-vacation-thailand-sailing-asian-boat-lake-sunny-day-with-amazing-view_343596-1252.jpg?t=st=1715579290~exp=1715582890~hmac=a0054a19eec3356bb0e333d9077743d50b4ec34734963fe4ab52f6b4ba4ff752&w=1380"
                             alt="">
                    @endif
                </figure>
                <div class="flex-1 text-center md:text-left">
                    <h2 class="text-3xl"> <a href=""
                        target="_blank" class="hover:text-[rgb(var(--primary-color-100))]"
                        href="{{ $post->author->facebook_link }}"> {{ $post->author->username ?? $post->author->firstname }} </a></h2>
                    <p class="mt-2 text-lg">{{ $post->author->bio }}</p>
                    <div
                        class="flex items-center justify-center md:justify-start gap-2 mt-6"
                    >
                        @if ($post->author->facebook_link)
                            <a
                                target="_blank"
                                href="{{ $post->author->facebook_link }}"
                                class="w-11 h-11 rounded-full border flex items-center justify-center border-[rgb(var(--base-color-30))] text-[rgb(var(--base-color-50))] hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] hover:border-[rgb(var(--primary-color-100))]"
                            >
                                <x-svgs.FacebookSvg />
                            </a>
                        @endif

                        @if ($post->author->twitter_link)
                            <a
                                target="_blank"
                                href="{{ $post->author->twitter_link }}"
                                class="w-11 h-11 rounded-full border flex items-center justify-center border-[rgb(var(--base-color-30))] text-[rgb(var(--base-color-50))] hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] hover:border-[rgb(var(--primary-color-100))]"
                            >
                                <x-svgs.TwitterSvg />
                            </a>
                        @endif

                        @if ($post->author->linkedin_link)
                            <a
                                target="_blank"
                                href="{{ $post->author->linkedin_link }}"
                                class="w-11 h-11 rounded-full border flex items-center justify-center border-[rgb(var(--base-color-30))] text-[rgb(var(--base-color-50))] hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] hover:border-[rgb(var(--primary-color-100))]"
                            >
                                <x-svgs.LinkedInSvg />
                            </a>
                        @endif

                        @if ($post->author->youtube_link)
                            <a
                                target="_blank"
                                href="{{ $post->author->youtube_link }}"
                                class="w-11 h-11 rounded-full border flex items-center justify-center border-[rgb(var(--base-color-30))] text-[rgb(var(--base-color-50))] hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] hover:border-[rgb(var(--primary-color-100))]"
                            >
                                <x-svgs.YoutubeSvg />
                            </a>
                        @endif

                        @if ($post->author->instagram_link)
                            <a
                                target="_blank"
                                href="{{ $post->author->instagram_link }}"
                                class="w-11 h-11 rounded-full border flex items-center justify-center border-[rgb(var(--base-color-30))] text-[rgb(var(--base-color-50))] hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] hover:border-[rgb(var(--primary-color-100))]"
                            >
                                <x-svgs.InstagramSvg />
                            </a>
                        @endif

                    </div>
                </div>
            </div>
        @endif

    </div>
    @if ($related_posts->count())
        <div class="container-1320 mx-auto mt-10 md:mt-24">
            {{-- related posts --}}
            <h2 class="text-center text-6xl mb-10 md:mb-16">Related Posts</h2>
            <div
                class="flex justify-center flex-wrap gap-5 md:gap-[22px] "
            >
                @foreach ($related_posts as $post)
                    <div class="md:max-w-[420px] w-full ">
                        <figure>
                            <a
                                target="_blank"
                                href="{{ route("page.show", ["account" => $domain, "slug" => $post->slug]) }}/"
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
                                    <div
                                        class="rounded-t-2xl bg-[rgba(var(--primary-color-20),1)]"
                                        style="aspect-ratio: 13.5 / 9"
                                    ></div>
                                @endif
                            </a>
                        </figure>
                        <div
                            class="p-6  border border-[rgb(var(--base-color-30))] rounded-b-2xl"
                        >
                            <div class="">
                            <span class="inline-flex items-center gap-2">
                                 @foreach ($post->postCategories as $postCategory)
                                    <a href="{{ route("category.index", ["account"=> $domain, "slug" => $postCategory->slug]) }}/"
                                       class="rounded-[30px] px-4 inline-block bg-primary-20 text-[rgb(var(--primary-color-100))] text-sm font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]">{{ $postCategory->title }}</a>
                                @endforeach
                            </span>
                            </div>
                            <h2 class="text-xl mt-4">
                                <a
                                    href="{{ route("page.show", ["account" => $domain, "slug" => $post->slug])}}/"
                                    target="_blank"
                                    class="hover:text-[rgb(var(--primary-color-100))]"
                                >
                                    {{ $post->title }}
                                </a>
                            </h2>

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
        </div>
    @endif

@endsection
@vite('resources/js/editor.js')
