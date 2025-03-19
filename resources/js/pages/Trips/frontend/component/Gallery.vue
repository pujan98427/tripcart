<script setup>
import { ref } from "vue";
import { Swiper, SwiperSlide } from "swiper/vue";
import "swiper/css";
import "swiper/css/pagination";
import { Pagination } from "swiper/modules";

const toggler = ref(false);
</script>
<template>
    <div>
        <div class="relative hidden lg:block">
            <div
                class="grid grid-cols-12 gap-2 first:row-span-2 [&>*:not(:first-child)]:col-span-2"
            >
                <figure
                    class="relative hoverElementCenter first:row-span-2 first:col-span-8 max-h-[282px] first:max-h-[569px]"
                    @click="toggler = !toggler"
                    v-for="items in 5"
                >
                    <img
                        class="w-full h-full object-cover cursor-pointer"
                        srcset="
                            https://fakeimg.pl/600x400 480w,
                            https://fakeimg.pl/600x400 800w
                        "
                        sizes="(max-width: 600px) 480px,
                    800px"
                        src="https://fakeimg.pl/600x400"
                        alt="Elva dressed as a fairy"
                    />
                    <span
                        class="absolute top-2/4 left-2/4 -translate-x-2/4 -translate-y-2/4 bg-white hoveringElement w-16 h-16 rounded-full flex items-center justify-center opacity-0 visibility-0 cursor-pointer z-[1]"
                    >
                        <svg
                            width="24"
                            height="24"
                            viewBox="0 0 24 24"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path
                                d="M21 21L16.65 16.65M11 8V14M8 11H14M19 11C19 15.4183 15.4183 19 11 19C6.58172 19 3 15.4183 3 11C3 6.58172 6.58172 3 11 3C15.4183 3 19 6.58172 19 11Z"
                                stroke="currentcolor"
                                stroke-width="2"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>
                    </span>
                </figure>
            </div>
            <button
                class="absolute bottom-6 right-20 bg-white inline-flex text-base-100 items-center gap-4 text-sm rounded-2xl px-6 py-3 hover:text-white hover:bg-primary-100"
                @click="toggler = !toggler"
            >
                <span>
                    <svg
                        width="21"
                        height="21"
                        viewBox="0 0 21 21"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            d="M14.25 18.4158H6.52614C6.0213 18.4158 5.76887 18.4158 5.65199 18.3159C5.55056 18.2293 5.49674 18.0994 5.50721 17.9664C5.51927 17.8132 5.69776 17.6347 6.05474 17.2777L13.1405 10.1919C13.4705 9.8619 13.6355 9.69689 13.8258 9.63507C13.9932 9.58069 14.1735 9.58069 14.3408 9.63507C14.5311 9.69689 14.6961 9.8619 15.0261 10.1919L18.25 13.4158V14.4158M14.25 18.4158C15.6501 18.4158 16.3502 18.4158 16.885 18.1433C17.3554 17.9036 17.7378 17.5212 17.9775 17.0507C18.25 16.516 18.25 15.8159 18.25 14.4158M14.25 18.4158H7.25C5.84987 18.4158 5.1498 18.4158 4.61502 18.1433C4.14462 17.9036 3.76217 17.5212 3.52248 17.0507C3.25 16.516 3.25 15.8159 3.25 14.4158V7.41577C3.25 6.01564 3.25 5.31557 3.52248 4.7808C3.76217 4.31039 4.14462 3.92794 4.61502 3.68826C5.1498 3.41577 5.84987 3.41577 7.25 3.41577H14.25C15.6501 3.41577 16.3502 3.41577 16.885 3.68826C17.3554 3.92794 17.7378 4.31039 17.9775 4.7808C18.25 5.31557 18.25 6.01564 18.25 7.41577V14.4158M9.5 7.9991C9.5 8.91958 8.75381 9.66577 7.83333 9.66577C6.91286 9.66577 6.16667 8.91958 6.16667 7.9991C6.16667 7.07863 6.91286 6.33244 7.83333 6.33244C8.75381 6.33244 9.5 7.07863 9.5 7.9991Z"
                            stroke="currentcolor"
                            stroke-width="1.67"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        />
                    </svg>
                </span>
                Show all photos
            </button>
        </div>

        <div
            class="block relative lg:hidden before:content-[''] before:bg-white before:top-[calc(100%_-_24px)] before:left-0 before:w-full before:absolute before:rounded-tl-[32px] before:h-8 before:z-[10] before:rounded-tr-[32px]"
        >
            <swiper
                :pagination="{
                    type: 'fraction',
                }"
                :navigation="true"
                :modules="[Pagination]"
                class="mySwiper"
            >
                <swiper-slide
                    ><img
                        class="w-full h-full object-cover cursor-pointer"
                        srcset="
                            https://fakeimg.pl/600x400 480w,
                            https://fakeimg.pl/600x400 800w
                        "
                        sizes="(max-width: 600px) 480px,
                        800px"
                        src="https://fakeimg.pl/600x400"
                        alt="Elva dressed as a fairy"
                /></swiper-slide>
                <swiper-slide
                    ><img
                        class="w-full h-full object-cover cursor-pointer"
                        srcset="
                            https://fakeimg.pl/600x400 480w,
                            https://fakeimg.pl/600x400 800w
                        "
                        sizes="(max-width: 600px) 480px,
                        800px"
                        src="https://fakeimg.pl/600x400"
                        alt="Elva dressed as a fairy"
                /></swiper-slide>
                <swiper-slide
                    ><img
                        class="w-full h-full object-cover cursor-pointer"
                        srcset="
                            https://fakeimg.pl/600x400 480w,
                            https://fakeimg.pl/600x400 800w
                        "
                        sizes="(max-width: 600px) 480px,
                        800px"
                        src="https://fakeimg.pl/600x400"
                        alt="Elva dressed as a fairy"
                /></swiper-slide>
            </swiper>
        </div>
        <FsLightbox
            :toggler="toggler"
            :sources="[
                'https://fakeimg.pl/600x400',
                'https://fakeimg.pl/600x500',
                'https://fakeimg.pl/600x400',
                'https://fakeimg.pl/600x400',
                'https://fakeimg.pl/600x400',
                'https://fakeimg.pl/600x400',
                'https://fakeimg.pl/600x400',
                'https://fakeimg.pl/600x400',
                'https://fakeimg.pl/600x400',
                'https://fakeimg.pl/600x400',
            ]"
        ></FsLightbox>
    </div>
</template>
<style lang="scss">
.hoverElementCenter {
    &:hover,
    &:focus {
        .hoveringElement {
            @apply opacity-100 visible duration-75;
        }
    }
}
.swiper-pagination {
    &.swiper-pagination-fraction {
        @apply bg-base-100/60 text-white w-auto left-2/4 -translate-x-2/4 px-4 rounded-[32px] text-sm leading-6;
        --swiper-pagination-bottom: 37px;
    }
}
</style>
