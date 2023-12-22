<script setup>

import ArrowLeft from '@/svgs/ArrowLeft.vue';

</script>

<template>
    <div class="">
        <button
            type="button"
            class="font-semibold backToPageButton cursor-pointer text-base-500 flex items-center hover:text-primary-100 "
            @click="$emit('back')"
        >
            <span
                class="inline-flex items-center justify-center w-8 h-8 rounded-full shadow-5 bg-white transition-all ease-in-out  mr-3 text-base-200  "
            >
                <ArrowLeft />
            </span>
            Go Back
        </button>
    </div>
</template>
