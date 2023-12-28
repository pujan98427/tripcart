<script setup lang="ts">
interface PropsInterface {
    text: string;
    level: number;
}

const props = defineProps<PropsInterface>();
</script>

<template>
    <component :is="`h${props.level}`" v-html="props.text" />
</template>
