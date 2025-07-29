<script setup lang="ts">
import Button from "@/components/Button.vue";
import Modal from "@/components/Modal.vue";
import ButtonOutline from "@/components/ButtonOutline.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import { useTripStore } from "@/store/useTripStore.js";
import ArrowDownSvg from "@/svgs/ArrowDownSvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import EditSvg from "@/svgs/EditSvg.vue";
import UploadSvg from "@/svgs/UploadSvg.vue";
import Subdued from "@/components/Subdued.vue";
import { createToaster } from "@/toast";
import axios, { AxiosError, AxiosResponse } from "axios";
import { useAuthStore } from "@/store/useAuthStore";
import { debounce } from "lodash";
import { onMounted, onUnmounted, ref, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import vSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import { storeToRefs } from "pinia";
import ValidationError from "@/components/ValidationError.vue";
import { useEventBus } from "@/eventBus";
import { withDataLoading, safeTripSave } from "@/utils/tripDataLoader";
import TripLoader from "@/components/TripLoader.vue";
import SelectFile from "@/pages/Gallery/SelectFile.vue";
import draggable from "vuedraggable";
import DragSvg from "@/svgs/DragSvg.vue";
import YoutubeSvg from "@/svgs/YoutubeSvg.vue";
const serviceIndex = ref("");

import {
    deleteExtraServiceItemImage,
    checkTripExists,
    getCurrency,
    getExtraServiceByParent,
    getExtraServiceBySlug,
    getExtraServiceWithItem,
    getTripExtraService,
    saveExtraService,
    updateExtraService,
    arrangeTripExtraService,
} from "@/services/trip";
import Input from "@/components/Input.vue";
import moment from "moment";
const { emitEvent, onEvent, offEvent } = useEventBus();
const router = useRouter();
const route = useRoute();
const useAuth = useAuthStore();

const routeSlug = ref(null);
const showEditModal = ref(false);
const showData = ref(false);
const singleExtraService = ref([]);
const useTrip = useTripStore();
const {
    generalTrip,
    tripCheckerStack,
    extraService,
    extraServiceWithItems,
    selectExtraServices,
} = storeToRefs(useTrip);
const toast = createToaster();
const showCreateExtraServiceModal = ref(false);
const formData = ref<extraServiceItemInterface>([]);
const editExtraServiceValidationErrors = ref([]);
const currency = ref("");
const isUpdatingFromDrag = ref(false);

const debouncedFetch = debounce((slugs) => {
    fetchExtraServiceWithItems(slugs)
}, 500)

watch(
    () => selectExtraServices.value,
    (newValue) => {

        if (newValue && !isUpdatingFromDrag.value) {
            debouncedFetch(newValue.map((data) => data.slug))
        }
    },
    { deep: true }
);

/*
 *       Create Extra Service Modal Interfaces
 */

interface ExtraServiceInterface {
    title: string;
}

const formExtraServiceTitle = ref<ExtraServiceInterface>({
    title: "",
});

interface extraServiceValidationErrorsInterface {
    title: string;
}

const extraServiceValidationErrors = ref<extraServiceValidationErrorsInterface>(
    {
        title: "",
    },
);

interface extraServiceItemInterface {
    title?: string;
    price?: number;
    description?: string;
    gallery_id?: number;
}

interface extraServiceItemValidationError {
    title: Array<string>;
    price: Array<string>;
    description: Array<string>;
    gallery_id: Array<string>;
}

const extraServiceItemValidationErrors = ref<extraServiceItemValidationError>({
    title: [],
    price: [],
    description: [],
});

onMounted(async () => {
    await fetchExtraService();
    await getCurrencies();
    routeSlug.value = route.params.slug;
    if (typeof routeSlug.value != "undefined") {
        await fetchTripExtraService();
    }
    if (selectExtraServices.value.length > 0) {
        await fetchExtraServiceWithItems(
            selectExtraServices.value.map((data) => data.slug),
        );
    }
    onEvent("tripChangeEventHandler", async (data) => {
        if (data.component == "TripExtraServiceSetting") {
            await safeTripSave(createTripExtraService, useTrip, "TripExtraServiceSetting", data);
        }
    });
});

onUnmounted(async () => {
    offEvent("tripChangeEventHandler");
    if (!tripCheckerStack.value.is_back) {
        await safeTripSave(createTripExtraService, useTrip, "TripExtraServiceSetting", { is_toster: false });
    }
});

const emits = defineEmits<{
    (event: "saved", menu: string): void;
}>();

/*
For getting the list of all currencies
 */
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
const getCurrencies = async () => {
    try {
        const response = await getCurrency();
        let currencies = response.data.currencies || [];

        if (useAuth.user?.currency != null) {
            currencies.forEach((data) => {
                if (data.symbol === useAuth.user.currency) {
                    currency.value = data.code.toUpperCase() + " " + data.symbol;
                }
            });
        }
    } catch (error) {
        console.log(error);
    }
};

/*
 *    For edit trip page, to fetch trip with it's extra services
 */

const fetchTripExtraService = async () => {
    try {
        await withDataLoading(async () => {
            const response = await getTripExtraService(routeSlug.value);
            selectExtraServices.value = response.data.data.extraServices.map(
                (data) => ({ label: data.title, slug: data.slug }),
            );
        }, useTrip);
    } catch (error) {
        console.log(error);
    }
};

/*
 *    For listing of extra services in vue-select
 */

const fetchExtraService = async () => {
    try {
        await withDataLoading(async () => {
            const response = await getExtraServiceByParent();
            extraService.value = response.data.data.extraServices.map((data) => ({
                label: data.title,
                slug: data.slug,
            }));
        }, useTrip);
    } catch (error) {
        console.log(error);
    }
};

const fetchExtraServiceWithItems = async (services) => {
    try {
        const response = await getExtraServiceWithItem(
            generalTrip.value.slug,
            services,
        );
        
        // Create a map of services by slug for quick lookup
        const serviceMap = new Map(
            response.data.data.extraServices.map(service => [service.slug, service])
        );
        
        // Reorder services based on selectExtraServices order
        const orderedServices = services
            .map(slug => serviceMap.get(slug))
            .filter(Boolean);
            
        extraServiceWithItems.value = {
            ...response.data.data,
            extraServices: orderedServices
        };

        if (extraServiceWithItems.value.extraServices.length > 0) {
            showData.value = true;
        } else {
            showData.value = false;
        }
    } catch (error) {
        showData.value = false;
    }
};

// Add watch to sync selectExtraServices order with extraServiceWithItems
watch(
    () => extraServiceWithItems.value?.extraServices,
    (newServices) => {
        if (newServices && !isUpdatingFromDrag.value) {
            isUpdatingFromDrag.value = true;
            // Update selectExtraServices to match the new order
            selectExtraServices.value = newServices.map(service => ({
                label: service.title,
                slug: service.slug
            }));
            // Reset the flag after a short delay to allow other updates
            setTimeout(() => {
                isUpdatingFromDrag.value = false;
            }, 10);
        }
    },
    { deep: true }
);

function closeModal() {
    document.body.classList.remove("overflow-hidden");
    formData.value = [];
    formExtraServiceTitle.value = [];
    extraServiceItemValidationErrors.value = [];
    editExtraServiceValidationErrors.value = [];
    extraServiceValidationErrors.value = [];
    showCreateExtraServiceModal.value = false;
    showEditModal.value = false;
}

const deleteExtraService = (index) => {
    selectExtraServices.value.splice(index, 1);
    extraServiceWithItems.value.extraServices.splice(index, 1);
    if (extraServiceWithItems.value.extraServices.length > 0) {
        showData.value = true;
    } else {
        showData.value = false;
    }
};

/*
 * Create Modal Functions
 */

function createExtraServiceModal() {
    addExtraService();
    showCreateExtraServiceModal.value = !showCreateExtraServiceModal.value;
}

const createExtraService = async () => {
    if (formExtraServiceTitle.value.title == "") {
        extraServiceValidationErrors.value.title = ["The title is required"];
        return;
    }

    extraServiceValidationErrors.value = [];
    extraServiceItemValidationErrors.value = [];

    try {
        const response = await saveExtraService({
            title: formExtraServiceTitle.value.title,
            serviceItems: formData.value,
        });

        // Added the created value in list of vue-select
        extraService.value.push({
            label: response.data.data.extraService.title,
            slug: response.data.data.extraService.slug,
        });

        // Added the created value in selected-list extra service
        selectExtraServices.value.push({
            label: response.data.data.extraService.title,
            slug: response.data.data.extraService.slug,
        });

        // check if there are any selected extra services
        if (selectExtraServices.value.length > 0) {
            fetchExtraServiceWithItems(
                selectExtraServices.value.map((data) => data.slug),
            );
        }
        extraServiceValidationErrors.value = [];
        extraServiceItemValidationErrors.value = [];
        showCreateExtraServiceModal.value = false;
        formData.value = [];
        formExtraServiceTitle.value = [];
        toast.success("Created Successfully");
    } catch (error) {
        extraServiceValidationErrors.value = [];
        extraServiceItemValidationErrors.value = error.response.data.errors;
        toast.error("Error while creating extra service");
    }
};

const addExtraService = (): void => {
    formData.value.push({
        gallery_id: "",
        image: "",
        title: "",
        price: "",
        description: "",
    });
};
function selectThisImage(image, socialType = null) {
    // formData.value[serviceIndex.value].gallery_id = image?.id;
    // formData.value[serviceIndex.value].image = image?.path;
    singleExtraService.value.extra_service_items[
        serviceIndex.value
    ].gallery_id = image?.id;
    singleExtraService.value.extra_service_items[serviceIndex.value].image =
        image?.path;
}
const deleteImage = async (index, image_id = ""): void => {
    try {
        if (image_id) {
            deleteExtraServiceItemImage(image_id);
        }
        formData.value[index].gallery_id = null;
        formData.value[index].image = null;
        toast.success("Deleted Successfully");
    } catch (error) {
        toast.error("Error while deleting extra service item");
    }
};
const deleteServiceItem = (index) => {
    formData.value.splice(index, 1);
};

/*
 * Edit Modal Functions
 */

const fetchSingleExtraService = async (slug) => {
    try {
        const response = await getExtraServiceBySlug(slug);
        singleExtraService.value = response.data;
    } catch (error) {
        console.log(error);
    }
};

function editModal(slug) {
    showEditModal.value = true;
    fetchSingleExtraService(slug);
}

const deleteEditServiceItem = (index) => {
    singleExtraService.value.extra_service_items.splice(index, 1);
};

const addEditExtraService = (): void => {
    singleExtraService.value.extra_service_items.push({
        title: "",
        price: "",
        description: "",
    });
};

/*
 * Update Extra Service
 */
const updateExtraServiceData = async () => {
    editExtraServiceValidationErrors.value = [];

    if (singleExtraService.value.title.length < 1) {
        extraServiceValidationErrors.value.title = ["Title is required"];
        return;
    }

    try {
        const formData = {
            title: singleExtraService.value.title,
            serviceItems: singleExtraService.value.extra_service_items,
        };
        const response = await updateExtraService(
            singleExtraService.value.slug,
            formData,
        );
        showEditModal.value = false;
        editExtraServiceValidationErrors.value = [];
        fetchExtraServiceWithItems(
            selectExtraServices.value.map((data) => data.slug),
        );
        toast.success("Updated Successfully");
    } catch (error) {
        editExtraServiceValidationErrors.value = error.response.data.errors;
        toast.error("Error while creating extra service");
    }
};

const createTripExtraService = (payload: any) => {
    let showToast = true;
    let is_published = tripCheckerStack.value.is_published;
    let is_updated = false;
    let isCatchError = false;
    if (typeof payload == "object") {
        const objectKeys = Object.keys(payload);
        showToast = objectKeys.includes("is_toster") ? payload.is_toster : true;
        is_published = objectKeys.includes("is_published")
            ? payload.is_published
            : is_published;
        is_updated = objectKeys.includes("is_updated")
            ? payload.is_updated
            : is_updated;
    }
    if (selectExtraServices.value.length) {
        axios
            .post(`/trip-extra-service/${generalTrip.value.slug}`, {
                is_published: is_published,
                services: extraServiceWithItems.value.extraServices.map(
                    (item) => item.slug,
                ),
                published_on: generalTrip.value.published_on?moment(generalTrip.value.published_on).format('YYYY-MM-DD'):''
            })
            .then((response: AxiosResponse) => {
                if (!is_updated) {
                    checkIfTripExists(generalTrip.value.slug);
                }
            })
            .catch((error: AxiosError) => {
                isCatchError = true;
            })
            .finally(() => {
                useTrip.$resetLoading();
                if (showToast && !isCatchError) {
                    emitEvent("tripSavedEventHandler");
                }
            });
    } else {
        axios
            .post(`/clear-trip-extra-service/${useTrip.getOldSlug}`, {
                is_published: is_published,
            })
            .then((response: AxiosResponse) => {
                if (!is_updated) {
                    checkIfTripExists(generalTrip.value.slug);
                }
            })
            .catch((error: AxiosError) => {
                isCatchError = true;
            })
            .finally(() => {
                useTrip.$resetLoading();
                if (showToast && !isCatchError) {
                    emitEvent("tripSavedEventHandler");
                }
            });
    }
};

/*
 *  Validation Error Message in Extra Service Item
 */
function errorMessage(index: number, field: string): Array<string | null> {
    if (
        extraServiceItemValidationErrors.value[`serviceItems.${index}.${field}`]
    ) {
        return extraServiceItemValidationErrors.value[
            `serviceItems.${index}.${field}`
        ];
    }
    if (
        editExtraServiceValidationErrors.value[`serviceItems.${index}.${field}`]
    ) {
        return editExtraServiceValidationErrors.value[
            `serviceItems.${index}.${field}`
        ];
    }
    return [];
}

const arrangeItemServices = async (event: any): void => {
    try {
        await arrangeTripExtraService({
            trip: generalTrip.value.slug,
            services: extraServiceWithItems.value.extraServices.map(
                (item) => item.slug,
            ),
        });
        toast.success("Services arranged successfully.");
    } catch (error) {
        toast.error("Error while arranging addon services.");
    }
};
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
    
    <div>
        <div class="flex items-center justify-between">
            <h2 class="text-3xl text-base-90">Add-ons</h2>
            <a
                href="https://www.youtube.com/watch?v=1XShSFohZB4"
                rel="noopener noreferrer nofollow"
                target="_blank"
                class="font-medium inline-flex items-center gap-3 text-sm hover:opacity-75"
            >
                <span class="text-alert-red">
                    <YoutubeSvg />
                </span>
                Video Tutorial
            </a>
        </div>
        <div class="border-t border-base-30 my-2"></div>
        <Subdued>
            Offer extra services and experiences to enhance your tour. Add
            options like guided activities or airport pickup that guests can
            choose at checkout—boosting value and increasing revenue.
        </Subdued>
        <form @submit.prevent="createTripExtraService" class="mt-6">
            <v-select
                class="w-full max-w-[448px] font-medium text-[12px]"
                :options="extraService"
                clearable
                select-on-tab
                placeholder="Choose Services"
                multiple
                v-model="selectExtraServices"
            >
                <template v-slot:no-options>
                    <span></span>
                </template>
                <template #list-footer>
                    <div
                        class="text-right pt-2.5 pb-4 px-2 border-t border-base-20 bg-white sticky bottom-0 left-0 w-full"
                    >
                        <button
                            type="button"
                            class="text-primary-100 font-normal text-[14px] hover:text-primary-100 underline-offset-4 hover:underline-offset-[6px] underline"
                            @click="createExtraServiceModal"
                        >
                            Add New add-ons
                        </button>
                    </div>
                </template>
            </v-select>
            <div
                class="text-left mt-8 border border-base-20 rounded-lg small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden"
                v-if="showData"
            >
                <table class="w-full rounded-lg">
                    <thead class="w-full">
                        <tr class="rounded-t-2xl bg-base-10">
                            <th
                                class="px-6 py-3 border-b border-base-20 text-left text-base-70 font-medium text-[14px]"
                            >
                                <span
                                    class="align-middle inline-flex items-center gap-1 cursor-pointer"
                                    >Title
                                    <span
                                        class="inline-block transition-all rotate-0"
                                    >
                                        <ArrowDownSvg />
                                    </span>
                                </span>
                            </th>

                            <th
                                class="px-6 py-3 border-b border-base-20 w-24 text-base-70 font-medium text-[14px] text-right"
                            >
                                Action
                            </th>
                        </tr>
                    </thead>
                    <draggable
                        tag="tbody"
                        v-model="extraServiceWithItems.extraServices"
                        class="w-full"
                        group="userBlockLayouts"
                        item-key="id"
                        @update="arrangeItemServices"
                        @end="drag = false"
                        @start="drag = true"
                        handle=".handle"
                    >
                        <template #item="{ element: service, index }">
                            <transition-group
                                tag="tr"
                                class="odd:bg-base-150 relative rounded-2xl border-b border-base-20 last:border-b-0"
                                name="slide-up"
                                appear
                            >
                                <td
                                    :key="`title-${service.id}`"
                                    class="px-6 py-4 font-medium text-sm text-base-100 text-left align-middle xl:w-[50%] whitespace-nowrap"
                                >
                                    <span
                                        class="text-base-50 handle hover:text-primary-100 absolute left-0 top-2/4 -translate-x-2/4 -translate-y-2/4 bg-white cursor-pointer"
                                    >
                                        <DragSvg />
                                    </span>
                                    <p>
                                        {{ service.title }}
                                    </p>
                                    <p class="mt-3 space-y-3 ml-3">
                                        <span
                                            class="block text-base-70"
                                            v-for="(item, itemIndex) in service.extra_service_items"
                                            :key="`item-${service.id}-${itemIndex}`"
                                        >
                                            ↳ {{ item.title }} ―
                                            <span class="font-normal">
                                                {{ useAuth.user.currency }}{{ item.price }}</span
                                            ></span
                                        >
                                    </p>
                                </td>

                                <td
                                    :key="`actions-${service.id}`"
                                    class="px-6 py-4 whitespace-nowrap text-right"
                                >
                                    <span class="space-x-6">
                                        <span
                                            class="inline-block relative hoverElement text-base-50 hover:text-primary-100 cursor-pointer"
                                            @click="editModal(service.slug)"
                                        >
                                            <EditSvg />
                                            <span
                                                class="invisible absolute left-1/2 -translate-x-1/2 py-2 px-3 hoveringElement bg-base-100 text-white text-xs top-[calc(100%_+_20px)] rounded-lg transition-all duration-300"
                                            >
                                                <span
                                                    class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-100"
                                                ></span>
                                                Edit
                                            </span>
                                        </span>

                                        <span
                                            class="inline-block relative hoverElement text-base-50 hover:text-alert-red cursor-pointer"
                                            @click="deleteExtraService(index)"
                                        >
                                            <DeleteSvg />
                                            <span
                                                class="invisible absolute left-1/2 -translate-x-1/2 py-2 px-3 hoveringElement bg-base-100 text-white text-xs top-[calc(100%_+_20px)] rounded-lg transition-all duration-300"
                                            >
                                                <span
                                                    class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-100"
                                                ></span>
                                                Delete
                                            </span>
                                        </span>
                                    </span>
                                </td>
                            </transition-group>
                        </template>
                    </draggable>
                </table>
            </div>
            <div class="border-t border-base-20 my-6"></div>
            <!-- <Button classes="py-[7px] px-6" type="submit">Save & Continue</Button> -->
        </form>

        <!--        Create Extra Service Modal   -->
        <transition
            enter-active-class="transition ease-out duration-100"
            enter-from-class="transform opacity-0 scale-95"
            enter-to-class="transform opacity-100 scale-100"
            leave-active-class="transition ease-in duration-75"
            leave-from-class="transform opacity-100 scale-100"
            leave-to-class="transform opacity-0 scale-95"
        >
            <Modal
                v-if="showCreateExtraServiceModal"
                title="Add New Add-ons"
                max-width="max-w-[1139px]"
                @close-modal="closeModal"
            >
                <form @submit.prevent="createExtraService">
                    <p class="text-base-70 mt-1 text-sm">
                        Add one or more of this add-on. Traveler will be able
                        to select one of the option.
                    </p>
                    <div class="border-t border-base-20 my-6"></div>
                    <input
                        type="text"
                        class="text-4xl openInput text-base-100 font-medium p-1 w-full"
                        placeholder="Untitled"
                        autofocus
                        v-model="formExtraServiceTitle.title"
                    />
                    <ValidationError
                        :errors="extraServiceValidationErrors.title"
                    />

                    <div class="border-t border-base-20 mb-6 mt-3"></div>
                    <div
                        class="text-left bg-white mt-8 border border-base-20 rounded-lg small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden"
                    >
                        <table class="w-full rounded-lg">
                            <thead class="w-full">
                                <tr class="rounded-t-2xl bg-base-10">
                                    <th
                                        class="px-6 py-3 border-b w-[202px] text-left border-base-20 text-base-70 font-medium text-sm"
                                    >
                                        Uploads
                                    </th>
                                    <th
                                        class="px-6 py-3 border-b border-base-20 text-base-70 text-left font-medium text-sm"
                                    >
                                        <span
                                            class="align-middle inline-flex items-center gap-1"
                                            >Title
                                        </span>
                                    </th>
                                    <th
                                        class="px-6 py-3 border-b max-w-[461px] text-left border-base-20 text-base-70 font-medium text-sm"
                                    >
                                        Price
                                        <span v-if="currency.length > 0"
                                            >({{ currency }})</span
                                        >
                                    </th>

                                    <th
                                        class="px-6 py-3 border-b max-w-[461px] text-left border-base-20 text-base-70 font-medium text-sm"
                                    >
                                        Description
                                    </th>

                                    <th
                                        class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-sm"
                                    >
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="w-full">
                                <template
                                    v-for="(service, index) in formData"
                                    :key="index"
                                >
                                    <tr
                                        class="odd:bg-base-150 rounded-2xl border-b border-base-20 last:border-b-0"
                                    >
                                        <td class="px-6 py-4 text-sm">
                                            <div
                                                class="w-16 h-16 overflow-hidden group rounded-lg relative"
                                                v-if="service?.image"
                                            >
                                                <img
                                                    class="size-full"
                                                    :src="service.image"
                                                    alt=""
                                                    srcset=""
                                                />
                                                <span
                                                    @click="
                                                        deleteImage(
                                                            index,
                                                            service.image_id,
                                                        )
                                                    "
                                                    class="absolute opacity-0 group-hover:opacity-100 transition-all duration-300 ease-in-out top-2/4 left-2/4 -translate-x-2/4 -translate-y-2/4 bg-white rounded-full p-1 text-alert-red hover:text-alert-red/90 cursor-pointer"
                                                    ><DeleteSvg
                                                /></span>
                                            </div>
                                            <div
                                                v-else
                                                class="rounded-lg cursor-pointer text-center w-full"
                                                @click="
                                                    $refs.featuredImage.openDialog();
                                                    serviceIndex = index;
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
                                                    >
                                                        Click to upload
                                                    </span>
                                                </p>
                                            </div>
                                        </td>
                                        <td
                                            class="px-6 py-4 tablet-md:min-w-[300px] whitespace-nowrap relative font-medium text-[14px] text-base-100 text-left align-middle"
                                        >
                                            <textarea
                                                class="XtraTitle openInput resize-none font-medium pt-5 w-full"
                                                placeholder="Title here"
                                                v-model="service.title"
                                            ></textarea>
                                            <ValidationError
                                                :errors="
                                                    errorMessage(index, 'title')
                                                "
                                            />
                                        </td>

                                        <td class="px-6 py-4 text-[14px]">
                                            <input
                                                type="text"
                                                class="openInput font-medium"
                                                placeholder="250"
                                                v-model="service.price"
                                                v-numericOnly
                                            />
                                            <ValidationError
                                                :errors="
                                                    errorMessage(index, 'price')
                                                "
                                            />
                                        </td>

                                        <td class="px-6 py-4 text-[14px]">
                                            <textarea
                                                v-model="service.description"
                                                class="w-full border p-2"
                                            ></textarea>
                                            <ValidationError
                                                :errors="
                                                    errorMessage(
                                                        index,
                                                        'description',
                                                    )
                                                "
                                            />
                                        </td>
                                        <td class="px-6 py-4">
                                            <span
                                                class="inline-block relative hoverElement text-alert-red hover:text-alert-red/90 cursor-pointer"
                                                @click="
                                                    deleteServiceItem(index)
                                                "
                                            >
                                                <DeleteSvg />
                                                <span
                                                    class="invisible absolute left-1/2 -translate-x-1/2 py-2 px-3 hoveringElement bg-base-100 text-white text-xs top-[calc(100%_+_20px)] rounded-lg transition-all duration-300"
                                                >
                                                    <span
                                                        class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-100"
                                                    ></span>
                                                    Delete
                                                </span>
                                            </span>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                    <ButtonOutline
                        class="py-[11px] px-6 mt-6"
                        @click="addExtraService"
                    >
                        <AddSvg />
                        Add More Options
                    </ButtonOutline>

                    <div class="border-t border-base-20 mb-6 mt-6"></div>

                    <div class="flex gap-4 mt-6">
                        <Button type="submit" class="py-[11px] px-6">
                            Save</Button
                        >
                    </div>
                </form>
            </Modal>
        </transition>

        <!--        Edit Extra Service Modal   -->
        <transition
            enter-active-class="transition ease-out duration-100"
            enter-from-class="transform opacity-0 scale-95"
            enter-to-class="transform opacity-100 scale-100"
            leave-active-class="transition ease-in duration-75"
            leave-from-class="transform opacity-100 scale-100"
            leave-to-class="transform opacity-0 scale-95"
        >
            <Modal
                v-if="showEditModal"
                :sticky="true"
                title="Edit Add-on"
                max-width="max-w-[1139px]"
                @close-modal="closeModal"
            >
                <form @submit.prevent="updateExtraServiceData">
                    <div class="border-t border-base-20 mt-1.5 mb-6"></div>
                    <input
                        type="text"
                        class="text-4xl openInput text-base-100 font-medium p-1 w-full"
                        placeholder="Untitled"
                        autofocus
                        v-model="singleExtraService.title"
                    />
                    <ValidationError
                        :errors="extraServiceValidationErrors.title"
                    />
                    <div class="border-t border-base-20 mb-6 mt-3"></div>
                    <div
                        class="text-left bg-white mt-8 border border-base-20 rounded-lg small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden"
                    >
                        <table class="w-full rounded-lg">
                            <thead class="w-full">
                                <tr class="rounded-t-2xl bg-base-10">
                                    <th
                                        class="px-6 py-3 border-b w-[202px] text-left border-base-20 text-base-70 font-medium text-sm"
                                    >
                                        Uploads
                                    </th>
                                    <th
                                        class="px-6 py-3 border-b border-base-20 text-base-70 text-left font-medium text-sm"
                                    >
                                        <span
                                            class="align-middle inline-flex items-center gap-1"
                                            >Title
                                        </span>
                                    </th>
                                    <th
                                        class="px-6 py-3 text-center border-b border-base-20 text-base-70 font-medium text-sm"
                                    >
                                        Price
                                        <span v-if="currency.length > 0"
                                            >({{ currency }})</span
                                        >
                                    </th>

                                    <th
                                        class="px-6 py-3 border-b w-[400px] text-left border-base-20 text-base-70 font-medium text-sm"
                                    >
                                        Description
                                    </th>

                                    <th
                                        class="px-6 py-3 text-center w-[150px] border-b border-base-20 text-base-70 font-medium text-sm"
                                    >
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="w-full">
                                <template
                                    v-for="(
                                        service, index
                                    ) in singleExtraService.extra_service_items"
                                    :key="index"
                                >
                                    <tr
                                        class="odd:bg-base-150 rounded-2xl border-b border-base-20 last:border-b-0"
                                    >
                                        <td
                                            class="px-6 py-4 text-sm w-[180px] whitespace-nowrap"
                                        >
                                            <div
                                                class="w-16 h-16 overflow-hidden group rounded-lg relative"
                                                v-if="service?.image"
                                            >
                                                <img
                                                    class="size-full"
                                                    :src="service.image"
                                                    alt=""
                                                    srcset=""
                                                />
                                                <span
                                                    @click="
                                                        deleteImage(
                                                            index,
                                                            service.image_id,
                                                        )
                                                    "
                                                    class="absolute opacity-0 group-hover:opacity-100 transition-all duration-300 ease-in-out top-2/4 left-2/4 -translate-x-2/4 -translate-y-2/4 bg-white rounded-full p-1 text-alert-red hover:text-alert-red/90 cursor-pointer"
                                                    ><DeleteSvg
                                                /></span>
                                            </div>
                                            <div
                                                v-else
                                                class="rounded-lg cursor-pointer text-center w-full"
                                                @click="
                                                    $refs.featuredImage.openDialog();
                                                    serviceIndex = index;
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
                                                    >
                                                        Click to upload
                                                    </span>
                                                </p>
                                            </div>
                                        </td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap relative font-medium text-[14px] text-base-100 text-left align-middle"
                                        >
                                            <textarea
                                                type="text"
                                                class="XXtraTitle w-full min-w-[200px] py-2.5 px-4 rounded shadow-1 border border-base-30 [field-sizing:content]"
                                                placeholder="Title here"
                                                v-model="service.title"
                                            ></textarea>
                                            <ValidationError
                                                :errors="
                                                    errorMessage(index, 'title')
                                                "
                                            />
                                        </td>

                                        <td
                                            class="px-6 py-4 w-[155px] text-center text-[14px]"
                                        >
                                            <Input
                                                type="text"
                                                class="text-center font-medium !w-24"
                                                placeholder="250"
                                                v-model="service.price"
                                                v-numericOnly
                                            />
                                            <ValidationError
                                                :errors="
                                                    errorMessage(index, 'price')
                                                "
                                            />
                                        </td>

                                        <td class="px-6 py-4 text-[14px]">
                                            <textarea
                                                v-model="service.description"
                                                class="w-full py-2.5 px-4 min-w-[300px] rounded shadow-1 border border-base-30 [field-sizing:content]"
                                            ></textarea>
                                            <ValidationError
                                                :errors="
                                                    errorMessage(
                                                        index,
                                                        'description',
                                                    )
                                                "
                                            />
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <span
                                                class="inline-block relative hoverElement text-alert-red hover:text-alert-red/90 cursor-pointer"
                                                @click="
                                                    deleteEditServiceItem(index)
                                                "
                                            >
                                                <DeleteSvg />
                                                <span
                                                    class="invisible absolute left-1/2 -translate-x-1/2 py-2 px-3 hoveringElement bg-base-100 text-white text-xs top-[calc(100%_+_20px)] rounded-lg transition-all duration-300"
                                                >
                                                    <span
                                                        class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-100"
                                                    ></span>
                                                    Delete
                                                </span>
                                            </span>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>
                    <ButtonOutline
                        class="py-[11px] px-6 mt-6"
                        @click="addEditExtraService"
                    >
                        Add More Options
                    </ButtonOutline>

                    <div class="border-t border-base-20 mb-6 mt-6"></div>

                    <div class="flex gap-4 mt-6">
                        <Button type="submit" class="py-[11px] px-6">
                            Save</Button
                        >
                    </div>
                </form>
            </Modal>
        </transition>
        <select-file
            ref="featuredImage"
            title="Featured Image"
            @file-selected="selectThisImage"
        />
    </div>
</template>
