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
        <div class="bg-white rounded-tl-2xl mt-2  p-8">

            <div class=" ">
                <h2 class="text-xl text-base-90   mb-4">Includes & Excludes

                </h2>
                <div class="border-b border-base-20 mb-4"></div>
            </div>
            <div class="space-y-6">
                <!-- field -->
                <div class="flex flex-col  tablet-md:flex-row gap-4">
                    <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                        <label for="email_address" class="text-sm font-semibold text-base-500"> Includes Title</label>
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
                        <label for="email_address" class="text-sm font-semibold text-base-500"> List of Includes</label>
                        <span class="inline-block text-base-50">
                            <HelpToolSvg />
                        </span>
                    </div>
                    <div class="flex items-center gap-1.5 flex-1">
                        <Input type="text" placeholder="Write you text..." class="w-full min-h-[250px]" />
                    </div>
                </div>
                <div class="border-b border-base-20 "></div>
                <!-- field -->
                <div class="flex flex-col  tablet-md:flex-row gap-4">
                    <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                        <label for="email_address" class="text-sm font-semibold text-base-500"> Excludes Title</label>
                        <span class="inline-block text-base-50">
                            <HelpToolSvg />
                        </span>
                    </div>
                    <div class="flex items-center gap-1.5 flex-1">
                        <Input type="text" placeholder="Write you text..." class="w-full min-h-[250px]" />
                    </div>
                </div>
                <!-- field -->
                <div class="flex flex-col  tablet-md:flex-row gap-4">
                    <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                        <label for="email_address" class="text-sm font-semibold text-base-500"> List of Excludes</label>
                        <span class="inline-block text-base-50">
                            <HelpToolSvg />
                        </span>
                    </div>
                    <div class="flex items-center gap-1.5 flex-1">
                        <Input type="text" placeholder="Write you text..." class="w-full min-h-[250px]" />
                    </div>
                </div>
            </div>
            <div class="border-b border-base-20 my-6"></div>
            <Button classes="py-[11px] px-6 mt-8">
            Save & Continue
        </Button>
        </div>
      
    </div>
</template>