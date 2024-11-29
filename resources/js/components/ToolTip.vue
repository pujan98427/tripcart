<script setup lang="ts">
const props = defineProps({
    centerMode:  {
        type:Boolean,
        default:false,
    },
    rightMode: {
        type:Boolean,
        default:false,
    },
    bottomMode: {
        type:Boolean,
        default:false,
    }
});

</script>

<template>
    <span
        class="  invisible z-[9999] absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px]   w-max max-w-[300px] shadow-9 p-5  text-white bg-base-90 text-base-100 text-[14px] font-normal  rounded-lg  block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
        :class="[props.centerMode ? 'left-[50%] translate-x-[-50%]': props.rightMode ? '-right-[28px]' : '-left-[28px]', props.bottomMode ? 'top-[calc(100%_+_20px)]' : 'bottom-[calc(100%_+_20px)]']"
        >
        <span
            class="border-[12px]  inline-block drop-shadow-1 absolute  border-transparent  "
            :class="[props.centerMode ? 'left-[50%] translate-x-[-50%]' : props.rightMode ? 'right-[10%]':'left-[10%]', props.bottomMode ? '-top-6 border-b-base-90' : 'border-t-base-90 -bottom-6']"
            ></span><span>
            <slot></slot>
        </span></span>
</template>
