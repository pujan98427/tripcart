<script setup>
const props = defineProps({
    modelValue: {
        type: [String, Object],
    },
    name: {
        type: String,
        required: false,
    },
    class: {
        type: String,
        required: false,
    },
    value: {
        type: String,
        required: false,
        default: "yes",
    },
});
const emit = defineEmits(["update:modelValue"]);

function emitValue() {
    emit("update:modelValue", props.value);
}

const elementId = Math.random().toString(36).slice(2);
</script>

<template>
    <span class="radio-hidden-toggle inline-block w-full">
        <input
            type="radio"
            :name="props.name"
            :id="elementId"
            :value="props.modelValue"
            class="sr-only peer"
            @click="emitValue"
            :checked="props.value === props.modelValue"
        />
        <label
            :for="elementId"
            class="inline-block w-full py-2 px-3 rounded text-base-50 cursor-pointer text-base-200 text-sm font-semibold bg-white border border-base-30 peer-checked:text-primary-100 shadow-1 hover:border-primary-100 hover:text-primary-100"
            :class="props.class"
        >
            <slot></slot>
        </label>
    </span>
</template>
