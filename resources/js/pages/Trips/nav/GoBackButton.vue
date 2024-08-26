<script setup>

import ArrowLeft from "@/svgs/ArrowLeft.vue";

</script>

<template>
    <div class="">
        <button
            type="button"
            class="font-semibold backToPageButton cursor-pointer text-base-80 text-sm flex items-center hover:text-primary-100 group"
            @click="$emit('back')"
        >
            <span
                class="inline-flex items-center justify-center   transition-all ease-in-out   mr-3 text-base-50   group-hover:text-primary-100 "
            >
                <ArrowLeft />
            </span>
            <slot></slot>
        </button>
    </div>
</template>
