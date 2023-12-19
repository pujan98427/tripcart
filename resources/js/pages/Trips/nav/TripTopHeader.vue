<script setup>
import ButtonOutline from '@/components/ButtonOutline.vue';
import Button from '@/components/Button.vue';
import HorizontalDotSvg from '@/svgs/HorizontalDotSvg.vue';

</script>

<template>
 <div class="flex items-center justify-end gap-4 px-8 py-4">
    <ButtonOutline classes="py-[11px] px-6 " >Draft</ButtonOutline>
    <Button classes="py-[11px] px-6 " >Publish</Button>
    <span class="text-base-50  border-r border-base-30 pl-4">
        <HorizontalDotSvg />
    </span>
 </div>
</template>
