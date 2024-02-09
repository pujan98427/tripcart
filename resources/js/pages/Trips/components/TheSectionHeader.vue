<script setup lang="ts">
import Button from '@/components/Button.vue';
import HorizontalDotSvg from '@/svgs/HorizontalDotSvg.vue';
import ButtonOutline from '@/components/ButtonOutline.vue';
import { useTripStore } from '@/store/useTripStore';
import { createToaster } from '@/toast';
import axios, { AxiosError, AxiosResponse } from 'axios';
import { useRouter } from 'vue-router';

const toast = createToaster();
const useTrip = useTripStore();
const route = useRouter();

function savedAsPublished(): void {
    axios
        .post(`/api/v1/trip/${useTrip.getOldSlug}/publish`)
        .then((response: AxiosResponse) => {
            toast.success('Trip published successfully');
            useTrip.tripSaved = true;
            route.push({
                name: 'trips-list',
            });
        })
        .catch((error: AxiosError) => {
            console.log(error);
            toast.error(error.response.data.message);
        });
}

function savedAsDraft(): void {
    axios
        .post(`/api/v1/trip/${useTrip.getOldSlug}/draft`)
        .then((response: AxiosResponse) => {
            toast.success('Trip saved as draft');
            useTrip.tripSaved = true;
            route.push({
                name: 'trips-list',
            });
        })
        .catch((error: AxiosError) => {
            toast.error(error.response.data.message);
        });
}
</script>

<template>
    <div class="flex items-center justify-between">
        <h2 class="text-xl text-base-90 mb-4">
            <slot></slot>
        </h2>
        <div class="flex items-center justify-end gap-4">
            <ButtonOutline
                classes="py-[6px] px-6"
                @button-clicked="savedAsDraft"
                :disabled="!useTrip.isTripSaved"
                >Draft
            </ButtonOutline>
            <Button
                classes="py-[6px] px-6"
                @button-clicked="savedAsPublished"
                :disabled="!useTrip.isTripSaved"
                >Publish
            </Button>
            <span class="text-base-50 border-l border-base-30 pl-4">
                <HorizontalDotSvg />
            </span>
        </div>
    </div>
</template>
