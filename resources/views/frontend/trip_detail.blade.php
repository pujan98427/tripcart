@extends('layouts.master')
@section('title')
    Trip Details
@endsection
@section('content')
    @livewire('header')
    <div>
        <div class="relative hidden lg:block">
            <div class="grid grid-cols-12 gap-2 first:row-span-2 [&>*:not(:first-child)]:col-span-2  ">
                @for ($i = 1; $i < 6; $i++)
                    <figure
                        class=" relative hoverElementCenter  first:row-span-2 first:col-span-8 max-h-[282px] first:max-h-[569px]"
                        v-for="items in 5">

                        <img class="w-full h-full object-cover cursor-pointer"
                             srcset="https://fakeimg.pl/600x400 480w, https://fakeimg.pl/600x400 800w" sizes="(max-width: 600px) 480px,
                    800px" src="https://fakeimg.pl/600x400" alt="Elva dressed as a fairy"/>
                        <span
                            class="absolute top-2/4 left-2/4 -translate-x-2/4 -translate-y-2/4 bg-[rgb(var(--white-color))] hoveringElement w-16 h-16 rounded-full flex items-center justify-center opacity-0 visibility-0 cursor-pointer z-[1]">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M21 21L16.65 16.65M11 8V14M8 11H14M19 11C19 15.4183 15.4183 19 11 19C6.58172 19 3 15.4183 3 11C3 6.58172 6.58172 3 11 3C15.4183 3 19 6.58172 19 11Z"
                            stroke="currentcolor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
                    </figure>
                @endfor

            </div>
            <button
                class="absolute bottom-6 right-20  bg-[rgb(var(--white-color))] inline-flex text-[rgb(var(--base-color-100))] items-center gap-4 text-sm rounded-2xl px-6 py-3 hover:text-[rgb(var(--white-color))] hover:bg-[rgb(var(--primary-color-100))] ">
            <span>
                <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M14.25 18.4158H6.52614C6.0213 18.4158 5.76887 18.4158 5.65199 18.3159C5.55056 18.2293 5.49674 18.0994 5.50721 17.9664C5.51927 17.8132 5.69776 17.6347 6.05474 17.2777L13.1405 10.1919C13.4705 9.8619 13.6355 9.69689 13.8258 9.63507C13.9932 9.58069 14.1735 9.58069 14.3408 9.63507C14.5311 9.69689 14.6961 9.8619 15.0261 10.1919L18.25 13.4158V14.4158M14.25 18.4158C15.6501 18.4158 16.3502 18.4158 16.885 18.1433C17.3554 17.9036 17.7378 17.5212 17.9775 17.0507C18.25 16.516 18.25 15.8159 18.25 14.4158M14.25 18.4158H7.25C5.84987 18.4158 5.1498 18.4158 4.61502 18.1433C4.14462 17.9036 3.76217 17.5212 3.52248 17.0507C3.25 16.516 3.25 15.8159 3.25 14.4158V7.41577C3.25 6.01564 3.25 5.31557 3.52248 4.7808C3.76217 4.31039 4.14462 3.92794 4.61502 3.68826C5.1498 3.41577 5.84987 3.41577 7.25 3.41577H14.25C15.6501 3.41577 16.3502 3.41577 16.885 3.68826C17.3554 3.92794 17.7378 4.31039 17.9775 4.7808C18.25 5.31557 18.25 6.01564 18.25 7.41577V14.4158M9.5 7.9991C9.5 8.91958 8.75381 9.66577 7.83333 9.66577C6.91286 9.66577 6.16667 8.91958 6.16667 7.9991C6.16667 7.07863 6.91286 6.33244 7.83333 6.33244C8.75381 6.33244 9.5 7.07863 9.5 7.9991Z"
                        stroke="currentcolor" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>

            </span>
                Show all photos
            </button>
        </div>

        <div
            class="block relative lg:hidden  before:content-[''] before:bg-[rgb(var(--white-color))] before:top-[calc(100%_-_24px)]  before:left-0 before:w-full before:absolute  before:rounded-tl-[32px] before:h-8 before:z-[10] before:rounded-tr-[32px]  ">
            <swiper :pagination="{
                type: 'fraction',
            }" :navigation="true" :modules="[Pagination]" class="mySwiper">
                <swiper-slide><img class="w-full h-full object-cover cursor-pointer"
                                   srcset="https://fakeimg.pl/600x400 480w, https://fakeimg.pl/600x400 800w" sizes="(max-width: 600px) 480px,
                        800px" src="https://fakeimg.pl/600x400" alt="Elva dressed as a fairy"/></swiper-slide>
                <swiper-slide><img class="w-full h-full object-cover cursor-pointer"
                                   srcset="https://fakeimg.pl/600x400 480w, https://fakeimg.pl/600x400 800w" sizes="(max-width: 600px) 480px,
                        800px" src="https://fakeimg.pl/600x400" alt="Elva dressed as a fairy"/></swiper-slide>
                <swiper-slide><img class="w-full h-full object-cover cursor-pointer"
                                   srcset="https://fakeimg.pl/600x400 480w, https://fakeimg.pl/600x400 800w" sizes="(max-width: 600px) 480px,
                        800px" src="https://fakeimg.pl/600x400" alt="Elva dressed as a fairy"/></swiper-slide>
            </swiper>
        </div>
    </div>

    <div class="">

        <div class="container-1320 mx-auto">
            <livewire:bread-crumb/>
            <div class="lg:mt-4 flex flex-col lg:flex-row gap-10 ">
                <div class="">
                    <h1 class="text-6xl">Everest Base Camp Trek: See the Majestic Mt. Everest - 7 Days</h1>

                    <div class="">
                        <div class="bg-base-10 border border-[rgb(var(--base-color-30))] pt-6 px-6 pb-24 lg:px-8 lg:py-10 rounded-3xl flex flex-wrap gap-10 mt-8">
                            <div class="flex gap-3 flex-[1_0_30%]" v-for="items in 12">
                                <div>
                                    <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M8.5 19.9158V22.1158C8.5 22.3958 8.5 22.5358 8.4455 22.6428C8.39757 22.7368 8.32108 22.8133 8.227 22.8613C8.12004 22.9158 7.98003 22.9158 7.7 22.9158H5.8C5.51997 22.9158 5.37996 22.9158 5.273 22.8613C5.17892 22.8133 5.10243 22.7368 5.0545 22.6428C5 22.5358 5 22.3958 5 22.1158V19.9158M19 19.9158V22.1158C19 22.3958 19 22.5358 18.9455 22.6428C18.8976 22.7368 18.8211 22.8133 18.727 22.8613C18.62 22.9158 18.48 22.9158 18.2 22.9158H16.3C16.02 22.9158 15.88 22.9158 15.773 22.8613C15.6789 22.8133 15.6024 22.7368 15.5545 22.6428C15.5 22.5358 15.5 22.3958 15.5 22.1158V19.9158M3 12.9158H21M3 6.41577H21M6.5 16.4158H8M16 16.4158H17.5M7.8 19.9158H16.2C17.8802 19.9158 18.7202 19.9158 19.362 19.5888C19.9265 19.3012 20.3854 18.8422 20.673 18.2777C21 17.636 21 16.7959 21 15.1158V7.71577C21 6.03561 21 5.19554 20.673 4.5538C20.3854 3.98931 19.9265 3.53037 19.362 3.24275C18.7202 2.91577 17.8802 2.91577 16.2 2.91577H7.8C6.11984 2.91577 5.27976 2.91577 4.63803 3.24275C4.07354 3.53037 3.6146 3.98931 3.32698 4.5538C3 5.19554 3 6.03561 3 7.71577V15.1158C3 16.7959 3 17.636 3.32698 18.2777C3.6146 18.8422 4.07354 19.3012 4.63803 19.5888C5.27976 19.9158 6.11984 19.9158 7.8 19.9158Z"
                                            stroke="#B9C0D4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                                <div class="">
                                    <p class="text-[rgb(var(--base-color-50))] text-sm">Transportation</p>
                                    <p class="text-[rgb(var(--base-color-100))] font-semibold mt-0.5">Bus, Airlines</p>
                                </div>

                            </div>
                        </div>

                    </div>

                    <div class="lg:hidden mt-6 ">
                        <div class=" rounded-[32px] px-6 py-8 border border-[rgb(var(--base-color-20))] shadow-6  sticky top-3">
                        <span class="text-xl font-semibold mb-1">Starting from <del
                                class="text-[rgb(var(--base-color-40))]">US$3000</del></span>
                            <strong class="text-5xl block">US$ 2,700</strong>
                            <ul class="list-none mt-6 space-y-2">
                                @for($i = 0; $i < 4; $i++)
                                    <li class="flex items-start gap-3 text-sm font-medium">
                                <span class="text-[#58C27D]">
                                    <x-svgs.CheckCicleBrokenSvg/>
                                </span>Best Price Guaranteed
                                    </li>
                                @endfor
                            </ul>
                            <x-button class=" py-3 w-full px-4 mt-6 lg:uppercase capitalize">Choose your date
                            </x-button>
                            <x-button-primary-blue class="rounded-lg py-3 w-full px-4 mt-4 lg:uppercase capitalize ">Inquire
                                Now
                            </x-button-primary-blue>
                        </div>
                    </div>
                </div>
                <section id="tripNav" class=" mt-10 sticky top-0 bg-[rgb(var(--white-color))] scroll-mt-14 z-[9999]">
                    <livewire:trip-detail-nav/>
                </section>
                <section id="overview" class="mt-8 scroll-mt-20">
                    <x-overview
                        content="Travel is the movement of people between relatively distant geographical locations, and can involve travel by foot, bicycle, automobile, train, boat, bus, airplane, or other means, with or without luggage, and can be one way or round trip. Travel can also include relatively short stays between successive movements. Travel is the movement of people between relatively distant geographical locations, and can involve travel by foot, bicycle, automobile, train, boat, bus, airplane, or other means, with or without luggage, and can be one way or round trip. Travel can also include relatively short stays between successive movements."/>
                </section>
                <section id="itinerary" class="mt-8 scroll-mt-20">
                    <livewire:trip-detail-itinerary :itineraries="$itineraries"/>
                </section>
                <section id="includeExclude" class="mt-16 scroll-mt-20">
                    <div class="space-y-8">        
                        <div class="">
                            <h2 class="text-5xl ">The Cost Includes</h2>
                            <ul class="list-none mt-8">
                                @for ($i = 1; $i < 11; $i++)
                                    <li
                                        class="border-[rgb(var(--base-color-20))] border-t py-2.5 lg:py-4  flex items-start gap-3">
                                <span class="text-[#58C27D]">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <mask id="" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0"
                                              width="24" height="24">
                                            <rect width="24" height="24" fill="#D9D9D9"/>
                                        </mask>
                                        <g mask="">
                                            <path
                                                d="M10.6 16.6L17.65 9.55L16.25 8.15L10.6 13.8L7.75 10.95L6.35 12.35L10.6 16.6ZM12 22C10.6167 22 9.31667 21.7375 8.1 21.2125C6.88333 20.6875 5.825 19.975 4.925 19.075C4.025 18.175 3.3125 17.1167 2.7875 15.9C2.2625 14.6833 2 13.3833 2 12C2 10.6167 2.2625 9.31667 2.7875 8.1C3.3125 6.88333 4.025 5.825 4.925 4.925C5.825 4.025 6.88333 3.3125 8.1 2.7875C9.31667 2.2625 10.6167 2 12 2C13.3833 2 14.6833 2.2625 15.9 2.7875C17.1167 3.3125 18.175 4.025 19.075 4.925C19.975 5.825 20.6875 6.88333 21.2125 8.1C21.7375 9.31667 22 10.6167 22 12C22 13.3833 21.7375 14.6833 21.2125 15.9C20.6875 17.1167 19.975 18.175 19.075 19.075C18.175 19.975 17.1167 20.6875 15.9 21.2125C14.6833 21.7375 13.3833 22 12 22Z"
                                                fill="currentcolor"/>
                                        </g>
                                    </svg>
                                </span> Pick-up or Drop-off service from and to Airport(in our own vehicle)
                                    </li>
                                @endfor
                            </ul>
                        </div>
                        <div class="">
                            <h2 class="text-4xl ">The Cost Excludes</h2>
                            <ul class="list-none mt-8">
                                @for ($i = 1; $i < 11; $i++)
                                    <li
                                        class="border-[rgb(var(--base-color-20))] border-y py-2.5 lg:py-4   flex items-start gap-3">
                                <span class="text-[#E84B4B]">
                                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <mask id="" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="0"
                                              width="24" height="24">
                                            <rect width="24" height="24" fill="#D9D9D9"/>
                                        </mask>
                                        <g mask="">
                                            <path
                                                d="M8.4 17L12 13.4L15.6 17L17 15.6L13.4 12L17 8.4L15.6 7L12 10.6L8.4 7L7 8.4L10.6 12L7 15.6L8.4 17ZM12 22C10.6167 22 9.31667 21.7375 8.1 21.2125C6.88333 20.6875 5.825 19.975 4.925 19.075C4.025 18.175 3.3125 17.1167 2.7875 15.9C2.2625 14.6833 2 13.3833 2 12C2 10.6167 2.2625 9.31667 2.7875 8.1C3.3125 6.88333 4.025 5.825 4.925 4.925C5.825 4.025 6.88333 3.3125 8.1 2.7875C9.31667 2.2625 10.6167 2 12 2C13.3833 2 14.6833 2.2625 15.9 2.7875C17.1167 3.3125 18.175 4.025 19.075 4.925C19.975 5.825 20.6875 6.88333 21.2125 8.1C21.7375 9.31667 22 10.6167 22 12C22 13.3833 21.7375 14.6833 21.2125 15.9C20.6875 17.1167 19.975 18.175 19.075 19.075C18.175 19.975 17.1167 20.6875 15.9 21.2125C14.6833 21.7375 13.3833 22 12 22Z"
                                                fill="currentcolor"/>
                                        </g>
                                    </svg>
                                </span> Your travel and medical insurance
                                    </li>
                                @endfor
                            </ul>
                        </div>
                    </div>
                </section>
                <section id="map" class="mt-16 scroll-mt-20">
                    <div class="">
                        <h2 class="text-4xl ">Map</h2>
                        <div class="mt-8">
                            <iframe class="w-full rounded-2xl"
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d56516.27776868292!2d85.28493323741353!3d27.709030241459683!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb198a307baabf%3A0xb5137c1bf18db1ea!2sKathmandu%2044600!5e0!3m2!1sen!2snp!4v1703742953319!5m2!1sen!2snp"
                                    width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"></iframe>
                        </div>
                    </div>
                </section>
                <section id="faq" class="mt-16 scroll-mt-20">
                    <div class="flex items-center justify-between mb-10">
                        <h2 class="text-5xl ">Frequently Asked Questions</h2>
                        <div class="lg:flex items-center gap-2 hidden">
                            <span class="[rgb(var(--base-color-80))] text-sm font-medium">Expand all</span>
                            <SwitchToggle v-model="expandFaq"/>
                        </div>
                    </div>

                    <div class="space-y-4">
                        @for ($i = 0; $i < 4; $i++)
                            <div class="border-b border-[rgb(var(--base-color-20))]-16 hidden md:block ">
                                {{--                            <livewire:accordion :isActive="$i==0?true:false" :question="$questions" />--}}
                            </div>
                        @endfor
                    </div>
                </section>
            </div>
        </div>
    </div>

    </div>

@endsection
