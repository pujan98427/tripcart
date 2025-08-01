import { computed, ref, watch } from "vue";
import moment from "moment";
import { useRoute, useRouter } from "vue-router";

import axios from "axios";
import { defineStore } from "pinia";
import { useAuthStore } from "@/store/useAuthStore";
import { getTripDate } from "@/services/trip";

export const useTripStore = defineStore("useTripStore", () => {
    /**
     * Initial trip while creating
     */
    const router = useRouter();
    const route = useRoute();
    const initialTrip = ref(true);
    const primaryPriceCategorySlug = ref(null);
    const tripCheckerStack = ref({
        slug: "",
        current_slug: "",
        is_back: false,
        is_published: false,
        is_sticky: false,
        draft_loading: false,
        save_loading: false,
        data_loading: false, // New loading state for initial data fetching
    });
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
        type: "single day",
        name: "",
        slug: "",
        tripLink: "",
        duration_value_day: "1",
        hours: "",
        minutes: "",
        duration_type: "Day",
        age_range: [10, 70],
        destinations: [],
        activities: [],
        video_url: "",
        description: "",
        excerpt: "",
        difficulty_level: "",
        itinerary_title: "Itinerary",
        is_active: "1",
        is_published: false,
        is_sticky: false,
        images: [],
        selectedImages: [],
        other_info: "",
        bufferTime: {
            time: "",
            duration: "day",
        },
        tour_label: "",
        is_deposit_amount_enabled: true,
        custom_category: [],
        altitude_chart_desc: "",
        published_on: "", // Add missing property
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
            id: "",
            key: 1,
            index: 0,
            day: "",
            title: "",
            description: "",
            accommodation: "",
            info:{},
            altitude_chart: {
                indicator: "",
                locations: [{ name: "", altitude: "", altitude_unit: ""}]
            },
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
        inclusion_type: "custom",
        exclude_type: "custom",
        predefined_includes: [],
        predefined_excludes: [],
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

    const globalFaqs = ref([]);
    const selectedGlobalFaqs = ref([]);

    function saveFaq() {
        return new Promise((resolve, reject) => {
            axios
                .post(`/trip/${oldSlug.value}/faqs`, {
                    faqs: faqs.value,
                    title: faqTitle.value,
                    is_published: tripCheckerStack.value.is_published,
                    published_on: generalTrip.value.published_on ? moment(generalTrip.value.published_on).format("YYYY-MM-DD") : "",

                })
                .then((response) => resolve(response))
                .catch((error) => reject(error));
        });
    }

    /**
     * Reviews
     */
    const reviews = ref({
        show_review: true,
        reviews: [],
        selected_reviews: [],
    });
    /**
     * Pricing
     */
    const pricing = ref([]);
    const depositType = ref("percent");
    const depositValue = ref("");

    function savePricing() {
        return new Promise((resolve, reject) => {
            const formData = {
                pricing: pricing.value.filter((p) => (p.sellingPrice)),
                is_published: tripCheckerStack.value.is_published,
                deposit_type: depositType.value,
                deposit_value: depositValue.value,
                published_on: generalTrip.value.published_on ? moment(generalTrip.value.published_on).format("YYYY-MM-DD") : "",
                is_deposit_amount_enabled: generalTrip.value.is_deposit_amount_enabled,
                primary_price_category_slug: primaryPriceCategorySlug.value
            };

            axios
                .post(`/trip/${oldSlug.value}/prices`, formData)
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
            .get(`/trip/${oldSlug.value}/get-trip-info`)
            .then((response) => {
                infos.value = response.data.data;
            });
    }

    async function fetchDates(){
        const response = await getTripDate(oldSlug.value);
        dates.value = response.data?.data;
    }

    async function saveInfo() {
        return await axios.post(`/trip/${oldSlug.value}/save-trip-info`, {
            infos: infos.value,
            is_published: tripCheckerStack.value.is_published,
            published_on: generalTrip.value.published_on ? moment(generalTrip.value.published_on).format("YYYY-MM-DD") : "",
        });
    }


    /**
     * Trip dates
     */
    const dates = ref([]);

    function $reset() {
        initialTrip.value = true;
        primaryPriceCategorySlug.value = null;
        tripSaved.value = false;
        oldSlug.value = "";
        generalTrip.value = {
            type: "single day",
            name: "",
            slug: "",
            tripLink: "",
            duration_value_day: "1",
            hours: "",
            minutes: "",
            duration_type: "Day",
            age_range: [10, 70],
            destinations: [],
            activities: [],
            video_url: "",
            description: "",
            excerpt: "",
            difficulty_level: "",
            itinerary_title: "Itinerary",
            is_active: "1",
            is_published: false,
            is_sticky: false,
            images: [],
            selectedImages: [],
            other_info: "",
            bufferTime: {
                time: "",
                duration: "day",
            },
            tour_label: "",
            is_deposit_amount_enabled: true,
            custom_category: [],
            altitude_chart_desc: "",
            published_on: "",
        };
        itinerariesList.value = [
            {
                id: "",
                key: 1,
                index: 0,
                day: "",
                title: "",
                description: "",
                accommodation: "",
                info:{},
                altitude_chart: {
                    indicator: "",
                    locations: [{ name: "", altitude: "", altitude_unit: ""}]
                },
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
        reviews.value = {
            show_review: true,
            reviews: [],
            selected_reviews: [],
        };
        faqs.value = [
            {
                title: "",
                description: "",
                type: "faq",
            },
        ];
        globalFaqs.value = [];
        selectedGlobalFaqs.value = [];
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


    function $resetLoading(){
        tripCheckerStack.value.draft_loading = false;
        tripCheckerStack.value.save_loading = false;
        tripCheckerStack.value.data_loading = false;
    }

    const priceCategories = ref([]);

    function fetchCategories(immediate = false) {
        if (immediate || priceCategories.value.length < 1) {
            axios
                .get("/travel/swift/price-categories")
                .then((response) => {
                    priceCategories.value = response.data.data;
                })
                .catch((error) => { 
                    console.error("Error fetching categories:", error);
                });
        }
    }

    watch(() => generalTrip.value, (trip) => {
        if (trip?.slug) {
            tripCheckerStack.value.slug = trip.slug;
            tripCheckerStack.value.current_slug = trip.slug;
            tripCheckerStack.value.is_published = trip.is_published;
        }
    });

    const setPrimaryPriceCategorySlug = (slug) => {
        primaryPriceCategorySlug.value = slug;
    };

    return {
        isInitialTrip,
        primaryPriceCategorySlug,
        setInitialTripSaved,
        isTripSaved,
        markTripAsSaved,
        generalTrip,
        getGeneralTripSlug,
        tripCheckerStack,
        $resetLoading,
        itinerariesList,
        includesExcludes,
        faqs,
        globalFaqs,
        selectedGlobalFaqs,
        map,
        reviews,
        faqTitle,
        saveFaq,
        oldSlug,
        setOldSlug,
        getOldSlug,
        pricing,
        depositType,
        depositValue,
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
        fetchDates,
        setPrimaryPriceCategorySlug,
    };
});
