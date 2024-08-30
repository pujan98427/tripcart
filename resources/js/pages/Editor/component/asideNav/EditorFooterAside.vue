<script lang="ts" setup>
import ListLoader from "@/components/ListLoader.vue";
import { FooterSvg } from "../../helpers/editorAsideSvgImporter";
import ChevronRightSvg from "@/svgs/ChevronRightSvg.vue";
import { useBuilderStore } from "@/store/useBuilderStore.js";

const builderStore = useBuilderStore();
const settingClick = (block) => {
    builderStore.changeSettingTab(block);
};
</script>

<template>
    <div class="pt-6">
        <div class="flex items-center justify-between text-sm px-6">
            <span class="font-semibold"> Footer </span>
        </div>
        <ul class=" px-4 py-6">
            <!-- <ListLoader  v-if="builderStore.loader" :single="true" class="max-w-[319px]" /> -->
            <template  v-for="(blockLayout,index) in builderStore.userBlockLayouts"  :key="blockLayout.id">
                <li
                    v-if="blockLayout.block_type === 'footer'"
                    class="flex items-center justify-between text-sm px-2 rounded-lg hover:bg-[#F1F1F1] group relative"
                >
                <a class="pl-6 w-full py-2" :href="`#userBlockLayout-${ index}`" @click="settingClick(blockLayout)">
                    {{ blockLayout.block_name }}
                </a>
                <span class="absolute left-1.5">
                    <span class="grid place-items-center w-4 relative">
                        <span
                            class=" w-full grid transition-all duration-100  absolute"
                        >
                        <FooterSvg />
                        </span>
                    </span>
                </span>

                <span
                    class="text-base-50 group-hover:text-base-100 inline-flex items-center gap-2 cursor-pointer absolute right-1.5"
                >
                <ChevronRightSvg class="hover:text-primary-100" @click="settingClick(blockLayout)" />
                </span>
                </li>

            </template>
        </ul>
    </div>
</template>
