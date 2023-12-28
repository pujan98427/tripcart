<script setup lang="ts">
interface PropsInterface {
    text: string;
}

const props = defineProps<PropsInterface>();
</script>

<template>
    <p v-html="props.text" />
</template>
