<script setup lang="ts">

</script>

<template>
    <span
        class="invisible z-10 absolute -left-[28px] -translate-y-[30px] w-max max-w-[300px] shadow-9 p-5 hoveringElement text-white bg-base-90 text-base-500 text-sm font-normal bottom-[calc(100%_+_20px)] rounded-lg transition-all duration-300 block">
        <span
            class="border-[12px] -bottom-6 inline-block drop-shadow-1 absolute left-[10%] border-transparent border-t-base-90 "></span><span>
            <slot></slot>
        </span></span>
</template>
