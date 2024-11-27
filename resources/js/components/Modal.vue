<script setup lang="ts">
import CrossSvg from "@/svgs/CrossSvg.vue";
const props = defineProps({
    title: {
        type: String,
        required: false,
    },
    maxWidth: {
        type: String,
        default:"",
        required: false,
    },
    maxHeight: {
        type: String,
        default:"",
        required: false,
    },
    parentMaxHeight: {
        type: String,
        default:"",
        required: false,
    },
    fullHeight: {
        type: Boolean,
        default:false,
        required: false,
    },
    overflowTrue: {
        type: String,
        default:"",
        required: false,
    },
    sticky: {
        type: String,
        default:"",
        required: false,
    },
    smallPadding: {
        type: Boolean,
        default:false,
        required: false,
    },
    persistent:{
        type: Boolean,
        default:false,
        required: false,
    }

});
const emits = defineEmits(["closeModal"]);

const closeDialog = () => {
    return emits("closeModal");
};
const closeDialogOverly = () => {
    if(props.persistent){
        return;
    }
    return emits("closeModal");
};
</script>

<template>
    <div class="fixed z-[99999] top-0 left-0 bottom-0 right-0 ">
        <div class="flex justify-center relative z-1 items-center h-full w-full p-4">
            <div class="overlay absolute z-0 top-0 left-0 right-0 bottom-0 bg-base-100 opacity-30 transition-all duration-300 ease-in-out"
                @click.prevent="closeDialogOverly"></div>
            <div class=" w-full small-scroll"
            :class="[props.maxWidth == '' ? 'max-w-[824px]' : props.maxWidth, props.overflowTrue=='' ? 'overflow-y-auto' : props.maxWidth, props.parentMaxHeight=='' ? 'max-h-[calc(100vh_-_30px)] ': props.parentMaxHeight, props.fullHeight==true ? 'h-full':'']">
                <div class="bg-white relative rounded-2xl  "
                    :class="[props.maxHeight=='' ? 'min-h-[440px]' : props.maxHeight, props.smallPadding ? 'px-8 py-4':'p-8']"
                    >
                    <div class="flex items-center  " :class="[props.sticky ? 'sticky top-0 py-[10px] -mt-[10px] z-30  bg-white':'', props.title=='' ? 'justify-end': 'justify-between']">
                        <h3 class="text-xl" v-if="props.title">
                            {{ props.title }}
                        </h3>
                        <button class="text-alert-red hover:opacity-70 " @click.prevent="closeDialog"
                            >
                            <CrossSvg />
                        </button>

                    </div>
                    
                    <slot></slot>
                </div>
            </div>
        </div>
    </div>
</template>
