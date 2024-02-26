<script setup lang="ts">
import draggable from "vuedraggable";
import DragSvg from "@/svgs/DragSvg.vue";
import EditSvg from "@/svgs/EditSvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";

interface ItemsInterface {
    name: string;
    link?: string;
    links?: Array<ItemsInterface>;
}

interface PropsInterface {
    modelValue: Array<ItemsInterface>;
}

const props = defineProps<PropsInterface>();

const emits = defineEmits<{
    (e: "onUpdate", value: Array<string | number>): void;
    (e: "update:modelValue", value: Array<ItemsInterface>): void;
}>();

const dragConfig = {
    animation: 200,
    group: "navigationMenus",
    disabled: false,
    ghostClass: "ghost",
    handle: ".menu-drag",
};

function deleteLink(index: string | number): void {
    emits(
        "update:modelValue",
        props.modelValue.filter((value, __index) => __index !== index),
    );
}

function updateLink(
    arrayIndex: Array<number | string>,
    index?: string | number,
): void {
    if (typeof index !== "undefined") {
        arrayIndex.unshift(index);
        emits("onUpdate", arrayIndex);
        return;
    }
    emits("onUpdate", arrayIndex);
}
</script>

<template>
    <draggable
        item-key="menu-list"
        v-bind="dragConfig"
        :list="props.modelValue"
        @input="emits('update:modelValue', props.modelValue)"
        tag="div"
    >
        <template #item="{ element, index }">
            <div :key="index">
                <div
                    class="flex items-center border-b border-base-20 text-sm font-medium justify-between"
                >
                    <div class="px-6 py-3 flex items-center gap-4">
                        <span
                            class="menu-drag inline-block text-base-50 hover:text-primary-100 cursor-pointer"
                        >
                            <DragSvg />
                        </span>
                        {{ element.name }}
                    </div>
                    <div class="px-6 py-3">
                        <span class="space-x-6">
                            <span
                                class="inline-block relative group text-base-50 hover:text-primary-100 cursor-pointer"
                            >
                                <EditSvg @click="updateLink([index])" />
                                <span
                                    class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
                                >
                                    <span
                                        class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                    ></span>
                                    Edit
                                </span>
                            </span>
                            <span
                                class="inline-block relative group text-alert-red hover:text-alert-red/90 cursor-pointer"
                            >
                                <DeleteSvg @click="deleteLink(index)" />
                                <span
                                    class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
                                >
                                    <span
                                        class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                    ></span>
                                    Delete
                                </span>
                            </span>
                        </span>
                    </div>
                </div>
                <template v-if="element.links.length">
                    <the-nested-draggable
                        v-model="element.links"
                        class="child-menu"
                        @on-update="(value) => updateLink(value, index)"
                    />
                </template>
            </div>
        </template>
    </draggable>
</template>

<style scoped>
.child-menu {
    margin-left: 2rem;
}
</style>
