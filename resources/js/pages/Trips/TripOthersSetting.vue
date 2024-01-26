<script setup lang="ts">
import Button from '@/components/Button.vue';
import ButtonOutline from '@/components/ButtonOutline.vue';
import Editor from '@/components/Editor.vue';
import { useTripStore } from '@/store/useTripStore';
import HorizontalDotSvg from '@/svgs/HorizontalDotSvg.vue';
import { createToaster } from '@/toast';
import axios, { AxiosError, AxiosResponse } from 'axios';
import { storeToRefs } from 'pinia';

const toast = createToaster();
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
const updateOtherInfo = () => {
    if (!tripStore.isTripSaved) {
        toast.warning('Please save the trip first');
        return;
    }
    const form = new FormData();
    form.append('other_info', JSON.stringify(generalTrip.value.other_info));
    axios({
        method: 'POST',
        url: `/api/v1/trips/${tripStore.getOldSlug}/store_other_info`,
        data: form,
    })
        .then((response: AxiosResponse) => {
            tripStore.setOldSlug(generalTrip.value.slug);
            tripStore.setInitialTripSaved();
            tripStore.markTripAsSaved();

            toast.success('Saved successfully');
            saveOthers();
        })
        .catch((error: AxiosError) => {
            toast.error('Unable to save other info');
        });
};
</script>
<template>
    <div>
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl text-base-90">Others</h2>
            <div class="flex items-center justify-end gap-4">
                <Button classes="py-[6px] px-6 ">Publish</Button>
                <ButtonOutline classes="py-[6px] px-6 ">Draft</ButtonOutline>
                <span class="text-base-50 border-l border-base-30 pl-4">
                    <HorizontalDotSvg />
                </span>
            </div>
        </div>
        <div class="  ">
            <Editor
                :note="generalTrip.other_info"
                class=""
                @save-note="saveNote"
            />
        </div>

        <Button classes="py-[7px] px-6 px-6 mt-8" @click="updateOtherInfo">
            Save & Continue
        </Button>
    </div>
</template>
