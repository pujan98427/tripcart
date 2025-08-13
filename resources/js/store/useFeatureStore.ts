import { defineStore } from 'pinia';
import { ref } from 'vue';
import { getFeature, updateStatus } from '@/services/features/index';

interface EnabledFeatures {
    redirection: boolean;
    custom_script: boolean;
    custom_css: boolean;
    reCaptcha: boolean;
    group_size: boolean;
    cookie_consent: boolean;
    altitude_chart: boolean;
    itinerary_info: boolean;
    notice_bar: boolean;
    white_label: boolean;
    social_sharing: boolean;
    google_translate: boolean;
    reusable_blocks: boolean;
    travel_insurance: boolean;
    custom_checkout: boolean;
}

export const useFeatureStore = defineStore('feature', () => {
    const enabledFeatures = ref<EnabledFeatures>({
        redirection: false,
        custom_script: false,
        custom_css: false,
        reCaptcha: false,
        group_size: false,
        cookie_consent: false,
        altitude_chart: false,
        itinerary_info: false,
        notice_bar: false,
        white_label: false,
        social_sharing: true,
        google_translate: false,
        reusable_blocks: false,
        travel_insurance: false,
        custom_checkout: false,
    });

    const isLoading = ref(false);

    const fetchFeatures = async () => {
        try {
            isLoading.value = true;
            const response = await getFeature();
            enabledFeatures.value = response.data.is_feature_enabled;
        } finally {
            isLoading.value = false;
        }
    };

    const updateFeatureStatus = async (section: string, value: boolean) => {
        try {
            const response = await updateStatus({ section, value });
            return response;
        } catch (error) {
            throw error;
        }
    };

    return {
        enabledFeatures,
        isLoading,
        fetchFeatures,
        updateFeatureStatus,
    };
}); 