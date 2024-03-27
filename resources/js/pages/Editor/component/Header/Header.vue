<script lang="ts">
import HomeSvg from "@/svgs/HomeSvg.vue";
import BlogSvg from "@/svgs/BlogSvg.vue";
import { pascalCase } from "change-case";

export default {
    components: { HomeSvg, BlogSvg },
    methods: {
        getSvgIcon(icon) {
            return pascalCase(icon) + "Svg";
        }
    }
};
</script>
<script lang="ts" setup>
import { onMounted, ref, watch } from "vue";
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
import HorizontalDotSvg from "@/svgs/HorizontalDotSvg.vue";
import DropdownCard from "@/components/DropdownCard.vue";
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import EyeSvg from "@/svgs/EyeSvg.vue";
import FileSvg from "@/svgs/FileSvg.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import Button from "@/components/Button.vue";
import { useBuilderStore } from "@/store/useBuilderStore.js";

const expandDropdown = ref<boolean>(false);
const counter = ref<number>(1);
const builderStore = useBuilderStore();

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

</script>

<template>
    <header
        class="bg-white px-6 py-4 border-b border-base-30 flex sticky top-0 items-center justify-between   z-[9999]"
    >
        <div class="flex items-center gap-4">
            <router-link  :to="{ name: 'dashboard' }"  class="bg-[#F1F1F1] hover:bg-primary-100 hover:text-white p-3 rounded-xl">
                <ArrowLeftSvg />
            </router-link>
            <h1 class="text-sm font-medium ">Travelsaas</h1>
            <span
                class="text-xs text-alert-green bg-alert-green/10 pl-5 pr-2 py-1 relative  rounded-2xl before:content-[''] before:absolute before:left-2 before:top-2.5 before:w-1.5 before:h-1.5 before:bg-alert-green  before:rounded-full">
            Customer
        </span>
           
        </div>
        <div class="">
            <v-select
                v-model="builderStore.selectedPageId"
                :options="builderStore.pages"
                :reduce="option=> option.id"
                class="w-full no-border min-w-[136px]"
                clearable
                label="name"
                placeholder="Select page"
                select-on-tab>
                <template #option="option">
                    <span><component :is="getSvgIcon(option.identifier)" /> {{ option.name }}</span>
                </template>
            </v-select>
        </div>
        <div class="flex items-center gap-6">
         
            <router-link
                class=" cursor-pointer relative group    "
                to="#"
            >
                <span class="inline-block mr-3.5 group-hover:text-primary-100">
                    <EyeSvg />
                </span>
                <span
                    class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
                >
                    <span
                        class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                    ></span>
                    Preview
                </span>
            </router-link>
            <Button
                class="py-[7px] px-6 group rounded-lg  text-white  border  font-medium transition-all "
                @click="builderStore.saveUserBlockLayouts">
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
