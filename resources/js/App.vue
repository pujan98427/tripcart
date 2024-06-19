<script setup lang="ts">
import { useGalleryStore } from "@/store/gallery.store.ts";
import { onMounted } from "vue";
import { useAuthStore } from "@/store/useAuthStore.ts";

const authStore = useAuthStore();
const galleryStore = useGalleryStore();

function init() {
    if (authStore.isAuthenticated) {
        galleryStore.dispatchGetGalleryImages();
    }
}

onMounted(() => {
    init();
});
</script>

<template>
    <router-view v-slot="{ Component }">
        <transition>
            <component :is="Component" />
        </transition>
    </router-view>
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
