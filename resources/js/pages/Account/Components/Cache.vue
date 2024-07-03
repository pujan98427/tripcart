<script setup lang="ts">
import { createToaster } from "@/toast";
import Button from '@/components/Button.vue';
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
</script>

<template>
    <div class=" ">
        <h2 class="text-3xl text-base-90">Clean Up</h2>
        <div class="border-t border-base-30 my-6 mx-[calc(50%_-_50vw)] w-screen"></div>
        <form class="space-y-6">
            <div class="flex flex-col md:items-center md:flex-row gap-4">
                <div class="basis-[248px]">
                    <label for="trip" class="text-sm font-semibold text-base-100">Cloudflare Cache</label>
                </div>
                <div class="flex-1">
                    <Button :disabled="loading" class="inline-flex" @click.prevent="purgeCloudflareCache">
                        <spinner-svg1 v-if="loading" class="mr-1 mt-0.5" />Purge
                    </Button>
                </div>
            </div>
        </form>
    </div>
</template>
