<script setup lang="ts">
import Offcanvas from "@/components/Offcanvas.vue";
import ButtonOutline from "@/components/ButtonOutline.vue";
import Button from "@/components/Button.vue";
import Input from "@/components/Input.vue";
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
import vSelect from "vue-select";
import "vue-select/dist/vue-select.css";

interface AvailableMenuItems {
    label: string;
    link: string;
    icon?: string;
}

interface PropsInterface {
    menuItems?: Array<AvailableMenuItems>;
    name: string;
    link: string;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    name: "",
    link: "",
});

const emits = defineEmits<{
    (e: "close"): void;
    (e: "update:name", value: string): void;
    (e: "update:link", value: string): void;
    (e: "save"): void;
}>();
</script>

<template>
    <Offcanvas title="Add menu item" @close="emits('close')">
        <div class="px-4 mt-4">
            <label class="font-medium text-sm" for="">Name</label>
            <Input
                class="mt-1.5"
                type="text"
                placeholder="Enter Name"
                :value="props.name"
                @input="emits('update:name', $event.target.value)"
            />
        </div>
        <div class="px-4 mt-6">
            <label class="font-medium text-sm" for="">Link</label>
            <v-select
                class="w-full"
                :options="props.menuItems"
                clearable
                selectOnTab
                placeholder="Search or paste a link"
                :value="props.link"
                @option:selected="(opt) => emits('update:link', opt.label)"
            >
                <template v-slot:no-options>
                    <span>{{ option.icon }}</span>
                </template>
                <template #list-header>
                    <div
                        class="p-3 border-b border-base-20 bg-white sticky top-0 left-0 w-full"
                    >
                        <div class="flex items-center justify-between">
                            <button
                                class="text-base-100 group text-sm inline-flex items-center gap-2 font-medium hover:text-primary-100"
                            >
                                <span
                                    class="text-base-50 group-hover:text-primary-100"
                                    ><ArrowLeftSvg /></span
                                >Back
                            </button>
                            <p class="text-base-50 text-sm font-medium">
                                4 results
                            </p>
                        </div>
                    </div>
                </template>
            </v-select>
        </div>
        <div class="fixed bottom-0 w-full">
            <div class="border-b border-base-30 mb-4"></div>
            <div class="px-4 flex items-center justify-between mb-4">
                <Button class="px-6 py-2" @button-clicked="emits('save')">
                    Save</Button
                >
                <ButtonOutline
                    class="px-6 py-2"
                    @button-clicked="emits('close')"
                    >Cancel
                </ButtonOutline>
            </div>
        </div>
    </Offcanvas>
</template>
