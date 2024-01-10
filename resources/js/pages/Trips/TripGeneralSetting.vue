<script setup lang="ts">
import Button from '@/components/Button.vue';
import DifficultyCreateModal from '@/components/Difficulty/CreateModal.vue';
import Editor from '@/components/Editor.vue';
import Input from '@/components/Input.vue';
import Modal from '@/components/Modal.vue';
import SelectField from '@/components/SelectField.vue';
import ValidationError from '@/components/ValidationError.vue';
import ValidationErrorVue from '@/components/ValidationErrorVue.vue';
import { requiredWithCustomMessage } from '@/helpers/validatorHelper';
import { useAuthStore } from '@/store/useAuthStore.js';
import { useTripStore } from '@/store/useTripStore';
import ChevronDownSvg from '@/svgs/ChevronDownSvg.vue';
import CrossSvg from '@/svgs/CrossSvg.vue';
import DeleteSvg from '@/svgs/DeleteSvg.vue';
import EditSvg from '@/svgs/EditSvg.vue';
import UploadSvg from '@/svgs/UploadSvg.vue';
import { createToaster } from '@/toast';
import Slider from '@vueform/slider';
import '@vueform/slider/themes/default.css';
import useVuelidate from '@vuelidate/core';
import { useDebounceFn } from '@vueuse/core';
import axios, { AxiosError, AxiosResponse } from 'axios';
import { storeToRefs } from 'pinia';
import { onMounted, onUnmounted, ref, watch } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import vSelect from 'vue-select';
import 'vue-select/dist/vue-select.css';

const authStore = useAuthStore();
const tripStore = useTripStore();
const { generalTrip } = storeToRefs(tripStore);
const tripSlug = tripStore.getGeneralTripSlug;

const router = useRouter();
const route = useRoute();
const activitiesData = ref([]);
const difficultyLevelsData = ref([]);

const toast = createToaster();
const duration = ref([]);

const savedDestinations = ref<Array<any>>([]);
const destinations = ref([]);

const showDropdown = ref(false);
const newDestinationModal = ref(false);
const newActivityModal = ref(false);
const newDifficultyModal = ref(false);
const seoData = ref<Array<any>>([]);
const parentDestinations = ref([]);
const isReadonly = ref(true);
const redirectUrl = import.meta.env.VITE_HOSTING_DOMAIN.slice(8);
const domain = authStore.user.domain;

import useGalleryFunctions from '@/composables/useGalleryFunctions.js';
import useImageModal from '@/composables/useImageModal.js';

const { imageModal, images, toggleImageModal, getGalleryImages } =
    useImageModal();
const {
    selectedImage,
    fileInput,
    imageUrls,
    filesArray,
    previewImages,
    removeUploadedImage,
    uploadInGallery,
} = useGalleryFunctions();

onMounted(() => {
    tripStore.setOldSlug(route.params.slug);
    generalTrip.slug = route.params.slug;
    getDurations();
    getActivities();
    getDifficultyLevels();
    getParentAndChildDestinations();
    fetchSeo();
    if (tripStore.getOldSlug == '') {
        console.log('Creating static');
        createInitialTrip();
    } else {
        console.log('loading');
        fetchTripData();
    }
    fetchParentDestinations();
    tripStore.fetchCategories(true);
});

const rules = {
    name: { required$: requiredWithCustomMessage('name') },
    slug: { required$: requiredWithCustomMessage('slug') },
    /* images: {
      $each: helpers.forEach({
          isValidFileSize: isValidFileSize({maxFileSizeInKB: 2048}),
          isValidImageType: isValidImageType({allowedTypes: ['image/jpg', 'image/jpeg', 'image/png']})
      })
  }*/
};

interface createDestinationInterface {
    name: string;
    parent_id?: string | number | null;
}

interface destinationValidationErrorsInterface {
    name: Array<string>;
}

interface createActivityInterface {
    name: string;
}

interface activityValidationErrorsInterface {
    name: Array<string>;
}

interface activityInterface {
    id: string | number;
    label: string;
}

interface ImageData {
    url: string;
}

interface ValidationErrorsInterface {
    name?: Array<string>;
    slug?: Array<string>;
    duration_type?: Array<string>;
    duration_value_day?: Array<string>;
    starting_date_time?: Array<string>;
    age_range?: Array<string>;
    description?: Array<string>;
    activities?: Array<string>;
    video_url?: Array<string>;
    images?: Array<string>;
}

const validationErrors = ref<ValidationErrorsInterface>({
    name: [],
    slug: [],
    duration_type: [],
    duration_value_day: [],
    starting_date_time: [],
    age_range: [],
    description: [],
    activities: [],
    video_url: [],
    images: [],
});

const destinationFormData = ref<createDestinationInterface>({
    name: '',
    parent_id: '',
});

const destinationValidationErrors = ref<destinationValidationErrorsInterface>({
    name: [],
});

const activityFormData = ref<createActivityInterface>({
    name: '',
});

const activityValidationErrors = ref<activityValidationErrorsInterface>({
    name: [],
});

const fetchTripData = () => {
    axios
        .get(`/api/v1/trips/${generalTrip.slug}`)
        .then((response: AxiosResponse) => {
            generalTrip.value = response.data.data.trip;
        })
        .catch((error: AxiosError) => {
            toast.error('Unable to fetch trip data');
        });
};

const getDurations = () => {
    axios
        .get('/api/v1/get-durations')
        .then((response: AxiosResponse) => {
            duration.value = response.data.data.durations;
        })
        .catch((error: AxiosError) => {
            toast.error('Unable to fetch durations');
        });
};

const getActivities = () => {
    axios
        .get('/api/v1/get-trip-activities')
        .then((response: AxiosResponse) => {
            activitiesData.value = response.data.data.activities;
        })
        .catch((error: AxiosError) => {
            toast.error('Unable to fetch activities');
        });
};

const getDifficultyLevels = () => {
    axios
        .get('/api/v1/get-difficulty-level')
        .then((response: AxiosResponse) => {
            difficultyLevelsData.value = response.data.data.difficulties;
        })
        .catch((error: AxiosError) => {
            toast.error('Unable to fetch difficulty levels');
        });
};
const saveDifficulty = (difficulty) => {
    difficultyLevelsData.value.push(difficulty);
};
const getParentAndChildDestinations = (): void => {
    axios
        .get('/api/v1/trip/get-parent-and-child-destinations')
        .then((response) => {
            savedDestinations.value = response.data;
        })
        .catch((error) => {
            toast.error(error.response.data.message);
        });
};

function createInitialTrip(): void {
    axios
        .get('/api/v1/trip/default')
        .then((response: AxiosResponse) => {
            tripStore.setOldSlug(response.data.trip.slug);
        })
        .catch((error: AxiosError) => {
            toast.error('Unable to create trip');
        });
}

/**
 * Emit after save
 */
const emits = defineEmits<{
    (event: 'saved', menu: string): void;
}>();

const v$ = useVuelidate(rules, generalTrip.value);

const resetValidationErrors = () => {
    validationErrors.value = {
        name: [],
        slug: [],
        duration_type: [],
        duration_value_day: [],
        starting_date_time: [],
        age_range: [],
        description: [],
        activities: [],
        video_url: [],
        images: [],
    };
};

const updateTrip = async (): Promise<void> => {
    const isValid = await v$.value.$validate();

    if (isValid) {
        resetValidationErrors();
        const form = new FormData();
        form.append('_method', 'PUT');
        form.append('name', generalTrip.value.name);
        form.append('slug', generalTrip.value.slug);
        form.append('duration_type', generalTrip.value.duration_type);
        form.append('duration_value_day', generalTrip.value.duration_value_day);
        form.append(
            'description',
            JSON.stringify(generalTrip.value.description),
        );
        form.append('video_url', generalTrip.value.video_url);
        form.append(
            'difficulty_level',
            generalTrip.value.difficulty_level
                ? generalTrip.value.difficulty_level.slug
                : null,
        );
        form.append('activities', JSON.stringify(generalTrip.value.activities));
        form.append('destinations', generalTrip.value.destinations);
        form.append('is_active', generalTrip.value.is_active ? '1' : '0');
        if (Array.isArray(generalTrip.value.selectedImages)) {
            form.append(
                'gallery_ids',
                JSON.stringify(
                    generalTrip.value.selectedImages.map((image) => image.id),
                ),
            );
        }

        const url: string = `/api/v1/trips/${tripStore.getOldSlug}`;
        axios({
            method: 'POST',
            url: url,
            data: form,
        })
            .then((response: AxiosResponse) => {
                const message = tripStore.isInitialTrip
                    ? 'Created successfully'
                    : 'Updated successfully';

                tripStore.setOldSlug(generalTrip.value.slug);
                tripStore.setInitialTripSaved();
                tripStore.markTripAsSaved();

                validationErrors.value = {};
                toast.success(message);
                emits('saved', 'ItinerarySetting');
            })
            .catch((error: AxiosError) => {
                if (error.response.status === 422) {
                    // @ts-expect-error
                    validationErrors.value = error.response?.data?.errors;
                }

                const errorMessage = tripStore.isInitialTrip
                    ? 'Unable to create trip'
                    : 'Unable to update trip';
                toast.error(errorMessage);
            });
    }
};

/**
 * Trip slug
 */

function generateSlug(name: string): string {
    return name
        .trim()
        .toLowerCase()
        .replace(/\s+/g, '-')
        .replace(/[^a-z0-9-]/g, '');
}

const debouncedSlugGenerator = useDebounceFn(
    () => {
        generalTrip.value.slug = generateSlug(generalTrip.value.name);
        destinationFormData.value.slug = generateSlug(
            destinationFormData.value.name,
        );
        activityFormData.value.slug = generateSlug(activityFormData.value.name);
    },
    500,
    { maxWait: 1000 },
);

watch(() => generalTrip.value.name, debouncedSlugGenerator);
watch(() => destinationFormData.value.name, debouncedSlugGenerator);
watch(() => activityFormData.value.name, debouncedSlugGenerator);

/**
 * Trip image handling
 */

const uploadInGalleryGeneralTrip = () => {
    uploadInGallery()
        .then((response) => {
            getGalleryImages();
            validationErrors.value.images = [];
            toast.success('Image uploaded successfully');
        })
        .catch((error) => {
            validationErrors.value.images = error.response.data.errors;
            toast.error('Unable to upload images');
        });
};

const selectedImages = ref([]);

const removeUploadedImageGeneral = (index): void => {
    removeUploadedImage(index);
    validationErrors.value.images = [];
};

const removeSelectedImage = (index): void => {
    generalTrip.value.selectedImages.splice(index, 1);
};

const updateSelectedImages = (image): void => {
    const imageId = image.id;
    if (
        generalTrip.value.selectedImages.map((img) => img.id).includes(imageId)
    ) {
        generalTrip.value.selectedImages =
            generalTrip.value.selectedImages.filter(
                (sImg) => sImg.id !== imageId,
            );
    } else {
        generalTrip.value.selectedImages.push(image);
    }
};

const fetchParentDestinations = () => {
    axios
        .get('/api/v1/trip/get-parent-destinations')
        .then((response: AxiosResponse) => {
            parentDestinations.value = response.data.data.destinations;
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            toast.error(error.response.data.message);
        });
};

const removeImage = (index) => {
    generalTrip.value.images.splice(index, 1);
    validationErrors.value.images = [];
};

const fetchSeo = (): void => {
    axios
        .get('/api/v1/get-seo')
        .then((response) => {
            seoData.value = response.data.data;
        })
        .catch((error) => {
            console.log(error.data);
        });
};

const createDestination = (): void => {
    const form = new FormData();
    form.append('name', destinationFormData.value.name);
    form.append('parent_id', destinationFormData.value.parent_id.label ?? '');

    axios({
        method: 'POST',
        url: '/api/v1/trip/destinations',
        data: form,
        headers: { 'Content-Type': 'multipart/form-data' },
    })
        .then((response: AxiosResponse) => {
            newDestinationModal.value = false;
            destinationFormData.value = [];
            getParentAndChildDestinations();
            fetchParentDestinations();
            toast.success('Created successfully');
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            destinationValidationErrors.value = error.response.data.errors;
        });
};

const createActivity = (): void => {
    const form = new FormData();
    form.append('name', activityFormData.value.name);

    axios({
        method: 'POST',
        url: '/api/v1/trip/activities',
        data: form,
        headers: { 'Content-Type': 'multipart/form-data' },
    })
        .then((response: AxiosResponse) => {
            newActivityModal.value = false;
            activityFormData.value = [];
            getActivities();
            toast.success('Created successfully');
        })
        .catch((error: AxiosError) => {
            if (error.response?.status === 422) {
                // @ts-expect-error
                activityValidationErrors.value = error.response.data.errors;
            }
        });
};

function toggleDropdown() {
    showDropdown.value = !showDropdown.value;
}

function toggleDestinationModal() {
    newDestinationModal.value = !newDestinationModal.value;
}

function toggleActivityModal() {
    newActivityModal.value = !newActivityModal.value;
}

function toggleDifficultyModal() {
    newDifficultyModal.value = !newDifficultyModal.value;
}

function eachHandleDestination() {
    showDropdown.value = false;
}

/**
 * Modal functions
 */
const toggleImageModalGeneral = (): void => {
    imageUrls.value = [];
    validationErrors.value.images = [];
    toggleImageModal();
};

function closeModal() {
    document.body.classList.remove('overflow-hidden');
    newDestinationModal.value = false;
    newActivityModal.value = false;
    newDifficultyModal.value = false;
    imageModal.value = false;
}

const emitAfterClickOutside = (event) => {
    if (
        !event.target.closest('.select-dropdown') &&
        !event.target.closest('.destinationInput')
    ) {
        showDropdown.value = false;
    }
};

onMounted(() => {
    getGalleryImages();
    window.addEventListener('click', emitAfterClickOutside, false);
});

onUnmounted(() => {
    window.removeEventListener('click', emitAfterClickOutside, false);
});
const saveNote = (note) => {
    generalTrip.value.description = note;
};
</script>

<template>
    <form @submit.prevent="updateTrip">
        <div class="  ">
            <div>
                <input
                    type="text"
                    class="text-4xl openInput text-base-100 font-medium p-1 w-full"
                    placeholder="Add trip title"
                    v-model="generalTrip.name"
                    autofocus
                />
                <ValidationError :errors="validationErrors.name" />
                <ValidationErrorVue :property="v$.name" />
            </div>
            <div class="border-b border-base-20 pt-4"></div>

            <div class="flex gap-8 mt-6">
                <div class="space-y-6 flex-1">
                    <!-- field  -->
                    <div class="flex flex-col tablet-md:flex-row gap-4 w-full">
                        <div
                            class="basis-[248px] inline-flex items-center gap-1.5"
                        >
                            <label
                                for="email_address"
                                class="text-sm font-semibold text-base-500"
                                >URL</label
                            >
                        </div>
                        <div class="flex-1">
                            <div class="flex items-center">
                                <Input
                                    type="url"
                                    class="text-base-40 flex-1 rounded-tr-[0] rounded-br-[0]"
                                    :value="`https://${domain}.${redirectUrl}/${
                                        seoData.trip ?? ''
                                    }`"
                                    readonly
                                />
                                <Input
                                    type="text"
                                    class="rounded-tl-[0] flex-1 rounded-bl-[0]"
                                    v-model="generalTrip.slug"
                                    placeholder="add-trip-slug"
                                    :readonly="isReadonly"
                                />
                                <span
                                    class="inline-block text-base-50 hover:text-primary-100 ml-1.5 cursor-pointer"
                                    @click="isReadonly = !isReadonly"
                                >
                                    <EditSvg />
                                </span>
                            </div>
                            <ValidationError :errors="validationErrors.slug" />
                            <ValidationErrorVue :property="v$.slug" />
                        </div>
                    </div>

                    <!-- field  -->
                    <div class="flex flex-col tablet-md:flex-row gap-4">
                        <div
                            class="basis-[248px] inline-flex items-center gap-1.5"
                        >
                            <label
                                for="email_address"
                                class="text-sm font-semibold text-base-500"
                                >Duration</label
                            >
                        </div>
                        <div class="">
                            <div class="flex items-center gap-1.5">
                                <div class="">
                                    <Input
                                        type="text"
                                        class="max-w-[100px]"
                                        v-model="generalTrip.duration_value_day"
                                    />
                                </div>

                                <div class="">
                                    <SelectField
                                        :lists="duration"
                                        valueKey="slug"
                                        nameKey="title"
                                        v-model="generalTrip.duration_type"
                                        class="min-w-[100px] w-full"
                                    />
                                    <ValidationError
                                        :errors="validationErrors.duration_type"
                                    />
                                </div>
                            </div>
                            <ValidationError
                                :errors="validationErrors.duration_value_day"
                                class="w-full"
                            />
                        </div>
                    </div>

                    <!-- field  -->
                    <div class="flex flex-col tablet-md:flex-row gap-4">
                        <div
                            class="basis-[248px] inline-flex items-center gap-1.5"
                        >
                            <label
                                for="email_address"
                                class="text-sm font-semibold text-base-500"
                                >Age Range</label
                            >
                        </div>
                        <div class="flex-1 flex gap-1 items-center">
                            <Input
                                type="number"
                                class="max-w-[30px] max-h-[30px] font-semibold text-xs [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-outer-spin-button]:m-0 [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-inner-spin-button]:m-0 py-1.5 px-1.5"
                                :inputPadding="true"
                                v-model="generalTrip.age_range[0]"
                            />
                            <Slider
                                id="title-size"
                                :tooltips="false"
                                v-model="generalTrip.age_range"
                            ></Slider>
                            <Input
                                type="number"
                                class="max-w-[30px] max-h-[30px] font-semibold text-xs py-1.5 px-1.5 [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-outer-spin-button]:m-0 [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-inner-spin-button]:m-0"
                                :inputPadding="true"
                                v-model="generalTrip.age_range[1]"
                            />
                        </div>
                    </div>

                    <!-- field  -->
                    <div
                        class="flex flex-col items-center tablet-md:flex-row gap-4"
                    >
                        <div
                            class="basis-[248px] inline-flex items-center gap-1.5"
                        >
                            <label
                                for="email_address"
                                class="text-sm font-semibold text-base-100"
                                >Destination</label
                            >
                        </div>
                        <div class="flex-1 relative">
                            <button
                                type="button"
                                @click="toggleDropdown"
                                class="w-full border border-base-20 destinationInput rounded text-left customFocus"
                                :class="
                                    generalTrip.destinations.length <= 0
                                        ? 'p-3'
                                        : 'p-1'
                                "
                            >
                                <p
                                    v-if="generalTrip.destinations.length <= 0"
                                    class="text-base-40 text-sm font-normal"
                                >
                                    Choose Destination
                                </p>
                                <p v-else class="">
                                    <span
                                        class="bg-base-20 eachDestination rounded-md passHoverColorWhite py-[3px] text-xs inline-flex gap-1 items-center font-medium px-2 m-1 hover:bg-primary-100 hover:text-white"
                                        v-for="(
                                            destination, index
                                        ) in generalTrip.destinations"
                                        @click="eachHandleDestination"
                                        >{{ destination }}
                                        <CrossSvg
                                            class="text-base-50 inheritHoverColorWhite w-3 inline-block"
                                        />
                                    </span>
                                </p>
                                <span
                                    class="absolute transition-all duration-300 ease-in-out right-[14px] inline-block top-2/4 -translate-y-2/4 text-base-50"
                                    :class="
                                        showDropdown ? 'rotate-0' : 'rotate-180'
                                    "
                                >
                                    <ChevronDownSvg />
                                </span>
                            </button>

                            <div
                                v-if="showDropdown"
                                class="overflow-y-auto overflow-x-hidden select-dropdown small-scroll absolute top-full left-0 border max-h-[332px] bg-white border-base-20 mt-1 w-full rounded-md z-[9999]"
                            >
                                <div
                                    class=""
                                    v-for="destination in savedDestinations"
                                >
                                    <div
                                        class="flex items-center p-4 hover:bg-gray-50 rounded-t-md"
                                        :class="
                                            destination.child_destinations
                                                .length > 0
                                                ? 'border-b border-base-20'
                                                : ''
                                        "
                                    >
                                        <span class="inline-flex items-center">
                                            <input
                                                class="hidden simple-checkbox"
                                                type="checkbox"
                                                v-model="
                                                    generalTrip.destinations
                                                "
                                                :value="destination.name"
                                                :id="destination.slug"
                                            />
                                            <label
                                                :for="destination.slug"
                                                class="rounded-[3px] border border-dark w-4 h-4 cursor-pointer"
                                            ></label>
                                        </span>
                                        <label
                                            :for="destination.slug"
                                            class="text-base-500 ml-2 text-sm cursor-pointer font-medium"
                                        >
                                            {{ destination.name }}
                                        </label>
                                    </div>

                                    <div
                                        class="flex items-center my-1 mx-4 py-4 px-4 hover:bg-gray-50 rounded-md"
                                        v-if="
                                            destination.child_destinations
                                                .length > 0
                                        "
                                        v-for="child in destination.child_destinations"
                                    >
                                        <span class="flex items-center">
                                            <input
                                                class="hidden simple-checkbox"
                                                type="checkbox"
                                                v-model="
                                                    generalTrip.destinations
                                                "
                                                :value="child.name"
                                                :id="child.slug"
                                            />
                                            <label
                                                :for="child.slug"
                                                class="rounded-[3px] border border-dark w-4 h-4 cursor-pointer"
                                            ></label>
                                        </span>
                                        <label
                                            :for="child.slug"
                                            class="text-base-500 ml-2 text-sm cursor-pointer font-medium"
                                        >
                                            {{ child.name }}
                                        </label>
                                    </div>
                                </div>
                                <div
                                    class="text-right pt-2.5 pb-4 px-2 border-t border-base-20 bg-white sticky bottom-0 left-0 w-full"
                                >
                                    <button
                                        type="button"
                                        class="text-primary-100 font-normal text-sm hover:text-primary-100 underline-offset-4 hover:underline-offset-[6px] underline"
                                        @click="toggleDestinationModal"
                                    >
                                        Add New Destination
                                    </button>
                                </div>
                            </div>
                        </div>
                        <!--                        <ValidationError :errors="validationErrors.destination"/>-->
                    </div>
                    <!-- field  -->
                    <div class="flex flex-col tablet-md:flex-row gap-4">
                        <div
                            class="basis-[248px] inline-flex items-center gap-1.5"
                        >
                            <label
                                for="email_address"
                                class="text-sm font-semibold text-base-500"
                                >Activities</label
                            >
                        </div>
                        <div class="flex-1">
                            <v-select
                                class="w-full"
                                v-model="generalTrip.activities"
                                :options="activitiesData"
                                clearable
                                selectOnTab
                                multiple
                                placeholder="select trip activities"
                            >
                                <template #list-footer>
                                    <div
                                        class="text-right pt-2.5 pb-4 px-2 border-t border-base-20 bg-white sticky bottom-0 left-0 w-full"
                                    >
                                        <button
                                            type="button"
                                            class="text-primary-100 font-normal text-sm hover:text-primary-100 underline-offset-4 hover:underline-offset-[6px] underline"
                                            @click="toggleActivityModal"
                                        >
                                            Add New Actitvity
                                        </button>
                                    </div>
                                </template>
                            </v-select>
                            <ValidationError
                                :errors="validationErrors.activities"
                            />
                        </div>
                    </div>
                    <!-- Difficulty level field -->
                    <div class="flex flex-col tablet-md:flex-row gap-4">
                        <div
                            class="basis-[248px] inline-flex items-center gap-1.5"
                        >
                            <label
                                for="email_address"
                                class="text-sm font-semibold text-base-500"
                                >Difficulty Level</label
                            >
                        </div>
                        <div class="flex-1">
                            <v-select
                                class="w-full"
                                v-model="generalTrip.difficulty_level"
                                :options="difficultyLevelsData"
                                clearable
                                selectOnTab
                                placeholder="Select difficulty level"
                            >
                                <template #list-footer>
                                    <div
                                        class="text-right pt-2.5 pb-4 px-2 border-t font-normal border-base-20 bg-white w-full"
                                    >
                                        <button
                                            type="button"
                                            class="text-primary-100 font-normal text-sm hover:text-primary-100 underline-offset-4 hover:underline-offset-[6px] underline"
                                            @click="toggleDifficultyModal"
                                        >
                                            Add New Difficulty Level
                                        </button>
                                    </div>
                                </template>
                            </v-select>
                            <ValidationError
                                :errors="validationErrors.difficulty_level"
                            />
                        </div>
                    </div>
                    <!-- field  -->
                    <div class="flex flex-col tablet-md:flex-row gap-4">
                        <div
                            class="basis-[248px] inline-flex items-center gap-1.5"
                        >
                            <label
                                for="email_address"
                                class="text-sm font-semibold text-base-500"
                            >
                                Video URL</label
                            >
                        </div>
                        <div class="flex-1">
                            <Input
                                type="url"
                                placeholder="Paste your link here..."
                                v-model="generalTrip.video_url"
                                class="w-full"
                            />
                            <ValidationError
                                :errors="validationErrors.video_url"
                            />
                        </div>
                    </div>
                </div>

                <div class="max-w-[352px] w-full">
                    <!-- field  -->
                    <div class="">
                        <div
                            class="basis-[165px] inline-flex items-center gap-1.5"
                        >
                            <label
                                for="email_address"
                                class="text-sm font-semibold text-base-500"
                            >
                                Add Gallery</label
                            >
                            <span class="inline-block text-base-50">
                                <HelpToolSvg />
                            </span>
                        </div>
                        <div class="mt-4">
                            <div
                                class="rounded-lg p-4 cursor-pointer text-center border border-dark w-full"
                            >
                                <span
                                    class="inline-block text-center text-primary-100"
                                >
                                    <UploadSvg />
                                </span>
                                <p class="text-sm">
                                    <span
                                        @click="toggleImageModalGeneral"
                                        class="font-semibold text-primary-100"
                                        >Open Image Gallery</span
                                    >
                                </p>
                            </div>
                        </div>
                        <div
                            class="grid tablet-md:grid-cols-4 mt-4 gap-2"
                            v-if="
                                generalTrip.selectedImages &&
                                generalTrip.selectedImages.length > 0
                            "
                        >
                            <div
                                v-for="(
                                    selectedImage, index
                                ) in generalTrip.selectedImages"
                                :key="index"
                                class="w-[82px] h-[82px] mx-auto relative"
                            >
                                <img
                                    class="rounded-full w-full h-full object-cover"
                                    :src="selectedImage.path"
                                />
                                <button
                                    type="button"
                                    @click="() => removeSelectedImage(index)"
                                    class="bg-white absolute top-2/4 left-2/4 -translate-x-2/4 -translate-y-2/4 w-8 h-8 rounded-full flex items-center justify-center text-base-50 hover:text-alert-red"
                                >
                                    <DeleteSvg />
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 inline-flex items-center gap-1.5">
            <label
                for="email_address"
                class="text-sm font-semibold text-base-500"
            >
                Description</label
            >
        </div>

        <!-- <Input
            type="text"
            class="w-full min-h-[253px]"
            v-model="generalTrip.description"
        /> -->
        <div class="border-t border-b border-base-20 mt-4 p-6 min-h-[230px]">
            <Editor
                :note="generalTrip.description"
                class=""
                @save-note="saveNote"
            />
        </div>
        <ValidationError :errors="validationErrors.description" />

        <Button classes="py-[7px] px-6 inline-flex mt-8" button-type="submit">
            Save & Continue
        </Button>
    </form>

    <Modal
        v-if="newDestinationModal"
        title="Add New Destinations"
        @closeModal="closeModal"
    >
        <form @submit.prevent="createDestination">
            <div class="mt-4 border-t border-base-20"></div>
            <div class="space-y-4 mt-8">
                <!-- field -->
                <div class="flex flex-col tablet-md:flex-row gap-4">
                    <div class="basis-[248px] inline-flex items-center gap-1.5">
                        <label
                            for="name"
                            class="text-sm font-semibold text-base-500"
                        >
                            Name</label
                        >
                    </div>
                    <div class="flex-1">
                        <Input
                            type="text"
                            placeholder="Enter Destination Name"
                            class="w-full"
                            v-model="destinationFormData.name"
                        />
                    </div>
                </div>

                <!-- field -->
                <div class="flex flex-col tablet-md:flex-row gap-4">
                    <div class="basis-[248px] inline-flex items-center gap-1.5">
                        <label
                            for="parent_dest"
                            class="text-sm font-semibold text-base-500"
                        >
                            Select Parent</label
                        >
                    </div>
                    <div class="flex items-center gap-1.5 flex-1">
                        <v-select
                            class="w-full"
                            v-model="destinationFormData.parent_id"
                            :options="parentDestinations"
                            clearable
                            selectOnTab
                            placeholder="__Select Parent Destination__"
                        >
                        </v-select>
                    </div>
                </div>

                <div class="">
                    <Button type="submit" class="px-4 py-2"> Add </Button>
                </div>
            </div>
        </form>
    </Modal>

    <!--    Activity-->

    <Modal
        v-if="newActivityModal"
        title="Add New Activity"
        @closeModal="closeModal"
    >
        <form @submit.prevent="createActivity">
            <div class="mt-4 border-t border-base-20"></div>
            <div class="space-y-4 mt-8">
                <!-- field -->
                <div class="flex flex-col tablet-md:flex-row gap-4">
                    <div class="basis-[248px] inline-flex items-center gap-1.5">
                        <label
                            for="email_address"
                            class="text-sm font-semibold text-base-500"
                        >
                            Name</label
                        >
                    </div>
                    <div class="flex-1">
                        <Input
                            type="text"
                            placeholder="Enter Activity Name"
                            class="w-full"
                            v-model="activityFormData.name"
                        />
                        <ValidationError
                            :errors="activityValidationErrors.name"
                        />
                    </div>
                </div>

                <div class="flex gap-4">
                    <Button type="submit" class="px-4 py-2"> Add </Button>
                </div>
            </div>
        </form>
    </Modal>
    <!-- Difficulty Modal -->
    <Modal
        v-if="newDifficultyModal"
        title="Add New Difficulty"
        @close-modal="closeModal"
    >
        <DifficultyCreateModal
            @save-modal="saveDifficulty"
            @close-modal="closeModal"
        ></DifficultyCreateModal>
    </Modal>

    <!--    Image Modal -->

    <Modal
        v-if="imageModal"
        title="Add image(s) to gallery"
        @closeModal="closeModal"
    >
        <form @submit.prevent="uploadInGalleryGeneralTrip">
            <div class="">
                <div class="">
                    <div class="mt-4">
                        <input
                            type="file"
                            name="gallery-upload"
                            ref="fileInput"
                            id="gallery-upload"
                            accept="image/*"
                            style="display: none"
                            multiple
                            @change="previewImages"
                        />
                        <label for="gallery-upload">
                            <div
                                class="rounded-lg p-4 cursor-pointer text-center border border-dark w-full"
                            >
                                <span
                                    class="inline-block text-center text-primary-100"
                                >
                                    <UploadSvg />
                                </span>
                                <p class="text-sm mt-3">
                                    <span class="font-semibold text-primary-100"
                                        >Click to upload</span
                                    >
                                    or drag and drop
                                </p>
                                <p class="text-xs mt-1">
                                    PNG, JPG, Max upload size 2MB.
                                </p>
                            </div>
                        </label>
                    </div>

                    <template v-if="imageUrls.length > 0">
                        <ul class="flex flex-wrap gap-4 mt-4">
                            <li
                                v-for="(url, index) in imageUrls"
                                :key="url"
                                class="max-w-[172px] w-full relative p-2 rounded-xl border border-base-30"
                            >
                                <img
                                    class="w-full rounded-lg h-full object-cover"
                                    :src="url"
                                    alt="Preview"
                                    width="172px"
                                    height="172px"
                                />
                                <button
                                    type="button"
                                    @click="removeUploadedImageGeneral(index)"
                                    class="bg-white absolute top-2/4 left-2/4 -translate-x-2/4 -translate-y-2/4 w-8 h-8 rounded-full flex items-center justify-center text-base-50 hover:text-alert-red"
                                >
                                    <DeleteSvg />
                                </button>
                            </li>
                        </ul>
                    </template>

                    <span
                        class="text-alert-red text-sm flex items-start my-2"
                        v-for="(
                            errors, index, position
                        ) in validationErrors.images"
                        :key="index"
                    >
                        <span v-for="error in errors" :key="error">
                            <span class="inline-block mr-2 align-middle">
                                <ErrorSvg />
                            </span>
                            {{ error }}
                        </span>
                    </span>
                </div>
            </div>

            <Button type="submit" classes="py-[7px] px-6 my-2">
                Upload Image
            </Button>
        </form>
        <hr />

        <!--       <template v-if="images.length > 0">
            <div v-for="(image, key) in images" :key="key">
                <input
                    type="checkbox"
                    :id="image.id"
                    :value="image"
                    :checked="
                        Array.isArray(generalTrip.selectedImages) &&
                        generalTrip.selectedImages
                            .map((img) => img.id)
                            .includes(image.id)
                    "
                    @change="updateSelectedImages(image)"
                />
                <label :for="image.id">
                    <img
                        :src="image.path"
                        :alt="key"
                        height="100px"
                        width="100px"
                    />
                </label>
            </div>
        </template>-->

        <template v-if="images.length > 0">
            <ul class="flex flex-wrap gap-4 mt-4">
                <li
                    v-for="(image, index) in images"
                    :key="image"
                    class="max-w-[172px] w-full relative p-2 rounded-xl border border-base-30"
                >
                    <input
                        type="checkbox"
                        :id="image.id"
                        :value="image"
                        :checked="
                            Array.isArray(generalTrip.selectedImages) &&
                            generalTrip.selectedImages
                                .map((img) => img.id)
                                .includes(image.id)
                        "
                        @change="updateSelectedImages(image)"
                    />

                    <label :for="image.id">
                        <img
                            :src="image.path"
                            :alt="index"
                            class="w-full rounded-lg h-full object-cover"
                            width="172px"
                            height="172px"
                        />
                    </label>
                </li>
            </ul>
        </template>
    </Modal>
</template>
