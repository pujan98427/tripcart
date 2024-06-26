<script setup lang="ts">
import { useGalleryStore } from "@/store/gallery.store.ts";
import { onMounted, ref, watch } from "vue";
import { useAuthStore } from "@/store/useAuthStore.ts";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import { useAccountStore } from "@/store/account.store.ts";
import { useRoute,useRouter } from 'vue-router';

const authStore = useAuthStore();
const galleryStore = useGalleryStore();
const accountStore = useAccountStore();
const route = useRoute();
const router = useRouter();
const loading = ref(false);

async function init() {
    loading.value = true;
    await authStore.fetchUser();
    loading.value = false;
    if (authStore.isAuthenticated) {
        await galleryStore.dispatchGetGalleryImages();
        accountStore.dispatchGetAgencyProfile();
        if(!authStore.user?.trial_remaining_days && !authStore.user?.is_subscribed){
            router.push({
                name: 'plans'
            });
        }
    } 
}

onMounted(() => {
    init();
});

watch(() => route.name, (name) => {
    if(!authStore.user?.trial_remaining_days && !authStore.user?.is_subscribed && name !== 'plans'){
        router.push({
            name: 'plans'
        });
    }
});
</script>

<template>
    <router-view v-slot="{ Component }">
        <transition>
            <component v-if="!loading" :is="Component" />
            <div class="flex items-center justify-center min-h-screen" v-else><spinner-svg1/></div>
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
