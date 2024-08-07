<script setup lang="ts">
import { createToaster } from "@/toast";
import Button from "@/components/Button.vue";
import { ref } from "vue";

import { useAccountStore } from "@/store/account.store.ts";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
const store = useAccountStore();
const toast = createToaster();
const loading = ref(false);


async function purgeCloudflareCache(){
    try{
        loading.value = true;
        const response = await store.purgeCloudflareCache();
        toast.success(response?.data?.success);
    }catch (error){
        toast.error(error?.response?.data?.message);
        loading.value = false;
    }finally {
        loading.value = false;
    }
}
async function cacheClear(){
    try{
        loading.value = true;
        const response = await store.cacheClear();
        toast.success(response?.data?.success);
    }catch (error){
        toast.error(error?.response?.data?.message);
        loading.value = false;
    }finally {
        loading.value = false;
    }
}
</script>

<template>
    <div class=" ">
        <h2 class="text-3xl text-base-90">Cloudflare Cache</h2>
        <p class="text-base-70 text-sm mt-2">
            If your website does not reflect the changes, please clear the cache here. It takes 30-60 seconds to clear the cache
        </p>
        <div class="border-t border-base-30 my-6 mx-[calc(50%_-_50vw)] w-screen"></div>
        <form class="space-y-6">
            <div class="">
                <Button :disabled="loading" class="inline-flex" @click.prevent="purgeCloudflareCache">
                    <spinner-svg1 v-if="loading" class="mr-1 mt-0.5" />Purge Cache
                </Button>
            </div>
            <div class="">
                <Button :disabled="loading" class="inline-flex" @click.prevent="cacheClear">
                    <spinner-svg1 v-if="loading" class="mr-1 mt-0.5" />Cache Clear
                </Button>
            </div>
        </form>
    </div>
</template>
