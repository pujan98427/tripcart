<script setup lang="ts">
import SiteBranding from '@/components/SiteBranding.vue';

interface PropsInterface {
    title?: string;
    subTitle?: string;
}

const props = defineProps<PropsInterface>();
</script>

<template>
    <div
        class="login-area__wrapper max-w-[610px] w-full bg-white py-10 px-6  md:px-10 rounded-lg my-10 mx-4"
    >
        <SiteBranding class="mb-8" main />
        <h2 class="font-medium" v-if="props.title">
            {{ props.title }}
        </h2>
        <span class="text-base-50 inline-block mt-3 leading-[1.21]" for="">{{
            props.subTitle
        }}</span>
        <slot></slot>
    </div>
</template>
