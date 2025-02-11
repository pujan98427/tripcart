<script setup>
import TrustPilotSvg from '@/svgs/TrustPilotSvg.vue';
const props = defineProps({
    rating: {
        type: Number,
        required: true,
    },
});
</script>
<template>
    <span v-for="i in 5" :key="i" class="whitespace-nowrap text-base-30">
        <span class="inline-block align-middle">
            <TrustPilotSvg />
        </span>
    </span>
    <span
        class="absolute top-0 left-0 overflow-hidden whitespace-nowrap text-[#29B062]"
        :style="{width: `${(props.rating / 5) * 100}%`}"
    >
        <span v-for="i in 5" :key="i" class="inline-block align-middle">
            <TrustPilotSvg />
        </span>
    </span>
</template>