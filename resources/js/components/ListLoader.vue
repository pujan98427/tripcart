<script setup>
import { ContentLoader } from "vue-content-loader";
const props = defineProps({
    single:{
        type:Boolean,
        default:false,
        required:false
    }
});
</script>

<template>
    <ContentLoader
    v-if="!props.single"
        :speed="2"
        height={400}
        viewBox="0 0 400 300"
        backgroundColor="#f5f5f5"
        foregroundColor="#dbdbdb"
    >

    <rect x="70" y="52" rx="6" ry="6" width="483" height="15" />
    <circle cx="30" cy="60" r="15" />
    <rect x="70" y="105" rx="6" ry="6" width="420" height="15" />
    <circle cx="30" cy="113" r="15" />
    <rect x="70" y="158" rx="6" ry="6" width="483" height="15" />
    <circle cx="30" cy="166" r="15" />
    <rect x="70" y="211" rx="6" ry="6" width="444" height="15" />
    <circle cx="30" cy="219" r="15" />
    <rect x="70" y="263" rx="6" ry="6" width="483" height="15" />
    <circle cx="30" cy="271" r="15" />
    </ContentLoader>
    <ContentLoader
    v-else
        :speed="2"
        height={100}
        viewBox="0 0 400 100"
        backgroundColor="#f5f5f5"
        foregroundColor="#dbdbdb"
    >

    <rect x="70" y="52" rx="6" ry="6" width="483" height="15" />
    <circle cx="30" cy="60" r="15" />

    </ContentLoader>
</template>