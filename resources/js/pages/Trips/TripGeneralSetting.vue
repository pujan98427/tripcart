<script lang="ts" setup>
import Button from "@/components/Button.vue";
import DifficultyCreateModal from "@/components/Difficulty/CreateModal.vue";
import Editor from "@/components/Editor.vue";
import { getAllTools } from "@/editorjs/editorTools.ts";
import Input from "@/components/Input.vue";
import Modal from "@/components/Modal.vue";
import ValidationError from "@/components/ValidationError.vue";
import { useAuthStore } from "@/store/useAuthStore";
import { useTripStore } from "@/store/useTripStore";
import ChevronFatDownSvg from "@/svgs/ChevronFatDownSvg.vue";
import FatCrossSvg from "@/svgs/FatCrossSvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import UploadSvg from "@/svgs/UploadSvg.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import ToolTip from "@/components/ToolTip.vue";
import { createToaster } from "@/toast";
import Slider from "@vueform/slider";
import "@vueform/slider/themes/default.css";
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import { useDebounceFn } from "@vueuse/core";
import moment from "moment";
import { storeToRefs } from "pinia";
import draggable from "vuedraggable";
import {
    onMounted,
    onUnmounted,
    ref,
    watch,
    watchEffect,
    reactive,
    computed,
} from "vue";
import { useRoute, useRouter } from "vue-router";
import { useEventBus } from "@/eventBus";
import {
    checkTripExists,
    createTripActivity,
    generateTripSlug,
    getDuration,
    getParentChildDestination,
    getParentDestination,
    getTripActivities,
    fetchCustomCategories,
    getTripBySlug,
    getTripDifficulties,
    saveDefaultTrip,
    saveDestination,
    updateTripData,
} from "@/services/trip";
import { getSeoData } from "@/services/seo";
import SelectFile from "@/pages/Gallery/SelectFile.vue";
import { Image } from "@/services/gallery/types.ts";
import CrossSvg from "@/svgs/CrossSvg.vue";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import CheckedSvg from "@/svgs/CheckedSvg.vue";
import DragSvg from "@/svgs/DragSvg.vue";
import PreviewLink from "@/components/PreviewLink.vue";

const authStore = useAuthStore();
const tripStore = useTripStore();
const { generalTrip, tripCheckerStack } = storeToRefs(tripStore);

const router = useRouter();
const route = useRoute();
const toast = createToaster();
const { emitEvent, onEvent, offEvent } = useEventBus();

const activitiesData = ref([]);
const customCategoriesData = ref([]);
const difficultyLevelsData = ref([]);
const duration = ref([]);
const savedDestinations = ref<Array<any>>([]);
const showDropdown = ref(false);
const newDestinationModal = ref(false);
const newActivityModal = ref(false);
const newDifficultyModal = ref(false);
const seoData = ref<Array<any>>([]);
const parentDestinations = ref([]);
const showDescription = ref(false);
const isVideoURL = ref(false);
let seoSocialType: string = ref(null);
const tripGeneral = ref(null);
const validationErrors = ref<ValidationErrorsInterface>({
    name: [],
    slug: [],
    duration_type: [],
    duration_value_day: [],
    starting_date_time: [],
    age_range: [],
    description: [],
    excerpt: [],
    activities: [],
    video_url: [],
    images: [],
    tour_label: [],
    custom_category: [],
});

const checkingSlugAvailability = ref(false);
const slugAvailable = ref(false);
const slugAvailableMessage = ref(null);

const destinationFormData = ref<createDestinationInterface>({
    name: "",
    slug: "",
    parent_id: "",
});

const destinationValidationErrors = ref<destinationValidationErrorsInterface>({
    name: [],
});

const activityFormData = ref<createActivityInterface>({
    name: "",
    slug: "",
});

const activityValidationErrors = ref<activityValidationErrorsInterface>({
    name: [],
});

onMounted(async () => {
    if (route.name === "trips-edit") {
        try {
            await checkTripExists(route.params.slug);
        } catch (error) {
            await router.push({ name: "trips-create" });
        }
        tripStore.setOldSlug(route.params.slug);
        generalTrip.value.slug = route.params.slug;
        await fetchTripData();
        tripStore.setInitialTripSaved();
        tripStore.markTripAsSaved();
    } else {
        if (generalTrip.value.slug.length > 0) {
            await checkIfTripExists(generalTrip.value.slug);
        }
        createInitialTrip();
    }
    await getCustomCategories();
    await getDurations();
    await getActivities();
    await getDifficultyLevels();
    await getParentAndChildDestinations();
    await fetchParentDestinations();
    fetchSeo();
    tripStore.fetchCategories(true);
    window.addEventListener("click", emitAfterClickOutside, false);
    onEvent("tripChangeEventHandler", (data) => {
        if (data.component == "TripGeneralSetting") {
            updateTrip({ ...data, is_toster: true });
        }
    });
});

interface createDestinationInterface {
    name?: string;
    slug?: string;
    parent_id?: string | number | null;
}

interface destinationValidationErrorsInterface {
    name: Array<string>;
}

interface createActivityInterface {
    name?: string;
    slug?: string;
}

interface activityValidationErrorsInterface {
    name: Array<string>;
}

interface ValidationErrorsInterface {
    name?: Array<string>;
    slug?: Array<string>;
    duration_type?: Array<string>;
    duration_value_day?: Array<string>;
    hours?: Array<string>;
    minutes?: Array<string>;
    starting_date_time?: Array<string>;
    age_range?: Array<string>;
    description?: Array<string>;
    excerpt?: Array<string>;
    activities?: Array<string>;
    video_url?: Array<string>;
    images?: Array<string>;
    tour_label?: Array<string>;
    custom_category?: Array<string>;
}

const tempSelectedImages = ref([]);
const savedImageIds = ref([]);

const fetchTripData = async () => {
    try {
        const response = await getTripBySlug(generalTrip.value.slug);
        showDescription.value = true;
        generalTrip.value = response.data.data.trip;
        tripStore.setOldSlug(generalTrip.value.slug);
        generalTrip.value.selectedImages.map((image) => {
            savedImageIds.value.push(image.id);
        });
    } catch (error) {
        toast.error("Unable to fetch trip data");
    }
};

const getDurations = async () => {
    try {
        const response = await getDuration();
        duration.value = response.data.data.durations;
    } catch (error) {
        toast.error("Unable to fetch durations");
    }
};

const getActivities = async () => {
    try {
        const response = await getTripActivities();
        activitiesData.value = response.data.data.activities;
    } catch (error) {
        toast.error("Unable to fetch activities");
    }
};
const getCustomCategories = async () => {
    try {
        const response = await fetchCustomCategories();
        if(route.name=='trips-create'){
            generalTrip.value.custom_category = response.data?.data?.map((category:any)=>{
                return {
                    id:category.id,
                    name:category.name,
                    subCategories:[]
                }
            });
        }
        customCategoriesData.value = response.data.data;
    } catch (error) {
        toast.error("Unable to fetch custom categories");
    }
};

const getDifficultyLevels = async () => {
    try {
        const response = await getTripDifficulties();
        difficultyLevelsData.value = response.data.data.difficulties;
    } catch (error) {
        toast.error("Unable to fetch difficulty levels");
    }
};
const saveDifficulty = (difficulty) => {
    difficultyLevelsData.value.push(difficulty);
    generalTrip.value.difficulty_level = difficulty;
};
const getParentAndChildDestinations = async () => {
    try {
        const response = await getParentChildDestination();
        savedDestinations.value = response.data;
    } catch (error) {
        toast.error(error.response.data.message);
    }
};

async function createInitialTrip(): void {
    try {
        const response = await saveDefaultTrip();
        showDescription.value = true;
        tripStore.setOldSlug(response.data.trip.slug);
    } catch (error) {}
}

const checkIfTripExists = async (slug = "") => {
    try {
        const response = await checkTripExists(slug);
        if (response.status === 200) {
            await router.push({
                name: "trips-edit",
                params: {
                    slug: generalTrip.value.slug,
                },
            });
        }
    } catch (error) {
        console.log(error);
    }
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
        hours: [],
        minutes: [],
        starting_date_time: [],
        age_range: [],
        description: [],
        excerpt: [],
        activities: [],
        video_url: [],
        images: [],
        tour_label: [],
        custom_category: [],
    };
};

const updateTrip = async (payload: any): void => {
    console.debug(generalTrip.value);
    slugAvailableMessage.value = null;
    let showToast = true;
    resetValidationErrors();
    const form = new FormData();
    form.append("_method", "PUT");
    form.append("type", generalTrip.value.type);
    form.append("name", generalTrip.value.name);
    form.append("slug", generalTrip.value.slug);
    form.append("duration_type", generalTrip.value.duration_type);
    form.append("duration_value_day", generalTrip.value.duration_value_day);
    form.append("hours", generalTrip.value.hours);
    form.append("minutes", generalTrip.value.minutes);
    form.append("description", JSON.stringify(generalTrip.value.description));
    form.append("excerpt", generalTrip.value.excerpt?generalTrip.value.excerpt:'');
    form.append("video_url", generalTrip.value.video_url ?? "");
    form.append(
        "difficulty_level",
        generalTrip.value.difficulty_level
            ? generalTrip.value.difficulty_level.slug
            : null,
    );
    form.append("activities", JSON.stringify(generalTrip.value.activities));
    form.append("destinations", JSON.stringify(generalTrip.value.destinations));
    form.append("is_active", generalTrip.value.is_active ? "1" : "0");
    form.append("tour_label", generalTrip.value.tour_label?generalTrip.value.tour_label:'');
    form.append("published_on", generalTrip.value.published_on ? moment(generalTrip.value.published_on).format("YYYY-MM-DD") : "");
    form.append("is_sticky", generalTrip.value.is_sticky ? "1" : "0");
    form.append("custom_category", JSON.stringify(generalTrip.value.custom_category.flatMap((category: any) => category.subCategories ? category.subCategories.map((sub: any) => sub.id) : [])));
    let is_updated = false;
    let isCatchError = false;
    if (typeof payload == "object") {
        const objectKeys = Object.keys(payload);
        showToast = objectKeys.includes("is_toster") ? payload.is_toster : true;
        form.append(
            "is_published",
            objectKeys.includes("is_published")
                ? payload.is_published
                : tripCheckerStack.value.is_published,
        );
        is_updated = objectKeys.includes("is_updated")
            ? payload.is_updated
            : is_updated;
    }
    form.append("age_range", JSON.stringify(generalTrip.value.age_range));
    if (Array.isArray(generalTrip.value.selectedImages)) {
        form.append(
            "gallery_ids",
            JSON.stringify(
                generalTrip.value.selectedImages.map((image) => image.id),
            ),
        );
    }

    try {
        const response = await updateTripData(tripStore.getOldSlug, form);
        const message = tripStore.isInitialTrip
            ? "Created successfully"
            : "Updated successfully";

        tripStore.setOldSlug(generalTrip.value.slug);
        tripStore.setInitialTripSaved();
        tripStore.markTripAsSaved();
        resetValidationErrors();
        if (tripCheckerStack.value.slug != generalTrip.value.slug) {
            await router.push({
                name: "trips-edit",
                params: {
                    slug: generalTrip.value.slug,
                },
            });
        } else {
            if (!is_updated) {
                checkIfTripExists(generalTrip.value.slug);
            }
        }
    } catch (error) {
        isCatchError=true;
        if (error.response.status === 422) {
            validationErrors.value = error.response?.data?.errors;
        }
    } finally {
        tripStore.$resetLoading()
        if (showToast && !isCatchError) {
            emitEvent("tripSavedEventHandler");
        }
    }
};

/**
 * Trip slug
 */

function generateSlug(name: string): string {
    return name
        .trim()
        .toLowerCase()
        .replace(/\s+/g, "-")
        .replace(/[^a-z0-9-]/g, "")
        .replace(/-{2,}/g, "-");
}

const debouncedSlugGenerator = useDebounceFn(
    async () => {
        slugAvailableMessage.value = null;
        if (tripStore.isInitialTrip && generalTrip.value.name.length > 0) {
            const resp = await generateTripSlug(generalTrip.value.name);
            generalTrip.value.slug = resp.data.slug;
            tripCheckerStack.value.current_slug = resp.data.slug;
        }
        destinationFormData.value.slug = generateSlug(
            destinationFormData.value.name,
        );
        activityFormData.value.slug = generateSlug(activityFormData.value.name);
        tripCheckerStack.value.current_slug = generalTrip.value.slug;
    },
    500,
    { maxWait: 1000 },
);

const checkSlugAvailability = async (slug) => {
    tripCheckerStack.value.current_slug = slug;
    if (slug) {
        checkingSlugAvailability.value = true;
        generalTrip.value.slug = generateSlug(slug);
        try {
            let response = await checkTripExists(generalTrip.value.slug);
            if (response.data.status == "success") {
                slugAvailable.value = false;
                slugAvailableMessage.value = "Url is not available";
            }
        } catch (error) {
            slugAvailable.value = true;
            slugAvailableMessage.value = "Url is available";
        }
        checkingSlugAvailability.value = false;
    } else {
        slugAvailable.value = false;
        slugAvailableMessage.value = null;
    }
};

watch(() => generalTrip.value.name, debouncedSlugGenerator);
watch(() => destinationFormData.value.name, debouncedSlugGenerator);
watch(() => activityFormData.value.name, debouncedSlugGenerator);
watch(
    generalTrip,
    () => {
        emitEvent("trip-detail-event-handler",{type:"general", blocks: generalTrip.value?.description?.blocks});
        emitEvent("trip-detail-event-handler",{type:"others", blocks: generalTrip.value?.other_info?.blocks });
        emitEvent("trip-detail-event-handler",{type:"tour-gallery", images: generalTrip.value?.selectedImages });
    },
    { deep: true },
);
watch(
    () => generalTrip.value.hours,
    (hours) => {
        generalTrip.value.hours = hours>=0?hours:0;
    },
);
watch(
    () => generalTrip.value.minutes,
    (minutes) => {
        if(minutes<0){
            generalTrip.value.minutes = 0;
        }else if(minutes > 59){
            generalTrip.value.minutes = 59;
        }
    },
);
/**
 * Trip image handling
 */

const removeDestination = (index) => {
    generalTrip.value.destinations.splice(index, 1);
};
const removeSelectedImage = (index): void => {
    generalTrip.value.selectedImages.splice(index, 1);
};

const seoSelectedImage = ref({ facebook: null, twitter: null });
const updateSelectedImages = (
    image: Image,
    socialType = <string | null>null,
) => {
    seoSocialType = socialType;

    if (seoSocialType) {
        seoSelectedImage.value[seoSocialType] = image;
    } else {
        generalTrip.value.selectedImages.push(...image);
    }
};

const fetchParentDestinations = async () => {
    try {
        const response = await getParentDestination();
        parentDestinations.value = response.data.data.destinations;
    } catch (error) {
        toast.error(error.response.data.message);
    }
};

const fetchSeo = async (): void => {
    try {
        const response = await getSeoData();
        seoData.value = response.data.data;
    } catch (error) {
        console.log(error);
    }
};

const setDestinationParent = (parent, child) => {
    if (
        !generalTrip.value.destinations.includes(parent.name) &&
        !generalTrip.value.destinations.includes(child.name)
    ) {
        generalTrip.value.destinations.push(parent.name);
    }
    if (!generalTrip.value.destinations.includes(child.name)) {
        generalTrip.value.destinations.push(child.name);
    } else {
        let index = generalTrip.value.destinations.indexOf(child.name);
        if (index > -1) {
            generalTrip.value.destinations.splice(index, 1);
        }
    }
};

const createDestination = async (): void => {
    try {
        const form = new FormData();
        form.append("name", destinationFormData.value.name);
        form.append("parent_id", destinationFormData.value.parent_id?.id ?? "");
        form.append("slug", destinationFormData.value.slug ?? "");
        const response = await saveDestination(form);
        newDestinationModal.value = false;
        destinationFormData.value = {
            name: "",
            parent_id: "",
        };
        getParentAndChildDestinations();
        await fetchParentDestinations();
        generalTrip.value.destinations.push(response.data.data.label);
        // push parent label if it is not already on the generalTrip.value.destinations
        if (
            response.data.data.parent_label &&
            !generalTrip.value.destinations.includes(
                response.data.data.parent_label,
            )
        ) {
            generalTrip.value.destinations.push(
                response.data.data.parent_label,
            );
        }
        toast.success("Created successfully");
    } catch (error) {
        destinationValidationErrors.value = error.response.data.errors;
        if (destinationValidationErrors.value.slug[0]) {
            toast.error(destinationValidationErrors.value.slug[0]);
        }
    }
};

const createActivity = async (): void => {
    try {
        const form = new FormData();
        form.append("name", activityFormData.value.name);
        const response = await createTripActivity(form, {
            headers: { "Content-Type": "multipart/form-data" },
        });
        newActivityModal.value = false;
        activityFormData.value = [];
        activitiesData.value.push(response.data.data);
        generalTrip.value.activities.push(response.data.data);
        toast.success("Created successfully");
    } catch (error) {
        if (error.response?.status === 422) {
            activityValidationErrors.value = error.response.data.errors;
        }
    }
};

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
    validationErrors.value.images = [];
    if (socialType == null) {
        tempSelectedImages.value = [...generalTrip.value.selectedImages];
    }
    tripGeneral.value.openDialog();
};

function closeModal(closeGallery = null) {
    document.body.classList.remove("overflow-hidden");
    newDestinationModal.value = false;
    newActivityModal.value = false;
    newDifficultyModal.value = false;

    if (closeGallery !== null) {
        generalTrip.value.selectedImages = [...tempSelectedImages.value];
    }
}
function toggleDropdown(event) {
    if (!event.target.closest(".fatCrossSvg")) {
        showDropdown.value = !showDropdown.value;
    }
}
const emitAfterClickOutside = (event) => {
    if (
        !event.target.closest(".select-dropdown") &&
        !event.target.closest(".destinationInput") &&
        !event.target.closest(".eachDestination")
    ) {
        showDropdown.value = false;
    }
};

onUnmounted(() => {
    offEvent("tripChangeEventHandler");
    if (!tripCheckerStack.value.is_back) {
        updateTrip({ is_toster: false });
    }
    tripStore.$resetLoading()
    window.removeEventListener("click", emitAfterClickOutside, false);
});
const saveNote = (note) => {
    generalTrip.value.description = note;
};

function updateSlugDirectly(slug: string): void {
    generalTrip.value.slug = generateSlug(slug);
}
function updateAgeRange(count: string, index: number): void {
    const newValue = parseInt(count);
    if (!isNaN(newValue)) {
        generalTrip.value.age_range[index] = newValue;
    }
}

const selectedEditorTools = getAllTools();


</script>

<template>
    <form @submit.prevent="updateTrip">
        <div>
            <select-file
                ref="tripGeneral"
                title="Featured Image"
                select-multiple
                @file-selected="updateSelectedImages"
            />
            <div class="flex flex-col tablet-md:flex-row gap-4">
                <div class="basis-[200px] inline-flex items-center gap-1.5">
                    <label
                        class="text-sm font-semibold text-base-100"
                        for="email_address"
                    >
                        Tour Name</label
                    >
                </div>
                <div class="flex-1">
                    <Input
                        v-model="generalTrip.name"
                        class="w-full"
                        placeholder="Tour name"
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
                        >Link</label
                    >
                </div>
                <div class="flex-1">
                    <div class="">

                        <Input
                            :value="`${generalTrip.slug}`"
                            class=" flex-1 "
                            placeholder="tour-name"
                            type="text"
                            @keyup="checkSlugAvailability($event.target.value)"
                        />
                        <ValidationError v-if="generalTrip.name && !tripCheckerStack.current_slug" error="The tour link field is required." />
                        <div class="text-base-50 hover:text-primary-100 mt-1 text-sm " v-else-if="generalTrip.name!=''&& seoData.trip ">
                            <a target="_blank" :href="`${authStore.user.agency_domain}/${
                                seoData.trip ?? ''
                            }/${generalTrip.slug}/`">{{ `${authStore.user.agency_domain}/${
                                seoData.trip ?? ''
                            }/${generalTrip.slug}/ `}}</a>
                             <PreviewLink :url="`${authStore.user.agency_domain}/${
                                seoData.trip ?? ''
                            }/${generalTrip.slug}/`"  class="align-text-bottom"/>
                        </div>
                        <!-- <Input
                            :value="`${authStore.user.agency_domain}/${
                                seoData.trip ?? ''
                            }/`"
                            class="text-base-40 pointer-events-none !border-r-0 basis-[236px] bg-base-10 rounded-tr-[0] rounded-br-[0]"
                            readonly
                            type="url"
                        /> -->
                    </div>
                    <ValidationError :errors="validationErrors.slug" />
                    <small v-if="checkingSlugAvailability" class="flex mt-1"
                        ><spinner-svg1 class="mr-1 mt-0.5" />Checking...</small
                    >
                    <small
                        v-if="
                            !checkingSlugAvailability &&
                            slugAvailable &&
                            slugAvailableMessage
                        "
                        class="flex text-green-700 mt-1"
                        ><span><checked-svg class="mr-1 mt-0.5 h-5" /></span
                        >{{ slugAvailableMessage }}</small
                    >
                    <small
                        v-if="
                            !checkingSlugAvailability &&
                            !slugAvailable &&
                            slugAvailableMessage
                        "
                        class="flex text-red-500 mt-1"
                        ><span><cross-svg class="mr-1 mt-0.5 h-5" /></span
                        >{{ slugAvailableMessage }}</small
                    >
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
                                >Tour Type</label
                            >
                        </div>
                        <div class="flex-1">
                            <fieldset class="mt-4 p-1 rounded flex items-center bg-base-20 space-x-1">
                                <span class="block flex-1">
                                    <input
                                        id="tour_type_single"
                                        name="tour_type"
                                        class="hidden peer"
                                        type="radio"
                                        value="single day"
                                        v-model="generalTrip.type"
                                    />
                                    <label
                                        for="tour_type_single"
                                        class="gap-2 py-2 inline-block rounded cursor-pointer text-sm peer-checked:bg-white font-medium peer-checked:font-semibold peer-checked:text-primary-100 peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 w-full text-center ease-in-out px-4"
                                    >
                                        Activity/Single-Day
                                    </label>
                                </span>
                                <span class="block flex-1">
                                    <input
                                        id="tour_type_multi"
                                        name="tour_type"
                                        class="hidden peer"
                                        type="radio"
                                        value="multi day"
                                        v-model="generalTrip.type"
                                    />
                                    <label
                                        for="tour_type_multi"
                                        class="gap-2 py-2 inline-block rounded cursor-pointer text-sm font-medium peer-checked:font-semibold peer-checked:text-primary-100 peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 w-full text-center ease-in-out px-4"
                                    >
                                        Multi Day
                                    </label>
                                </span>
                            </fieldset>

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
                                >Duration</label
                            >
                        </div>
                        <div class="" v-if="generalTrip.type=='single day'">
                            <div class="flex items-center gap-4">
                                <div class="bg-base-20 rounded">
                                    <Input
                                        v-model="generalTrip.hours"
                                        class="max-w-[80px] !rounded border-r-0 !rounded-r-[0]"
                                        type="number"
                                        v-numericOnly
                                    />
                                    <label class="text-sm py-2.5 px-3.5" for="">Hours</label>
                                </div>
                                <div class="bg-base-20 rounded">
                                    <Input
                                        v-model="generalTrip.minutes"
                                        class="max-w-[80px] !rounded border-r-0 !rounded-r-[0]"
                                        type="number"
                                        v-numericOnly
                                    />
                                    <label class="text-sm py-2.5 px-3.5" for="">Min(s)</label>
                                </div>
                            </div>
                            <ValidationError
                                :errors="validationErrors.hours"
                                class="w-full"
                            />
                            <ValidationError
                                :errors="validationErrors.minutes"
                                class="w-full"
                            />
                        </div>
                        <div class="" v-else>
                            <div class="bg-base-20 rounded">
                                <Input
                                    v-model="generalTrip.duration_value_day"
                                    class="max-w-[80px] !rounded border-r-0 !rounded-r-[0]"
                                    type="text"
                                    v-numericOnly
                                />
                                <label class="text-sm py-2.5 px-3.5" for="">Day(s)</label>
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
                            <div
                                contenteditable="true"
                                @input="
                                    updateAgeRange($event.target.textContent, 0)
                                "
                                class="font-semibold text-xs py-1.5 px-1.5 whitespace-nowrap openInput rounded shadow-1 border border-base-30 text-base-100"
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
                                class="font-semibold text-xs py-1.5 px-1.5 whitespace-nowrap openInput rounded shadow-1 border border-base-30 text-base-100"
                            >
                                {{ generalTrip.age_range[1] }}
                            </div>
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
                                class="w-full border border-base-30 destinationInput rounded text-left customFocus pr-6"
                                type="button"
                                @click="toggleDropdown($event)"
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
                                        class="bg-base-20 eachDestination rounded group py-[5px] text-xs inline-flex gap-1 items-center font-medium px-2 m-1 hover:bg-primary-100 hover:text-white"
                                        @click="eachHandleDestination"
                                        >{{ destination }}
                                        <FatCrossSvg
                                            class="scale-[0.8] fatCrossSvg text-base-50 group-hover:text-white group-focus:text-white w-3 inline-block"
                                            @click="removeDestination(index)"
                                        />
                                    </span>
                                </p>
                                <span
                                    :class="
                                        showDropdown
                                            ? '[transform:rotate(180deg)_scale(0.75)] '
                                            : '[transform:rotate(0deg)_scale(0.75)] '
                                    "
                                    class="absolute transition-all duration-300 ease-in-out right-[14px] inline-block top-4 text-base-50"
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
                                    class="overflow-y-auto overflow-x-hidden shadow-[0px_3px_6px_0px_rgba(0,_0,_0,_.15)] select-dropdown small-scroll absolute top-full left-0 max-h-[332px] bg-white mt-1 w-full rounded-lg z-[9999]"
                                >
                                    <div
                                        v-for="destination in savedDestinations"
                                        class=""
                                    >
                                        <label
                                            :class="
                                                destination.child_destinations
                                                    .length > 0
                                                    ? 'border-b border-base-30'
                                                    : ''
                                            "
                                            class="flex items-center p-4 hover:bg-gray-50 rounded-t-lg cursor-pointer"
                                            :for="destination.slug"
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
                                                <span
                                                    :for="destination.slug"
                                                    class="rounded-[3px] border border-base-30 w-4 h-4 cursor-pointer checkbox-toggle"
                                                ></span>
                                            </span>
                                            <span
                                                :for="destination.slug"
                                                class="text-base-100 ml-2 text-sm cursor-pointer font-medium checkbox-toggle"
                                            >
                                                {{ destination.name }}
                                            </span>
                                        </label>

                                        <div
                                            v-for="child in destination.child_destinations"
                                            v-if="
                                                destination.child_destinations
                                                    .length > 0
                                            "
                                            :id="child.slug"
                                            @click="
                                                setDestinationParent(
                                                    destination,
                                                    child,
                                                )
                                            "
                                            class="flex items-center my-1 mx-4 py-4 px-4 hover:bg-gray-50 -lg cursor-pointer"
                                        >
                                            <span class="flex items-center">
                                                <input
                                                    v-model="
                                                        generalTrip.destinations
                                                    "
                                                    :value="child.name"
                                                    class="hidden simple-checkbox2"
                                                    type="checkbox"
                                                />
                                                <label
                                                    :for="child.slug"
                                                    class="rounded-[3px] border border-base-30 w-4 h-4 cursor-pointer"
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
                                        class="text-right pt-2.5 pb-4 px-2 border-t border-base-30 bg-white sticky bottom-0 left-0 w-full"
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
                                class="w-full text-[12px] font-medium"
                                clearable
                                multiple
                                placeholder="Select Trip Activities"
                                selectOnTab
                            >
                                <template v-slot:no-options>
                                    <span></span>
                                </template>
                                <template #search="{ attributes, events }">
                                    <input
                                        v-bind="attributes"
                                        v-on="events"
                                        placeholder="search"
                                        class="vs__search !bg-white"
                                    />
                                </template>
                                <template #list-footer>
                                    <div
                                        class="text-right pt-2.5 pb-4 px-2 border-t border-base-20 bg-white sticky bottom-0 left-0 w-full"
                                    >
                                        <button
                                            class="text-primary-100 font-normal text-[14px] hover:text-primary-100 underline-offset-4 hover:underline-offset-[6px] underline"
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
                                class="w-full text-sm min-w-[230px]"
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
                                            class="text-primary-100 font-normal text-[14px] hover:text-primary-100 underline-offset-4 hover:underline-offset-[6px] underline"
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
                    <div
                        class="flex flex-col tablet-md:flex-row gap-4"
                        v-if="isVideoURL"
                    >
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
                    <div class="flex flex-col tablet-md:flex-row gap-4">
                        <div class="basis-[200px] inline-flex items-center gap-1.5">
                            <label
                                class="flex items-center gap-[4px] text-sm font-semibold text-base-100"
                            >
                                Tour Label
                                <span
                                    class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                >
                                    <HelpToolSvg />
                                    <ToolTip
                                        class="!z-[99999]"
                                        :centerMode="true"
                                        :bottomMode="true"
                                    >
                                    Add a unique label to highlight key aspects of this tour, such as 'Special Offerings' or 'Limited,' making it easier for customers to recognize.
                                    </ToolTip>
                                </span>
                            </label>
                        </div>
                        <div class="flex-1">
                            <Input
                                v-model="generalTrip.tour_label"
                                class="w-full"
                                placeholder="Tour label"
                                type="string"
                            />
                            <ValidationError :errors="validationErrors.tour_label" />
                        </div>
                    </div>
                    <div class="flex flex-col tablet-md:flex-row gap-4" v-for="(category,catIndex) in customCategoriesData" :key="catIndex">
                        <div
                            class="basis-[200px] inline-flex items-center gap-1.5"
                        >
                            <label
                                class="text-sm font-semibold text-base-100"
                                for="email_address"
                                >{{ category.title }}</label
                            >
                        </div>
                        <div class="flex-1">
                            <v-select
                                v-model="generalTrip.custom_category[catIndex].subCategories"
                                :options="category?.subCategories || []"
                                label="title"
                                class="w-full text-[12px] font-medium"
                                clearable
                                multiple
                                placeholder="Select Custom Category"
                                selectOnTab
                            >
                                <template v-slot:no-options>
                                    <span></span>
                                </template>
                                <template #search="{ attributes, events }">
                                    <input
                                        v-bind="attributes"
                                        v-on="events"
                                        placeholder="Tour Category"
                                        class="vs__search !bg-white"
                                    />
                                </template>
                               
                            </v-select>
                            <ValidationError
                                :errors="validationErrors.custom_category"
                            />
                        </div>
                    </div>
                    <div class="flex flex-col tablet-md:flex-row gap-4">
                        <div class="basis-[200px] inline-flex items-center gap-1.5">
                            <label
                                class="text-sm font-semibold text-base-100"
                                for="excerpt"
                            >
                                Excerpt</label
                            >
                        </div>
                        <div class="flex-1">
                            <textarea
                                v-model="generalTrip.excerpt"
                                class="w-full border border-base-30 text-sm rounded shadow-1 py-2.5 px-4 [field-sizing:content]"
                                placeholder="Enter Excerpt Description"
                            ></textarea>
                            <ValidationError :errors="validationErrors.excerpt" />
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
                        </div>
                        <div class="mt-4">
                            <div
                                class="rounded p-4 cursor-pointer text-center border border-base-30 w-full"
                                @click="toggleImageModalGeneral()"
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
                        >
                            <draggable
                                v-model="generalTrip.selectedImages"
                                item-key="id"
                                handle=".handle"
                                name="flip-list"
                                class="grid grid-cols-2 tablet-md:grid-cols-4 mt-4 gap-4"
                                :animation="200"
                                tag="ul"
                                @end="drag = false"
                                @start="drag = true"
                            >
                                <template
                                    #item="{ element: selectedImage, index }"
                                >
                                    <transition-group
                                        tag="li"
                                        class="mx-auto group w-full h-[70px] relative"
                                        name="slide-up"
                                        :animation="200"
                                        :key="index"
                                    >
                                        <img
                                            :alt="selectedImage.alt_text"
                                            v-lazy="{
                                                src: selectedImage.thumbnail,
                                            }"
                                            class="rounded-lg w-full h-full object-cover"
                                        />
                                        <button
                                            class="bg-white absolute group-hover:opacity-100 opacity-0 top-2/4 left-2/4 -translate-x-2/4 -translate-y-2/4 w-8 h-8 rounded-full flex items-center justify-center text-base-50 hover:text-alert-red"
                                            type="button"
                                            @click="
                                                () => removeSelectedImage(index)
                                            "
                                        >
                                            <DeleteSvg />
                                        </button>
                                        <span
                                            class="text-base-50 handle hover:text-primary-100 absolute left-0 top-2/4 shadow-2 -translate-x-2/4 -translate-y-2/4 bg-white rounded cursor-move"
                                        >
                                            <DragSvg />
                                        </span>
                                    </transition-group>
                                </template>
                            </draggable>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Excerpt field -->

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
            class="border-t  border-base-20 mt-4 p-6 general-editor relative z-[100]"
        >
            <Editor
                :note="generalTrip.description"
                class=""
                @save-note="saveNote"
                :tools="selectedEditorTools"
                :galleryImageTool="true"
            />
        </div>
        <ValidationError :errors="validationErrors.description" />

        <!-- <Button button-type="submit" classes=" mt-8">
            Save & Continue
        </Button> -->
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
            title="Add New Destination"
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
                                class="w-full text-[14px] font-normal"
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
                        <Button type="submit"> Add</Button>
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
<style>
.general-editor .codex-editor__redactor{
    padding-bottom: 50px !important;
}
</style>

