@extends('layouts.master')
@section('title')
    {{ $category->title }}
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
                <livewire:bread-crumb :breadcrumbs="$breadcrumbs" :breadcrumb_settings="$breadcrumb_settings"/>
            @endif

        </div>
        <div class=" w-[min(calc(100%_-_32px),_873px)]  mx-auto pt-8  md:pt-20  text-center">
            <h1 class="text-6xl">{{ $category->title }}</h1>
        </span>
        </div>
        <figure class="container-1320 mx-auto mt-10 md:mt-24">
            @if ($category->featured_image)
                <img
                    src="{{ $category->featured_image }}"
                    class="rounded-[32px]" alt="" srcset="">
{{--            @else--}}
{{--                <img--}}
{{--                    src="https://img.freepik.com/free-photo/three-woman-tourists-friends-travel-around-khao-sok-national-park-vacation-thailand-sailing-asian-boat-lake-sunny-day-with-amazing-view_343596-1252.jpg?t=st=1715579290~exp=1715582890~hmac=a0054a19eec3356bb0e333d9077743d50b4ec34734963fe4ab52f6b4ba4ff752&w=1380"--}}
{{--                    class="rounded-[32px]" alt="" srcset="">--}}
            @endif
        </figure>

    </div>
    <div class="w-[min(calc(100%_-_32px),_873px)]  mx-auto mt-8  md:mt-14 editor-content space-y-4">
        @foreach($category->blocks as $block)
            @switch($block['type'])
                @case('paragraph')
                    <p>{!! $block['data']['text'] !!}</p>
                    @break
                @case('header')
                    <h{{$block["data"]["level"]}}>{{ $block['data']['text'] }}</h{{$block["data"]["level"]}}>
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
                    {{--Todo add remaining cases likes of images --}}
                @default
                    {{-- Do nothing --}}
            @endswitch
        @endforeach
    </div>

@endsection
