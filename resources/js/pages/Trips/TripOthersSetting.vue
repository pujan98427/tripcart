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
                         
                        class="w-full min-h-[100px] border border-base-30 text-sm rounded shadow-1 py-2.5 px-4"
                        placeholder="Enter Description" />

        </div>


        <Button classes="py-[7px] px-6 px-6 mt-8">
            Save & Continue
        </Button>
    </div>
</template>