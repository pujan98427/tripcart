<script setup lang="ts">
import AlertCircleSvg from "@/svgs/AlertCircleSvg.vue";
</script>

<template>
    <div
        class="bg-blue-50 border border-l-4 relative border-primary-100 px-6 py-4 rounded  "
    >
        <div class="">
            <p class="text-sm  relative text-base-80">
                <slot></slot>
            </p>
            <p class="absolute right-[3px] bottom-[3px]">
                <svg width="20" height="21" viewBox="0 0 20 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path opacity="0.24" d="M20 0L20 21H0L20 0Z" fill="#2A85FF"/>
                </svg>
            </p>

        </div>
    </div>
</template>
