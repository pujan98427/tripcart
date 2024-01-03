<script setup >
import Button from '@/components/Button.vue';
import ButtonOutlinePrimary from '@/components/ButtonOutlinePrimary.vue';
import CheckCicleBrokenSvg from '@/svgs/CheckCicleBrokenSvg.vue';


</script>
<template>
    <div class=" rounded-[32px] px-6 py-8 border border-base-20 shadow-6  sticky top-3">
        <span class="text-xl font-semibold mb-1">Starting from <del class="text-base-40">US$3000</del></span>
        <strong class="text-5xl block">US$ 2,700</strong>
        <ul class="list-none mt-6 space-y-2">
            <li class="   flex items-start gap-3 text-sm font-medium" v-for="items in 4">
                <span class="text-[#58C27D]">
                    <CheckCicleBrokenSvg />
                </span>Best Price Guaranteed
            </li>
        </ul>
        <Button class="rounded-lg py-3 w-full px-4 mt-6 lg:uppercase capitalize  ">Choose your date</Button>
        <ButtonOutlinePrimary class="rounded-lg py-3 w-full px-4 mt-4 lg:uppercase capitalize ">Inquire Now</ButtonOutlinePrimary>
       

    </div>
</template>

