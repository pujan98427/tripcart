@extends('layouts.master', ['class' => 'single-post ' . 'post-id-' . ($pageable["id"])])
@section('meta')
    @include('frontend.partials.meta-headers', ['section_title' => ucwords($post->title)])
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
        @supports (animation-timeline: view()){
        .editor-content img{

            animation:fade-in2 linear forwards;
            animation-timeline:view();
            animation-range:entry -100px;
        }
    }
    @keyframes fade-in2{
        from {

        opacity: 0;
        scale: 0.95;
    }
        to{ opacity: 1;  scale:1;}
    }
    </style>
@endpush
@section('content')
    <div class="shadow-11">
        @livewire('header')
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
                <a href="{{ $postCategory->parent_id ?
                    route("child_category.index", ["parentSlug" => $postCategory->parentPostCategory->slug, "slug" => $postCategory->slug]) :
                    route("category.index", ["slug" => $postCategory->slug]) }}/"
                    aria-label="link"
                    class="rounded-[30px] px-4 min-w-fit inline-block bg-[rgba(var(--primary-color-100),0.2)] text-[rgb(var(--primary-color-100))] text-tc_xs
                font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]">{{
                $postCategory->title }}</a>
            @endforeach
        </span>
            <h1 class="text-tc_6xl title ">{{ $post->title }}</h1>


            <div
                class="mt-4 inline-flex text-tc_sm items-center flex-col md:flex-row gap-3 text-[rgba(var(--base-color-80),1)] [&>*:not(:first-child)]:before-[''] [&>*:not(:first-child)]:before:w-1.5 [&>*:not(:first-child)]:before:h-1.5 [&>*:not(:first-child)]:before:bg-[rgba(var(--base-color-80),0.4)] [&>*:not(:first-child)]:before:rounded-full [&>*:not(:first-child)]:before:align-middle [&>*:not(:first-child)]:before:inline-block  [&>*:not(:first-child)]:before:mr-2 post-author">
                @if ($post->author)
                    <span>
                {{ translation('written-by') }}: <a
                            aria-label="link"
                            class="author text-[rgba(var(--base-color-80),1)] hover:text-[rgba(var(--primary-color-100),1)]"
                            href="{{ route("author.index", ["username" => $post->author->slug ??
                    $post->author->id]) }}/">{{ $post->author->full_name }}</a>
            </span>
                @endif
                <span>
                {{ translation('published-on') }} {{ \Carbon\Carbon::parse($post->published_on)->format("M d, Y") }}
            </span>

            </div>
            </span>
        </div>
        @if ($post->featured_image)
            <figure class="container-1320 mx-auto mt-10 md:mt-14 text-center feature-img">
                <img src="{{ $post->featured_image }}" class="rounded-[32px] mx-auto" alt="{{$post->defaultImage->image->alt_text }}" srcset=""
                width="{{$post->defaultImage->image->width }}" height="{{$post->defaultImage->image->height }}"

                >
                {{-- @else
                <img src="https://img.freepik.com/free-photo/three-woman-tourists-friends-travel-around-khao-sok-national-park-vacation-thailand-sailing-asian-boat-lake-sunny-day-with-amazing-view_343596-1252.jpg?t=st=1715579290~exp=1715582890~hmac=a0054a19eec3356bb0e333d9077743d50b4ec34734963fe4ab52f6b4ba4ff752&w=1380"
                    class="rounded-[32px]" alt="" srcset=""> --}}
            </figure>
        @endif

    </div>
    <div class="w-[min(calc(100%_-_32px),_873px)]  mx-auto mt-8  md:mt-12 editor-content-wrapper page-container">
        @if($post->description)
            <div class="editor-content  description">
                <div id="editorjs"></div>
                <textarea type="hidden" id="blocks" class="hidden" name="blocks"
                        hidden>{{ old('blocks', $post->description ?? '') }}</textarea>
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
        @endif

        {{-- pagination --}}
        <div class="mt-8">
            <div class="border-t border-[rgb(var(--base-color-30))] mb-6"></div>
            <div class="flex">
                @if($previous_post)
                    <div class=" flex-1 prev-post">

                        <a href="{{ route("page.show", ["any" => $previous_post->slug]) }}"
                            aria-label="link"
                            class="font-semibold bg-[rgb(var(--base-color-20))] text-tc_xs hover:text-[rgb(var(--white-color))] hover:bg-[rgb(var(--primary-color-100))] shadow-1 rounded py-2 px-3.5 inline-flex items-center gap-2 btn">
                            <x-svgs.ArrowLeftSvg />
                            {{ translation('previous') }}
                        </a>

                            <a aria-label="link" class="font-semibold text-[rgb(var(--base-color-100))] hover:text-[rgb(var(--primary-color-100))] text-tc_lg max-w-[356px] mt-6 block title" href="{{ route("page.show", ["any" => $previous_post->slug]) }}"
                               class="hover:text-[rgb(var(--primary-color-100))]">
                                {{ $previous_post->title }}
                            </a>

                    </div>
                @endif
                @if($next_post)
                    <div class="text-right flex-1 next-post">
                        <a href="{{ route("page.show", ["any" => $next_post->slug]) }}"
                            aria-label="link"
                            class="font-semibold bg-[rgb(var(--base-color-20))] text-tc_xs hover:text-[rgb(var(--white-color))] hover:bg-[rgb(var(--primary-color-100))] shadow-1 rounded py-2 px-3.5 inline-flex items-center gap-2 ml-auto btn">
                            {{ translation('next') }}
                            <span class="rotate-180">
                                <x-svgs.ArrowLeftSvg />
                            </span>
                        </a>


                            <a aria-label="link" class="font-semibold text-[rgb(var(--base-color-100))] hover:text-[rgb(var(--primary-color-100))] text-tc_lg  max-w-[356px] mt-6 ml-auto block title" href="{{ route("page.show", ["any" => $next_post->slug]) }}"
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
                class="bg-[rgba(var(--primary-color-100),0.1)] mt-12 rounded-2xl p-6  md:p-12  flex flex-col md:flex-row gap-4 items-center  md:items-start md:gap-8 w-full author-detail">
                <figure class='overflow-hidden mx-auto avatar'>
                    @if($post->author->avatar)
                        <img  class="rounded-full w-[120px] h-[120px]  object-center  border-5 border-[rgb(var(--white-color))]  object-cover"
                            loading="lazy" src="{{ $post->author->avatar }}" alt="author avatar">
                    @else
                        <div class="rounded-full bg-[rgba(var(--primary-color-100),0.2)] w-[120px] h-[120px] object-cover fallback-avatar"></div>
                    @endif
                </figure>
                <div class="flex-1 text-center md:text-left">
                    <strong class="text-tc_2xl  text-[rgb(var(--base-color-100))] font-semibold usename"> {{ $post->author->full_name ?? $post->author->username }} </strong>
                    <p class="mt-2   bio">{{ $post->author->bio }}</p>
                    @if($post->author->facebook_link || $post->author->twitter_link || $post->author->linkedin_link || $post->author->youtube_link || $post->author->instagram_link )


                    <div
                            class="flex items-center justify-center md:justify-start gap-4 mt-6 social-links"
                        >
                            @if ($post->author->facebook_link)
                            <a
                                href="{{$post->author->facebook_link}}"
                                target="_blank"
                                aria-label="link"
                                class="    text-[#1877F2] social-icon"
                            >
                                <x-svgs.FacebookBrandSvg />
                            </a>
                            @endif

                            @if ($post->author->twitter_link)
                            <a
                                href="{{$post->author->twitter_link}}"
                                target="_blank"
                                aria-label="link"
                                class="  text-[#1877F2] social-icon"
                            >
                                <x-svgs.TwitterBrandSvg />
                            </a>
                            @endif

                            @if ($post->author->linkedin_link)
                            <a
                                href="{{$post->author->linkedin_link}}"
                                target="_blank"
                                aria-label="link"
                                class=" text-[#1877F2] hover:opacity-90  social-icon"
                            >
                                <x-svgs.LinkedInBrandSvg />
                            </a>
                            @endif

                            @if ($post->author->youtube_link)
                            <a
                                href="{{$post->author->youtube_link}}"
                                target="_blank"
                                aria-label="link"
                                class=" text-[#1877F2] hover:opacity-90 hover:brightness-75  social-icon"
                            >
                                <x-svgs.YoutubeBrandSvg />
                            </a>
                            @endif

                            @if ($post->author->instagram_link)
                            <a
                                href="{{$post->author->instagram_link}}"
                                target="_blank"
                                aria-label="link"
                                class="   text-[#1877F2] hover:opacity-90 hover:brightness-75  social-icon"
                            >
                                <x-svgs.InstagramBrandSvg />
                            </a>
                            @endif

                        </div>
                    @endif
                </div>
            </div>
        @endif

    </div>
    @if ($related_posts && $related_posts->count())
        <div class="container-1320 mx-auto mt-10 md:mt-24 related-posts">
            {{-- related posts --}}
            <h2 class="text-center text-tc_5xl mb-10 md:mb-16 title">{{ translation('related-posts') }}</h2>
            <div
                class="flex justify-center max-lg:flex-wrap gap-5 md:gap-[22px] posts"
            >
                @foreach ($related_posts as $post)
                    <div class="md:max-w-[32.1%] w-full ">
                        <figure class="aspect-[4/3] post-thumbnail">
                            <a
                                href="{{ route("page.show", ["any" => $post->slug]) }}/"
                                aria-label="link"
                            >
                                @if ($post->featured_image)
                                    <img
                                        loading="lazy"
                                        @if(count($post->galleries) > 0 && $post->galleries->first() && $post->galleries->first()->mobile_thumbnail)
                                            src="{{ asset($post->galleries->first()->mobile_thumbnail) }}"
                                        @else
                                            src="{{ $post->featured_image }}"
                                        @endif
                                        width="100%"
                                        class="rounded-t-2xl size-full object-cover"
                                        alt="{{count($post->galleries) > 0 && $post->galleries[0] && $post->galleries[0]->alt_text ? $post->galleries[0]->alt_text : 'Related Posts Image'}}"
                                        srcset=""
                                    />
                                @else
                                    <img
                                        loading="lazy"
                                        src="/images/blocks/blog/blog-2.jpg"
                                        alt="blog fallback image"
                                        class="rounded-t-2xl fallback-img size-full object-cover"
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
                                    <a href="{{ $postCategory->parent_id ?
                                                route("child_category.index", ["parentSlug" => $postCategory->parentPostCategory->slug, "slug" => $postCategory->slug]) :
                                                route("category.index", ["slug" => $postCategory->slug]) }}/"
                                        aria-label="link"
                                        class="rounded-[30px] px-4 inline-block bg-[rgba(var(--primary-color-100),0.2)] text-[rgb(var(--primary-color-100))] text-tc_xs font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]">{{ $postCategory->title }}</a>
                                @endforeach
                            </span>
                            </div>
                            <h3 class="text-tc_lg mt-4 break-words post-title">
                                <a
                                    href="{{ route("page.show", ["any" => $post->slug])}}/"
                                    aria-label="link"
                                    class="hover:text-[rgb(var(--primary-color-100))]"
                                >
                                    {{ $post->title }}
                                </a>
                            </h3>

                            <a
                                href="{{ route("page.show", ["any" => $post->slug]) }}/"
                                aria-label="link"
                                class="mt-3 text-tc_sm inline-flex items-center gap-1 font-semibold text-[rgb(var(--primary-color-100))] hover:text-[rgba(var(--primary-color-100),0.9)] group post-btn"
                            >
                                {{ translation('read-more') }}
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

    @if(session('message'))
        <div id="toast-body" class="fixed right-10 bottom-32 transition-transform duration-300 ease-in-out z-[99999]" style="display: block;">
        <div class="rounded py-4 px-6 font-medium text-tc_xs bg-[#F6FEF9] border border-[#12B76A]">
            <p>{{ session('message') }}</p>
        </div>
        </div>
        <script>
            setTimeout(function() {
                var toastBody = document.getElementById('toast-body');
                if (toastBody) {
                    toastBody.style.display = 'none';
                }
            }, 5000);
        </script>
    @endif

    @if(isSocialSharingEnabled())
    <livewire:social-media-mobile :data="[
        'type' => 'post',
        'pageType' => 'post',
        'slug' => $post->slug,
        'title' => $post->title,
    ]" />
    @endif

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js?v={{ config('app.app_version') }}"></script>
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

