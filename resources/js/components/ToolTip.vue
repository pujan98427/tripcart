<script setup lang="ts">
const props = defineProps({
    centerMode:  {
        type:Boolean,
        default:false,
    },
    rightMode: {
        type:Boolean,
        default:false,
    }
});

</script>

<template>
    <span
        class="  invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px]   w-max max-w-[300px] shadow-9 p-5  text-white bg-base-90 text-base-100 text-sm font-normal bottom-[calc(100%_+_20px)] rounded-lg  block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
        :class="props.centerMode ? 'left-[50%] translate-x-[-50%]': props.rightMode ? '-right-[28px]' : '-left-[28px]' "
        >
        <span
            class="border-[12px] -bottom-6 inline-block drop-shadow-1 absolute  border-transparent border-t-base-90 "
            :class="props.centerMode ? 'left-[50%] translate-x-[-50%]' : props.rightMode ? 'right-[10%]':'left-[10%]'"
            ></span><span>
            <slot></slot>
        </span></span>
</template>
