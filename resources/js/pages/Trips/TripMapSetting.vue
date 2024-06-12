<script setup lang="ts">
import Button from "@/components/Button.vue";
import Input from "@/components/Input.vue";
import RadioToggle from "@/components/RadioToggle.vue";
import ValidationError from "@/components/ValidationError.vue";
import { useTripStore } from "@/store/useTripStore";
import DeleteAlertSvg from "@/svgs/DeleteAlertSvg.vue";
import UploadSvg from "@/svgs/UploadSvg.vue";
import { createToaster } from "@/toast";
import { storeToRefs } from "pinia";
import { onMounted,onUnmounted, ref, reactive } from "vue";
import Modal from "@/components/Modal.vue";
import {useRouter} from "vue-router";
import { checkTripExists, deleteTripMap, getTripMap, updateTripMap } from "@/services/trip";
import { useEventBus } from '@/eventBus';
import { apiResourceStatus } from "@/store/apiResourceStatus";
import SelectFile from "@/pages/Gallery/SelectFile.vue";
const apiResource = apiResourceStatus();

const toast = createToaster();
const router = useRouter();
const ErrorModal = ref(false);
const tripStore = useTripStore();
const { generalTrip, tripCheckerStack, map } = storeToRefs(tripStore);
const tripSlug = tripStore.getGeneralTripSlug;
const { onEvent } = useEventBus();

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

onMounted(() => {
    fetchTripMap();
    onEvent('tripChangeEventHandler', (data) => {
        if(data.component== 'TripMapSetting'){
            createMapSetting({...data,is_toster:true});
        }
      });
});

onUnmounted(() => {
    if (window.performance.navigation.type == window.performance.navigation.TYPE_RELOAD) {
        createMapSetting({is_toster:false});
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
    try{
        if(apiResource.hitStatus('tour-map-update')){
            return;
        }
        apiResource.keepHit('tour-map-update',{timeout:0,state:true})
        const form = new FormData();
        form.append("_method", "PUT");
        form.append("title", map.value.title);
        form.append("iframe", map.value.iframe ?? "");
        form.append("map_type", map.value.map_type);
        form.append("gallery_id", map.value.selectedImage?.id ?? "");

        if (
            map.value.originalImageId &&
            map.value.originalImageId != map.value.selectedImage?.id
        ) {
            form.append("previous_image_id", map.value.originalImageId ?? "");
        }
        let showToast = true;
        let is_updated = false;
        if(typeof payload=='object'){
            const objectKeys = Object.keys(payload);
            showToast = objectKeys.includes('is_toster')?payload.is_toster:true;
            form.append("is_published", objectKeys.includes('is_published')?payload.is_published:tripCheckerStack.value.is_published);
            is_updated = objectKeys.includes('is_updated')?payload.is_updated:is_updated;
        }
        const response = await updateTripMap(tripSlug, form, {headers: { "Content-Type": "multipart/form-data" }});
        if(is_updated){
            emits("saved", "TripFaqSetting");
        }else{
            checkIfTripExists(generalTrip.value.slug);
        }
        if(showToast){
            toast.success("Saved successfully");
        }
        apiResource.keepHit('tour-map-update',{timeout:500,state:false})
    }catch (error) {
        validationError.value = error.response.data.errors;
        apiResource.keepHit('tour-map-update',{timeout:0,state:false})
    }
};

const fetchTripMap = async (): void => {
    try{
        const response = await getTripMap(tripSlug);
        const res = response.data.data.map;
        if (res !== null) {
            map.value = response.data.data.map;

            if (response.data.data.map.image_id) {
                const imageId = response.data.data.map.image_id;

                map.value.selectedImage = {
                    id: imageId,
                    path: response.data.data.map.image,
                };
                map.value.originalImageId = imageId;
            }
        }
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
    galleryFormData.value = {
        id: null,
        title: "",
        caption: "",
        alt_text: "",
        height: "",
        width: "",
        size: "",
        path: "",
        created_at: "",
    };
}

function closeModal2() {
    document.body.classList.remove("overflow-hidden");
    ErrorModal.value = false;
}

interface galleryFormDataInterface {
    id: number | null;
    title: string;
    caption: string;
    alt_text: string;
    size: string;
    height: string;
    width: string;
    path: string;
    created_at: string;
}
const galleryFormData = ref<galleryFormDataInterface>({
    id: null,
    title: "",
    caption: "",
    alt_text: "",
    height: "",
    width: "",
    size: "",
    path: "",
    created_at: "",
});

const galleryDirective = reactive({
    attachmentDetail: false,
    selectedOption: "library",
});
</script>
<template>
    <div class="">
        <form @submit.prevent="createMapSetting">
            <div class="">

                <div class="space-y-6">
                    <div class="flex flex-col tablet-md:flex-row gap-4">
                        <div
                            class="basis-[248px] inline-flex items-center gap-1.5"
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
                        class="flex flex-col items-start tablet-md:flex-row gap-4"
                        :class="map.map_type == 'image' ? 'opacity-40 ' : ''"
                    >
                        <div
                            class="basis-[248px] inline-flex items-center gap-1.5"
                        >
                            <RadioToggle
                                name="map_type"
                                v-model="map.map_type"
                                value="iframe"
                                class="gap-3 font-semibold text-sm"
                                label="Map iframe"
                            ></RadioToggle>
                        </div>
                        <div class="flex-1">
                            <textarea
                                v-model="map.iframe"
                                :class="
                                    map.map_type == 'image'
                                        ? ' pointer-events-none'
                                        : ''
                                "
                                class="w-full min-h-[100px] border border-base-30 text-sm rounded-lg shadow-1 py-2.5 px-4"
                                placeholder="Map iframe goes here..."
                            />
                        </div>
                    </div>
                    <ValidationError :errors="validationError.iframe" />
                    <!-- v-else -->
                    <div
                        class="flex flex-col items-start tablet-md:flex-row gap-4"
                        :class="map.map_type == 'iframe' ? 'opacity-40 ' : ''"
                    >
                        <div
                            class="basis-[248px] inline-flex items-center gap-1.5"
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

                        <div class="flex-1">
                           <div class="flex-1">
                                <!-- field  -->
                                <div class="">
                                    <div class="mt-1" :class="map.map_type == 'iframe' ? ' pointer-events-none' : '' ">
                                        <div class="rounded-lg p-4 cursor-pointer text-center border border-base-30 w-full"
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
                                <div v-if="map.selectedImage" class="w-full h-[200px] group mx-auto relative">
                                    <div class="">
                                        <div class="mt-2">
                                            <div v-if="map.selectedImage" class="group mx-auto relative h-[198px] rounded-md overflow-hidden">
                                                <img :src="map.selectedImage.path" class="rounded-lg w-full h-full object-cover" />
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
                <div class="border-b border-base-20 mt-6"></div>
            </div>
        </form>

        <template v-for="(errors, index, position) in validationError.image">
            <transition
                enter-active-class="transition ease-out duration-100"
                enter-from-class="transform opacity-0 scale-95"
                enter-to-class="transform opacity-100 scale-100"
                leave-active-class="transition ease-in duration-75"
                leave-from-class="transform opacity-100 scale-100"
                leave-to-class="transform opacity-0 scale-95"
            >
                <Modal
                    v-if="ErrorModal"
                    title=""
                    @closeModal="closeModal2"
                    :maxHeight="'max-h-auto'"
                    :max-width="'max-w-[444px]'"
                >
                    <div class="text-center">
                        <span
                            class="inline-block p-2.5 rounded-full text-red-500 bg-red-200 pulse-alert shadow-[0_0_8px_8px_#fee2e2]"
                        >
                            <DeleteAlertSvg />
                        </span>
                        <ul class="mt-6 space-y-3 inline-block">
                            <li class="" v-for="error in errors" :key="error">
                                <span
                                    class="border-b font-medium border-alert-red"
                                >
                                    -{{ error }}</span
                                >
                            </li>
                        </ul>
                    </div>
                </Modal>
            </transition>
        </template>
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
