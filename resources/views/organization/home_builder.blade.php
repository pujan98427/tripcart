@extends('layouts.master')

<style>
    :root {
        --section-spacing: 40px 0 0 0;
    }

    @media screen and (min-width: 767px) {
        :root {
            --section-spacing: 96px 0 0 0;
        }
    }

    @keyframes scroll {
        to {
            translate: calc(-4 * 15rem)
        }
    }

    .animate {
        animation: scroll 10s linear infinite;
    }

    .animate:hover {
        animation-play-state: paused;
        /* Stop the animation on hover */
        transform: translatex(10px);
        /* Move the element up slightly */
        transition: transform 0.3s ease;
        /* Smooth transition duration and easing */
    }

    .animationRight {
        animation: scroll 10s reverse infinite;
    }

    .animationRight:hover {
        animation-play-state: paused;
        /* Stop the animation on hover */
        transform: translatex(-10px);
        /* Move the element up slightly */
        transition: transform 0.3s ease;
        /* Smooth transition duration and easing */
    }
</style>
@section('title')
Blog
@endsection


@section('content')
@livewire('header', ['navigations' => $navigations])
@if (!$renderedHtmlComponents)
    
<div>
    {{-- @if ($breadcrumb_settings['enabled'])
        <livewire:bread-crumb :breadcrumbs="$breadcrumbs" :breadcrumb_settings="$breadcrumb_settings" />
    @endif --}}
    <div class="container-1320 mx-auto">

        <div class="md:mt-4  ">
            <div class="">
                <h1 class="text-6xl text-center">Latest Blogs & Articles</h1>
                {{-- Trip Info Section --}}
                <div class=" grid md:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-[22px] mt-8 md:mt-14">
                    @for ($i = 0; $i < 5; $i++) 
                        <div>
                            <figure>
                                <img src="https://img.freepik.com/free-photo/beautiful-young-woman-smiling-outdoors_23-2149130659.jpg?t=st=1709106835~exp=1709110435~hmac=46fd4c35f6bb6aeb471c7a3db76de501b2530f16a0bb0ff44106812eccc12842&w=1380"
                                    class="rounded-t-2xl" alt="" srcset="">
                            </figure>
                            <div class="px-6 pt-4 pb-8 border border-[rgb(var(--base-color-30))] rounded-b-2xl">
                                <div class=" inline-flex items-center gap-6">
                                    <span class="inline-flex items-center gap-2">
                                        <span>
                                            <svg width="16" height="17" viewBox="0 0 16 17" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M14.6654 16.0664C14.6654 14.9034 14.6654 14.3219 14.5218 13.8488C14.1987 12.7834 13.365 11.9498 12.2997 11.6266C11.8265 11.4831 11.245 11.4831 10.082 11.4831H5.91537C4.7524 11.4831 4.17091 11.4831 3.69775 11.6266C2.63241 11.9498 1.79873 12.7834 1.47556 13.8488C1.33203 14.3219 1.33203 14.9034 1.33203 16.0664M11.7487 4.81641C11.7487 6.88747 10.0698 8.56641 7.9987 8.56641C5.92763 8.56641 4.2487 6.88747 4.2487 4.81641C4.2487 2.74534 5.92763 1.06641 7.9987 1.06641C10.0698 1.06641 11.7487 2.74534 11.7487 4.81641Z"
                                                    stroke="#2A85FF" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>


                                        </span> Travel_Engine
                                    </span>
                                    <span class="inline-flex items-center gap-2           ">
                                        <a href=""
                                            class="rounded-[30px] px-4 inline-block bg-primary-20 text-[rgb(var(--primary-color-100))] text-sm font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]">Lifestyle</a>
                                        <a href=""
                                            class="rounded-[30px] px-4 inline-block bg-primary-20 text-[rgb(var(--primary-color-100))] text-sm font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]">Hiking</a>
                                    </span>
                                </div>
                                <h2 class="text-xl mt-4 "><a href=""
                                        class="hover:text-[rgb(var(--primary-color-100))]">Maximizing Your Wanderlust:
                                        How
                                        We Enhances Exploration</a></h2>
                                <p class="mt-2 text-lg">
                                    Learn how features like destination insights, local recommendations, and interactive
                                    maps empower travelers...
                                </p>
                                <a href=""
                                    class="mt-3 inline-flex items-center gap-1 font-semibold text-[rgb(var(--primary-color-100))] hover:text-primary-90 group">
                                    Read more <span
                                        class="inline-block transition-all ease-in-out ml-0 group-hover:ml-1">
                                        <svg width="14" height="10" viewBox="0 0 14 10" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M1.66732 5.06641H12.334M12.334 5.06641L8.33399 9.06641M12.334 5.06641L8.33399 1.06641"
                                                stroke="#2A85FF" stroke-width="1.67" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </svg>

                                    </span>
                                </a>
                            </div>
                        </div>
                    @endfor
                </div>

                {{-- <div class="mt-8"> 
                     add blog pagination here 
                     {{ $blogs->onEachSide(1)->links('livewire.pagination') }} 
                </div> --}}
            </div>
        </div>


    </div>

</div>
@endif

{!! $renderedHtmlComponents !!}
{{-- <h3>This will be your subdomain : <b>{{ $domain }}</b></h3>--}}
@endsection
@push('scripts')
<script></script>
@endpush