<script setup lang="ts">
import Button from "@/components/Button.vue";
import Editor from "@/components/Editor.vue";
import { useTripStore } from "@/store/useTripStore";
import { createToaster } from "@/toast";
import { storeToRefs } from "pinia";
import { useRouter } from "vue-router";
import { updateTripOtherInfo } from "@/services/trip";
import { onMounted, onUnmounted } from "vue";
import { useEventBus } from '@/eventBus';
import { apiResourceStatus } from "@/store/apiResourceStatus";
const apiResource = apiResourceStatus();

const toast = createToaster();
const router = useRouter();
const tripStore = useTripStore();
const { generalTrip } = storeToRefs(tripStore);
const { onEvent } = useEventBus();
const emits = defineEmits<{
    (event: "saved", menu: string);
}>();

function saveOthers(): void {
    emits("saved", "CycleComplete");
}

const saveNote = (note) => {
    generalTrip.value.other_info = note;
};
onMounted(() => {
    onEvent('tripChangeEventHandler', (data) => {
        if(data.component== 'TripOthersSetting'){
            updateOtherInfo({...data,is_toster:true});
        }
      });
});
onUnmounted(() => {
    updateOtherInfo({is_toster:false});
});
const updateOtherInfo = async (payload:any) => {
    if(apiResource.hitStatus('tour-others-update')){        
        return;
    }
    apiResource.keepHit('tour-others-update',{timeout:0,state:true})

    let showToast = true;
    if (!tripStore.isTripSaved) {
        toast.warning("Please save the tour first");
        return;
    }
    try {
        const form = new FormData();
        form.append("other_info", JSON.stringify(generalTrip.value.other_info));
        if(typeof payload=='object'){
            const objectKeys = Object.keys(payload);
            showToast = objectKeys.includes('is_toster')?payload.is_toster:true;
            form.append("is_published", objectKeys.includes('is_published')?payload.is_published:generalTrip.value.is_published);
        }
        const response = await updateTripOtherInfo(tripStore.getOldSlug, form);
        tripStore.setOldSlug(generalTrip.value.slug);
        tripStore.setInitialTripSaved();
        tripStore.markTripAsSaved();

        if (showToast) {
            saveOthers();
            toast.success("Saved successfully");
        }
        apiResource.keepHit('tour-others-update',{timeout:1500,state:false})
    } catch (error) {
        toast.error("Unable to save other info");
        apiResource.keepHit('tour-others-update',{timeout:0,state:false})
    }
};
</script>
<template>
    <div>
        <Editor :note="generalTrip.other_info" class="" @save-note="saveNote" />

        <!-- <Button classes="py-[7px] px-6 px-6 mt-8" @click="updateOtherInfo">
            Save
        </Button> -->
    </div>
</template>
