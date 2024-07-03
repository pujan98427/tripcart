<script setup lang="ts">
import { useGalleryStore } from "@/store/gallery.store.ts";
import { onMounted, ref, watch } from "vue";
import { useAuthStore } from "@/store/useAuthStore.ts";
import { useAccountStore } from "@/store/account.store.ts";
import Preloader from "@/components/Preloader.vue";

const authStore = useAuthStore();
const galleryStore = useGalleryStore();
const accountStore = useAccountStore();
const loading = ref(false);

async function init() {
    loading.value = true;
    await authStore.fetchUser();
    loading.value = false;
    if (authStore.isAuthenticated) {
        await galleryStore.dispatchGetGalleryImages();
        await accountStore.dispatchGetAgencyProfile();
    }
}

onMounted(() => {
    init();
});

</script>

<template>
    <router-view v-slot="{ Component }">
        <transition name="fade">
            <component v-if="!loading" :is="Component" />
            <Preloader v-else/>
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
