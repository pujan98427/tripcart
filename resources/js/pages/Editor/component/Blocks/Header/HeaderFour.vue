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
import PhoneSvg from "@/svgs/PhoneSvg.vue";
import EmailSvg from "@/svgs/EmailSvg.vue";

interface PropsInterface {
    name: string;
    index: string | number;
}
interface Styles {
    bottomBackgroundColor: string;
    navigationTextColor: string;
    topTextColor: string;
    topIconColor: string;
}
const styles = reactive<Styles>({
    bottomBackgroundColor: "#30374f",
    navigationTextColor: "#fff",
    topTextColor: "#30374F",
    topIconColor: "#2A85FF",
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
            --topHeaderTextColor: {{ styles.topTextColor }};
            --topHeaderIconColor: {{ styles.topIconColor }}; }
    </component>
    <header class="relative">
        <div class="hidden md:block">
            <div class="container-1320 mx-auto">
                <div class="flex items-center justify-between flex-wrap gap-4 py-5">
                    <div class="flex">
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
                    </div>
                    <div class="flex items-center gap-4">
                        <div
                            class="flex items-center [&>*:not(:first-child)]:border-l [&>*:not(:first-child)]:border-base-10 [&>*:not(:first-child)]:pl-3 [&>*:not(:first-child)]:ml-3"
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
                            <span
                                class="inline-block align-middle  text-[var(--topHeaderIconColor)]"
                            >
                                <EmailSvg />
                            </span>
                            <p>email@domain.com</p>
                        </div>
                        </div>
                        <div class="">
                            <a
                                class="inline-block group rounded-lg text-[rgb(var(--white-color))] font-medium transition-all bg-gradient-custom py-3.5 px-6"
                                href=""
                            >
                                Departure Calendar
                                <span
                                    class="inline-block transition-all ease-in-out ml-0 group-hover:ml-1"
                                >
                                    <svg
                                        fill="none"
                                        height="10"
                                        viewBox="0 0 14 10"
                                        width="14"
                                        xmlns="http://www.w3.org/2000/svg"
                                    >
                                        <path
                                            d="M1.66732 5.06641H12.334M12.334 5.06641L8.33399 9.06641M12.334 5.06641L8.33399 1.06641"
                                            stroke="currentcolor"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="1.67"
                                        ></path>
                                    </svg>
                                </span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-[var(--bottomBackgroundColor)]">
            <div class="container-1320 mx-auto">
                <nav
                    aria-label="Global"
                    class="flex items-center justify-between "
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
                    <div class="hidden lg:flex lg:items-center lg:gap-x-8">
                        <div class="lg:flex lg:gap-x-8">
                            <ul class="lg:flex  desktop-menu">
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
                                        class="text-[var(--navigationTextColor)] group-hover:text-[rgb(var(--primary-color-100))]  hover:bg-[rgb(var(--primary-color-100))] px-4 py-6"
                                        >{{ navigation.label }}</a
                                    >
                                    <span
                                        v-else
                                        class="inline-flex group items-center gap-2 text-[var(--navigationTextColor)] hover:bg-[rgb(var(--primary-color-100))] cursor-pointer px-4 py-6"
                                    >
                                        {{ navigation.label }}
                                        <span
                                            class="inline-block rotate-180 text-[var(--navigationTextColor)] "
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
                                                    class="px-3.5 py-2 flex justify-between items-center hover:text-[rgb(var(--primary-color-100))]"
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
                                                            class="px-3.5 py-2 block hover:text-[rgb(var(--primary-color-100))]"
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
                                                class="px-3.5 py-2 block hover:text-[rgb(var(--primary-color-100))]"
                                                >{{ secondLevel.label }}</a
                                            >
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="hidden lg:flex items-center gap-8 text-lg">
                        <a
                            class="text-[var(--navigationTextColor)] hover:text-[rgb(var(--primary-color-100))] text-sm"
                            href=" "
                        >
                            <FacebookSvgVue />
                        </a>
                        <a
                            class="text-[var(--navigationTextColor)] hover:text-[rgb(var(--primary-color-100))] text-sm"
                            href=""
                        >
                            <TwitterSvgVue />
                        </a>

                        <a
                            class="text-[var(--navigationTextColor)] hover:text-[rgb(var(--primary-color-100))]"
                            href=""
                        >
                            <InstagramSvgVue />
                        </a>
                    </div>
                </nav>
            </div>
        </div>
    </header>
</template>
<style scoped>
@import url("./HeaderSass/header.scss");
</style>
