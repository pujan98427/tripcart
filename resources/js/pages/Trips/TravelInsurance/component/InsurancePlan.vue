<script setup lang="ts">
import RadioToggle from "@/components/RadioToggle.vue";
import {
    TravelInsurancePlan,
    TripTravelInsurance,
} from "@/services/travelInsurance/type";
import DragSvg from "@/svgs/DragSvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";

const props = defineProps<{
    insurancePlan: TravelInsurancePlan;
    tripTravelInsurance: TripTravelInsurance;
}>();

const emit = defineEmits<{
    (e: "deleteInsurancePlan", id: number): void;
}>();
</script>

<template>
    <div class="flex items-center gap-3">
        <div class="handle cursor-move p-1">
            <DragSvg />
        </div>
        <div class="flex-1 min-w-0 px-6">
            <span class="text-base-90 text-sm font-medium">
                {{ props.insurancePlan.title }}
            </span>
        </div>
        <div class="flex-1 min-w-0 px-6">
            <span class="text-base-70 text-sm">
                {{ props.insurancePlan.shortDescription }}
            </span>
        </div>
        <div class="flex-shrink-0 max-w-[224px] w-full px-5">
            <span class="text-base-90 text-sm font-medium">
                ${{ props.insurancePlan.price }}
            </span>
        </div>
        <div class="flex-shrink-0 max-w-[93px] w-full text-center px-5">
            <RadioToggle
                :value="props.insurancePlan.id.toString()"
                v-model="props.tripTravelInsurance.defaultInsurance"
                name="default_insurance"
            />
            <button @click="emit('deleteInsurancePlan', props.insurancePlan.id)">
                <DeleteSvg />
            </button>
        </div>
    </div>
</template>
