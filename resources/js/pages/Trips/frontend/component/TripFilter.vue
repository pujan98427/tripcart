<script setup >
import { ref } from "vue";
import Button from "@/components/Button.vue";
import Input from "@/components/Input.vue";
import ChevronDownSvg from "@/svgs/ChevronDownSvg.vue";
import Slider from "@vueform/slider";
import "@vueform/slider/themes/default.css";
import CheckBox from "@/components/CheckBox.vue";
import ButtonOutlinePrimary from "@/components/ButtonOutlinePrimary.vue";

const durationRange = ref([20, 70]);
</script>
<template>
    <div class=" rounded-[32px] px-6 py-8 border border-base-20 shadow-6  sticky top-3">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl">
                Sort & Filter
            </h2>
            <button
                class="underline-offset-4 font-normal hover:underline-offset-[6px] underline text-primary-100 hover:text-primary-100/90">Clear
                all</button>

        </div>
        <div class="border-b border-base-30 my-6"></div>
        <div class="">
            <div class="flex items-center justify-between">
                <h3 class="text-lg">Duration</h3>
                <span class="text-base-50">
                    <ChevronDownSvg />
                </span>
            </div>
            <div class="mt-4">

                <Slider id="title-size" v-model="durationRange" :tooltips="false"></Slider>
                <div class=" flex gap-1 items-center justify-between mt-3">
                    <Input
v-model="durationRange[0]"
                        type="number"
                        class="max-w-[56px] max-h-[30px] shadow-8 font-semibold text-xs [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-outer-spin-button]:m-0 [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-inner-spin-button]:m-0 py-1.5 px-1.5" :input-padding="true" />

                    <Input
v-model="durationRange[1]"
                        type="number"
                        class="max-w-[56px] max-h-[30px] shadow-8 font-semibold text-xs py-1.5 px-1.5 [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-outer-spin-button]:m-0 [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-inner-spin-button]:m-0" :input-padding="true" />
                </div>
            </div>


        </div>
        <div class="border-b border-base-30 my-6"></div>
        <div class="">
            <div class="flex items-center justify-between">
                <h3 class="text-lg">Departure Dates</h3>
                <span class="text-base-50">
                    <ChevronDownSvg />
                </span>
            </div>
            <div class="mt-4 space-y-6">
                <div v-for="items in 10" class="flex items-center justify-between">
                    <CheckBox label="December, 2023" />
                    <span class="text-base-50">32</span>
                </div>
            </div>
        </div>
        <div class="border-b border-base-30 my-6"></div>
        <div class="">
            <div class="flex items-center justify-between">
                <h3 class="text-lg">Price</h3>
                <span class="text-base-50">
                    <ChevronDownSvg />
                </span>
            </div>
            <div class="mt-4">

                <Slider id="title-size" v-model="durationRange" :tooltips="false"></Slider>
                <div class=" flex gap-1 items-center justify-between mt-3">
                    <Input
v-model="durationRange[0]"
                        type="number"
                        class="max-w-[56px] max-h-[30px] shadow-8 font-semibold text-xs [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-outer-spin-button]:m-0 [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-inner-spin-button]:m-0 py-1.5 px-1.5" :input-padding="true" />

                    <Input
v-model="durationRange[1]"
                        type="number"
                        class="max-w-[56px] max-h-[30px] shadow-8 font-semibold text-xs py-1.5 px-1.5 [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-outer-spin-button]:m-0 [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-inner-spin-button]:m-0" :input-padding="true" />
                </div>
            </div>


        </div>
        <div class="border-b border-base-30 my-6"></div>
        <div class="">
            <div class="flex items-center justify-between">
                <h3 class="text-lg">Destination</h3>
                <span class="text-base-50">
                    <ChevronDownSvg />
                </span>
            </div>
            <div class="mt-4 space-y-6">
                <div v-for="items in 5" class="flex items-center justify-between">
                    <CheckBox label="Nepal" />
                    <span class="text-base-50">32</span>
                </div>
            </div>
        </div>
        <div class="border-b border-base-30 my-6"></div>
        <div class="">
            <div class="flex items-center justify-between">
                <h3 class="text-lg">Activities</h3>
                <span class="text-base-50">
                    <ChevronDownSvg />
                </span>
            </div>
            <div class="mt-4 space-y-6">
                <div v-for="items in 5" class="flex items-center justify-between">
                    <CheckBox label="Hiking" />
                    <span class="text-base-50">32</span>
                </div>
            </div>
            <ButtonOutlinePrimary class="py-[7px] px-6 w-full mt-6">Show All</ButtonOutlinePrimary>
        </div>
        <div class="border-b border-base-30 my-6"></div>
        <div class="">
            <div class="flex items-center justify-between">
                <h3 class="text-lg">Difficulty Level</h3>
                <span class="text-base-50">
                    <ChevronDownSvg />
                </span>
            </div>
            <div class="mt-4 space-y-6">
                <div v-for="items in 5" class="flex items-center justify-between">
                    <CheckBox label="Medium" />
                    <span class="text-base-50">32</span>
                </div>
            </div>
        </div>
    </div>
</template>

