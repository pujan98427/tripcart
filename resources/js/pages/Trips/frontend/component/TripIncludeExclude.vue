<script setup >
import Accordion from '@/components/Accordion.vue'
import SwitchToggle from '@/components/SwitchToggle.vue';
import CheckedCircleSvg from '@/svgs/CheckedCircleSvg.vue';
import CancelCircleSvg from '@/svgs/CheckedCircleSvg.vue';
</script>
<template>
    <div class="space-y-8">
        <div class="">
            <h2 class="text-5xl ">The Cost Includes</h2>
            <ul class="list-none mt-8">
                <li class="border-base-20 border-t py-2.5 lg:py-4  flex items-start gap-3" v-for="items in 10">
                    <span class="text-[#58C27D]">
                        <CheckedCircleSvg />
                    </span> Pick-up or Drop-off service from and to Airport(in our own vehicle)
                </li>
            </ul>
        </div>
        <div class="">
            <h2 class="text-4xl ">The Cost Excludes</h2>
            <ul class="list-none mt-8">
                <li class="border-base-20 border-y py-2.5 lg:py-4   flex items-start gap-3" v-for="items in 10">
                    <span class="text-[#E84B4B]">
                        <CancelCircleSvg />
                    </span> Your travel and medical insurance
                </li>
            </ul>
        </div>
    </div>
</template>

