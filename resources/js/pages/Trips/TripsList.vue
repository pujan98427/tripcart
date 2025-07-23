<script setup lang="ts">
import Button from "@/components/Button.vue";
import DeleteModal from "@/components/DeleteModal.vue";
import EmptyCase from "@/components/EmptyCase.vue";
import Header from "@/components/Header.vue";
import MultiDelete from "@/components/MultiDelete.vue";
import Pagination from "@/components/Pagination.vue";
import TableLoader from "@/components/TableLoader.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import { useAuthStore } from "@/store/useAuthStore";
import { getSeoData } from "@/services/seo";
import AddSvg from "@/svgs/AddSvg.vue";
import PreviewSvg from "@/svgs/PreviewSvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import EditSvg from "@/svgs/EditSvg.vue";
import PlaceholderSvg from "@/svgs/PlaceholderSvg.vue";
import { createToaster } from "@/toast";
import { computed } from "@vue/reactivity";
import { useDebounceFn } from "@vueuse/core";
import { onMounted, ref, watch } from "vue";
import { useRouter } from "vue-router";
import SearchField from "@/components/SearchField.vue";
import CopySvg from "@/svgs/CopySvg.vue";
import PreviewLink from "@/components/PreviewLink.vue";
import SelectField from "@/components/SelectField.vue";
import {
    cloneTripData,
    deleteMultipleTripData,
    deleteTripData,
    getTrips,
    getTripFilterDestinations,
    getTripFilterActivities,
} from "@/services/trip";
import StarSvg from "@/svgs/StarSvg.vue";
import SmallStarSvg from "@/svgs/SmallStarSvg.vue";
const authStore = useAuthStore();
const toast = createToaster();
const trips = ref<Array<any>>([]);
const router = useRouter();
const loading = ref(true);
const show_delete_modal = ref(false);
const deleteSlug = ref("");
const seoData = ref<Array<any>>([]);
const imageLoaded = ref([]);

onMounted(() => {
    fetchTripList();
    fetchSeo();
    fetchActivities();
    fetchDestinations();
});

const emptyMessage = ref({
    title: "You haven't created any tour yet.",
});

const fetchSeo = async (): void => {
    try {
        const response = await getSeoData();
        seoData.value = response.data.data;
    } catch (error) {
        console.log(error);
    }
};
const fetchTripList = async () => {
    try {
        loading.value = true;
        const response = await getTrips({ params: filters.value });
        if (
            filters.value.page != 1 &&
            response.data.data.length < 1 &&
            filters.value.search_trip.length > 0
        ) {
            filters.value.page = 1;
            loading.value = true;
        } else {
            filters.value.page = response.data.meta.current_page;
            trips.value = response.data;
            loading.value = false;
        }
    } catch (error) {
        toast.error(error.response.data.message);
    } finally {
        loading.value = false;
        if (
            trips.value.data.length < 1 &&
            filters.value.search_trip.length > 0
        ) {
            emptyMessage.value.title = `${filters.value.search_trip} doesn't exist`;
        }
        // trips.value.forEach(() => imageLoaded.value.push(false));
    }
};

function addNewTrips() {
    router.push({
        name: "trips-create",
    });
}

const debounceFn = useDebounceFn(() => {
    loading.value = true;
    fetchTripList();
}, 500);
const filters = ref({
    perPage: 10,
    page: 1,
    search_trip: "",
    search_published: null,
    tour_type: null,
    search_activity_id: null,
    search_destination_id: null,
});
watch(
    filters,
    () => {
        debounceFn();
    },
    {
        deep: true,
    },
);

const statusOptions = [
    {
        value: null,
        label: "All",
    },
    {
        value: "published",
        label: "Published",
    },
    {
        value: "draft",
        label: "Draft",
    },
];

function paginationData(pagination_param, page_no) {
    switch (pagination_param) {
        case "prev":
            filters.value.page = filters.value.page - 1;
            break;
        case "page":
            filters.value.page = page_no;
            break;
        case "next":
            filters.value.page = filters.value.page + 1;
            break;
        default:
            break;
    }
}

const deleteTrip = async (tripSlug) => {
    try {
        const response = await deleteTripData(tripSlug);
        await fetchTripList();
        toast.success("Deleted Successfully !");
    } catch (error) {
        toast.error(error.response.data.message);
    }
};

const cloneTrip = async (tripId) => {
    try {
        loading.value = true;
        const response = await cloneTripData(tripId);
        await fetchTripList();
        loading.value = false;
        toast.success("Tour Duplicated Successfully.");
    } catch (error) {
        toast.error(error.response.data.message);
    }
};

/*
    Bulk Delete Action
 */
const isAllSelected = ref(false);

const checkedTrips = ref([]);

const cancelDeleteSelected = () => {
    checkedTrips.value = [];
    isAllSelected.value = false;
};

const toggleDeleteModal = (slug: string): void => {
    show_delete_modal.value = !show_delete_modal.value;
    deleteSlug.value = slug;
};

const confirmDelete = (): void => {
    show_delete_modal.value = false;
    if (checkedTrips.value.length > 0) {
        deleteSelected();
        checkedTrips.value = [];
    } else {
        deleteTrip(deleteSlug.value);
    }
};

const cancelDelete = (): void => {
    show_delete_modal.value = false;
};

const deleteSelected = async () => {
    try {
        const response = await deleteMultipleTripData({
            trip_slugs: checkedTrips.value,
        });
        await fetchTripList();
        toast.success("Deleted successfully");
    } catch (error) {
        toast.error("Unable to delete");
    }
};

const checkAllTrips = () => {
    isAllSelected.value = !isAllSelected.value;

    if (isAllSelected.value == true) {
        checkedTrips.value = trips.value.data.map((trip) => trip.slug);
    } else {
        checkedTrips.value = [];
    }
};

const isAllChecked = computed(() => {
    return checkedTrips.value.length === trips.value.data.length;
});
const activities = ref([]);
const destinations = ref([]);
const fetchActivities = async () => {
    const response = await getTripFilterActivities();
    activities.value = response.data.data.activities;
};
const fetchDestinations = async () => {
    const response = await getTripFilterDestinations();
    destinations.value = response.data.data.destinations;
};
</script>

<template>
    <Layout>
        <Header />
        <main class="">
            <AsideMenu />
            <section class="pl-[282px]">
                <div class="max-w-[1139px] p-8 pr-16 laptop-md:pr-20 bg-white mx-auto">
                    <div>
                        <div class="flex items-center justify-between">
                            <h2 class="text-3xl">All Tours</h2>
                            <div class="flex justify-center items-center gap-3">
                                <SearchField
                                    class="max-w-[320px]"
                                    v-model="filters.search_trip"
                                />
                                <Button
                                    classes="py-[11px] gap-2 inline-flex  px-6  text-sm"
                                    @click="addNewTrips"
                                >
                                    <span class="inline-flex">
                                        <AddSvg />
                                    </span>
                                    Add New Tour
                                </Button>
                            </div>
                        </div>
                        <div class="border-b border-base-30 my-6"></div>
                        <div
                            class="flex items-center justify-between gap-2 flex-wrap"
                        >
                            <div
                                class="flex items-center rounded border border-base-30 overflow-hidden"
                            >
                                <label
                                    v-for="(option, index) in statusOptions"
                                    :key="option.value"
                                    class="flex-1 cursor-pointer border-r border-base-30 last:border-r-0"
                                >
                                    <input
                                        type="radio"
                                        :value="option.value"
                                        name="upcoming-tours-filter"
                                        :checked="index === 0"
                                        class="sr-only peer"
                                        v-model="filters.search_published"
                                    />
                                    <span
                                        class="flex items-center text-center min-h-11 py-2.5 px-4 text-sm font-semibold whitespace-nowrap text-base-70 bg-white peer-checked:bg-base-20 peer-checked:text-base-100 peer-hover:bg-base-20 peer-hover:text-base-100 peer-focus:ring-2 peer-focus-visible:ring-primary-100 transition-colors"
                                    >
                                        {{ option.label }}
                                    </span>
                                </label>
                            </div>
                            <div
                                class="flex items-center justify-between gap-2 flex-wrap"
                            >
                                <fieldset class="grow min-w-[192px]">
                                    <label class="sr-only">Tour Type</label>
                                    <SelectField
                                        :lists="[
                                            {
                                                value: null,
                                                label: 'All Tour Types',
                                            },
                                            {
                                                value: 'single day',
                                                label: 'Single Day',
                                            },
                                            {
                                                value: 'multi day',
                                                label: 'Multi Day',
                                            },
                                        ]"
                                        v-model="filters.tour_type"
                                        valueKey="value"
                                        nameKey="label"
                                        class="font-medium"
                                        listClass="font-medium"
                                    />
                                </fieldset>
                                <fieldset class="grow min-w-[192px]">
                                    <label class="sr-only">Activity</label>
                                    <SelectField
                                        :lists="activities"
                                        v-model="filters.search_activity_id"
                                        valueKey="value"
                                        nameKey="label"
                                        class="font-medium"
                                        listClass="font-medium"
                                    />
                                </fieldset>
                                <fieldset class="grow min-w-[192px]">
                                    <label class="sr-only">Destination</label>
                                    <SelectField
                                        :lists="destinations"
                                        v-model="filters.search_destination_id"
                                        valueKey="value"
                                        nameKey="label"
                                        class="font-medium"
                                        listClass="font-medium"
                                    />
                                </fieldset>
                            </div>
                        </div>

                        <div class="-mt-6" v-if="loading">
                            <TableLoader />
                        </div>
                        <div
                            class="text-left bg-white mt-4 border border-base-20 rounded-lg small-v-scroll max-[1366px]:overflow-x-auto max-[1366px]:overflow-y-hidden"
                            v-else
                        >
                            <EmptyCase
                                v-if="trips.data.length < 1 && !loading"
                                :title="emptyMessage.title"
                            >
                            </EmptyCase>
                            <table class="w-full rounded-lg" v-else>
                                <thead class="w-full">
                                    <tr class="rounded-t-2xl bg-base-10">
                                        <th
                                            class="px-6 py-3 flex items-center gap-3 border-b border-base-20 text-base-70 text-left font-medium text-sm"
                                        >
                                            <span
                                                class="inline-flex items-center"
                                            >
                                                <input
                                                    class="hidden select-all-checkbox"
                                                    type="checkbox"
                                                    id="checkAllTrips"
                                                    :checked="isAllChecked"
                                                    @click="checkAllTrips"
                                                    v-model="isAllSelected"
                                                />
                                                <label
                                                    for="checkAllTrips"
                                                    class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                ></label>
                                            </span>

                                            <span
                                                class="inline-flex items-center"
                                                >Title
                                            </span>
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b text-center border-base-20 text-base-70 font-medium text-sm"
                                        >
                                            Type
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b text-center border-base-20 text-base-70 font-medium text-sm"
                                        >
                                            Duration
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b text-center border-base-20 text-base-70 font-medium text-sm"
                                        >
                                            Bookings
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b text-center border-base-20 text-base-70 font-medium text-sm"
                                        >
                                            Status
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b text-left border-base-20 text-base-70 font-medium text-sm"
                                        >
                                            Date Added
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b border-base-20 text-base-70 text-center font-medium text-sm"
                                        >
                                            Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="w-full">
                                    <template
                                        v-for="(trip, index) in trips.data"
                                        :key="index"
                                    >
                                        <tr
                                            class="rounded-2xl border-b border-base-20 relative last:border-b-0 even:bg-base-10"
                                        >
                                            <td
                                                class="px-6 py-4 w-[300px] max-[1366px]:whitespace-nowrap tablet-md:w-[600px] font-medium text-sm text-base-100 text-left align-middle"
                                            >
                                                <span
                                                    v-if="trip.is_sticky"
                                                    class="inline-flex  absolute top-0 left-0 before:content-[''] before:absolute before:-top-[13px] before:-right-[6px] before:border-alert-yellow  before:border-transparent rotate-[45deg] before:border-r-alert-yellow before:border-[20px] before:-z-10 text-white"
                                                >
                                                    <span
                                                        class="relative top-0 left-[3.5px]"
                                                    >
                                                        <SmallStarSvg
                                                        />
                                                    </span>
                                                </span>
                                                <span
                                                    class="mr-3 inline-block absolute top-2/4 -translate-y-2/4"
                                                >
                                                    <span
                                                        class="inline-flex items-center"
                                                    >
                                                        <input
                                                            class="hidden simple-checkbox"
                                                            type="checkbox"
                                                            :id="trip.slug"
                                                            :value="trip.slug"
                                                            v-model="
                                                                checkedTrips
                                                            "
                                                        />
                                                        <label
                                                            :for="trip.slug"
                                                            class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                        ></label>
                                                    </span>
                                                </span>
                                                <div
                                                    class="flex items-center pl-8"
                                                >
                                                    <span
                                                        class="align-middle rounded-lg overflow-hidden relative basis-10 inline-block mr-3"
                                                        v-if="trip.thumbnail"
                                                    >
                                                        <img
                                                            @load="
                                                                imageLoaded[
                                                                    index
                                                                ] = true
                                                            "
                                                            @error="
                                                                imageLoaded[
                                                                    index
                                                                ] = false
                                                            "
                                                            :src="
                                                                trip.image
                                                            "
                                                            :alt="trip.name"
                                                            class="w-10 h-10 object-cover rounded-lg"
                                                            v-show="
                                                                imageLoaded[
                                                                    index
                                                                ]
                                                            "
                                                        />
                                                        <PlaceholderSvg
                                                            v-show="
                                                                !imageLoaded[
                                                                    index
                                                                ]
                                                            "
                                                            class="w-10 h-10 rounded-lg"
                                                        />
                                                    </span>
                                                    <span
                                                        class="align-middle rounded-lg overflow-hidden relative basis-10 inline-block mr-3"
                                                        v-else
                                                    >
                                                        <PlaceholderSvg
                                                            class="w-10 h-10 rounded-lg"
                                                        />
                                                    </span>

                                                    <span
                                                        class="align-middle inline-block overflow-hidden flex-1"
                                                    >
                                                        <router-link
                                                            class="line-clamp-2 hover:text-primary-100"
                                                            :to="{
                                                                name: 'trips-edit',
                                                                params: {
                                                                    slug: trip.slug,
                                                                },
                                                            }"
                                                        >
                                                            {{ trip.name }}
                                                        </router-link>
                                                    </span>
                                                </div>
                                            </td>
                                            <td
                                                class="px-6 py-4 text-center whitespace-nowrap text-base-70 text-sm"
                                                v-if="trip.package_type"
                                            >
                                                <template
                                                    v-if="
                                                        trip.package_type ===
                                                        'single'
                                                    "
                                                >
                                                    <span
                                                        class="text-[12px] group relative inline-flex leading-[18px] border-[#EE46BC] border text-[#EE46BC] items-center font-medium rounded-full py-0.5 px-2"
                                                    >
                                                        <span
                                                            class="w-1.5 h-1.5 mr-1 rounded-full bg-[#EE46BC]"
                                                        ></span>
                                                        S-PKG
                                                        <span
                                                            class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-[14px] font-normal top-[calc(100%_+_20px)] rounded-lg block custom-transition"
                                                        >
                                                            <span
                                                                class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                            ></span>
                                                            Single Package
                                                        </span>
                                                    </span>
                                                </template>
                                                <template
                                                    v-else-if="
                                                        trip.package_type ===
                                                        'multiple'
                                                    "
                                                >
                                                    <span
                                                        class="text-[12px] group relative inline-flex leading-[18px] border-[#12B76A] border text-[#12B76A] items-center font-medium rounded-full py-0.5 px-1.5"
                                                    >
                                                        <span
                                                            class="w-1.5 h-1.5 mr-1 rounded-full bg-[#12B76A]"
                                                        ></span>
                                                        M-PKG
                                                        <span
                                                            class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-[14px] font-normal top-[calc(100%_+_20px)] rounded-lg block custom-transition"
                                                        >
                                                            <span
                                                                class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                            ></span>
                                                            Multiple Package
                                                        </span>
                                                    </span>
                                                </template>
                                            </td>
                                            <td
                                                class="px-6 py-4 text-center whitespace-nowrap capitalize text-base-70 text-sm"
                                            >
                                                <span
                                                    v-if="
                                                        trip.type == 'multi day'
                                                    "
                                                >
                                                    {{
                                                        trip.duration_value_day
                                                    }}
                                                    {{
                                                        trip.duration_value_days >
                                                        1
                                                            ? "Days"
                                                            : "Day"
                                                    }}
                                                </span>
                                                <span v-else>
                                                    {{
                                                        trip.hours
                                                            ? trip.hours +
                                                              " Hrs"
                                                            : ""
                                                    }}
                                                    {{
                                                        trip.minutes
                                                            ? trip.minutes +
                                                              " Min"
                                                            : ""
                                                    }}
                                                </span>
                                            </td>
                                            <td
                                                class="px-6 py-4 text-center whitespace-nowrap text-base-70 leading-[18px] text-xs font-medium"
                                            >
                                                <span
                                                    class="bg-[#F2F4F7] rounded-2xl px-2 py-0.5"
                                                >
                                                    {{ trip.booked_count }}
                                                </span>
                                            </td>
                                            <td
                                                class="px-6 py-4 text-center whitespace-nowrap"
                                            >
                                                <span
                                                    v-if="
                                                        trip.status ===
                                                        'Published'
                                                    "
                                                    class="inline-block text-xs font-medium px-3 py-0.5 whitespace-nowrap rounded-2xl capitalize text-alert-green bg-green-100"
                                                    >Published</span
                                                >
                                                <span
                                                    v-else
                                                    class="inline-block text-xs font-medium px-3 py-0.5 whitespace-nowrap rounded-2xl capitalize text-danger-500 bg-red-100"
                                                    >Draft</span
                                                >
                                            </td>

                                            <td
                                                class="px-6 py-4 text-sm whitespace-nowrap text-base-70"
                                            >
                                                <span
                                                    class="line-clamp-2 [&_*]:inline [&_*]:px-1"
                                                >
                                                    {{ trip.created_at }}
                                                </span>
                                            </td>
                                            <td
                                                class="px-6 py-4 whitespace-nowrap text-center w-[200px]"
                                            >
                                                <span class="space-x-4">
                                                    <PreviewLink
                                                        :url="`${authStore.user.agency_domain}/${trip.status === 'Published' ? '' : 'preview/'}${seoData.trip}/${trip.slug}/`"
                                                    />

                                                    <router-link
                                                        class="inline-block relative group text-base-50 hover:text-primary-100 cursor-pointer"
                                                        :to="{
                                                            name: 'trips-edit',
                                                            params: {
                                                                slug: trip.slug,
                                                            },
                                                        }"
                                                    >
                                                        <EditSvg />
                                                        <span
                                                            class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block custom-transition"
                                                        >
                                                            <span
                                                                class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                            ></span>
                                                            Edit
                                                        </span>
                                                    </router-link>
                                                    <span
                                                        class="inline-block relative group text-base-50 hover:text-primary-100 cursor-pointer"
                                                        @click="
                                                            cloneTrip(trip.id)
                                                        "
                                                    >
                                                        <CopySvg />
                                                        <span
                                                            class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block custom-transition"
                                                        >
                                                            <span
                                                                class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                            ></span>
                                                            Duplicate
                                                        </span>
                                                    </span>
                                                    <span
                                                        class="inline-block relative group text-base-50 hover:text-alert-red cursor-pointer"
                                                        @click="
                                                            toggleDeleteModal(
                                                                trip.slug,
                                                            )
                                                        "
                                                    >
                                                        <DeleteSvg />
                                                        <span
                                                            class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block custom-transition"
                                                        >
                                                            <span
                                                                class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                            ></span>
                                                            Delete
                                                        </span>
                                                    </span>
                                                </span>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                        <div
                            class="flex items-center justify-between flex-wrap"
                        >
                            <fieldset
                                class="flex items-center gap-2 pt-5 flex-shrink-0"
                                v-if="trips.meta && trips.meta.total"
                            >
                                <label
                                    class="text-sm block text-base-100 font-medium"
                                    >Rows per page</label
                                >
                                <SelectField
                                    :lists="[
                                        {
                                            value: 10,
                                            label: '10',
                                        },
                                        {
                                            value: 20,
                                            label: '20',
                                        },
                                        {
                                            value: 50,
                                            label: '50',
                                        },
                                        {
                                            value: 100,
                                            label: '100',
                                        },
                                    ]"
                                    :top="true"
                                    v-model="filters.perPage"
                                    valueKey="value"
                                    nameKey="label"
                                    class="min-w-[88px]"
                                    buttonClass="flex items-center h-[40px] bg-white border border-dark text-base-100 sm:text-sm pl-4 pr-10"
                                />
                                <span
                                    class="text-base-100 text-sm font-medium ml-2"
                                >
                                    <span class="font-bold">
                                        {{ trips.meta?.from }} -
                                        {{ trips.meta?.to }}
                                    </span>
                                    of {{ trips.meta?.total }}
                                </span>
                            </fieldset>
                            <Pagination
                                v-if="
                                    trips.meta &&
                                    trips.meta.total > filters.perPage
                                "
                                :meta="trips.meta"
                                :class="'pb-0'"
                                :links="trips.links"
                                @buttonClicked="paginationData"
                            ></Pagination>
                        </div>
                        <transition
                            enter-active-class="transition ease-out duration-100"
                            enter-from-class="transform opacity-0 scale-95"
                            enter-to-class="transform opacity-100 scale-100"
                            leave-active-class="transition ease-in duration-75"
                            leave-from-class="transform opacity-100 scale-100"
                            leave-to-class="transform opacity-0 scale-95"
                        >
                            <DeleteModal
                                v-if="show_delete_modal"
                                @confirmDelete="confirmDelete"
                                @cancelDelete="cancelDelete"
                            />
                        </transition>
                        <transition
                            enter-active-class="transition-all ease duration-200"
                            enter-from-class="opacity-0"
                            enter-to-class="translate-y-0"
                            leave-active-class="transition-all ease duration-200"
                            leave-from-class="translate-y-0"
                            leave-to-class="opacity-0 translate-y-10"
                        >
                            <MultiDelete
                                v-if="checkedTrips.length > 0"
                                :imageIds="checkedTrips"
                                @deleteClicked="toggleDeleteModal"
                                @deleteCancelled="cancelDeleteSelected"
                            ></MultiDelete>
                        </transition>
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>
<style scoped>
.slide-up-enter {
    transform: translateX(10px);
    opacity: 0;
}
.slide-up-enter-active,
.slide-up-leave-active {
    transition: all 0.2s ease;
}
.slide-up-leave-to {
    transform: translateX(-10px);
    opacity: 0;
}
.slide-up-move {
    transition: transform 0.5s ease-out;
}
</style>
