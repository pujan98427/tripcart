<script lang="ts" setup>
import ListLoader from "@/components/ListLoader.vue";
import { FooterSvg, SettingSvg } from "../../helpers/editorAsideSvgImporter";
import { useBuilderStore } from "@/store/useBuilderStore.js";

const builderStore = useBuilderStore();
const settingClick = (block) => {
    if (! block.identifier.includes("top_footer")) {
        builderStore.changeSettingTab(block);
    }
};
</script>

<template>
    <div class="pt-6">
        <div class="flex items-center justify-between text-sm px-6">
            <span class="font-semibold"> Footer </span>
            <span class="text-base-50">
                <SettingSvg />
            </span>
        </div>
        <ul class="space-y-2 px-4 py-6">
            <ListLoader  v-if="builderStore.loader" :single="true" />
            <template  v-for="(blockLayout) in builderStore.userBlockLayouts" v-else :key="blockLayout.id">
                <li
                    v-if="blockLayout.block_type === 'footer'"
                    class="flex items-center justify-between text-sm px-2 rounded-lg hover:bg-[#F1F1F1] group relative"
                >
                <a class="pl-6 w-full py-2" :href="`#userBlockLayout-${blockLayout.id}`" @click="settingClick(blockLayout)">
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
                <SettingSvg class="hover:text-primary-100" @click="settingClick(blockLayout)" />
                </span>
                </li>

            </template>
        </ul>
    </div>
</template>
