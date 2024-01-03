<script setup lang="ts">
import Button from '@/components/Button.vue';
import Editor from '@/components/Editor.vue';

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
                <h2 class="text-xl text-base-90   mb-4">Price & Discount

                </h2>
               
            </div>
            <div class="border-t border-b border-base-20  py-6 min-h-[230px] ">
                <Editor class="" />

            </div>
         
            <Button classes="py-[7px] px-6 px-6 mt-8">
                Save & Continue
            </Button>
        </div>

   
</template>