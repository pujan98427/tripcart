<script lang="ts" setup>
import { onMounted, ref, watch } from "vue";
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
import HomeSvg from "@/svgs/HomeSvg.vue";
import BlogSvg from "@/svgs/BlogSvg.vue";
import HorizontalDotSvg from "@/svgs/HorizontalDotSvg.vue";
import DropdownCard from "@/components/DropdownCard.vue";
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import EyeSvg from '@/svgs/EyeSvg.vue';
import FileSvg from '@/svgs/FileSvg.vue';
import HelpToolSvg from '@/svgs/HelpToolSvg.vue';
import Button from '@/components/Button.vue';
import { useBuilderStore } from "@/store/useBuilderStore.js";

const expandDropdown = ref<boolean>(false);
const counter = ref<number>(1);
const builderStore = useBuilderStore();
const selectedPageId = ref(1);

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

function getSvg(icon) {
    if (icon === "home") {
        return HomeSvg;
    }

    if (icon === "blog") {
        return BlogSvg;
    }
}

watch(selectedPageId, () => {
    builderStore.setSelectedPageId(selectedPageId);
});

const pageSelector = [
    {
        label: "home page",
        icon: HomeSvg

    },
    {
        label: "Blog page",
        icon: HomeSvg
    }
];


</script>

<template>
    <header
        class="bg-white px-6 py-4 border-b border-base-30 flex sticky top-0 items-center justify-between   z-[9999]"
    >
        <div class="flex items-center gap-4">
            <button class="bg-[#F1F1F1] p-3 rounded-xl">
                <ArrowLeftSvg />
            </button>
            <h1 class="text-sm font-medium ">Travelsaas</h1>
            <span
                class="text-xs text-alert-green bg-alert-green/10 pl-5 pr-2 py-1 relative  rounded-2xl before:content-[''] before:absolute before:left-2 before:top-2.5 before:w-1.5 before:h-1.5 before:bg-alert-green  before:rounded-full">
            Customer
        </span>
            <span class="text-base-100 pl-2  relative">
            <span
                :class="expandDropdown ? 'bg-[#EFF1F5]':''"
                class=" cursor-pointer hover:bg-[#EFF1F5] inline-block rounded-md px-1 " @click="showDropdown">
                <HorizontalDotSvg />
            </span>
            <transition
                enter-active-class="transition ease-out duration-100"
                enter-from-class="transform opacity-0 scale-95"
                enter-to-class="transform opacity-100 scale-100"
                leave-active-class="transition ease-in duration-75"
                leave-from-class="transform opacity-100 scale-100"
                leave-to-class="transform opacity-0 scale-95">
                <DropdownCard
                    v-if="expandDropdown"
                    :left="true"
                    class="min-w-[250px] right-0"
                    @outside="outsideClicked"
                >
                    <div class="px-3 -mt-1 mb-2.5">
                        <strong class="text-sm block font-medium">Travelsaas 2.0.3</strong>
                    </div>
                    <div class="border-b border-base-20"></div>
                    <div class="mx-1.5 my-1">
                        <router-link
                            class="px-2 cursor-pointer w-full text-left py-2 rounded-md flex items-center font-semibold text-sm  hover:bg-[#F1F1F1] "
                            to="#"
                        >
                            <span class="inline-block mr-3.5">
                                <EyeSvg /></span
                            ><span>View</span>
                        </router-link>
                    </div>
                    <div class="mx-1.5 my-1">
                        <router-link
                            class="px-2 cursor-pointer w-full text-left py-2 rounded-md flex items-center font-semibold text-sm  hover:bg-[#F1F1F1] "
                            to="change-password"
                        >
                            <span class="inline-block mr-3.5">
                                <FileSvg /></span
                            ><span>View Documentation</span>
                        </router-link>
                    </div>
                    <div class="mx-1.5 mt-1">
                        <router-link
                            class="px-2 cursor-pointer w-full text-left py-2 rounded-md flex items-center font-semibold text-sm  hover:bg-[#F1F1F1] "
                            to="change-password"
                        >
                            <span class="inline-block mr-3.5">
                                <HelpToolSvg /></span
                            ><span>Get Support</span>
                        </router-link>
                    </div>

                </DropdownCard>
            </Transition>
        </span>
        </div>
        <div class="">
            <v-select
                v-model="selectedPageId"
                :options="builderStore.pages"
                :reduce="option=> option.id"
                class="w-full no-border min-w-[136px]"
                clearable
                label="name"
                placeholder="Select page"
                select-on-tab>
                <template #option="option">
                    <span><component :is="getSvg(option.icon)" /> {{ option.name }}</span>
                </template>
            </v-select>
        </div>
        <div class="flex items-center gap-6">
            <button class="hover:text-primary-100">
                <svg fill="none" height="16" viewBox="0 0 16 16" width="16" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M1.33331 4.83333H9.66665C12.4281 4.83333 14.6666 7.07191 14.6666 9.83333C14.6666 12.5948 12.4281 14.8333 9.66665 14.8333H1.33331M1.33331 4.83333L4.66665 1.5M1.33331 4.83333L4.66665 8.16667"
                        stroke="currentcolor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.673" />
                </svg>
            </button>
            <button class="hover:text-primary-100 disabled:text-base-100/30 !opacity-100" disabled>
                <svg fill="none" height="16" viewBox="0 0 16 16" width="16" xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M14.6667 4.83333H6.33335C3.57193 4.83333 1.33335 7.07191 1.33335 9.83333C1.33335 12.5948 3.57193 14.8333 6.33335 14.8333H14.6667M14.6667 4.83333L11.3334 1.5M14.6667 4.83333L11.3334 8.16667"
                        stroke="currentcolor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.673" />
                </svg>
            </button>
            <Button
                class="py-[7px] px-6 shadow-[0px_2px_0px_0px_#FFFFFF52_inset]  group rounded-lg  text-white  border border-[#165EBE]  font-medium transition-all  custom-bg">
                Save
            </Button>
        </div>

    </header>
</template>
<style>
.custom-bg {
    background: linear-gradient(180deg, #165EBE 0%, #2A85FF 100%);
}

.custom-bg:hover {
    background: linear-gradient(180deg, #1456af 0%, #4d95f4 100%);
}

.no-border ul li {
    display: flex !important;
    gap: 8px !important;
    align-items: center;

}

.no-border ul li svg {
    display: inline-block;
}
</style>
