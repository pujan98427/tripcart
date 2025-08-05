<script setup lang="ts">
import YoutubeSvg from "@/svgs/YoutubeSvg.vue";
import Subdued from "@/components/Subdued.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import RadioButtonGroup from "@/components/RadioButtonGroup.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import ToolTip from "@/components/ToolTip.vue";
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import { ref, computed, watch, onMounted } from "vue";
import {
    TripTravelInsurance,
    TravelInsurancePlan,
    TravelInsuranceType,
    InsuranceOrder,
} from "@/services/travelInsurance/type";
import draggable from "vuedraggable";
import InsurancePlan from "./component/InsurancePlan.vue";
import { usePackageStore } from "@/store/usePackageStore";
import { useAuthStore } from "@/store/useAuthStore";
import { getSelectedTools } from "@/editorjs/editorTools";
import Button from "@/components/Button.vue";
import Input from "@/components/Input.vue";

const travelInsurancePlans = ref<TravelInsurancePlan[]>([
    {
        id: 1,
        agencyId: 1,
        title: "Provide flexible lodging options short description",
        price: 100,
        shortDescription: "Short Description",
        pricingType: "fixed",
        fixedPrice: 0,
        percentage: 0,
        coverageDetails: {},
        label: "Recommended",
    },
    {
        id: 2,
        agencyId: 1,
        title: "Premium Voyager Plan",
        price: 200,
        shortDescription:
            "Provide flexible lodging options to suit every guest's preference. From budget to luxury, let customers upgrade their experience at checkout and increase your revenue with upsells. You can add accommodation from global accommodation setting.",
        pricingType: "percentage",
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
    selectedInsurances: [],
    insuranceOrder: [],
    defaultInsurance: "",
    affiliateLink: "",
    affiliateDescription: "",
    affiliateLabel: "",
});

const selectedInsuranceIds = computed(() => {
    return travelInsurancePlans.value.filter((plan) =>
        tripTravelInsurance.value.selectedInsurances.includes(plan.id),
    );
});

const localInsuranceOrder = ref<InsuranceOrder[]>([]);
const drag = ref(false);

const travelInsuranceTypeOptions: TravelInsuranceType[] = [
    { id: "predefined", value: "predefined", label: "Predefined" },
    { id: "affiliate_link", value: "affiliate_link", label: "Affiliate Link" },
];

const arrangeInsurance = () => {
    drag.value = false;
    tripTravelInsurance.value.insuranceOrder = localInsuranceOrder.value;
};

const getInsurance = (id: number) => {
    return selectedInsuranceIds.value.find((insurance) => insurance.id === id);
};

// Watch for changes in selectedInsurance and update localInsuranceOrder
watch(
    selectedInsuranceIds,
    (newVal) => {
        localInsuranceOrder.value = newVal.map((plan) => ({ id: plan.id }));
    },
    { deep: true, immediate: true },
);

const deleteInsurancePlan = (id: number) => {
    console.log(id);
};
const selectedEditorTools = getSelectedTools(["header", "nestedList"]);
const packageStore = usePackageStore();
const useAuth = useAuthStore();

onMounted(async () => {
    await packageStore.fetchCurrency(useAuth.user.currency);
});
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
            <template v-if="tripTravelInsurance.insuranceType === 'predefined'">
                <div class="flex flex-col md:items-center md:flex-row gap-8">
                    <div class="max-w-[280px] w-full flex items-center gap-1.5">
                        <label
                            class="text-sm font-semibold text-base-100"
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
                            v-model="tripTravelInsurance.selectedInsurances"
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
                <div
                    class="small-v-scroll max-[1280px]:overflow-x-auto max-[1280px]:overflow-y-hidden"
                >
                    <div class="min-w-[860px] border border-base-30 rounded-lg">
                        <div class="rounded-lg bg-base-20 py-3">
                            <div class="flex justify-between items-center">
                                <div class="flex-1 min-w-0 pl-6 ml-12">
                                    <span
                                        class="text-base-70 text-sm font-medium"
                                    >
                                        Name
                                    </span>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <span
                                        class="text-base-70 text-sm font-medium"
                                    >
                                        Description
                                    </span>
                                </div>
                                <div
                                    class="flex-shrink-0 max-w-[224px] w-full px-5"
                                >
                                    <span
                                        class="text-base-70 text-sm font-medium"
                                    >
                                        Price
                                    </span>
                                </div>
                                <div
                                    class="flex-shrink-0 max-w-[93px] w-full text-center px-5"
                                >
                                    <span
                                        class="text-base-70 text-sm font-medium"
                                    >
                                        Action
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="p-4 space-y-6">
                            <draggable
                                v-if="localInsuranceOrder.length > 0"
                                v-model="localInsuranceOrder"
                                class="space-y-6"
                                item-key="id"
                                handle=".handle"
                                @update="arrangeInsurance"
                                @end="drag = false"
                                @start="drag = true"
                                animation="200"
                            >
                                <template #item="{ element: column, index }">
                                    <transition-group
                                        tag="div"
                                        class="space-y-3"
                                        name="slide-up"
                                        appear
                                        :key="column.id"
                                    >
                                        <InsurancePlan
                                            v-if="getInsurance(column.id)"
                                            :currency="useAuth.user.currency"
                                            :key="column.id"
                                            :editorTools="selectedEditorTools"
                                            :insurancePlan="
                                                getInsurance(column.id)
                                            "
                                            :tripTravelInsurance="
                                                tripTravelInsurance
                                            "
                                            @deleteInsurancePlan="
                                                deleteInsurancePlan
                                            "
                                        />
                                    </transition-group>
                                </template>
                            </draggable>
                            <div
                                v-else
                                class="flex items-center justify-center h-full"
                            >
                                <div class="text-base-70 text-sm font-medium">
                                    No Travel Insurance Plan Added
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
            <template v-else>
                <div class="flex flex-col md:items-center md:flex-row gap-8">
                    <div class="max-w-[280px] w-full flex items-center gap-1.5">
                        <label
                            class="text-sm font-semibold text-base-100"
                            for="affiliate-description"
                        >
                            Description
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
                    <div class="flex-1">
                        <textarea
                            v-model="tripTravelInsurance.affiliateDescription"
                            type="text"
                            class="w-full py-2.5 px-4 text-sm rounded shadow-1 min-w-[300px] border border-base-30 [field-sizing:content]"
                            placeholder="Description"
                            rows="4"
                            id="affiliate-description"
                        />
                    </div>
                </div>
                <div class="flex flex-col md:items-center md:flex-row gap-8">
                    <div class="max-w-[280px] w-full flex items-center gap-1.5">
                        <label
                            class="text-sm font-semibold text-base-100"
                            for="affiliate-label"
                        >
                            Link Label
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
                    <div class="flex-1">
                        <Input
                            v-model="tripTravelInsurance.affiliateLabel"
                            type="text"
                            class="w-full"
                            placeholder="Link Label"
                            id="affiliate-label"
                        />
                    </div>
                </div>
                <div class="flex flex-col md:items-center md:flex-row gap-8">
                    <div class="max-w-[280px] w-full flex items-center gap-1.5">
                        <label
                            class="text-sm font-semibold text-base-100"
                                for="affiliate-label"
                            >
                            Link
                        </label>
                    </div>
                    <div class="flex-1">
                        <Input
                            v-model="tripTravelInsurance.affiliateLabel"
                            type="text"
                            class="w-full"
                            placeholder="Link"
                            id="affiliate-link"
                        />
                    </div>
                </div>
            </template>
            <div class="border-b border-base-30"></div>
            <Button>Save</Button>
        </div>
    </div>
</template>
