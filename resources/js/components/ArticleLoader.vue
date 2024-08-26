<script setup>
import { ContentLoader } from "vue-content-loader";
const props = defineProps({
    editor: {
        type: Boolean,
        default: false,
        required: false,
    },
});
</script>

<template>
    <ContentLoader
        v-if="!props.editor"
        :speed="2"
        height="{400}"
        viewBox="0 0 400 300"
        backgroundColor="#f5f5f5"
        foregroundColor="#dbdbdb"
    >
        <rect x="0" y="13" rx="4" ry="4" width="400" height="9" />
        <rect x="0" y="29" rx="4" ry="4" width="100" height="8" />
        <rect x="0" y="50" rx="4" ry="4" width="400" height="10" />
        <rect x="0" y="65" rx="4" ry="4" width="400" height="10" />
        <rect x="0" y="79" rx="4" ry="4" width="100" height="10" />
        <rect x="0" y="99" rx="5" ry="5" width="400" height="200" />
    </ContentLoader>
    <ContentLoader
        v-else
        :speed="2"
        height="{400}"
        viewBox="0 0 400 100"
        backgroundColor="#f5f5f5"
        foregroundColor="#dbdbdb"
    >
        <rect x="0" y="0" rx="4" ry="4" width="400" height="10" />
        <rect x="0" y="15" rx="4" ry="4" width="400" height="10" />
        <rect x="0" y="29" rx="4" ry="4" width="100" height="10" />
        <rect x="0" y="49" rx="5" ry="5" width="400" height="200" />
    </ContentLoader>
</template>
