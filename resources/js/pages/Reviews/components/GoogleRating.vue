
<script setup>
import StarSvg from '@/svgs/StarSvg.vue';

const props = defineProps({
    rating: {
        type: Number,
        required: true,
    },
});
</script>
<template>
    <span class="whitespace-nowrap text-base-30 -space-x-[4px]">
        <span v-for="i in 5" :key="i" class="inline-block align-middle">
            <StarSvg />
        </span>
    </span>
    <span
        class="absolute top-0 left-0 -space-x-[4px] overflow-hidden whitespace-nowrap text-[#FEC84B]"
            :style="{
                width: `${(props.rating / 5) * 100}%`
            }"
    >
        <span
            v-for="i in 5"
            :key="i"
            class="inline-block align-middle"
        >
            <StarSvg />
        </span>
    </span>
</template>
