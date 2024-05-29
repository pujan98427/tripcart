<script setup lang="ts">
import Button from '@/components/Button.vue';
import Editor from '@/components/Editor.vue';
import { useTripStore } from '@/store/useTripStore';
import { createToaster } from '@/toast';
import { storeToRefs } from 'pinia';
import TheSectionHeader from '@/pages/Trips/components/TheSectionHeader.vue';
import {useRouter} from "vue-router";
import { updateTripOtherInfo } from "@/services/trip";

const toast = createToaster();
const router = useRouter();
const tripStore = useTripStore();
const { generalTrip } = storeToRefs(tripStore);

const emits = defineEmits<{
    (event: 'saved', menu: string);
}>();

function saveOthers(): void {
    emits('saved', 'CycleComplete');
}

const saveNote = (note) => {
    generalTrip.value.other_info = note;
};

const saveChangedData = () => {
    updateOtherInfo(false);
}

const updateOtherInfo = async (showToast = true) => {
    if (!tripStore.isTripSaved) {
        toast.warning('Please save the tour first');
        return;
    }
    try{
        const form = new FormData();
        form.append('other_info', JSON.stringify(generalTrip.value.other_info));
        const response = await updateTripOtherInfo(tripStore.getOldSlug, form);
        tripStore.setOldSlug(generalTrip.value.slug);
        tripStore.setInitialTripSaved();
        tripStore.markTripAsSaved();

        if(showToast){
            saveOthers();
            toast.success('Saved successfully');
        }
    }catch (error) {
        toast.error('Unable to save other info');
    }
};
</script>
<template>
    <div>
        <the-section-header @saveChangedData="saveChangedData">Others</the-section-header>
        <div class="border-b border-base-30 mt-4 mb-6"></div>

            <Editor
                :note="generalTrip.other_info"
                class=""
                @save-note="saveNote"
            />


        <Button classes="py-[7px] px-6 px-6 mt-8" @click="updateOtherInfo">
            Save
        </Button>
    </div>
</template>
