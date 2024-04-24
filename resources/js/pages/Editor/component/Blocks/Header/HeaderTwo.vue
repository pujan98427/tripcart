<script lang="ts" setup>
import Bars3IconSvgVue from "@/svgs/Bars3IconSvg.vue";
import ChevronDownSvgVue from "@/svgs/ChevronDownSvg.vue";
import ChevronRightSvgVue from "@/svgs/ChevronRightSvg.vue";
import axios, { AxiosError, AxiosResponse } from "axios";
import { onMounted, ref } from "vue";
import TwitterSvgVue from "@/svgs/TwitterSvg.vue";
import FacebookSvgVue from "@/svgs/FacebookSvg.vue";
import EditorSelection from "../../Selection/EditorSelection.vue";

interface PropsInterface {
    name: string;
    index: string | number;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    name: "Default Section",
    index: 0,
});
const navigations = ref({});
const navigationLists = ref({});
onMounted(() => {
    getNavigationLists();
    getNavigations();
});

const getNavigations = () => {
    axios
        .get("/api/v1/navigations/lists")
        .then((response: AxiosResponse) => {
            navigations.value = response.data;
        })
        .catch((error: AxiosError) => {
            console.log("Unable to fetch items please save your seo first.");
        });
};

const getNavigationLists = () => {
    axios
        .get("/api/v1/navigations")
        .then((response: AxiosResponse) => {
            navigationLists.value = response.data.data;
        })
        .catch((error: AxiosError) => {
            console.log("Unable to fetch items please save your seo first.");
        });
};
</script>
<template>
    <header class="relative">
        <div class="">
            <div class="container-1320 mx-auto">
                <div
                    class="flex items-center justify-between flex-wrap gap-4 py-5"
                >
                    <!-- logo -->
                    <div class="">
                        <h1 class="text-5xl">
                            <a class="inline-block" href="#">
                                <img
                                    alt="Travel SaaS Logo"
                                    class="mx-auto w-full"
                                    height="56"
                                    src="/images/TravelSassLogoMain.svg"
                                    width="246"
                                />
                            </a>
                        </h1>
                    </div>
                    <!-- contact & social icon -->
                    <div class="flex items-center  [&>*:not(:first-child)]:border-l [&>*:not(:first-child)]:border-[rgb(var(--base-color-30))] [&>*:not(:first-child)]:pl-3 [&>*:not(:first-child)]:ml-3">
                        <div
                            class="flex items-center [&>*:not(:first-child)]:border-l [&>*:not(:first-child)]:border-[rgb(var(--base-color-30))] [&>*:not(:first-child)]:pl-3 [&>*:not(:first-child)]:ml-3"
                        >
                            <div
                                class="inline-flex items-center gap-2 text-sm text-[rgb(var(--base-color-90))]"
                            >
                                <span class="inline-block align-middle"
                                    ><svg
                                        fill="none"
                                        height="19"
                                        viewBox="0 0 18 19"
                                        width="18"
                                        xmlns="http://www.w3.org/2000/svg"
                                    >
                                        <path
                                            d="M16.95 18.4822C14.8667 18.4822 12.8083 18.028 10.775 17.1197C8.74167 16.2113 6.89167 14.9238 5.225 13.2572C3.55833 11.5905 2.27083 9.74051 1.3625 7.70718C0.454167 5.67384 0 3.61551 0 1.53218C0 1.23218 0.1 0.982178 0.3 0.782178C0.5 0.582178 0.75 0.482178 1.05 0.482178H5.1C5.33333 0.482178 5.54167 0.561344 5.725 0.719678C5.90833 0.878011 6.01667 1.06551 6.05 1.28218L6.7 4.78218C6.73333 5.04884 6.725 5.27384 6.675 5.45718C6.625 5.64051 6.53333 5.79884 6.4 5.93218L3.975 8.38218C4.30833 8.99884 4.70417 9.59468 5.1625 10.1697C5.62083 10.7447 6.125 11.2988 6.675 11.8322C7.19167 12.3488 7.73333 12.828 8.3 13.2697C8.86667 13.7113 9.46667 14.1155 10.1 14.4822L12.45 12.1322C12.6 11.9822 12.7958 11.8697 13.0375 11.7947C13.2792 11.7197 13.5167 11.6988 13.75 11.7322L17.2 12.4322C17.4333 12.4988 17.625 12.6197 17.775 12.7947C17.925 12.9697 18 13.1655 18 13.3822V17.4322C18 17.7322 17.9 17.9822 17.7 18.1822C17.5 18.3822 17.25 18.4822 16.95 18.4822Z"
                                            fill="#2A85FF"
                                        />
                                    </svg>
                                </span>
                                <p>(+12) 123 456 7890</p>
                            </div>
                            <div
                                class="inline-flex items-center gap-2 text-sm text-[rgb(var(--base-color-90))]"
                            >
                                <span class="inline-block align-middle">
                                    <svg
                                        fill="none"
                                        height="19"
                                        viewBox="0 0 18 19"
                                        width="18"
                                        xmlns="http://www.w3.org/2000/svg"
                                    >
                                        <mask
                                            id="mask0_2229_9007"
                                            height="19"
                                            maskUnits="userSpaceOnUse"
                                            style="mask-type: alpha"
                                            width="18"
                                            x="0"
                                            y="0"
                                        >
                                            <rect
                                                fill="#D9D9D9"
                                                height="18"
                                                width="18"
                                                y="0.5"
                                            />
                                        </mask>
                                        <g mask="url(#mask0_2229_9007)">
                                            <path
                                                d="M3.00195 15.501C2.58945 15.501 2.23633 15.3541 1.94258 15.0604C1.64883 14.7666 1.50195 14.4135 1.50195 14.001V5.00098C1.50195 4.58848 1.64883 4.23535 1.94258 3.9416C2.23633 3.64785 2.58945 3.50098 3.00195 3.50098H15.002C15.4145 3.50098 15.7676 3.64785 16.0613 3.9416C16.3551 4.23535 16.502 4.58848 16.502 5.00098V14.001C16.502 14.4135 16.3551 14.7666 16.0613 15.0604C15.7676 15.3541 15.4145 15.501 15.002 15.501H3.00195ZM9.00195 10.251L15.002 6.50098V5.00098L9.00195 8.75098L3.00195 5.00098V6.50098L9.00195 10.251Z"
                                                fill="#2A85FF"
                                            />
                                        </g>
                                    </svg>
                                </span>
                                <p>email@domain.com</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-8 text-lg">
                            <a
                                class="text-[rgb(var(--base-color-90))] hover:text-primary-100 text-sm"
                                href=" "
                            >
                                <FacebookSvgVue />
                            </a>
                            <a
                                class="text-[rgb(var(--base-color-90))] hover:text-primary-100 text-sm"
                                href=""
                            >
                                <TwitterSvgVue />
                            </a>

                            <a
                                class="text-[rgb(var(--base-color-90))] hover:text-primary-100"
                                href=""
                            >
                                <FacebookSvgVue />
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-[rgb(var(--base-color-20))]">
            <div class="container-1320 mx-auto">
                <nav
                    aria-label="Global"
                    class=" "
                >
                    <div class="flex lg:hidden">
                        <button
                            class="-m-2.5 inline-flex items-center justify-center rounded-md p-2.5 text-base-100"
                            type="button"
                        >
                            <span class="sr-only">Open main menu</span>
                            <Bars3IconSvgVue />
                        </button>
                    </div>
                    <div class="hidden lg:flex lg:items-center lg:justify-between lg:gap-x-8">
                        <div class="lg:flex lg:gap-x-8">
                            <ul class="lg:flex lg:gap-x-8 desktop-menu">
                                <li
                                    v-for="(navigation, index) in navigations"
                                    :key="index"
                                    :class="
                                        'relative group' +
                                        (navigation.links &&
                                        navigation.links.length > 0
                                            ? ' has-children'
                                            : '')
                                    "
                                >
                                    <a
                                        v-if="
                                            navigation.links &&
                                            navigation.links.length < 1
                                        "
                                        :href="navigation.link"
                                        class="group-hover:text-primary-100 hover:text-primary-100"
                                        >{{ navigation.label }}</a
                                    >
                                    <span
                                        v-else
                                        class="inline-flex group items-center gap-2 hover:text-primary-100 cursor-pointer"
                                    >
                                        {{ navigation.label }}
                                        <span
                                            class="inline-block rotate-180 text-base-90 group-hover:text-primary-100"
                                        >
                                            <ChevronDownSvgVue />
                                        </span>
                                    </span>
                                    <ul
                                        class="sub-menu opacity-0 rounded-lg invisible absolute top-full right-0 z-10 bg-white shadow-8 min-w-[230px]"
                                    >
                                        <li
                                            v-for="(
                                                secondLevel, levelindex
                                            ) in navigation.links"
                                            :key="levelindex"
                                            :class="
                                                secondLevel.links &&
                                                secondLevel.links.length > 0
                                                    ? ' has-children'
                                                    : ''
                                            "
                                            class="relative group"
                                        >
                                            <template
                                                v-if="
                                                    secondLevel.links &&
                                                    secondLevel.links.length > 0
                                                "
                                            >
                                                <a
                                                    :href="secondLevel.link"
                                                    class="px-3.5 py-2 flex justify-between items-center hover:text-primary-100"
                                                >
                                                    {{ secondLevel.label }}
                                                    <span
                                                        class="inline-block rotate-90 text-base-90"
                                                    >
                                                        <ChevronDownSvgVue />
                                                    </span>
                                                </a>
                                                <ul
                                                    class="sub-menu opacity-0 rounded-lg invisible absolute z-10 bg-white shadow-8 min-w-[230px]"
                                                >
                                                    <li
                                                        v-for="(
                                                            thirdLevel,
                                                            thirdindex
                                                        ) in secondLevel[
                                                            'links'
                                                        ]"
                                                        :key="thirdindex"
                                                        class="relative group"
                                                    >
                                                        <a
                                                            :href="
                                                                thirdLevel.link
                                                            "
                                                            class="px-3.5 py-2 block hover:text-primary-100"
                                                            >{{
                                                                thirdLevel.label
                                                            }}</a
                                                        >
                                                    </li>
                                                </ul>
                                            </template>
                                            <a
                                                v-else
                                                :href="secondLevel.link"
                                                class="px-3.5 py-2 block hover:text-primary-100"
                                                >{{ secondLevel.label }}</a
                                            >
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                        <a
                            class="inline-block group  text-white font-medium transition-all bg-gradient-custom py-3.5 px-6 "
                            href=""
                        >
                            Departure Calendar
                            <span
                                class="inline-block transition-all ease-in-out ml-2.5 group-hover:ml-3"
                            >
                            <svg width="16" height="9" viewBox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12.01 3.5H0V5.5H12.01V8.5L16 4.5L12.01 0.5V3.5Z" fill="white"/>
                            </svg>

                            </span>
                        </a>
                    </div>
                </nav>
            </div>
        </div>
    </header>
</template>
<style scoped>
.has-children:hover > .sub-menu {
    opacity: 1;
    visibility: visible;
}

.desktop-menu ul ul {
    left: 100%;
    right: auto;
    top: 0;
}

.mobile-menu,
.mobile-menu ul {
    list-style: none;
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

.mobile-menu ul {
    margin-left: 15px;
    transition: max-height 0.3s ease-in-out;
}

.mobile-menu ul ul {
    margin-left: 15px;
    transition: max-height 0.3s ease-in-out;
}

.mobile-menu li ul {
    max-height: 0 !important;
    transition: max-height 0.5s ease-in-out;
    animation-iteration-count: infinite;
    animation-direction: alternate;
}

.mobile-menu ul ul ul {
    margin-left: 15px;
    transition: max-height 0.3s ease-out;
}

.mobile-menu .sub-menu.show-list {
    max-height: 500px !important;
    transition: max-height 0.5s ease-in-out;
    animation-iteration-count: infinite;
    animation-direction: alternate;
}
</style>
