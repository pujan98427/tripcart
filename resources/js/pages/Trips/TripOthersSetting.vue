<script setup lang="ts">
import Button from '@/components/Button.vue';

const emits = defineEmits<{
    (event: 'saved', menu: string);
}>();

function saveOthers(): void {
    emits('saved', 'CycleComplete');
}
</script>
<template>
 
        <div>

            <div class=" ">
                <h2 class="text-xl text-base-90   mb-4">Others

                </h2>
               
            </div>
            <div class="  ">
                
                <textarea
                                class="min-h-[200px] small-scroll text-sm  py-3 border-t border-b text-base-100 border-base-30 w-full openInput px-3.5 inline-block"
                               placeholder="Enter description"
                            />

            </div>
         
            <Button classes="py-[7px] px-6 px-6 mt-8">
                Save & Continue
            </Button>
        </div>

   
</template>