<script setup lang="ts">
import {
    AddInsideCircleSvg,
    BodySvg,
    DeleteSvg,
    DragSvg,
    SettingSvg,
  
} from "../../helpers/editorAsideSvgImporter";
import { useBuilderStore } from "@/store/useBuilderStore.js";

const builderStore = useBuilderStore();

const handleToggle = () => {
    document.body.style.overflow = "hidden";
    builderStore.openPredefineBlock();
};
const settingClick = (block)=>{
    builderStore.changeSettingTab(block);
};
</script>

<template>
    <div class="flex items-center justify-between text-sm px-6">
        <span class="font-semibold"> Content </span>
        <span class="text-base-50">
            <SettingSvg class="hover:text-primary-100" />
        </span>
    </div>
    <ul class="space-y-2 px-4 py-6">
        <li
            v-for="(block, index) in builderStore.contentBlocks"
            class="flex items-center justify-between text-sm p-2 rounded-lg hover:bg-[#F1F1F1] group"
            :key="block.id"
        >
            <span class="flex items-center gap-2">
                <span class="grid place-items-center w-4 relative">
                    <span
                        class="group-hover:opacity-0 w-full grid transition-all duration-100 opacity-100 absolute"
                    >
                        <BodySvg />
                    </span>
                    <span
                        class="opacity-0 w-full transition-all grid absolute duration-100 group-hover:opacity-100 cursor-move"
                    >
                        <DragSvg class="hover:text-primary-100" />
                    </span>
                </span>
                <a :href="`#${block.id}`">
                    {{ block.name }}
                </a>
            </span>
            <span
                class="text-base-50 group-hover:text-base-100 inline-flex items-center gap-2 cursor-pointer"
            >
                <DeleteSvg
                    class="invisible opacity-0 group-hover:opacity-100 transition-all hover:text-primary-100 duration-100 group-hover:visible"
                    @click="builderStore.removeContentBlock(index)"
                />
                <SettingSvg class="hover:text-primary-100" @click="settingClick(block)"/>
            </span>
        </li>
        <li
            class="flex items-center justify-between text-sm p-2 rounded-lg text-primary-100 hover:bg-[#F1F1F1] group cursor-pointer"
            @click.prevent="handleToggle"
        >
            <span class="flex items-center gap-2 group-hover:gap-2.5 transition-all duration-100 ease-in-out">
                <AddInsideCircleSvg />
                Add Pre-designed Block
            </span>
            <span
                class="text-base-50 group-hover:text-base-100 inline-flex items-center gap-2"
            >
                <SettingSvg class="hover:text-primary-100" />
            </span>
        </li>
    </ul>
        
</template>
