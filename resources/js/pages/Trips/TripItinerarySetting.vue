<script setup>
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import Input from '@/components/Input.vue';
import Button from "@/components/Button.vue";
import ButtonOutline from "@/components/ButtonOutline.vue";
import CheckBox from "@/components/CheckBox.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
</script>
<template>
    <div class="">
        <div class="bg-white rounded-tl-2xl mt-2 rounded-bl-2xl p-8">

            <div class=" ">
                <h2 class="text-xl text-base-90   mb-4">Itinerary
                </h2>
                <div class="border-b border-base-20 mb-4"></div>
            </div>
            <div class="flex items-start">
                <!-- field  -->
                <div class="flex flex-col  tablet-md:flex-row gap-4 max-w-[181px]  ">

                    <div class=" inline-flex items-center gap-1.5 ">
                        <label for="email_address" class="text-sm font-semibold text-base-500">Day</label>
                        <span class="inline-block text-base-50">
                            <HelpToolSvg />
                        </span>
                    </div>
                    <div class="flex items-center gap-1.5">

                        <div class="border-b border-base-20 pb-4"></div>
                        <Input type="text" class="max-w-[100px] " value="2 " />

                    </div>
                </div>
                <div class="flex-1 tablet-md:border-l border-base-20 pl-4 ml-4">
                    <h3 class="text-base text-base-40 font-medium  p-2" contenteditable="">Untitled
                    </h3>
                    <div class="  mb-6 border-t border-base-20 mt-4 "></div>
                    <!-- field -->
                    <Input type="text" class="w-full min-h-[253px]" />
                    <div class="  my-6 border-t border-base-20  "></div>
                    <div class="space-y-6">
                        <!-- field -->
                        <div class="flex flex-col  tablet-md:flex-row gap-4">
                            <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                                <label for="email_address" class="text-sm font-semibold text-base-500"> Accomodation</label>
                                <span class="inline-block text-base-50">
                                    <HelpToolSvg />
                                </span>
                            </div>
                            <div class="flex items-center gap-1.5 flex-1">
                                <Input type="text" placeholder="Write you text..." class="w-full" />
                            </div>
                        </div>
                        <!-- field -->
                        <div class="flex flex-col  tablet-md:flex-row gap-4">
                            <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                                <label for="email_address" class="text-sm font-semibold text-base-500"> Meals</label>
                                <span class="inline-block text-base-50">
                                    <HelpToolSvg />
                                </span>
                            </div>
                            <div class="flex items-center gap-1.5 flex-1">
                                <fieldset>
                                    <div class="space-y-5">
                                        <div class="flex gap-8 items-center">
                                            <CheckBox label="Breakfast" />
                                            <CheckBox label="Breakfast" />
                                            <CheckBox label="Breakfast" />
                                            <Button classes="px-6">select all</Button>
                                        </div>
                                    </div>
                                </fieldset>
                            </div>
                        </div>
                        <!-- field -->
                        <div class="">
                            <div class="flex flex-col  tablet-md:flex-row gap-4">
                                <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                                    <label for="email_address" class="text-sm font-semibold text-base-500"> Add
                                        Gallery</label>
                                    <span class="inline-block text-base-50">
                                        <HelpToolSvg />
                                    </span>
                                </div>
                                <div class="flex items-center gap-1.5 flex-1">
                                    <SwitchToggle />
                                </div>
                            </div>
                            <p class="mt-4 text-sm text-base-70">Enable this if you want to add photos. Explore our dynamic
                                gallery feature!</p>
                        </div>

                    </div>
                    <!-- field -->
                </div>

            </div>

            <div class="border-b border-base-20 my-6"></div>
            <ButtonOutline classes="py-[11px] gap-2 inline-flex  px-6 mt-8 text-sm">
                <span class="inline-flex">
                    <AddSvg />
                </span>
                Add Itinerary
            </ButtonOutline>


        </div>
        <Button classes="py-[11px] px-6 mt-8">
            Save & Continue
        </Button>
    </div>
</template>