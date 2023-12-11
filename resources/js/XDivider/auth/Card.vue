<script setup>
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
    <div class="">
        <div
            class="login-area__wrapper pt-[46px] bg-white py-[60px] px-8 md:px-[70px] mt-[46px] mx-4 rounded-2xl"
        >
            <h2 class="text-3xl text-center mb-6" v-if="props.title">
                {{ props.title }}
            </h2>
            <span for="">{{props.subTitle}}</span>
            <slot></slot>
        </div>
    </div>
</template>