<script setup lang="ts">
import { ref } from "vue";
import {
    AddInsideCircleSvg,
    BodySvg,
    Accordion,
    ChevronDownSvg,
    CopySvg,
    DeleteSvg,
    DropdownCard,
    DragSvg,
    EyeOffSvg,
    FooterSvg,
    HeaderSvg,
    HorizontalDotSvg,
    SettingSvg,
    UploadSvg,
} from "../../helpers/editorAsideSvgImporter";
import { useBuilderStore } from "@/store/useBuilderStore.js";
import Slider from "@vueform/slider";
import "@vueform/slider/themes/default.css";
import Input from "@/components/Input.vue";
import CheckBox from "@/components/CheckBox.vue";
import EditorHeaderAside from "./EditorHeaderAside.vue";
import EditorContentAside from "./EditorContentAside.vue";
import EditorFooterAside from "./EditorFooterAside.vue";

const builderStore = useBuilderStore();

const handleToggle = () => {
    document.body.style.overflow = "hidden";
    builderStore.openPredefineBlock();
};

const selectedOption = ref("layout");
function handleTabChange(event) {
    selectedOption.value = event.target.value;
}


let spacing = ref(20);

function updateAgeRange(count: string): void {
    const newValue = parseInt(count);
    if (!isNaN(newValue)) {
        spacing.value = newValue;
    }
}

const collapseSetting = ()=>{
    builderStore.openSettingTab = false;
    builderStore.settingTitle = '';
    builderStore.settings = '';
};
</script>

<template>
    <!-- setting -->

    <div class="" v-if="builderStore.openSettingTab">
        <h2 class="text-xl px-6 py-4 inline-flex items-center">
            <button class="-rotate-90 inline-block" @click="collapseSetting">
                <ChevronDownSvg />
            </button>
            <span
                class="border-l border-base-30 pl-3 ml-4 inline-flex items-center leading-[1.3]"
                >{{ builderStore.settingTitle }}</span
            >
        </h2>
        <div class="border-b border-base-20"></div>
        <div class="flex bg-white">
            <span class="flex-1">
                <input
                    id="travel-layout"
                    v-model="selectedOption"
                    class="hidden peer"
                    name=""
                    type="radio"
                    value="layout"
                    @change="handleTabChange"
                />
                <label
                    class="block gap-2 py-3.5 cursor-pointer text-sm font-semibold peer-checked:bg-primary-10 border-b-2 border-white peer-checked:border-primary-100 hover:border-primary-100 peer-checked:text-primary-100 hover:text-primary-500 hover:bg-primary-10 transition-all duration-300 w-full text-center ease-in-out px-6"
                    for="travel-layout"
                >
                    Layout
                </label>
            </span>
            <span class="flex-1">
                <input
                    id="travel-style"
                    v-model="selectedOption"
                    class="hidden peer"
                    name=""
                    type="radio"
                    value="style"
                    @change="handleTabChange"
                />
                <label
                    class="block gap-2 py-3.5 cursor-pointer text-sm font-semibold peer-checked:bg-primary-10 border-b-2 border-white peer-checked:border-primary-100 hover:border-primary-100 peer-checked:text-primary-100 hover:text-primary-500 hover:bg-primary-10 transition-all duration-300 w-full text-center ease-in-out px-6"
                    for="travel-style"
                >
                    Style</label
                >
            </span>
        </div>
        <div class="border-b border-base-20"></div>
        <div class="">
            <div class="mt-4 space-y-6 px-4 -mx-4">
                <div class="" v-for="(setting, index) in builderStore.settings" :key="index">
                    <label class="text-sm">{{ setting.title }}</label>
                    <div class="mt-4">
                        <Input
                            placeholder="Paste your link here..."
                            type="url"
                            v-model="setting.value"
                        />
                    </div>
                </div>
            </div>
        </div>
        <div v-if="selectedOption === 'layout'">
            <div class="pt-6">
                <div class="flex items-center justify-between text-sm px-6">
                    <span class="font-semibold"> Hero Section </span>
                    <span class="text-base-100 pl-2 relative">
                        <span
                            class="cursor-pointer hover:bg-[#EFF1F5] inline-block rounded-md px-1"
                            :class="expandDropdown ? 'bg-[#EFF1F5]' : ''"
                            @click="showDropdown"
                        >
                            <HorizontalDotSvg />
                        </span>
                        <transition
                            enter-active-class="transition ease-out duration-100"
                            enter-from-class="transform opacity-0 scale-95"
                            enter-to-class="transform opacity-100 scale-100"
                            leave-active-class="transition ease-in duration-75"
                            leave-from-class="transform opacity-100 scale-100"
                            leave-to-class="transform opacity-0 scale-95"
                        >
                            <DropdownCard
                                v-if="expandDropdown"
                                class="min-w-[180px] right-0"
                                :left="true"
                                :pointedArrow="false"
                                @outside="outsideClicked"
                            >
                                <div class="mx-1.5 my-1">
                                    <router-link
                                        to="#"
                                        class="px-2 cursor-pointer w-full text-left py-2 rounded-md flex items-center font-semibold text-sm hover:bg-[#F1F1F1]"
                                    >
                                        <span class="inline-block mr-3.5">
                                            <CopySvg /> </span
                                        ><span>Clone</span>
                                    </router-link>
                                </div>
                                <div class="mx-1.5 my-1">
                                    <router-link
                                        to="change-password"
                                        class="px-2 cursor-pointer w-full text-left py-2 rounded-md flex items-center font-semibold text-sm hover:bg-[#F1F1F1]"
                                    >
                                        <span class="inline-block mr-3.5">
                                            <EyeOffSvg /> </span
                                        ><span>Hide</span>
                                    </router-link>
                                </div>
                                <div class="mx-1.5 mt-1">
                                    <router-link
                                        to="change-password"
                                        class="px-2 cursor-pointer w-full text-left py-2 rounded-md flex items-center font-semibold text-sm hover:bg-[#F1F1F1]"
                                    >
                                        <span class="inline-block mr-3.5">
                                            <DeleteSvg /> </span
                                        ><span>Remove</span>
                                    </router-link>
                                </div>
                            </DropdownCard>
                        </transition>
                    </span>
                </div>
                <div class="border-b border-base-20 my-4"></div>
                <div class="px-6">
                    <span class="text-sm inline-block"> Container width </span>
                    <div
                        class="mt-4 p-1 rounded-lg flex items-center bg-base-10 space-x-1"
                    >
                        <span class="block flex-1">
                            <input
                                id="container-width"
                                class="hidden peer"
                                name="containerWidth"
                                type="radio"
                                value="Container"
                                checked
                            />
                            <label
                                class="gap-2 py-2 inline-block rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 w-full text-center ease-in-out px-4"
                                for="container-width"
                            >
                                Container
                            </label>
                        </span>
                        <span class="block flex-1">
                            <input
                                id="container-full"
                                class="hidden peer"
                                name="containerWidth"
                                type="radio"
                                value="full"
                            />
                            <label
                                class="inline-block gap-2 py-2 rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 ease-in-out px-4 w-full text-center"
                                for="container-full"
                            >
                                Full
                            </label>
                        </span>
                    </div>
                </div>
                <div class="px-6 mt-6">
                    <span class="text-sm inline-block"> Container height </span>
                    <div
                        class="mt-4 p-1 rounded-lg flex items-center bg-base-10 space-x-1"
                    >
                        <span class="block flex-1">
                            <input
                                id="min-height"
                                class="hidden peer"
                                name="containerHeight"
                                type="radio"
                                value="min-height"
                            />
                            <label
                                class="gap-2 py-2 inline-block rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all whitespace-nowrap duration-300 w-full text-center ease-in-out px-2"
                                for="min-height"
                            >
                                Min height
                            </label>
                        </span>
                        <span class="block flex-1">
                            <input
                                id="full-screen"
                                class="hidden peer"
                                name="containerHeight"
                                type="radio"
                                value="full-screen"
                            />
                            <label
                                class="inline-block gap-2 py-2 rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white whitespace-nowrap transition-all duration-300 ease-in-out px-2 w-full text-center"
                                for="full-screen"
                            >
                                Full screen
                            </label>
                        </span>
                        <span class="block flex-1">
                            <input
                                id="height-auto"
                                class="hidden peer"
                                name="containerHeight"
                                type="radio"
                                value="height-auto"
                                checked
                            />
                            <label
                                class="inline-block gap-2 py-2 rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 ease-in-out px-2 w-full text-center"
                                for="height-auto"
                            >
                                Auto
                            </label>
                        </span>
                    </div>
                </div>
                <div class="border-b border-base-20 my-4"></div>
                <div class="">
                    <Accordion class="px-6">
                        <template #AccodionTitle>
                            <strong class="text-sm font-semibold"
                                >Spacing</strong
                            >
                        </template>

                        <div class="mt-4 space-y-6 px-4 -mx-4">
                            <div class="">
                                <label class="text-sm">Top spacing</label>
                                <div
                                    class="flex-1 flex gap-4 items-center mt-2.5"
                                >
                                    <Slider
                                        id="title-size"
                                        v-model="spacing"
                                        :tooltips="false"
                                    ></Slider>

                                    <div
                                        contenteditable="true"
                                        @input="
                                            updateAgeRange(
                                                $event.target.textContent,
                                            )
                                        "
                                        class="text-primary-100 openInput inline- items-center text-xs py-1.5 px-1.5 rounded shadow-1 border border-primary-100 text-base-100 whitespace-nowrap"
                                    >
                                        {{ spacing }}&nbsp; px
                                    </div>
                                </div>
                            </div>
                            <div class="">
                                <label class="text-sm">Bottom spacing</label>
                                <div
                                    class="flex-1 flex gap-4 items-center mt-2.5"
                                >
                                    <Slider
                                        id="title-size"
                                        v-model="spacing"
                                        :tooltips="false"
                                    ></Slider>

                                    <div
                                        contenteditable="true"
                                        @input="
                                            updateAgeRange(
                                                $event.target.textContent,
                                            )
                                        "
                                        class="text-primary-100 openInput inline- items-center text-xs py-1.5 px-1.5 rounded shadow-1 border border-primary-100 text-base-100 whitespace-nowrap"
                                    >
                                        {{ spacing }}&nbsp; px
                                    </div>
                                </div>
                            </div>
                            <div class="">
                                <label class="text-sm">Left spacing</label>
                                <div
                                    class="flex-1 flex gap-4 items-center mt-2.5"
                                >
                                    <Slider
                                        id="title-size"
                                        v-model="spacing"
                                        :tooltips="false"
                                    ></Slider>

                                    <div
                                        contenteditable="true"
                                        @input="
                                            updateAgeRange(
                                                $event.target.textContent,
                                            )
                                        "
                                        class="text-primary-100 openInput inline- items-center text-xs py-1.5 px-1.5 rounded shadow-1 border border-primary-100 text-base-100 whitespace-nowrap"
                                    >
                                        {{ spacing }}&nbsp; px
                                    </div>
                                </div>
                            </div>
                            <div class="">
                                <label class="text-sm">Right spacing</label>
                                <div
                                    class="flex-1 flex gap-4 items-center mt-2.5"
                                >
                                    <Slider
                                        id="title-size"
                                        v-model="spacing"
                                        :tooltips="false"
                                    ></Slider>

                                    <div
                                        contenteditable="true"
                                        @input="
                                            updateAgeRange(
                                                $event.target.textContent,
                                            )
                                        "
                                        class="text-primary-100 openInput inline- items-center text-xs py-1.5 px-1.5 rounded shadow-1 border border-primary-100 text-base-100 whitespace-nowrap"
                                    >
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
            <div class="pt-6">
                <div class="flex items-center justify-between text-sm px-6">
                    <span class="font-semibold"> Hero Section </span>
                    <span class="text-base-100 pl-2 relative">
                        <span
                            class="cursor-pointer hover:bg-[#EFF1F5] inline-block rounded-md px-1"
                            :class="expandDropdown ? 'bg-[#EFF1F5]' : ''"
                            @click="showDropdown"
                        >
                            <HorizontalDotSvg />
                        </span>
                        <transition
                            enter-active-class="transition ease-out duration-100"
                            enter-from-class="transform opacity-0 scale-95"
                            enter-to-class="transform opacity-100 scale-100"
                            leave-active-class="transition ease-in duration-75"
                            leave-from-class="transform opacity-100 scale-100"
                            leave-to-class="transform opacity-0 scale-95"
                        >
                            <DropdownCard
                                v-if="expandDropdown"
                                class="min-w-[180px] right-0"
                                :left="true"
                                :pointedArrow="false"
                                @outside="outsideClicked"
                            >
                                <div class="mx-1.5 my-1">
                                    <router-link
                                        to="#"
                                        class="px-2 cursor-pointer w-full text-left py-2 rounded-md flex items-center font-semibold text-sm hover:bg-[#F1F1F1]"
                                    >
                                        <span class="inline-block mr-3.5">
                                            <CopySvg /> </span
                                        ><span>Clone</span>
                                    </router-link>
                                </div>
                                <div class="mx-1.5 my-1">
                                    <router-link
                                        to="change-password"
                                        class="px-2 cursor-pointer w-full text-left py-2 rounded-md flex items-center font-semibold text-sm hover:bg-[#F1F1F1]"
                                    >
                                        <span class="inline-block mr-3.5">
                                            <EyeOffSvg /> </span
                                        ><span>Hide</span>
                                    </router-link>
                                </div>
                                <div class="mx-1.5 mt-1">
                                    <router-link
                                        to="change-password"
                                        class="px-2 cursor-pointer w-full text-left py-2 rounded-md flex items-center font-semibold text-sm hover:bg-[#F1F1F1]"
                                    >
                                        <span class="inline-block mr-3.5">
                                            <DeleteSvg /> </span
                                        ><span>Remove</span>
                                    </router-link>
                                </div>
                            </DropdownCard>
                        </transition>
                    </span>
                </div>
                <div class="mt-6">
                    <Accordion class="px-6">
                        <template #AccodionTitle>
                            <strong class="text-sm font-semibold"
                                >Background type
                            </strong>
                        </template>

                        <div class="mt-4 space-y-6 px-4 -mx-4">
                            <div
                                class="mt-4 p-1 rounded-lg flex items-center bg-base-10 space-x-1"
                            >
                                <span class="block flex-1">
                                    <input
                                        id="min-height"
                                        class="hidden peer"
                                        name="containerHeight"
                                        type="radio"
                                        value="min-height"
                                    />
                                    <label
                                        class="gap-2 py-2 inline-block rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all whitespace-nowrap duration-300 w-full text-center ease-in-out px-2"
                                        for="min-height"
                                    >
                                        Image
                                    </label>
                                </span>
                                <span class="block flex-1">
                                    <input
                                        id="full-screen"
                                        class="hidden peer"
                                        name="containerHeight"
                                        type="radio"
                                        value="full-screen"
                                    />
                                    <label
                                        class="inline-block gap-2 py-2 rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white whitespace-nowrap transition-all duration-300 ease-in-out px-2 w-full text-center"
                                        for="full-screen"
                                    >
                                        Color
                                    </label>
                                </span>
                                <span class="block flex-1">
                                    <input
                                        id="height-auto"
                                        class="hidden peer"
                                        name="containerHeight"
                                        type="radio"
                                        value="height-auto"
                                        checked
                                    />
                                    <label
                                        class="inline-block gap-2 py-2 rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 ease-in-out px-2 w-full text-center"
                                        for="height-auto"
                                    >
                                        Video
                                    </label>
                                </span>
                            </div>
                            <div class="mt-6">
                                <span class="text-sm inline-block">
                                    Select Image
                                </span>
                                <div class="mt-4">
                                    <label for="gallery-upload">
                                        <div
                                            class="rounded-lg p-4 cursor-pointer text-center border border-base-30 w-full"
                                        >
                                            <span
                                                class="inline-block text-center text-primary-100"
                                            >
                                                <UploadSvg />
                                            </span>
                                            <p
                                                class="text-sm mt-2 max-w-[112px] mx-auto"
                                            >
                                                <span
                                                    class="font-semibold text-primary-100"
                                                    >Click to upload</span
                                                >
                                                or drag and drop
                                            </p>
                                        </div>
                                    </label>
                                </div>
                            </div>
                            <div class="">
                                <label class="text-sm">Overlay opacity</label>
                                <div
                                    class="flex-1 flex gap-4 items-center mt-2.5"
                                >
                                    <Slider
                                        id="title-size"
                                        v-model="spacing"
                                        :tooltips="false"
                                    ></Slider>

                                    <div
                                        contenteditable="true"
                                        @input="
                                            updateAgeRange(
                                                (
                                                    $event.target as HTMLDivElement
                                                ).textContent,
                                            )
                                        "
                                        class="openInput inline- items-center text-xs py-1.5 px-1.5 rounded shadow-1 border border-primary-100 text-base-100 whitespace-nowrap"
                                    >
                                        {{ spacing }}&nbsp; %
                                    </div>
                                </div>
                            </div>
                        </div>
                    </Accordion>
                </div>
                <div class="border-b border-base-20 mt-4 mb-6"></div>
                <div class="">
                    <Accordion class="px-6">
                        <template #AccodionTitle>
                            <strong class="text-sm font-semibold">
                                Heading Properties</strong
                            >
                        </template>

                        <div class="mt-4 space-y-6 px-4 -mx-4">
                            <div class="mt-6">
                                <label class="text-sm inline-block">
                                    Heading
                                </label>
                                <div class="mt-4">
                                    <textarea
                                        placeholder="Heading here"
                                        class="w-full border border-base-30 rounded shadow-1 py-2.5 px-4 resize-none min-h-[68px]"
                                        v-autoResize
                                    ></textarea>
                                </div>
                            </div>
                            <div class="">
                                <label class="text-sm">Heading type</label>
                                <div
                                    class="mt-4 p-1 rounded-lg flex items-center bg-base-10 space-x-1"
                                >
                                    <span class="block flex-1">
                                        <input
                                            id="typo-heading-h1"
                                            class="hidden peer"
                                            name="headingTypo"
                                            type="radio"
                                            value="typo-heading-h1"
                                            checked
                                        />
                                        <label
                                            class="gap-2 py-2 inline-block rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all whitespace-nowrap duration-300 w-full text-center ease-in-out px-2"
                                            for="typo-heading-h1"
                                        >
                                            H1
                                        </label>
                                    </span>
                                    <span class="block flex-1">
                                        <input
                                            id="typo-heading-h2"
                                            class="hidden peer"
                                            name="headingTypo"
                                            type="radio"
                                            value="typo-heading-h2"
                                        />
                                        <label
                                            class="gap-2 py-2 inline-block rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all whitespace-nowrap duration-300 w-full text-center ease-in-out px-2"
                                            for="typo-heading-h2"
                                        >
                                            H2
                                        </label>
                                    </span>
                                    <span class="block flex-1">
                                        <input
                                            id="typo-heading-h3"
                                            class="hidden peer"
                                            name="headingTypo"
                                            type="radio"
                                            value="typo-heading-h3"
                                        />
                                        <label
                                            class="gap-2 py-2 inline-block rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all whitespace-nowrap duration-300 w-full text-center ease-in-out px-2"
                                            for="typo-heading-h3"
                                        >
                                            H3
                                        </label>
                                    </span>
                                    <span class="block flex-1">
                                        <input
                                            id="typo-heading-h4"
                                            class="hidden peer"
                                            name="headingTypo"
                                            type="radio"
                                            value="typo-heading-h4"
                                        />
                                        <label
                                            class="gap-2 py-2 inline-block rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all whitespace-nowrap duration-300 w-full text-center ease-in-out px-2"
                                            for="typo-heading-h4"
                                        >
                                            H4
                                        </label>
                                    </span>
                                    <span class="block flex-1">
                                        <input
                                            id="typo-heading-h5"
                                            class="hidden peer"
                                            name="headingTypo"
                                            type="radio"
                                            value="typo-heading-h5"
                                        />
                                        <label
                                            class="gap-2 py-2 inline-block rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all whitespace-nowrap duration-300 w-full text-center ease-in-out px-2"
                                            for="typo-heading-h5"
                                        >
                                            H5
                                        </label>
                                    </span>
                                    <span class="block flex-1">
                                        <input
                                            id="typo-heading-h6"
                                            class="hidden peer"
                                            name="headingTypo"
                                            type="radio"
                                            value="typo-heading-h6"
                                        />
                                        <label
                                            class="gap-2 py-2 inline-block rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all whitespace-nowrap duration-300 w-full text-center ease-in-out px-2"
                                            for="typo-heading-h6"
                                        >
                                            H6
                                        </label>
                                    </span>
                                </div>
                            </div>
                            <div class="">
                                <label class="text-sm">Heading alignment</label>
                                <div
                                    class="mt-4 p-1 rounded-lg flex items-center bg-base-10 space-x-1"
                                >
                                    <span class="block flex-1">
                                        <input
                                            id="heading-alignment-left"
                                            class="hidden peer"
                                            name="headingAlignment"
                                            type="radio"
                                            value="heading-alignment-left"
                                            checked
                                        />
                                        <label
                                            class="gap-2 py-2 inline-block rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all whitespace-nowrap duration-300 w-full text-center ease-in-out px-2"
                                            for="heading-alignment-left"
                                        >
                                            Left
                                        </label>
                                    </span>
                                    <span class="block flex-1">
                                        <input
                                            id="heading-alignment-center"
                                            class="hidden peer"
                                            name="headingAlignment"
                                            type="radio"
                                            value="heading-alignment-center"
                                        />
                                        <label
                                            class="gap-2 py-2 inline-block rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all whitespace-nowrap duration-300 w-full text-center ease-in-out px-2"
                                            for="heading-alignment-center"
                                        >
                                            Center
                                        </label>
                                    </span>
                                    <span class="block flex-1">
                                        <input
                                            id="heading-alignment-right"
                                            class="hidden peer"
                                            name="headingAlignment"
                                            type="radio"
                                            value="heading-alignment-right"
                                        />
                                        <label
                                            class="gap-2 py-2 inline-block rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all whitespace-nowrap duration-300 w-full text-center ease-in-out px-2"
                                            for="heading-alignment-right"
                                        >
                                            Right
                                        </label>
                                    </span>
                                </div>
                            </div>
                            <div class="">
                                <label class="text-sm">Insert link</label>
                                <div class="mt-4">
                                    <Input
                                        placeholder="Paste your link here..."
                                        type="url"
                                    />
                                    <span
                                        class="text-sm block text-base-80 mt-1.5"
                                        >http:// is required for external
                                        links</span
                                    >
                                </div>
                            </div>
                            <div class="mt-4">
                                <CheckBox label="Open this link in a new tab" />
                            </div>
                        </div>
                    </Accordion>
                </div>
            </div>
        </div>
    </div>
    <div class="" v-else>
        <h2 class="text-xl px-6 py-4">Homepage</h2>
        <div class="border-b border-base-20"></div>
        <div class="pt-6">
           <EditorHeaderAside />
        </div>
        <div class="border-b border-base-30"></div>
        <div class="pt-6">
            <EditorContentAside />
        </div>
        <div class="border-b border-base-30"></div>
        <div class="pt-6">
            <EditorFooterAside />
        </div>
    </div>
</template>
