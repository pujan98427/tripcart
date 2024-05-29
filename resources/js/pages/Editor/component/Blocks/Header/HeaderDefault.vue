<script lang="ts" setup>
import { reactive, computed, watch } from "vue";
import Bars3IconSvgVue from "@/svgs/Bars3IconSvg.vue";
import ChevronDownSvgVue from "@/svgs/ChevronDownSvg.vue";
import { onMounted, ref } from "vue";

import TwitterSvgVue from "@/svgs/TwitterSvg.vue";
import FacebookSvgVue from "@/svgs/FacebookSvg.vue";
import InstagramSvgVue from "@/svgs/InstagramSvg.vue";
import EmailSvg from "@/svgs/EmailSvg.vue";
import PhoneSvg from "@/svgs/PhoneSvg.vue";
import { getNavigation, getNavigationList } from "@/services/editor";
import EditorSelection from "../../Selection/EditorSelection.vue";
import SiteTitle from "./components/SiteTitle.vue";
import Contact from "./components/Contact.vue";
import SocialIcon from "./components/SocialIcon.vue";
import HeaderButton from "./components/HeaderButton.vue";
import Navigation from "./components/Navigation.vue";


interface PropsInterface {
    name: string;
    index: string | number;
}
interface Styles {
    topBackgroundColor: string;
    topTextColor: string;
    topIconColor: string;
}
const styles = reactive<Styles>({
    topBackgroundColor:"#30374f",
    topTextColor:"#fff",
    topIconColor:"#2A85FF",

});
const props = withDefaults(defineProps<PropsInterface>(), {
    name: "Default Section",
    index: 0,
});
// const navigations = ref({});
// const navigationLists = ref({});
// onMounted(() => {
//     // getNavigationLists();
//     // getNavigations();
// });

const getNavigations = async () => {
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
    <component :is="'style'">
        #userBlockLayout-{{index}} {
            --topHeaderBackgroundColor:{{ styles.topBackgroundColor }};
             --topHeaderTextColor: {{ styles.topTextColor}};
             --topHeaderIconColor: {{ styles.topIconColor}};
        }
    </component>
    <header id="userBlockLayout-{{index }}" class="relative" >
        <div class="bg-[var(--topHeaderBackgroundColor)] hidden md:block">
            <div class="container-1320 mx-auto">
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <Contact />
                    <div class="flex items-center gap-8">
                       <SocialIcon />
                       <HeaderButton /> 
                      
                    </div>
                </div>
            </div>
        </div>
        <div class="container-1320 mx-auto">
            <nav
                aria-label="Global"
                class="flex items-center justify-between py-4"
            >
                <div class="flex lg:flex-1">
                   <SiteTitle />
                </div>
                <Navigation />
               
            </nav>
        </div>
    </header>
</template>
<style scoped>
@import url('./HeaderSass/header.scss');
</style>
