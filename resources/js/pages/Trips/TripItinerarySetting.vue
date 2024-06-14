<script setup lang="ts">
import Button from "@/components/Button.vue";
import Editor from "@/components/Editor.vue";
import Input from "@/components/Input.vue";
import ValidationError from "@/components/ValidationError.vue";
import { useTripStore } from "@/store/useTripStore";
import { apiResourceStatus } from "@/store/apiResourceStatus";
import AddSvg from "@/svgs/AddSvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import DeleteAlertSvg from "@/svgs/DeleteAlertSvg.vue";
import { createToaster } from "@/toast";
import ButtonOutline from "@/components/ButtonOutline.vue";
import { storeToRefs } from "pinia";
import { onMounted,onUnmounted, ref, watch, reactive } from "vue";
import { useRouter } from "vue-router";
import Modal from "@/components/Modal.vue";
import UploadSvg from "@/svgs/UploadSvg.vue";
import { useEventBus } from '@/eventBus';
import {
    checkTripExists,
    getMeals,
    getTripItinerary,
    updateItinerary,
    updateItineraryTitle,
} from "@/services/trip";

import SelectFile from "@/pages/Gallery/SelectFile.vue";


const toast = createToaster();
const tripStore = useTripStore();
const { itinerariesList, generalTrip, tripCheckerStack } = storeToRefs(tripStore);
const tripSlug = tripStore.getOldSlug;
const router = useRouter();
const selectedItineraryIndex = ref(null);
const ErrorModal = ref(false);
const { onEvent } = useEventBus();
const apiResource = apiResourceStatus();
const selectedImage = ref(null);

interface validationErrorInterface {
    title: Array<string>;
    day: Array<string>;
    accommodation: Array<string>;
    description: Array<string>;
    meals: Array<string>;
    images: Array<string>;
}

const validationErrors = ref<validationErrorInterface>({
    title: [],
    day: [],
    accommodation: [],
    description: [],
    meals: [],
    images: [],
});

interface validationTitleErrorInterface {
    itinerary_title: Array<string>;
}

const validationTitleErrors = ref<validationTitleErrorInterface>({
    itinerary_title: [],
});
const showdescription = ref(false);
const mealList = ref([]);
const tempSelectedImages = ref([]);
const itineraryImage = ref(null);

/**
 * Mounted hooks
 */
 const checkIfTripExists = async (slug:'') => {
    try{
        if(slug){
            const response = await checkTripExists(slug);
            if (response.status === 200) {
                await router.push({
                    name: "trips-edit",
                    params: {
                        slug: slug,
                    },
                });
            }
        }
    }catch (error) {
        console.log(error);
    }
};
const fetchTripItineraries = async () => {
    try {
        const response = await getTripItinerary(tripSlug);
        const res = response.data.data.trip_itineraries;
        if (res.length === 0) {
            itinerariesList.value = [
                {
                    key: 0,
                    index: 0,
                    day: "",
                    title: "",
                    description: "",
                    accommodation: "",
                    meals: [],
                    selectedImages: [],
                },
            ];
        } else {
            itinerariesList.value = res;
        }
    } catch (error) {}
};

const fetchMeals = async () => {
    try {
        const response = await getMeals();
        mealList.value = response.data.data.meals;
    } catch (error) {
        toast.error("Unable to fetch meals");
    }
};

onMounted(() => {
    fetchMeals();
    fetchTripItineraries();
    const itineraryTitle = document.getElementById("itinerary_title");
    itineraryTitle.focus();
    onEvent('tripChangeEventHandler', (data) => {
        if(data.component== 'TripItinerarySetting'){
            saveItineraries({...data,is_toster:true});
        }
      });
});

onUnmounted(() => {
    if (!tripCheckerStack.value.is_back) {
        saveItineraries({is_toster:false});
    }
});
const addItinerary = (): void => {
    const itinerariesListLength = itinerariesList.value.length;
    const newKey = itinerariesListLength + 1;
    const newDay = itinerariesListLength + 1;
    itinerariesList.value.push({
        key: newKey,
        index: itinerariesListLength,
        day: "",
        title: "",
        description: "",
        accommodation: "",
        meals: [],
        selectedImages: [],
    });
};

const removeItinerary = (key): void => {
    if (itinerariesList.value.length > 1) {
        itinerariesList.value = itinerariesList.value.filter(
            (itinerary) => itinerary.key !== key,
        );
    }
};

const getError = (index, field): any => {
    let property = `itineraries.${index}.${field}`;
    if (!validationErrors.value.hasOwnProperty(property)) {
        return [];
    }
    return validationErrors.value[property];
};

const toggleSelectAll = (itinerary): void => {
    if (itinerary.meals.length === mealList.value.length) {
        itinerary.meals = [];
    } else {
        itinerary.meals = mealList.value.map((meal) => meal.id);
    }
};

const emits = defineEmits<{
    (event: "saved", menu: string);
}>();

const saveItineraries = async (payload:any): void => {
    if(apiResource.hitStatus('tour-itinerary-update')){
        return;
    }
    apiResource.keepHit('tour-itinerary-update',{timeout:0,state:true})
    try {
        let showToast = true;
        let is_published = tripCheckerStack.value.is_published;
        let is_updated = false;
        if(typeof payload=='object'){
            const objectKeys = Object.keys(payload);
            showToast = objectKeys.includes('is_toster')?payload.is_toster:true;
            is_published =  objectKeys.includes('is_published')?payload.is_published:is_published;
            is_updated = objectKeys.includes('is_updated')?payload.is_updated:is_updated;
        }
        await updateItineraryTitle(tripSlug, {
            itinerary_title: generalTrip.value.itinerary_title,
            is_published:is_published
        });

        await updateItinerary(tripSlug, {
            itineraries_title: generalTrip.value.itinerary_title,
            itineraries: itinerariesList.value,
            is_published:is_published
        });
        apiResource.keepHit('tour-itinerary-update',{timeout:1000,state:false})
        if(is_updated){
            emits("saved", "IncludesSetting");
        }else{
            checkIfTripExists(generalTrip.value?.slug??'');
        }
        if (showToast) {
            toast.success("Saved successfully");
        }
    } catch (error) {
        apiResource.keepHit('tour-itinerary-update',{timeout:0,state:false})
        toast.error("Unable to save itineraries");
        validationErrors.value = error.response.data.errors;
    }    
};

const getButtonLabel = (itinerary) => {
    return itinerary.meals.length === mealList.value.length
        ? "Deselect All"
        : "Select All";
};

function updateDescription(index: string | number, data: object) {
    itinerariesList.value[index].description = JSON.stringify(data);
}

const removeSelectedImage = (itiIndex, imgIndex): void => {
    itinerariesList.value[itiIndex].selectedImages.splice(imgIndex, 1);
};

const updateSelectedImages = (image, itiIndex): void => {
    const imageId = image.id;
    if (
        itinerariesList.value[itiIndex].selectedImages
            .map((img) => img.id)
            .includes(imageId)
    ) {
        itinerariesList.value[itiIndex].selectedImages = itinerariesList.value[
            itiIndex
        ].selectedImages.filter((sImg) => sImg.id !== imageId);
    } else {
        itinerariesList.value[itiIndex].selectedImages.push(...image)
    }
};

const toggleImageModalItinerary = (index): void => {
    validationErrors.value.images = [];
    tempSelectedImages.value = [...itinerariesList.value[index].selectedImages];
    itineraryImage.value.openDialog(index);
    selectedItineraryIndex.value = index;
};

function closeModal2() {
    document.body.classList.remove("overflow-hidden");
    ErrorModal.value = false;
}
watch(() => itinerariesList.value, debouncedTextEditor);
function debouncedTextEditor() {
    showdescription.value = true;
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
const imageId = ref(null);

const galleryDirective = reactive({
    attachmentDetail: false,
    selectedOption: "library",
});
</script>

<template>
    <div class="">
        <select-file ref="itineraryImage" title="Featured Image" select-multiple @file-selected="updateSelectedImages"/>
        <form @submit.prevent="saveItineraries">
            <div>
                <!-- field  -->
                <div class="flex flex-col tablet-md:flex-row gap-4">
                    <div class="basis-[150px] inline-flex items-center gap-1.5">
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
                            id="itinerary_title"
                            placeholder="Title goes here..."
                            v-model="generalTrip.itinerary_title"
                            class="w-full"
                            autofocus
                        />
                        <ValidationError
                            :errors="validationTitleErrors.itinerary_title"
                        />
                    </div>
                </div>
                <div
                    class="mt-6"
                    v-for="(itinerary, index) in itinerariesList"
                    :key="itinerary.key"
                >
                    <div class="flex items-start">
                        <div
                            class="flex flex-col tablet-md:flex-row gap-4 max-w-[181px]"
                        >
                            <div class="inline-flex items-center gap-1.5">
                                <label
                                    for="email_address"
                                    class="text-sm font-semibold text-base-100"
                                    > {{generalTrip.duration_type}} </label
                                >
                            </div>
                            <div class="flex items-center gap-1.5">
                                <div class="border-b border-base-20 pb-4"></div>
                                <div class="">
                                    <div class="">
                                        <Input
                                            type="text"
                                            class="max-w-[100px]"
                                            v-model="itinerary.day"
                                            :placeholder="`${generalTrip.duration_type} ${index + 1}`"
                                        />
                                        <ValidationError
                                            :errors="getError(index, 'day')"
                                            field="day"
                                        />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div
                            class="flex-1 tablet-md:border-l border-base-20 pl-4 ml-4"
                        >
                            <div class="flex gap-4">
                                <div class="w-full">
                                    <input
                                        class="text-base text-base-100 openInput font-medium h-[unset] w-full px-2 py-1"
                                        placeholder="Enter Itinerary Title"
                                        v-model="itinerary.title"
                                    />
                                    <ValidationError
                                        :errors="getError(index, 'title')"
                                        field="title"
                                    />
                                </div>

                                <button
                                    type="button"
                                    @click="removeItinerary(itinerary.key)"
                                    class="text-alert-red hover:text-alert-red/80"
                                    v-if="index !== 0"
                                >
                                    <DeleteSvg />
                                </button>
                            </div>

                            <div
                                v-if="showdescription"
                                class="border-t border-b py-6 border-base-20 mt-4 rounded-lg min-h-[230px]"
                            >
                                <Editor
                                    class=""
                                    :note="itinerary.description"
                                    @saveNote="
                                        (data) => updateDescription(index, data)
                                    "
                                />
                            </div>

                            <div class="space-y-6 mt-6">
                                <!-- field -->
                                <div
                                    class="flex flex-col tablet-md:flex-row gap-4"
                                >
                                    <div
                                        class="basis-[248px] inline-flex items-center gap-1.5"
                                    >
                                        <label
                                            for="email_address"
                                            class="text-sm font-semibold text-base-100"
                                        >
                                            Accommodation</label
                                        >
                                    </div>
                                    <div
                                        class="flex items-center gap-1.5 flex-1"
                                    >
                                        <Input
                                            type="text"
                                            placeholder="Write you text..."
                                            class="w-full"
                                            v-model="itinerary.accommodation"
                                        />
                                        <ValidationError
                                            :errors="
                                                getError(index, 'accommodation')
                                            "
                                            field="accommodation"
                                        />
                                    </div>
                                </div>
                                <!-- field -->
                                <div
                                    class="flex flex-col tablet-md:flex-row gap-4"
                                >
                                    <div
                                        class="basis-[248px] inline-flex items-center gap-1.5"
                                    >
                                        <label
                                            for="email_address"
                                            class="text-sm font-semibold text-base-100"
                                        >
                                            Meals</label
                                        >
                                    </div>
                                    <div class="flex-1">
                                        <fieldset>
                                            <div class="space-y-5">
                                                <div
                                                    class="flex gap-8 items-center"
                                                >
                                                    <template
                                                        v-for="(
                                                            meal, keyindex
                                                        ) in mealList"
                                                        :key="keyindex"
                                                    >
                                                        <span
                                                            class="flex items-center"
                                                        >
                                                            <span
                                                                class="inline-flex items-center"
                                                            >
                                                                <input
                                                                    class="hidden simple-checkbox"
                                                                    type="checkbox"
                                                                    :id="
                                                                        meal.id +
                                                                        '-' +
                                                                        index +
                                                                        '-' +
                                                                        keyindex
                                                                    "
                                                                    :value="
                                                                        meal.id
                                                                    "
                                                                    v-model="
                                                                        itinerary.meals
                                                                    "
                                                                />
                                                                <label
                                                                    :for="
                                                                        meal.id +
                                                                        '-' +
                                                                        index +
                                                                        '-' +
                                                                        keyindex
                                                                    "
                                                                    class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                                ></label>
                                                            </span>
                                                            <label
                                                                :for="
                                                                    meal.id +
                                                                    '-' +
                                                                    index +
                                                                    '-' +
                                                                    keyindex
                                                                "
                                                                class="text-base-100 ml-3 font-medium text-sm cursor-pointer"
                                                            >
                                                                {{ meal.name }}
                                                            </label>
                                                        </span>
                                                    </template>

                                                    <!-- <CustomCheckbox
                              v-for="meal in mealList"
                              :key="meal.id"
                              :label="meal.name"
                              :value="meal.id"
                              v-model="
                                  itinerary.meals
                              "
                              @input="
                                  () =>
                                      toggleMealSelection(
                                          itinerary,
                                          meal.id,
                                      )
                              "
                          />  -->
                                                    <ValidationError
                                                        :errors="
                                                            getError(
                                                                index,
                                                                'meals',
                                                            )
                                                        "
                                                        field="meals"
                                                    />

                                                    <ButtonOutline
                                                        classes="py-2 px-4 text-sm rounded-lg"
                                                        @click="
                                                            () =>
                                                                toggleSelectAll(
                                                                    itinerary,
                                                                )
                                                        "
                                                    >
                                                        {{
                                                            getButtonLabel(
                                                                itinerary,
                                                            )
                                                        }}
                                                    </ButtonOutline>
                                                </div>
                                            </div>
                                        </fieldset>
                                    </div>
                                </div>
                                <!-- field -->
                                <div
                                    class="flex items-start flex-col tablet-md:flex-row gap-4"
                                >
                                    <div
                                        class="basis-[248px] inline-flex items-center gap-1.5"
                                    >
                                        <label
                                            for="email_address"
                                            class="text-sm font-semibold text-base-100"
                                        >
                                            Add Gallery</label
                                        >
                                    </div>
                                    <div class="flex-1">
                                        <div
                                            class="rounded-lg p-4 cursor-pointer text-center border border-base-30 w-full"
                                            @click="
                                                toggleImageModalItinerary(index)
                                            "
                                        >
                                            <span
                                                class="inline-block text-center text-primary-100"
                                            >
                                                <UploadSvg />
                                            </span>
                                            <p class="text-sm">
                                                <span
                                                    class="font-semibold text-primary-100"
                                                    >Open Image Gallery</span
                                                >
                                            </p>
                                        </div>
                                        <div
                                            class="grid tablet-md:grid-cols-6 mt-4 gap-2"
                                            v-if="
                                                itinerary.selectedImages &&
                                                itinerary.selectedImages
                                                    .length > 0
                                            "
                                        >
                                            <div
                                                v-for="(
                                                    selectedImage, imgIndex
                                                ) in itinerary.selectedImages"
                                                :key="index"
                                                class="w-[82px] group h-[58px] mx-auto relative"
                                            >
                                                <img
                                                    class="rounded-md w-full h-full object-cover"
                                                    :src="selectedImage.path"
                                                />
                                                <button
                                                    type="button"
                                                    @click="
                                                        () =>
                                                            removeSelectedImage(
                                                                index,
                                                                imgIndex,
                                                            )
                                                    "
                                                    class="bg-white absolute opacity-0 group-hover:opacity-100 top-2/4 left-2/4 -translate-x-2/4 -translate-y-2/4 w-8 h-8 rounded-full flex items-center justify-center text-base-50 hover:text-alert-red"
                                                >
                                                    <DeleteSvg />
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div
                        class="border-b border-base-20 my-6"
                        v-if="index !== itinerariesList.length - 1"
                    ></div>
                </div>
                <div class="border-b border-base-20 my-6"></div>

                <ButtonOutline
                    classes="py-[11px] gap-2 inline-flex  px-6  text-sm"
                    @click="addItinerary"
                >
                    <span class="inline-flex">
                        <AddSvg />
                    </span>
                    Add Itinerary
                </ButtonOutline>
                <div class="border-b border-base-20 mt-6 mb-8"></div>
            </div>
        </form>

        <template v-for="(errors, index, position) in validationErrors.images">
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
