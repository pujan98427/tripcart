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
}

const builderStore = useBuilderStore();

const props = withDefaults(defineProps<PropsInterface>(), {
    index: null,
    userBlockId: null,
    userBlockType: null
});

const handleToggle = (position: "top" | "bottom") => {
    document.body.style.overflow = "hidden";
    builderStore.userBlockType = props.userBlockType;
    builderStore.userBlockLayoutPosition = position;
    builderStore.userBlockLayoutIndex = props.index;
    builderStore.openPredefineBlock();
};


const emits = defineEmits(["handleCustomizer"]);
const settingClick = () => {
    builderStore.openSettingTab = false;
    const blockLayout = builderStore.userBlockLayouts[props.index];
    builderStore.changeSettingTab(blockLayout);
    emits("handleCustomizer");
};
</script>

<template>
    <div class="">
        <div
            class="hidden group-focus-visible:block group-hover:block group-focus-within:block group-target:block absolute top-0 left-0 right-0 bottom-0 after:content-[''] after:absolute after:left-0.5 after:right-0.5 after:top-0.5 after:bottom-0.5 after:outline after:outline-[3px] after:outline-primary-1003 after:outline-primary-100 after:animate-[customizer-pointer_0.75s]"
        >
        <span
            class="bg-primary-100 py-1.5 text-sm px-3 rounded-t z-[1] text-white rounded-br absolute -top-[33px]"
        >
            <slot> Default Section </slot>
        </span>
        </div>
        <div
            class="hidden  group-hover:block   absolute top-0 left-0 right-0 bottom-0   "
        >


        <span class="absolute -top-2.5 left-2/4 -translate-x-2/4 z-[2]"
        ><button
            class="bg-primary rounded-full text-white hover:text-white/80 flex items-center justify-center w-5 h-5"
            @click="handleToggle('top')"
        >
                <AddSvg class="w-4 h-4" />
            </button>
        </span>

            <span class="absolute -bottom-2.5 left-2/4 -translate-x-2/4 z-[2]"
            ><button
                class="bg-primary rounded-full text-white hover:text-white/80 flex items-center justify-center w-5 h-5"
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
                        <button class="hover:opacity-80 rotate-180">
                            <ChevronRightDoubleSvg />
                        </button>
                    </li>
                    <li class="inline-flex">
                        <button class="hover:opacity-80" @click="settingClick()">
                            <EditSvg />
                        </button>
                    </li>
                    <li class="inline-flex">
                        <button class="hover:opacity-80">
                            <ChevronRightDoubleSvg />
                        </button>
                    </li>
                </ul>
            </div>
            <div class="absolute top-0 right-0 z-[1]">
                <ul class="flex">
                    <li
                        class="h-9 px-4 py-1 bg-alert-red rounded-bl-lg flex items-center"
                    >
                        <button class="text-white hover:opacity-80">
                            <DeleteSvg @click="builderStore.removeContentBlock(index, userBlockId)"
                            />
                        </button>
                    </li>
                    <li class="h-9 px-4 py-1 bg-base-30 flex items-center">
                        <button class="hover:opacity-80">
                            <CopySvg @click="builderStore.copyUserBlockLayout(index)" />
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </div>

</template>
