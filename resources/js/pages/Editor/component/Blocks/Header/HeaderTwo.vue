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
import Contact from "./components/Contact.vue";
import SocialIcon from "./components/SocialIcon.vue";
import SiteTitle from "./components/SiteTitle.vue";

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
                 <SiteTitle />
                    <!-- contact & social icon -->
                    <div
                        class="flex items-center [&>*:not(:first-child)]:border-l [&>*:not(:first-child)]:border-[rgb(var(--base-color-30))] [&>*:not(:first-child)]:pl-3 [&>*:not(:first-child)]:ml-3"
                    >
                        <Contact />
                        <SocialIcon />
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-[var(--bottomBackgroundColor)]">
            <div class="container-1320 mx-auto">
                <Navigation />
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
