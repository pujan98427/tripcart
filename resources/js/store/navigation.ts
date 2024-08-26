import { ref } from "vue";

import { defineStore } from "pinia";
import axios from "axios";

export const useNavigationStore = defineStore("useNavigationStore", () => {
    const navigations = ref<Array<NavigationType>>([]);

    // Actions
    const dispatchGetNavigation = () => {
        // eslint-disable-next-line no-undef
        axios.get("/api/v1/navigations")
            .then((res: ) => {
                navigations.value = res;
            })
            .catch(() => {});
    };

    return {
        dispatchGetNavigation,
    };
});
