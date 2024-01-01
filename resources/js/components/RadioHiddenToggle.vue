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
    <span class="inline-block">
        <input
            type="radio"
            :name="props.name"
            :id="elementId"
            :value="props.modelValue"
            class="hidden peer"
            @click="emitValue"
            :checked="props.value === props.modelValue"
        />
        <label
            :for="elementId"
            class="inline-block py-2  rounded-md text-base-50 cursor-pointer text-base-200 text-sm font-semibold peer-checked:border-primary-100 peer-checked:text-primary-500 bg-white border border-base-30 peer-checked:text-primary-100 hover:text-primary-500 shadow-1 hover:border-primary-100 hover:text-primary-100 transition-all duration-300 ease-in-out"
            :class="px_6? 'px-6':'px-3'"
            >
            <slot></slot>
        </label>
    </span>
</template>
