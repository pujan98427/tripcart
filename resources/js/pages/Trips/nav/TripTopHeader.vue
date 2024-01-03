<script setup>
import Button from '@/components/Button.vue';
import ButtonOutline from '@/components/ButtonOutline.vue';
import GoBackButtton from '@/pages/Trips/nav/GoBackButton.vue';
import HorizontalDotSvg from '@/svgs/HorizontalDotSvg.vue';
</script>

<template>
    <div
        class="flex items-center justify-between px-8 py-4 sticky top-0 bg-base-20 z-[99999]"
    >
        <GoBackButtton />
        <div class="flex items-center justify-end gap-4">
            <ButtonOutline classes="py-[11px] px-6 ">Draft</ButtonOutline>
            <Button classes="py-[11px] px-6 ">Publish</Button>
            <span class="text-base-50 border-l border-base-30 pl-4">
                <HorizontalDotSvg />
            </span>
        </div>
    </div>
</template>
