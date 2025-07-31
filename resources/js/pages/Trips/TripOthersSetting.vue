<script setup lang="ts">
import Editor from "@/components/Editor.vue";

import { useTripStore } from "@/store/useTripStore";
import { createToaster } from "@/toast";
import { storeToRefs } from "pinia";
import { useRouter } from "vue-router";
import { checkTripExists, updateTripOtherInfo } from "@/services/trip";
import { onMounted, onUnmounted, watch } from "vue";
import { useEventBus } from '@/eventBus';
import { getAllTools } from "@/editorjs/editorTools.ts";
import moment from "moment";
import { safeTripSave } from "@/utils/tripDataLoader";
import TripLoader from "@/components/TripLoader.vue";

const toast = createToaster();
const router = useRouter();
const tripStore = useTripStore();
const { generalTrip, tripCheckerStack } = storeToRefs(tripStore);
const { emitEvent, onEvent,offEvent } = useEventBus();
const emits = defineEmits<{
    (event: "saved", menu: string);
}>();

const saveNote = (note) => {
    generalTrip.value.other_info = note;
};

onMounted(() => {
    onEvent('tripChangeEventHandler', async (data) => {
        if(data.component== 'TripOthersSetting'){
            await safeTripSave(updateOtherInfo, tripStore, "TripOthersSetting", data);
        }
      });
});

onUnmounted(async () => {
    offEvent('tripChangeEventHandler');
    if (!tripCheckerStack.value.is_back) {
        await safeTripSave(updateOtherInfo, tripStore, "TripOthersSetting", {is_toster:false});
    }
});

const checkIfTripExists = async (slug = "") => {
    try{
        const response = await checkTripExists(slug);
        if (response.status === 200) {
            await router.push({
                name: "trips-edit",
                params: {
                    slug: generalTrip.value.slug,
                },
            });
        }
    }catch (error) {
        console.log(error);
    }
};
const updateOtherInfo = async (payload:any) => {
    let showToast = true;
    let isCatchError = false;
    try {
        const form = new FormData();
        form.append("other_info", JSON.stringify(generalTrip.value.other_info));
        let is_updated = false;
        if(typeof payload=='object'){
            const objectKeys = Object.keys(payload);
            showToast = objectKeys.includes('is_toster')?payload.is_toster:true;
            form.append("is_published", objectKeys.includes('is_published')?payload.is_published:tripCheckerStack.value.is_published);
            is_updated = objectKeys.includes('is_updated')?payload.is_updated:is_updated;
            form.append("published_on", objectKeys.includes('published_on')?payload.published_on:generalTrip.value.published_on?moment(generalTrip.value.published_on).format('YYYY-MM-DD'):'');
        }
        const response = await updateTripOtherInfo(tripStore.getOldSlug, form);
        tripStore.setOldSlug(generalTrip.value.slug);
        tripStore.setInitialTripSaved();
        tripStore.markTripAsSaved();
        if(!is_updated){
            checkIfTripExists(generalTrip.value.slug);
        }
    } catch (error) {
        isCatchError=true
        toast.error("Unable to save other info");
    }
    if (showToast && !isCatchError) {
        emitEvent('tripSavedEventHandler');
    }
};
watch(
    generalTrip,
    () => {
        emitEvent("trip-detail-event-handler",{type:"others", blocks: generalTrip.value?.other_info?.blocks });
    },
    { deep: true },
);
const selectedEditorTools = getAllTools(["nestedList"]);
</script>
<template>
    <!-- Trip Loader Component -->
    <TripLoader
        :data-loading="tripCheckerStack.data_loading"
        :draft-loading="tripCheckerStack.draft_loading"
        :save-loading="tripCheckerStack.save_loading"
        :show-overlay="true"
        :show-inline="true"
    />
    
    <div class="general-editor">
        <Editor
          :note="generalTrip.other_info"
          class=""
          @save-note="saveNote"
          :tools="selectedEditorTools"
          :galleryImageTool="true"
          :reusableBlock="true"
        />

        <!-- <Button classes="py-[7px] px-6 px-6 mt-8" @click="updateOtherInfo">
            Save
        </Button> -->
    </div>
</template>

