<script setup lang="ts">
const props = defineProps({
    label: {
        type: String,
        required: false,
    },
});
defineEmits(["clicked"]);
</script>

<template>
        <button
            type="button"
            class=""
            @click="$emit('clicked')"
        >
            <slot></slot>
            <span class="pl-3" v-if="props.label">{{ props.label }}</span>
        </button>
</template>
