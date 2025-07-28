<script setup lang="ts">
interface PropsInterface {
    html: string;
}

const props = defineProps<PropsInterface>();
</script>

<template>
    <div class="editorjs-raw" v-html="props.html" />
</template>

<style scoped>
.editorjs-raw {
    margin-bottom: 1rem;
}
</style> 