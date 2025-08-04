<script setup lang="ts">
import YoutubeSvg from "@/svgs/YoutubeSvg.vue";
import Subdued from "@/components/Subdued.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import RadioButtonGroup from "@/components/RadioButtonGroup.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import ToolTip from "@/components/ToolTip.vue";
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import { ref, computed } from "vue";
import {
    TripTravelInsurance,
    TravelInsurancePlan,
    TravelInsuranceType,
    InsuranceOrder,
} from "@/services/travelInsurance/type";
import InsurancePlan from "./component/InsurancePlan.vue";

const travelInsurancePlans = ref<TravelInsurancePlan[]>([
    {
        id: 1,
        agencyId: 1,
        title: "Basic SafeTrip Plan",
        price: 100,
        shortDescription: "",
        pricingType: "",
        fixedPrice: 0,
        percentage: 0,
        coverageDetails: {},
        label: "",
    },
    {
        id: 2,
        agencyId: 1,
        title: "Premium Voyager Plan",
        price: 200,
        shortDescription: "",
        pricingType: "",
        fixedPrice: 0,
        percentage: 0,
        coverageDetails: {},
        label: "",
    },
]);

const tripTravelInsurance = ref<TripTravelInsurance>({
    id: 0,
    insuranceMandatory: false,
    insuranceType: "predefined",
    selectedInsurance: [],
    insuranceOrder: [],
    defaultInsurance: 0,
});

const selectedInsurance = computed(() => {
    return travelInsurancePlans.value.filter((plan) => tripTravelInsurance.value.selectedInsurance.includes(plan.id));
});


const travelInsuranceTypeOptions: TravelInsuranceType[] = [
    { id: "predefined", value: "predefined", label: "Predefined" },
    { id: "affiliate_link", value: "affiliate_link", label: "Affiliate Link" },
];
const arrangeInsurance = (newInsuranceOrder: InsuranceOrder[]) => {
    tripTravelInsurance.value.insuranceOrder = newInsuranceOrder;
}
</script>

<template>
    <div class="mb-8">
        <div class="flex items-center justify-between">
            <h2 class="text-3xl text-base-90">Travel Insurance</h2>
            <a
                href="https://www.youtube.com/watch?v=Bl-J9G97B6U"
                rel="noopener noreferrer nofollow"
                target="_blank"
                class="font-medium inline-flex items-center gap-3 text-sm hover:opacity-75"
            >
                <span class="text-alert-red">
                    <YoutubeSvg />
                </span>
                Video Tutorial
            </a>
        </div>
        <div class="border-b border-base-30 mt-3 mb-1"></div>
        <Subdued>
            Provide flexible lodging options to suit every guest's preference.
            From budget to luxury, let customers upgrade their experience at
            checkout and increase your revenue with upsells. You can add
            accommodation from global accommodation setting.
        </Subdued>
    </div>
    <div class="space-y-6">
        <div class="space-y-5">
            <div class="flex flex-col md:items-center md:flex-row gap-8">
                <div class="max-w-[280px] w-full">
                    <label
                        class="text-sm font-semibold text-base-100"
                        for="travel-insurance-mandatory"
                    >
                        Make Travel Insurance mandatory
                    </label>
                </div>
                <div class="flex-1">
                    <SwitchToggle
                        v-model="tripTravelInsurance.insuranceMandatory"
                        id="travel-insurance-mandatory"
                    />
                </div>
            </div>
            <div class="flex flex-col md:items-center md:flex-row gap-8">
                <div class="max-w-[280px] w-full flex items-center gap-1.5">
                    <label
                        class="text-sm font-semibold text-base-100"
                        for="travel-insurance-type"
                    >
                        Travel Insurance Type
                    </label>
                    <span
                        class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                    >
                        <HelpToolSvg />
                        <ToolTip
                            class="!z-[99999]"
                            :centerMode="true"
                            :bottomMode="true"
                        >
                            Set the title for the section.
                        </ToolTip>
                    </span>
                </div>
                <div class="flex-1 max-w-[512px]">
                    <RadioButtonGroup
                        v-model="tripTravelInsurance.insuranceType"
                        :options="travelInsuranceTypeOptions"
                        name="travel_insurance_type"
                    />
                </div>
            </div>
            <div class="flex flex-col md:items-center md:flex-row gap-8">
                <div class="max-w-[280px] w-full flex items-center gap-1.5">
                    <label
                        class="text-sm font-semibold text-base-100"
                        for="travel-insurance-type"
                    >
                        Choose Travel Insurance
                    </label>
                    <span
                        class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                    >
                        <HelpToolSvg />
                        <ToolTip
                            class="!z-[99999]"
                            :centerMode="true"
                            :bottomMode="true"
                        >
                            Set the title for the section.
                        </ToolTip>
                    </span>
                </div>
                <div class="flex-1 max-w-[512px]">
                    <v-select
                        v-model="tripTravelInsurance.selectedInsurance"
                        :options="travelInsurancePlans"
                        class="w-full text-[12px] font-medium"
                        clearable
                        multiple
                        placeholder="Select Travel Insurance"
                        selectOnTab
                        :reduce="(option) => option.id"
                        label="title"
                    />
                </div>
            </div>
            <div class="small-v-scroll overflow-scroll">
                <div class="min-w-[1024px] border border-base-30 rounded-lg">
                    <div class="rounded-lg bg-base-20 py-3">
                        <div class="flex justify-between items-center">
                            <div class="flex-1 min-w-0 px-6 ml-12">
                                <span class="text-base-70 text-sm font-medium">
                                    Name
                                </span>
                            </div>
                            <div class="flex-1 min-w-0 px-6">
                                <span class="text-base-70 text-sm font-medium">
                                    Description
                                </span>
                            </div>
                            <div class="flex-shrink-0 max-w-[224px] w-full px-5">
                                <span class="text-base-70 text-sm font-medium">
                                    Price
                                </span>
                            </div>
                            <div
                                class="flex-shrink-0 max-w-[93px] w-full text-center px-5"
                            >
                                <span class="text-base-70 text-sm font-medium">
                                    Action
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="p-4 space-y-6">
                        <InsurancePlan
                            :selectedInsurance="selectedInsurance"
                            :insuranceOrder="selectedInsurance.map((plan) => ({ id: plan.id }))"
                            :defaultInsurance="tripTravelInsurance.defaultInsurance"
                            @arrangeInsurance="arrangeInsurance"
                        />
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
