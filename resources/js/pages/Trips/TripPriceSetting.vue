<script setup>
import { ref } from 'vue';
import HelpToolSvg from '@/svgs/HelpToolSvg.vue';
import Input from '@/components/Input.vue';
import Button from '@/components/Button.vue';
import RadioToggle from '@/components/RadioToggle.vue';
import SelectField from '@/components/SelectField.vue';
import SwitchToggle from '@/components/SwitchToggle.vue';

const sellingType = ref([
    {
        title: 'Per person',
        slug: 'per_person',
    },
    {
        title: 'Per group',
        slug: 'per_group',
    },
]);
</script>
<template>
    <div class="">
        <div class="bg-white rounded-tl-2xl mt-2 p-8">
            <div class=" ">
                <h2 class="text-xl text-base-90 mb-4">Price & Discount</h2>
                <div class="border-b border-base-20 mb-4"></div>
            </div>
            <div class="space-y-6">
                <!-- field -->
                <RadioToggle class="gap-3"> Adult </RadioToggle>
                <!-- field -->
                <div class="flex flex-col tablet-md:flex-row gap-4">
                    <div class="basis-[165px] inline-flex items-center gap-1.5">
                        <label
                            for="email_address"
                            class="text-sm font-semibold text-base-500"
                        >
                            Selling Price</label
                        >
                        <span class="inline-block text-base-50">
                            <HelpToolSvg />
                        </span>
                    </div>
                    <div class="flex items-center gap-1.5 flex-1">
                        <div class="w-full">
                            <Input
                                type="number"
                                placeholder="Write you text..."
                                class="w-full"
                            />
                        </div>
                        <div class="">
                            <SelectField
                                :lists="sellingType"
                                valueKey="slug"
                                nameKey="title"
                                class="max-w-[10%] min-w-[143px] w-full"
                            />
                        </div>
                    </div>
                </div>
                <!-- field -->
                <div class="flex flex-col tablet-md:flex-row gap-4">
                    <div class="basis-[165px] inline-flex items-center gap-1.5">
                        <label
                            for="email_address"
                            class="text-sm font-semibold text-base-500"
                        >
                            Crossed Price
                        </label>
                        <span class="inline-block text-base-50">
                            <HelpToolSvg />
                        </span>
                    </div>
                    <div class="flex-1">
                        <Input
                            type="number"
                            placeholder="Crossed Price Here.."
                            class="w-full"
                        />
                    </div>
                </div>
                <!-- field -->

                <div class="flex flex-col tablet-md:flex-row gap-4">
                    <div class="basis-[165px] inline-flex items-center gap-1.5">
                        <label
                            for="email_address"
                            class="text-sm font-semibold text-base-500"
                        >
                            Min Pax.</label
                        >
                        <span class="inline-block text-base-50">
                            <HelpToolSvg />
                        </span>
                    </div>
                    <div
                        class="flex items-center gap-4 tablet-md:gap-60 flex-1"
                    >
                        <div class="flex-1">
                            <Input
                                type="number"
                                placeholder="Write you text..."
                                class="w-full"
                            />
                        </div>
                        <div class="inline-flex items-center gap-1.5 flex-1">
                            <div class="flex items-center basis-[164px] w-full">
                                <label
                                    for="email_address"
                                    class="text-sm font-semibold text-base-500"
                                >
                                    Min Pax.</label
                                >
                                <span class="inline-block text-base-50">
                                    <HelpToolSvg />
                                </span>
                            </div>
                            <div class="flex-1">
                                <Input
                                    type="number"
                                    placeholder="Write you text..."
                                    class="w-full"
                                />
                            </div>
                        </div>
                    </div>
                </div>
                <!-- field -->
                <div class="">
                    <div class="flex flex-col tablet-md:flex-row gap-4">
                        <div
                            class="basis-[165px] inline-flex items-center gap-1.5"
                        >
                            <label
                                for="email_address"
                                class="text-sm font-semibold text-base-500"
                            >
                                Group Discount</label
                            >
                            <span class="inline-block text-base-50">
                                <HelpToolSvg />
                            </span>
                        </div>
                        <div class="flex items-center gap-1.5 flex-1">
                            <SwitchToggle />
                        </div>
                    </div>
                    <p class="mt-4 text-sm text-base-70">
                        Check this if you want to enable Group Discount. You can
                        add prices for the different groups.
                    </p>
                </div>
                <div class="max-w-[527px] flex gap-5">
                    <div class="">
                        <div class="inline-flex items-center gap-1.5 mb-1.5">
                            <label
                                for="email_address"
                                class="text-sm font-semibold text-base-500"
                                >Number of Person</label
                            >
                            <span class="inline-block text-base-50">
                                <HelpToolSvg />
                            </span>
                        </div>
                        <div class="space-y-4">
                            <div class="flex items-center">
                                <Input type="number" class="" />
                                <span class="text-black inline-block mx-3">
                                    -
                                </span>
                                <Input type="number" class="" />
                            </div>
                            <div class="flex items-center">
                                <Input type="number" class="" />
                                <span class="text-black inline-block mx-3">
                                    -
                                </span>
                                <Input type="number" class="" />
                            </div>
                            <div class="flex items-center">
                                <Input type="number" class="" />
                                <span class="text-black inline-block mx-3">
                                    -
                                </span>
                                <Input type="number" class="" />
                            </div>
                            <div class="flex items-center">
                                <Input type="number" class="" />
                                <span class="text-black inline-block mx-3">
                                    -
                                </span>
                                <Input type="number" class="" />
                            </div>
                            <div class="flex items-center">
                                <Input type="number" class="" />
                                <span class="text-black inline-block mx-3">
                                    -
                                </span>
                                <Input type="number" class="" />
                            </div>
                        </div>
                    </div>
                    <div class="">
                        <div class="inline-flex items-center gap-1.5 mb-1.5">
                            <label
                                for="email_address"
                                class="text-sm font-semibold text-base-500"
                                >Price/person</label
                            >
                            <span class="inline-block text-base-50">
                                <HelpToolSvg />
                            </span>
                        </div>
                        <div class="space-y-4">
                            <div class="flex items-center">
                                <Input type="number" class="" />
                            </div>
                            <div class="flex items-center">
                                <Input type="number" class="" />
                            </div>
                            <div class="flex items-center">
                                <Input type="number" class="" />
                            </div>
                            <div class="flex items-center">
                                <Input type="number" class="" />
                            </div>
                            <div class="flex items-center">
                                <Input type="number" class="" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="border-b border-base-20 mt-6"></div>
            <Button classes="py-[7px] px-6 mt-8"> Save & Continue </Button>
        </div>
    </div>
</template>
