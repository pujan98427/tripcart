<script lang="ts" setup>
import EmailSvg from "@/svgs/EmailSvg.vue";
import PhoneSvg from "@/svgs/PhoneSvg.vue";
import { onMounted, ref } from "vue";

interface PropsInterface {
    name: string;
    index: string | number;
    userBlockId: number;
    layout_settings: Object;
    style_settings: Object;
}
interface Styles {
    backgroundColor: string;
    textColor: string;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    name: "Default Section",
    index: 0,
    userBlockId: null,
    layout_settings: null,
    style_settings: null,
});

//function to convert hex color code to rgb
const hexToRgb = (hex: string) => {
    if (!hex) {
        return null;
    }
    const shorthandRegex = /^#?([a-f\d])([a-f\d])([a-f\d])$/i;
    hex = hex.replace(shorthandRegex, (m, r, g, b) => r + r + g + g + b + b);
    const result = /^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i.exec(hex);
    return result
        ? `${parseInt(result[1], 16)},${parseInt(result[2], 16)}, ${parseInt(result[3], 16)}`
        : null;
};
</script>
<template>
    <div class="bg-[rgb(var(--footerBgColor))]">
        <div class="grid gap-7 grid-cols-[repeat(auto-fit,_minmax(260px,_1fr))] py-16">
            <!-- column 1 -->
            <div class="space-y-6">
                <figure>
                    <img src="/images/TravelSassLogoPng.png" alt="" srcset="" />
                </figure>
                <div class="space-y-5">
                    <div
                        class="flex items-center gap-2 text-sm text-[rgb(var(--footerTextColor))]"
                    >
                        <span
                            class="inline-block align-middle text-[rgb(var(--footerTextColor))]"
                        >
                            <PhoneSvg />
                        </span>
                        <p>(+12) 123 456 7890</p>
                    </div>
                    <div
                        class="flex items-center gap-2 text-sm text-[rgb(var(--footerTextColor))]"
                    >
                        <span
                            class="inline-block align-middle "
                        >
                            <EmailSvg />
                        </span>
                        <p>email@companyname.com</p>
                    </div>
                    <div
                        class="flex items-center gap-2 text-sm text-[rgb(var(--footerTextColor))]"
                    >
                        <span
                            class="inline-block align-middle "
                        >
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                width="20"
                                height="21"
                                viewBox="0 0 20 21"
                                fill="none"
                            >
                                <path
                                    d="M9.99998 11.7492C11.3807 11.7492 12.5 10.6299 12.5 9.24919C12.5 7.86847 11.3807 6.74919 9.99998 6.74919C8.61927 6.74919 7.49998 7.86847 7.49998 9.24919C7.49998 10.6299 8.61927 11.7492 9.99998 11.7492Z"
                                    stroke="white"
                                    stroke-width="1.5"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                                <path
                                    d="M9.99998 19.2492C13.3333 15.9159 16.6666 12.9311 16.6666 9.24919C16.6666 5.56729 13.6819 2.58252 9.99998 2.58252C6.31808 2.58252 3.33331 5.56729 3.33331 9.24919C3.33331 12.9311 6.66665 15.9159 9.99998 19.2492Z"
                                    stroke="white"
                                    stroke-width="1.5"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>
                        </span>
                        <p>
                            G.P.O. Box:12589, Chandol Marg 2, Bishalnagar,
                            Kathmandu, Nepal
                        </p>
                    </div>
                </div>
            </div>
            <!-- column 2 -->
             <div class="">
                <div class="space-y-6">
                    <h2 class="widget-title text-2xl">Top Destinations</h2>
                    <ul class="footer-menu text-[rgb(var(--footerTextColor))] space-y-5">
                        <li>
                            <a href="#" class="hover:text-[rgb(var(--primary-color-100))]">Everest Region</a>
                        </li>
                        <li>
                            <a href="#" class="hover:text-[rgb(var(--primary-color-100))]">Annapurna Region</a>
                        </li>
                        <li>
                            <a href="#" class="hover:text-[rgb(var(--primary-color-100))]">Langtang Region</a>
                        </li>
                        <li>
                            <a href="#" class="hover:text-[rgb(var(--primary-color-100))]">Short Trekking</a>
                        </li>
                        <li>
                            <a href="#" class="hover:text-[rgb(var(--primary-color-100))]">Newly Opened Trails</a>
                        </li>
                    </ul>
                </div>
             </div>
        </div>
        <div class="py-10 border-y  border-white/80">
            <div class="grid gap-7 grid-cols-[repeat(auto-fit,_minmax(260px,_1fr))]">
                <!-- //recommended -->
                <div class="space-y-6">
                    <label for="" class="text-2xl font-semibold">Recommended on:</label>
                    <div class="flex items-center gap-4">
                        <figure class="basis-[110px]">
                            <img src="/images/TravelSassLogoPng.png" alt="">
                        </figure>
                        <figure class="basis-[110px]">
                            <img src="/images/TravelSassLogoPng.png" alt="">
                        </figure>
                        <figure class="basis-[110px]">
                            <img src="/images/TravelSassLogoPng.png" alt="">
                        </figure>
                        <figure class="basis-[110px]">
                            <img src="/images/TravelSassLogoPng.png" alt="">
                        </figure>
                    </div>
                </div>
                 <!-- Affiliated With: -->
                <div class="space-y-6">
                    <label for="" class="text-2xl font-semibold">Affiliated With:</label>
                    <div class="flex items-center gap-4">
                        <figure class="basis-7" >
                            <img src="/images/travelLogo.svg" alt="">
                        </figure>
                        <figure class="basis-7">
                            <img src="/images/travelLogo.svg" alt="">
                        </figure>
                        <figure class="basis-7">
                            <img src="/images/travelLogo.svg" alt="">
                        </figure>
                        <figure class="basis-7">
                            <img src="/images/travelLogo.svg" alt="">
                        </figure>
                    </div>
                </div>

                <!-- Follow Us: -->
                <div class="space-y-6">
                    <label for="" class="text-2xl font-semibold">Follow Us:</label>
                    <div class="flex items-center gap-4">
                        <figure class="basis-7" >
                            <img src="/images/travelLogo.svg" alt="">
                        </figure>
                        <figure class="basis-7">
                            <img src="/images/travelLogo.svg" alt="">
                        </figure>
                        <figure class="basis-7">
                            <img src="/images/travelLogo.svg" alt="">
                        </figure>
                        <figure class="basis-7">
                            <img src="/images/travelLogo.svg" alt="">
                        </figure>
                    </div>
                </div>

            </div>
        </div>
    </div>
</template>
<style>
footer{
    --footerTextColor: #fff;
    --footerBgColor: #000;
}
</style>
