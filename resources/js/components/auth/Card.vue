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
            class="login-area__wrapper  max-w-[610px] w-full bg-white  p-10  my-10 mx-4 "
        >
        <SiteBranding class="mb-8"/>
            <h2 class="" v-if="props.title">
                {{ props.title }}
            </h2>
            <span class="text-[#9A9FA5] mt-3" for="">{{props.subTitle}}</span>
            <slot></slot>
        </div>
    
</template>