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
    <div class="">
        <div class="bg-white rounded-tl-2xl rounded-bl-2xl mt-2  p-8">

            <div class=" ">
                <h2 class="text-xl text-base-90   mb-4">Price & Discount

                </h2>
                <div class="border-b border-base-20 mb-4"></div>
            </div>
            <div class="border border-base-30 rounded-lg p-6 min-h-[230px] ">
                <Editor class="" />

            </div>
            <div class="border-b border-base-20 mt-6"></div>
            <Button classes="py-[7px] px-6 px-6 mt-8">
                Save & Continue
            </Button>
        </div>

    </div>
</template>