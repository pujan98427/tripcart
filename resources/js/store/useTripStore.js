import axios from 'axios';
import { defineStore } from 'pinia';
import { computed, ref } from 'vue';

export const useTripStore = defineStore('useTripStore', () => {
    /**
     * General Trip
     */
    const oldSlug = ref('');

    const generalTrip = ref({
        name: '',
        slug: '',
        duration_value_day: null,
        duration_type: 'Day',
        age_range: [20, 40],
        destinations: [],
        activities: [],
        video_url: '',
        description: '',
        itinerary_title: 'Itinerary',
        is_active: '1',
    });

    const getGeneralTripSlug = computed(() => {
        return generalTrip.value.slug;
    });

    const setOldSlug = (slug) => {
        oldSlug.value = slug;
    }

    const getOldSlug = computed(() => {
        return oldSlug.value;
    });

    /**
     * Itineraries
     */
    const itinerariesList = ref([
        {
            key: 1,
            index: 0,
            day: '',
            title: '',
            description: '',
            accommodation: '',
            meals: [],
        },
    ]);

    /**
     * Includes & Excludes
     */
    const includesExcludes = ref({
        includes_title: '',
        includes_list: '',
        excludes_title: '',
        excludes_list: '',
    });

    /**
     * Map
     */
    const map = ref({
        title: '',
        iframe: '',
    });

    const saveGeneralTrip = (data) => {};
    /**
     * FAQ
     */
    const faqs = ref([
        {
            title: 'Answers to Commonly Asked Questions',
            description: '',
        },
    ]);

    function fetchFaq() {
        axios.get(`/api/v1/trip/${generalTrip.value.slug}/faqs`);
    }

    function saveFaq() {
        return new Promise(async (resolve, reject) => {
            try {
                const response = await axios.post(
                    `/api/v1/trip/${generalTrip.value.slug}/faqs`,
                    {
                        faqs: faqs.value,
                    },
                );

                resolve(true);
            } catch (error) {
                reject(error);
            }
        });
    }

    /**
     * Pricing
     */
    const pricing = ref([]);

    function savePricing() {
        return new Promise(async (resolve, reject) => {
            try {
                const response = await axios.post(
                    `/api/v1/trip/${generalTrip.value.slug}/prices`,
                    {
                        prices: pricing.value,
                    },
                );

                resolve(true);
            } catch (error) {
                reject(error);
            }
        });
    }

    /**
     * TRIP INFO
     */
    const infos = ref([
        {
            name: '',
            id: '',
            value: '',
            order: '',
            slug: '',
            type: '',
        },
    ]);

    function fetchInfos() {
        let slug = generalTrip.value.slug
            ? generalTrip.value.slug
            : 'dasia-senger';
        axios.get(`/api/v1/trip/${slug}/get-trip-info`).then((response) => {
            infos.value = response.data.data;
        });
    }

    function saveInfo() {
        let slug = generalTrip.value.slug
            ? generalTrip.value.slug
            : 'dasia-senger';
        return new Promise(async (resolve, reject) => {
            try {
                const response = await axios.post(
                    `/api/v1/trip/${slug}/save-trip-info`,
                    {
                        infos: infos.value,
                    },
                );

                resolve(true);
            } catch (error) {
                reject(error);
            }
        });
    }

    return {
        generalTrip,
        getGeneralTripSlug,
        itinerariesList,
        includesExcludes,
        faqs,
        map,
        saveFaq,
        oldSlug,
        setOldSlug,
        getOldSlug,
        pricing,
        savePricing,
        infos,
        saveInfo,
        fetchInfos,
    };
});
