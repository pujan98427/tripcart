<script lang="ts" setup>
import { onMounted, reactive, ref, watch } from "vue";
import { getTrip } from "@/services/editor";
import CrownSvg from "@/svgs/CrownSvg.vue";

const showDummyData = ref(true);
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
const currency = ref(null);
const roundOffDiscount = ref(0);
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
    console.log(props.style_settings);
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
        #userBlockLayout-{{ index }}{ --sectionBackgroundColor:{{
            styles.sectionBackgroundColor
        }}; --batchBackgroundColor:{{ styles.batchBackgroundColor }}; }
        {{ props.style_settings[7] ? props.style_settings[7].value : "" }}
    </component>
    <div class="m-[var(--section-spacing)] relative tour-package-section">
        <div
            class="bg-[var(--sectionBackgroundColor)] mx-5 rounded-[32px] py-6 md:py-24 relative"
        >
            <div class=" ">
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
                    class="container-1320 mx-auto flex flex-wrap justify-center gap-5 sm:gap-[22px] mt-8 sm:mt-14"
                >
                    <template v-if="showDummyData">
                        <div
                            v-for="item in props.layout_settings &&
                            props.layout_settings[2] &&
                            props.layout_settings[2].value
                                ? props.layout_settings[2].value
                                : 6"
                            class="bg-white shadow-[0px_0px_0px_0px)_rgba(0,_0,_0,_0)] hover:shadow-16 rounded-2xl transition-all ease-in-out sm:max-w-[calc(50%_-_15px)] lg:max-w-[calc(33.33%_-_15px)] w-full"
                            :class="[styles.cardAnimation !== 'none' ? `${styles.cardAnimation}-animation animation-duration-${styles.animationSpeed}` : '', ]"
                            :style="styles.cardAnimation !== 'none' ? {
                                '--animation-delay': `${parseFloat(styles.animationDelay)*(item+2)}ms`
                            } : {}"
                        >
                            <figure class="relative">
                                <img
                                    src="/images/blocks/blog/blog-1.jpg"
                                    alt="tour fallback image"
                                    class="rounded-t-2xl aspect-[4/3] object-cover"
                                />
                                <div
                                    class="absolute z-[1] h-[90px] w-[90px] overflow-hidden -left-1.5 -top-2 before:-top-0.5 before:right-[5px] before:border-l-transparent before:absolute before:-z-[0] before:content-[''] before:border-[5px] after:bottom-[5px] after:border-l-transparent after:left-[-3px] after:absolute after:-z-[1] after:content-[''] after:border-[5px] after:border-[var(--batchBackgroundColor)] before:border-[var(--batchBackgroundColor)] after:[filter:brightness(0.8)] before:[filter:brightness(0.8)] tour-badge"
                                >
                                    <span
                                        class="bg-[var(--batchBackgroundColor)] text-center absolute text-[12px] font-bold -right-[106px] w-[327px] -rotate-45 top-4 text-[rgb(var(--white-color))] px-[10px] py-[6px]"
                                        >20% Off</span
                                    >
                                </div>
                            </figure>
                            <div class="px-6 pt-4 pb-8 text-tc_sm">
                                <div class="inline-flex items-center dest-list">
                                    <a
                                        class="hover:text-[rgb(var(--primary-color-100))]"
                                        href="javascript:void(0);"
                                        >Solukhumbu</a
                                    >,
                                    <a
                                        class="hover:text-[rgb(var(--primary-color-100))]"
                                        href="javascript:void(0);"
                                        >Nepal</a
                                    >
                                </div>
                                <h3 class="text-xl mt-2 tour-title">
                                    <a
                                        class="hover:text-[rgb(var(--primary-color-100))]"
                                        href="javascript:void(0);"
                                        >Everest Base Camp Trek Without Lukla
                                        Flight</a
                                    >
                                </h3>
                                <div
                                    class="border-t border-base-20 my-4 separator"
                                ></div>
                                <div class="">
                                    <ul
                                        class="flex items-center gap-4 flex-wrap justify-between"
                                    >
                                        <li
                                            class="inline-flex items-center flex-nowrap"
                                        >
                                            <span
                                                class="inline-flex items-center gap-2"
                                            >
                                                <span class="icon">
                                                    <svg
                                                        fill="none"
                                                        height="36"
                                                        viewBox="0 0 36 36"
                                                        width="36"
                                                        xmlns="http://www.w3.org/2000/svg"
                                                    >
                                                        <path
                                                            d="M12.1654 22.5285C12.1654 24.6762 13.9065 26.4174 16.0543 26.4174H19.6654C21.9666 26.4174 23.832 24.5519 23.832 22.2507C23.832 19.9495 21.9666 18.084 19.6654 18.084H16.332C14.0308 18.084 12.1654 16.2185 12.1654 13.9174C12.1654 11.6162 14.0308 9.75069 16.332 9.75069H19.9431C22.0909 9.75069 23.832 11.4918 23.832 13.6396M17.9987 7.25069V9.75069M17.9987 26.4174V28.9174M34.6654 18.084C34.6654 27.2888 27.2034 34.7507 17.9987 34.7507C8.79395 34.7507 1.33203 27.2888 1.33203 18.084C1.33203 8.87928 8.79395 1.41736 17.9987 1.41736C27.2034 1.41736 34.6654 8.87928 34.6654 18.084Z"
                                                            stroke="currentcolor"
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                        />
                                                    </svg>
                                                </span>
                                                <span>
                                                    <del
                                                        class="text-tc_xs text-alert-red block crossed-price"
                                                        >$499</del
                                                    >
                                                    <strong
                                                        class="text-tc_xl block selling-price"
                                                        >$339</strong
                                                    >
                                                </span>
                                            </span>
                                        </li>
                                        <li
                                            class="inline-flex items-center flex-nowrap"
                                        >
                                            <span
                                                class="inline-flex items-center gap-2"
                                            >
                                                <span class="icon">
                                                    <svg
                                                        fill="none"
                                                        height="35"
                                                        viewBox="0 0 31 35"
                                                        width="31"
                                                        xmlns="http://www.w3.org/2000/svg"
                                                    >
                                                        <path
                                                            d="M30.5 14.2506H0.5M22.1667 0.917297V7.58396M8.83333 0.917297V7.58396M8.5 34.2506H22.5C25.3003 34.2506 26.7004 34.2506 27.77 33.7057C28.7108 33.2263 29.4757 32.4614 29.955 31.5206C30.5 30.451 30.5 29.0509 30.5 26.2506V12.2506C30.5 9.45037 30.5 8.05024 29.955 6.98068C29.4757 6.03987 28.7108 5.27496 27.77 4.7956C26.7004 4.25063 25.3003 4.25063 22.5 4.25063H8.5C5.69974 4.25063 4.29961 4.25063 3.23005 4.7956C2.28924 5.27496 1.52433 6.03987 1.04497 6.98068C0.5 8.05024 0.5 9.45037 0.5 12.2506V26.2506C0.5 29.0509 0.5 30.451 1.04497 31.5206C1.52433 32.4614 2.28924 33.2263 3.23005 33.7057C4.29961 34.2506 5.69974 34.2506 8.5 34.2506Z"
                                                            stroke="currentcolor"
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                        />
                                                    </svg>
                                                </span>
                                                <span>
                                                    <span
                                                        class="text-base-50 text-tc_xs block duration"
                                                    >
                                                        Duration
                                                    </span>
                                                    5 Days
                                                </span>
                                            </span>
                                        </li>
                                        <li
                                            class="inline-flex items-center flex-nowrap"
                                        >
                                            <span
                                                class="inline-flex items-center gap-2"
                                            >
                                                <span class="icon">
                                                    <svg
                                                        fill="none"
                                                        height="35"
                                                        viewBox="0 0 36 35"
                                                        width="36"
                                                        xmlns="http://www.w3.org/2000/svg"
                                                    >
                                                        <path
                                                            d="M34.6654 17.584C34.6654 26.7888 27.2034 34.2507 17.9987 34.2507C8.79395 34.2507 1.33203 26.7888 1.33203 17.584M34.6654 17.584C34.6654 8.37928 27.2034 0.917358 17.9987 0.917358M34.6654 17.584H30.4987M1.33203 17.584C1.33203 8.37928 8.79395 0.917358 17.9987 0.917358M1.33203 17.584H5.4987M17.9987 0.917358V5.08402M29.7961 5.91736L20.4985 15.084M29.7961 29.3814L29.4562 29.0416C28.3032 27.8886 27.7267 27.312 27.0539 26.8998C26.4574 26.5342 25.8071 26.2649 25.1269 26.1016C24.3596 25.9174 23.5443 25.9174 21.9137 25.9174L14.0836 25.9174C12.453 25.9174 11.6377 25.9174 10.8705 26.1016C10.1902 26.2649 9.53995 26.5343 8.94347 26.8998C8.2707 27.3121 7.69419 27.8886 6.54119 29.0416L6.20142 29.3814M6.20142 5.91736L9.0955 8.81144M21.332 17.584C21.332 19.425 19.8396 20.9174 17.9987 20.9174C16.1577 20.9174 14.6654 19.425 14.6654 17.584C14.6654 15.7431 16.1577 14.2507 17.9987 14.2507C19.8396 14.2507 21.332 15.7431 21.332 17.584Z"
                                                            stroke="currentcolor"
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                        />
                                                    </svg>
                                                </span>
                                                <span>
                                                    <span
                                                        class="text-base-50 text-xs block difficulty-level"
                                                    >
                                                        Grade
                                                    </span>
                                                    Easy
                                                </span>
                                            </span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </template>
                    <template v-else>
                        <div
                            v-for="(trip, index) in tripsData"
                            :key="index"
                            class="bg-white shadow-[0px_0px_0px_0px)_rgba(0,_0,_0,_0)] hover:shadow-16 rounded-2xl transition-all ease-in-out sm:max-w-[calc(50%_-_15px)] lg:max-w-[calc(33.33%_-_15px)] w-full"
                            :class="[styles.cardAnimation !== 'none' ? `${styles.cardAnimation}-animation animation-duration-${styles.animationSpeed}` : '', ]"
                            :style="styles.cardAnimation !== 'none' ? {
                                '--animation-delay': `${parseFloat(styles.animationDelay)*(index+2)}ms`
                            } : {}"
                        >
                            <figure class="relative tour-thumbnail">
                                <img
                                    alt=""
                                    class="rounded-t-2xl aspect-[4/3] object-cover"
                                    :src="trip.default_image"
                                    srcset=""
                                    v-if="trip.default_image"
                                />
                                <img
                                    v-else
                                    src="/images/blocks/blog/blog-1.jpg"
                                    alt="tour fallback image"
                                    class="rounded-t-2xl aspect-[4/3] object-cover"
                                />
                                <div
                                    class="absolute z-[1] h-[90px] w-[90px] overflow-hidden -left-1.5 -top-2 before:-top-0.5 before:right-[5px] before:border-l-transparent before:absolute before:-z-[0] before:content-[''] before:border-[5px] after:bottom-[5px] after:border-l-transparent after:left-[-3px] after:absolute after:-z-[1] after:content-[''] after:border-[5px] after:border-[var(--batchBackgroundColor)] before:border-[var(--batchBackgroundColor)] after:[filter:brightness(0.8)] before:[filter:brightness(0.8)] tour-badge"
                                    v-if="
                                        trip.default_price &&
                                        trip.default_price.crossed_price &&
                                        trip.default_price.selling_price
                                    "
                                >
                                    <span
                                        v-if="roundOffDiscount == 1"
                                        class="bg-[var(--batchBackgroundColor)] text-center absolute text-[12px] font-bold -right-[106px] w-[327px] -rotate-45 top-4 text-[rgb(var(--white-color))] px-[10px] py-[6px]"
                                        >{{
                                            Math.ceil(
                                                ((trip.default_price
                                                    .crossed_price -
                                                    trip.default_price
                                                        .selling_price) *
                                                    100) /
                                                    trip.default_price
                                                        .crossed_price,
                                            )
                                        }}% Off</span
                                    >
                                    <span
                                        v-else
                                        class="bg-[var(--batchBackgroundColor)] text-center absolute text-[12px] font-bold -right-[106px] w-[327px] -rotate-45 top-4 text-[rgb(var(--white-color))] px-[10px] py-[6px]"
                                    >{{
                                            parseFloat(Number(((trip.default_price
                                                            .crossed_price -
                                                        trip.default_price
                                                            .selling_price) *
                                                    100) /
                                                trip.default_price
                                                    .crossed_price).toFixed(2))
                                        }}% Off</span
                                    >
                                </div>
                                <div
                                    class="absolute -top-2.5 right-4 bg-[var(--batchBackgroundColor)] px-2.5 py-[5px] rounded-full tour-label max-w-[calc(100%-120px)]"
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
                                    class="text-tc_sm inline-flex items-center flex-wrap dest-list"
                                >
                                    <a
                                        class="hover:text-[rgb(var(--primary-color-100))]"
                                        href="javascript:void(0);"
                                        v-for="(
                                            destination, destinationindex
                                        ) in trip.destinations.slice(0, 3)"
                                        :key="destinationindex"
                                        >{{
                                            destinationindex === 0 ? "" : ","
                                        }}
                                        {{ destination }}</a
                                    >

                                    <transition-group appear
                                        enter-active-class="transition-opacity duration-500 "
                                        enter-from-class="opacity-0"
                                        enter-to-class="opacity-100"
                                        leave-active-class="transition-opacity duration-100"
                                        leave-from-class="opacity-100"
                                        leave-to-class="opacity-0 "
                                    >

                                            <a      v-if="
                                                trip.destinations.length > 3 &&
                                                trip.showMoreDestination
                                            "
                                                href="javascript:void(0);"
                                                v-for="(
                                                    destination,
                                                    destinationindex
                                                ) in trip.destinations.slice(3)"
                                                >{{
                                                    destinationindex === 0
                                                        ? ""
                                                        : ","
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
                                            +{{
                                                trip.destinations.slice(3)
                                                    .length
                                            }}
                                            more
                                        </span>
                                        <span v-else> show less </span>
                                    </button>
                                </div>
                                <h3 class="text-tc_lg mt-2 tour-title">
                                    <a
                                        class="hover:text-[rgb(var(--primary-color-100))]"
                                        href="javascript:void(0);"
                                        >{{ trip.name }}</a
                                    >
                                </h3>
                                <div
                                    class="border-t separator border-base-20 my-4"
                                ></div>
                                <div class="">
                                    <ul
                                        class="flex items-center gap-4 flex-wrap justify-between"
                                    >
                                        <li
                                            class="inline-flex items-center flex-nowrap"
                                            v-if="trip.default_price"
                                        >
                                            <span
                                                class="inline-flex items-center gap-2"
                                            >
                                                <span class="icon">
                                                    <svg
                                                        fill="none"
                                                        height="36"
                                                        viewBox="0 0 36 36"
                                                        width="36"
                                                        xmlns="http://www.w3.org/2000/svg"
                                                    >
                                                        <path
                                                            d="M12.1654 22.5285C12.1654 24.6762 13.9065 26.4174 16.0543 26.4174H19.6654C21.9666 26.4174 23.832 24.5519 23.832 22.2507C23.832 19.9495 21.9666 18.084 19.6654 18.084H16.332C14.0308 18.084 12.1654 16.2185 12.1654 13.9174C12.1654 11.6162 14.0308 9.75069 16.332 9.75069H19.9431C22.0909 9.75069 23.832 11.4918 23.832 13.6396M17.9987 7.25069V9.75069M17.9987 26.4174V28.9174M34.6654 18.084C34.6654 27.2888 27.2034 34.7507 17.9987 34.7507C8.79395 34.7507 1.33203 27.2888 1.33203 18.084C1.33203 8.87928 8.79395 1.41736 17.9987 1.41736C27.2034 1.41736 34.6654 8.87928 34.6654 18.084Z"
                                                            stroke="currentcolor"
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                        />
                                                    </svg>
                                                </span>
                                                <span>
                                                    <del
                                                        class="text-tc_xs text-alert-red block crossed-price"
                                                        v-if="
                                                            trip.default_price !==
                                                            null
                                                        "
                                                        >{{ currency
                                                        }}{{
                                                            trip.default_price
                                                                .crossed_price
                                                        }}</del
                                                    >
                                                    <strong
                                                        class="text-tc_xl block selling-price"
                                                        v-if="
                                                            trip.default_price !==
                                                            null
                                                        "
                                                        >{{ currency
                                                        }}{{
                                                            trip.default_price
                                                                .selling_price
                                                        }}
                                                    </strong>
                                                </span>
                                            </span>
                                        </li>
                                        <li
                                            class="inline-flex items-center flex-nowrap"
                                            v-if="trip.duration_value_day || (trip.type=='single day' && (trip.hours || trip.minutes))"
                                        >
                                            <span
                                                class="inline-flex items-center gap-2"
                                            >
                                                <span class="icon">
                                                    <svg
                                                        fill="none"
                                                        height="35"
                                                        viewBox="0 0 31 35"
                                                        width="31"
                                                        xmlns="http://www.w3.org/2000/svg"
                                                    >
                                                        <path
                                                            d="M30.5 14.2506H0.5M22.1667 0.917297V7.58396M8.83333 0.917297V7.58396M8.5 34.2506H22.5C25.3003 34.2506 26.7004 34.2506 27.77 33.7057C28.7108 33.2263 29.4757 32.4614 29.955 31.5206C30.5 30.451 30.5 29.0509 30.5 26.2506V12.2506C30.5 9.45037 30.5 8.05024 29.955 6.98068C29.4757 6.03987 28.7108 5.27496 27.77 4.7956C26.7004 4.25063 25.3003 4.25063 22.5 4.25063H8.5C5.69974 4.25063 4.29961 4.25063 3.23005 4.7956C2.28924 5.27496 1.52433 6.03987 1.04497 6.98068C0.5 8.05024 0.5 9.45037 0.5 12.2506V26.2506C0.5 29.0509 0.5 30.451 1.04497 31.5206C1.52433 32.4614 2.28924 33.2263 3.23005 33.7057C4.29961 34.2506 5.69974 34.2506 8.5 34.2506Z"
                                                            stroke="currentcolor"
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                        />
                                                    </svg>
                                                </span>
                                                <span class="">
                                                    <span
                                                        class="text-base-50 text-tc_xs block duration"
                                                    >
                                                        Duration
                                                    </span>
                                                    <span v-if="trip.type=='single day'">
                                                        {{ trip.hours?`${trip.hours} hrs`:'' }}
                                                        {{ trip.minutes?`${trip.minutes} mins`:'' }}
                                                    </span>
                                                    <span v-else>
                                                        {{
                                                            trip.duration_value_day
                                                        }}
                                                        {{ trip.duration_type
                                                        }}{{
                                                            trip.duration_value_day >
                                                            1
                                                                ? "s"
                                                                : ""
                                                        }}
                                                    </span>
                                                </span>
                                            </span>
                                        </li>
                                        <li
                                            class="inline-flex items-center flex-nowrap"
                                            v-if="trip.difficulty_level"
                                        >
                                            <span
                                                class="inline-flex items-center gap-2"
                                            >
                                                <span class="icon">
                                                    <svg
                                                        fill="none"
                                                        height="35"
                                                        viewBox="0 0 36 35"
                                                        width="36"
                                                        xmlns="http://www.w3.org/2000/svg"
                                                    >
                                                        <path
                                                            d="M34.6654 17.584C34.6654 26.7888 27.2034 34.2507 17.9987 34.2507C8.79395 34.2507 1.33203 26.7888 1.33203 17.584M34.6654 17.584C34.6654 8.37928 27.2034 0.917358 17.9987 0.917358M34.6654 17.584H30.4987M1.33203 17.584C1.33203 8.37928 8.79395 0.917358 17.9987 0.917358M1.33203 17.584H5.4987M17.9987 0.917358V5.08402M29.7961 5.91736L20.4985 15.084M29.7961 29.3814L29.4562 29.0416C28.3032 27.8886 27.7267 27.312 27.0539 26.8998C26.4574 26.5342 25.8071 26.2649 25.1269 26.1016C24.3596 25.9174 23.5443 25.9174 21.9137 25.9174L14.0836 25.9174C12.453 25.9174 11.6377 25.9174 10.8705 26.1016C10.1902 26.2649 9.53995 26.5343 8.94347 26.8998C8.2707 27.3121 7.69419 27.8886 6.54119 29.0416L6.20142 29.3814M6.20142 5.91736L9.0955 8.81144M21.332 17.584C21.332 19.425 19.8396 20.9174 17.9987 20.9174C16.1577 20.9174 14.6654 19.425 14.6654 17.584C14.6654 15.7431 16.1577 14.2507 17.9987 14.2507C19.8396 14.2507 21.332 15.7431 21.332 17.584Z"
                                                            stroke="currentcolor"
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                        />
                                                    </svg>
                                                </span>
                                                <span>
                                                    <span
                                                        class="text-base-50 text-tc_xs block difficulty-level"
                                                    >
                                                        Grade
                                                    </span>
                                                    {{
                                                        trip.difficulty_level
                                                            .title
                                                    }}
                                                </span>
                                            </span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
            <div
                class="mt-8 md:mt-14 px-4 text-center max-w-[326px] w-full mx-auto"
            >
                <a
                    v-if="
                        props.layout_settings &&
                        props.layout_settings[4] &&
                        props.layout_settings[4].value
                    "
                    class="inline-block text-tc_sm group relative w-full overflow-hidden rounded font-medium transition-all py-3.5 px-6 tour-btn"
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
