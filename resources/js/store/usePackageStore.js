import { defineStore } from "pinia";
import { ref } from "vue";
import { fetchPackages, fetchTripPriceOtherInfo, getDepositAmount } from "@/services/trip";
import { getFeature } from "@/services/features";
import { useTripStore } from "@/store/useTripStore.js";

export const usePackageStore = defineStore("package", () => {
    // State
    const packageType = ref("");
    const currency = ref("");
    const packages = ref([]);
    const groupSizeDiscountEnabled = ref(false);
    const depositType = ref("");
    const depositValue = ref("");
    const globalDepositValue = ref("");
    const oldDepositData = ref({
        type: "",
        value: ""
    });

    // Actions
    const getPackages = async (tripSlug) => {
        try {
            const response = await fetchPackages(tripSlug);
            packages.value = response.data;
        } catch (error) {
            console.error("Error fetching package:", error);
        }
    };
    const fetchCurrency = async (userCurrency) => {
        try {
            currency.value = userCurrency;
        } catch (error) {
            console.error("Error fetching currency:", error);
        }
    };

    const initializePackageType = async (tripSlug) => {
        // if (packageType.value) {
        //     return;
        // }
        const response = await fetchTripPriceOtherInfo(tripSlug);
        if (response.status === 200){
            packageType.value = response.data.data.type;
            const tripStore = useTripStore();
            tripStore.setPrimaryPriceCategorySlug(response.data.data.primary_trip_price_category_slug);
        }
    };

    const fetchFeatures = async () => {
        try {
            const response = await getFeature();
            groupSizeDiscountEnabled.value = response.data.is_feature_enabled.group_size;
        } catch (error) {
            console.error("Error fetching features:", error);
        }
    };

    const fetchDepositAmount = async (slug) => {
        try {
            const response = await getDepositAmount(slug);
            const data = response.data.data;
            depositType.value = data.deposit_type;
            depositValue.value = data.deposit_value;
            globalDepositValue.value = data.global_deposit_value;
            setOldDepositData(data.deposit_type, data.deposit_value);
        } catch (error) {
            console.error("Error fetching deposit amount:", error);
        }
    };

    const setOldDepositData = (type, value) => {
        oldDepositData.value = {
            type,
            value
        };
    };

    return {
        // State
        packageType,
        currency,
        packages,
        groupSizeDiscountEnabled,
        depositType,
        depositValue,
        globalDepositValue,
        oldDepositData,

        // Actions
        fetchCurrency,
        fetchFeatures,
        fetchDepositAmount,
        setOldDepositData,
        initializePackageType,
        getPackages
    };
});
