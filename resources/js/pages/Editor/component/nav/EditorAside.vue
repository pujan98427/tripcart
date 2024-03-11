<script setup lang="ts">
import { ref } from 'vue';
import HeaderSvg from '@/svgs/HeaderSvg.vue';
import FooterSvg from '@/svgs/FooterSvg.vue';
import BodySvg from '@/svgs/BodySvg.vue';
import SettingSvg from '@/svgs/SettingSvg.vue';
import AddInsideCircleSvg from '@/svgs/AddInsideCircleSvg.vue';
import DeleteSvg from '@/svgs/DeleteSvg.vue';
import DragSvg from '@/svgs/DragSvg.vue';
import HorizontalDotSvg from '@/svgs/HorizontalDotSvg.vue';
import ChevronDownSvg from '@/svgs/ChevronDownSvg.vue';
import { useBuilderStore } from '@/store/useBuilderStore.js';
import DropdownCard from '@/components/DropdownCard.vue';
import CopySvg from '@/svgs/CopySvg.vue';
import EyeOffSvg from '@/svgs/EyeOffSvg.vue';
import Accordion from '@/components/Accordion.vue';
import Slider from "@vueform/slider";
import "@vueform/slider/themes/default.css";


const builderStore = useBuilderStore();
const handleToggle = () => {
    builderStore.openPredefineBlock()
}
const expandDropdown = ref();

const selectedOption = ref('layout');
function handleTabChange(event) {
    selectedOption.value = event.target.value;
}

const counter = ref<number>(1);
function showDropdown() {
    if (expandDropdown.value) {
        expandDropdown.value = false;
        counter.value = 1;
    } else {
        expandDropdown.value = true;
    }
}

function outsideClicked() {
    if (expandDropdown.value) {
        if (counter.value > 1) {
            counter.value = 1;
            expandDropdown.value = false;
        } else {
            counter.value++;
        }
    }
}
let spacing = ref(20);

function updateAgeRange(count: string): void {
    const newValue = parseInt(count);
    if (!isNaN(newValue)) {
        spacing = newValue;
    }
}
</script>

<template>
    <div class="">
        <h2 class="text-xl px-6 py-4">
            Homepage
        </h2>
        <div class="border-b border-base-20"></div>
        <div class="pt-6">
            <div class="flex items-center justify-between text-sm px-6 ">
                <span class=" ">
                    Header
                </span>
                <span class="text-base-50">
                    <SettingSvg />
                </span>
            </div>
            <ul class="space-y-2 px-4 py-6">
                <li class="flex items-center justify-between text-sm p-2 rounded-lg hover:bg-[#F1F1F1] group">
                    <span class="flex items-center gap-2">
                        <HeaderSvg />
                        Top Header
                    </span>
                    <span class="text-base-50 group-hover:text-base-100 inline-flex items-center gap-2">
                        <SettingSvg />
                    </span>
                </li>
                <li class="flex items-center justify-between text-sm p-2 rounded-lg hover:bg-[#F1F1F1] group">
                    <span class="flex items-center gap-2">
                        <HeaderSvg />
                        Navigation
                    </span>
                    <span class="text-base-50 group-hover:text-base-100 inline-flex items-center gap-2">
                        <SettingSvg />
                    </span>
                </li>
                <li class="flex items-center justify-between text-sm p-2 rounded-lg text-primary-100 hover:bg-[#F1F1F1] group cursor-pointer"
                    @click.prevent="handleToggle">
                    <span class="flex items-center gap-2">
                        <AddInsideCircleSvg />
                        Add Predesigned Block
                    </span>
                    <span class="text-base-50 group-hover:text-base-100 inline-flex items-center gap-2">
                        <SettingSvg />
                    </span>
                </li>
            </ul>
        </div>
        <div class="border-b border-base-30"></div>
        <div class="pt-6">
            <div class="flex items-center justify-between text-sm px-6 ">
                <span class="font-semibold ">
                    Content
                </span>
                <span class="text-base-50">
                    <SettingSvg />
                </span>
            </div>
            <ul class="space-y-2 px-4 py-6">
                <li class="flex items-center justify-between text-sm p-2 rounded-lg hover:bg-[#F1F1F1] group">
                    <span class="flex items-center gap-2">
                        <span class="grid place-items-center w-4  relative">
                            <span
                                class="group-hover:opacity-0 w-full grid transition-all  duration-100 opacity-100 absolute">
                                <BodySvg />
                            </span>
                            <span
                                class="opacity-0  w-full transition-all grid absolute duration-100 group-hover:opacity-100">
                                <DragSvg />
                            </span>
                        </span>
                        Featured Services
                    </span>
                    <span class="text-base-50 group-hover:text-base-100 inline-flex items-center gap-2">
                        <DeleteSvg
                            class="invisible opacity-0 group-hover:opacity-100 transition-all duration-100  group-hover:visible" />
                        <SettingSvg />
                    </span>
                </li>
                <li class="flex items-center justify-between text-sm p-2 rounded-lg hover:bg-[#F1F1F1] group">
                    <span class="flex items-center gap-2">
                        <span class="grid place-items-center w-4  relative">
                            <span
                                class="group-hover:opacity-0 w-full grid transition-all  duration-100 opacity-100 absolute">
                                <BodySvg />
                            </span>
                            <span
                                class="opacity-0  w-full transition-all grid absolute duration-100 group-hover:opacity-100">
                                <DragSvg />
                            </span>
                        </span>
                        Trips Collection 1
                    </span>
                    <span class="text-base-50 group-hover:text-base-100 inline-flex items-center gap-2">
                        <DeleteSvg
                            class="invisible opacity-0 group-hover:opacity-100 transition-all duration-100  group-hover:visible" />
                        <SettingSvg />
                    </span>
                </li>
                <li class="flex items-center justify-between text-sm p-2 rounded-lg hover:bg-[#F1F1F1] group">
                    <span class="flex items-center gap-2">
                        <span class="grid place-items-center w-4  relative">
                            <span
                                class="group-hover:opacity-0 w-full grid transition-all  duration-100 opacity-100 absolute">
                                <BodySvg />
                            </span>
                            <span
                                class="opacity-0  w-full transition-all grid absolute duration-100 group-hover:opacity-100">
                                <DragSvg />
                            </span>
                        </span>
                        About
                    </span>
                    <span class="text-base-50 group-hover:text-base-100 inline-flex items-center gap-2">
                        <DeleteSvg
                            class="invisible opacity-0 group-hover:opacity-100 transition-all duration-100  group-hover:visible" />
                        <SettingSvg />
                    </span>
                </li>
                <li class="flex items-center justify-between text-sm p-2 rounded-lg hover:bg-[#F1F1F1] group">
                    <span class="flex items-center gap-2">
                        <span class="grid place-items-center w-4  relative">
                            <span
                                class="group-hover:opacity-0 w-full grid transition-all  duration-100 opacity-100 absolute">
                                <BodySvg />
                            </span>
                            <span
                                class="opacity-0  w-full transition-all grid absolute duration-100 group-hover:opacity-100">
                                <DragSvg />
                            </span>
                        </span>
                        Destinations 1
                    </span>
                    <span class="text-base-50 group-hover:text-base-100 inline-flex items-center gap-2">
                        <DeleteSvg
                            class="invisible opacity-0 group-hover:opacity-100 transition-all duration-100  group-hover:visible" />
                        <SettingSvg />
                    </span>
                </li>
                <li class="flex items-center justify-between text-sm p-2 rounded-lg hover:bg-[#F1F1F1] group">
                    <span class="flex items-center gap-2">
                        <span class="grid place-items-center w-4  relative">
                            <span
                                class="group-hover:opacity-0 w-full grid transition-all  duration-100 opacity-100 absolute">
                                <BodySvg />
                            </span>
                            <span
                                class="opacity-0  w-full transition-all grid absolute duration-100 group-hover:opacity-100">
                                <DragSvg />
                            </span>
                        </span>
                        Trips Collection 2
                    </span>
                    <span class="text-base-50 group-hover:text-base-100 inline-flex items-center gap-2">
                        <DeleteSvg
                            class="invisible opacity-0 group-hover:opacity-100 transition-all duration-100  group-hover:visible" />
                        <SettingSvg />
                    </span>
                </li>
                <li class="flex items-center justify-between text-sm p-2 rounded-lg hover:bg-[#F1F1F1] group">
                    <span class="flex items-center gap-2">
                        <span class="grid place-items-center w-4  relative">
                            <span
                                class="group-hover:opacity-0 w-full grid transition-all  duration-100 opacity-100 absolute">
                                <BodySvg />
                            </span>
                            <span
                                class="opacity-0  w-full transition-all grid absolute duration-100 group-hover:opacity-100">
                                <DragSvg />
                            </span>
                        </span>
                        Activities 1
                    </span>
                    <span class="text-base-50 group-hover:text-base-100 inline-flex items-center gap-2">
                        <DeleteSvg
                            class="invisible opacity-0 group-hover:opacity-100 transition-all duration-100  group-hover:visible" />
                        <SettingSvg />
                    </span>
                </li>
                <li class="flex items-center justify-between text-sm p-2 rounded-lg hover:bg-[#F1F1F1] group">
                    <span class="flex items-center gap-2">
                        <span class="grid place-items-center w-4  relative">
                            <span
                                class="group-hover:opacity-0 w-full grid transition-all  duration-100 opacity-100 absolute">
                                <BodySvg />
                            </span>
                            <span
                                class="opacity-0  w-full transition-all grid absolute duration-100 group-hover:opacity-100">
                                <DragSvg />
                            </span>
                        </span>
                        Call To Action
                    </span>
                    <span class="text-base-50 group-hover:text-base-100 inline-flex items-center gap-2">
                        <DeleteSvg
                            class="invisible opacity-0 group-hover:opacity-100 transition-all duration-100  group-hover:visible" />
                        <SettingSvg />
                    </span>
                </li>
                <li class="flex items-center justify-between text-sm p-2 rounded-lg hover:bg-[#F1F1F1] group">
                    <span class="flex items-center gap-2">
                        <span class="grid place-items-center w-4  relative">
                            <span
                                class="group-hover:opacity-0 w-full grid transition-all  duration-100 opacity-100 absolute">
                                <BodySvg />
                            </span>
                            <span
                                class="opacity-0  w-full transition-all grid absolute duration-100 group-hover:opacity-100">
                                <DragSvg />
                            </span>
                        </span>
                        Gallery
                    </span>
                    <span class="text-base-50 group-hover:text-base-100 inline-flex items-center gap-2">
                        <DeleteSvg
                            class="invisible opacity-0 group-hover:opacity-100 transition-all duration-100  group-hover:visible" />
                        <SettingSvg />
                    </span>
                </li>
                <li class="flex items-center justify-between text-sm p-2 rounded-lg hover:bg-[#F1F1F1] group">
                    <span class="flex items-center gap-2">
                        <span class="grid place-items-center w-4  relative">
                            <span
                                class="group-hover:opacity-0 w-full grid transition-all  duration-100 opacity-100 absolute">
                                <BodySvg />
                            </span>
                            <span
                                class="opacity-0  w-full transition-all grid absolute duration-100 group-hover:opacity-100">
                                <DragSvg />
                            </span>
                        </span>
                        Blog 1
                    </span>
                    <span class="text-base-50 group-hover:text-base-100 inline-flex items-center gap-2">
                        <DeleteSvg
                            class="invisible opacity-0 group-hover:opacity-100 transition-all duration-100  group-hover:visible" />
                        <SettingSvg />
                    </span>
                </li>
                <li class="flex items-center justify-between text-sm p-2 rounded-lg hover:bg-[#F1F1F1] group">
                    <span class="flex items-center gap-2">
                        <span class="grid place-items-center w-4  relative">
                            <span
                                class="group-hover:opacity-0 w-full grid transition-all  duration-100 opacity-100 absolute">
                                <BodySvg />
                            </span>
                            <span
                                class="opacity-0  w-full transition-all grid absolute duration-100 group-hover:opacity-100">
                                <DragSvg />
                            </span>
                        </span>
                        Clients & Partners
                    </span>
                    <span class="text-base-50 group-hover:text-base-100 inline-flex items-center gap-2">
                        <DeleteSvg
                            class="invisible opacity-0 group-hover:opacity-100 transition-all duration-100  group-hover:visible" />
                        <SettingSvg />
                    </span>
                </li>

                <li class="flex items-center justify-between text-sm p-2 rounded-lg text-primary-100 hover:bg-[#F1F1F1] group cursor-pointer"
                    @click.prevent="handleToggle">
                    <span class="flex items-center gap-2">
                        <AddInsideCircleSvg />
                        Add Predesigned Block
                    </span>
                    <span class="text-base-50 group-hover:text-base-100 inline-flex items-center gap-2">
                        <SettingSvg />
                    </span>
                </li>
            </ul>
        </div>
        <div class="border-b border-base-30"></div>
        <div class="pt-6">
            <div class="flex items-center justify-between text-sm px-6 ">
                <span class="font-semibold ">
                    Footer
                </span>
                <span class="text-base-50">
                    <SettingSvg />
                </span>
            </div>
            <ul class="space-y-2 px-4 py-6">
                <li class="flex items-center justify-between text-sm p-2 rounded-lg hover:bg-[#F1F1F1] group">
                    <span class="flex items-center gap-2">
                        <FooterSvg />
                        Top Header
                    </span>
                    <span class="text-base-50 group-hover:text-base-100 inline-flex items-center gap-2">
                        <DeleteSvg
                            class="invisible opacity-0 group-hover:opacity-100 transition-all duration-100  group-hover:visible" />
                        <SettingSvg />
                    </span>
                </li>
                <li class="flex items-center justify-between text-sm p-2 rounded-lg hover:bg-[#F1F1F1] group">
                    <span class="flex items-center gap-2">
                        <FooterSvg />
                        Info Footer
                    </span>
                    <span class="text-base-50 group-hover:text-base-100 inline-flex items-center gap-2">
                        <DeleteSvg
                            class="invisible opacity-0 group-hover:opacity-100 transition-all duration-100  group-hover:visible" />
                        <SettingSvg />
                    </span>
                </li>
                <li class="flex items-center justify-between text-sm p-2 rounded-lg text-primary-100 hover:bg-[#F1F1F1] group"
                    @click="showBlockPanel">
                    <span class="flex items-center gap-2">
                        <AddInsideCircleSvg />
                        Bottom Footer
                    </span>
                    <span class="text-base-50 group-hover:text-base-100 inline-flex items-center gap-2">
                        <DeleteSvg
                            class="invisible opacity-0 group-hover:opacity-100 transition-all duration-100  group-hover:visible" />
                        <SettingSvg />
                    </span>
                </li>
            </ul>
        </div>
    </div>

    <!-- setting -->

    <div class="">
        <h2 class="text-xl px-6 py-4 inline-flex items-center">
            <button class=" -rotate-90 inline-block">
                <ChevronDownSvg />
            </button> <span
                class="border-l border-base-30 pl-3 ml-4 inline-flex items-center leading-[1.3]">Homepage</span>
        </h2>
        <div class="border-b border-base-20"></div>
        <div class="  flex bg-white ">
            <span class="flex-1">
                <input id="travel-layout" v-model="selectedOption" class="hidden peer" name="" type="radio"
                    value="layout" @change="handleTabChange">
                <label
                    class="block gap-2 py-3.5  cursor-pointer  text-sm font-semibold peer-checked:bg-primary-10 border-b-2 border-white peer-checked:border-primary-100  hover:border-primary-100 peer-checked:text-primary-100  hover:text-primary-500  hover:bg-primary-10 transition-all duration-300 w-full text-center ease-in-out px-6"
                    for="travel-layout">
                    Layout </label>
            </span>
            <span class="flex-1">
                <input id="travel-style" v-model="selectedOption" class="hidden peer" name="" type="radio" value="style"
                    @change="handleTabChange">
                <label
                    class="block gap-2 py-3.5  cursor-pointer  text-sm font-semibold peer-checked:bg-primary-10 border-b-2 border-white peer-checked:border-primary-100  hover:border-primary-100 peer-checked:text-primary-100  hover:text-primary-500  hover:bg-primary-10 transition-all duration-300 w-full text-center ease-in-out px-6"
                    for="travel-style">
                    Style</label>
            </span>

        </div>
        <div class="border-b border-base-20"></div>
        <div v-if="selectedOption === 'layout'">
            <div class="pt-6">
                <div class="flex items-center justify-between text-sm px-6 ">
                    <span class="font-semibold ">
                        Hero Section
                    </span>
                    <span class="text-base-100 pl-2  relative">
                        <span class=" cursor-pointer hover:bg-[#EFF1F5] inline-block rounded-md px-1 "
                            :class="expandDropdown ? 'bg-[#EFF1F5]' : ''" @click="showDropdown">
                            <HorizontalDotSvg />
                        </span>
                        <transition enter-active-class="transition ease-out duration-100"
                            enter-from-class="transform opacity-0 scale-95"
                            enter-to-class="transform opacity-100 scale-100"
                            leave-active-class="transition ease-in duration-75"
                            leave-from-class="transform opacity-100 scale-100"
                            leave-to-class="transform opacity-0 scale-95">
                            <DropdownCard v-if="expandDropdown" class="min-w-[180px] right-0" :left="true" :pointedArrow="false"
                                @outside="outsideClicked">


                                <div class="mx-1.5 my-1">
                                    <router-link to="#"
                                        class="px-2 cursor-pointer w-full text-left py-2 rounded-md flex items-center font-semibold text-sm  hover:bg-[#F1F1F1] ">
                                        <span class="inline-block mr-3.5">
                                            <CopySvg />
                                        </span><span>Clone</span>
                                    </router-link>
                                </div>
                                <div class="mx-1.5 my-1">
                                    <router-link to="change-password"
                                        class="px-2 cursor-pointer w-full text-left py-2 rounded-md flex items-center font-semibold text-sm  hover:bg-[#F1F1F1] ">
                                        <span class="inline-block mr-3.5">
                                            <EyeOffSvg />
                                        </span><span>Hide</span>
                                    </router-link>
                                </div>
                                <div class="mx-1.5 mt-1">
                                    <router-link to="change-password"
                                        class="px-2 cursor-pointer w-full text-left py-2 rounded-md flex items-center font-semibold text-sm  hover:bg-[#F1F1F1] ">
                                        <span class="inline-block mr-3.5">
                                            <DeleteSvg />
                                        </span><span>Remove</span>
                                    </router-link>
                                </div>

                            </DropdownCard>
                        </Transition>
                    </span>
                </div>
                <div class="border-b border-base-20 my-4"></div>
                <div class=" px-6 ">
                    <span class="text-sm inline-block">
                        Container width
                    </span>
                    <div class="mt-4 p-1 rounded-lg flex items-center bg-base-10 space-x-1">
                        <span class="block flex-1">
                            <input id="container-width" class="hidden peer" name="containerWidth" type="radio"
                                value="Container" checked>
                            <label
                                class=" gap-2 py-2 inline-block rounded-md cursor-pointer  text-sm  peer-checked:bg-white peer-checked:shadow-17  hover:shadow-17 hover:bg-white transition-all duration-300 w-full text-center ease-in-out px-4"
                                for="container-width">
                                Container </label>
                        </span>
                        <span class="block flex-1">
                            <input id="container-full" class="hidden peer" name="containerWidth" type="radio"
                                value="full">
                            <label
                                class="inline-block gap-2 py-2 rounded-md cursor-pointer text-sm  peer-checked:bg-white peer-checked:shadow-17  hover:shadow-17 hover:bg-white transition-all duration-300 ease-in-out px-4 w-full text-center"
                                for="container-full">
                                Full
                            </label>
                        </span>

                    </div>
                </div>
                <div class=" px-6 mt-6">
                    <span class="text-sm inline-block">
                        Container height
                    </span>
                    <div class="mt-4 p-1 rounded-lg flex items-center bg-base-10 space-x-1">
                        <span class="block flex-1">
                            <input id="min-height" class="hidden peer" name="containerHeight" type="radio"
                                value="min-height">
                            <label
                                class=" gap-2 py-2 inline-block rounded-md cursor-pointer  text-sm  peer-checked:bg-white peer-checked:shadow-17  hover:shadow-17 hover:bg-white transition-all whitespace-nowrap duration-300 w-full text-center ease-in-out px-2"
                                for="min-height">
                                Min height </label>
                        </span>
                        <span class="block flex-1">
                            <input id="full-screen" class="hidden peer" name="containerHeight" type="radio"
                                value="full-screen">
                            <label
                                class="inline-block gap-2 py-2 rounded-md cursor-pointer text-sm  peer-checked:bg-white peer-checked:shadow-17  hover:shadow-17 hover:bg-white whitespace-nowrap transition-all duration-300 ease-in-out px-2 w-full text-center"
                                for="full-screen">
                                Full screen
                            </label>
                        </span>
                        <span class="block flex-1">
                            <input id="height-auto" class="hidden peer" name="containerHeight" type="radio"
                                value="height-auto" checked>
                            <label
                                class="inline-block gap-2 py-2 rounded-md cursor-pointer text-sm  peer-checked:bg-white peer-checked:shadow-17  hover:shadow-17 hover:bg-white transition-all duration-300 ease-in-out px-2 w-full text-center"
                                for="height-auto">
                                Auto
                            </label>
                        </span>

                    </div>
                </div>
                <div class="border-b border-base-20 my-4"></div>
                <div class="">
                    <Accordion class="px-6 ">
                        <template #AccodionTitle>
                            <strong class="text-sm font-semibold">Spacing</strong>
                        </template>

                        <div class=" mt-4 space-y-6   px-4 -mx-4 ">
                            <div class="">
                                <label class="text-sm ">Top spacing</label>
                                <div class="flex-1 flex gap-4 items-center mt-2.5">

                                    <Slider id="title-size" v-model="spacing" :tooltips="false"></Slider>

                                    <div contenteditable="true" @input="updateAgeRange($event.target.textContent)"
                                        class="text-primary-100 openInput inline- items-center text-xs py-1.5 px-1.5 rounded shadow-1 border border-primary-100 text-base-100 whitespace-nowrap">
                                        {{ spacing }}&nbsp; px
                                    </div>


                                </div>
                            </div>
                            <div class="">
                                <label class="text-sm ">Bottom spacing</label>
                                <div class="flex-1 flex gap-4 items-center mt-2.5">

                                    <Slider id="title-size" v-model="spacing" :tooltips="false"></Slider>

                                    <div contenteditable="true" @input="updateAgeRange($event.target.textContent)"
                                        class=" text-primary-100 openInput inline- items-center text-xs py-1.5 px-1.5 rounded shadow-1 border border-primary-100 text-base-100 whitespace-nowrap">
                                        {{ spacing }}&nbsp; px
                                    </div>


                                </div>
                            </div>
                            <div class="">
                                <label class="text-sm ">Left spacing</label>
                                <div class="flex-1 flex gap-4 items-center mt-2.5">

                                    <Slider id="title-size" v-model="spacing" :tooltips="false"></Slider>

                                    <div contenteditable="true" @input="updateAgeRange($event.target.textContent)"
                                        class=" text-primary-100 openInput inline- items-center text-xs py-1.5 px-1.5 rounded shadow-1 border border-primary-100 text-base-100 whitespace-nowrap">
                                        {{ spacing }}&nbsp; px
                                    </div>


                                </div>
                            </div>
                            <div class="">
                                <label class="text-sm ">Right spacing</label>
                                <div class="flex-1 flex gap-4 items-center mt-2.5">

                                    <Slider id="title-size" v-model="spacing" :tooltips="false"></Slider>

                                    <div contenteditable="true" @input="updateAgeRange($event.target.textContent)"
                                        class=" text-primary-100 openInput inline- items-center text-xs py-1.5 px-1.5 rounded shadow-1 border border-primary-100 text-base-100 whitespace-nowrap">
                                        {{ spacing }}&nbsp; px
                                    </div>


                                </div>
                            </div>

                        </div>
                    </Accordion>
                </div>
            </div>
        </div>
        <div v-if="selectedOption === 'style'">

        </div>


    </div>
</template>
