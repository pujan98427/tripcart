import { defineStore } from "pinia";
import { ref } from "vue";
import { fetchPackages, fetchPackageType, getCurrency, getDepositAmount } from "@/services/trip";
import { getFeature } from "@/services/features";

export const usePackageStore = defineStore("package", () => {
    // State
    const packageType = ref("");
    const singlePackageLoaded = ref(false);
    const multiplePackageLoaded = ref(false);
    const currency = ref([]);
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
            const response = await getCurrency();
            let currencies = response.data;

            if (userCurrency) {
                currencies.map((data) => {
                    if (data.symbol === userCurrency) {
                        currency.value = data.code.toUpperCase() + " " + data.symbol;
                    }
                });
            }
        } catch (error) {
            console.error("Error fetching currency:", error);
        }
    };

    const initializePackageType = async (tripSlug)  => {
        if(packageType.value) {
            return;
        }
        const response = await fetchPackageType(tripSlug);
        // Check if trip has multiple packages
        if (response.data.data.type === "multiple") {
            packageType.value = "multiple";
        } else {
            packageType.value = "single";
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
        singlePackageLoaded,
        multiplePackageLoaded,

        // Actions
        fetchCurrency,
        fetchFeatures,
        fetchDepositAmount,
        setOldDepositData,
        initializePackageType,
        getPackages
    };
});
