@extends("layouts.master", ['class' => 'pages'])
@section("title")
    Page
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
    .header-bg {
        background: url(/images/background.png) lightgray 50% / cover no-repeat;
    }
    .ce-block__content {
        position: relative;
        max-width: none;
        margin: 0 auto;
        -webkit-transition: background-color 0.15s ease;
        transition: background-color 0.15s ease;
    }
    .has-featured-image :is(.title,.breadcrumb span a){
        color:rgb(var(--white-color))
    }
    .has-featured-image :is(.breadcrumb span a:hover){
        color:rgb(var(--primary-color-100))
    }
</style>
@section("content")
    <div class="shadow-11">
        @livewire('header', ['navigations' => $navigations])
    </div>
    <div
        class="header-bg {{$page->featured_image ? 'has-featured-image' :''}} "
        
    style="{{ $page->featured_image ? "background-image: linear-gradient(0deg, rgba(0, 0, 0, 0.30) 0%, rgba(0, 0, 0, 0.30) 100%),url( $page->featured_image );  " : "" }}
"
{{--        style="{{ $page->featured_image ? "background-image: linear-gradient(0deg, rgba(0, 0, 0, 0.30) 0%, rgba(0, 0, 0, 0.30) 100%)),url('$page->featured_image');" :''  }}"--}}
    >
        <div class="container-1320 mx-auto pt-6">
            @if ($breadcrumb_settings["enabled"])
                <livewire:bread-crumb
                    :breadcrumbs="$breadcrumbs"
                    :breadcrumb_settings="$breadcrumb_settings"
                />
            @endif
        </div>
        <div class="w-[min(calc(100%_-_32px),_873px)] mx-auto pt-5 pb-16">
            <h1 class="text-6xl text-center title">{{ $page->title }}</h1>
        </div>
    </div>

    {{--
        <div class=" ">
        <div class="container-1320 mx-auto pt-6">
        @if ($breadcrumb_settings["enabled"])
        <livewire:bread-crumb
        :breadcrumbs="$breadcrumbs"
        :breadcrumb_settings="$breadcrumb_settings"
        />
        @endif
        </div>
    --}}
    {{--
        <div class=" w-[min(calc(100%_-_32px),_873px)]  mx-auto pt-8  md:pt-20  text-center">

        <h1 class="text-6xl">{{ $page->title }}</h1>
        <div
        class="mt-4 inline-flex items-center gap-3 text-[rgba(var(--base-color-80),1)] [&>*:not(:first-child)]:before-[''] [&>*:not(:first-child)]:before:w-1.5 [&>*:not(:first-child)]:before:h-1.5 [&>*:not(:first-child)]:before:bg-[rgba(var(--base-color-40),1)] [&>*:not(:first-child)]:before:rounded-full [&>*:not(:first-child)]:before:align-middle [&>*:not(:first-child)]:before:inline-block  [&>*:not(:first-child)]:before:mr-2">
        @if ($page->author)
        <span>
        Written by: {{ $page->author->first_name . ' '. $page->author->last_name }}
        </span>
        @endif
        <span>
        Updated on {{ $page->updated_at->format("M d, Y") }}
        </span>

        </div>
        </span>
        </div>
    --}}
    {{--
        <figure class="container-1320 mx-auto mt-10 md:mt-24 text-center">
        @if ($page->featured_image)
        <img
        src="{{ $page->featured_image }}"
        class="rounded-[32px] mx-auto"
        alt=""
        srcset=""
        />
        @endif
        </figure>

        </div>
    --}}
    <div
        class="w-[min(calc(100%_-_32px),_873px)] mx-auto mt-8 md:mt-16 editor-content text-lg"
    >
        {{-- @include('frontend.partials.editor_content', ['editorData' => $page->blocks]) --}}
        <div id="editorjs"></div>
        <textarea type="hidden" id="blocks" name="blocks" hidden>
{{ old("blocks", $page->description ?? "") }}</textarea
        >

        {{-- <editor-js-read-only :editor-data="{{ json_encode($page->blocks) }}"></editor-js-read-only> --}}
    </div>
@endsection

@vite("resources/js/editor.js")
