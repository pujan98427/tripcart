<script lang="ts" setup>
import AddSvg from "@/svgs/AddSvg.vue";
import CopySvg from "@/svgs/CopySvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import EditSvg from "@/svgs/EditSvg.vue";
import ChevronRightDoubleSvg from "@/svgs/ChevronRightDoubleSvg.vue";
import { useBuilderStore } from "@/store/useBuilderStore.js";

interface PropsInterface {
    index: number | string | null;
    userBlockId: number;
    userBlockType: string;
    blockLayoutCount: number;
}

const builderStore = useBuilderStore();

const props = withDefaults(defineProps<PropsInterface>(), {
    index: null,
    userBlockId: null,
    userBlockType: null,
    blockLayoutCount: null,
});

const handleToggle = (position: "top" | "bottom") => {
    document.body.style.overflow = "hidden";
    builderStore.userBlockType = props.userBlockType;
    builderStore.userBlockLayoutPosition = position;
    builderStore.userBlockLayoutIndex = props.index;
    builderStore.openPredefineBlock();
};

const emits = defineEmits(["handleCustomizerForBlockLayout"]);
const settingClick = () => {
    const blockLayout = builderStore.userBlockLayouts[props.index];
    emits("handleCustomizerForBlockLayout", blockLayout, props.index);
};

const changeBlockLayout = (position: "next" | "previous") => {
    const userBlockLayoutIndex = props.index;
    const userBlockLayout = builderStore.userBlockLayouts[userBlockLayoutIndex];

    const blockLayoutBlock = builderStore.blocks.find((block) => {
        if (block.id === userBlockLayout.block_id) {
            return block;
        }
    });

    if (blockLayoutBlock.layouts.length < 2) {
        return;
    }

    const blockLayouts = blockLayoutBlock.layouts;
    const blockLayoutIndex = blockLayouts.findIndex(
        (blockLayout) => blockLayout.id === userBlockLayout.block_layout_id,
    );
    const blockLayoutMaxIndex = blockLayoutBlock.layouts.length - 1;

    let blockLayoutNextIndex = 0;
    if (blockLayoutIndex === 0 && position === "previous") {
        blockLayoutNextIndex = blockLayoutMaxIndex;
    } else if (position === "next" && blockLayoutIndex < blockLayoutMaxIndex) {
        blockLayoutNextIndex = blockLayoutIndex + 1;
    } else if (position === "previous") {
        blockLayoutNextIndex = blockLayoutIndex - 1;
    }

    const blockLayoutNext = blockLayouts[blockLayoutNextIndex];
    userBlockLayout["block_layout_id"] = blockLayoutNext.id;
    userBlockLayout["identifier"] = blockLayoutNext.identifier;
    userBlockLayout["name"] = blockLayoutNext.name;

    builderStore.userBlockLayouts[userBlockLayoutIndex] = userBlockLayout;
};

const deleteHandler = (index, id) => {
    document.body.style.overflow = "hidden";
    builderStore.deleteBlock = true;
    builderStore.deleteBlockReference.push([index, id]);
};
</script>

<template>
    <div class="">
        <div
            class="outline-option hidden group-focus-visible:block group-hover:block group-focus-within:block group-target:block absolute top-0 left-0 right-0 bottom-0 after:content-[''] after:absolute after:left-0.5 after:right-0.5 after:top-0.5 after:bottom-0.5 after:outline after:outline-[3px] after:outline-primary-1003 after:outline-primary-100 after:animate-[customizer-pointer_0.75s]"
        >
            <span
                class="bg-primary-100 py-1.5 text-sm px-3 rounded-t z-[1] text-white absolute -top-[33px]"
            >
                <slot> Default Section </slot>
            </span>
        </div>
        <div
            class="outline-option hidden group-hover:block absolute top-0 left-0 right-0 bottom-0"
        >
            <span
                v-if="props.userBlockType === 'content'"
                class="absolute -top-2.5 left-2/4 -translate-x-2/4 z-[2]"
                ><button
                    class="admin bg-primary rounded-full text-white hover:text-white/80 flex items-center justify-center w-5 h-5"
                    @click="handleToggle('top')"
                >
                    <AddSvg class="w-4 h-4" />
                </button>
            </span>

            <span
                v-if="props.userBlockType === 'content'"
                class="absolute -bottom-2.5 left-2/4 -translate-x-2/4 z-[2]"
                ><button
                    class="admin bg-primary rounded-full text-white hover:text-white/80 flex items-center justify-center w-5 h-5"
                    @click="handleToggle('bottom')"
                >
                    <AddSvg class="w-4 h-4" />
                </button>
            </span>

            <div class="absolute top-0 left-2/4 -translate-x-2/4 z-[1]">
                <ul
                    class="h-9 px-4 py-1 text-white bg-alert-yellow rounded-b-lg flex items-center gap-3"
                >
                    <li class="inline-flex">
                        <button
                            :disabled="props.blockLayoutCount < 2"
                            class="admin hover:opacity-80 rotate-180"
                        >
                            <ChevronRightDoubleSvg
                                @click="changeBlockLayout('previous')"
                            />
                        </button>
                    </li>
                    <li class="inline-flex">
                        <button
                            class="admin hover:opacity-80"
                            @click="settingClick()"
                        >
                            <EditSvg />
                        </button>
                    </li>
                    <li class="inline-flex">
                        <button
                            :disabled="props.blockLayoutCount < 2"
                            class="admin hover:opacity-80"
                        >
                            <ChevronRightDoubleSvg
                                @click="changeBlockLayout('next')"
                            />
                        </button>
                    </li>
                </ul>
            </div>
            <div
                v-if="props.userBlockType === 'content'"
                class="absolute top-0 right-0 z-[1]"
            >
                <ul class="flex">
                    <li
                        class="h-9 px-4 py-1 bg-alert-red rounded-bl-lg flex items-center"
                    >
                        <button class="admin text-white hover:opacity-80">
                            <DeleteSvg
                                @click.prevent="
                                    deleteHandler(index, userBlockId)
                                "
                            />
                        </button>
                    </li>
                    <li class="h-9 px-4 py-1 bg-base-30 flex items-center">
                        <button class="admin hover:opacity-80">
                            <CopySvg
                                @click="builderStore.copyUserBlockLayout(index)"
                            />
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</template>
