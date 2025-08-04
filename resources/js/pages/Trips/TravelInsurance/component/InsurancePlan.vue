<script setup lang="ts">
import RadioToggle from "@/components/RadioToggle.vue";
import {
    TravelInsurancePlan,
    TripTravelInsurance,
} from "@/services/travelInsurance/type";
import DragSvg from "@/svgs/DragSvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import { ref } from "vue";
import Input from "@/components/Input.vue";
const props = defineProps<{
    insurancePlan: TravelInsurancePlan;
    tripTravelInsurance: TripTravelInsurance;
}>();

const emit = defineEmits<{
    (e: "deleteInsurancePlan", id: number): void;
}>();

const togglePlanDetails = ref(false);
</script>

<template>
    <div class="flex justify-between items-center">
        <div class="flex-1 min-w-[370px] flex items-center">
            <div class="handle cursor-move p-1 mr-3 text-base-50">
                <DragSvg />
            </div>
            <RadioToggle
                :value="props.insurancePlan.id.toString()"
                v-model="props.tripTravelInsurance.defaultInsurance"
                name="default_insurance"
                cssClass="truncate max-w-[280px]"
                :label="props.insurancePlan.title"
            />
        </div>
        <div class="flex-1 min-w-0 px-3.5">
            <Input
                :value="props.insurancePlan.shortDescription"
                :placeholder="props.insurancePlan.shortDescription"
                type="string"
                class="w-full"
                disabled
            />
        </div>
        <div class="flex-shrink-0 max-w-[224px] w-full px-5">
            <span class="text-base-90 text-sm font-medium">
                ${{ props.insurancePlan.price }}
            </span>
        </div>
        <div class="flex-shrink-0 max-w-[93px] w-full text-center px-5">
            <button
                @click="emit('deleteInsurancePlan', props.insurancePlan.id)"
            >
                <DeleteSvg />
            </button>
        </div>
    </div>
</template>
