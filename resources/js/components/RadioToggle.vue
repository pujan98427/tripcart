<script setup>
const props = defineProps({
    modelValue: {
        type: [String, Object],
    },
    name: {
        type: String,
        required: false,
    },
    px_6: {
        type: Boolean,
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
    <span class="inline-flex items-center">
        <input
            type="radio"
            :name="props.name"
            :id="elementId"
            :value="props.modelValue"
            class="h-5 w-5 cursor-pointer align-middle accent-primary-100 radioUI focus:outline-none focus:ring-2 focus:ring-primary-100 focus:ring-offset-2"
            @click="emitValue"
            :checked="props.value === props.modelValue"
        />
        <label
            :for="elementId"
            class="inline-block cursor-pointer text-sm ml-2 font-medium text-base-100"
            :class="px_6? 'px-6':'px-3'"
            >
            <slot></slot>
        </label>
    </span>
</template>

    