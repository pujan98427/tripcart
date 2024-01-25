<script setup lang="ts">
import Button from '@/components/Button.vue';
import HorizontalDotSvg from '@/svgs/HorizontalDotSvg.vue';
import ButtonOutline from '@/components/ButtonOutline.vue';

const emits = defineEmits<{
    (event: 'saved', menu: string);
}>();

function saveOthers(): void {
    emits('saved', 'CycleComplete');
}
</script>
<template>
    <div>

        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl text-base-90   ">Others</h2>
            <div class="flex items-center justify-end gap-4 ">
                    <ButtonOutline classes="py-[6px] px-6 " >Draft</ButtonOutline>
                    <Button classes="py-[6px] px-6 " >Publish</Button>
                    <span class="text-base-50  border-l border-base-30 pl-4">
                        <HorizontalDotSvg />
                    </span>
                </div> 
        </div>
        <div class="  ">
        
                <textarea
                         
                        class="w-full min-h-[100px] border border-base-30 text-sm rounded shadow-1 py-2.5 px-4"
                        placeholder="Enter Description" />

        </div>


        <Button classes="py-[7px] px-6 px-6 mt-8">
            Save & Continue
        </Button>
    </div>
</template>