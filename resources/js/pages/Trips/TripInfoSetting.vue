<script setup>
import { ref } from "vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import DragSvg from "@/svgs/DragSvg.vue";
import Input from '@/components/Input.vue';
import Button from "@/components/Button.vue";
import RadioToggle from "@/components/RadioToggle.vue";
import SelectField from '@/components/SelectField.vue';
import SwitchToggle from "@/components/SwitchToggle.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
const duration = ref([]);
duration.value = [

    {
        title: 'Days',
        slug: '2 Days',
    },
    {
        title: 'Hours',
        slug: '2 Days',
    },
    {
        title: 'Month',
        slug: '2 Days',
    },
    {
        title: '5 Days',
        slug: '2 Days',
    }
];
</script>
<template>
    <div class="">
        <div class="bg-white rounded-tl-2xl rounded-bl-2xl mt-2  p-8">

            <div class=" ">
                <h2 class="text-xl text-base-90   mb-4">Trip Info

                </h2>
                <div class="border-b border-base-20 mb-4"></div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-6">
                <!-- field -->
                <div class="flex flex-col  md:flex-row gap-4 w-full ">
                    <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                        <label for="email_address" class="text-sm font-semibold text-base-500"> Trip Duration</label>
                        <span class="inline-block text-base-50">
                            <HelpToolSvg />
                        </span>
                    </div>
                    <div class="flex items-center gap-4 flex-1">
                        <span class="text-base-50">
                            <DragSvg />
                        </span>
                        <Input type="number" placeholder="Write you text..." class="w-full" />
                        <span class="text-base-50 cursor-pointer hover:text-primary-100">
                            <DeleteSvg />
                        </span>
                    </div>
                </div>
                <!-- field -->
                <div class="flex flex-col  md:flex-row gap-4 w-full ">
                    <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                        <label for="email_address" class="text-sm font-semibold text-base-500"> Maximum Altitude</label>
                        <span class="inline-block text-base-50">
                            <HelpToolSvg />
                        </span>
                    </div>
                    <div class="flex items-center gap-4 flex-1">
                        <span class="text-base-50">
                            <DragSvg />
                        </span>
                        <Input type="number" placeholder="Write you text..." class="w-full" />
                        <span class="text-base-50 cursor-pointer hover:text-primary-100">
                            <DeleteSvg />
                        </span>
                    </div>
                </div>
                <!-- field -->
                <div class="flex flex-col  md:flex-row gap-4 w-full ">
                    <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                        <label for="email_address" class="text-sm font-semibold text-base-500"> Grade</label>
                        <span class="inline-block text-base-50">
                            <HelpToolSvg />
                        </span>
                    </div>
                    <div class="flex items-center gap-4 flex-1">
                        <span class="text-base-50">
                            <DragSvg />
                        </span>
                        <Input type="number" placeholder="Write you text..." class="w-full" />
                        <span class="text-base-50 cursor-pointer hover:text-primary-100">
                            <DeleteSvg />
                        </span>
                    </div>
                </div>
                <!-- field -->
                <div class="flex flex-col  md:flex-row gap-4 w-full ">
                    <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                        <label for="email_address" class="text-sm font-semibold text-base-500"> Start/Finish</label>
                        <span class="inline-block text-base-50">
                            <HelpToolSvg />
                        </span>
                    </div>
                    <div class="flex items-center gap-4 flex-1">
                        <span class="text-base-50">
                            <DragSvg />
                        </span>
                        <Input type="number" placeholder="Write you text..." class="w-full" />
                        <span class="text-base-50 cursor-pointer hover:text-primary-100">
                            <DeleteSvg />
                        </span>
                    </div>
                </div>
                <!-- field -->
                <div class="flex flex-col  md:flex-row gap-4 w-full ">
                    <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                        <label for="email_address" class="text-sm font-semibold text-base-500"> Best Season</label>
                        <span class="inline-block text-base-50">
                            <HelpToolSvg />
                        </span>
                    </div>
                    <div class="flex items-center gap-4 flex-1">
                        <span class="text-base-50">
                            <DragSvg />
                        </span>
                        <Input type="number" placeholder="Write you text..." class="w-full" />
                        <span class="text-base-50 cursor-pointer hover:text-primary-100">
                            <DeleteSvg />
                        </span>
                    </div>
                </div>
                <!-- field -->
                <div class="flex flex-col  md:flex-row gap-4 w-full ">
                    <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                        <label for="email_address" class="text-sm font-semibold text-base-500"> Tour Type</label>
                        <span class="inline-block text-base-50">
                            <HelpToolSvg />
                        </span>
                    </div>
                    <div class="flex items-center gap-4 flex-1">
                        <span class="text-base-50">
                            <DragSvg />
                        </span>
                        <Input type="number" placeholder="Write you text..." class="w-full" />
                        <span class="text-base-50 cursor-pointer hover:text-primary-100">
                            <DeleteSvg />
                        </span>
                    </div>
                </div>
                <!-- field -->
                <div class="flex flex-col  md:flex-row gap-4 w-full ">
                    <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                        <label for="email_address" class="text-sm font-semibold text-base-500"> Meals</label>
                        <span class="inline-block text-base-50">
                            <HelpToolSvg />
                        </span>
                    </div>
                    <div class="flex items-center gap-4 flex-1">
                        <span class="text-base-50">
                            <DragSvg />
                        </span>
                        <Input type="number" placeholder="Write you text..." class="w-full" />
                        <span class="text-base-50 cursor-pointer hover:text-primary-100">
                            <DeleteSvg />
                        </span>
                    </div>
                </div>
                <!-- field -->
                <div class="flex flex-col  md:flex-row gap-4 w-full ">
                    <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                        <label for="email_address" class="text-sm font-semibold text-base-500"> Language</label>
                        <span class="inline-block text-base-50">
                            <HelpToolSvg />
                        </span>
                    </div>
                    <div class="flex items-center gap-4 flex-1">
                        <span class="text-base-50">
                            <DragSvg />
                        </span>
                        <Input type="number" placeholder="Write you text..." class="w-full" />
                        <span class="text-base-50 cursor-pointer hover:text-primary-100">
                            <DeleteSvg />
                        </span>
                    </div>
                </div>
                <!-- field -->
                <div class="flex flex-col  md:flex-row gap-4 w-full ">
                    <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                        <label for="email_address" class="text-sm font-semibold text-base-500"> Group Size</label>
                        <span class="inline-block text-base-50">
                            <HelpToolSvg />
                        </span>
                    </div>
                    <div class="flex items-center gap-4 flex-1">
                        <span class="text-base-50">
                            <DragSvg />
                        </span>
                        <Input type="number" placeholder="Write you text..." class="w-full" />
                        <span class="text-base-50 cursor-pointer hover:text-primary-100">
                            <DeleteSvg />
                        </span>
                    </div>
                </div>
                
         
            </div>
            <div class="border-b border-base-20 mt-6"></div>
            <Button classes="py-[7px] px-6 px-6 mt-8">
                Save & Continue
            </Button>
        </div>

    </div>
</template>