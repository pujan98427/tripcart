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
import SiteTitle from "./components/SiteTitle.vue";
import Contact from "./components/Contact.vue";
import HeaderButton from "./components/HeaderButton.vue";
import Navigation from "./components/Navigation.vue";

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
        .get("/navigations/lists")
        .then((response: AxiosResponse) => {
            navigations.value = response.data;
        })
        .catch((error: AxiosError) => {
            console.log("Unable to fetch items please save your seo first.");
        });
};

const getNavigationLists = () => {
    axios
        .get("/navigations")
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
                    <SiteTitle />
                    <div class="flex items-center gap-4">
                        <Contact />
                        <div class="">
                            <HeaderButton />
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-[var(--bottomBackgroundColor)]">
            <div class="container-1320 mx-auto">
                <div
                    class="flex items-center justify-between "
                >
                    <Navigation />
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
                </div>
            </div>
        </div>
    </header>
</template>
<style scoped>
@import url("./HeaderSass/header.scss");
</style>
