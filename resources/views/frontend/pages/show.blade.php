@extends("layouts.master", ["class" => "pages " . "page-id-" . ($pageable["id"])])
@section("meta")
    @include("frontend.partials.meta-headers", ["section_title" => ucwords($page->title)])
@endsection
@push("styles")
    @vite('resources/js/editor.js')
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
@endpush
{{-- @push("styles") --}}
{{-- <script src="https://www.google.com/recaptcha/api.js" async defer></script> --}}
{{-- @endpush --}}
@section("content")
    <div class="shadow-11">
        @livewire("header")
    </div>
    <div
        class="header-bg page-banner bg-base-10 {{ $page->featured_image ? "has-featured-image" : "" }}"
        style="{{ $page->featured_image ? "background-image: linear-gradient(0deg, rgba(0, 0, 0, 0.30) 0%, rgba(0, 0, 0, 0.30) 100%),url( $page->featured_image );  " : "" }}
"
        {{-- style="{{ $page->featured_image ? "background-image: linear-gradient(0deg, rgba(0, 0, 0, 0.30) 0%, rgba(0, 0, 0, 0.30) 100%)),url('$page->featured_image');" :''  }}" --}}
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
            <h1 class="text-tc_6xl text-center title">{{ $page->title }}</h1>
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
        <div id="editorjs"></div>
        <textarea type="hidden" id="blocks" class="hidden" name="blocks"
                  hidden>{{ $page->description ?? '' }}</textarea>
{{--        pageable section for leads store purpose--}}
        @foreach($customFormIds as $customFormId)
            <input
                type="hidden"
                name="pageable_id"
                form="CustomForm{{$customFormId}}"
                value="{{ $pageable["id"] }}"
            />
            <input
                type="hidden"
                name="pageable_type"
                form="CustomForm{{$customFormId}}"
                value="{{ $pageable["type"] }}"
            />
        @endforeach

    </div>
@endsection

@push("scripts")
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    let page = 2;
    let hasMorePages = true;
    let isLoading = false;
    function loadMoreReviews() {
        if (!hasMorePages || isLoading) {
            return;
        }
        isLoading = true;
        const url = `{{ secureURL(route('reviews.loadmore')) }}`;
        let loadMoreBtn = document.getElementById("load-more-btn");
        let reviewsContainer = document.getElementById("reviews-container");
        reviewsContainer.classList.add("animate-pulse");
        loadMoreBtn.textContent = "Loading...";
        loadMoreBtn.disabled = true;
        axios.get(url, {
                params: {
                    type: loadMoreBtn.getAttribute("data-selected-review"),
                    page: page
                }
            })
            .then(response => {
                if (response.data.html) {
                    reviewsContainer.insertAdjacentHTML('beforeend', response.data.html);
                }
                hasMorePages = response.data.has_more_pages;
                if (!hasMorePages) {
                    loadMoreBtn.style.display = "none";
                }
                if (hasMorePages && response.data.next_page) {
                    page = response.data.next_page;
                }
            })
            .catch(error => {
                console.error("Error loading reviews:", error);
            }).finally(() => {
                reviewsContainer.classList.remove("animate-pulse");
                loadMoreBtn.textContent = "Load More...";
                loadMoreBtn.disabled = false;
                isLoading = false;
            });
    }
</script>
    <script>
        // Add recaptcha script loader
        function loadRecaptcha() {
            if (typeof grecaptcha === 'undefined') {
                const script = document.createElement('script');
                script.src = 'https://www.google.com/recaptcha/api.js';
                script.async = true;
                script.defer = true;
                script.onerror = function() {
                    console.error('reCAPTCHA failed to load. Retrying...');
                    setTimeout(loadRecaptcha, 1000); // Retry after 1 second
                };
                document.head.appendChild(script);
            }
        }

        // Initialize recaptcha and other scripts
        document.addEventListener('DOMContentLoaded', () => {
            loadRecaptcha();
            reInitializeEditor();
        });

        @foreach($customFormIds as $customFormId)
            function onSubmitCustomForm{{ $customFormId }}(token) {
                document.getElementById("CustomForm{{ $customFormId }}").submit();
            }
        @endforeach
        // Call the initializeEditor function
        document.addEventListener('DOMContentLoaded', () => {
            window.reInitializeEditor().then(() => {
                // Load reCAPTCHA script with explicit rendering
                let script = document.createElement('script');
                script.src = 'https://www.google.com/recaptcha/api.js?onload=onRecaptchaLoadCallback&render=explicit';
                script.defer = true;
                document.body.appendChild(script);
            });
        });

        // Callback function to render reCAPTCHA instances dynamically
        function onRecaptchaLoadCallback() {
            if (typeof grecaptcha !== 'undefined') {
                // Find all elements with the .g-recaptcha class
                document.querySelectorAll('.g-recaptcha').forEach((element) => {
                    const sitekey = element.getAttribute('data-sitekey');
                    const formId = element.getAttribute('data-form-id');

                    // Render reCAPTCHA only if it hasn't been rendered on this element yet
                    if (element && sitekey && !element.getAttribute('data-rendered')) {
                        grecaptcha.render(element, {
                            'sitekey': sitekey
                        });

                        // Mark the element as rendered to avoid duplicate renders
                        element.setAttribute('data-rendered', 'true');
                    }
                });
            } else {
                console.log("grecaptcha is not defined");
            }
        }
    </script>
@endpush


