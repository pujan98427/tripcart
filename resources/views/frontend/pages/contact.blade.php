@extends("layouts.master", ["class" => "pages"])
{{-- @section('meta') --}}
{{-- @include('frontend.partials.meta-headers', ['section_title' => ucwords($page->title)]) --}}
{{-- @endsection --}}
<style>
    :root {
        --section-spacing: 40px 0 0 0;
    }

    @media screen and (min-width: 767px) {
        :root {
            --section-spacing: 96px 0 0 0;
        }
    }

    @supports (animation-timeline: view()) {
        .editor-content img {
            animation: fade-in2 linear forwards;
            animation-timeline: view();
            animation-range: entry -100px;
        }
    }
    @keyframes fade-in2 {
        from {
            opacity: 0;
            scale: 0.95;
        }
        to {
            opacity: 1;
            scale: 1;
        }
    }
    .has-featured-image
        :is(
            .title,
            .breadcrumb-icon,
            .breadcrumb-icon,
            .breadcrumb span a,
            .breadcrumb span
        ) {
        color: rgb(var(--white-color));
    }
    .has-featured-image :is(.breadcrumb span a:hover) {
        color: rgb(var(--primary-color-100));
    }
</style>
@section("content")
    <div class="shadow-11">
        @livewire("header", ["navigations" => $navigations])
    </div>
    <div class="header-bg page-banner bg-base-10">
        <div class="container-1320 mx-auto pt-6">
            @if ($breadcrumb_settings["enabled"])
                <livewire:bread-crumb
                    :breadcrumbs="$breadcrumbs"
                    :breadcrumb_settings="$breadcrumb_settings"
                />
            @endif
        </div>
        <div class="w-[min(calc(100%_-_32px),_873px)] mx-auto pt-5 pb-16">
            <h1 class="text-tc_6xl text-center title">Contact</h1>
        </div>
    </div>

    @if (session("message"))
        <div
            id="toast-body"
            class="fixed right-10 bottom-32 transition-transform duration-300 ease-in-out z-[99999]"
            style="display: block"
        >
            <div
                class="rounded py-4 px-6 font-medium text-tc_xs bg-[#F6FEF9] border border-[#12B76A]"
            >
                <p>{{ session("message") }}</p>
            </div>
        </div>
        <script>
            setTimeout(function () {
                var toastBody = document.getElementById('toast-body');
                if (toastBody) {
                    toastBody.style.display = 'none';
                }
            }, 5000);
        </script>
    @endif

    <div
        class="w-[min(calc(100%_-_32px),_873px)] mx-auto mt-8 md:mt-12 editor-content"
    >
        <div>
            {!! $content !!}
        </div>
    </div>
@endsection

@push("scripts")
    <script src="https://www.google.com/recaptcha/api.js" defer></script>
    <script>
        function onSubmitCustomForm{{ $customFormId }}(token) {
            document.getElementById('CustomForm{{ $customFormId }}').submit();
        }
    </script>
@endpush

@vite("resources/js/editor.js")
