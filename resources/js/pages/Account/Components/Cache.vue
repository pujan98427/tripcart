<script setup lang="ts">
import { createToaster } from "@/toast";
import Button from "@/components/Button.vue";
import { ref } from "vue";

import { useAccountStore } from "@/store/account.store.ts";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
const store = useAccountStore();
const toast = createToaster();
const loading = ref(false);

async function purgeAndClearCache() {
    try {
        loading.value = true;
        const response = await store.purgeCloudflareCache();
        if (response?.data?.status == "success") {
            toast.success(response?.data?.message);
        } else {
            toast.error(response?.data?.message);
        }
    } catch (error) {
        toast.error(error?.response?.data?.message);
        loading.value = false;
    } finally {
        loading.value = false;
    }
}
</script>

<template>
    <div class=" ">
        <h2 class="text-3xl text-base-90">Cache</h2>
        <p class="text-base-70 text-sm mt-2">
            If your website does not reflect the changes, please clear the cache
            here. It takes 30-60 seconds to clear the cache
        </p>
        <div
            class="border-t border-base-30 my-6 mx-[calc(50%_-_50vw)] w-screen"
        ></div>
        <form class="space-y-6">
            <div class="">
                <Button
                    :disabled="loading"
                    class="inline-flex"
                    @click.prevent="purgeAndClearCache"
                >
                    <spinner-svg1 v-if="loading" class="mr-1 mt-0.5" />Clear
                    Cache
                </Button>
            </div>
        </form>
    </div>
</template>
