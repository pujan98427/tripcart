<script setup lang="ts">
import Editor from "@/components/Editor.vue";

import { useTripStore } from "@/store/useTripStore";
import { createToaster } from "@/toast";
import { storeToRefs } from "pinia";
import { useRouter } from "vue-router";
import { checkTripExists, updateTripCustomTourSetting,fetchCustomTourSetting } from "@/services/trip";
import { onMounted, onUnmounted, watch } from "vue";
import { useEventBus } from '@/eventBus';
import { getAllTools } from "@/editorjs/editorTools.ts";
import { withDataLoading, safeTripSave } from "@/utils/tripDataLoader";
import TripLoader from "@/components/TripLoader.vue";
import moment from "moment";
import { computed, ref } from "vue";

const toast = createToaster();
const router = useRouter();
const tripStore = useTripStore();
const { generalTrip, tripCheckerStack } = storeToRefs(tripStore);
const { emitEvent, onEvent,offEvent } = useEventBus();
const emits = defineEmits<{
    (event: "saved", menu: string);
}>();

const props = defineProps({
    currentSection: {
        type: String,
        required: true,
    },
});

const custom_description = ref('');
const loading = ref(true);
const currentSection = computed(() => {
    if (!props.currentSection) return 'default';
    return props.currentSection.replace('CustomTourSetting-', '');
});

const saveNote = (note) => {
    custom_description.value = note;
};
onMounted(async () => {
    onEvent('tripChangeEventHandler', async (data) => {
        if(data.component== 'CustomTourSetting'){
            await safeTripSave(updateCustomTourSetting, tripStore, "CustomTourSetting", data);
        }
      });
    fetchCustomTourData(currentSection.value,generalTrip.value.id);
});
onUnmounted(async () => {
    offEvent('tripChangeEventHandler');
    if (!tripCheckerStack.value.is_back) {
        await safeTripSave(updateCustomTourSetting, tripStore, "CustomTourSetting", {is_toster:false});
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
const updateCustomTourSetting = async (payload:any) => {
    let showToast = true;
    let isCatchError = false;
    try {
        const form = new FormData();
        form.append("custom_tour_setting", JSON.stringify(custom_description.value));
        let is_updated = false;
        if(typeof payload=='object'){
            const objectKeys = Object.keys(payload);
            showToast = objectKeys.includes('is_toster')?payload.is_toster:true;
            form.append("is_published", objectKeys.includes('is_published')?payload.is_published:tripCheckerStack.value.is_published);
            is_updated = objectKeys.includes('is_updated')?payload.is_updated:is_updated;
            form.append("published_on", objectKeys.includes('published_on')?payload.published_on:generalTrip.value.published_on?moment(generalTrip.value.published_on).format('YYYY-MM-DD'):'');
        }
        const response = await updateTripCustomTourSetting(currentSection.value,generalTrip.value.id, form);
        tripStore.setOldSlug(generalTrip.value.slug);
        tripStore.setInitialTripSaved();
        tripStore.markTripAsSaved();
        if(!is_updated){
            checkIfTripExists(generalTrip.value.slug);
        }
    } catch (error) {
        isCatchError=true
        toast.error("Unable to save custom tour setting");
    }
    if (showToast && !isCatchError) {
        emitEvent('tripSavedEventHandler');
    }
};

const fetchCustomTourData = async (tourTabId:string,tripId:string) => {
    loading.value = true;
    try {
        await withDataLoading(async () => {
            const response = await fetchCustomTourSetting(tourTabId,tripId);
            custom_description.value = response.data.data.customTourTab?JSON.parse(response.data.data.customTourTab.description):null;
        }, tripStore);
    } catch (error) {
        console.error("Error fetching custom tour data:", error);
    } finally {
        loading.value = false;
    }
}
watch(
    generalTrip,
    () => {
        emitEvent("trip-detail-event-handler",{
            type: "custom-tour-setting",
            blocks: generalTrip.value?.custom_tour_setting?.[currentSection.value]?.blocks,
            sectionTitle: currentSection.value
        });
    },
    { deep: true },
);
watch(
    currentSection,
    (newValue, oldValue) => {
        if(newValue!=oldValue){
            fetchCustomTourData(newValue,generalTrip.value.id);
        }
    },
    { deep: true }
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
    
    <div v-if="!loading">
        <Editor
          :note="custom_description"
          class=""
          @save-note="saveNote"
          :tools="selectedEditorTools"
          :galleryImageTool="true"
          :reusableBlock="true"
        />

    </div>
</template>
