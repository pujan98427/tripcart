<script setup lang="ts">
import { onMounted, ref } from "vue";
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Subdued from "@/components/Subdued.vue";
import Input from "@/components/Input.vue";
import { getNoticeBar, saveNoticeBar, updateNoticeBar } from "@/services/notice-bar";
import { createToaster } from "@/toast";
import Button from "@/components/Button.vue";
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
import ValidationError from "@/components/ValidationError.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import { ColorPicker } from "vue-color-kit";
import "vue-color-kit/dist/vue-color-kit.css";

const toast = createToaster();
const loading = ref(false);
const showColorPicker = ref(false);
interface NoticeBarError {
    title: string;
    button_label: string;
    button_link: string;
    background_color: string;
}

const noticeBar = ref({
    id: null,
    title: "",
    button_label: "",
    button_link: "",
    open_in_new_tab: false,
    background_color: "#005DA5",
});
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


const noticeBarError = ref<NoticeBarError>({
    title: "",
    button_label: "",
    button_link: "",
    background_color: "",
});

const changeColor = (colorVal) => {
    noticeBar.value.background_color = colorVal.hex;
};

onMounted(async () => {
    try {
        const response = await getNoticeBar();
        if (response.data && typeof response.data === 'object') {
            noticeBar.value = response.data;
        }
    } catch (error) {
        toast.error("Failed to load notice bar settings");
    }
});

const submitForm = async () => {
    try {
        loading.value = true;
        if (noticeBar.value.id) {
            await updateNoticeBar(noticeBar.value.id, noticeBar.value);
        } else {
            const response = await saveNoticeBar(noticeBar.value);
            noticeBar.value.id = response.data.id;
        }
        toast.success("Saved!");
        noticeBarError.value = {
            title: "",
            button_label: "",
            button_link: "",
            background_color: "",
        };
    } catch (error) {
        noticeBarError.value = error.response.data.errors;
    } finally {
        loading.value = false;
    }
};
</script>

<template>
    <Layout>
        <Header />
        <AsideMenu />
        <main class="bg-white min-h-full">
            <section class="pl-[282px] pb-8">
                <div class="max-w-[1139px] px-8 my-4 mx-auto flex items-center text-base-90 font-medium">
                    <router-link
                        :to="{ name: 'features' }"
                        class="hover:text-primary-100 border-r border-base-30 mr-4 pr-4"
                    >
                        <ArrowLeftSvg />
                    </router-link>
                    Back
                </div>
                <div class="border-t border-base-30 mt-4"></div>
                <div class="max-w-[1139px] pt-8 px-8 bg-white mx-auto">
                    <h2 class="text-3xl text-base-90">Notice Bar</h2>
                    <Subdued>
                        Add a notice bar at the top of your site to display important announcements.
                    </Subdued>
                    <div class="border-t border-base-30 my-6"></div>
                </div>
                <div class="max-w-[1139px] mx-auto px-8">
                    <form class="space-y-6" @submit.prevent="submitForm">
                        <!-- Title -->
                        <div class="flex flex-col tablet-md:items-center tablet-md:flex-row gap-4">
                            <div class="tablet-md:basis-[248px]">
                                <label class="text-sm font-semibold text-base-100 block">
                                    Title
                                </label>
                            </div>
                            <div class="flex-1">
                                <Input
                                    v-model="noticeBar.title"
                                    type="text"
                                    placeholder="Enter notice title"
                                />
                                <ValidationError
                                    v-if="noticeBarError.title"
                                    :message="noticeBarError.title"
                                />
                            </div>
                        </div>
                        <!-- Button Label -->
                        <div class="flex flex-col  tablet-md:items-center tablet-md:flex-row gap-4">
                            <div class="tablet-md:basis-[248px]">
                                <label class="text-sm font-semibold text-base-100 block">
                                    Button Label
                                </label>
                            </div>
                            <div class="flex-1">
                                <Input
                                    v-model="noticeBar.button_label"
                                    type="text"
                                    placeholder="Enter button label"
                                />
                                <ValidationError
                                    v-if="noticeBarError.button_label"
                                    :message="noticeBarError.button_label"
                                />
                            </div>
                        </div>

                        <!-- Button Link -->
                        <div class="flex flex-col  tablet-md:items-center tablet-md:flex-row gap-4">
                            <div class="tablet-md:basis-[248px]">
                                <label class="text-sm font-semibold text-base-100 block">
                                    Button Link
                                </label>
                            </div>
                            <div class="flex-1">
                                <Input
                                    v-model="noticeBar.button_link"
                                    type="text"
                                    placeholder="Enter button link"
                                />
                                <ValidationError
                                    v-if="noticeBarError.button_link"
                                    :message="noticeBarError.button_link"
                                />
                            </div>
                        </div>

                        <!-- Open in New Tab -->
                        <div class="flex flex-col tablet-md:flex-row gap-4">
                            <div class="tablet-md:basis-[248px]">
                                <label class="text-sm font-semibold text-base-100 block">
                                    Open in New Tab
                                </label>
                            </div>
                            <div class="flex-1">
                                <SwitchToggle
                                    v-model="noticeBar.open_in_new_tab"
                                    label="Open in New Tab"
                                />
                            </div>
                        </div>

                        <!-- Background Color -->
                        <div class="flex flex-col tablet-md:flex-row gap-4">
                            <div class="tablet-md:basis-[248px]">
                                <label class="text-sm font-semibold text-base-100 block">
                                    Background Color
                                </label>
                            </div>
                            <div class="relative ">
                                <span
                                    :style="`background-color: ${noticeBar.background_color}`"
                                    class="w-[26px] h-[26px] rounded-full inline-flex selected-color cursor-pointer border border-base-30"
                                    @click="showColorPicker =!showColorPicker"
                    >
                                </span>
                                <div
                                    v-if="showColorPicker"
                                    class="color-picker--wrapper right-auto left-auto top-[calc(100%_+_10px)]"
                                >
                                    <ColorPicker
                                        :color="noticeBar.background_color"
                                        :colors-default="defaultColors"
                                        :sucker-area="[]"
                                        :sucker-canvas="null"
                                        :sucker-hide="showColorPicker==true"
                                        theme="light"
                                        @open-sucker="openSucker"
                                        @change-color="changeColor"
                                    />
                                    <button @click="showColorPicker =!showColorPicker">Close</button>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div >
                            <Button type="submit" :disabled="loading">
                                {{ loading ? "Saving..." : "Save" }}
                            </Button>
                        </div>
                    </form>
                </div>  
            </section>
        </main>
    </Layout>
</template>
