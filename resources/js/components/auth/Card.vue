<script setup>
import SiteBranding from "@/components/SiteBranding.vue";
const props = defineProps({
    title: {
        type: String,
        required: false,
    },
    subTitle:{
        type:String,
        required:false,
    }
});
</script>

<template>
   
        <div
            class="login-area__wrapper  max-w-[610px] w-full bg-white  p-10 rounded-lg  my-10 mx-4 "
        >
        <SiteBranding class="mb-8"/>
            <h2 class="font-medium "  v-if="props.title">
                {{ props.title }}
            </h2>
            <span class="text-base-50 inline-block mt-3 leading-[1.21]" for="">{{props.subTitle}}</span>
            <slot></slot>
        </div>
    
</template>