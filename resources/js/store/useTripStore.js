import { computed,watch, ref } from "vue";

import axios from "axios";
import { defineStore } from "pinia";
import { useAuthStore } from "@/store/useAuthStore";
import { useRoute, useRouter } from 'vue-router';
export const useTripStore = defineStore("useTripStore", () => {
    /**
     * Initial trip while creating
     */
    const router = useRouter();
    const route = useRoute();
    const initialTrip = ref(true);
    const tripCheckerStack = ref({
        slug: "",
        is_published: false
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
        is_published: false,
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

    function saveFaq(is_published='') {
        return new Promise((resolve, reject) => {
            let payload = {
                faqs: faqs.value,
                title: faqTitle.value,
            }
            if(is_published){
                payload = {...payload,is_published:is_published}
            }
            axios
                .post(`/trip/${oldSlug.value}/faqs`, payload)
                .then((response) => resolve(response))
                .catch((error) => reject(error));
        });
    }

    /**
     * Pricing
     */
    const pricing = ref([]);

    function savePricing(is_published='') {
        return new Promise((resolve, reject) => {
            let payload = {
                pricing: pricing.value.filter((p) => p.sellingPrice)                
            }
            if(is_published){
                payload = {...payload,is_published: is_published} 
            }
            axios
                .post(`/trip/${oldSlug.value}/prices`, payload)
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

    function saveInfo(is_published='') {
        return new Promise((resolve, reject) => {
            let payload = {
                infos: infos.value,
            };
            if(is_published){
                payload = {...payload,is_published: is_published} 
            }
            try {
                axios.post(`/trip/${oldSlug.value}/save-trip-info`, payload);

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
            is_published: false,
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
                .get("/travel/swift/price-categories")
                .then((response) => {
                    priceCategories.value = response.data.data;
                })
                .catch((error) => {});
        }
    }

    watch(() => generalTrip.value, (trip) => {
        if (trip?.slug) {
            tripCheckerStack.value.slug = trip.slug;
            tripCheckerStack.value.is_published = trip.is_published;
            console.log('tripCheckerStack : ', route.name, tripCheckerStack.value);
        }
    });
    
    return {
        isInitialTrip,
        setInitialTripSaved,
        isTripSaved,
        markTripAsSaved,
        generalTrip,
        getGeneralTripSlug,
        tripCheckerStack,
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
