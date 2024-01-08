import axios from 'axios';
import { defineStore } from 'pinia';
import { computed, ref } from 'vue';

export const useTripStore = defineStore('useTripStore', () => {
    /**
     * Initial trip while creating
     */
    const initialTrip = ref(true);

    const isInitialTrip = computed(() => {
        return initialTrip.value;
    });

    /**
     * Trip saved condition
     */
    const tripSaved = ref(false);

    const isTripSaved = computed(() => {
        return tripSaved.value;
    });

    function markTripAsSaved() {
        tripSaved.value = true;
    }

    function setInitialTripSaved() {
        initialTrip.value = false;
    }

    /**
     * General Trip
     */
    const oldSlug = ref('');

    const generalTrip = ref({
        name: '',
        slug: '',
        duration_value_day: '1',
        duration_type: 'Day',
        age_range: [10, 50],
        destinations: [],
        activities: [],
        video_url: '',
        description: '',
        difficulty_level: '',
        itinerary_title: 'Itinerary',
        is_active: '1',
        images: [],
        selectedImages: [],
        bufferTime: {
            time: '',
            duration: '',
        },
    });

    const getGeneralTripSlug = computed(() => {
        return generalTrip.value.slug;
    });

    const setOldSlug = (slug) => {
        oldSlug.value = slug;
    };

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
            selectedImages: [],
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
        is_image: false,
        selectedImage: null,
        originalImageId: null,
    });

    /**
     * FAQ
     */
    const faqs = ref([
        {
            title: 'Answers to Commonly Asked Questions',
            description: '',
            type: 'faq',
        },
    ]);

    function saveFaq() {
        return new Promise((resolve, reject) => {
            try {
                axios.post(`/api/v1/trip/${oldSlug.value}/faqs`, {
                    faqs: faqs.value,
                });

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
    const discounts = ref([]);

    function savePricing(discounts) {
        return new Promise((resolve, reject) => {
            try {
                axios.post(`/api/v1/trip/${oldSlug.value}/prices`, {
                    ...pricing.value[0],
                    discounts,
                });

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
        axios
            .get(`/api/v1/trip/${oldSlug.value}/get-trip-info`)
            .then((response) => {
                infos.value = response.data.data;
            });
    }

    function saveInfo() {
        return new Promise((resolve, reject) => {
            try {
                axios.post(`/api/v1/trip/${oldSlug.value}/save-trip-info`, {
                    infos: infos.value,
                });

                resolve(true);
            } catch (error) {
                reject(error);
            }
        });
    }

    /**
     * Trip dates
     */
    const dates = ref([]);

    function $reset() {
        initialTrip.value = true;
        tripSaved.value = false;
        oldSlug.value = '';
        generalTrip.value = {
            name: '',
            slug: '',
            duration_value_day: '1',
            duration_type: 'Day',
            age_range: [10, 50],
            destinations: [],
            activities: [],
            video_url: '',
            description: '',
            difficulty_level: '',
            itinerary_title: 'Itinerary',
            is_active: '1',
            images: [],
            selectedImages: [],
        };
        itinerariesList.value = [
            {
                key: 1,
                index: 0,
                day: '',
                title: '',
                description: '',
                accommodation: '',
                meals: [],
                selectedImages: [],
            },
        ];
        map.value = {
            title: '',
            iframe: '',
            is_image: false,
            selectedImage: null,
            originalImageId: null,
        };
        faqs.value = [
            {
                title: 'Answers to Commonly Asked Questions',
                description: '',
                type: 'faq',
            },
        ];
        pricing.value.length = 0;
        discounts.value.length = 0;
        infos.value = [
            {
                name: '',
                id: '',
                value: '',
                order: '',
                slug: '',
                type: '',
            },
        ];
        dates.value.info.length = 0;
    }

    return {
        isInitialTrip,
        setInitialTripSaved,
        isTripSaved,
        markTripAsSaved,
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
        discounts,
        savePricing,
        infos,
        saveInfo,
        fetchInfos,
        dates,
        $reset,
    };
});
