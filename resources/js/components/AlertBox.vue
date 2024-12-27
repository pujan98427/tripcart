<script setup lang="ts">
import AlertCircleSvg from "@/svgs/AlertCircleSvg.vue";
import CrossSvg from "@/svgs/CrossSvg.vue";
import Button from "@/components/Button.vue";
const props = defineProps({
    crossButton: {
        type: Boolean,
        default:false,
        required: false,
    },
    notice: {
        type: Boolean,
        default:false,
        required: false,
    },
    actionButton: {
        type: Boolean,
        default:false,
        required: false,
    },
    actionButtonHref: {
        type: String,
        default:"",
        required: false,
    },
    actionButtonLabel: {
        type: String,
        default:"",
        required: false,
    },
    isButtonLink:{
        type: Boolean,
        default:false,
        required: false,
    }

});
const emits = defineEmits(["closeModal"]);

const closeDialog = () => {
    return emits("closeModal");
};

</script>

<template>
    <div
        class=" relative border border-l-4   px-6 py-4 rounded  "
        :class="props.notice ? ' border-[#00ADF1] bg-[#00ADF1]/5' : 'border-primary-100 bg-primary-100/5'"
    >
        <div class="">
                <strong class="text-lg font-semibold">  <slot name="title"></slot></strong>
                <span
                    v-if="props.crossButton" class="w-5 h-5 flex absolute top-3 right-4 cursor-pointer hover:text-alert-red"
                    @click.prevent="closeDialog"
                ><CrossSvg /></span>

            <p class="text-sm  relative text-base-80 leading-[1.75]">
                <slot></slot>
            </p>

            <p
            class="absolute right-[3px] opacity-50 bottom-[3px]"
            :class="props.notice ?'text-[#00ADF1]':'text-[#2A85FF]'">
                <svg width="20" height="21" viewBox="0 0 20 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path opacity="0.24" d="M20 0L20 21H0L20 0Z" fill="currentcolor"/>
                </svg>
            </p>

            <Button v-if="props.actionButton" :link="props.isButtonLink" :href="props.actionButtonHref" class="mt-4 inline-block" >{{props.actionButtonLabel}}</Button>

        </div>
    </div>
</template>
