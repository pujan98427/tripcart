<script setup lang="ts">
import Button from "@/components/Button.vue";
import IconList from "@/components/IconList.vue";
import Input from "@/components/Input.vue";
import Modal from "@/components/Modal.vue";
import ValidationError from "@/components/ValidationError.vue";
import { useTripStore } from "@/store/useTripStore.js";
import moment from "moment";
import AddSvg from "@/svgs/AddSvg.vue";
import { createToaster } from "@/toast";
import { storeToRefs } from "pinia";
import { onMounted,onUnmounted, ref } from "vue";
import { useRouter } from "vue-router";
import { checkTripExists, createTripInfo, getTripInfo } from "@/services/trip";
import { useEventBus } from '@/eventBus';
import { withDataLoading, safeTripSave } from "@/utils/tripDataLoader";
import TripLoader from "@/components/TripLoader.vue";

const toast = createToaster();
const router = useRouter();
const useTrip = useTripStore();
const { emitEvent, onEvent, offEvent } = useEventBus();
interface Info {
    id?: number;
    name: string;
    type: string;
    value?: string;
    order?: string;
    slug: string;
}

const { infos }: Info = storeToRefs(useTrip);
const { generalTrip,tripCheckerStack } = storeToRefs(useTrip);
const newTripInfoModal = ref(false);
onMounted(() => {
    useTrip.fetchInfos();
    getGlobaltripInfos();
    onEvent('tripChangeEventHandler', async (data) => {
        if(data.component== 'TripInfoSetting'){
            await safeTripSave(save, useTrip, "TripInfoSetting", data);
        }
      });
});
onUnmounted(async () => {
    offEvent('tripChangeEventHandler');
    if (!tripCheckerStack.value.is_back) {
        await safeTripSave(save, useTrip, "TripInfoSetting", {is_toster:false});
    }
});
interface InfoError {
    value?: Array<string>;
    order?: Array<string>;
}

const dragConfig = {
    animation: 200,
    group: "description",
    disabled: false,
    ghostClass: "ghost",
    handle: ".info-drag",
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
    (event: "saved", menu: string);
}>();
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

const getGlobaltripInfos = async () => {
    try {
        await withDataLoading(async () => {
            const response = await getTripInfo();
            // checking if any custom trip infos are added globally, if yes then pushing it to the infos as per required
            response.data.data.forEach((globalInfo) => {
                const existingInfo = infos.value.find((userTripInfo) => globalInfo.slug === userTripInfo.slug);
                if (!existingInfo) {
                    // Add the extra info that is not in infos.value
                    const newInfo = {
                        id: globalInfo.id,
                        name: globalInfo.name,
                        type: null,
                        value: null,
                        order: infos.value.length + 1,
                        slug: globalInfo.slug,
                        trip_info: {
                            id: globalInfo.id,
                            slug: globalInfo.slug,
                            name: globalInfo.name,
                            placeholder: null,
                            type: null,
                            icon: globalInfo.icon,
                        },
                    };
                    infos.value.push(newInfo);
                }
            });
        }, useTrip);
    } catch (error) {
        console.log(error);
    }
};

const save = async (payload:any): void => {
    let showToast = true;
    let is_published = tripCheckerStack.value.is_published;
    let is_updated = false;
    let isCatchError = false;
    if(typeof payload=='object'){
        const objectKeys = Object.keys(payload);
        showToast = objectKeys.includes('is_toster')?payload.is_toster:true;
        is_published = objectKeys.includes('is_published')?payload.is_published:is_published;
        is_updated = objectKeys.includes('is_updated')?payload.is_updated:is_updated;
    }
    infoError.value = [];
    const response = await useTrip
        .saveInfo()
        .then((response) => {
            if(!is_updated){
                checkIfTripExists(generalTrip.value.slug);
            }            
        })
        .catch((error) => {
            isCatchError=true;
            if (error.response.status === 422) {
                toast.error("Please, validate your data before saving");
                infoError.value = error.response.data.errors;
            } else {
                toast.error("Unable to save Tour Info.");
            }
        }).finally(() => {
            setTimeout(()=>{
                if (showToast && !isCatchError) {
                    emitEvent('tripSavedEventHandler');
                }
            },500)
        });        
}

function toggleTripInfoModal() {
    newTripInfoModal.value = !newTripInfoModal.value;
}

function closeModal() {
    document.body.classList.remove("overflow-hidden");
    infoValidationErrors.value = [];
    newInfo.value = {};
    newTripInfoModal.value = false;
}

interface newInfoInterface {
    name?: string;
    icon?: string;
}

const newInfo = ref<newInfoInterface>({
    name: "",
    icon: "",
});

interface infoValidationErrorsInterface {
    name: Array<string>;
    icon: Array<string>;
}

const infoValidationErrors = ref<infoValidationErrorsInterface>({
    name: [],
    icon: [],
});
const createTripInformation = async (): void => {
    try {
        infoValidationErrors.value = [];

        const response = await createTripInfo(useTrip.getOldSlug, {
            ...newInfo.value,
        });
        toast.success("Added successfully");
        infos.value.push(response.data.data);
        closeModal();
        newInfo.value = {};
    } catch (error) {
        toast.error("Please, validate your data before saving");
        infoValidationErrors.value = error.response.data.errors;
    }
};
const globalInfos = ref([
    "duration",
    "age-range",
    "destination",
    "group-size",
    "activities",
    "difficulty",
]);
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
    
    <div class="">
        <div class=" ">
            <div
                v-if="infos.length"
                class="grid grid-cols-1 tablet-md:grid-cols-2 gap-x-12 gap-y-6"
            >
                <div
                    class="flex flex-col md:flex-row gap-4 w-full"
                    v-for="(info, index) in infos"
                    :key="index"
                    :class="
                        globalInfos.indexOf(info.slug) !== -1 ? 'hidden' : ''
                    "
                >
                    <div
                        class="md:basis-[180px] xl:basis-[248px] inline-flex items-center gap-1.5"
                    >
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
                        <ValidationError
                            :errors="errorMessage(index, 'value')"
                        />
                    </div>
                </div>
            </div>
            <Button :outline="true"
                classes="py-[11px] gap-2 inline-flex  px-6  text-sm mt-6"
                button-type="button"
                @click="toggleTripInfoModal"
            >
                <span class="inline-flex">
                    <AddSvg />
                </span>
                Add Tour Info
            </Button>
            <div class="border-b border-base-20 mt-6"></div>
            <!-- <Button classes=" mt-8" @click="save">
                Save & Continue
            </Button> -->
        </div>
        <transition
            enter-active-class="transition ease-out duration-100"
            enter-from-class="transform opacity-0 scale-95"
            enter-to-class="transform opacity-100 scale-100"
            leave-active-class="transition ease-in duration-75"
            leave-from-class="transform opacity-100 scale-100"
            leave-to-class="transform opacity-0 scale-95"
        >
            <Modal
                v-if="newTripInfoModal"
                title="Add New Trip Info"
                :max-height="'max-h-auto'"
                :overflow-true="'overflow-y-hidden'"
                @closeModal="closeModal"
            >
                <form @submit.prevent="createTripInformation">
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
                                    class="twelve-cols"
                                    v-model="newInfo.icon"
                                    style="--vs-border-radius: 4px"
                                />
                                <ValidationError
                                    :errors="infoValidationErrors.icon"
                                />
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <Button button-type="submit" class="py-[7px] px-6">
                                Save</Button
                            >
                        </div>
                    </div>
                </form>
            </Modal>
        </transition>
    </div>
</template>
