<script setup>
import Editor from "@/components/Editor.vue";
import PostEditor from "@/components/PostEditor.vue";
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import { onMounted, onUnmounted, ref } from "vue";
import DropdownCard from "@/components/DropdownCard.vue";
import HorizontalDotSvg from "@/svgs/HorizontalDotSvg.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import ToolTip from "@/components/ToolTip.vue";

import { useBuilderStore } from "@/store/useBuilderStore.js";
import Slider from "@vueform/slider";
import "@vueform/slider/themes/default.css";
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
import CheckBox from "@/components/CheckBox.vue";
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import IconList from "@/components/IconList.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import { ColorPicker } from "vue-color-kit";
import "vue-color-kit/dist/vue-color-kit.css";
const showRepeater = ref(false);
const builderStore = useBuilderStore();
const showColorPicker = ref(false);
const defaultColors = [
    "#96c7fd",
    "#f3a8b3",
    "#e0a3ec",
    "#8ee2e7",
    "#8be0b4",
    "#cfde82",
    "#eee28e",
    "#f6c780",
    "#ffa381",
    "#dbb898",
    "#de8282",
    "#a97af4",
    "#a68656",
    "#4cb469",
    "#c98496",
    "#c7c7c7",
];

function colorPicker(block_name) {
    showColorPicker.value = block_name;
}
const expandDropdown = ref();
let spacing = ref(20);
const googleFonts = [
    { value: "Roboto", text: "Roboto" },
    { value: "Open Sans", text: "Open Sans" },
    { value: "Lato", text: "Lato" },
    { value: "Montserrat", text: "Montserrat" },
    { value: "Poppins", text: "Poppins" },
    { value: "Nunito", text: "Nunito" },
];
const fontWeights = [
    { value: "normal", text: "Normal" },
    { value: "bold", text: "Bold" },
    { value: "lighter", text: "Lighter" },
    { value: "bolder", text: "Bolder" },
];

const emitAfterClickOutside = (event) => {
    if (
        !event.target.closest(".selected-color") &&
        !event.target.closest(".color-picker--wrapper")
    ) {
        showColorPicker.value = false;
    }
};
onMounted(() => {
    window.addEventListener("click", emitAfterClickOutside, false);
});

onUnmounted(() => {
    window.removeEventListener("click", emitAfterClickOutside, false);
});
function updateAgeRange(count) {
    const newValue = parseInt(count);
    if (!isNaN(newValue)) {
        builderStore.activeTab.layout_settings.forEach((block) => {
            if (block.type == "slider") {
                block.value = newValue;
            }
        });
    }
}
const text = ref({
    time: 1550476186479,
    blocks: [
        {
            id: "oUq2g_tl8y",
            type: "header",
            data: {
                text: "Editor.js",
                level: 2,
            },
        },
        {
            id: "zbGZFPM-iI",
            type: "paragraph",
            data: {
                text: "Hey. Meet the new Editor. On this page you can see it in action — try to edit this text. Source code of the page contains the example of connection and configuration.",
            },
        },
        {
            id: "qYIGsjS5rt",
            type: "header",
            data: {
                text: "Key features",
                level: 3,
            },
        },
        {
            id: "XV87kJS_H1",
            type: "list",
            data: {
                style: "unordered",
                items: [
                    "It is a block-styled editor",
                    "It returns clean data output in JSON",
                    "Designed to be extendable and pluggable with a simple API",
                ],
            },
        },
        {
            id: "AOulAjL8XM",
            type: "header",
            data: {
                text: "What does it mean «block-styled editor»",
                level: 3,
            },
        },
        {
            id: "cyZjplMOZ0",
            type: "paragraph",
            data: {
                text: 'Workspace in classic editors is made of a single contenteditable element, used to create different HTML markups. Editor.js <mark class="cdx-marker">workspace consists of separate Blocks: paragraphs, headings, images, lists, quotes, etc</mark>. Each of them is an independent contenteditable element (or more complex structure) provided by Plugin and united by Editor\'s Core.',
            },
        },
        {
            type: "list",
            data: {
                style: "unordered",
                items: [
                    {
                        content: "Apples",
                        items: [
                            {
                                content: "Red",
                                items: [],
                            },
                            {
                                content: "Green",
                                items: [],
                            },
                        ],
                    },
                    {
                        content: "Bananas",
                        items: [
                            {
                                content: "Yellow",
                                items: [],
                            },
                        ],
                    },
                ],
            },
        },
        {
            type: "linkTool",
            data: {
                link: "https://codex.so",
                meta: {
                    title: "CodeX Team",
                    site_name: "CodeX",
                    description:
                        "Club of web-development, design and marketing. We build team learning how to build full-valued projects on the world market.",
                    image: {
                        url: "https://codex.so/public/app/img/meta_img.png",
                    },
                },
            },
        },
        {
            type: "checklist",
            data: {
                items: [
                    {
                        text: "This is a block-styled editor",
                        checked: true,
                    },
                    {
                        text: "Clean output data",
                        checked: false,
                    },
                    {
                        text: "Simple and powerful API",
                        checked: true,
                    },
                ],
            },
        },
        {
            type: "image",
            data: {
                file: {
                    url: "https://www.tesla.com/tesla_theme/assets/img/_vehicle_redesign/roadster_and_semi/roadster/hero.jpg",
                },
                caption: "Roadster // tesla.com",
                withBorder: false,
                withBackground: false,
                stretched: true,
            },
        },
        {
            type: "quote",
            data: {
                text: "The unexamined life is not worth living.",
                caption: "Socrates",
                alignment: "left",
            },
        },
    ],
    version: "2.8.1",
});

const saveNote = (note) => {
    text.value = note;
};

</script>

<template>
    <Layout>
        <Header />
        <main class="flex h-full relative">
            <AsideMenu />
            <section class="pl-[298px] flex-1 h-full relative overflow-hidden">
                <div class="max-w-[1139px] ml-auto 2xl:mx-auto">
                    <div class="text-left shadow-3 bg-white p-8">
                        <h1 class="text-48 text-primary-10">Dashboard</h1>
                        <h1 class="text-6xl text-primary-20">Dashboard</h1>
                        <h2 class="text-5xl text-primary-30">Dashboard</h2>
                        <h3 class="text-4xl text-primary-40">Dashboard</h3>
                        <h4 class="text-3xl text-primary-50">Dashboard</h4>
                        <h5 class="text-2xl text-primary-60">Dashboard</h5>
                        <h5 class="text-2xl text-primary-70">Dashboard</h5>
                        <h6 class="text-xl text-primary-80">Dashboard</h6>
                        <h6 class="text-xl text-primary-90">Dashboard</h6>
                        <h6 class="text-xl text-primary-100">Dashboard</h6>

                        <PostEditor :note="text" @save-note="saveNote" />
                        <div class="border-t border-base-30 my-6"></div>
                        <button class="ce-example__button" @click="saveNote">
                            editor.save()
                        </button>
                        <!-- <Editor :note="text" @save-note="saveNote" /> -->

                        <div class="max-w-[500px] mx-auto my-8">
                            <div
                                class="flex items-center justify-between text-sm px-6"
                            >
                                <span class="font-semibold">
                                    Hero Section
                                </span>
                                <span class="text-base-100 pl-2 relative">
                                    <span
                                        :class="
                                            expandDropdown ? 'bg-[#EFF1F5]' : ''
                                        "
                                        class="cursor-pointer hover:bg-[#EFF1F5] inline-block rounded-lg px-1"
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
                                            :left="true"
                                            :pointedArrow="false"
                                            class="min-w-[180px] right-0"
                                            @outside="outsideClicked"
                                        >
                                            <div class="mx-1.5 my-1">
                                                <router-link
                                                    class="px-2 cursor-pointer w-full text-left py-2 rounded-md flex items-center font-semibold text-sm hover:bg-[#F1F1F1]"
                                                    to="#"
                                                >
                                                    <span
                                                        class="inline-block mr-3.5"
                                                    >
                                                        <CopySvg /> </span
                                                    ><span>Clone</span>
                                                </router-link>
                                            </div>
                                            <div class="mx-1.5 my-1">
                                                <router-link
                                                    class="px-2 cursor-pointer w-full text-left py-2 rounded-md flex items-center font-semibold text-sm hover:bg-[#F1F1F1]"
                                                    to="change-password"
                                                >
                                                    <span
                                                        class="inline-block mr-3.5"
                                                    >
                                                        <EyeOffSvg /> </span
                                                    ><span>Hide</span>
                                                </router-link>
                                            </div>
                                            <div class="mx-1.5 mt-1">
                                                <router-link
                                                    class="px-2 cursor-pointer w-full text-left py-2 rounded-md flex items-center font-semibold text-sm hover:bg-[#F1F1F1]"
                                                    to="change-password"
                                                >
                                                    <span
                                                        class="inline-block mr-3.5"
                                                    >
                                                        <DeleteSvg /> </span
                                                    ><span>Remove</span>
                                                </router-link>
                                            </div>
                                        </DropdownCard>
                                    </transition>
                                </span>
                            </div>
                            <Accordion class="px-6 mt-6">
                                <template #AccodionTitle>
                                    <strong class="text-sm font-semibold"
                                        >Layout Structure</strong
                                    >
                                </template>
                                <div class="">
                                    <div class="flex items-center mt-4">
                                        <span
                                            class="flex items-center rounded-2xl"
                                        >
                                            <span
                                                v-for="(i, index) in 3"
                                                class="inline-flex items-center"
                                            >
                                                <input
                                                    :id="index"
                                                    class="hidden peer"
                                                    type="checkbox"
                                                />
                                                <label
                                                    :for="index"
                                                    class="border bg-white hover:border-primary-100 peer-checked:border-primary-100 border-base-30 w-[90px] h-[90px] cursor-pointer"
                                                >
                                                    <img
                                                        alt=""
                                                        src="https://macro.qa/wp-content/uploads/2021/12/default-placeholder-500x500.png"
                                                    />
                                                </label>
                                            </span>
                                        </span>
                                    </div>
                                </div>
                            </Accordion>
                            <div class="border-b border-base-20 my-4"></div>
                            <div class="px-6">
                                <span class="text-sm inline-block">
                                    Container width
                                </span>
                                <div
                                    class="mt-4 p-1 rounded-lg flex items-center bg-base-10 space-x-1"
                                >
                                    <span class="block flex-1">
                                        <input
                                            id="container-width"
                                            checked
                                            class="hidden peer"
                                            name="containerWidth"
                                            type="radio"
                                            value="Container"
                                        />
                                        <label
                                            class="gap-2 py-2 inline-block rounded-lg cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 w-full text-center ease-in-out px-4"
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
                                            class="inline-block gap-2 py-2 rounded-lg cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 ease-in-out px-4 w-full text-center"
                                            for="container-full"
                                        >
                                            Full
                                        </label>
                                    </span>
                                </div>
                            </div>
                            <div
                                class="px-6 mt-6 flex items-center justify-between"
                            >
                                <div class="inline-flex items-center gap-1">
                                    <span class="text-sm inline-block">
                                        Show Trip Search
                                    </span>
                                    <span
                                        class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                    >
                                        <HelpToolSvg />
                                        <ToolTip class="max-w-[200px!important]"
                                            >Enable clear navigation paths for
                                            users by setting up and customizing
                                            breadcrumb trails</ToolTip
                                        >
                                    </span>
                                </div>
                                <div class="">
                                    <SwitchToggle />
                                </div>
                            </div>
                            <div
                                class="px-6 mt-6 flex items-center justify-between"
                            >
                                <span class="text-sm inline-block">
                                    Color Picker
                                </span>
                                <div class="relative">
                                    <span
                                        :style="`background-color: ${builderStore.color}`"
                                        class="w-5 h-5 rounded-full inline-block selected-color cursor-pointer border border-base-30"
                                        @click="colorPicker"
                                    >
                                    </span>
                                    <div
                                        v-if="showColorPicker"
                                        class="color-picker--wrapper right-0"
                                    >
                                        <ColorPicker
                                            :color="builderStore.color"
                                            :colors-default="defaultColors"
                                            :sucker-area="[]"
                                            :sucker-canvas="null"
                                            :sucker-hide="showColorPicker"
                                            theme="light"
                                            @changeColor="
                                                builderStore.travelColorPicker
                                            "
                                            @openSucker="openSucker"
                                        />
                                        <button
                                            @click="
                                                () => (showColorPicker = false)
                                            "
                                        >
                                            Close
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="px-6 mt-6">
                                <span class="text-sm inline-block">
                                    No. of Trips
                                </span>

                                <div class="">
                                    <div
                                        class="flex-1 flex gap-4 items-center mt-2.5"
                                    >
                                        <Slider
                                            id="title-size"
                                            v-model="spacing"
                                            :tooltips="false"
                                        ></Slider>

                                        <div
                                            class="text-primary-100 openInput inline- items-center text-xs py-1.5 px-1.5 rounded-lg shadow-1 border border-primary-100 text-base-100 whitespace-nowrap"
                                            contenteditable="true"
                                            @input="
                                                updateAgeRange(
                                                    $event.target.textContent,
                                                )
                                            "
                                        >
                                            {{ spacing }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="px-6 mt-6">
                                <span class="text-sm inline-block">
                                    Container height
                                </span>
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
                                            checked
                                            class="hidden peer"
                                            name="containerHeight"
                                            type="radio"
                                            value="height-auto"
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
                                            <label class="text-sm"
                                                >Top spacing</label
                                            >
                                            <div
                                                class="flex-1 flex gap-4 items-center mt-2.5"
                                            >
                                                <Slider
                                                    id="title-size"
                                                    v-model="spacing"
                                                    :tooltips="false"
                                                ></Slider>

                                                <div
                                                    class="text-primary-100 openInput inline- items-center text-xs py-1.5 px-1.5 rounded shadow-1 border border-primary-100 text-base-100 whitespace-nowrap"
                                                    contenteditable="true"
                                                    @input="
                                                        updateAgeRange(
                                                            $event.target
                                                                .textContent,
                                                        )
                                                    "
                                                >
                                                    {{ spacing }}&nbsp; px
                                                </div>
                                            </div>
                                        </div>
                                        <div class="">
                                            <label class="text-sm"
                                                >Bottom spacing</label
                                            >
                                            <div
                                                class="flex-1 flex gap-4 items-center mt-2.5"
                                            >
                                                <Slider
                                                    id="title-size"
                                                    v-model="spacing"
                                                    :tooltips="false"
                                                ></Slider>

                                                <div
                                                    class="text-primary-100 openInput inline- items-center text-xs py-1.5 px-1.5 rounded shadow-1 border border-primary-100 text-base-100 whitespace-nowrap"
                                                    contenteditable="true"
                                                    @input="
                                                        updateAgeRange(
                                                            $event.target
                                                                .textContent,
                                                        )
                                                    "
                                                >
                                                    {{ spacing }}&nbsp; px
                                                </div>
                                            </div>
                                        </div>
                                        <div class="">
                                            <label class="text-sm"
                                                >Left spacing</label
                                            >
                                            <div
                                                class="flex-1 flex gap-4 items-center mt-2.5"
                                            >
                                                <Slider
                                                    id="title-size"
                                                    v-model="spacing"
                                                    :tooltips="false"
                                                ></Slider>

                                                <div
                                                    class="text-primary-100 openInput inline- items-center text-xs py-1.5 px-1.5 rounded shadow-1 border border-primary-100 text-base-100 whitespace-nowrap"
                                                    contenteditable="true"
                                                    @input="
                                                        updateAgeRange(
                                                            $event.target
                                                                .textContent,
                                                        )
                                                    "
                                                >
                                                    {{ spacing }}&nbsp; px
                                                </div>
                                            </div>
                                        </div>
                                        <div class="">
                                            <label class="text-sm"
                                                >Right spacing</label
                                            >
                                            <div
                                                class="flex-1 flex gap-4 items-center mt-2.5"
                                            >
                                                <Slider
                                                    id="title-size"
                                                    v-model="spacing"
                                                    :tooltips="false"
                                                ></Slider>

                                                <div
                                                    class="text-primary-100 openInput inline- items-center text-xs py-1.5 px-1.5 rounded shadow-1 border border-primary-100 text-base-100 whitespace-nowrap"
                                                    contenteditable="true"
                                                    @input="
                                                        updateAgeRange(
                                                            $event.target
                                                                .textContent,
                                                        )
                                                    "
                                                >
                                                    {{ spacing }}&nbsp; px
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </Accordion>
                            </div>
                            <div class="border-b border-base-20 my-4"></div>
                            <div class="">
                                <Accordion class="px-6">
                                    <template #AccodionTitle>
                                        <strong class="text-sm font-semibold"
                                            >Repeater</strong
                                        >
                                    </template>

                                    <div class="mt-4 space-y-6 px-4 -mx-4">
                                        <div
                                            :class="
                                                showRepeater ? 'p-3' : 'p-2'
                                            "
                                            class="border border-base-20 rounded-md p-2 transition-all ease-in-out"
                                        >
                                            <div
                                                class="flex items-center flex-nowrap"
                                            >
                                                <span
                                                    class="inline-block cursor-pointer text-base-60 hover:text-primary-100"
                                                >
                                                    <DragSvg />
                                                </span>
                                                <div
                                                    class="relative ml-[8px] w-full"
                                                >
                                                    <label
                                                        class="text-sm font-medium"
                                                        >Title</label
                                                    >
                                                </div>
                                                <span
                                                    class="ml-3.5 flex items-center gap-4"
                                                >
                                                    <button
                                                        class="inline-block text-base-70 hover:text-primary-100 cursor-pointer"
                                                        type="button"
                                                        @click="
                                                            showRepeater =
                                                                !showRepeater
                                                        "
                                                    >
                                                        <EditSvg />
                                                    </button>
                                                    <button
                                                        class="inline-block text-base-70 hover:text-alert-red cursor-pointer"
                                                        type="button"
                                                    >
                                                        <DeleteSvg />
                                                    </button>
                                                </span>
                                            </div>
                                            <form
                                                v-if="showRepeater"
                                                class="space-y-4 mt-4"
                                            >
                                                <div class="">
                                                    <label
                                                        class="text-sm inline-block font-semibold text-base-500 mb-1.5"
                                                        >Icon</label
                                                    >
                                                    <IconList
                                                        class="six-cols"
                                                        style="
                                                            --vs-border-radius: 8px;
                                                        "
                                                    />
                                                </div>
                                                <div class="">
                                                    <label
                                                        class="text-sm inline-block font-semibold text-base-500 mb-1.5"
                                                        >Title</label
                                                    >
                                                    <Input
                                                        inputType="text"
                                                        placeholder="Enter your title"
                                                    />
                                                </div>
                                                <div class="">
                                                    <label
                                                        class="inline-block text-sm font-semibold text-base-500 mb-1.5"
                                                        >Description</label
                                                    >
                                                    <textarea
                                                        class="mt-1.5 w-full border border-base-30 placeholder:text-base-40 text-sm rounded shadow-1 py-2.5 px-4"
                                                    ></textarea>
                                                </div>
                                                <div class="mt-6">
                                                    <Button class="px-6 py-2"
                                                        >Save</Button
                                                    >
                                                </div>
                                            </form>
                                        </div>
                                        <div class="">
                                            <button
                                                class="flex items-center justify-between text-sm font-normal rounded-lg text-primary-100 hover:text-primary-100/80 group cursor-pointer"
                                            >
                                                <span
                                                    class="flex items-center gap-2 group-hover:gap-2.5 transition-all duration-100 ease-in-out"
                                                >
                                                    <AddInsideCircleSvg />
                                                    Add
                                                </span>
                                            </button>
                                        </div>
                                    </div>
                                </Accordion>
                            </div>
                        </div>
                        <div class="max-w-[500px] mx-auto my-8">
                            <div
                                class="flex items-center justify-between text-sm px-6"
                            >
                                <span class="font-semibold">
                                    Hero Section
                                </span>
                                <span class="text-base-100 pl-2 relative">
                                    <span
                                        :class="
                                            expandDropdown ? 'bg-[#EFF1F5]' : ''
                                        "
                                        class="cursor-pointer hover:bg-[#EFF1F5] inline-block rounded-md px-1"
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
                                            :left="true"
                                            :pointedArrow="false"
                                            class="min-w-[180px] right-0"
                                            @outside="outsideClicked"
                                        >
                                            <div class="mx-1.5 my-1">
                                                <router-link
                                                    class="px-2 cursor-pointer w-full text-left py-2 rounded-md flex items-center font-semibold text-sm hover:bg-[#F1F1F1]"
                                                    to="#"
                                                >
                                                    <span
                                                        class="inline-block mr-3.5"
                                                    >
                                                        <CopySvg /> </span
                                                    ><span>Clone</span>
                                                </router-link>
                                            </div>
                                            <div class="mx-1.5 my-1">
                                                <router-link
                                                    class="px-2 cursor-pointer w-full text-left py-2 rounded-md flex items-center font-semibold text-sm hover:bg-[#F1F1F1]"
                                                    to="change-password"
                                                >
                                                    <span
                                                        class="inline-block mr-3.5"
                                                    >
                                                        <EyeOffSvg /> </span
                                                    ><span>Hide</span>
                                                </router-link>
                                            </div>
                                            <div class="mx-1.5 mt-1">
                                                <router-link
                                                    class="px-2 cursor-pointer w-full text-left py-2 rounded-md flex items-center font-semibold text-sm hover:bg-[#F1F1F1]"
                                                    to="change-password"
                                                >
                                                    <span
                                                        class="inline-block mr-3.5"
                                                    >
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
                                                    checked
                                                    class="hidden peer"
                                                    name="containerHeight"
                                                    type="radio"
                                                    value="height-auto"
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
                                                <span
                                                    class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                                >
                                                    <HelpToolSvg />
                                                    <ToolTip
                                                        class="max-w-[200px!important]"
                                                        :centerMode="true"
                                                        >tooltip</ToolTip
                                                    >
                                                </span>
                                            </span>
                                            <div class="mt-4">
                                                <label for="gallery-upload">
                                                    <div
                                                        class="rounded-lg p-4 cursor-pointer text-center border border-base-30 w-full"
                                                        @click="
                                                            openCustomizerGallery
                                                        "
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
                                                                >Click to
                                                                upload</span
                                                            >
                                                            or drag and drop
                                                        </p>
                                                    </div>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="">
                                            <label class="text-sm"
                                                >Overlay opacity</label
                                            >
                                            <div
                                                class="flex-1 flex gap-4 items-center mt-2.5"
                                            >
                                                <Slider
                                                    id="title-size"
                                                    v-model="spacing"
                                                    :tooltips="false"
                                                ></Slider>

                                                <div
                                                    class="openInput inline- items-center text-xs py-1.5 px-1.5 rounded shadow-1 border border-primary-100 text-base-100 whitespace-nowrap"
                                                    contenteditable="true"
                                                    @input="
                                                        updateAgeRange(
                                                            $event.target
                                                                .textContent,
                                                        )
                                                    "
                                                >
                                                    {{ spacing }}&nbsp; %
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </Accordion>
                            </div>
                            <div
                                class="border-b border-base-20 mt-4 mb-6"
                            ></div>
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
                                                    v-autoResize
                                                    class="w-full border border-base-30 placeholder:text-base-40 rounded shadow-1 py-2.5 px-4 resize-none min-h-[68px]"
                                                    placeholder="Heading here"
                                                ></textarea>
                                            </div>
                                        </div>
                                        <div class="">
                                            <label class="text-sm"
                                                >Heading type</label
                                            >
                                            <div
                                                class="mt-4 p-1 rounded-lg flex items-center bg-base-10 space-x-1"
                                            >
                                                <span class="block flex-1">
                                                    <input
                                                        id="typo-heading-h1"
                                                        checked
                                                        class="hidden peer"
                                                        name="headingTypo"
                                                        type="radio"
                                                        value="typo-heading-h1"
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
                                            <label class="text-sm"
                                                >Heading alignment</label
                                            >
                                            <div
                                                class="mt-4 p-1 rounded-lg flex items-center bg-base-10 space-x-1"
                                            >
                                                <span class="block flex-1">
                                                    <input
                                                        id="heading-alignment-left"
                                                        checked
                                                        class="hidden peer"
                                                        name="headingAlignment"
                                                        type="radio"
                                                        value="heading-alignment-left"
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
                                            <label class="text-sm"
                                                >Insert link</label
                                            >
                                            <div class="mt-4">
                                                <Input
                                                    placeholder="Paste your link here..."
                                                    type="url"
                                                />
                                                <span
                                                    class="text-sm block text-base-80 mt-1.5"
                                                    >http:// is required for
                                                    external links</span
                                                >
                                            </div>
                                        </div>
                                        <div class="mt-4">
                                            <CheckBox
                                                label="Open this link in a new tab"
                                            />
                                        </div>
                                    </div>
                                </Accordion>
                            </div>
                            <div
                                class="border-b border-base-20 mt-4 mb-6"
                            ></div>
                            <div class="">
                                <Accordion class="px-6">
                                    <template #AccodionTitle>
                                        <strong class="text-sm font-semibold">
                                            Typography</strong
                                        >
                                    </template>

                                    <div class="mt-4 space-y-6 px-4 -mx-4">
                                        <!-- font family  -->
                                        <div
                                            class="mt-6 flex items-center justify-between"
                                        >
                                            <label class="text-sm"
                                                >Family</label
                                            >
                                            <div
                                                class="flex-1 flex gap-4 items-center mt-2.5 max-w-[178px]"
                                            >
                                                <v-select
                                                    :options="googleFonts"
                                                    class="w-full text-sm"
                                                    label="text"
                                                    placeholder="Font Family"
                                                ></v-select>
                                            </div>
                                        </div>

                                        <!-- font size -->
                                        <div class="">
                                            <label class="text-sm">Size</label>
                                            <div
                                                class="flex-1 flex gap-4 items-center mt-2.5"
                                            >
                                                <Slider
                                                    id="title-size"
                                                    v-model="spacing"
                                                    :tooltips="false"
                                                ></Slider>

                                                <div
                                                    class="text-primary-100 openInput inline- items-center text-xs py-1.5 px-1.5 rounded shadow-1 border border-primary-100 text-base-100 whitespace-nowrap"
                                                    contenteditable="true"
                                                    @input="
                                                        updateAgeRange(
                                                            $event.target
                                                                .textContent,
                                                        )
                                                    "
                                                >
                                                    {{ spacing }}&nbsp; px
                                                </div>
                                            </div>
                                        </div>
                                        <!-- line height -->
                                        <div class="">
                                            <label class="text-sm"
                                                >Line Height</label
                                            >
                                            <div
                                                class="flex-1 flex gap-4 items-center mt-2.5"
                                            >
                                                <Slider
                                                    id="title-size"
                                                    v-model="spacing"
                                                    :tooltips="false"
                                                ></Slider>

                                                <div
                                                    class="text-primary-100 openInput inline- items-center text-xs py-1.5 px-1.5 rounded shadow-1 border border-primary-100 text-base-100 whitespace-nowrap"
                                                    contenteditable="true"
                                                    @input="
                                                        updateAgeRange(
                                                            $event.target
                                                                .textContent,
                                                        )
                                                    "
                                                >
                                                    {{ spacing }}&nbsp; px
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Letter Spacing -->
                                        <div class="">
                                            <label class="text-sm"
                                                >Letter Spacing</label
                                            >
                                            <div
                                                class="flex-1 flex gap-4 items-center mt-2.5"
                                            >
                                                <Slider
                                                    id="title-size"
                                                    v-model="spacing"
                                                    :tooltips="false"
                                                ></Slider>

                                                <div
                                                    class="text-primary-100 openInput inline- items-center text-xs py-1.5 px-1.5 rounded shadow-1 border border-primary-100 text-base-100 whitespace-nowrap"
                                                    contenteditable="true"
                                                    @input="
                                                        updateAgeRange(
                                                            $event.target
                                                                .textContent,
                                                        )
                                                    "
                                                >
                                                    {{ spacing }}&nbsp; px
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Font Weight  -->
                                        <div
                                            class="mt-6 flex items-center justify-between"
                                        >
                                            <label class="text-sm"
                                                >Font Weight</label
                                            >
                                            <div
                                                class="flex-1 flex gap-4 items-center mt-2.5 max-w-[150px]"
                                            >
                                                <v-select
                                                    :options="fontWeights"
                                                    class="w-full text-sm"
                                                    label="text"
                                                    placeholder="Font Weight"
                                                ></v-select>
                                            </div>
                                        </div>
                                        <!-- Font Style-->
                                        <div
                                            class="mt-6 flex items-center justify-between"
                                        >
                                            <label class="text-sm">Style</label>
                                            <div
                                                class="flex-1 flex gap-4 items-center mt-2.5 max-w-[150px]"
                                            >
                                                <v-select
                                                    :options="fontStyles"
                                                    class="w-full"
                                                    label="text"
                                                    placeholder="Font Style"
                                                ></v-select>
                                            </div>
                                        </div>
                                        <!-- Text Decoration-->
                                        <div
                                            class="flex items-center justify-between"
                                        >
                                            <label class="text-sm"
                                                >Decoration</label
                                            >
                                            <div
                                                class="p-1 rounded-lg flex items-center bg-base-10 space-x-1 w-full max-w-[178px]"
                                            >
                                                <span class="block flex-1">
                                                    <input
                                                        id="decoration-none"
                                                        checked
                                                        class="hidden peer"
                                                        name="textDecoration"
                                                        type="radio"
                                                        value="decoration-none"
                                                    />
                                                    <label
                                                        class="gap-2 py-2 inline-block rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all whitespace-nowrap duration-300 w-full text-center ease-in-out px-2"
                                                        for="decoration-none"
                                                    >
                                                        Aa
                                                    </label>
                                                </span>
                                                <span class="block flex-1">
                                                    <input
                                                        id="decoration-underline"
                                                        class="hidden peer"
                                                        name="textDecoration"
                                                        type="radio"
                                                        value="decoration-underline"
                                                    />
                                                    <label
                                                        class="gap-2 py-2 underline inline-block rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all whitespace-nowrap duration-300 w-full text-center ease-in-out px-2"
                                                        for="decoration-underline "
                                                    >
                                                        Aa
                                                    </label>
                                                </span>
                                                <span class="block flex-1">
                                                    <input
                                                        id="decoration-lineThrough"
                                                        class="hidden peer"
                                                        name="textDecoration"
                                                        type="radio"
                                                        value="decoration-decoration-lineThrough"
                                                    />
                                                    <label
                                                        class="gap-2 py-2 inline-block rounded-md cursor-pointer text-sm peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all whitespace-nowrap duration-300 w-full text-center ease-in-out px-2 line-through"
                                                        for="decoration-decoration-lineThrough "
                                                    >
                                                        Aa
                                                    </label>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </Accordion>
                            </div>
                            <div
                                class="border-b border-base-20 mt-4 mb-6"
                            ></div>
                            <div class="">
                                <Accordion class="px-6">
                                    <template #AccodionTitle>
                                        <strong class="text-sm font-semibold">
                                            Background Overlay</strong
                                        >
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
                                        </div>
                                        <div class="mt-6">
                                            <span class="text-sm inline-block">
                                                Select Image
                                                <span
                                                    class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                                >
                                                    <HelpToolSvg />
                                                    <ToolTip
                                                        class="max-w-[200px!important]"
                                                        :centerMode="true"
                                                        >tooltip</ToolTip
                                                    >
                                                </span>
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
                                                                >Click to
                                                                upload</span
                                                            >
                                                            or drag and drop
                                                        </p>
                                                    </div>
                                                </label>
                                            </div>
                                        </div>
                                        <div class="">
                                            <label class="text-sm"
                                                >Overlay opacity</label
                                            >
                                            <div
                                                class="flex-1 flex gap-4 items-center mt-2.5"
                                            >
                                                <Slider
                                                    id="title-size"
                                                    v-model="spacing"
                                                    :tooltips="false"
                                                ></Slider>

                                                <div
                                                    class="openInput inline- items-center text-xs py-1.5 px-1.5 rounded shadow-1 border border-primary-100 text-base-100 whitespace-nowrap"
                                                    contenteditable="true"
                                                    @input="
                                                        updateAgeRange(
                                                            $event.target
                                                                .textContent,
                                                        )
                                                    "
                                                >
                                                    {{ spacing }}&nbsp; %
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </Accordion>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>
