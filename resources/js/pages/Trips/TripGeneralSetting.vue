<script lang="ts" setup>
import Button from "@/components/Button.vue";
import ButtonOutline from "@/components/ButtonOutline.vue";
import HorizontalDotSvg from "@/svgs/HorizontalDotSvg.vue";
import DeleteAlertSvg from "@/svgs/DeleteAlertSvg.vue";
import DifficultyCreateModal from "@/components/Difficulty/CreateModal.vue";
import Editor from "@/components/Editor.vue";
import Input from "@/components/Input.vue";
import Modal from "@/components/Modal.vue";
import SelectField from "@/components/SelectField.vue";
import ValidationError from "@/components/ValidationError.vue";
import { useAuthStore } from "@/store/useAuthStore.js";
import { useTripStore } from "@/store/useTripStore";
import ChevronDownSvg from "@/svgs/ChevronDownSvg.vue";
import ChevronFatDownSvg from "@/svgs/ChevronFatDownSvg.vue";
import CrossSvg from "@/svgs/CrossSvg.vue";
import FatCrossSvg from "@/svgs/FatCrossSvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import LinkSvg from "@/svgs/LinkSvg.vue";
import UploadSvg from "@/svgs/UploadSvg.vue";
import { createToaster } from "@/toast";
import Slider from "@vueform/slider";
import "@vueform/slider/themes/default.css";
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import { useDebounceFn } from "@vueuse/core";
import axios, { AxiosError, AxiosResponse } from "axios";
import { storeToRefs } from "pinia";
import { onMounted, onUnmounted, ref, watch, reactive } from "vue";
import { useRoute, useRouter } from "vue-router";
import useGalleryFunctions from "@/composables/useGalleryFunctions.js";
import useImageModal from "@/composables/useImageModal.js";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import TheSectionHeader from "@/pages/Trips/components/TheSectionHeader.vue";

const authStore = useAuthStore();
const tripStore = useTripStore();
const { generalTrip } = storeToRefs(tripStore);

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
const showDescription = ref(false);
const redirectUrl = import.meta.env.VITE_HOSTING_DOMAIN.slice(8);
const domain = authStore.user.domain;

const ErrorModal = ref(false);
const { imageModal, images, toggleImageModal, getGalleryImages } =
    useImageModal();
const {
    fileInput,
    imageUrls,
    previewImages,
    removeUploadedImage,
    uploadInGallery,
    imageDrop,
    upload_in_progress
} = useGalleryFunctions();

let seoSelectedImage = ref({
    facebook: null,
    twitter: null,
});
let seoSocialType = ref(null);

onMounted(() => {
    if (route.name === "trips-edit") {
        tripStore.setOldSlug(route.params.slug);
        generalTrip.value.slug = route.params.slug;
        fetchTripData();
        tripStore.setInitialTripSaved();
        tripStore.markTripAsSaved();
    } else {
        if (generalTrip.value.slug.length > 0) {
            checkIfTripExists(generalTrip.value.slug);
        }
        createInitialTrip();
    }
    getDurations();
    getActivities();
    getDifficultyLevels();
    getParentAndChildDestinations();
    fetchParentDestinations();
    fetchSeo();
    tripStore.fetchCategories(true);
    getGalleryImages();
    window.addEventListener("click", emitAfterClickOutside, false);
});

interface createDestinationInterface {
    name?: string;
    parent_id?: string | number | null;
}

interface destinationValidationErrorsInterface {
    name: Array<string>;
}

interface createActivityInterface {
    name?: string;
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
    name: "",
    parent_id: "",
});

const destinationValidationErrors = ref<destinationValidationErrorsInterface>({
    name: [],
});

const activityFormData = ref<createActivityInterface>({
    name: "",
});

const activityValidationErrors = ref<activityValidationErrorsInterface>({
    name: [],
});

const tempSelectedImages = ref([]);

const fetchTripData = () => {
    axios
        .get(`/api/v1/trips/${generalTrip.value.slug}`)
        .then((response: AxiosResponse) => {
            showDescription.value = true;
            generalTrip.value = response.data.data.trip;
            tripStore.setOldSlug(generalTrip.value.slug);
        })
        .catch((error: AxiosError) => {
            toast.error("Unable to fetch trip data");
        });
};

const getDurations = () => {
    axios
        .get("/api/v1/get-durations")
        .then((response: AxiosResponse) => {
            duration.value = response.data.data.durations;
        })
        .catch((error: AxiosError) => {
            toast.error("Unable to fetch durations");
        });
};

const getActivities = () => {
    axios
        .get("/api/v1/get-trip-activities")
        .then((response: AxiosResponse) => {
            activitiesData.value = response.data.data.activities;
        })
        .catch((error: AxiosError) => {
            toast.error("Unable to fetch activities");
        });
};

const getDifficultyLevels = () => {
    axios
        .get("/api/v1/get-difficulty-level")
        .then((response: AxiosResponse) => {
            difficultyLevelsData.value = response.data.data.difficulties;
        })
        .catch((error: AxiosError) => {
            toast.error("Unable to fetch difficulty levels");
        });
};
const saveDifficulty = (difficulty) => {
    difficultyLevelsData.value.push(difficulty);
    generalTrip.value.difficulty_level = difficulty;
};
const getParentAndChildDestinations = (): void => {
    axios
        .get("/api/v1/trip/get-parent-and-child-destinations")
        .then((response) => {
            savedDestinations.value = response.data;
        })
        .catch((error) => {
            toast.error(error.response.data.message);
        });
};

function createInitialTrip(): void {
    axios
        .get("/api/v1/trip/default")
        .then((response: AxiosResponse) => {
            // @ts-expect-error
            showDescription.value = true;
            tripStore.setOldSlug(response.data.trip.slug);
        })
        .catch((error: AxiosError) => {
            toast.error("Unable to create trip");
        });
}

const checkIfTripExists = (slug) => {
    axios
        .get(`/api/v1/trip/check-if-trip-exists/${slug ?? ""}`)
        .then((response: AxiosResponse) => {
            if (response.status === 200) {
                router.push({
                    name: "trips-edit",
                    params: {
                        slug: generalTrip.value.slug,
                    },
                });
            }
        })
        .catch((error: AxiosError) => {});
};

/**
 * Emit after save
 */
const emits = defineEmits<{
    (event: "saved", menu: string): void;
}>();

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

const saveChangedData = () => {
    updateTrip(false);
}

const updateTrip = (showToast = true): void => {
    resetValidationErrors();
    const form = new FormData();
    form.append("_method", "PUT");
    form.append("name", generalTrip.value.name);
    form.append("slug", generalTrip.value.slug);
    form.append("duration_type", generalTrip.value.duration_type);
    form.append("duration_value_day", generalTrip.value.duration_value_day);
    form.append("description", JSON.stringify(generalTrip.value.description));
    form.append("video_url", generalTrip.value.video_url ?? "");
    form.append(
        "difficulty_level",
        generalTrip.value.difficulty_level
            ? generalTrip.value.difficulty_level.slug
            : null,
    );
    form.append("activities", JSON.stringify(generalTrip.value.activities));
    form.append("destinations", generalTrip.value.destinations);
    form.append("is_active", generalTrip.value.is_active ? "1" : "0");
    form.append("age_range", JSON.stringify(generalTrip.value.age_range));
    if (Array.isArray(generalTrip.value.selectedImages)) {
        form.append(
            "gallery_ids",
            JSON.stringify(
                generalTrip.value.selectedImages.map((image) => image.id),
            ),
        );
    }

    axios({
        method: "POST",
        url: `/api/v1/trips/${tripStore.getOldSlug}`,
        data: form,
    })
        .then((response: AxiosResponse) => {
            const message = tripStore.isInitialTrip
                ? "Created successfully"
                : "Updated successfully";

            tripStore.setOldSlug(generalTrip.value.slug);
            tripStore.setInitialTripSaved();
            tripStore.markTripAsSaved();
            resetValidationErrors();
            if(showToast){
                toast.success(message);
            }
            emits("saved", "ItinerarySetting");
        })
        .catch((error: AxiosError) => {
            if (error.response.status === 422) {
                // @ts-expect-error
                validationErrors.value = error.response?.data?.errors;
            }
            const errorMessage = tripStore.isInitialTrip
                ? "Unable to create trip"
                : "Unable to update trip";
            toast.error(errorMessage);
        });
};

/**
 * Trip slug
 */

function generateSlug(name: string): string {
    return name
        .trim()
        .toLowerCase()
        .replace(/\s+/g, "-")
        .replace(/[^a-z0-9-]/g, "");
}

const debouncedSlugGenerator = useDebounceFn(
    () => {
        if (tripStore.isInitialTrip) {
            generalTrip.value.slug = generateSlug(generalTrip.value.name);
        }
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
            toast.success("Image uploaded successfully");
            galleryDirective.selectedOption = 'library';
        })
        .catch((error) => {
            validationErrors.value.images = error.response.data.errors;
            ErrorModal.value = true;
            toast.error("Unable to upload images");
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

const updateSelectedImages = (image, socialType = null): void => {
    seoSocialType = socialType;

    if (seoSocialType) {
        seoSelectedImage.value[seoSocialType] = image;
    } else {
        const imageId = image.id;
        if (
            generalTrip.value.selectedImages
                .map((img) => img.id)
                .includes(imageId)
        ) {
            generalTrip.value.selectedImages =
                generalTrip.value.selectedImages.filter(
                    (sImg) => sImg.id !== imageId,
                );
        } else {
            generalTrip.value.selectedImages.push(image);
        }
    }
};

const fetchParentDestinations = () => {
    axios
        .get("/api/v1/trip/get-parent-destinations")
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
        .get("/api/v1/get-seo")
        .then((response) => {
            seoData.value = response.data.data;
        })
        .catch((error) => {});
};

const createDestination = (): void => {
    const form = new FormData();
    form.append("name", destinationFormData.value.name);
    form.append("parent_id", destinationFormData.value.parent_id.label ?? "");

    axios({
        method: "POST",
        url: "/api/v1/trip/destinations",
        data: form,
        headers: { "Content-Type": "multipart/form-data" },
    })
        .then((response: AxiosResponse) => {
            newDestinationModal.value = false;
            destinationFormData.value = {
                name: "",
                parent_id: "",
            };
            getParentAndChildDestinations();
            fetchParentDestinations();
            generalTrip.value.destinations.push(response.data.data.label);
            toast.success("Created successfully");
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            destinationValidationErrors.value = error.response.data.errors;
        });
};

const createActivity = (): void => {
    const form = new FormData();
    form.append("name", activityFormData.value.name);

    axios({
        method: "POST",
        url: "/api/v1/trip/activities",
        data: form,
        headers: { "Content-Type": "multipart/form-data" },
    })
        .then((response: AxiosResponse) => {
            newActivityModal.value = false;
            activityFormData.value = [];
            activitiesData.value.push(response.data.data);
            generalTrip.value.activities.push(response.data.data);
            toast.success("Created successfully");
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
const toggleImageModalGeneral = (socialType = null): void => {
    seoSocialType = socialType;
    imageUrls.value = [];
    validationErrors.value.images = [];
    if (socialType == null) {
        tempSelectedImages.value = [...generalTrip.value.selectedImages];
    }
    toggleImageModal();
};

function closeModal(closeGallery = null) {
    document.body.classList.remove("overflow-hidden");
    newDestinationModal.value = false;
    newActivityModal.value = false;
    newDifficultyModal.value = false;
    imageModal.value = false;

    if (closeGallery !== null) {
        generalTrip.value.selectedImages = [...tempSelectedImages.value];
    }
}

const emitAfterClickOutside = (event) => {
    if (
        !event.target.closest(".select-dropdown") &&
        !event.target.closest(".destinationInput")
    ) {
        showDropdown.value = false;
    }
};

onUnmounted(() => {
    window.removeEventListener("click", emitAfterClickOutside, false);
});
const saveNote = (note) => {
    generalTrip.value.description = note;
};

function updateSlugDirectly(slug: string): void {
    generalTrip.value.slug = generateSlug(slug);
}

function closeModal2() {
    document.body.classList.remove("overflow-hidden");
    ErrorModal.value = false;
}
function updateAgeRange(count: string, index: number): void {
    const newValue = parseInt(count);
    if (!isNaN(newValue)) {
        generalTrip.value.age_range[index] = newValue;
    }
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
const toggleAttachmentDetail = (image): void => {
    galleryFormData.value.id = image.id;
    galleryFormData.value.title = image.title;
    galleryFormData.value.caption = image.caption;
    galleryFormData.value.path = image.path;
    galleryFormData.value.alt_text = image.alt_text;
    galleryFormData.value.width = image.width;
    galleryFormData.value.height = image.height;
    galleryFormData.value.size = image.size;
    galleryFormData.value.created_at = image.created_at;
    galleryDirective.attachmentDetail = true;
    imageId.value = image.id;
};

const updateImageInfo = (): void => {
    axios
        .put(
            `/api/v1/gallery/update-image-info/${imageId.value}`,
            galleryFormData.value,
        )
        .then((response: AxiosResponse) => {
            getGalleryImages();
            toast.success("Image Info updated successfully");
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            ValidationErrors.value = error.response.data.errors;
        });
};
const galleryDirective = reactive({
    attachmentDetail: false,
    selectedOption: "library",
});

function handleTabChange(event) {
    galleryDirective.selectedOption = event.target.value;
}

const previewImagesGallery = ()=>{
    previewImages();
    uploadInGalleryGeneralTrip();
}

const dropImagesGallery = ($event)=>{
    imageDrop($event);
    uploadInGalleryGeneralTrip();
}
</script>

<template>
    <form @submit.prevent="updateTrip">
        <div>
            <the-section-header
                :page-id="generalTrip.id ? generalTrip.id : null"
                :seoSelectedImage="seoSelectedImage"
                :trip-url="`${authStore.user.agency_domain}/${
                    seoData.trip ?? ''
                }/${generalTrip.slug}/`"
                @removeSeoSelectedImage="removeSeoSelectedImage"
                @toggleImageModalGeneral="toggleImageModalGeneral"
                @updateSelectedImages="updateSelectedImages"
                @saveChangedData="saveChangedData"
            >
                General
            </the-section-header>
            <div class="border-b border-base-20 pt-4 mb-6"></div>
            <!-- field  -->
            <div class="flex flex-col tablet-md:flex-row gap-4">
                <div class="basis-[200px] inline-flex items-center gap-1.5">
                    <label
                        class="text-sm font-semibold text-base-100"
                        for="email_address"
                    >
                        Section Title</label
                    >
                </div>
                <div class="flex-1">
                    <Input
                        v-model="generalTrip.name"
                        class="w-full"
                        placeholder="Title goes here..."
                        type="string"
                    />
                    <ValidationError :errors="validationErrors.name" />
                </div>
            </div>
            <!-- field  -->
            <div class="flex flex-col mt-6 tablet-md:flex-row gap-4 w-full">
                <div class="basis-[200px] inline-flex items-center gap-1.5">
                    <label
                        class="text-sm font-semibold text-base-100"
                        for="email_address"
                        >URL</label
                    >
                </div>
                <div class="flex-1">
                    <div class="flex items-center">
                        <Input
                            :value="`${authStore.user.agency_domain}/${
                                seoData.trip ?? ''
                            }/`"
                            class="text-base-40 flex-1 rounded-tr-[0] rounded-br-[0]"
                            readonly
                            type="url"
                        />
                        <Input
                            :value="`${generalTrip.slug}/`"
                            class="rounded-tl-[0] flex-1 rounded-bl-[0]"
                            placeholder="add-trip-slug"
                            type="text"
                            @change="updateSlugDirectly($event.target.value)"
                        />
                        <a
                            :href="`${authStore.user.agency_domain}/${
                                seoData.trip ?? ''
                            }/${generalTrip.slug}/`"
                            class="inline-block text-base-50 hover:text-primary-100 ml-1.5 cursor-pointer"
                            target="_blank"
                        >
                            <LinkSvg />
                        </a>
                    </div>
                    <ValidationError :errors="validationErrors.slug" />
                </div>
            </div>
            <div class="flex gap-8 mt-6">
                <div class="space-y-6 flex-1">
                    <!-- field  -->
                    <div class="flex flex-col tablet-md:flex-row gap-4">
                        <div
                            class="basis-[200px] inline-flex items-center gap-1.5"
                        >
                            <label
                                class="text-sm font-semibold text-base-100"
                                for="email_address"
                                >Duration</label
                            >
                        </div>
                        <div class="">
                            <div class="flex items-center gap-1.5">
                                <div class="">
                                    <Input
                                        v-model="generalTrip.duration_value_day"
                                        class="max-w-[100px]"
                                        type="text"
                                        v-numericOnly
                                    />
                                </div>

                                <div class="">
                                    <SelectField
                                        v-model="generalTrip.duration_type"
                                        :lists="duration"
                                        class="min-w-[100px] w-full"
                                        nameKey="title"
                                        valueKey="slug"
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
                            class="basis-[200px] inline-flex items-center gap-1.5"
                        >
                            <label
                                class="text-sm font-semibold text-base-100"
                                for="email_address"
                                >Age Range</label
                            >
                        </div>
                        <div class="flex-1 flex gap-1 items-center">
                            <!-- <Input
                                v-model="generalTrip.age_range[0]"
                                :inputPadding="true"
                                class="basis-[30px] w-full grow font-semibold text-xs [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-outer-spin-button]:m-0 [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-inner-spin-button]:m-0 py-1.5 px-1.5"
                                type="number"
                            /> -->
                            <div
                                contenteditable="true"
                                @input="
                                    updateAgeRange($event.target.textContent, 0)
                                "
                                class="font-semibold text-xs py-1.5 px-1.5 openInput rounded shadow-1 border border-base-30 text-base-100"
                            >
                                {{ generalTrip.age_range[0] }}
                            </div>
                            <Slider
                                id="title-size"
                                v-model="generalTrip.age_range"
                                :tooltips="false"
                            ></Slider>

                            <div
                                contenteditable="true"
                                @input="
                                    updateAgeRange($event.target.textContent, 1)
                                "
                                v-numericOnly
                                class="font-semibold text-xs py-1.5 px-1.5 openInput rounded shadow-1 border border-base-30 text-base-100"
                            >
                                {{ generalTrip.age_range[1] }}
                            </div>

                            <!-- <Input
                                v-model="generalTrip.age_range[1]"
                                :inputPadding="true"
                                class="max-w-[30px] max-h-[30px] font-semibold text-xs py-1.5 px-1.5 [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-outer-spin-button]:m-0 [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-inner-spin-button]:m-0"
                                type="number"
                            /> -->
                            <!-- <label class="sliderInput inline-grid align-top items-center border py-1.5 px-1  " >
                                <input type="number" @input="updateParentValue"  v-model="generalTrip.age_range[1]"   />
                            </label> -->
                        </div>
                    </div>

                    <!-- field  -->
                    <div
                        class="flex flex-col items-center tablet-md:flex-row gap-4"
                    >
                        <div
                            class="basis-[200px] inline-flex items-center gap-1.5"
                        >
                            <label
                                class="text-sm font-semibold text-base-100"
                                for="email_address"
                                >Destination</label
                            >
                        </div>
                        <div class="flex-1 relative">
                            <button
                                :class="
                                    generalTrip.destinations.length <= 0
                                        ? 'px-3 py-[11px]'
                                        : 'px-1 py-[3px]'
                                "
                                class="w-full border border-base-30 destinationInput rounded text-left customFocus"
                                type="button"
                                @click="toggleDropdown"
                            >
                                <p
                                    v-if="generalTrip.destinations.length <= 0"
                                    class="text-base-40 text-sm font-normal"
                                >
                                    Choose Destination
                                </p>
                                <p v-else class="">
                                    <span
                                        v-for="(
                                            destination, index
                                        ) in generalTrip.destinations"
                                        class="bg-base-20 eachDestination rounded-md group py-[5px] text-xs inline-flex gap-1 items-center font-medium px-2 m-1 hover:bg-primary-100 hover:text-white"
                                        @click="eachHandleDestination"
                                        >{{ destination }}
                                        <FatCrossSvg
                                            class="scale-[0.8] text-base-50 group-hover:text-white group-focus:text-white w-3 inline-block"
                                        />
                                    </span>
                                </p>
                                <span
                                    :class="
                                        showDropdown ? 'rotate-180' : 'rotate-0'
                                    "
                                    class="absolute transition-all scale-75 duration-300 ease-in-out right-[14px] inline-block top-2/4 -translate-y-2/4 text-base-50"
                                >
                                    <ChevronFatDownSvg />
                                </span>
                            </button>
                            <transition
                                enter-active-class="transition ease-out duration-100"
                                enter-from-class="transform opacity-0 scale-95"
                                enter-to-class="transform opacity-100 scale-100"
                                leave-active-class="transition ease-in duration-75"
                                leave-from-class="transform opacity-100 scale-100"
                                leave-to-class="transform opacity-0 scale-95"
                            >
                                <div
                                    v-if="showDropdown"
                                    class="overflow-y-auto overflow-x-hidden select-dropdown small-scroll absolute top-full left-0 border max-h-[332px] bg-white border-base-20 mt-1 w-full rounded-md z-[9999]"
                                >
                                    <div
                                        v-for="destination in savedDestinations"
                                        class=""
                                    >
                                        <div
                                            :class="
                                                destination.child_destinations
                                                    .length > 0
                                                    ? 'border-b border-base-20'
                                                    : ''
                                            "
                                            class="flex items-center p-4 hover:bg-gray-50 rounded-t-md"
                                        >
                                            <span
                                                class="inline-flex items-center"
                                            >
                                                <input
                                                    :id="destination.slug"
                                                    v-model="
                                                        generalTrip.destinations
                                                    "
                                                    :value="destination.name"
                                                    class="hidden simple-checkbox2"
                                                    type="checkbox"
                                                />
                                                <label
                                                    :for="destination.slug"
                                                    class="rounded-[3px] border border-dark w-4 h-4 cursor-pointer"
                                                ></label>
                                            </span>
                                            <label
                                                :for="destination.slug"
                                                class="text-base-100 ml-2 text-sm cursor-pointer font-medium"
                                            >
                                                {{ destination.name }}
                                            </label>
                                        </div>

                                        <div
                                            v-for="child in destination.child_destinations"
                                            v-if="
                                                destination.child_destinations
                                                    .length > 0
                                            "
                                            class="flex items-center my-1 mx-4 py-4 px-4 hover:bg-gray-50 rounded-md"
                                        >
                                            <span class="flex items-center">
                                                <input
                                                    :id="child.slug"
                                                    v-model="
                                                        generalTrip.destinations
                                                    "
                                                    :value="child.name"
                                                    class="hidden simple-checkbox2"
                                                    type="checkbox"
                                                />
                                                <label
                                                    :for="child.slug"
                                                    class="rounded-[3px] border border-dark w-4 h-4 cursor-pointer"
                                                ></label>
                                            </span>
                                            <label
                                                :for="child.slug"
                                                class="text-base-100 ml-2 text-sm cursor-pointer font-medium"
                                            >
                                                {{ child.name }}
                                            </label>
                                        </div>
                                    </div>
                                    <div
                                        class="text-right pt-2.5 pb-4 px-2 border-t border-base-20 bg-white sticky bottom-0 left-0 w-full"
                                    >
                                        <button
                                            class="text-primary-100 font-normal text-sm hover:text-primary-100 underline-offset-4 hover:underline-offset-[6px] underline"
                                            type="button"
                                            @click="toggleDestinationModal"
                                        >
                                            Add New Destination
                                        </button>
                                    </div>
                                </div>
                            </transition>
                        </div>
                        <!--                        <ValidationError :errors="validationErrors.destination"/>-->
                    </div>
                    <!-- field  -->
                    <div class="flex flex-col tablet-md:flex-row gap-4">
                        <div
                            class="basis-[200px] inline-flex items-center gap-1.5"
                        >
                            <label
                                class="text-sm font-semibold text-base-100"
                                for="email_address"
                                >Activities</label
                            >
                        </div>
                        <div class="flex-1">
                            <v-select
                                v-model="generalTrip.activities"
                                :options="activitiesData"
                                class="w-full"
                                clearable
                                multiple
                                placeholder="select trip activities"
                                selectOnTab
                            >
                                <template v-slot:no-options>
                                    <span></span>
                                </template>
                                <template #list-footer>
                                    <div
                                        class="text-right pt-2.5 pb-4 px-2 border-t border-base-20 bg-white sticky bottom-0 left-0 w-full"
                                    >
                                        <button
                                            class="text-primary-100 font-normal text-sm hover:text-primary-100 underline-offset-4 hover:underline-offset-[6px] underline"
                                            type="button"
                                            @click="toggleActivityModal"
                                        >
                                            Add New Activity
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
                            class="basis-[200px] inline-flex items-center gap-1.5"
                        >
                            <label
                                class="text-sm font-semibold text-base-100"
                                for="email_address"
                                >Difficulty Level</label
                            >
                        </div>
                        <div class="flex-1">
                            <v-select
                                v-model="generalTrip.difficulty_level"
                                :options="difficultyLevelsData"
                                class="w-full"
                                clearable
                                placeholder="Select difficulty level"
                                selectOnTab
                            >
                                <template v-slot:no-options>
                                    <span></span>
                                </template>
                                <template #list-footer>
                                    <div
                                        class="text-right pt-2.5 pb-4 px-2 border-t font-normal border-base-20 bg-white w-full"
                                    >
                                        <button
                                            class="text-primary-100 font-normal text-sm hover:text-primary-100 underline-offset-4 hover:underline-offset-[6px] underline"
                                            type="button"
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
                            class="basis-[200px] inline-flex items-center gap-1.5"
                        >
                            <label
                                class="text-sm font-semibold text-base-100"
                                for="email_address"
                            >
                                Video URL</label
                            >
                        </div>
                        <div class="flex-1">
                            <Input
                                v-model="generalTrip.video_url"
                                class="w-full"
                                placeholder="Paste your link here..."
                                type="url"
                            />
                            <ValidationError
                                :errors="validationErrors.video_url"
                            />
                        </div>
                    </div>
                </div>

                <div class="max-w-[250px] xl:max-w-[352px] w-full">
                    <!-- field  -->
                    <div class="">
                        <div
                            class="basis-[165px] inline-flex items-center gap-1.5"
                        >
                            <label
                                class="text-sm font-semibold text-base-100"
                                for="email_address"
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
                                @click="toggleImageModalGeneral(null)"
                            >
                                <span
                                    class="inline-block text-center text-primary-100"
                                >
                                    <UploadSvg />
                                </span>
                                <p class="text-sm">
                                    <span class="font-semibold text-primary-100"
                                        >Open Image Gallery</span
                                    >
                                </p>
                            </div>
                        </div>
                        <div
                            v-if="
                                generalTrip.selectedImages &&
                                generalTrip.selectedImages.length > 0
                            "
                            class="grid tablet-md:grid-cols-4 mt-4 gap-2"
                        >
                            <div
                                v-for="(
                                    selectedImage, index
                                ) in generalTrip.selectedImages"
                                :key="index"
                                class="w-[82px] h-[58px] mx-auto group relative"
                            >
                                <img
                                    :src="selectedImage.path"
                                    class="rounded-md w-full h-full object-cover"
                                />
                                <button
                                    class="bg-white absolute group-hover:opacity-100 opacity-0 top-2/4 left-2/4 -translate-x-2/4 -translate-y-2/4 w-8 h-8 rounded-full flex items-center justify-center text-base-50 hover:text-alert-red"
                                    type="button"
                                    @click="() => removeSelectedImage(index)"
                                >
                                    <DeleteSvg />
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6">
            <label
                class="text-sm font-semibold text-base-100 block"
                for="email_address"
            >
                Description</label
            >
        </div>

        <div
            v-if="showDescription"
            class="border-t border-b border-base-20 mt-4 p-6 min-h-[230px] relative z-[100]"
        >
            <Editor
                :note="generalTrip.description"
                class=""
                @save-note="saveNote"
            />
        </div>
        <ValidationError :errors="validationErrors.description" />

        <Button button-type="submit" classes="py-[7px] px-6 inline-flex mt-8">
            Save & Continue
        </Button>
    </form>
    <transition
        enter-active-class="transition ease-out duration-100"
        enter-from-class="transform opacity-0 scale-95"
        enter-to-class="transform opacity-100 scale-100"
        leave-active-class="transition ease-in duration-75"
        leave-from-class="transform opacity-100 scale-100"
        leave-to-class="transform opacity-0 scale-95"
    >
        <Modal
            v-if="newDestinationModal"
            :max-height="'max-height-auto'"
            :overflow-true="'overflow-y-hidden'"
            title="Add New Destinations"
            @closeModal="closeModal"
        >
            <form @submit.prevent="createDestination">
                <div class="mt-4 border-t border-base-20"></div>
                <div class="space-y-4 mt-8">
                    <!-- field -->
                    <div class="flex flex-col tablet-md:flex-row gap-4">
                        <div
                            class="basis-[200px] inline-flex items-center gap-1.5"
                        >
                            <label
                                class="text-sm font-semibold text-base-100"
                                for="name"
                            >
                                Name</label
                            >
                        </div>
                        <div class="flex-1">
                            <Input
                                v-model="destinationFormData.name"
                                class="w-full"
                                placeholder="Enter Destination Name"
                                type="text"
                            />
                        </div>
                    </div>

                    <!-- field -->
                    <div class="flex flex-col tablet-md:flex-row gap-4">
                        <div
                            class="basis-[200px] inline-flex items-center gap-1.5"
                        >
                            <label
                                class="text-sm font-semibold text-base-100"
                                for="parent_dest"
                            >
                                Select Parent</label
                            >
                        </div>
                        <div class="flex items-center gap-1.5 flex-1">
                            <v-select
                                v-model="destinationFormData.parent_id"
                                :options="parentDestinations"
                                class="w-full"
                                clearable
                                placeholder="Select Parent Destination"
                                selectOnTab
                            >
                                <template v-slot:no-options>
                                    <span></span>
                                </template>
                            </v-select>
                        </div>
                    </div>

                    <div class="">
                        <Button class="px-6 py-2" type="submit"> Add</Button>
                    </div>
                </div>
            </form>
        </Modal>
    </transition>

    <!--    Activity-->
    <transition
        enter-active-class="transition ease-out duration-100"
        enter-from-class="transform opacity-0 scale-95"
        enter-to-class="transform opacity-100 scale-100"
        leave-active-class="transition ease-in duration-75"
        leave-from-class="transform opacity-100 scale-100"
        leave-to-class="transform opacity-0 scale-95"
    >
        <Modal
            v-if="newActivityModal"
            :max-height="'max-height-auto'"
            title="Add New Activity"
            @closeModal="closeModal"
        >
            <form @submit.prevent="createActivity">
                <div class="mt-4 border-t border-base-20"></div>
                <div class="space-y-4 mt-8">
                    <!-- field -->
                    <div class="flex flex-col tablet-md:flex-row gap-4">
                        <div
                            class="basis-[200px] inline-flex items-center gap-1.5"
                        >
                            <label
                                class="text-sm font-semibold text-base-100"
                                for="email_address"
                            >
                                Name</label
                            >
                        </div>
                        <div class="flex-1">
                            <Input
                                v-model="activityFormData.name"
                                class="w-full"
                                placeholder="Enter Activity Name"
                                type="text"
                            />
                            <ValidationError
                                :errors="activityValidationErrors.name"
                            />
                        </div>
                    </div>

                    <div class="flex gap-4">
                        <Button class="px-6 py-2" type="submit"> Add</Button>
                    </div>
                </div>
            </form>
        </Modal>
    </transition>
    <!-- Difficulty Modal -->
    <transition
        enter-active-class="transition ease-out duration-100"
        enter-from-class="transform opacity-0 scale-95"
        enter-to-class="transform opacity-100 scale-100"
        leave-active-class="transition ease-in duration-75"
        leave-from-class="transform opacity-100 scale-100"
        leave-to-class="transform opacity-0 scale-95"
    >
        <Modal
            v-if="newDifficultyModal"
            :max-height="'max-height-auto'"
            :overflow-true="'overflow-y-hidden'"
            title="Add New Difficulty"
            @close-modal="closeModal"
        >
            <DifficultyCreateModal
                @save-modal="saveDifficulty"
                @close-modal="closeModal"
            ></DifficultyCreateModal>
        </Modal>
    </transition>
    <!--    Image Modal -->
    <transition
        enter-active-class="transition ease-out duration-100"
        enter-from-class="transform opacity-0 scale-95"
        enter-to-class="transform opacity-100 scale-100"
        leave-active-class="transition ease-in duration-75"
        leave-from-class="transform opacity-100 scale-100"
        leave-to-class="transform opacity-0 scale-95"
    >
        <Modal
            v-if="imageModal"
            title="Featured Image"
            :max-width="'max-w-screen relative bg-white rounded-2xl'"
            :max-height="'!static pb-24'"
            :fullHeight="true"
            @closeModal="closeModal('close-gallery')"
        >
            <div class="flex mt-6">
                <span class="">
                    <input
                        id="galleryLibrary"
                        v-model="galleryDirective.selectedOption"
                        class="hidden peer"
                        name=""
                        type="radio"
                        value="library"
                        @change="handleTabChange"
                    />
                    <label
                        class="block pb-3.5 cursor-pointer text-sm font-semibold border-b-2 text-base-50 border-white peer-checked:border-primary-100 hover:border-primary-100 peer-checked:text-primary-100 hover:text-primary-100 transition-all duration-300 w-full text-center ease-in-out px-1"
                        for="galleryLibrary"
                    >
                        Media Library
                    </label>
                </span>
                <span class="">
                    <input
                        id="galleryUpload"
                        v-model="galleryDirective.selectedOption"
                        class="hidden peer"
                        name=""
                        type="radio"
                        value="upload"
                        @change="handleTabChange"
                    />
                    <label
                        class="block pb-3.5 cursor-pointer text-sm font-semibold text-base-50 border-b-2 border-white peer-checked:border-primary-100 hover:border-primary-100 peer-checked:text-primary-100 hover:text-primary-100 transition-all duration-300 w-full text-center ease-in-out px-6"
                        for="galleryUpload"
                    >
                        Upload Files
                    </label>
                </span>
            </div>
            <div class="border-b border-base-30 mb-6"></div>
            <div class="" v-if="galleryDirective.selectedOption === 'library'">
                <template v-if="images.length > 0">
                    <div class="flex gap-6">
                        <div class="flex-1">
                            <ul class="flex flex-wrap gap-4">
                                <li
                                    v-for="(image, key) in images"
                                    :key="key"
                                    class="h-full w-full cursor-pointer rounded-xl"
                                    :class="
                                        galleryDirective.attachmentDetail &&
                                        imageModal
                                            ? 'flex-[1_0_calc(100%_/_8)] max-w-[calc(100%_/_7)]'
                                            : 'flex-[1_0_calc(100%_/_10)] max-w-[calc(100%_/_10)]'
                                    "
                                >
                                    <div
                                        class="relative rounded-lg"
                                        @click="toggleAttachmentDetail(image)"
                                    >
                                        <div
                                            class="absolute top-0 right-0 left-0 bottom-0 z-10"
                                        >
                                            <input
                                                v-if="seoSocialType"
                                                :id="image.id"
                                                v-model="
                                                    seoSelectedImage[
                                                        seoSocialType
                                                    ]
                                                "
                                                :value="image"
                                                class="hidden peer"
                                                type="radio"
                                            />
                                            <input
                                                v-else
                                                :id="image.id"
                                                :checked="
                                                    Array.isArray(
                                                        generalTrip.selectedImages,
                                                    ) &&
                                                    generalTrip.selectedImages
                                                        .map((img) => img.id)
                                                        .includes(image.id)
                                                "
                                                :value="image"
                                                class="hidden peer"
                                                type="checkbox"
                                                @change="
                                                    updateSelectedImages(
                                                        image,
                                                        seoSocialType,
                                                    )
                                                "
                                            />
                                            <label
                                                :for="image.id"
                                                class="rounded-lg peer-checked:border-primary-100 peer-checked:border-[5px] cursor-pointer absolute top-0 left-0 right-0 bottom-0"
                                            ></label>
                                        </div>
                                        <div
                                            class="before:content-[''] before:block before:pt-[70%] rounded-lg"
                                        >
                                            <div
                                                class="absolute top-0 left-0 bottom-0 right-0 rounded-lg overflow-hidden"
                                            >
                                                <div
                                                    class="absolute top-0 left-0 w-full h-full translate-x-2/4 rounded-lg translate-y-2/4"
                                                >
                                                    <img
                                                        :src="image.path"
                                                        :alt="key"
                                                        class="absolute top-0 left-0 -translate-x-2/4 -translate-y-2/4 rounded-lg"
                                                    />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>

                        <transition
                            enter-active-class="transition ease-out duration-100"
                            enter-from-class="transform opacity-0 scale-95"
                            enter-to-class="transform opacity-100 scale-100"
                            leave-active-class="transition ease-in duration-75"
                            leave-from-class="transform opacity-100 scale-100"
                            leave-to-class="transform opacity-0 scale-95"
                        >
                            <div
                                class="bg-primary-10 max-w-[352px] w-full rounded-lg p-6"
                                v-if="
                                    galleryDirective.attachmentDetail &&
                                    imageModal
                                "
                            >
                                <div class="flex items-center justify-between">
                                    <h4 class="text-lg text-base-90">
                                        Details
                                    </h4>
                                    <button
                                        class="text-alert-red hover:opacity-70"
                                        @click="
                                            galleryDirective.attachmentDetail = false
                                        "
                                    >
                                        <CrossSvg />
                                    </button>
                                </div>
                                <div class="my-4 border-base-30 border-b"></div>
                                <div class="space-y-3">
                                    <div
                                        class="flex text-sm justify-between gap-3"
                                    >
                                        <label class="basis-[102px]"
                                            >File name:</label
                                        >
                                        <strong class="flex-1 text-right">
                                            {{ galleryFormData.title }}</strong
                                        >
                                    </div>
                                    <div
                                        class="flex text-sm justify-between gap-3"
                                    >
                                        <label class="basis-[102px]"
                                            >File size:</label
                                        >
                                        <strong class="flex-1 text-right">
                                            {{ galleryFormData.size }}
                                        </strong>
                                    </div>
                                    <div
                                        class="flex text-sm justify-between gap-3"
                                    >
                                        <label class="basis-[102px]"
                                            >Uploaded on:</label
                                        >
                                        <strong class="flex-1 text-right">
                                            {{
                                                galleryFormData.created_at
                                            }}</strong
                                        >
                                    </div>
                                    <div
                                        class="flex text-sm justify-between gap-3"
                                    >
                                        <label class="basis-[102px]"
                                            >Dimensions:</label
                                        >
                                        <strong
                                            class="flex-1 text-right"
                                            v-if="
                                                galleryFormData.width &&
                                                galleryFormData.height
                                            "
                                        >
                                            {{ galleryFormData.width }} x
                                            {{ galleryFormData.height }}
                                        </strong>
                                    </div>
                                </div>
                                <div class="my-6 border-base-30 border-b"></div>
                                <form @submit.prevent="updateImageInfo">
                                    <div class="">
                                        <div class="space-y-4">
                                            <div class="">
                                                <label
                                                    for="title"
                                                    class="text-sm font-medium text-base-100"
                                                    >File Name</label
                                                >
                                                <Input
                                                    type="text"
                                                    placeholder="Enter Image Alt Text"
                                                    class="w-full mt-1.5"
                                                    v-model="
                                                        galleryFormData.title
                                                    "
                                                />
                                                <!-- <ValidationError
                                                            :errors="
                                                                ValidationErrors.title
                                                            "
                                                        /> -->
                                            </div>
                                            <div class="">
                                                <label
                                                    for="title"
                                                    class="text-sm font-medium text-base-100"
                                                    >Alternative Text</label
                                                >
                                                <Input
                                                    type="text"
                                                    placeholder="Enter Image Alt Text"
                                                    class="w-full mt-1.5"
                                                    v-model="
                                                        galleryFormData.alt_text
                                                    "
                                                />
                                                <!-- <ValidationError
                                                            :errors="
                                                                ValidationErrors.title
                                                            "
                                                        /> -->
                                            </div>
                                            <div class="">
                                                <label
                                                    for="title"
                                                    class="text-sm font-medium text-base-100"
                                                    >Caption</label
                                                >

                                                <textarea
                                                    class="mt-1.5 w-full border border-base-30 rounded shadow-1 py-2.5 px-4 resize-none min-h-[68px]"
                                                    v-model="
                                                        galleryFormData.caption
                                                    "
                                                    cols="50"
                                                    placeholder="Enter Image Caption"
                                                    v-autoResize
                                                ></textarea>
                                                <!-- <ValidationError
                                                            :errors="
                                                                ValidationErrors.caption
                                                            "
                                                        /> -->
                                            </div>
                                            <div class="text-right">
                                                <Button
                                                    classes="py-[7px] px-6 inline-flex"
                                                    type="submit"
                                                    >Update</Button
                                                >
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </transition>
                    </div>
                </template>
            </div>
            <div class="" v-if="galleryDirective.selectedOption === 'upload'">
                <form>
                    <div class="">
                        <div class="">
                            <div class="mt-4">
                                <input
                                    id="gallery-upload"
                                    ref="fileInput"
                                    accept="image/*"
                                    multiple
                                    name="gallery-upload"
                                    style="display: none"
                                    type="file"
                                    @change="previewImagesGallery"
                                />

                                <label for="gallery-upload" @drop.prevent="dropImagesGallery($event)">
                                    <div
                                        class="rounded-lg p-4 cursor-pointer text-center border border-dark w-full"
                                    >
                                        <span
                                            class="inline-block text-center text-primary-100"
                                        >
                                            <UploadSvg />
                                        </span>
                                        <p class="text-sm mt-3">
                                            <span
                                                class="font-semibold text-primary-100"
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
                                        class="flex-[0_0_165px] h-full w-full cursor-pointer rounded-xl"
                                    >
                                        <div class="relative rounded-lg">
                                            <button
                                                class="bg-white absolute top-2/4 z-10 left-2/4 -translate-x-2/4 -translate-y-2/4 w-8 h-8 rounded-full flex items-center justify-center text-alert-red hover:text-alert-red/90"
                                                type="button"
                                                @click="
                                                    removeUploadedImageActivity(
                                                        index,
                                                    )
                                                "
                                            >
                                                <DeleteSvg />
                                            </button>
                                            <div
                                                class="before:content-[''] before:block before:pt-[70%] rounded-lg"
                                            >
                                                <div
                                                    class="absolute top-0 left-0 bottom-0 right-0 rounded-lg overflow-hidden"
                                                >
                                                    <div
                                                        class="absolute top-0 left-0 w-full h-full translate-x-2/4 rounded-lg translate-y-2/4"
                                                    >
                                                        <img
                                                            :src="url"
                                                            alt="Preview"
                                                            class="absolute top-0 left-0 -translate-x-2/4 -translate-y-2/4 rounded-lg"
                                                        />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </template>
                        </div>
                    </div>
                </form>
            </div>
            <div
                class="fixed w-full z-10 left-[25px] bottom-4 max-w-[calc(100%_-_43px)] mx-auto bg-white rounded-b-2xl py-6 text-right border-t border-base-30 pr-16"
                v-if="galleryDirective.selectedOption === 'library'"
            >
                <Button
                    classes="py-[7px] px-6 inline-flex"
                    @click="closeModal(null)"
                    >Insert
                </Button>
            </div>
            <!-- <div
                class="fixed w-full z-10 left-[25px] bottom-4 max-w-[calc(100%_-_43px)] mx-auto bg-white rounded-b-2xl py-6 text-right border-t border-base-30 pr-16"
                v-if="
                    galleryDirective.selectedOption === 'upload' &&
                    imageUrls.length > 0
                "
            >
                <Button
                    classes="py-[7px] px-6 "
                    type="submit"
                    @click="uploadInGalleryGeneralTrip"
                >
                    Insert
                </Button>
            </div> -->

            <!-- <form @submit.prevent="uploadInGalleryGeneralTrip">
                <div class="">
                    <div class="">
                        <div class="mt-4">
                            <input
                                id="gallery-upload"
                                ref="fileInput"
                                accept="image/*"
                                multiple
                                name="gallery-upload"
                                style="display: none"
                                type="file"
                                @change="previewImages"
                            />
                            <label
                                for="gallery-upload"
                                @dragover.prevent="() => {}"
                                @dragleave.prevent="() => {}"
                                @drop.prevent="imageDrop($event)"
                            >
                                <div
                                    class="rounded-lg p-4 cursor-pointer text-center border border-dark w-full"
                                >
                                    <span
                                        class="inline-block text-center text-primary-100"
                                    >
                                        <UploadSvg />
                                    </span>
                                    <p class="text-sm mt-3">
                                        <span
                                            class="font-semibold text-primary-100"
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
                                    class="flex-[0_0_165px] h-full w-full p-2 cursor-pointer rounded-xl border border-base-30"
                                >
                                    <div class="relative bg-base-20 rounded-lg">
                                        <button
                                            class="bg-white absolute top-2/4 z-10 left-2/4 -translate-x-2/4 -translate-y-2/4 w-8 h-8 rounded-full flex items-center justify-center text-alert-red hover:text-alert-red/90"
                                            type="button"
                                            @click="
                                                removeUploadedImageGeneral(
                                                    index,
                                                )
                                            "
                                        >
                                            <DeleteSvg />
                                        </button>
                                        <div
                                            class="before:content-[''] before:block before:pt-[70%] rounded-lg"
                                        >
                                            <div
                                                class="absolute top-0 left-0 bottom-0 right-0 rounded-lg overflow-hidden"
                                            >
                                                <div
                                                    class="absolute top-0 left-0 w-full h-full translate-x-2/4 rounded-lg translate-y-2/4"
                                                >
                                                    <img
                                                        :src="url"
                                                        alt="Preview"
                                                        class="absolute top-0 left-0 -translate-x-2/4 -translate-y-2/4 rounded-lg"
                                                    />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </template>
                    </div>
                </div>

                <Button
                    v-if="imageUrls.length > 0"
                    classes="py-[7px] px-6 mt-6"
                    type="submit"
                >
                    Upload Image
                </Button>
                <div
                    v-if="imageUrls.length > 0"
                    class="border-t border-base-30 my-10"
                ></div>
            </form>

            <template v-if="images.length > 0">
                <ul class="flex flex-wrap gap-4 mt-8">
                    <li
                        v-for="(image, index) in images"
                        :key="image"
                        class="max-w-[172px] w-full relative p-2 rounded-xl border border-base-30 cursor-pointer"
                        @click="updateSelectedImages(image, seoSocialType)"
                    >
                        <div class="relative bg-base-20 rounded-lg">
                            <div
                                class="absolute -top-[18px] -right-[18px] z-10"
                            >
                                <span class="flex items-center">
                                    <span class="inline-flex items-center">
                                        <input
                                            v-if="seoSocialType"
                                            :id="image.id"
                                            v-model="
                                                seoSelectedImage[seoSocialType]
                                            "
                                            :value="image"
                                            class="openInput hidden simple-checkbox1"
                                            type="radio"
                                        />

                                        <input
                                            v-else
                                            :id="image.id"
                                            :checked="
                                                Array.isArray(
                                                    generalTrip.selectedImages,
                                                ) &&
                                                generalTrip.selectedImages
                                                    .map((img) => img.id)
                                                    .includes(image.id)
                                            "
                                            :value="image"
                                            class="hidden simple-checkbox1"
                                            type="checkbox"
                                            @change="
                                                updateSelectedImages(
                                                    image,
                                                    seoSocialType,
                                                )
                                            "
                                        />

                                        <label
                                            :for="image.id"
                                            class="rounded-md border bg-white shadow-13 border-base-30 w-6 h-6 cursor-pointer"
                                        >
                                        </label>
                                    </span>
                                </span>
                            </div>
                            <div
                                class="before:content-[''] before:block before:pt-[70%] rounded-lg"
                            >
                                <div
                                    class="absolute top-0 left-0 bottom-0 right-0 rounded-lg overflow-hidden"
                                >
                                    <div
                                        class="absolute top-0 left-0 w-full h-full translate-x-2/4 rounded-lg translate-y-2/4"
                                    >
                                        <img
                                            :alt="index + '-image'"
                                            :src="image.path"
                                            class="absolute top-0 left-0 -translate-x-2/4 -translate-y-2/4 rounded-lg"
                                        />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </li>
                </ul>
            </template> -->
        </Modal>
    </transition>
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
                :max-width="'max-w-[444px]'"
                :maxHeight="'max-h-auto'"
                title=""
                @closeModal="closeModal2"
            >
                <div class="text-center">
                    <span
                        class="inline-block p-2.5 rounded-full text-red-500 bg-red-200 pulse-alert shadow-[0_0_8px_8px_#fee2e2]"
                    >
                        <DeleteAlertSvg />
                    </span>
                    <ul class="mt-6 space-y-3 inline-block">
                        <li v-for="error in errors" :key="error" class="">
                            <span class="border-b font-medium border-alert-red">
                                -{{ error }}</span
                            >
                        </li>
                    </ul>
                </div>
            </Modal>
        </transition>
    </template>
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
.sliderInput::after {
    content: attr(data-value) " ";
    visibility: hidden;
    white-space: pre-wrap;
}
.sliderInput::after,
.sliderInput input {
    width: auto;
    min-width: 1em;
    grid-area: 1 / 2;
    font: inherit;
    padding: 0.25em;
    margin: 0;
    resize: none;
    background: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    appearance: none;
    border: none;
}
</style>
