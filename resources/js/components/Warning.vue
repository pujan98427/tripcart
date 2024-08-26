<script setup >
import WarningSvg from '@/svgs/WarningSvg.vue';

const props = defineProps({
    title: {
        type: String,
        required: false,
    }
  
});
</script>

<template>
    <div class="bg-[#FFF5EB] border border-[#E3B98E] py-3 px-4 rounded-md ">
        <div class="space-y-1  text-center">
            <label class="text-sm font-medium text-[#F79009] pl-9  relative ">
                <span class="inline-block mr-4 align-text-bottom absolute left-0 -top-[3px]">
                    <WarningSvg />
                </span>
                {{props.title}}
            </label>

        </div>
    </div>
</template>
