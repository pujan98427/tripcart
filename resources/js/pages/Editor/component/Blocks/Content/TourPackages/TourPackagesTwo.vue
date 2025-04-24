<script lang="ts" setup>
import { onMounted, reactive, ref, watch } from "vue";
import axios from "axios";
import { getTrip } from "@/services/editor";
import CrownSvg from "@/svgs/CrownSvg.vue";

interface PropsInterface {
    name: string;
    index: string | number;
    userBlockId: number;
    layout_settings: Object;
    style_settings: Object;
}
interface Style {
    sectionBackgroundColor: string;
    batchBackgroundColor: string;
    buttonType: string;
    animation: string;
    animationSpeed: string;
    animationDelay: string;
    cardAnimation: string;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    name: "Default Section",
    index: 0,
    userBlockId: null,
    layout_settings: null,
    style_settings: null,
});

const tripsData = ref([]);
const showDummyData = ref(true);
const currency = ref(null);
const roundOffDiscount = ref(0);
const defaultLayoutSettings = ref([
    {
        type: "text",
        name: "title",
        text: "Title",
        value: "Our Best Selling Tours",
        classes: "my-2",
    },
    {
        type: "description",
        name: "description",
        text: "Description",
        value: "You can change this section from Website Settings > Website Builder > Tour Packages.",
        classes: "border-b my-4",
    },
    {
        type: "slider",
        name: "no_of_trips",
        text: "No of Tours",
        value: 6,
        default: 6,
        classes: "my-4",
    },
    {
        type: "select",
        name: "trips_filter",
        text: "Tours Filter",
        value: "latest_tours",
        options: ["latest_tours", "tours_on_discount", "choose_tours"],
        trips_id: null,
        classes: "border-b my-4",
    },
    {
        type: "text",
        name: "button_label",
        text: "Button Label",
        value: "View All Packages",
        classes: "my-2",
    },
    {
        type: "url",
        name: "button_url",
        text: "Button URL",
        value: null,
        classes: "border-b my-4",
    },
]);
const defaultStyleSettings = ref([
    {
        type: "selection_option",
        text: "Button Type",
        name: "button_type",
        value: "ghost",
        options: {
            filled: {
                text: "Filled",
                value: null,
            },
            ghost: {
                text: "Ghost",
                value: null,
            },
        },
        classes: "border-b my-4",
    },
    {
        type: "color_picker",
        text: "Background Color",
        name: "background_color",
        value: "#F2F7FC",
        default: "#F2F7FC",
        classes: "py-3",
    },
    {
        type: "color_picker",
        text: "Discount Batch",
        name: "discount_batch",
        value: "#FF754C",
        default: "#FF754C",
        classes: "border-b my-4",
    },
    {
        type: "select",
        name: "animation",
        text: "Animation",
        value: "none",
        options: ["none",
            "slide_up_fade_in",
            "slide_down_fade_in",
            "slide_left_fade_in",
            "slide_right_fade_in",
            "clip_in",
            "zoom_in",
            "zoom_out",
            "zoom_in_up",
            "zoom_in_down",
            "zoom_in_left",
            "zoom_in_right",
            "zoom_out_up",
            "zoom_out_down",
            "zoom_out_left",
            "zoom_out_right",
            "flip_left",
            "flip_right",
            "flip_up",
            "flip_down"],
        classes: "mt-4"
    },
    {
        type: "selection_option",
        name: "animation_speed",
        text: "Animation Speed",
        value: "slow",
        options: {
            slow : {
                text: "Slow",
                value: "slow"
            },
            medium : {
                text: "Medium",
                value: "medium"
            },
            fast : {
                text: "Fast",
                value: "fast"
            },
        },
        classes: "mt-4"
    },
    {
        type: "select",
        name: "animation_delay",
        text: "Animation Delay",
        value: "none",
        options: ["none",
            "100ms",
            "200ms",
            "300ms",
            "400ms",
            "500ms",],
        classes: "mt-4"
    },
    {
        type: "select",
        name: "card_animation",
        text: "Card Animation",
        value: "none",
        options: ["none",
            "slide_up_fade_in",
            "slide_down_fade_in",
            "slide_left_fade_in",
            "slide_right_fade_in",
            "clip_in",
            "zoom_in",
            "zoom_out",
            "zoom_in_up",
            "zoom_in_down",
            "zoom_in_left",
            "zoom_in_right",
            "zoom_out_up",
            "zoom_out_down",
            "zoom_out_left",
            "zoom_out_right",
            "flip_left",
            "flip_right",
            "flip_up",
            "flip_down"],
        classes: "mt-4"
    },
    {
        name: "custom_css",
        type: "custom_css",
        text: "Custom CSS",
        value: null,
        classes: "",
    },
]);

const styles = reactive<Style>({
    sectionBackgroundColor:
        props.style_settings &&
        props.style_settings[1] &&
        props.style_settings[1].value
            ? props.style_settings[1].value
            : "#f2f7fc",
    batchBackgroundColor:
        props.style_settings &&
        props.style_settings[2] &&
        props.style_settings[2].value
            ? props.style_settings[2].value
            : "#FF754C",
    buttonType:
        props.style_settings &&
        props.style_settings[0] &&
        props.style_settings[0].value
            ? props.style_settings[0].value
            : "filled",
    animation: props.style_settings && props.style_settings[3] && props.style_settings[3].value ? props.style_settings[3].value : 'none',
    animationSpeed: props.style_settings && props.style_settings[4] && props.style_settings[4].value ? props.style_settings[4].value : 'slow',
    animationDelay: props.style_settings && props.style_settings[5] && props.style_settings[5].value ? props.style_settings[5].value : 'none',
    cardAnimation: props.style_settings && props.style_settings[6] && props.style_settings[6].value ? props.style_settings[6].value : 'none',
});

watch(props, () => {
    showDummyData.value = false;
    styles.sectionBackgroundColor =
        props.style_settings &&
        props.style_settings[1] &&
        props.style_settings[1].value
            ? props.style_settings[1].value
            : "#f2f7fc";
    styles.batchBackgroundColor =
        props.style_settings &&
        props.style_settings[2] &&
        props.style_settings[2].value
            ? props.style_settings[2].value
            : "#FF754C";
    styles.buttonType =
        props.style_settings &&
        props.style_settings[0] &&
        props.style_settings[0].value
            ? props.style_settings[0].value
            : "filled";
    styles.animation = props.style_settings && props.style_settings[3] && props.style_settings[3].value ? props.style_settings[3].value : 'none';
    styles.animationSpeed = props.style_settings && props.style_settings[4] && props.style_settings[4].value ? props.style_settings[4].value : 'slow';
    styles.animationDelay = props.style_settings && props.style_settings[5] && props.style_settings[5].value ? props.style_settings[5].value : 'none';
    styles.cardAnimation = props.style_settings && props.style_settings[6] && props.style_settings[6].value ? props.style_settings[6].value : 'none';
    getTripsData();
}, { deep: true });

onMounted(() => {
    if (
        JSON.stringify(props.layout_settings) !==
        JSON.stringify(defaultLayoutSettings.value)
    ) {
        showDummyData.value = false;
    }
    if (
        JSON.stringify(props.style_settings) !==
        JSON.stringify(defaultStyleSettings.value)
    ) {
        showDummyData.value = false;
    }
    getTripsData();
});

const getTripsData = async () => {
    try {
        const response = await getTrip({
            layout_settings: props.layout_settings,
        });
        tripsData.value = response.data.trips;
        currency.value = response.data.currency;
        roundOffDiscount.value = response.data.roundOffDiscount;
        tripsData.value.forEach((trip) => {
            trip.showMoreDestination = false;
        });
    } catch (error) {
        console.warn(error.message);
    }
};
function showMoreDestinations(index) {
    tripsData.value[index].showMoreDestination =
        !tripsData.value[index].showMoreDestination;
}
</script>
<template>
    <component :is="'style'">
        #userBlockLayout-{{ index }} .tour-package-section{
        --sectionBackgroundColor: {{ styles.sectionBackgroundColor }};
        --batchBackgroundColor:{{ styles.batchBackgroundColor }}; }
        {{ props.style_settings[7] ? props.style_settings[7].value : "" }}
    </component>
    <div class="m-[var(--section-spacing)] relative tour-package-section">
        <div
            class="bg-[var(--sectionBackgroundColor)] mx-5 rounded-[32px] py-8 md:py-24 relative"
        >
            <div class="container-1320 mx-auto">
                <h2
                    class="text-center text-tc_5xl section-title max-w-[870px] mx-auto"
                    :class="[styles.animation !== 'none' ? `${styles.animation}-animation animation-duration-${styles.animationSpeed}` : '', ]"
                    :style="styles.animation !== 'none' ? {
                        '--animation-delay': `${parseFloat(styles.animationDelay)*0}ms`
                    } : {}"
                    v-if="
                        props.layout_settings &&
                        props.layout_settings[0] &&
                        props.layout_settings[0].value
                    "
                >
                    {{ props.layout_settings[0].value }}
                </h2>
                <p
                    class="mt-2 md:mt-4 text-center lg:text-tc_lg font-medium section-description max-w-[870px] mx-auto"
                    :class="[styles.animation !== 'none' ? `${styles.animation}-animation animation-duration-${styles.animationSpeed}` : '', ]"
                    :style="styles.animation !== 'none' ? {
                        '--animation-delay': `${parseFloat(styles.animationDelay)*1}ms`
                    } : {}"
                    v-if="
                        props.layout_settings &&
                        props.layout_settings[1] &&
                        props.layout_settings[1].value
                    "
                >
                    {{ props.layout_settings[1].value }}
                </p>
            </div>
            <div
                class="container-1320 mx-auto flex flex-wrap justify-center gap-14 sm:gap-x-[22px] sm:gap-y-16 mt-14"
            >
                <template v-if="showDummyData">
                    <div
                        v-for="item in props.layout_settings &&
                        props.layout_settings[2] &&
                        props.layout_settings[2].value
                            ? props.layout_settings[2].value
                            : 6"
                        class="bg-white border sm:max-w-[calc(50%_-_15px)] lg:max-w-[calc(33.33%_-_15px)] w-full border-base-30 rounded-2xl transition-all ease-in-out"
                        :class="[styles.cardAnimation !== 'none' ? `${styles.cardAnimation}-animation animation-duration-${styles.animationSpeed}` : '', ]"
                        :style="styles.cardAnimation !== 'none' ? {
                            '--animation-delay': `${parseFloat(styles.animationDelay)*(item+2)}ms`
                        } : {}"
                    >
                        <figure
                            class="relative px-4 rounded-2xl -mt-6 before:contents-[''] before:absolute before:rounded-2xl before:top-0 before:left-0 before:right-0 before:bottom-0 before:bg-[linear-gradient(180deg,_rgba(0,_0,_0,_0.00)_69.43%,_rgba(0,_0,_0,_0.80)_100%)]"
                        >
                            <img
                                src="/images/blocks/blog/blog-3.jpg"
                                alt="tour fallback-image"
                                class="rounded-2xl aspect-[4/3] tour-thumbnail shadow-[0px_24px_16px_-16px_rgba(0,_0,_0,_0.32)]"
                            />
                            <!-- bg-[linear-gradient(30.59deg,_#E38415_20.8%,_#F59F18_84.66%)] -->
                            <div
                                class="absolute -top-4 right-[40px] z-[1] h-[90px] w-[90px] overflow-hidden before:-top-0.5 before:right-[5px] before:border-l-transparent before:absolute before:-z-[0] before:content-[''] before:border-[5px] after:bottom-[5px] after:border-l-transparent after:left-[-3px] after:absolute after:-z-[1] after:content-[''] after:border-[5px] after:border-[var(--batchBackgroundColor)] before:border-[var(--batchBackgroundColor)] after:[filter:brightness(0.8)] before:[filter:brightness(0.8)] tour-badge"
                            >
                                <p
                                    class="pointed-clip rounded-t-md text-[12px] font-semibold text-center w-[64px] text-[rgb(var(--white-color))] py-[8px] bg-[var(--batchBackgroundColor)] leading-3"

                                >
                                    20% Off
                                </p>
                            </div>
                        </figure>
                        <div class="px-6 pt-4 pb-8">
                            <div class="inline-flex items-center dest-list">
                                <a
                                    class="hover:text-[rgb(var(--primary-color-100))]"
                                    href="javascript:void();"
                                    >Solukhumbu</a
                                >,
                                <a
                                    class="hover:text-[rgb(var(--primary-color-100))]"
                                    href="javascript:void();"
                                    >Nepal</a
                                >
                            </div>
                            <h3 class="text-xl mt-2">
                                <a
                                    class="hover:text-[rgb(var(--primary-color-100))]"
                                    href="javascript:void();"
                                    >Everest Base Camp Trek Without Lukla
                                    Flight</a
                                >
                            </h3>
                            <div class="mt-6">
                                <ul
                                    class="flex items-center gap-4 flex-wrap [&>*:not(:first-child)]:before-[''] [&>*:not(:first-child)]:before:w-1.5 [&>*:not(:first-child)]:before:h-1.5 [&>*:not(:first-child)]:before:bg-[#DADADA] [&>*:not(:first-child)]:before:rounded-full [&>*:not(:first-child)]:before:mr-4"
                                >
                                    <li
                                        class="inline-flex text-tc_sm items-center flex-nowrap"
                                    >
                                        <span
                                            class="inline-flex items-center gap-2 duration"
                                        >
                                            <span class="icon"
                                                ><svg
                                                    fill="none"
                                                    height="20"
                                                    viewBox="0 0 20 20"
                                                    width="20"
                                                    xmlns="http://www.w3.org/2000/svg"
                                                >
                                                    <g
                                                        clip-path="url(#clip0_2255_765)"
                                                    >
                                                        <path
                                                            d="M10.0013 5.00008V10.0001L13.3346 11.6667M18.3346 10.0001C18.3346 14.6025 14.6037 18.3334 10.0013 18.3334C5.39893 18.3334 1.66797 14.6025 1.66797 10.0001C1.66797 5.39771 5.39893 1.66675 10.0013 1.66675C14.6037 1.66675 18.3346 5.39771 18.3346 10.0001Z"
                                                            stroke="currentcolor"
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            stroke-width="1.67"
                                                        />
                                                    </g>
                                                    <defs>
                                                        <clipPath
                                                            id="clip0_2255_765"
                                                        >
                                                            <rect
                                                                fill="white"
                                                                height="20"
                                                                width="20"
                                                            />
                                                        </clipPath>
                                                    </defs>
                                                </svg>
                                            </span>
                                            5 Days
                                        </span>
                                    </li>
                                    <li
                                        class="inline-flex text-tc_sm items-center flex-nowrap"
                                    >
                                        <span
                                            class="inline-flex items-center gap-2 total-pax"
                                        >
                                            <span class="icon">
                                                <svg
                                                    fill="none"
                                                    height="20"
                                                    viewBox="0 0 20 20"
                                                    width="20"
                                                    xmlns="http://www.w3.org/2000/svg"
                                                >
                                                    <path
                                                        d="M13.3346 2.8898C14.5694 3.50343 15.418 4.77762 15.418 6.25C15.418 7.72238 14.5694 8.99657 13.3346 9.6102M15.0013 13.972C16.2608 14.5419 17.3951 15.4708 18.3346 16.6667M1.66797 16.6667C3.29004 14.6021 5.49228 13.3333 7.91797 13.3333C10.3437 13.3333 12.5459 14.6021 14.168 16.6667M11.668 6.25C11.668 8.32107 9.98904 10 7.91797 10C5.8469 10 4.16797 8.32107 4.16797 6.25C4.16797 4.17893 5.8469 2.5 7.91797 2.5C9.98904 2.5 11.668 4.17893 11.668 6.25Z"
                                                        stroke="currentcolor"
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        stroke-width="1.67"
                                                    />
                                                </svg>
                                            </span>
                                            5 People</span
                                        >
                                    </li>
                                    <li
                                        class="inline-flex text-tc_sm items-center flex-nowrap"
                                    >
                                        <span
                                            class="inline-flex items-center gap-2 difficulty-level"
                                        >
                                            <span class="icon">
                                                <svg
                                                    fill="none"
                                                    height="20"
                                                    viewBox="0 0 20 20"
                                                    width="20"
                                                    xmlns="http://www.w3.org/2000/svg"
                                                >
                                                    <path
                                                        d="M18.3346 10.0001C18.3346 14.6025 14.6037 18.3334 10.0013 18.3334C5.39893 18.3334 1.66797 14.6025 1.66797 10.0001M18.3346 10.0001C18.3346 5.39771 14.6037 1.66675 10.0013 1.66675M18.3346 10.0001H16.2513M1.66797 10.0001C1.66797 5.39771 5.39893 1.66675 10.0013 1.66675M1.66797 10.0001H3.7513M10.0013 1.66675V3.75008M15.9 4.16675L11.2512 8.75008M15.9 15.8988L15.7301 15.7289C15.1536 15.1523 14.8653 14.8641 14.5289 14.658C14.2307 14.4752 13.9055 14.3405 13.5654 14.2589C13.1818 14.1668 12.7741 14.1668 11.9588 14.1668L8.04377 14.1668C7.22847 14.1668 6.82082 14.1668 6.43719 14.2589C6.09707 14.3405 5.77193 14.4752 5.47369 14.658C5.1373 14.8641 4.84905 15.1524 4.27255 15.7289L4.10266 15.8988M4.10266 4.16675L5.5497 5.61379M11.668 10.0001C11.668 10.9206 10.9218 11.6667 10.0013 11.6667C9.08083 11.6667 8.33464 10.9206 8.33464 10.0001C8.33464 9.07961 9.08083 8.33341 10.0013 8.33341C10.9218 8.33341 11.668 9.07961 11.668 10.0001Z"
                                                        stroke="currentcolor"
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        stroke-width="1.67"
                                                    />
                                                </svg> </span
                                            >Medium
                                        </span>
                                    </li>
                                </ul>
                            </div>
                            <div
                                class="border-t border-base-20 separator my-6"
                            ></div>
                            <div class="">
                                <a
                                    href="#"
                                    class="inline-block group rounded block w-full text-center font-medium transition-all border-2 hover:text-[rgb(var(--primary-color-100))] bg-[rgb(var(--primary-color-100))] hover:bg-transparent text-white border-[rgb(var(--primary-color-100))] py-3.5 px-6 tour-btn"
                                >
                                    View Details
                                </a>
                            </div>
                        </div>
                    </div>
                </template>
                <template v-else>
                    <div
                        v-for="(trip, index) in tripsData"
                        :key="index"
                        class="bg-white border sm:max-w-[calc(50%_-_15px)] lg:max-w-[calc(33.33%_-_15px)] w-full border-base-30 rounded-2xl transition-all ease-in-out"
                        :class="[styles.cardAnimation !== 'none' ? `${styles.cardAnimation}-animation animation-duration-${styles.animationSpeed}` : '', ]"
                        :style="styles.cardAnimation !== 'none' ? {
                            '--animation-delay': `${parseFloat(styles.animationDelay)*(index+2)}ms`
                        } : {}"
                    >
                        <figure
                            class="relative mx-4 rounded-2xl -mt-6 before:contents-[''] before:absolute before:rounded-2xl before:top-0 before:left-0 before:right-0 before:bottom-0 before:bg-[linear-gradient(180deg,_rgba(0,_0,_0,_0.00)_69.43%,_rgba(0,_0,_0,_0.80)_100%)]"
                        >
                            <img
                                v-if="trip.default_image"
                                :src="trip.default_image"
                                class="rounded-2xl aspect-[4/3] object-cover tour-thumbnail shadow-[0px_24px_16px_-16px_rgba(0,_0,_0,_0.32)]"
                                alt=""
                                srcset=""
                            />
                            <img
                                v-else
                                src="/images/blocks/blog/blog-3.jpg"
                                alt="tour fallback-image"
                                class="rounded-2xl aspect-[4/3] tour-thumbnail shadow-[0px_24px_16px_-16px_rgba(0,_0,_0,_0.32)]"
                            />
                            <div class="absolute bottom-0 left-0 right-0 p-4">
                                <span
                                    class="inline-flex items-end flex-wrap gap-2 flex-1 text-[rgb(var(--white-color))]"
                                >
                                    <strong
                                        class="text-tc_4xl selling-price"
                                        v-if="trip.default_price !== null"
                                    >
                                        {{ currency
                                        }}{{
                                            trip.default_price.selling_price
                                        }}</strong
                                    >

                                    <del
                                        class="text-tc_sm crossed-price"
                                        v-if="trip.default_price !== null"
                                    >
                                        {{ currency
                                        }}{{ trip.default_price.crossed_price }}
                                    </del>
                                </span>
                            </div>

                            <div
                                class="absolute -top-3 right-4"
                                v-if="
                                    trip.default_price &&
                                    trip.default_price.crossed_price &&
                                    trip.default_price.selling_price
                                "
                            >
                                <p
                                    v-if="roundOffDiscount == 1"
                                    class="pointed-clip rounded-t-md text-[12px] font-semibold text-center w-[64px] text-[rgb(var(--white-color))] pt-2 pb-3 bg-[var(--batchBackgroundColor)] tour-badge leading-3"
                                >
                                    {{
                                        Math.ceil(((trip.default_price.crossed_price -
                                                trip.default_price
                                                    .selling_price) *
                                                100) /
                                                trip.default_price
                                                    .crossed_price)
                                    }}% Off
                                </p>
                                <p
                                    v-else
                                    class="pointed-clip rounded-t-md text-[12px] font-semibold text-center w-[75px] pt-2 pb-3 text-[rgb(var(--white-color))] bg-[var(--batchBackgroundColor)] tour-badge leading-3"
                                >
                                    {{
                                        parseFloat(Number(((trip.default_price.crossed_price -
                                                    trip.default_price
                                                        .selling_price) *
                                                100) /
                                            trip.default_price
                                                .crossed_price).toFixed(2))
                                    }}% Off
                                </p>
                            </div>
                            <div
                                class="absolute -top-2.5 left-4 bg-[var(--batchBackgroundColor)] px-2.5 py-[5px] rounded-full tour-label max-w-[calc(100%-120px)]"
                                v-if="trip.tour_label"
                            >
                                <div class="flex items-center gap-1.5 text-center text-[12px] font-semibold text-[rgb(var(--white-color))] leading-3">
                                    <span class="flex-shrink-0">
                                        <CrownSvg />
                                    </span>
                                    <span class="truncate">{{ trip.tour_label }}</span>
                                </div>
                            </div>
                        </figure>
                        <div class="px-6 pt-4 pb-8">
                            <div
                                class="inline-flex items-center flex-wrap dest-list"
                            >
                                <a
                                    class="hover:text-[rgb(var(--primary-color-100))]"
                                    href="javascript:void();"
                                    v-for="(
                                        destination, destinationindex
                                    ) in trip.destinations.slice(0, 3)"
                                    :key="destinationindex"
                                    >{{ destinationindex === 0 ? "" : "," }}
                                    {{ destination }}</a
                                >

                                <transition-group
                                    appear
                                    enter-active-class="transition-opacity duration-500 "
                                    enter-from-class="opacity-0"
                                    enter-to-class="opacity-100"
                                    leave-active-class="transition-opacity duration-100"
                                    leave-from-class="opacity-100"
                                    leave-to-class="opacity-0 "
                                >
                                    <a
                                        v-if="
                                            trip.destinations.length > 3 &&
                                            trip.showMoreDestination
                                        "
                                        href="javascript:void(0);"
                                        v-for="(
                                            destination, destinationindex
                                        ) in trip.destinations.slice(3)"
                                        >{{
                                            destinationindex === 0 ? "" : ","
                                        }}
                                        {{ destination }}</a
                                    >
                                </transition-group>
                                <button
                                    v-if="trip.destinations.length > 3"
                                    class="text-[rgb(var(--primary-color-100))] ml-1 hover:text-[rgb(var(--primary-color-90))] font-normal"
                                    @click="showMoreDestinations(index)"
                                >
                                    <span v-if="!trip.showMoreDestination">
                                        +{{ trip.destinations.slice(3).length }}
                                        more
                                    </span>
                                    <span v-else> show less </span>
                                </button>
                            </div>
                            <h3 class="text-tc_lg mt-2 tour-title">
                                <a
                                    class="hover:text-[rgb(var(--primary-color-100))]"
                                    href="javascript:void();"
                                    >{{ trip.name }}</a
                                >
                            </h3>
                            <div class="mt-6">
                                <ul
                                    class="flex items-center gap-4 flex-wrap [&>*:not(:first-child)]:before-[''] [&>*:not(:first-child)]:before:w-1.5 [&>*:not(:first-child)]:before:h-1.5 [&>*:not(:first-child)]:before:bg-[#DADADA] [&>*:not(:first-child)]:before:rounded-full [&>*:not(:first-child)]:before:mr-4"
                                >
                                    <li
                                        class="inline-flex text-tc_sm items-center flex-nowrap"
                                        v-if="trip.duration_value_day || (trip.type=='single day' && (trip.hours || trip.minutes))"
                                    >
                                        <span
                                            class="inline-flex items-center gap-2 duration"
                                        >
                                            <span class="icon"
                                                ><svg
                                                    fill="none"
                                                    height="20"
                                                    viewBox="0 0 20 20"
                                                    width="20"
                                                    xmlns="http://www.w3.org/2000/svg"
                                                >
                                                    <g
                                                        clip-path="url(#clip0_2255_765)"
                                                    >
                                                        <path
                                                            d="M10.0013 5.00008V10.0001L13.3346 11.6667M18.3346 10.0001C18.3346 14.6025 14.6037 18.3334 10.0013 18.3334C5.39893 18.3334 1.66797 14.6025 1.66797 10.0001C1.66797 5.39771 5.39893 1.66675 10.0013 1.66675C14.6037 1.66675 18.3346 5.39771 18.3346 10.0001Z"
                                                            stroke="currentcolor"
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            stroke-width="1.67"
                                                        />
                                                    </g>
                                                    <defs>
                                                        <clipPath
                                                            id="clip0_2255_765"
                                                        >
                                                            <rect
                                                                fill="white"
                                                                height="20"
                                                                width="20"
                                                            />
                                                        </clipPath>
                                                    </defs>
                                                </svg>
                                            </span>
                                            <span v-if="trip.type=='single day'">
                                                {{ trip.hours?`${trip.hours} hrs`:'' }}
                                                {{ trip.minutes?`${trip.minutes} mins`:'' }}
                                            </span>
                                            <span v-else>
                                                {{ trip.duration_value_day }}
                                                {{ trip.duration_type
                                                }}{{
                                                    trip.duration_value_day > 1
                                                        ? "s"
                                                        : ""
                                                }}
                                            </span>
                                        </span>
                                    </li>
                                    <li
                                        class="inline-flex text-tc_sm items-center flex-nowrap"
                                        v-if="trip.default_price"
                                    >
                                        <span
                                            class="inline-flex items-center gap-2 total-pax"
                                        >
                                            <span class="icon">
                                                <svg
                                                    fill="none"
                                                    height="20"
                                                    viewBox="0 0 20 20"
                                                    width="20"
                                                    xmlns="http://www.w3.org/2000/svg"
                                                >
                                                    <path
                                                        d="M13.3346 2.8898C14.5694 3.50343 15.418 4.77762 15.418 6.25C15.418 7.72238 14.5694 8.99657 13.3346 9.6102M15.0013 13.972C16.2608 14.5419 17.3951 15.4708 18.3346 16.6667M1.66797 16.6667C3.29004 14.6021 5.49228 13.3333 7.91797 13.3333C10.3437 13.3333 12.5459 14.6021 14.168 16.6667M11.668 6.25C11.668 8.32107 9.98904 10 7.91797 10C5.8469 10 4.16797 8.32107 4.16797 6.25C4.16797 4.17893 5.8469 2.5 7.91797 2.5C9.98904 2.5 11.668 4.17893 11.668 6.25Z"
                                                        stroke="currentcolor"
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        stroke-width="1.67"
                                                    />
                                                </svg>
                                            </span>
                                            {{ trip.default_price.max_pax }}
                                            {{
                                                trip.default_price.max_pax > 0
                                                    ? "People"
                                                    : "Person"
                                            }}</span
                                        >
                                    </li>
                                    <li
                                        class="inline-flex text-tc_sm items-center flex-nowrap"
                                        v-if="trip.difficulty_level"
                                    >
                                        <span
                                            class="inline-flex items-center gap-2 difficulty-level"
                                        >
                                            <span class="icon">
                                                <svg
                                                    fill="none"
                                                    height="20"
                                                    viewBox="0 0 20 20"
                                                    width="20"
                                                    xmlns="http://www.w3.org/2000/svg"
                                                >
                                                    <path
                                                        d="M18.3346 10.0001C18.3346 14.6025 14.6037 18.3334 10.0013 18.3334C5.39893 18.3334 1.66797 14.6025 1.66797 10.0001M18.3346 10.0001C18.3346 5.39771 14.6037 1.66675 10.0013 1.66675M18.3346 10.0001H16.2513M1.66797 10.0001C1.66797 5.39771 5.39893 1.66675 10.0013 1.66675M1.66797 10.0001H3.7513M10.0013 1.66675V3.75008M15.9 4.16675L11.2512 8.75008M15.9 15.8988L15.7301 15.7289C15.1536 15.1523 14.8653 14.8641 14.5289 14.658C14.2307 14.4752 13.9055 14.3405 13.5654 14.2589C13.1818 14.1668 12.7741 14.1668 11.9588 14.1668L8.04377 14.1668C7.22847 14.1668 6.82082 14.1668 6.43719 14.2589C6.09707 14.3405 5.77193 14.4752 5.47369 14.658C5.1373 14.8641 4.84905 15.1524 4.27255 15.7289L4.10266 15.8988M4.10266 4.16675L5.5497 5.61379M11.668 10.0001C11.668 10.9206 10.9218 11.6667 10.0013 11.6667C9.08083 11.6667 8.33464 10.9206 8.33464 10.0001C8.33464 9.07961 9.08083 8.33341 10.0013 8.33341C10.9218 8.33341 11.668 9.07961 11.668 10.0001Z"
                                                        stroke="currentcolor"
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        stroke-width="1.67"
                                                    />
                                                </svg> </span
                                            >{{ trip.difficulty_level.title }}
                                        </span>
                                    </li>
                                </ul>
                            </div>
                            <div
                                class="border-t border-base-20 my-6 separator"
                            ></div>
                            <div class="">
                                <a
                                    href="#"
                                    class="group rounded text-tc_sm block w-full text-center font-medium transition-all border-2 hover:text-[rgb(var(--primary-color-100))] bg-[rgb(var(--primary-color-100))] hover:bg-transparent text-white border-[rgb(var(--primary-color-100))] py-3.5 px-6 tour-btn"
                                >
                                    View Details
                                </a>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
            <div
                class="mt-8 px-4 md:mt-14 text-center max-w-[326px] w-full mx-auto"
            >
                <a
                    v-if="
                        props.layout_settings &&
                        props.layout_settings[4] &&
                        props.layout_settings[4].value
                    "
                    class="inline-block text-tc_sm group relative w-full overflow-hidden rounded font-medium transition-all py-3.5 px-6 section-btn"
                    :class="
                        [ props.style_settings &&
                        props.style_settings[0] &&
                        props.style_settings[0].value &&
                        props.style_settings[0].value == 'filled'
                            ? 'border-2 hover:text-[rgb(var(--primary-color-100))] bg-[rgb(var(--primary-color-100))] hover:bg-transparent text-white border-[rgb(var(--primary-color-100))]'
                            : 'border-2 text-[rgb(var(--primary-color-100))] border-[rgb(var(--primary-color-100))] hover:bg-[rgb(var(--primary-color-100))] hover:text-white hover:border-[rgb(var(--primary-color-100))]',
                        styles.animation !== 'none' ? `${styles.animation}-animation animation-duration-${styles.animationSpeed}` : '',
                    ]"
                    :style="styles.animation !== 'none' ? {
                    '--animation-delay': `${parseFloat(styles.animationDelay)*(tripsData.length+2)}ms`
                    } : {}"
                    :target="
                        props.layout_settings &&
                        props.layout_settings[5] &&
                        props.layout_settings[5].value
                            ? '_blank'
                            : '_self'
                    "
                    :href="
                        props.layout_settings &&
                        props.layout_settings[5] &&
                        props.layout_settings[5].value
                            ? props.layout_settings[5].value
                            : 'javascript:void(0);'
                    "
                >
                    {{ props.layout_settings[4].value }}
                </a>
            </div>
        </div>
    </div>
</template>
