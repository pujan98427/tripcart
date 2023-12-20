import { defineStore } from 'pinia';
import { computed, ref } from 'vue';
import axios from "axios";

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
        destinations: [],
        activities: [],
        video_url: '',
        description: '',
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
    const faqs = ref([]);

    function fetchFaq() {
        axios.get(`/api/v1/trip/${generalTrip.value.slug}/faqs`)
          .then((data) => {

          })
          .catch((error) => {

          });
    }

    function saveFaq() {
        axios
            .post(`/api/v1/trip/${generalTrip.value.slug}/faqs`, {
                faqs: faqs.value,
            })
            .then((response) => {
                console.log(response);
            })
            .catch((error) => {
                console.log(error);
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
    };
});
