import { ref } from "vue";
import { defineStore } from "pinia";

export const apiResourceStatus = defineStore("apiResourceStatus", () => {
    const hitList = ref([]);
    function keepHit(key, payload) {
        let state = payload.state
        let timeout = payload.timeout
        setTimeout(()=>{
            const index = hitList.value.findIndex(item => item.key === key);
            if (index !== -1) {
                hitList.value[index].state = state;
            } else {
                hitList.value.push({ key, state });
            }
        },timeout)        
    }

    function hitStatus(key) {
        const hit = hitList.value.find(item => item.key === key);
        return hit ? hit.state : false;
    }

    return {
        hitList,
        keepHit,
        hitStatus
    };
});
