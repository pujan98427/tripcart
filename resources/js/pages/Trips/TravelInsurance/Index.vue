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
    TripInsurancePlan,
    AvailableInsurancePlan,
    TravelInsuranceType,
} from "@/services/travel-insurance/type";
import draggable from "vuedraggable";
import InsurancePlan from "./component/InsurancePlan.vue";
import { usePackageStore } from "@/store/usePackageStore";
import { useAuthStore } from "@/store/useAuthStore";
import { getSelectedTools } from "@/editorjs/editorTools";
import Button from "@/components/Button.vue";
import Input from "@/components/Input.vue";
import { createToaster } from "@/toast";
import { getTripInsurance, saveTripInsurance } from "@/services/trip-insurance";

interface Props {
    tripSlug: string;
}

const props = defineProps<Props>();

const availableInsurancePlans = ref<AvailableInsurancePlan[]>([]);

const tripTravelInsurance = ref<TripTravelInsurance>({
    insuranceMandatory: false,
    insuranceType: "predefined",
    selectedInsurances: [],
    insuranceOrder: [],
    defaultInsurance: null,
    affiliateLink: "",
    affiliateDescription: "",
    affiliateLabel: "",
});

const selectedInsuranceIds = computed(() => {
    return tripTravelInsurance.value.selectedInsurances || [];
});

const localInsuranceOrder = ref<TripInsurancePlan[]>([]);
const drag = ref(false);

const travelInsuranceTypeOptions: TravelInsuranceType[] = [
    { id: "predefined", value: "predefined", label: "Predefined" },
    { id: "affiliate_link", value: "affiliate_link", label: "Affiliate Link" },
];

const isLoading = ref(false);
const isLoaded = ref(false);
const isSaving = ref(false);
const toast = createToaster();

const arrangeInsurance = () => {
    drag.value = false;
    tripTravelInsurance.value.insuranceOrder = localInsuranceOrder.value.map(
        (plan) => plan.id,
    );
};

const getInsurance = (id: number) => {
    return selectedInsuranceIds.value.find((insurance) => insurance.id === id);
};

// Watch for changes in selectedInsurance and update localInsuranceOrder
watch(
    selectedInsuranceIds,
    (newVal) => {
        localInsuranceOrder.value = [...newVal];
    },
    { deep: true, immediate: true },
);

const deleteInsurancePlan = (id: number) => {
    tripTravelInsurance.value.selectedInsurances =
        tripTravelInsurance.value.selectedInsurances.filter(
            (plan) => plan.id !== id,
        );
};

const selectedEditorTools = getSelectedTools(["header", "nestedList"]);
const packageStore = usePackageStore();
const useAuth = useAuthStore();

const loadTripInsurance = async () => {
    try {
        isLoading.value = true;
        const response = await getTripInsurance(props.tripSlug);
        const data = response.data.data;

        tripTravelInsurance.value = data.tripInsurance;
        availableInsurancePlans.value = data.availableInsurancePlans;
    } catch (error) {
        console.error("Failed to load trip insurance:", error);
        toast.error("Failed to load trip insurance data");
    } finally {
        isLoaded.value = true;
        isLoading.value = false;
    }
};

const saveTripInsuranceData = async () => {
    try {
        isSaving.value = true;

        const payload = {
            ...tripTravelInsurance.value,
            insurancePlans: tripTravelInsurance.value.selectedInsurances,
        };

        await saveTripInsurance(props.tripSlug, payload);
        toast.success("Trip insurance settings saved successfully!");
    } catch (error) {
        console.error("Failed to save trip insurance:", error);
        toast.error("Failed to save trip insurance settings");
    } finally {
        isSaving.value = false;
    }
};

onMounted(async () => {
    await packageStore.fetchCurrency(useAuth.user.currency);
    await loadTripInsurance();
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
                        <label class="text-sm font-semibold text-base-100">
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
                            :options="availableInsurancePlans"
                            class="w-full text-[12px] font-medium"
                            clearable
                            multiple
                            placeholder="Select Travel Insurance"
                            selectOnTab
                            :reduce="(option) => option"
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
                                            :loaded="isLoaded"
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
                            v-model="tripTravelInsurance.affiliateLink"
                            type="text"
                            class="w-full"
                            placeholder="Link"
                            id="affiliate-link"
                        />
                    </div>
                </div>
            </template>
            <div class="border-b border-base-30"></div>
            <Button @click="saveTripInsuranceData" :loading="isSaving"
                >Save</Button
            >
        </div>
    </div>
</template>
