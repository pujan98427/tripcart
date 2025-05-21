<script setup lang="ts">
import Input from "@/components/Input.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import CrossSvg from "@/svgs/CrossSvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import { ref, watch } from "vue";

const props = defineProps({
    field: {
        type: Object,
        required: true,
    },
});

const emit = defineEmits(["update:field", "delete:field"]);

const localField = ref({ ...props.field });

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

watch(
    localField,
    (newValue) => {
        emit("update:field", newValue);
    },
    { deep: true },
);
</script>

<template>
    <div>
        <div class="space-y-5">
            <fieldset>
                <label class="block text-sm font-medium text-base-100"
                    >Field Name</label
                >
                <div class="relative" :style="{ pointerEvents: localField.isImmutable ? 'none' : 'auto' }">
                    <Input
                        v-model="localField.name"
                        placeholder="Enter field name"
                        type="text"
                        class="mt-1.5"
                    />
                    <span class="text-xs text-gray-500 mt-1 block">
                        The name of the field in the form. This will be used to identify the field in the form.
                    </span>
                </div>
            </fieldset>
            <fieldset>
                <label class="block text-sm font-medium text-base-100"
                    >Field Label</label
                >
                <Input
                    v-model="localField.label"
                    placeholder="Enter field label"
                    type="text"
                    class="mt-1.5"
                />
            </fieldset>
            
            <fieldset v-if="!['checkbox', 'radio','date'].includes(localField.type)">
                <label class="block text-sm font-medium text-base-100"
                    >Field Placeholder</label
                >
                <Input
                    v-model="localField.placeholder"
                    placeholder="Enter placeholder text"
                    type="text"
                    class="mt-1.5"
                />
            </fieldset>

            <fieldset
                v-if="
                    ['radio', 'checkbox', 'select'].includes(
                        localField.type,
                    )
                "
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
                    >Column Class</label
                >
                <div class="relative">
                    <Input
                        v-model="localField.class"
                        placeholder="Enter CSS class for column"
                        type="text"
                        class="mt-1.5"
                    />
                    <span class="text-xs text-gray-500 mt-1 block">
                        Add unique custom CSS classes to style this column. Classes will be applied to the column container.
                    </span>
                </div>
            </fieldset>

            <fieldset class="flex items-center justify-between gap-4">
                <label class="text-sm font-medium text-base-100"
                    >Enable/Disable Field</label
                >
                <SwitchToggle v-model="localField.disable" />
            </fieldset>
            <fieldset class="flex items-center justify-between gap-4">
                <label class="text-sm font-medium text-base-100"
                    >Is Required</label
                >
                <SwitchToggle v-model="localField.required" />
            </fieldset>
            <fieldset class="flex items-center justify-between gap-4" v-if="!localField.isImmutable">
                <label class="text-sm font-medium text-base-100"
                    >Delete Field</label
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
