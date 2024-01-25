<script setup lang="ts">
import Button from '@/components/Button.vue';
import ButtonOutline from '@/components/ButtonOutline.vue';
import IconList from '@/components/IconList.vue';
import Input from '@/components/Input.vue';
import HorizontalDotSvg from '@/svgs/HorizontalDotSvg.vue';
import Modal from '@/components/Modal.vue';
import ValidationError from '@/components/ValidationError.vue';
import { useTripStore } from '@/store/useTripStore.js';
import AddSvg from '@/svgs/AddSvg.vue';
import { createToaster } from '@/toast';
import axios, { AxiosError, AxiosResponse } from 'axios';
import { storeToRefs } from 'pinia';
import { onMounted, ref } from 'vue';

const toast = createToaster();
const useTrip = useTripStore();

interface Info {
    id?: number;
    name: string;
    type: string;
    value?: string;
    order?: string;
    slug: string;
}

const { infos }: Info = storeToRefs(useTrip);
const newTripInfoModal = ref(false);
onMounted(() => {
    useTrip.fetchInfos();
});

interface InfoError {
    value?: Array<string>;
    order?: Array<string>;
}

const dragConfig = {
    animation: 200,
    group: 'description',
    disabled: false,
    ghostClass: 'ghost',
    handle: '.info-drag',
};
const infoError = ref<Array<InfoError>>([]);

/**
 * Infos error method
 */
function errorMessage(index: number, field: string): Array<string | null> {
    if (infoError.value[`infos.${index}.${field}`]) {
        return infoError.value[`infos.${index}.${field}`];
    }
    return [];
}

const emits = defineEmits<{
    (event: 'saved', menu: string);
}>();

function save(): void {
    if (!useTrip.isTripSaved) {
        toast.warning('Please save the trip first');
        return;
    }
    infoError.value = [];
    useTrip
        .saveInfo()
        .then((response) => {
            toast.success('Infos saved successfully');
            emits('saved', 'TripMapSetting');
        })
        .catch((error) => {
            if (error.response.status === 422) {
                toast.error('Please, validate your data before saving');
                infoError.value = error.response.data.errors;
            } else {
                toast.error('Unable to save Trip Info.');
            }
        });
}
function toggleTripInfoModal() {
    newTripInfoModal.value = !newTripInfoModal.value;
}
function closeModal() {
    document.body.classList.remove('overflow-hidden');
    newTripInfoModal.value = false;
}
interface newInfoInterface {
    name?: string;
    icon?: string;
}
const newInfo = ref<newInfoInterface>({
    name: '',
    icon: '',
});
interface infoValidationErrorsInterface {
    name: Array<string>;
    icon: Array<string>;
}
const infoValidationErrors = ref<infoValidationErrorsInterface>({
    name: [],
    icon: [],
});
const createTripInfo = (): void => {
    infoValidationErrors.value = [];
    axios
        .post(`/api/v1/trip/create-trip-infos/${useTrip.getOldSlug}`, {
            ...newInfo.value,
        })
        .then((response: AxiosResponse) => {
            toast.success('Added successfully');
            infos.value.push(response.data.data);
            closeModal();
            newInfo.value = {};
        })
        .catch((error: AxiosError) => {
            toast.error('Please, validate your data before saving');
            infoValidationErrors.value = error.response.data.errors;
        });
};
const globalInfos = ref([
    'age-range',
    'destination',
    'group-size',
    'activities',
    'difficulty',
    'best-seasons',
]);
</script>
<template>
    <div class="">
        <div class=" ">
            <div class=" ">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-xl text-base-90 ">Trip Info</h2>
                    <div class="flex items-center justify-end gap-4 ">
                        <Button classes="py-[6px] px-6 " >Publish</Button>
                    <ButtonOutline classes="py-[6px] px-6 " >Draft</ButtonOutline>
                    <span class="text-base-50  border-l border-base-30 pl-4">
                        <HorizontalDotSvg />
                    </span>
                </div> 
                </div>
                <div class="border-b border-base-20 mb-4"></div>
            </div>
            <div
                v-if="infos.length"
                class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-6"
            >
                <div
                    class="flex flex-col md:flex-row gap-4 w-full"
                    v-for="(info, index) in infos"
                    :key="index"
                >
                    <div class="basis-[248px] inline-flex items-center gap-1.5">
                        <label
                            for="name"
                            class="text-sm font-semibold text-base-100"
                        >
                            <i
                                :class="`fas fa-${info.trip_info.icon}`"
                                v-if="info.trip_info && info.trip_info.icon"
                            ></i>
                            {{ info.name }}</label
                        >
                    </div>
                    <div class="flex items-center gap-4 flex-1">
                        <Input
                            v-if="globalInfos.indexOf(info.slug) === -1"
                            v-model="info.value"
                            type="text"
                            placeholder="Write you text..."
                            class="w-full"
                        />
                        <input
                            v-else
                            type="text"
                            disabled
                            placeholder="Write you text..."
                            class="rounded shadow-1 h-11 border border-base-30 w-full text-sm text-base-100 placeholder-base-40 py-2.5 px-4"
                        />
                        <ValidationError
                            :errors="errorMessage(index, 'value')"
                        />
                    </div>
                </div>
            </div>
            <ButtonOutline
                classes="py-[11px] gap-2 inline-flex  px-6  text-sm mt-6"
                button-type="button"
                @click="toggleTripInfoModal"
            >
                <span class="inline-flex">
                    <AddSvg />
                </span>
                Add TripInfo
            </ButtonOutline>
            <div class="border-b border-base-20 mt-6"></div>
            <Button classes="py-[7px] px-6 px-6 mt-8" @click="save">
                Save & Continue
            </Button>
        </div>
        <Modal
            v-if="newTripInfoModal"
            title="Add New Trip Info"
            @closeModal="closeModal"
        >
            <form @submit.prevent="createTripInfo">
                <div class="mt-4 border-t border-base-20"></div>
                <div class="space-y-4 mt-8">
                    <!-- field -->
                    <div class="flex flex-col tablet-md:flex-row gap-4">
                        <div
                            class="basis-[248px] inline-flex items-center gap-1.5"
                        >
                            <label
                                for="name"
                                class="text-sm font-semibold text-base-100"
                            >
                                Name</label
                            >
                        </div>
                        <div class="flex-1">
                            <Input
                                type="text"
                                class="text-sm font-medium flex-1"
                                placeholder="Enter info text"
                                v-model="newInfo.name"
                                id="name"
                            />
                            <ValidationError
                                :errors="infoValidationErrors.name"
                            />
                        </div>
                    </div>
                    <!-- field -->
                    <div class="flex flex-col tablet-md:flex-row gap-4">
                        <div
                            class="basis-[248px] inline-flex items-center gap-1.5"
                        >
                            <label
                                for="icon"
                                class="text-sm font-semibold text-base-100"
                            >
                                Icon</label
                            >
                        </div>
                        <div class="flex-1">
                            <IconList
                                v-model="newInfo.icon"
                                style="--vs-border-radius: 8px"
                            />
                            <ValidationError
                                :errors="infoValidationErrors.icon"
                            />
                        </div>
                    </div>
                    <div class="flex gap-4">
                        <button
                            type="submit"
                            class="px-4 py-2 bg-primary-100 rounded-2xl flex items-center justify-center text-white"
                        >
                            Create
                        </button>
                    </div>
                </div>
            </form>
        </Modal>
    </div>
</template>
