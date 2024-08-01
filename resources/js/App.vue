<script setup lang="ts">
import { useGalleryStore } from "@/store/gallery.store";
import { onMounted, ref } from "vue";
import { useAuthStore } from "@/store/useAuthStore";
import { useAccountStore } from "@/store/account.store";
import Preloader from "@/components/Preloader.vue";

const authStore = useAuthStore();
const galleryStore = useGalleryStore();
const accountStore = useAccountStore();
const loading = ref(false);

async function init() {
    loading.value = true;
    const response = await authStore.fetchUser();

    if (response) {
        galleryStore.dispatchGetGalleryImages();
        accountStore.dispatchGetAgencyProfile();
    }
    loading.value = false;
}

onMounted(() => {
    init();
});
</script>

<template>
    <router-view v-if="!loading" />
    <Preloader v-else />
    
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
