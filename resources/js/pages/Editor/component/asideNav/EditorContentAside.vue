<script lang="ts" setup>
import {
    AddInsideCircleSvg,
    BodySvg,
    DeleteSvg,
    DragSvg,
    SettingSvg,
} from "../../helpers/editorAsideSvgImporter";
import { useBuilderStore } from "@/store/useBuilderStore.js";
import draggable from "vuedraggable";
import { onMounted, onUnmounted } from "vue";
import ListLoader from "@/components/ListLoader.vue";

const builderStore = useBuilderStore();

const handleToggle = (blockType) => {
    document.body.style.overflow = "hidden";
    builderStore.userBlockType = blockType;
    builderStore.openPredefineBlock();
};
const settingClick = (block) => {
    builderStore.changeSettingTab(block);
};

const deleteHandler = (index, id) => {
    document.body.style.overflow = "hidden";
    builderStore.deleteBlock = true;
    builderStore.deleteBlockReference.push([index, id]);
};
</script>

<template>
    <div class="flex items-center justify-between text-sm px-6">
        <span class="font-semibold"> Content </span>
        <span class="text-base-50">
            <SettingSvg class="hover:text-primary-100" />
        </span>
    </div>
    <transition-group
        name="slide-up"
        appear
        tag="ul"
        class="space-y-2 px-4 py-6"
    >
        <ListLoader v-if="builderStore.loader" />

        <draggable
            v-else
            v-model="builderStore.userBlockLayouts"
            group="userBlockLayouts"
            item-key="id"
            @end="drag = false"
            @start="drag = true"
        >
            <!--            <template v-for="(blockLayout, index) in builderStore.userBlockLayouts" :key="blockLayout.id">-->
            <template #item="{ element: blockLayout, index }">
                <li
                    v-if="blockLayout.block_type === 'content'"
                    class="flex items-center justify-between text-sm px-2 rounded-lg hover:bg-[#F1F1F1] group relative"
                >
                    <a
                        class="pl-6 w-full py-2"
                        :href="`#userBlockLayout-${index}`"
                        @click="settingClick(blockLayout)"
                    >
                        {{ blockLayout.block_name }}
                    </a>

                    <span class="absolute left-1.5">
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
                    </span>
                    <span
                        class="text-base-50 group-hover:text-base-100 inline-flex items-center gap-2 cursor-pointer absolute right-1.5"
                    >
                        <!-- <DeleteSvg
                            class="invisible opacity-0 group-hover:opacity-100 transition-all hover:text-alert-red duration-100 group-hover:visible"
                            @click="
                                builderStore.removeContentBlock(
                                    index,
                                    blockLayout.id,
                                )
                            "
                        /> -->
                        <DeleteSvg
                            class="invisible opacity-0 group-hover:opacity-100 transition-all hover:text-alert-red duration-100 group-hover:visible"
                            @click.prevent="
                                deleteHandler(index, blockLayout.id)
                            "
                        />
                        <a
                            :href="`#userBlockLayout-${index}`"
                            @click="settingClick(blockLayout)"
                        >
                            <SettingSvg class="hover:text-primary-100" />
                        </a>
                    </span>
                </li>
            </template>
        </draggable>

        <li
            class="flex items-center justify-between text-sm p-2 rounded-lg text-primary-100 hover:bg-[#F1F1F1] group cursor-pointer"
            @click.prevent="handleToggle('content')"
        >
            <span
                class="flex items-center gap-2 group-hover:gap-2.5 transition-all duration-100 ease-in-out"
            >
                <AddInsideCircleSvg />
                Add Pre-designed Block
            </span>
            <span
                class="text-base-50 group-hover:text-base-100 inline-flex items-center gap-2"
            >
                <SettingSvg class="hover:text-primary-100" />
            </span>
        </li>
    </transition-group>
</template>
