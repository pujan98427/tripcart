<script setup>
const props = defineProps({
    placeholder: {
        type: String,
        required: false,
    },
    type: {
        type: String,
        required: false,
        default: "text",
    },
    modelValue: {
        required: true,
    },
});
defineEmits(["update:modelValue"]);
</script>

<template>
    <input
        class="rounded-lg py-2.5 px-4 shadow-1 h-11 border border-dark w-full text-sm text-base-100 placeholder-base-100"
        :type="props.type"
        :placeholder="props.placeholder"
        v-bind="$attrs"
        :value="props.modelValue"
        @input="$emit('update:modelValue', $event.target.value)"
    />
</template>