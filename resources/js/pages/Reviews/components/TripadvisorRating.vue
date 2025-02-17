
<script setup>
const props = defineProps({
    rating: {
        type: Number,
        required: true,
    },
});
</script>
<template>
    <span
        class="whitespace-nowrap space-x-[2px]"
    >
        <span
            v-for="i in 5"
            :key="i"
            class="inline-block rounded-full align-middle h-[16px] w-[16px] bg-base-30"
        ></span>
    </span>
    <span
        class="absolute top-0 left-0 space-x-[2px] overflow-hidden whitespace-nowrap text-[#00AA6C]"
        :style="{
            width: `${(props.rating / 5) * 100}%`
        }"
    >
        <span
            v-for="i in 5"
            :key="i"
            class="inline-block rounded-full align-middle h-[16px] bg-[#00AA6C] w-[16px]"
        ></span>
    </span>
</template>