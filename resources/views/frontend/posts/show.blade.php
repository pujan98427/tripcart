@extends('layouts.master')
@section('title')
    Posts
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
                <a href=""
                   class="rounded-[30px] px-4 inline-block bg-primary-20 text-[rgb(var(--primary-color-100))] text-sm font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]">{{ $postCategory->title }}</a>
            @endforeach
        </span>
            <h1 class="text-6xl">{{ $post->title }}</h1>
            <div
                class="mt-4 inline-flex items-center gap-3 text-[rgba(var(--base-color-80),1)] [&>*:not(:first-child)]:before-[''] [&>*:not(:first-child)]:before:w-1.5 [&>*:not(:first-child)]:before:h-1.5 [&>*:not(:first-child)]:before:bg-[rgba(var(--base-color-40),1)] [&>*:not(:first-child)]:before:rounded-full [&>*:not(:first-child)]:before:align-middle [&>*:not(:first-child)]:before:inline-block  [&>*:not(:first-child)]:before:mr-2">
                @if ($post->author)
                    <span>
                        Written by: {{ $post->author->first_name . ' '. $post->author->last_name }}
                    </span>
                @endif
                <span>
                    Updated on {{ $post->updated_at->format("M d, Y") }}
                </span>

            </div>
            </span>
        </div>
        <figure class="container-1320 mx-auto mt-10 md:mt-24 text-center">
            @if ($post->featured_image)
                <img
                    src="{{ $post->featured_image }}"
                    class="rounded-[32px] mx-auto" alt="" srcset="">
                {{-- @else
                    <img
                        src="https://img.freepik.com/free-photo/three-woman-tourists-friends-travel-around-khao-sok-national-park-vacation-thailand-sailing-asian-boat-lake-sunny-day-with-amazing-view_343596-1252.jpg?t=st=1715579290~exp=1715582890~hmac=a0054a19eec3356bb0e333d9077743d50b4ec34734963fe4ab52f6b4ba4ff752&w=1380"
                        class="rounded-[32px]" alt="" srcset=""> --}}
            @endif
        </figure>

    </div>
    <div class="w-[min(calc(100%_-_32px),_873px)]  mx-auto mt-8  md:mt-14 editor-content space-y-4">
        <div id="editorjs"></div>
        @foreach($post->blocks as $block)
            @switch($block['type'])
                @case('paragraph')
                    <p>{!! $block['data']['text'] !!}</p>
                    @break
                @case('header')
                    <h{{$block["data"]["level"]}}>{{ $block['data']['text'] }}</h{{$block["data"]["level"]}}>
                    @break
                @case('image')
                    <img src="{{ $block["data"]["file"]["url"] }}" alt="{{ $block["data"]["caption"] }}">
                    @break
                @case('list')
                    @if ($block["data"]["style"] == "ordered")
                        <ol>
                            @foreach($block["data"]["items"] as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ol>
                    @else
                        <ul>
                            @foreach($block["data"]["items"] as $item)
                                <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                    @endif
                    @break
                    Todo add remaining cases likes of images
                @default
                    Do nothing
            @endswitch
        @endforeach
    </div>

@endsection

