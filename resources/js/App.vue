<script setup lang="ts">
import { useGalleryStore } from "@/store/gallery.store.ts";
import { onMounted } from "vue";

const galleryStore = useGalleryStore();
function init() {
    galleryStore.dispatchGetGalleryImages();
}

onMounted(() => {
    init();
});
</script>

<template>
    <transition name="fade" mode="out-in">
        <router-view />
    </transition>
</template>
<style lang="scss" scoped>
.fade-enter-active,
.face-leave-active {
    transition: opacity 0.5s ease;
}
.fade-enter-from,
.fade-leave-to {
    @apply opacity-0;
}
</style>
