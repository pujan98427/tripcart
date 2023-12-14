<script setup>
import { computed } from "@vue/reactivity";
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
</script>

<template>
     <button
            type="button"
            class="font-semibold backToPageButton text-base-100 flex items-center hover:text-primary-500 "
            @click="$emit('back')"
        >
            <span
                class="inline-block transition-all ease-in-out py-1 pr-4 mr-4 text-inherit border-r justify-center"
            >
                <ArrowLeftSvg />
            </span>
            About You
        </button>
</template>