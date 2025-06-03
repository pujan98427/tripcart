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
import PreviewLink from "@/components/PreviewLink.vue";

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
const responsiveMode = ref("desktop");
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
    builderStore.fetchBlocks();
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
        class="bg-white px-6 py-4 border-b border-base-30 flex fixed top-0 left-0 right-0 items-center justify-between z-[99999]"
    >
        <div class="flex items-center gap-4">
            <button
                class="bg-[#F1F1F1] hover:bg-primary-100 hover:text-white p-3 rounded-xl"
                @click="changeToDefaut"
            >
                <ArrowLeftSvg />
            </button>
            <h1 class="admin text-sm font-medium">Tripcart</h1>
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
                <span
                    class="rounded-md p-2 cursor-pointer hover:bg-white hover:shadow-1"
                    @click="responsiveToggler('desktop')"
                    :class="
                        responsiveMode === 'desktop' ? 'bg-white shadow-1' : ''
                    "
                >
                    <DesktopSvg />
                </span>
                <span
                    class="rounded-md p-2 cursor-pointer hover:bg-white hover:shadow-1"
                    @click="responsiveToggler('tablet')"
                    :class="
                        responsiveMode === 'tablet' ? 'bg-white shadow-1' : ''
                    "
                >
                    <TabletSvg />
                </span>
                <span
                    class="rounded-md p-2 cursor-pointer hover:bg-white hover:shadow-1"
                    @click="responsiveToggler('mobile')"
                    :class="
                        responsiveMode === 'mobile' ? 'bg-white shadow-1' : ''
                    "
                >
                    <MobileSvg />
                </span>
            </div>
            <PreviewLink :url="getPreviewUrl()"  :darkColor="true"/>

            <Button
                class="admin py-[11px] px-6 group rounded text-white border font-medium transition-all"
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
