<script setup lang="ts">
import Offcanvas from "@/components/Offcanvas.vue";
import PlaceholderSvg from "@/svgs/PlaceholderSvg.vue";
import { Ref } from "vue";

interface PropsInterface {
    tourId: number;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    tourId: null,
});

const emits = defineEmits<{
    (e: "close"): void;
}>();

console.log(props.tourId);
</script>

<template>
    <Offcanvas title="Tour Details" @close="emits('close')">
        <div class="px-4 my-4 space-y-3 bg-white">
            <div class="space-y-4 pb-4 border-b border-base-20">
                <span v-if="false" class="w-full rounded-lg overflow-hidden">
                    <img class="w-full object-cover" />
                    <PlaceholderSvg
                        v-show="true"
                        class="w-full h-[236px] bg-[#E9E9E9]"
                    />
                </span>
                <span v-else class="w-full block rounded-lg overflow-hidden">
                    <PlaceholderSvg class="w-full h-[236px] bg-[#E9E9E9]" />
                </span>
                <router-link
                    :to="`#`"
                    class="block text-lg text-base-100 leading-7 font-semibold hover:text-primary-100"
                >
                    Everest Base Camp Trek: See the Majestic Mt. Everest - 7
                    Days
                </router-link>
            </div>
            <div
                class="grid grid-cols-2 gap-y-3 text-sm leading-6 pb-4 border-b border-base-20"
            >
                <span class="text-base-70 mr-8">Duration:</span>
                <span class="text-base-100 font-semibold">14 Days</span>

                <span class="text-base-70 mr-8">Starts on:</span>
                <span class="text-base-100 font-semibold"
                    >Kathmandu, Nepal<br />13 Apr, 2024</span
                >

                <span class="text-base-70 mr-8">Ends on:</span>
                <span class="text-base-100 font-semibold"
                    >Kathmandu, Nepal<br />27 Apr, 2024</span
                >

                <span class="text-base-70 mr-8">No. of Travellers:</span>
                <span class="text-base-100 font-semibold">12</span>
            </div>
            <div class="space-y-3">
                <h4>Traveller(s) Details:</h4>
                <div
                    class="flex items-center justify-between"
                    v-for="index in 3"
                    :key="index"
                >
                    <div class="space-x-2">
                        <span class="text-sm">Sarah Carter</span>
                        <span
                            class="text-xs font-medium py-0.5 px-3 rounded-[60px] border border-base-30 shadow-1"
                            >6 Travellers</span
                        >
                    </div>
                    <router-link
                        :to="`#`"
                        class="text-sm text-primary-100 font-medium underline underline-offset-2 hover:underline-offset-4"
                    >
                        Details
                    </router-link>
                </div>
            </div>
            <div
                class="flex items-center justify-between px-3 py-2 rounded bg-primary-10 font-semibold"
            >
                <span class="text-base"> Total: </span>
                <span class="text-xl"> $12,536 </span>
            </div>
        </div>
    </Offcanvas>
</template>
