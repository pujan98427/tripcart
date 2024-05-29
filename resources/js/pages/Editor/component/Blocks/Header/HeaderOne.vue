<script lang="ts" setup>
import Bars3IconSvgVue from "@/svgs/Bars3IconSvg.vue";
import ChevronDownSvgVue from "@/svgs/ChevronDownSvg.vue";
import { onMounted, ref } from "vue";
import TwitterSvgVue from "@/svgs/TwitterSvg.vue";
import FacebookSvgVue from "@/svgs/FacebookSvg.vue";
import InstagramSvgVue from "@/svgs/InstagramSvg.vue";
import PhoneSvg from "@/svgs/PhoneSvg.vue";
import { getNavigationList, getNavigation } from "@/services/editor";
import SocialIcon from "./components/SocialIcon.vue";
import SiteTitle from "./components/SiteTitle.vue";
import Contact from "./components/Contact.vue";
import HeaderButton from "./components/HeaderButton.vue";
import Navigatio from "./components/Navigatio.vue";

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

const getNavigations = async() => {
    try{
        const response = await getNavigationList();
        navigations.value = response.data;
    }catch (error) {
        console.log("Unable to fetch items please save your seo first.");
    }
};

const getNavigationLists = async () => {
    try{
        const response = await getNavigation();
        navigations.value = response.data;
    }catch (error) {
        console.log("Unable to fetch items please save your seo first.");
    }
};
</script>
<template>
    <header class="relative">
        <div class="">
            <div class="container-1320 mx-auto">
                <div class="flex items-center justify-between flex-wrap gap-4 py-6">
                    <Contact />

                    <SiteTitle />

                    <div class="flex items-center gap-8">
                        <SocialIcon />
                        <HeaderButton />
                    </div>
                </div>
            </div>
        </div>
        <div class="border-t border-[rgb(var(--base-color-30))] py-6">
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
