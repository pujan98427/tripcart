<!-- This script tag is used withour 'setup' attribute to import Svg components. -->
<!--This code block will not work in script with 'setup' attribute below this code.-->
<script lang="ts">
import HomeSvg from "@/svgs/HomeSvg.vue";
import BlogSvg from "@/svgs/BlogSvg.vue";

import { pascalCase } from "change-case";
import PreviewSvg from "@/svgs/PreviewSvg.vue";
import DesktopSvg from "@/svgs/DesktopSvg.vue";
import TabletSvg from "@/svgs/TabletSvg.vue";
import MobileSvg from "@/svgs/MobileSvg.vue";

export default {
    components: { HomeSvg, BlogSvg },
    methods: {
        getSvgIcon(icon) {
            return pascalCase(icon) + "Svg";
        },
    },
};
</script>

<script lang="ts" setup>
import { onMounted, ref, watch } from "vue";
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import { useEventBus } from "@/eventBus";
import Button from "@/components/Button.vue";
import { useBuilderStore } from "@/store/useBuilderStore.js";
import { storeToRefs } from "pinia";
import { useRouter } from "vue-router";

const { emitEvent } = useEventBus();
const router = useRouter();
const expandDropdown = ref<boolean>(false);
const responsiveMode = ref('desktop');
const counter = ref<number>(1);
const builderStore = useBuilderStore();
const { selectedPageId } = storeToRefs(builderStore);

onMounted(() => {
    builderStore.fetchPages();
});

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

watch(selectedPageId, () => {
    if (builderStore.selectedPageId) {
        builderStore.fetchUserPageBlocks(builderStore.selectedPageId);
        builderStore.setSelectedPageName();
    }
});

function getPreviewUrl() {
    if (selectedPageId.value) {
        const previewPage = builderStore.pages.find((page) => {
            if (page.id === selectedPageId.value) {
                return page;
            }
        });

        return previewPage.preview_url;
    }
}

function changeToDefaut() {
    builderStore.openGlobalSettingTab = false;
    builderStore.showPageSettingTab = true;
    router.push({
        name: "dashboard",
    });
}

function responsiveToggler(mode: string) {
    responsiveMode.value = mode;
    emitEvent("responsiveToggler", responsiveMode.value);
}
</script>

<template>
    <header
        class="bg-white px-6 py-4 border-b border-base-30 flex sticky top-0 items-center justify-between z-[99999]"
    >
        <div class="flex items-center gap-4">
            <button
                class="bg-[#F1F1F1] hover:bg-primary-100 hover:text-white p-3 rounded-xl"
                @click="changeToDefaut"
            >
                <ArrowLeftSvg />
            </button>
            <h1 class="admin text-sm font-medium">Trip Cart</h1>
            <!-- don't remove this ,  <span
                class="text-xs text-alert-green bg-alert-green/10 pl-5 pr-2 py-1 relative rounded-2xl before:content-[''] before:absolute before:left-2 before:top-2.5 before:w-1.5 before:h-1.5 before:bg-alert-green before:rounded-full"
            >
                Customer
            </span> -->
        </div>
        <div class="">
            <v-select
                v-model="builderStore.selectedPageId"
                :clearable="false"
                :options="builderStore.pages"
                :reduce="(option) => option.id"
                class="w-full min-w-[136px] text-sm"
                label="name"
                placeholder="Select page"
                select-on-tab
                :disabled="true"
            >
                <template #option="option">
                    <span class="flex items-center gap-3"
                        ><component :is="getSvgIcon(option.identifier)" />
                        {{ option.name }}</span
                    >
                </template>
            </v-select>
        </div>
        <div class="flex items-center gap-6">
        <div class="flex items-center gap-2 p-1 rounded-lg bg-primary-10">
            <span class=" rounded-md p-2 cursor-pointer hover:bg-white hover:shadow-1 "
                @click="responsiveToggler('desktop')"
                :class="responsiveMode === 'desktop' ? 'bg-white shadow-1' : ''"
            >
                <DesktopSvg />
            </span>
            <span class=" rounded-md p-2 cursor-pointer hover:bg-white hover:shadow-1"
            @click="responsiveToggler('tablet')"
              :class="responsiveMode === 'tablet' ? 'bg-white shadow-1' : ''"
            >
                <TabletSvg />
            </span>
            <span class=" rounded-md p-2 cursor-pointer hover:bg-white hover:shadow-1"
            @click="responsiveToggler('mobile')"
              :class="responsiveMode === 'mobile' ? 'bg-white shadow-1' : ''"
            >
               <MobileSvg />
            </span>
        </div>
            <a
                target="_blank"
                :href="getPreviewUrl()"
                class="cursor-pointer relative group"
            >
                <span class="inline-block mr-3.5 group-hover:text-primary-100">
                    <PreviewSvg />
                </span>
                <span
                    class="invisible z-[9999] absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
                >
                    <span
                        class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                    ></span>
                    Preview
                </span>
            </a>
            <Button
                class="admin py-[11px] px-6 group rounded-lg text-white border font-medium transition-all"
                @click="builderStore.saveUserBlockLayouts"
            >
                Save
            </Button>
        </div>
    </header>
</template>
<style>
/* .custom-bg {
    background: linear-gradient(180deg, #165EBE 0%, #2A85FF 100%);
}

.custom-bg:hover {
    background: linear-gradient(180deg, #1456af 0%, #4d95f4 100%);
} */

.no-border ul li {
    display: flex !important;
    gap: 8px !important;
    align-items: center;
}

.no-border ul li svg {
    display: inline-block;
}
</style>
