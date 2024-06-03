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
    {{ $author->username ?? $author->first_name }}
@endsection

@section("content")
    @livewire('header', ['navigations' => $navigations])

    <div class="">
        <div class="header-bg">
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
                <div class="flex flex-col md:flex-row gap-4 md:gap-8 w-full">
                    <figure
                        class="max-w-[200px] max-h-[200px] w-full mx-auto overflow-hidden"
                    >
                        @if($author->avatar)
                            <img
                                class="w-full h-full object-cover rounded-full"
                                src="{{ $author->avatar }}"
                                alt=""
                            />
                        @else
                            <img
                                class="w-full h-full object-cover rounded-full"
                                src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80"
                                alt=""
                            />
                        @endif

                    </figure>
                    <div class="flex-1 text-center md:text-left">
                        <h1 class="text-[28px] md:text-[48px]">
                            {{ $author->username ?? $author->first_name }}
                        </h1>
                        <p class="mt-4">
                            {{ $author->bio }}
                        </p>
                        <div
                            class="flex items-center justify-center md:justify-start gap-2 mt-6"
                        >
                            <a
                                href="{{$author->facebook_link}}"
                                target="_blank"
                                class="w-11 h-11 rounded-full border flex items-center justify-center border-[rgb(var(--base-color-30))] text-[rgb(var(--base-color-50))] hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] hover:border-[rgb(var(--primary-color-100))]"
                            >
                                <x-svgs.FacebookSvg />
                            </a>
                            <a
                                href="{{$author->twitter_link}}"
                                target="_blank"
                                class="w-11 h-11 rounded-full border flex items-center justify-center border-[rgb(var(--base-color-30))] text-[rgb(var(--base-color-50))] hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] hover:border-[rgb(var(--primary-color-100))]"
                            >
                                <x-svgs.TwitterSvg />
                            </a>
                            <a
                                href="{{$author->linkedin_link}}"
                                target="_blank"
                                class="w-11 h-11 rounded-full border flex items-center justify-center border-[rgb(var(--base-color-30))] text-[rgb(var(--base-color-50))] hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] hover:border-[rgb(var(--primary-color-100))]"
                            >
                                <x-svgs.LinkedInSvg />
                            </a>
                            <a
                                href="{{$author->facebook_link}}"
                                target="_blank"
                                class="w-11 h-11 rounded-full border flex items-center justify-center border-[rgb(var(--base-color-30))] text-[rgb(var(--base-color-50))] hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] hover:border-[rgb(var(--primary-color-100))]"
                            >
                                <x-svgs.YoutubeSvg />
                            </a>
                            <a
                                href="{{$author->instagram_link}}"
                                target="_blank"
                                class="w-11 h-11 rounded-full border flex items-center justify-center border-[rgb(var(--base-color-30))] text-[rgb(var(--base-color-50))] hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] hover:border-[rgb(var(--primary-color-100))]"
                            >
                                <x-svgs.InstagramSvg />
                            </a>
                        </div>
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
                        <figure>
                            @if ($post->featured_image)
                                <a
                                    href="{{ route("page.show", ["account" => $domain, "slug" => $post->slug]) }}"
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
                                <div
                                    class="rounded-t-2xl bg-[rgba(var(--primary-color-20),1)]"
                                    style="aspect-ratio: 13.5 / 9"
                                ></div>
                            @endif
                        </figure>
                        <div
                            class="px-6 pt-4 pb-8 border border-[rgb(var(--base-color-30))] rounded-b-2xl"
                        >
                            {{-- <div class=""> --}}
                            {{-- <span class="inline-flex items-center gap-2"> --}}
                            {{-- @foreach ($post->postCategories as $postCategory) --}}
                            {{-- <a href="" class="rounded-[30px] px-4 inline-block bg-primary-20 text-[rgb(var(--primary-color-100))] text-sm font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]">{{ $postCategory->title }}</a> --}}
                            {{-- @endforeach --}}
                            {{-- </span> --}}
                            {{-- </div> --}}
                            <h2 class="text-xl mt-4">
                                <a
                                    href="{{ route("page.show", ["account" => $domain, "slug" => $post->slug]) }}"
                                    class="hover:text-[rgb(var(--primary-color-100))]"
                                >
                                    {{ $post->title }}
                                </a>
                            </h2>
                            <p class="mt-2 text-lg">
                                @foreach ($post->blocks as $block)
                                    @switch($block["type"])
                                        @case("paragraph")
                                            <p>
                                                {!! Illuminate\Support\Str::limit($block["data"]["text"], 55) !!}...
                                            </p>

                                            @break
                                            {{-- Add more cases for other block types --}}
                                        @default
                                            {{-- Do nothing --}}
                                    @endswitch
                                    @if ($block["type"] == "paragraph")
                                        @break
                                    @endif
                                @endforeach
                            </p>
                            <a
                                href="{{ route("page.show", ["account" => $domain, "slug" => $post->slug]) }}"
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
