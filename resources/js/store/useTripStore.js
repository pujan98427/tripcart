import { computed, ref } from "vue";

import axios from "axios";
import { defineStore } from "pinia";
import { useAuthStore } from "@/store/useAuthStore.js";

export const useTripStore = defineStore("useTripStore", () => {
    /**
     * Initial trip while creating
     */
    const initialTrip = ref(true);
    const useAuth = useAuthStore();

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
    const oldSlug = ref("");

    const generalTrip = ref({
        name: "",
        slug: "",
        tripLink:"",
        duration_value_day: "1",
        duration_type: "Day",
        age_range: [10, 70],
        destinations: [],
        activities: [],
        video_url: "",
        description: "",
        difficulty_level: "",
        itinerary_title: "Itinerary",
        is_active: "1",
        images: [],
        selectedImages: [],
        other_info: "",
        bufferTime: {
            time: "",
            duration: "",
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
            day: "",
            title: "",
            description: "",
            accommodation: "",
            meals: [],
            selectedImages: [],
        },
    ]);

    /**
     * Includes & Excludes
     */
    const includesExcludes = ref({
        includes_title: "",
        includes_list: "",
        excludes_title: "",
        excludes_list: "",
    });

    /**
     * Map
     */
    const map = ref({
        id: "",
        title: "",
        iframe: "",
        map_type: "iframe",
        selectedImage: null,
        originalImageId: null,
    });

    /**
     * FAQ
     */
    const faqTitle = ref("FAQS");

    const faqs = ref([
        {
            title: "",
            description: "",
            type: "faq",
        },
    ]);

    function saveFaq() {
        return new Promise((resolve, reject) => {
            axios
                .post(`/api/v1/trip/${oldSlug.value}/faqs`, {
                    faqs: faqs.value,
                    title: faqTitle.value,
                })
                .then((response) => resolve(response))
                .catch((error) => reject(error));
        });
    }

    /**
     * Pricing
     */
    const pricing = ref([]);

    function savePricing() {
        pricing.value.forEach((price) => {
            if (price.sellingPrice) {
                price.sellingPrice = price.sellingPrice.replace(
                    useAuth.user.currency,
                    "",
                );
            }
            if (price.crossedPrice) {
                price.crossedPrice = price.crossedPrice.replace(
                    useAuth.user.currency,
                    "",
                );
            }
        });
        return new Promise((resolve, reject) => {
            axios
                .post(`/api/v1/trip/${oldSlug.value}/prices`, {
                    pricing: pricing.value.filter((p) => p.sellingPrice),
                })
                .then((response) => resolve(response))
                .catch((error) => reject(error));
        });
    }

    /**
     * TRIP EXTRA SERVICES
     */
    const extraService = ref([]);
    const extraServiceWithItems = ref([]);
    const selectExtraServices = ref([]);

    /**
     * TRIP INFO
     */
    const infos = ref([
        {
            name: "",
            id: "",
            value: "",
            order: "",
            slug: "",
            type: "",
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
        oldSlug.value = "";
        generalTrip.value = {
            name: "",
            slug: "",
            tripLink:"",
            duration_value_day: "1",
            duration_type: "Day",
            age_range: [10, 70],
            destinations: [],
            activities: [],
            video_url: "",
            description: "",
            difficulty_level: "",
            itinerary_title: "Itinerary",
            is_active: "1",
            images: [],
            selectedImages: [],
            other_info: "",
            bufferTime: {
                time: "",
                duration: "",
            },
        };
        itinerariesList.value = [
            {
                key: 1,
                index: 0,
                day: "",
                title: "",
                description: "",
                accommodation: "",
                meals: [],
                selectedImages: [],
            },
        ];
        includesExcludes.value = [];
        map.value = {
            id: "",
            title: "",
            iframe: "",
            map_type: "iframe",
            selectedImage: null,
            originalImageId: null,
        };
        faqs.value = [
            {
                title: "",
                description: "",
                type: "faq",
            },
        ];
        pricing.value = [];
        infos.value = [
            {
                name: "",
                id: "",
                value: "",
                order: "",
                slug: "",
                type: "",
            },
        ];
        dates.value = [];
        extraService.value = [];
        extraServiceWithItems.value = [];
        selectExtraServices.value = [];
    }

    const priceCategories = ref([]);

    function fetchCategories(immediate = false) {
        if (immediate || priceCategories.value.length < 1) {
            axios
                .get("/api/v1/travel/swift/price-categories")
                .then((response) => {
                    priceCategories.value = response.data.data;
                })
                .catch((error) => {});
        }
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
        faqTitle,
        saveFaq,
        oldSlug,
        setOldSlug,
        getOldSlug,
        pricing,
        savePricing,
        infos,
        saveInfo,
        fetchInfos,
        dates,
        priceCategories,
        fetchCategories,
        $reset,
        extraService,
        extraServiceWithItems,
        selectExtraServices,
    };
});
