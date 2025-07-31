<script setup lang="ts">
import Input from "@/components/Input.vue";
import { ref } from "vue";
import EditSvg from "@/svgs/EditSvg.vue";
import CopySvg from "@/svgs/CopySvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";

defineProps({
    currency: {
        type: String,
        required: true
    },
    plan: {
        type: Object,
        required: true
    }
});

const emit = defineEmits<{
    (e: "delete"): void
    (e: "duplicate"): void
}>();

const togglePlanDetails = ref(false);
const pricingType = ref("fixed");

</script>

<template>
    <div class="space-y-3">
        <div class="flex justify-between items-center">
            <div class="flex-1 min-w-0 flex items-center gap-1.5 pr-6">
                <Input class="w-full" placeholder="Title" type="string" v-model="plan.title" />
            </div>
            <div class="flex-shrink-0 max-w-[224px] w-full px-5">
                <div class="flex items-center bg-white w-full gap-1.5 px-1 rounded border border-base-30">
                    <span v-if="pricingType === 'fixed'"
                        class="flex items-center text-base-100 whitespace-nowrap py-0.5 px-3 min-h-[36px] rounded-sm bg-base-20 text-[13px] font-medium">
                        {{ currency }}
                    </span>
                    <Input id="custom_payment_price" class="w-full border-transparent h-[42px] remove-spin-button"
                        type="number" v-model="plan.price" />
                    <span v-if="pricingType === 'percentage'"
                        class="flex items-center text-base-100 whitespace-nowrap py-0.5 px-3 min-h-[36px] rounded-sm bg-base-20 text-[13px] font-medium">
                        %
                    </span>
                </div>
            </div>
            <div class="flex-shrink-0 max-w-[132px] w-full text-center px-5">
                <div class="flex items-center gap-4">
                    <button class="relative group text-base-50 hover:text-primary-100 cursor-pointer"
                        :class="{ 'text-primary-100': togglePlanDetails }"
                        @click="togglePlanDetails = !togglePlanDetails">
                        <EditSvg />
                        <span
                            class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block custom-transition">
                            <span
                                class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"></span>
                            Edit
                        </span>
                    </button>
                    <button class="relative group text-base-50 hover:text-primary-100 cursor-pointer"
                        @click="emit('duplicate')">
                        <CopySvg />
                        <span
                            class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block custom-transition">
                            <span
                                class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"></span>
                            Duplicate
                        </span>
                    </button>
                    <button class="relative group text-base-50 hover:text-alert-red cursor-pointer"
                        @click="emit('delete')">
                        <DeleteSvg />
                        <span
                            class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block custom-transition">
                            <span
                                class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"></span>
                            Delete
                        </span>
                    </button>
                </div>
            </div>
        </div>
        <template v-if="togglePlanDetails">
            <div class="p-6 bg-base-10 rounded-lg">
                <div class="flex items-center gap-2">
                    <span class="text-base-70 text-sm font-medium">Description</span>
                </div>
            </div>
        </template>
    </div>
</template>
