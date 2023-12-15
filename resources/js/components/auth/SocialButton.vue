<script setup lang="ts">
interface PropsInterface {
    label?: string;
}

const props = defineProps<PropsInterface>();

defineEmits(['clicked']);
</script>

<template>
    <button
        type="button"
        class="inline-flex max-[767px]:text-sm items-center justify-center text-base-100 rounded-lg shadow-1 py-2.5 font-semibold px-4 border border-dark w-full hover:border-primary-400 hover:text-primary-100 hover:border-primary-100 cursor-pointer"
        @click="$emit('clicked')"
    >
        <slot></slot>
        <span class="pl-3" v-if="props.label">{{ props.label }}</span>
    </button>
</template>
