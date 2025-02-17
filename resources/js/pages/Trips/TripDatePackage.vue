<script setup lang="ts">
import Accordion from "@/components/Accordion.vue";
import Input from "@/components/Input.vue";

</script>

<template>
    <div class="mt-6">
        <div class="space-y-5">
            <div class="bg-base-20 rounded-xl p-1">
                <Accordion :class="'py-1  px-6'">
                    <template #AccodionTitle>
                        <h4 class="leading-[1.6]">Budget Explorer</h4>
                    </template>
                    <div class="px-6 pt-4 pb-6 bg-white rounded-lg">
                        <!-- adult -->
                        <div class="space-y-5 mt-5">
                            <div
                                class="flex md:items-center flex-col tablet-md:flex-row gap:4 md:gap-8"
                            >
                                <div class="basis-[280px]">
                                    <label
                                        class="text-sm font-medium text-base-100"
                                        for="package_type"
                                        >Selling Price (Adult)
                                    </label>
                                </div>
                                <div class="flex-1">
                                    <div
                                        class="flex items-center gap-1.5 max-w-[320px] pl-1 rounded border border-base-30"
                                    >
                                        <span
                                            class="flex items-center text-base-100 whitespace-nowrap py-0.5 px-3 min-h-[36px] rounded-sm bg-base-20 text-[13px] font-medium"
                                            >USD $</span
                                        >
                                        <Input
                                            id="custom_payment_price"
                                            class="w-full border-transparent"
                                            type="text"
                                        />
                                    </div>
                                </div>
                            </div>
                            <div
                                class="flex  flex-col tablet-md:flex-row gap:4 md:gap-8"
                            >
                                <div class="basis-[280px]">
                                    <label
                                        class="text-sm font-medium text-base-100"
                                        for="package_type"
                                        >Crossed Price (Adult)
                                    </label>
                                </div>
                                <div class="flex-1">
                                    <div
                                        class="flex items-center gap-1.5 max-w-[320px] pl-1 rounded border border-base-30"
                                    >
                                        <span
                                            class="flex items-center text-base-100 whitespace-nowrap py-0.5 px-3 min-h-[36px] rounded-sm bg-base-20 text-[13px] font-medium"
                                            >USD $</span
                                        >
                                        <Input
                                            id="custom_payment_price"
                                            class="w-full border-transparent"
                                            type="text"
                                        />
                                    </div>
                                    <p
                                        class="font-normal text-sm mt-1.5 text-base-70"
                                    >
                                        Create group discount for the changed
                                        price
                                        <span
                                            class="text-primary-100 transition-all underline underline-offset-4 hover:underline-offset-[6px] cursor-pointer"
                                            >from here.</span
                                        >
                                    </p>
                                </div>
                            </div>
                            <div
                                class="flex md:items-center flex-col tablet-md:flex-row gap:4 md:gap-8"
                            >
                                <div class="basis-[280px]">
                                    <label
                                        class="text-sm font-medium text-base-100"
                                        for="package_type"
                                        >Selling Price (Adult)
                                    </label>
                                </div>
                                <div class="flex-1">
                                    <div
                                        class="flex items-center gap-1.5 max-w-[320px] pl-1 rounded border border-base-30"
                                    >
                                        <span
                                            class="flex items-center text-base-100 whitespace-nowrap py-0.5 px-3 min-h-[36px] rounded-sm bg-base-20 text-[13px] font-medium"
                                            >USD $</span
                                        >
                                        <Input
                                            id="custom_payment_price"
                                            class="w-full border-transparent"
                                            type="text"
                                        />
                                    </div>
                                </div>
                            </div>
                            <div
                                class="flex md:items-center flex-col tablet-md:flex-row gap:4 md:gap-8"
                            >
                                <div class="basis-[280px]">
                                    <label
                                        class="text-sm font-medium text-base-100"
                                        for="package_type"
                                        >Crossed Price (Adult)
                                    </label>
                                </div>
                                <div class="flex-1">
                                    <div
                                        class="flex items-center gap-1.5 max-w-[320px] pl-1 rounded border border-base-30"
                                    >
                                        <span
                                            class="flex items-center text-base-100 whitespace-nowrap py-0.5 px-3 min-h-[36px] rounded-sm bg-base-20 text-[13px] font-medium"
                                            >USD $</span
                                        >
                                        <Input
                                            id="custom_payment_price"
                                            class="w-full border-transparent"
                                            type="text"
                                        />
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </Accordion>
            </div>
        </div>
    </div>
</template>
