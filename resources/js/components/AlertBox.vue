<script setup lang="ts">
import AlertCircleSvg from "@/svgs/AlertCircleSvg.vue";
</script>

<template>
    <div
        class="bg-blue-50 border border-blue-500 px-6 py-4 rounded-2xl mb-6 "
    >
        <div class="space-y-1">
            <p class="text-sm pl-9 relative text-base-100">
                    <span
                        class=" inline-block mr-4 align-text-bottom absolute text-primary-100 left-0 top-0"
                    >
                    <AlertCircleSvg />
                    </span>
                <slot></slot>
            </p>

        </div>
    </div>
</template>
