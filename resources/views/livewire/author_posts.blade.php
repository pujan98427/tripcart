@extends('layouts.master', ['class' => 'author-page'])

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
        background: url(/images/background.png) 50% / cover no-repeat;
    }
</style>

@section("title")
    {{ $author->full_name ?? $author->user_name }}
@endsection

@section("content")
    @livewire('header', ['navigations' => $navigations])

    <div class="">
        <div class="header-bg page-banner">
            <div class="container-1320 mx-auto pt-6">
                @if ($breadcrumb_settings["enabled"])
                    <livewire:bread-crumb
                        :breadcrumbs="$breadcrumbs"
                        :breadcrumb_settings="$breadcrumb_settings"
                    />
                @endif
            </div>
            <div
                class="w-[min(calc(100%_-_32px),_1098px)] mx-auto pt-8 pb-16 md:pt-14 md:pb-24"
            >
                <div class="flex flex-col md:flex-row gap-4 md:gap-8 w-full {{ !$author->bio ? 'md:items-center' : ''}}">
                    <figure
                        class="max-w-[200px] max-h-[200px] w-full mx-auto overflow-hidden author-avatar"
                    >

                        @if($author->avatar)
                            <img
                                class="w-full h-full object-cover rounded-full"
                                src="{{ $author->avatar }}"
                                alt=""
                            />
                        @else
                            <div class="rounded-full bg-[rgba(var(--primary-color-100),0.2)] w-[200px] h-[200px] object-cover fallback-avatar"></div>
{{--                            <img--}}
{{--                                class="w-full h-full object-cover rounded-full fallback-avatar"--}}
{{--                                src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80"--}}
{{--                                alt=""--}}
{{--                            />--}}
                        @endif

                    </figure>
                    <div class="flex-1 text-center md:text-left ">
                        <h1 class="text-48 md:text-[48px] author-username">
                            {{ $author->full_name ?? $author->username }}
                        </h1>
                        @if($author->bio)
                        <p class="mt-4 author-bio">
                            {{ $author->bio }}
                        </p>
                        @endif
                        @if($author->facebook_link || $author->twitter_link || $author->linkedin_link || $author->youtube_link || $author->instagram_link)
                        <div
                            class="flex items-center justify-center md:justify-start gap-2 mt-6 social-links"
                        >
                            @if ($author->facebook_link)
                            <a
                                href="{{$author->facebook_link}}"
                                target="_blank"
                                class="w-11 h-11 rounded-full border flex items-center justify-center border-[rgb(var(--base-color-30))] text-[rgb(var(--base-color-50))] hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] hover:border-[rgb(var(--primary-color-100))] facebook"
                            >
                                <x-svgs.FacebookSvg />
                            </a>
                            @endif

                            @if ($author->twitter_link)
                            <a
                                href="{{$author->twitter_link}}"
                                target="_blank"
                                class="w-11 h-11 rounded-full border flex items-center justify-center border-[rgb(var(--base-color-30))] text-[rgb(var(--base-color-50))] hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] hover:border-[rgb(var(--primary-color-100))] twitter"
                            >
                                <x-svgs.TwitterSvg />
                            </a>
                            @endif

                            @if ($author->linkedin_link)
                            <a
                                href="{{$author->linkedin_link}}"
                                target="_blank"
                                class="w-11 h-11 rounded-full border flex items-center justify-center border-[rgb(var(--base-color-30))] text-[rgb(var(--base-color-50))] hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] hover:border-[rgb(var(--primary-color-100))] linkedin"
                            >
                                <x-svgs.LinkedInSvg />
                            </a>
                            @endif

                            @if ($author->youtube_link)
                            <a
                                href="{{$author->youtube_link}}"
                                target="_blank"
                                class="w-11 h-11 rounded-full border flex items-center justify-center border-[rgb(var(--base-color-30))] text-[rgb(var(--base-color-50))] hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] hover:border-[rgb(var(--primary-color-100))] youtube"
                            >
                                <x-svgs.YoutubeSvg />
                            </a>
                            @endif

                            @if ($author->instagram_link)
                            <a
                                href="{{$author->instagram_link}}"
                                target="_blank"
                                class="w-11 h-11 rounded-full border flex items-center justify-center border-[rgb(var(--base-color-30))] text-[rgb(var(--base-color-50))] hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] hover:border-[rgb(var(--primary-color-100))] instagram"
                            >
                                <x-svgs.InstagramSvg />
                            </a>
                            @endif

                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <div class="container-1320 mx-auto">
            {{-- Trip Info Section --}}
            <div
                class="grid md:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-[22px] mt-8 md:mt-14"
            >
                @foreach ($posts as $post)
                    <div>
                        <figure class='max-h-[284px] overflow-hidden'>
                            @if ($post->featured_image)
                                <a
                                    href="{{ route("page.show", ["slug" => $post->slug]) }}/"
                                >
                                    <img
                                        src="{{ $post->featured_image }}"
                                        width="100%"
                                        class="rounded-t-2xl"
                                        alt=""
                                        srcset=""
                                    />
                                </a>
                            @else
                            <img
                            src="/images/blocks/destination/destination-0.jpg"
                            alt="destination fallback image"
                            class="rounded-lg"
                        />
                            @endif
                        </figure>
                        <div
                            class="px-6 pt-4 pb-8 border border-[rgb(var(--base-color-30))] rounded-b-2xl"
                        >
                             <div class="">
                             <span class="inline-flex items-center flex-wrap gap-2">
                             @foreach ($post->postCategories as $postCategory)
                             <a href="{{ route("category.index", ["slug" => $postCategory->slug]) }}/" class="rounded-[30px] px-4 inline-block bg-[rgba(var(--primary-color-100),0.2)] text-[rgb(var(--primary-color-100))] text-sm font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]">{{ $postCategory->title }}</a>
                             @endforeach
                             </span>
                             </div>
                            <h2 class="text-xl mt-4">
                                <a
                                    href="{{ route("page.show", ["slug" => $post->slug]) }}/"
                                    class="hover:text-[rgb(var(--primary-color-100))]"
                                >
                                    {{ $post->title }}
                                </a>
                            </h2>
                            <p class="mt-2 text-lg">
                                @if ($post->short_description)
                                    {!! $post->short_description !!}...
                                @endif
                            </p>
                            <a
                                href="{{ route("page.show", ["slug" => $post->slug]) }}/"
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

            <div class="mt-8">
                {{-- {{ $paginated_posts->onEachSide(1)->links('livewire.pagination') }} --}}
                {{ $paginated_posts->onEachSide(1)->links() }}
            </div>
        </div>
    </div>
@endsection
