<script lang="ts" setup>
import { reactive, computed, watch } from "vue";
import Bars3IconSvgVue from "@/svgs/Bars3IconSvg.vue";
import ChevronDownSvgVue from "@/svgs/ChevronDownSvg.vue";
import ChevronRightSvgVue from "@/svgs/ChevronRightSvg.vue";
import axios, { AxiosError, AxiosResponse } from "axios";
import { onMounted, ref } from "vue";
import TwitterSvgVue from "@/svgs/TwitterSvg.vue";
import FacebookSvgVue from "@/svgs/FacebookSvg.vue";
import InstagramSvgVue from "@/svgs/InstagramSvg.vue";
import EditorSelection from "../../Selection/EditorSelection.vue";
import EmailSvg from "@/svgs/EmailSvg.vue";
import PhoneSvg from "@/svgs/PhoneSvg.vue";

interface PropsInterface {
    name: string;
    index: string | number;
}
interface Styles {
    bottomBackgroundColor: string;
    navigationTextColor: string;
    topIconColor: string;
    topTextColor: string;
}
const styles = reactive<Styles>({
    bottomBackgroundColor: "#eff1f5",
    navigationTextColor: "#30374f",
    topIconColor: "#2A85FF",
    topTextColor: "#30374F",
});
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
    <component :is="'style'">
        #userBlockLayout-{{ index }} { 
            --bottomBackgroundColor:{{ styles.bottomBackgroundColor}}; 
            --navigationTextColor: {{ styles.navigationTextColor }};
            --topHeaderIconColor: {{ styles.topIconColor }}; 
            --topHeaderTextColor: {{ styles.topTextColor }}; }
    </component>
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
                    <div
                        class="flex items-center [&>*:not(:first-child)]:border-l [&>*:not(:first-child)]:border-[rgb(var(--base-color-30))] [&>*:not(:first-child)]:pl-3 [&>*:not(:first-child)]:ml-3"
                    >
                        <div
                            class="flex items-center [&>*:not(:first-child)]:border-l [&>*:not(:first-child)]:border-[rgb(var(--base-color-30))] [&>*:not(:first-child)]:pl-3 [&>*:not(:first-child)]:ml-3"
                        >
                            <div
                                class="inline-flex items-center gap-2 text-sm text-[var(--topHeaderTextColor)]"
                            >
                                <span class="inline-block align-middle text-[var(--topHeaderIconColor)]"
                                    >
                                    <PhoneSvg />
                                </span>
                                <p>(+12) 123 456 7890</p>
                            </div>
                            <div
                                class="inline-flex items-center gap-2 text-sm text-[var(--topHeaderTextColor)]"
                            >
                                <span class="inline-block align-middle  text-[var(--topHeaderIconColor)]">
                                    <EmailSvg />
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
                                <InstagramSvgVue />
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-[var(--bottomBackgroundColor)]">
            <div class="container-1320 mx-auto">
                <nav aria-label="Global" class=" ">
                    <div class="flex lg:hidden">
                        <button
                            class="-m-2.5 inline-flex items-center justify-center rounded-lg p-2.5 text-base-100"
                            type="button"
                        >
                            <span class="sr-only">Open main menu</span>
                            <Bars3IconSvgVue />
                        </button>
                    </div>
                    <div
                        class="hidden lg:flex lg:items-center lg:justify-between lg:gap-x-8"
                    >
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
                                        class=" text-[var(--navigationTextColor)] group-hover:text-primary-100 hover:text-primary-100"
                                        >{{ navigation.label }}</a
                                    >
                                    <span
                                        v-else
                                        class="inline-flex group items-center gap-2 text-[var(--navigationTextColor)] hover:text-primary-100 cursor-pointer"
                                    >
                                        {{ navigation.label }}
                                        <span
                                            class="inline-block rotate-180 text-[var(--navigationTextColor)] group-hover:text-primary-100"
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
                            class="inline-block group text-white font-medium transition-all bg-gradient-custom py-3.5 px-6"
                            href=""
                        >
                            Departure Calendar
                            <span
                                class="inline-block transition-all ease-in-out ml-2.5 group-hover:ml-3"
                            >
                                <svg
                                    width="16"
                                    height="9"
                                    viewBox="0 0 16 9"
                                    fill="none"
                                    xmlns="http://www.w3.org/2000/svg"
                                >
                                    <path
                                        d="M12.01 3.5H0V5.5H12.01V8.5L16 4.5L12.01 0.5V3.5Z"
                                        fill="white"
                                    />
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
