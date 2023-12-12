<script setup>
const props = defineProps({
    text: {
        type: String,
        required: false,
    },
    separator: {
        type: Boolean,
        required: false,
        default: false,
    },
});
</script>

<template>
    <span
        v-if="props.separator"
        class="separator block border-t border-light my-6 mx-4"
    ></span>
    <div
        v-else
        class="coach-OR-divider w-[40%] mx-auto my-3 text-base-100 text-center"
    >
        <span class="px-[25px]" v-if="props.text">{{ props.text }}</span>
    </div>
</template>
