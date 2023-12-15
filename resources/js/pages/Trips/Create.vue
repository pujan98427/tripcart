<script setup>
import {ref} from "vue";
import TripAside from '@/pages/Trips/TripAside.vue';
import Input from '@/components/Input.vue';
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import UploadSvg from "@/svgs/UploadSvg.vue";
import EditSvg from "@/svgs/EditSvg.vue";
import SelectField from '@/components/SelectField.vue';
import MultiSelectField from '@/components/MultiSelectField.vue';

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
const activities = ref([]);
activities.value = [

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
    <div class="min-h-full h-auto bg-base-20">

        <main class="relative">
            <div class="aside-overlay w-[265px]   h-screen fixed top-0 z-[1] left-0 bottom-0"></div>
            <aside class=" w-[265px] fixed top-0 bottom-0 left-0 z-[9999] transition-all duration-300 ease-in-out">
                <TripAside/>
            </aside>

            <form>
                <section class="pt-16 h-full  transition-all duration-100  ease-in-out pl-[265px]">
                    <div class="bg-white rounded-tl-2xl  rounded-bl-2xl border-b border-base-20 p-8">
                        <h1 class="text-4xl text-base-40 font-medium pb-4 border-b border-base-20" contenteditable="">Untitled
                        </h1>
                        <div class="flex gap-8  mt-6">
                            <div class="space-y-6 flex-1">
                                <!-- field  -->
                                <div class="flex flex-col  tablet-md:flex-row gap-4 w-full">
                                    <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                                        <label for="email_address" class="text-sm font-semibold text-base-500">URL</label>
                                        <span class="inline-block text-base-50">
                                        <HelpToolSvg/>
                                    </span>
                                    </div>
                                    <div class="flex items-center flex-1">
                                        <Input type="url" class=" text-base-40 flex-1 rounded-tr-[0] rounded-br-[0]"
                                               value="https://travelsaas.com" readonly/>
                                        <Input type="text" class="rounded-tl-[0]  flex-1 rounded-bl-[0]" value="add_tour "/>
                                        <span class="inline-block text-base-50 ml-1.5">
                                        <EditSvg/>
                                    </span>
                                    </div>
                                </div>
                                <!-- field  -->
                                <div class="flex flex-col  tablet-md:flex-row gap-4">
                                    <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                                        <label for="email_address" class="text-sm font-semibold text-base-500">Duration</label>
                                        <span class="inline-block text-base-50">
                                        <HelpToolSvg/>
                                    </span>
                                    </div>
                                    <div class="flex items-center gap-1.5">

                                        <Input type="text" class="max-w-[100px] " value="2 "/>

                                        <SelectField :lists="duration" valueKey="slug" nameKey="title"
                                                     class=" min-w-[100px] w-full"/>
                                    </div>
                                </div>
                                <!-- field  -->
                                <div class="flex flex-col  tablet-md:flex-row gap-4">
                                    <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                                        <label for="email_address"
                                               class="text-sm font-semibold text-base-500">Destination</label>
                                        <span class="inline-block text-base-50">
                                        <HelpToolSvg/>
                                    </span>
                                    </div>
                                    <div class="flex-1">
                                        <MultiSelectField :lists="activities" valueKey="slug" nameKey="title" class=" w-full"/>
                                    </div>
                                </div>
                                <!-- field  -->
                                <div class="flex flex-col  tablet-md:flex-row gap-4">
                                    <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                                        <label for="email_address"
                                               class="text-sm font-semibold text-base-500">Activities</label>
                                        <span class="inline-block text-base-50">
                                        <HelpToolSvg/>
                                    </span>
                                    </div>
                                    <div class="flex items-center flex-1 gap-1.5">

                                        <MultiSelectField :lists="activities" valueKey="slug" nameKey="title"
                                                          class="  w-full"/>
                                    </div>
                                </div>
                                <!-- field  -->
                                <div class="flex flex-col  tablet-md:flex-row gap-4">
                                    <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                                        <label for="email_address" class="text-sm font-semibold text-base-500"> Video
                                            URL</label>
                                        <span class="inline-block text-base-50">
                                        <HelpToolSvg/>
                                    </span>
                                    </div>
                                    <div class="flex items-center gap-1.5 flex-1">
                                        <Input type="url" placeholder="Paste your link here..." class="w-full"/>
                                    </div>
                                </div>
                            </div>

                            <div class="max-w-[352px]">
                                <!-- field  -->
                                <div class="">
                                    <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                                        <label for="email_address" class="text-sm font-semibold text-base-500"> Add
                                            Gallery</label>
                                        <span class="inline-block text-base-50">
                                        <HelpToolSvg/>
                                    </span>
                                    </div>
                                    <div class="mt-4">
                                        <input class="hidden" type="file" name="gallery-upload" ref="imageElement"
                                               id="gallery-upload"/>
                                        <label for="gallery-upload">
                                            <div class="rounded-lg p-4 cursor-pointer text-center border border-dark w-full">
                                            <span class="inline-block text-center text-primary-100">
                                                <UploadSvg/>
                                            </span>
                                                <p class="text-sm mt-3">
                                                    <span class="font-semibold text-primary-100">Click to upload</span>
                                                    or drag and drop
                                                </p>
                                                <p class="text-xs mt-1">PNG, JPG, Max upload size 2MB.</p>
                                            </div>
                                        </label>
                                    </div>
                                    <div class="grid tablet-md:grid-cols-4 mt-4 gap-2">
                                        <div v-for="items in 8" class="w-[82px] h-[82px]  mx-auto relative w-full"><img class="rounded-full w-full h-full object-cover"
                                                                                                                        src="https://praxi.wptedev.com/wp-content/uploads/2022/03/zach-betten-KYTT8L5JLDs-unsplash-990x490.jpg"
                                                                                                                        alt="">
                                            <button
                                                class="bg-white absolute top-2/4 left-2/4 -translate-x-2/4 -translate-y-2/4 w-8 h-8 rounded-full flex items-center justify-center text-base-50 hover:text-alert-red">
                                                <DeleteSvg/>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white rounded-tl-2xl  rounded-bl-2xl border-b border-base-20 p-8">
                        <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                            <label for="email_address" class="text-sm font-semibold text-base-500"> Description</label>
                            <span class="inline-block text-base-50">
                            <HelpToolSvg/>
                        </span>
                        </div>

                        <div class=" mt-4 mb-6 border-t border-base-20 "></div>
                        <Input type="text" class="w-full min-h-[253px]"/>
                        <!-- <Button >Save & Continue</Button -->
                        <!-- </div> -->
                    </div>

                </section>
            </form>
        </main>
    </div>
</template>
