<script setup lang="ts">
import Input from "@/components/Input.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import CrossSvg from "@/svgs/CrossSvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import Slider from "@vueform/slider";
import "@vueform/slider/themes/default.css";
import { ColorPicker } from "vue-color-kit";
import "vue-color-kit/dist/vue-color-kit.css";
import { onMounted, onUnmounted, ref, watch } from "vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import ToolTip from "@/components/ToolTip.vue";

const showColorPicker = ref(false);
const props = defineProps({
    field: {
        type: Object,
        required: true,
    },
});

const emit = defineEmits(["update:field", "delete:field"]);

const localField = ref({
    ...props.field,
    fontSize: props.field.fontSize || 12,
    textColor: props.field.textColor || "#7d89af",
});

// Initialize options array if it's a radio, checkbox, select, or country field
if (
    ["radio", "checkbox", "select", "country"].includes(
        localField.value.type,
    ) &&
    !localField.value.options
) {
    localField.value.options = Array.from({ length: 2 }, (_, i) => ({
        label: `Option ${i + 1}`,
        value: `Option ${i + 1}`,
    }));
}

// Watch for changes in label to update field name
watch(
    () => localField.value.label,
    (newLabel) => {
        const { isImmutable, type, id } = localField.value;
        const fieldId = id || Date.now();
        if (newLabel) {
            if (!isImmutable) {
                localField.value.name = newLabel
                    .toLowerCase()
                    .replace(/\s+/g, "_")
                    .replace(/[^\w_]/g, "") + "_" + fieldId;
            }
        } else {
            // Determine field type for name fallback
            let fieldType = type || "text";
            if (fieldType !== "textarea" && fieldType !== "select") {
                fieldType = "text";
            }
            if (!isImmutable) {
                localField.value.name = `${fieldType}_${fieldId}`;
            }
        }
    },
    { immediate: true }
);

const removeOption = (index: number) => {
    localField.value.options.splice(index, 1);
    localField.value.options.forEach((option, i) => {
        const newValue = `Option ${i + 1}`;
        option.value = newValue;
        option.label = newValue;
    });
};

const addOption = () => {
    const newIndex = localField.value.options.length + 1;
    const newValue = `Option ${newIndex}`;
    localField.value.options.push({
        label: newValue,
        value: newValue,
    });
};
const defaultColors = [
    "#96c7fd",
    "#f3a8b3",
    "#e0a3ec",
    "#8ee2e7",
    "#8be0b4",
    "#cfde82",
    "#eee28e",
    "#f6c780",
    "#ffa381",
    "#dbb898",
    "#de8282",
    "#a97af4",
    "#a68656",
    "#4cb469",
    "#c98496",
    "#c7c7c7",
];
const changeColor = (colorVal) => {
    const updatedField = {
        ...localField.value,
        textColor: colorVal.hex
    };
    localField.value = updatedField;
    emit("update:field", updatedField);
};

const emitAfterClickOutside = (event) => {
    if (
        !event.target.closest(".selected-color") &&
        !event.target.closest(".color-picker--wrapper")
    ) {
        showColorPicker.value = false;
    }
};

onMounted(async () => {
    window.addEventListener("click", emitAfterClickOutside, false);
    
});

onUnmounted(() => {
    window.removeEventListener("click", emitAfterClickOutside, false);
});

// Watch for changes in the field prop
watch(() => props.field, (newField) => {
    localField.value = {
        ...newField,
        fontSize: newField.fontSize || 12,
        textColor: newField.textColor || "#7d89af",
    };
}, { deep: true });

// Watch for changes in localField
watch(
    localField,
    (newValue) => {
        emit("update:field", { ...newValue });
    },
    { deep: true }
);
</script>

<template>
    <div>
        <div class="space-y-5">
            <fieldset v-if="!['paragraph'].includes(localField.type)">
                <label class="block text-sm font-medium text-base-100"
                    >Label</label
                >
                <Input
                    v-model="localField.label"
                    placeholder="Enter field label"
                    type="text"
                    class="mt-1.5"
                />
            </fieldset>
            <fieldset v-if="['paragraph'].includes(localField.type)">
                <label class="block text-sm font-medium text-base-100"
                    >Description</label
                >
                <textarea
                    v-model="localField.description"
                    placeholder="Enter field description"
                    type="text"
                    class="mt-1.5 block py-2.5 w-full px-4 rounded text-sm  shadow-1 border border-base-30 [content-sizing:content]"
                ></textarea>
            </fieldset>

            <fieldset
                v-if="
                    !['checkbox', 'paragraph', 'radio', 'date'].includes(
                        localField.type,
                    )
                "
            >
                <label class="block text-sm font-medium text-base-100"
                    >Placeholder</label
                >
                <Input
                    v-model="localField.placeholder"
                    placeholder="Enter placeholder text"
                    type="text"
                    class="mt-1.5"
                />
            </fieldset>

            <fieldset
                v-if="['radio', 'checkbox', 'select'].includes(localField.type)"
            >
                <label class="block text-sm font-medium text-base-100"
                    >Options</label
                >
                <div
                    v-for="(option, index) in localField.options"
                    :key="index"
                    class="mt-1.5 flex items-center gap-4"
                >
                    <Input
                        v-model="localField.options[index].label"
                        :placeholder="option.value"
                        type="text"
                        class="flex-1"
                    />
                    <span
                        class="text-alert-red cursor-pointer"
                        @click="removeOption(index)"
                    >
                        <CrossSvg class="w-[18px]" />
                    </span>
                </div>
                <button
                    class="mt-4 flex items-center gap-1.5 hover:gap-2 text-primary-100 font-medium text-sm"
                    @click="addOption"
                >
                    <AddSvg />
                    Add new option
                </button>
            </fieldset>
            <fieldset>
                <label class="block text-sm font-medium text-base-100"
                    >CSS classes
                    <span
                            class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                        >
                            <HelpToolSvg />
                            <ToolTip
                                class="!z-[99999]"
                                :centerMode="true"
                                :bottomMode="true"
                            >
                                Enter CSS class names for this field container. Multiple class names should be separated with spaces.

                            </ToolTip>
                        </span>
                    </label
                >
                <div class="relative">
                    <Input
                        v-model="localField.class"
                        placeholder="Enter CSS class for field"
                        type="text"
                        class="mt-1.5"
                    />
             
                </div>
            </fieldset>
            <fieldset
                v-if="['paragraph'].includes(localField.type)"
                class="flex items-center gap-4"
            >
                <label class="block text-sm w-[100px] font-medium text-base-100"
                    >Font Size</label
                >

                <div class="flex-1 flex gap-4 items-center">
                    <Slider
                        v-model="localField.fontSize"
                        :tooltips="false"
                        :name="localField.name"
                        :min="10"
                        :max="100"
                        :step="1"
                    ></Slider>

                    <div class="relative">
                        <Input
                            v-inputResize
                            type="number"
                            class="inline-block text-center !appearance-none min-w-[52px] !py-2 !h-auto !px-1 text-xs sliderInput"
                            v-model="localField.fontSize"
                            :max="100"
                        />
                    </div>
                </div>
            </fieldset>
            <fieldset
                v-if="['paragraph'].includes(localField.type)"
                class="flex items-center justify-between gap-4"
            >
                <label class="block text-sm w-[100px] font-medium text-base-100"
                    >Text Color</label
                >

                <div class="relative">
                    <span
                        :style="`background-color: ${localField.textColor}`"
                        class="w-[26px] h-[26px] rounded-full inline-flex selected-color cursor-pointer border border-base-30"
                        @click="showColorPicker = !showColorPicker"
                    >
                    </span>
                    <div
                        v-if="showColorPicker"
                        class="color-picker--wrapper right-full left-auto top-[calc(100%_+_10px)]"
                    >
                        <ColorPicker
                            :color="localField.textColor"
                            :colors-default="defaultColors"
                            :sucker-area="[]"
                            :sucker-canvas="null"
                            :sucker-hide="showColorPicker == true"
                            theme="light"
                            @open-sucker="showColorPicker = true"
                            @change-color="changeColor"
                        />
                        <button @click="showColorPicker = !showColorPicker">
                            Close
                        </button>
                    </div>
                </div>
            </fieldset>
            <fieldset
                class="flex items-center justify-between gap-4"
                v-if="!['paragraph'].includes(localField.type)"
            >
                <label class="text-sm font-medium text-base-100"
                    >Disable Field
                    <span
                            class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                        >
                            <HelpToolSvg />
                            <ToolTip
                                class="!z-[99999]"
                                :centerMode="true"
                                :bottomMode="true"
                            >
                            Check this option to mark the field disabled. This field will show but the customer won’t be able to fill this field.


                            </ToolTip>
                        </span>
                    </label
                >
                <SwitchToggle v-model="localField.disable" />
            </fieldset>
            <fieldset
                class="flex items-center justify-between gap-4"
                v-if="!['paragraph'].includes(localField.type)"
            >
                <label class="text-sm font-medium text-base-100"
                    >Required
                    <span
                            class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                        >
                            <HelpToolSvg />
                            <ToolTip
                                class="!z-[99999]"
                                :centerMode="true"
                                :bottomMode="true"
                            >
                            Check this option to mark the field required. A form will not submit unless all required fields are provided.

                            </ToolTip>
                        </span>
                    </label
                >
                <SwitchToggle v-model="localField.required" />
            </fieldset>
            <fieldset
                class="flex items-center justify-between gap-4"
                v-if="!localField.isImmutable"
            >
                <label class="text-sm font-medium text-base-100"
                    >Delete</label
                >
                <button
                    class="text-alert-red hover:text-alert-red-dark"
                    @click="emit('delete:field', localField.id)"
                >
                    <DeleteSvg />
                </button>
            </fieldset>
        </div>
    </div>
</template>
