<script setup lang="ts">
import Button from "@/components/Button.vue";
import Input from "@/components/Input.vue";
import RadioToggle from "@/components/RadioToggle.vue";
import ValidationError from "@/components/ValidationError.vue";
import { useTripStore } from "@/store/useTripStore";
import UploadSvg from "@/svgs/UploadSvg.vue";
import { createToaster } from "@/toast";
import { storeToRefs } from "pinia";
import { onMounted,onUnmounted, ref, reactive, watch } from "vue";
import {useRouter} from "vue-router";
import { checkTripExists, deleteTripMap, getTripMap, updateTripMap } from "@/services/trip";
import { useEventBus } from '@/eventBus';
import SelectFile from "@/pages/Gallery/SelectFile.vue";
import moment from "moment";
import { withDataLoading, safeTripSave } from "@/utils/tripDataLoader";
import TripLoader from "@/components/TripLoader.vue";

const toast = createToaster();
const router = useRouter();
const tripStore = useTripStore();
const { generalTrip, tripCheckerStack, map } = storeToRefs(tripStore);
const tripSlug = tripStore.getGeneralTripSlug;
const { emitEvent, onEvent, offEvent } = useEventBus();

interface validationErrorInterface {
    title: Array<string>;
    iframe: Array<string>;
    image: Array<string>;
}

const validationError = ref<validationErrorInterface>({
    title: [],
    iframe: [],
    image: [],
});

const emits = defineEmits<{
    (event: "saved", menu: string);
}>();

onMounted(async () => {
    await fetchTripMap();
    onEvent('tripChangeEventHandler', async (data) => {
        if(data.component== 'TripMapSetting'){
            await safeTripSave(createMapSetting, tripStore, "TripMapSetting", data);
        }
      });
});

onUnmounted(async () => {
    offEvent('tripChangeEventHandler');
    if (!tripCheckerStack.value.is_back) {
        await safeTripSave(createMapSetting, tripStore, "TripMapSetting", {is_toster:false});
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
const createMapSetting = async (payload:any): void => {
    let showToast = true;
    let isCatchError = false;
    try{
        const form = new FormData();
        form.append("_method", "PUT");
        form.append("title", map.value?.title?? "");
        form.append("iframe", map.value.iframe ?? "");
        form.append("map_type", map.value.map_type);
        form.append("gallery_id", map.value.selectedImage?.id ?? "");

        if (
            map.value.originalImageId &&
            map.value.originalImageId != map.value.selectedImage?.id
        ) {
            form.append("previous_image_id", map.value.originalImageId ?? "");
        }
        
        let is_updated = false;
        if(typeof payload=='object'){
            const objectKeys = Object.keys(payload);
            showToast = objectKeys.includes('is_toster')?payload.is_toster:true;
            form.append("is_published", objectKeys.includes('is_published')?payload.is_published:tripCheckerStack.value.is_published);
            is_updated = objectKeys.includes('is_updated')?payload.is_updated:is_updated;
            form.append("published_on", objectKeys.includes('published_on')?payload.published_on:generalTrip.value.published_on?moment(generalTrip.value.published_on).format('YYYY-MM-DD'):'');
        }
        const response = await updateTripMap(tripSlug, form, {headers: { "Content-Type": "multipart/form-data" }});
        if(!is_updated){
            checkIfTripExists(generalTrip.value.slug);
        }        
    }catch (error) {
        isCatchError=true
        validationError.value = error.response.data.errors;
    } finally {
        if(showToast && !isCatchError){
            emitEvent('tripSavedEventHandler');
        }
    }
};

const fetchTripMap = async () => {
    try{
        await withDataLoading(async () => {
            const response = await getTripMap(tripSlug);
            const res = response.data.data.map;
            if (res !== null) {
                map.value = response.data.data.map;

                if (response.data.data.map.image_id) {
                    const imageId = response.data.data.map.image_id;
                    map.value.selectedImage = {
                        ...response.data.data.map.selectedImage,
                        path: response.data.data.map.image,
                    };
                    map.value.originalImageId = imageId;
                }
            }
        }, tripStore);
    }catch (error) {
        console.log(error);
    }
};

const removeSelectedImage = () => {
    map.value.selectedImage = null;
};

const removeImageFromGallery = async (id) => {
    if (map.value.originalImageId && map.value.originalImageId == id) {
        try{
            const response = await deleteTripMap(tripSlug, {
                image_id: id,
                map_id: map.value.id,
            });
            removeSelectedImage();
            toast.success("Image deleted successfully");
        }catch (error) {
            toast.error("Unable to delete image");
        }
    }
    removeSelectedImage();
    validationError.value.image = [];
};


function selectThisImage(image) {
    map.value.selectedImage = image;
}
watch(
    map,
    () => {
        emitEvent("trip-detail-event-handler",{type:"map-gallery", images: map.value.selectedImage?[map.value?.selectedImage]:[]});
    },
    { deep: true },
);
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
        <form @submit.prevent="createMapSetting">
            <div class="">

                <div class="space-y-6">
                    <div class="flex flex-col tablet-md:flex-row gap-4">
                        <div
                            class="tablet-md:basis-[248px] inline-flex items-center gap-1.5"
                        >
                            <label
                                for="email_address"
                                class="text-sm font-semibold text-base-100"
                            >
                                Section Title</label
                            >
                        </div>
                        <div class="flex-1">
                            <Input
                                type="text"
                                class="w-full"
                                placeholder="Map"
                                v-model="map.title"
                            />
                            <ValidationError :errors="validationError.title" />
                        </div>
                    </div>

                    <div
                        class="flex flex-col tablet-md:items-start tablet-md:flex-row gap-4"

                    >
                        <div
                            class="tablet-md:basis-[248px]  inline-flex items-center gap-1.5"
                        >
                            <RadioToggle
                                name="map_type"
                                v-model="map.map_type"
                                value="iframe"
                                class="gap-3 font-semibold"
                                label="Map iframe"
                            ></RadioToggle>
                        </div>
                        <div class="flex-1"   :class="map.map_type == 'image' ? 'opacity-30  pointer-events-none' : ''">
                            <textarea
                                v-model="map.iframe"
                                :class="
                                    map.map_type == 'image'
                                        ? ' pointer-events-none'
                                        : ''
                                "
                                class="w-full min-h-[100px] border border-base-30 text-sm rounded shadow-1 py-2.5 px-4"
                                placeholder="Map iframe goes here..."
                            />
                        </div>
                    </div>
                    <ValidationError :errors="validationError.iframe" />
                    <!-- v-else -->
                    <div
                        class="flex flex-col tablet-md:items-start tablet-md:flex-row gap-4"

                    >
                        <div
                            class="tablet-md:basis-[248px] inline-flex items-center gap-1.5"
                        >
                            <RadioToggle
                                class="gap-3"
                                name="map_type"
                                v-model="map.map_type"
                                value="image"
                                label="Map Image"
                            >
                            </RadioToggle>
                        </div>

                        <div class="flex-1"  :class="map.map_type == 'iframe' ? 'opacity-30 pointer-events-none' : ''">
                           <div class="flex-1">
                                <!-- field  -->
                                <div class="">
                                    <div class="mt-1" :class="map.map_type == 'iframe' ? ' pointer-events-none' : '' ">
                                        <div class="rounded p-4 cursor-pointer text-center border border-base-30 w-full"
                                             @click="$refs.mapImage.openDialog()"
                                             v-if="!map.selectedImage">
                                            <span class="inline-block text-center text-primary-100">
                                                <UploadSvg />
                                            </span>
                                            <p class="text-sm">
                                                <span class="font-semibold text-primary-100">Open Image Gallery</span>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-4">
                                <div v-if="map.selectedImage" class="w-full group mx-auto relative">
                                    <div class="">
                                        <div class="mt-2">
                                            <div v-if="map.selectedImage" class="group mx-auto relative h-[198px] rounded-md overflow-hidden">
                                                <img :src="map.selectedImage.path" class="rounded-lg  h-full mx-auto" />
                                            </div>
                                            <div class="mt-4 flex items-center justify-center gap-4" v-if="map.selectedImage">
                                                <Button class="py-[7px] px-6" @click.prevent="$refs.mapImage.openDialog()">
                                                    Replace
                                                </Button>

                                                <button class="group relative overflow-hidden inline-flex shadow-1 items-center gap-2 rounded border text-alert-red border-base-30 font-medium transition-all hover:bg-alert-red hover:text-white hover:border-alert-red py-[7px] px-6"
                                                    type="button"
                                                    @click="removeImageFromGallery(map.selectedImage.id)">
                                                    Delete
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <select-file ref="mapImage" title="Map Image" @file-selected="selectThisImage"/>
    </div>
</template>
<style scoped>
.pulse-primary {
    -webkit-animation: pulse-shadow-primary 1.5s infinite;
}

@keyframes pulse-shadow-primary {
    0% {
        -moz-transform: scale(0.9);
        -ms-transform: scale(0.9);
        -webkit-transform: scale(0.9);
        transform: scale(0.9);
    }

    70% {
        -moz-transform: scale(1);
        -ms-transform: scale(1);
        -webkit-transform: scale(1);
        transform: scale(1);
        box-shadow: 0 0 0 20px #f3fafa;
    }

    100% {
        -moz-transform: scale(0.9);
        -ms-transform: scale(0.9);
        -webkit-transform: scale(0.9);
        transform: scale(0.9);
        box-shadow: 0 0 0 0 #e9f5f5;
    }
}

.pulse-alert {
    -webkit-animation: pulse-shadow-alert 1.5s infinite;
}

@keyframes pulse-shadow-alert {
    0% {
        -moz-transform: scale(0.9);
        -ms-transform: scale(0.9);
        -webkit-transform: scale(0.9);
        transform: scale(0.9);
    }

    70% {
        -moz-transform: scale(1);
        -ms-transform: scale(1);
        -webkit-transform: scale(1);
        transform: scale(1);
        box-shadow: 0 0 0 20px #fef2f2;
    }

    100% {
        -moz-transform: scale(0.9);
        -ms-transform: scale(0.9);
        -webkit-transform: scale(0.9);
        transform: scale(0.9);
        box-shadow: 0 0 0 0 #fee2e2;
    }
}
</style>
