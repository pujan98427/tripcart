<script setup lang="ts">
const props = defineProps({
    progress: {
        type: Number,
        required: true,
    },
});
</script>

<template>
    <div
        class="relative overflow-hidden h-2 bg-base-20 rounded-full outline outline-2 outline-transparent"
        :style="{ '--progress': `${progress}%` }"
    >
        <div
            class="progress-track inline-block h-full rounded-full absolute top-0 bg-primary-100 outline outline-2 outline-transparent transition-[width] duration-500"
            style="width: var(--progress)"
        ></div>
        <progress
            :value="progress"
            max="100"
            aria-label="Progress"
            class="absolute top-0 left-0 w-full h-full opacity-0"
        ></progress>
    </div>
</template>

<style scoped>
.progress-track {
    background-image: linear-gradient(-45deg,rgba(255,255,255,.24) 25%,transparent 25%,transparent 50%,rgba(255,255,255,.24) 50%,rgba(255,255,255,.24) 75%,transparent 75%,transparent);
    background-size: 20px 20px;
    animation: progress 1500ms linear infinite;
}

@keyframes progress {
    0% {
        background-position: 40px 0;
    }
    100% {
        background-position: 0 0;
    }
}
</style>
