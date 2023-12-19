<script setup>
import { ref } from "vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import UploadSvg from "@/svgs/UploadSvg.vue";
import Input from '@/components/Input.vue';
import Button from "@/components/Button.vue";
import XDivider from "@/components/XDivider.vue";


</script>
<template>
    <div class="">
        <div class="bg-white rounded-tl-2xl rounded-bl-2xl mt-2  p-8">

            <div class=" ">
                <h2 class="text-xl text-base-90   mb-4">Map

                </h2>
                <div class="border-b border-base-20 mb-4"></div>
            </div>
            <div class="space-y-6">
                <!-- field -->
                <div class="flex flex-col  tablet-md:flex-row gap-4">
                    <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                        <label for="email_address" class="text-sm font-semibold text-base-500"> Section Title</label>
                        <span class="inline-block text-base-50">
                            <HelpToolSvg />
                        </span>
                    </div>
                    <div class=" flex-1">
                        <Input type="text" value="Map" class="w-full" />
                        <p class="text-base-50 text-xs mt-1">Enter the section title for the the Map section. The section title will be displayed in the Map Tab.</p>
                    </div>
                </div>
                <!-- field -->
                <div class="flex flex-col items-start tablet-md:flex-row gap-4">
                    <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                        <label for="email_address" class="text-sm font-semibold text-base-500"> Map Image</label>
                        <span class="inline-block text-base-50">
                            <HelpToolSvg />
                        </span>
                    </div>
                    <div class="flex-1">
                        <input class="hidden" type="file" name="gallery-upload" ref="imageElement" id="gallery-upload" multiple accept="image/*" />
                            <label for="gallery-upload " class="w-full" >
                                <div class="rounded-lg p-7 cursor-pointer text-center border border-dark w-full">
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
                            <XDivider text="Today" class="mt-6" :fullWidth="true" />
                    </div>
                </div>
        
                <!-- field -->
                <div class="flex flex-col items-start tablet-md:flex-row gap-4">
                    <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                        <label for="email_address" class="text-sm font-semibold text-base-500"> Map From Code</label>
                        <span class="inline-block text-base-50">
                            <HelpToolSvg />
                        </span>
                    </div>
                    <div class="flex-1">
                        <textarea
                            class="min-h-[100px]  small-scroll text-sm rounded-lg py-3 border text-base-100 border-dark w-full px-3.5 inline-block"
                        />
                    </div>
                </div>
             
              
            </div>
            <div class="border-b border-base-20 mt-6"></div>
            <Button classes="py-[11px] px-6 mt-8">
                Save & Continue
            </Button>
        </div>

    </div>
</template>