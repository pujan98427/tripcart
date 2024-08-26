<script setup lang="ts">
interface PropsInterface {
    style: 'ordered' | 'unordered';
    items: string[];
}

const props = defineProps<PropsInterface>();
</script>

<template>
    <ol v-if="props.style === 'ordered'">
        <li v-for="(item, index) in props.items" :key="index" v-html="item" />
    </ol>
    <ul v-else>
        <li v-for="(item, index) in props.items" :key="index" v-html="item" />
    </ul>
</template>
