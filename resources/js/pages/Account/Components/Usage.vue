<script setup>
import { ref, onMounted, computed } from "vue";

import ServerSvg from "@/svgs/ServerSvg.vue";
import EmailSvg from "@/svgs/EmailSvg.vue";
const usageValue = ref(null);
let rotationStyle = ref({ transform: `rotate(45deg)` });

onMounted(() => {
    setTimeout(() => {
        const usageValueText = usageValue.value
            ? usageValue.value.textContent
            : "0";
        const usageValueNumber = parseFloat(usageValueText);
        const rotation = 45 + usageValueNumber * 1.8;
        rotationStyle.value = { transform: `rotate(${rotation}deg)` };
    }, 500);
});
</script>

<template>
    <div class="">
        <h2 class="text-3xl">Usage Overview</h2>
        <p class="text-base-70 text-sm mt-1">
            Track media storage usage and email activity metrics to manage
            resources effectively.
        </p>
        <div
            class="border-t border-base-30 mt-6 mb-8 mx-[calc(50%_-_50vw)] w-screen"
        ></div>

        <div class="grid gap-5 grid-cols-2">
            <div class="border border-base-30 rounded-xl">
                <div class="p-6 flex items-center justify-between">
                    <div class="">
                        <div class="inline-flex items-center gap-3">
                            <span
                                class="inline-flex text-base-80 items-center justify-center border border-base-20 w-10 h-10 rounded-lg shadow-1"
                            >
                                <ServerSvg />
                            </span>
                            <span class="font-semibold">Usage Overview</span>
                        </div>
                        <h3 class="mt-4 text-5xl">4.2 GB</h3>
                        <p class="mt-1 text-base-60">/ 5 GB</p>
                    </div>
                    <div class="relative text-center">
                        <div
                            class="relative overflow-hidden w-[160px] h-[80px]"
                        >
                           
                                <div
                                    class="absolute top-0 transition-all duration-1000 ease-in-out left-0 w-[160px] h-[160px] rounded-full border-[16px] border-primary-10 border-b-primary-100 border-r-primary-100"
                                    :style="rotationStyle"
                                ></div>
                           
                        </div>
                        <div class="text-center -mt-[50px]">
                            <p class="text-base-60 text-xs">Used</p>
                            <strong ref="usageValue" class="text-3xl mt-1"
                                >80.2%</strong
                            >
                        </div>
                    </div>
                </div>
            </div>
            <div class="border border-base-30 rounded-xl">
                <div class="p-6 flex items-center justify-between">
                    <div class="">
                        <div class="inline-flex items-center gap-3">
                            <span
                                class="inline-flex text-base-80 items-center justify-center border border-base-20 w-10 h-10 rounded-lg shadow-1"
                            >
                                <EmailSvg />
                            </span>
                            <span class="font-semibold">Email Sent</span>
                        </div>
                        <h3 class="mt-4 text-5xl">712</h3>
                        <p class="mt-1 text-base-60">/ 1000 Emails</p>
                    </div>
                    <div class="relative text-center">
                        <div
                            class="relative overflow-hidden w-[160px] h-[80px]"
                        >
                           
                                <div
                                    class="absolute top-0 transition-all duration-1000 ease-in-out left-0 w-[160px] h-[160px] rounded-full border-[16px] border-primary-10 border-b-primary-100 border-r-primary-100"
                                    :style="rotationStyle"
                                ></div>
                           
                        </div>
                        <div class="text-center -mt-[50px]">
                            <p class="text-base-60 text-xs">Used</p>
                            <strong ref="mailUsage" class="text-3xl mt-1"
                                >50%</strong
                            >
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<style scoped>
.rotate-enter-active,
.rotate-leave-active {
    transition: transform 1s;
}
.rotate-enter,
.rotate-leave-to {
    transform: rotate(0deg);
}
</style>
