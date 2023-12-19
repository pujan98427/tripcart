import { defineStore } from 'pinia';
import { computed, ref } from 'vue';

export const useTripStore = defineStore('useTripStore', () => {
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
        return generalTrip.value.slug
    });

    const itinerariesList = ref([
        {key: 1, index: 0, day: '', title: '', description: '', accommodation: '', meals: []}
    ]);

    const includesExcludes = ref({
        includes_title: '',
        includes_list: '',
        excludes_title: '',
        excludes_list: '',
    });
  
    const saveGeneralTrip = (data) => {};
    /**
     * FAQ
     */
    const faqs = ref([]);

    return {
        generalTrip,
        getGeneralTripSlug,
        itinerariesList,
        includesExcludes,
        faqs,
    }
});