<script setup lang="ts">
import ToolTip from "@/components/ToolTip.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import TripSinglePackage from "./TripSinglePackage.vue";
import TripMultiPackage from "./TripMultiPackage.vue";
import { usePackageStore } from "@/store/usePackageStore";
import { onMounted, onBeforeUnmount, ref, watch } from "vue";
import { useEventBus } from "@/eventBus";
import { useTripStore } from "@/store/useTripStore";
import { storeToRefs } from "pinia";
import { createToaster } from "@/toast";
import {
    checkTripExists,
    saveMultiPackages,
    getDepositAmount,
} from "@/services/trip";
import { useRouter } from "vue-router";
import TripDepositAmout from "./TripDepositAmout.vue";
import { useAccountStore } from "@/store/account.store";
import { useAuthStore } from "@/store/useAuthStore";
import moment from "moment";
import VSelect from "vue-select";
const router = useRouter();
const toast = createToaster();
const packageStore = usePackageStore();
const useTrip = useTripStore();
const { tripCheckerStack, generalTrip } = storeToRefs(useTrip);
const { emitEvent, onEvent, offEvent } = useEventBus();
const store = useAccountStore();
const useAuth = useAuthStore();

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

// Add ref to multiPackage component
const multiPackageRef = ref();
const singlePackageRef = ref();

// Function to initialize package type
async function initializePackageType() {
    await packageStore.initializePackageType(generalTrip.value.slug);
}

// Add save function for single package
async function saveSinglePackage(payload: any = { is_toster: false }) {
    let showToast = true;
    let is_updated = false;
    let isCatchError = false;

    if (typeof payload == "object") {
        const objectKeys = Object.keys(payload);
        showToast = objectKeys.includes("is_toster")
            ? payload.is_toster
            : false;
        is_updated = objectKeys.includes("is_updated")
            ? payload.is_updated
            : is_updated;
    }

    try {
        await useTrip.savePricing();
        if (!is_updated) {
            await checkIfTripExists(generalTrip.value.slug);
        }
        if (singlePackageRef.value) {
            await singlePackageRef.value?.fetchPriceCategoryAndCheckIfItIsEditPage();
        }
        if (showToast && !isCatchError) {
            emitEvent("tripSavedEventHandler");
        }
        // Clear any existing errors
        priceError.value = {};
    } catch (error) {
        if (error.response?.data?.errors) {
            toast.error(error.response?.data?.message);
            priceError.value = error.response.data.errors;
        } else {
            toast.error("Error while saving price");
        }
    } finally {
        useTrip.$resetLoading();
    }
}

// Add save function for multi package
async function saveMultiPackage(payload: any = {}) {
    let showToast = true;
    let is_updated = false;
    let isCatchError = false;

    if (typeof payload == "object") {
        const objectKeys = Object.keys(payload);
        showToast = objectKeys.includes("is_toster")
            ? payload.is_toster
            : false;
        is_updated = objectKeys.includes("is_updated")
            ? payload.is_updated
            : is_updated;
    }

    try {
        if (!multiPackageRef.value?.tourPackages) {
            throw new Error("Tour packages data not available");
        }

        // Filter out price categories with null selling_price
        const filteredTourPackages = multiPackageRef.value.tourPackages.map(
            (pkg) => ({
                ...pkg,
                priceCategories: pkg.priceCategories.filter(
                    (category) =>
                        category.selling_price !== null &&
                        category.selling_price !== "" &&
                        category.selling_price !== undefined,
                ),
            }),
        );

        const response = await saveMultiPackages(generalTrip.value.slug, {
            packages: filteredTourPackages,
            is_published: tripCheckerStack.value.is_published,
            deposit_type: useTrip.depositType,
            deposit_value: useTrip.depositValue,
            published_on: generalTrip.value.published_on?moment(generalTrip.value.published_on).format('YYYY-MM-DD'):'',
            is_deposit_amount_enabled: generalTrip.value.is_deposit_amount_enabled,
            primary_price_category_slug: useTrip.primaryPriceCategorySlug
        });

        await multiPackageRef.value?.fetchPackages();

        if (!is_updated) {
            await checkIfTripExists(generalTrip.value.slug);
        }
        if (response.status === 200 && showToast && !isCatchError) {
            emitEvent("tripSavedEventHandler");
        }
        // Clear any existing errors
        priceError.value = {};
    } catch (error) {
        if (error.response?.data?.errors) {
            toast.error(error.response?.data?.message);
            priceError.value = error.response.data.errors;
        } else {
            toast.error("Failed to save packages");
        }
    } finally {
        useTrip.$resetLoading();
    }
}

// Combined save function
async function savePackageData(payload: any = {}) {
    if (packageStore.packageType === "single") {
        await saveSinglePackage(payload);
    } else {
        await saveMultiPackage(payload);
    }
}

const globalDepositValue = ref("");
const fetchDepositAmount = async () => {
    try {
        const response = await getDepositAmount(generalTrip.value.slug);
        useTrip.depositType = response.data.data.deposit_type;
        useTrip.depositValue = response.data.data.deposit_value;
        globalDepositValue.value = response.data.data.global_deposit_value;
        setOldDepositData(useTrip.depositType, useTrip.depositValue);
    } catch (error) {
        console.log(error);
    }
};

const oldDepositData = ref({
    type: "",
    value: "",
});
const setOldDepositData = (type, value) => {
    oldDepositData.value = {
        type: type,
        value: value,
    };
};

watch(
    () => useTrip.depositType,
    (newValue) => {
        if (newValue === oldDepositData.value.type) {
            useTrip.depositValue = oldDepositData.value.value;
        } else {
            useTrip.depositValue = "";
        }
    },
);

// Add interface for price error
interface PriceError {
    [key: string]: string[];
}

// Add priceError ref
const priceError = ref<PriceError>({});

onMounted(async () => {
    await store.dispatchGetAgencyProfile();
    // await initializePackageType();
    await packageStore.fetchCurrency(useAuth.user.currency);
    await packageStore.fetchFeatures();
    onEvent("tripChangeEventHandler", (data) => {
        if (data.component == "TripPriceSetting") {
            savePackageData({ ...data, is_toster: true });
        }
    });
    await fetchDepositAmount();
});

onBeforeUnmount(() => {
    offEvent("tripChangeEventHandler");
    if (!tripCheckerStack.value.is_back) {
        savePackageData();
    }
    useTrip.$resetLoading();
});
</script>

<template>
    <div>
        <div
            class="flex md:items-center flex-col tablet-md:flex-row gap:4 md:gap-8"
        >
            <div class="basis-[280px] inline-flex items-center gap-1.5">
                <label
                    class="text-sm font-medium text-base-100"
                    for="package_type"
                    >Select Package Type</label
                >
                <span
                    class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                >
                    <HelpToolSvg />
                    <ToolTip
                        class="!z-[99999]"
                        :centerMode="true"
                        :bottomMode="true"
                        >Use Single package when the tour has one fixed package with a single price and set of inclusions.
                        Use Multiple when the tour has multiple package options (e.g., Standard, Deluxe, 3-star, 5-star) with different prices and inclusions.
                    </ToolTip>
                </span>
            </div>
            <div class="basis-[399px]">
                <fieldset
                    class="p-1 rounded flex items-center bg-base-20 space-x-1"
                >
                    <span class="block flex-1">
                        <input
                            id="package_type_single"
                            v-model="packageStore.packageType"
                            name="package_type"
                            class="hidden peer"
                            type="radio"
                            value="single"
                        />
                        <label
                            for="package_type_single"
                            class="gap-2 py-2 inline-block rounded cursor-pointer text-sm peer-checked:bg-white font-medium peer-checked:font-semibold peer-checked:text-primary-100 peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 w-full text-center ease-in-out px-4"
                        >
                            Single
                        </label>
                    </span>
                    <span class="block flex-1">
                        <input
                            id="package_type_multiple"
                            v-model="packageStore.packageType"
                            name="package_type"
                            class="hidden peer"
                            type="radio"
                            value="multiple"
                        />
                        <label
                            for="package_type_multiple"
                            class="gap-2 py-2 inline-block rounded cursor-pointer text-sm font-medium peer-checked:font-semibold peer-checked:text-primary-100 peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 w-full text-center ease-in-out px-4"
                        >
                            Multiple
                        </label>
                    </span>
                </fieldset>
            </div>
        </div>

        <div
            class="flex md:items-center flex-col mt-4 tablet-md:flex-row gap:4 md:gap-8"
        >
            <div class="basis-[280px] inline-flex items-center gap-1.5">
                <label
                    class="text-sm font-medium text-base-100"
                    for="package_type"
                >Select Primary Price Category</label
                >
                <span
                    class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                >
                    <HelpToolSvg />
                    <ToolTip
                        class="!z-[99999]"
                        :centerMode="true"
                        :bottomMode="true"
                    >You can define how the tour is priced — per person, per car, per boat, etc. Select the option that best reflects your main pricing method for this tour.
To create price categories, go to Dashboard → Tour Settings → Price Category.</ToolTip
                    >
                </span>
            </div>
            <div class="basis-[399px]">
                <v-select
                    v-model="useTrip.primaryPriceCategorySlug"
                    :options="useTrip.priceCategories"
                    class="w-full  text-sm"
                    placeholder="Select  category"
                    label="name"
                    :reduce="(category) => category.slug"
                >
                    <template #no-options>
                        <span></span>
                    </template>
                </v-select>
            </div>
        </div>


        <TripSinglePackage
            v-show="packageStore.packageType === 'single'"
            ref="singlePackageRef"
            :priceError="priceError"
        />
        <TripMultiPackage
            v-show="packageStore.packageType === 'multiple'"
            ref="multiPackageRef"
            :priceError="priceError"
        />

        <div class="border-b border-base-30 mt- my-6"></div>
        <TripDepositAmout
            v-model:depositType="useTrip.depositType"
            v-model:depositValue="useTrip.depositValue"
            v-model:globalDepositValue="globalDepositValue"
            :currency="packageStore.currency"
            :priceError="priceError"
            :isDepositPaymentEnabled="
                store.companyProfile.accept_deposit_payment
            "
            :hasDepositPaymentFeature="
                useAuth.user.plansAndUsages.deposit_payment
            "
        />
    </div>
</template>
