<script lang="ts" setup>
import Bars3IconSvgVue from '@/svgs/Bars3IconSvg.vue';
import ChevronDownSvgVue from '@/svgs/ChevronDownSvg.vue';
import ChevronRightSvgVue from '@/svgs/ChevronRightSvg.vue';
import axios, { AxiosError, AxiosResponse } from 'axios';
import { onMounted, ref } from 'vue';
import EditorSelection from '../../Selection/EditorSelection.vue';

interface PropsInterface {
    name: string;
    index: string | number;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    name: 'Default Section',
    index: 0
});
const navigations = ref({});
const navigationLists = ref({});
onMounted(() => {
    getNavigationLists();
    getNavigations();
});

const getNavigations = (() => {
    axios
        .get('/api/v1/navigations/lists')
        .then((response: AxiosResponse) => {
            navigations.value = response.data;
        })
        .catch((error: AxiosError) => {
            console.log('Unable to fetch items please save your seo first.');
        });
});

const getNavigationLists = (() => {
    axios
        .get('/api/v1/navigations')
        .then((response: AxiosResponse) => {
            navigationLists.value = response.data.data;
        })
        .catch((error: AxiosError) => {
            console.log('Unable to fetch items please save your seo first.');
        });
});
</script>
<template>
    <header class="container-1320 mx-auto">
        <nav aria-label="Global" class="flex items-center justify-between  py-4 ">
            <div class="flex lg:flex-1">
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
            <div class="flex lg:hidden">
                <button class="-m-2.5 inline-flex items-center justify-center rounded-md p-2.5 text-base-100"
                        type="button"
                >
                    <span class="sr-only">Open main menu</span>
                    <Bars3IconSvgVue />
                </button>
            </div>
            <div class="hidden lg:flex lg:items-center lg:gap-x-8">
                <div class="lg:flex  lg:gap-x-8 ">
                    <ul class="lg:flex lg:gap-x-8 desktop-menu">
                        <li v-for="(navigation,index) in navigations"
                            :key="index" :class="'relative group' + ((navigation.links && navigation.links.length>0) ? ' has-children' : '')"
                        >
                            <a v-if="(navigation.links && navigation.links.length<1)" :href="navigation.link "
                               class="group-hover:text-primary-100 hover:text-primary-100">{{ navigation.label }}</a>
                            <span v-else
                                  class="inline-flex group items-center gap-2 hover:text-primary-100 cursor-pointer">
                                        {{ navigation.label }}
                                        <span class="inline-block rotate-180 text-base-90 group-hover:text-primary-100">
                                            <ChevronDownSvgVue />
                                        </span>
                                    </span>
                            <ul
                                class="sub-menu opacity-0 rounded-lg invisible absolute top-full left-0 z-10 bg-white  shadow-8 min-w-[230px]">
                                <li
                                    v-for="(secondLevel, levelindex) in navigation.links"
                                    :key="levelindex"
                                    :class="(secondLevel.links && secondLevel.links.length>0) ? ' has-children' : ''" class="relative group"
                                >
                                    <template v-if="(secondLevel.links && secondLevel.links.length>0)">
                                        <a :href=" secondLevel.link"
                                           class="px-3.5 py-2 flex justify-between items-center hover:text-primary-100">
                                            {{ secondLevel.label }}
                                            <span class="inline-block rotate-90 text-base-90">
                                                            <ChevronDownSvgVue />
                                                        </span>
                                        </a>
                                        <ul
                                            class="sub-menu opacity-0 rounded-lg invisible absolute z-10 bg-white shadow-8  min-w-[230px]">
                                            <li v-for="(thirdLevel, thirdindex) in secondLevel['links']"
                                                :key="thirdindex"
                                                class="relative group">
                                                <a :href="thirdLevel.link"
                                                   class="px-3.5 py-2 block hover:text-primary-100">{{ thirdLevel.label
                                                    }}</a>
                                            </li>
                                        </ul>
                                    </template>
                                    <a v-else :href="secondLevel.link"
                                       class="px-3.5 py-2 block hover:text-primary-100">{{ secondLevel.label }}</a>
                                </li>
                            </ul>
                        </li>
                    </ul>

                </div>
                <div class=" ">
                    <a class="group inline-flex items-center gap-2 text-white rounded-full bg-gradient-custom  font-medium transition-all     px-5 py-3"
                       href="#">
                        Customized Tours
                        <ChevronRightSvgVue />
                    </a>
                </div>
            </div>
        </nav>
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
    transition: max-height .3s ease-in-out;
}

.mobile-menu ul ul {

    margin-left: 15px;
    transition: max-height .3s ease-in-out;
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
