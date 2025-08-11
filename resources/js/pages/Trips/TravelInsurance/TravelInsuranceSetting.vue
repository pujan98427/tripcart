<script setup lang="ts">
import YoutubeSvg from "@/svgs/YoutubeSvg.vue";
import Subdued from "@/components/Subdued.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import RadioButtonGroup from "@/components/RadioButtonGroup.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import ToolTip from "@/components/ToolTip.vue";
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import { ref, computed, watch, onMounted, onUnmounted } from "vue";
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
import { useTripStore } from "@/store/useTripStore";
import { useEventBus } from "@/eventBus";
import { storeToRefs } from "pinia";
import moment from "moment/moment";
import { checkTripExists } from "@/services/trip";
import { useRouter } from "vue-router";

const tripStore = useTripStore();
const tripSlug = tripStore.getOldSlug;
const { generalTrip, tripCheckerStack } = storeToRefs(tripStore);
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
    { id: "predefined", value: "predefined", label: "Global Insurance" },
    { id: "affiliate_link", value: "affiliate_link", label: "Affiliate Link" },
];

const isLoading = ref(false);
const isLoaded = ref(false);
const isSaving = ref(false);
const toast = createToaster();

const arrangeInsurance = () => {
    drag.value = false;
    // Update the insurance order based on the current drag order
    tripTravelInsurance.value.insuranceOrder = localInsuranceOrder.value.map(
        (plan) => plan.id,
    );
    console.log(
        "Insurance order updated:",
        tripTravelInsurance.value.insuranceOrder,
    );

    // Optionally auto-save the order change
    // saveTripInsuranceData({ is_toster: false, is_updated: true });
};

const getInsurance = (id: number) => {
    return selectedInsuranceIds.value.find((insurance) => insurance.id === id);
};

// Watch for changes in selectedInsurance and update localInsuranceOrder
watch(
    selectedInsuranceIds,
    (newVal) => {
        // Only update if the arrays are different to avoid interfering with drag operations
        const currentIds = localInsuranceOrder.value.map((item) => item.id);
        const newIds = newVal.map((item) => item.id);

        if (JSON.stringify(currentIds) !== JSON.stringify(newIds)) {
            localInsuranceOrder.value = [...newVal];
        }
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

const { emitEvent, onEvent, offEvent } = useEventBus();

const loadTripInsurance = async () => {
    try {
        isLoading.value = true;
        const response = await getTripInsurance(tripSlug);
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

const saveTripInsuranceData = async (payload: any) => {
    let showToast = true;
    let isCatchError = false;

    try {
        let is_published = tripCheckerStack.value.is_published;
        let is_updated = false;

        if (typeof payload == "object") {
            const objectKeys = Object.keys(payload);
            showToast = objectKeys.includes("is_toster")
                ? payload.is_toster
                : true;
            is_published = objectKeys.includes("is_published")
                ? payload.is_published
                : is_published;
            is_updated = objectKeys.includes("is_updated")
                ? payload.is_updated
                : is_updated;
        }

        isSaving.value = true;

        const insurancePayload = {
            ...tripTravelInsurance.value,
            insurancePlans: tripTravelInsurance.value.selectedInsurances,
            is_published: is_published,
            published_on: generalTrip.value.published_on
                ? moment(generalTrip.value.published_on).format("YYYY-MM-DD")
                : "",
        };
        await saveTripInsurance(tripSlug, insurancePayload);
        if (!is_updated) {
            await checkIfTripExists(generalTrip.value.slug);
        }
    } catch (error) {
        if (error.response?.status === 422) {
            toast.error(error.response.data.message);
        } else {
            toast.error("Unable to save trip date");
        }
        isCatchError = true;
    } finally {
        isSaving.value = false;
        tripStore.$resetLoading();
        if (showToast && !isCatchError) {
            emitEvent("tripSavedEventHandler");
        }
    }
};

const checkIfTripExists = async (slug = "") => {
    try {
        const response = await checkTripExists(slug);
        if (response.status === 200) {
            await router.push({
                name: "trips-edit",
                params: {
                    slug: generalTrip.value.slug,
                },
            });
        }
    } catch (error) {
        console.log(error);
    }
};

onMounted(async () => {
    await packageStore.fetchCurrency(useAuth.user.currency);
    await loadTripInsurance();

    onEvent("tripChangeEventHandler", (data) => {
        if (data.component == "TravelInsuranceSetting") {
            saveTripInsuranceData({ ...data, is_toster: true });
        }
    });
});

onUnmounted(() => {
    offEvent("tripChangeEventHandler");
    if (!tripCheckerStack.value.is_back) {
        saveTripInsuranceData({ is_toster: false });
    }
    tripStore.$resetLoading();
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
            Set travel insurance options for this tour. Changes made here will override global settings but won’t affect other trips. To add or edit insurance plans, go to the <router-link
                :to="{ name: 'travel-insurance-create' }"
                class="text-primary-100"
                target="_blank"
            >
                <b>
                    Global Travel Insurance Settings
                </b> 
                </router-link
            >.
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
                        Make Travel Insurance Mandatory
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
                            Select whether to use predefined plans or link to an external provider.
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
                                Pick one or more insurance plans to offer for this tour.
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
                                Add specific information about what the insurance plan covers, such as medical, cancellation, or lost baggage.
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
                                Label for the travel insurance link.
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
                        <span
                            class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                        >
                            <HelpToolSvg />
                            <ToolTip
                                class="!z-[99999]"
                                :centerMode="true"
                                :bottomMode="true"
                            >
                                Paste the full affiliate URL where customers can buy travel insurance.
                            </ToolTip>
                        </span>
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
            <!--            <div class="border-b border-base-30"></div>-->
            <!--            <Button @click="saveTripInsuranceData" :loading="isSaving"-->
            <!--                >Save</Button-->
            <!--            >-->
        </div>
    </div>
</template>
