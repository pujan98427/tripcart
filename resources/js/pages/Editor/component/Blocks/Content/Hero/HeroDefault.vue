<script lang="ts" setup>
import { reactive, computed, watch } from "vue";
import EditorSelection from "../../Selection/EditorSelection.vue";
import HikingSvg from "@/svgs/HikingSvg.vue";
import NavigationPointerSvg from "@/svgs/NavigationPointerSvg.vue";
import BankNoteSvg from "@/svgs/BankNoteSvg.vue";
import SearchSvg from "@/svgs/SearchSvg.vue";
import CalendarCheckSvg from "@/svgs/CalendarCheckSvg.vue";
import ClockSvg from "@/svgs/ClockSvg.vue";

interface PropsInterface {
    name: string;
    index: string | number;
    userBlockId: number;
    layout_settings: Object;
    style_settings: Object;
}
interface Styles {
    textAlignment: string;
    headingFontSize: string;
    descriptionFontSize: string;
    selector: string;
    animation: string;
    animationSpeed: string;
    animationDelay: string;
}
const props = withDefaults(defineProps<PropsInterface>(), {
    name: "Default Section",
    index: 0,
    userBlockId: null,
    layout_settings: null,
    style_settings: null,
});

// Helper function to safely get values from props
const getPropValue = (type: 'layout' | 'style', index: number, option?: string) => {
    const settings = type === 'layout' ? props.layout_settings : props.style_settings;
    if (!settings || !settings[index]) return null;
    
    if (option && settings[index].options) {
        return settings[index].options[option]?.value;
    }
    return settings[index].value;
};

const styles = reactive<Styles>({
    textAlignment: getPropValue('style', 0) || "left",
    headingFontSize: (getPropValue('style', 1, 'title') || 16) + "px",
    descriptionFontSize: (getPropValue('style', 1, 'description') || 16) + "px",
    selector: ".hero-section",
    animation: getPropValue('style', 2) || 'none',
    animationSpeed: getPropValue('style', 3) || 'none',
    animationDelay: getPropValue('style', 4) || 'none',
});

// Add computed properties for layout values
const layoutType = computed(() => getPropValue('layout', 0));
const videoContent = computed(() => getPropValue('layout', 0, 'video'));
const imageContent = computed(() => getPropValue('layout', 0, 'image'));
const title = computed(() => getPropValue('layout', 1));
const description = computed(() => getPropValue('layout', 2));
const buttonLabel = computed(() => getPropValue('layout', 3));
const buttonUrl = computed(() => getPropValue('layout', 4));
const showSearch = computed(() => getPropValue('layout', 5));

watch(props, () => {
    styles.textAlignment = getPropValue('style', 0) || "left";
    styles.headingFontSize = (getPropValue('style', 1, 'title') || 16) + "px";
    styles.descriptionFontSize = (getPropValue('style', 1, 'description') || 16) + "px";
    styles.animation = getPropValue('style', 2) || 'none';
    styles.animationSpeed = getPropValue('style', 3) || 'none';
    styles.animationDelay = getPropValue('style', 4) || 'none';
}, { deep: true });
// const getYouTubeVideoId = (url) => {
//     const match = url.match(/(?:youtube\.com\/(?:embed|watch\?v=|v\/|.+\?v=|.+\/)|youtu\.be\/)([^"&?\/\s]{11})/);
//     return match ? match[1] : null;
// };

const autoplayVideo = computed(() => {
    let iframeCode = getPropValue('layout', 0, 'video');
    let doc = new DOMParser().parseFromString(iframeCode, "text/html");
    let iframe = doc.querySelector("iframe");

    if (iframe) {
        let src = iframe.src;

        // Check if the src contains 'youtube' or 'vimeo'
        if (src.includes("youtube")) {
            let videoId = src.split("/").pop().split("?")[0];
            src = src.includes("?")
                ? `${src}&mute=1&autoplay=1&loop=1&playlist=${videoId}`
                : `${src}?mute=1&autoplay=1&loop=1&playlist=${videoId}`;
        } else if (src.includes("vimeo")) {
            src = src.includes("?")
                ? `${src}&autoplay=true&loop=true&muted=true`
                : `${src}?autoplay=true&loop=true&muted=true`;
        }

        iframe.src = src;

        // Ensure the iframe has the allow-scripts permission
        let sandbox = iframe.getAttribute("sandbox") || "";
        if (
            !sandbox.includes(
                "allow-scripts allow-same-origin allow-presentation",
            )
        ) {
            sandbox += "allow-scripts allow-same-origin allow-presentation";
        }
        iframe.setAttribute("sandbox", sandbox.trim());

        return iframe.outerHTML;
    }

    return iframeCode;
});
const overlayComputed = computed(() => {
    const opacity = props.layout_settings?.[0]?.options?.image?.opacity || 80;
    if (styles.textAlignment == "left") {
        return {
            backgroundImage: `linear-gradient(90deg, rgba(0,0,0,${opacity/100}) 0%, rgba(0,0,0,0) 69.03%)`,
        };
    } else if (styles.textAlignment == "center") {
        return {
            backgroundColor: `rgba(0,0,0,${opacity/100})`,
        };
    } else if (styles.textAlignment == "right") {
        return {
            backgroundImage: `linear-gradient(270deg, rgba(0,0,0,${opacity/100}) 0%, rgba(0,0,0,0) 69.03%)`,
        };
    } else {
        return {
            backgroundImage: `linear-gradient(90deg, rgba(0,0,0,${opacity/100}) 0%, rgba(0,0,0,0) 69.03%)`,
        };
    }
});
</script>

<template>
    <component :is="'style'">
        #userBlockLayout-{{ index }}{ --headingFontSize:{{
            styles.headingFontSize
        }}; --descriptionFontSize:{{ styles.descriptionFontSize }}; }
        {{ getPropValue('style', 5) }}
    </component>

    <div
        aria-labelledby="hero-section"
        class="mx-auto relative hero-section hero-default scroll-mt-12"
        :alignment="styles.textAlignment"
    >
        <div class="relative overflow-hidden">
            <div class="absolute inset-0">
                <template v-if="layoutType === 'video'">
                    <div
                        v-if="videoContent"
                        v-html="autoplayVideo"
                        class="aspect-[16/9] max-xl:h-full object-cover object-center hero-video-wrapper"
                    ></div>

                    <img
                        v-else
                        src="/images/static/hero_bg.jpg"
                        alt="tripcart static hero banner image"
                        class="object-cover w-full h-full mx-auto hero-image-wrapper"
                    />
                </template>
                <template v-else-if="layoutType === 'image'">
                    <img
                        :src="imageContent?.path"
                        :alt="imageContent?.alt_text"
                        v-if="imageContent"
                        class="object-cover w-full h-full mx-auto hero-image-wrapper"
                    />

                    <img
                        v-else
                        src="/images/static/hero_bg.jpg"
                        alt="tripcart static hero banner image"
                        class="object-cover w-full h-full mx-auto hero-image-wrapper"
                    />
                </template>
                <div
                    class="bg-[rgba(var(--primary-color-90),1)] w-full h-full"
                    v-else
                ></div>
            </div>
            <!-- class="relative bg-[linear-gradient(90deg,rgba(0,0,0,0.8)_0%,rgba(0,0,0,0)_69.03%)]" 
            :class="'relative bg-[linear-gradient(90deg,rgba(0,0,0,0.8)_0%,rgba(0,0,0,0)_'+props.layout_settings[0].options['image'].opacity+')]'"
            -->
            <div
                class="relative bg-overlay"
                :style="
                    layoutType === 'image' ||
                    layoutType === 'video'
                        ? overlayComputed
                        : ''
                "
            >
                <div
                    class="relative container-1320 mx-auto pb-[100px] pt-[60px] md:pt-[170px]"
                    :class="
                        layoutType === 'video'
                            ? 'md:pb-[220px]'
                            : 'md:pb-[276px]'
                    "
                >
                    <!-- alignment default class text-left for left align, center align:text-center mx-auto, ml-auto text-right -->
                    <div class="relative max-w-[634px] hero-alignment" style="">
                        <h2
                            class="!text-white text-5xl md:[font-size:var(--headingFontSize,64px)]  font-bold md:leading-[1.18] title"
                            :class="[styles.animation !== 'none' ? `${styles.animation}-animation animation-duration-${styles.animationSpeed}` : '', ]"
                            :style="styles.animation !== 'none' ? {
                                '--animation-delay': `${parseFloat(styles.animationDelay)*0}ms`
                            } : {}"
                            v-if="title"
                        >
                            {{ title }}
                        </h2>
                        <p
                            class="text-base md:[font-size:var(--descriptionFontSize,22px)] mt-6 text-white description"
                            :class="[styles.animation !== 'none' ? `${styles.animation}-animation animation-duration-${styles.animationSpeed}` : '', ]"
                            :style="styles.animation !== 'none' ? {
                                '--animation-delay': `${parseFloat(styles.animationDelay)*1}ms`
                            } : {}"
                            v-if="description"
                        >
                            {{ description }}
                        </p>
                        <a
                            v-if="buttonLabel"
                            class="inline-block px-10 text-tc_sm py-3.5 mt-8 rounded font-semibold bg-[rgb(var(--white-color))] text-[rgb(var(--base-color-80))] hover:text-[rgb(var(--white-color))] hover:bg-[rgb(var(--primary-color-100))] outline-btn"
                            :class="[styles.animation !== 'none' ? `${styles.animation}-animation animation-duration-${styles.animationSpeed}` : '', ]"
                            :style="styles.animation !== 'none' ? {
                                '--animation-delay': `${parseFloat(styles.animationDelay)*2}ms`
                            } : {}"
                            :target="buttonUrl ? '_blank' : '_self'"
                            :href="buttonUrl || 'javascript:void(0);'"
                        >
                            {{ buttonLabel }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div
            class="-mt-[46px] px-4 relative"
            v-if="showSearch"
        >
            <div
                class="shadow-15 bg-white max-w-[1098px] mx-auto md:flex md:items-center p-4 rounded-2xl"
                :class="[styles.animation !== 'none' ? `${styles.animation}-animation animation-duration-${styles.animationSpeed}` : '', ]"
                :style="styles.animation !== 'none' ? {
                    '--animation-delay': `${parseFloat(styles.animationDelay)*3}ms`
                } : {}"
            >
                <div
                    class="flex items-center flex-1 md:border-r border-b md:border-b-0 pb-3 mb-3 md:pb-0 md:mb-0 md:pr-0 md:mr-3 border-base-30 search-item"
                >
                    <span class="text-base-50">
                        <NavigationPointerSvg />
                    </span>
                    <select
                        id=""
                        class="w-full sass-ui text-tc_sm openInput pl-2 opacity-100"
                        disabled
                        name=""
                    >
                        <option>Destinations</option>
                        <option>Nepal</option>
                        <option>Illam</option>
                        <option>Kathmandu</option>
                    </select>
                </div>
                <div
                    class="flex items-center flex-1 md:border-r border-b md:border-b-0 pb-3 mb-3 md:pb-0 md:mb-0 md:pr-0 md:mr-3 border-base-30 search-item"
                >
                    <span class="text-base-50">
                        <HikingSvg />
                    </span>
                    <select
                        id=""
                        class="w-full text-tc_sm sass-ui openInput pl-2 opacity-100"
                        disabled
                        name=""
                    >
                        <option>Activities</option>
                        <option>Hiking</option>
                        <option>Skiing</option>
                        <option>Ride</option>
                    </select>
                </div>
                <div
                    class="flex items-center flex-1 md:border-r border-b md:border-b-0 pb-3 mb-3 md:pb-0 md:mb-0 md:pr-0 md:mr-3 border-base-30 search-item"
                >
                    <span class="text-base-50">
                        <BankNoteSvg />
                    </span>
                    <select
                        id=""
                        class="w-full text-tc_sm sass-ui openInput pl-2 opacity-100"
                        disabled
                        name=""
                    >
                        <option>Budget</option>
                        <option>Hiking</option>
                        <option>Skiing</option>
                        <option>Ride</option>
                    </select>
                </div>
                <div
                    class="flex items-center flex-1 md:border-r border-b md:border-b-0 pb-3 mb-3 md:pb-0 md:mb-0 md:pr-0 md:mr-3 border-base-30 search-item"
                >
                    <span class="text-base-50">
                        <ClockSvg />
                    </span>
                    <select
                        id=""
                        class="w-full text-tc_sm sass-ui outline-none border-0 openInput pl-2 opacity-100"
                        disabled
                        name=""
                    >
                        <option>Duration</option>
                        <option>Hiking</option>
                        <option>Skiing</option>
                        <option>Ride</option>
                    </select>
                </div>

                <div
                    class="flex items-center flex-1 pb-3 mb-3 md:pb-0 md:mb-0 md:pr-0 md:mr-3"
                >
                    <span class="text-base-50">
                        <CalendarCheckSvg />
                    </span>
                    <select
                        id=""
                        class="w-full text-tc_sm sass-ui outline-none border-0 openInput pl-2 opacity-100"
                        disabled
                        name=""
                    >
                        <option>Date</option>
                        <option>July 2025</option>
                        <option>Aug 2025</option>
                        <option>Sept 2025</option>
                    </select>
                </div>
                <div class="flex items-center basis-[57px]">
                    <button
                        class="flex justify-center items-center transition duration-300 ease-in-out text-white p-[17px] w-full md:w-auto rounded bg-gradient-custom"
                    >
                        <SearchSvg />
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
<style>
.hero-section iframe {
    width: 100%;
    height: 100%;
    display: flex;
    border: 0;
    margin: 0;
}

.hero-alignment[alignment="left"] .hero-alignment {
    text-align: left;
}
.hero-section[alignment="center"] .hero-alignment {
    margin: 0 auto;
    text-align: center;
}
.hero-section[alignment="right"] .hero-alignment {
    margin-left: auto;
    text-align: right;
}
.bg-gradient-custom {
    background: linear-gradient(rgba(0, 0, 0, 0), rgb(var(--primary-color-100))),
        linear-gradient(
            rgb(var(--primary-color-100)),
            rgb(var(--primary-color-100))
        );
}

.bg-gradient-custom:hover {
    background: linear-gradient(
            rgba(0, 0, 0, 0.2),
            rgb(var(--primary-color-100))
        ),
        linear-gradient(
            rgb(var(--primary-color-100)),
            rgb(var(--primary-color-100))
        );
}
</style>