<script setup lang="ts">
import ButtonOutline from "@/components/ButtonOutline.vue";
import DeleteModal from "@/components/DeleteModal.vue";
import EmptyCase from "@/components/EmptyCase.vue";
import Header from "@/components/Header.vue";
import MultiDelete from "@/components/MultiDelete.vue";
import Pagination from "@/components/Pagination.vue";
import TableLoader from "@/components/TableLoader.vue";
import EditorjsRender from "@/editorjs/EditorjsRender.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import ArrowDownSvg from "@/svgs/ArrowDownSvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import EditSvg from "@/svgs/EditSvg.vue";
import PlaceholderSvg from "@/svgs/PlaceholderSvg.vue";
import { createToaster } from "@/toast";
import { computed } from "@vue/reactivity";
import { useDebounceFn } from "@vueuse/core";
import axios, { AxiosError, AxiosResponse } from "axios";
import { onMounted, ref, watch } from "vue";
import { useRouter } from "vue-router";
import SearchField from "@/components/SearchField.vue";
import CopySvg from "@/svgs/CopySvg.vue";

const toast = createToaster();
const trips = ref<Array<any>>([]);
const router = useRouter();
const loading = ref(true);
const show_delete_modal = ref(false);
const deleteSlug = ref("");
onMounted(() => {
    fetchTripList();
});

const emptyMessage = ref({
    title: "You haven't created any tour yet.",
});

const fetchTripList = (): void => {
    loading.value = true;
    axios
        .get("/api/v1/trips", { params: filters.value })
        .then((response: AxiosResponse) => {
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
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            toast.error(error.response.data.message);
        })
        .finally(() => {
            loading.value = false;
            if (
                trips.value.data.length < 1 &&
                filters.value.search_trip.length > 0
            ) {
                emptyMessage.value.title = `${filters.value.search_trip} doesn't exist`;
            }
        });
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

const deleteTrip = (tripSlug): void => {
    axios
        .post(`/api/v1/trips/${tripSlug}/force-delete`)
        .then((response: AxiosResponse) => {
            fetchTripList();
            toast.success("Deleted Successfully !");
        })
        .catch((error: AxiosError) => {
            toast.error(error.response.data.message);
        });
};

const cloneTrip = (tripSlug) => {
    axios
        .post(`/api/v1/trips/${tripSlug}/clone`)
        .then((response: AxiosResponse) => {
            fetchTripList();
            toast.success("Cloned Successfully !");
        })
        .catch((error: AxiosError) => {
            toast.error(error.response.data.message);
        });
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

const deleteSelected = () => {
    axios
        .post("/api/v1/trips/delete-selected-trips", {
            trip_slugs: checkedTrips.value,
        })
        .then(() => {
            fetchTripList();
            toast.success("Deleted successfully");
        })
        .catch((error) => {
            toast.error("Unable to delete");
        });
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
</script>

<template>
    <Layout>
        <Header />
        <main class="">
            <AsideMenu />
            <section class="pl-[298px]">
                <div class="max-w-[1200px] p-8 bg-white ml-auto 2xl:mx-auto">
                    <div>
                        <div class="flex items-center justify-between">
                            <h1 class="inline-flex items-center gap-2">
                                All Tours
                            </h1>
                            <div class="flex justify-center items-center gap-3">
                                <SearchField
                                    class="max-w-[320px]"
                                    v-model="filters.search_trip"
                                />
                                <ButtonOutline
                                    classes="py-[11px] gap-2 inline-flex  px-6  text-sm"
                                    @click="addNewTrips"
                                >
                                    <span class="inline-flex">
                                        <AddSvg />
                                    </span>
                                    Add New Tours
                                </ButtonOutline>
                            </div>
                        </div>
                        <div class="mt-8" v-if="loading">
                            <TableLoader />
                        </div>
                        <div
                            class="text-left bg-white mt-8 border border-base-20 rounded-lg small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden"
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
                                            class="px-6 py-3 flex items-center gap-3 border-b border-base-20 text-base-70 text-left font-medium text-xs"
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
                                                    class="rounded-md border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                ></label>
                                            </span>

                                            <span
                                                class="inline-flex items-center gap-1"
                                                >Tours
                                                <!--                                                <span-->
                                                <!--                                                    class="inline-block transition-all"-->
                                                <!--                                                >-->
                                                <!--                                                    <ArrowDownSvg />-->
                                                <!--                                                </span>-->
                                            </span>
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b max-w-[461px] text-left border-base-20 text-base-70 font-medium text-xs"
                                        >
                                            Description
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b border-base-20 text-base-70 text-center font-medium text-xs"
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
                                        <transition-group
                                            name="slide-up"
                                            appear
                                        >
                                            <tr
                                                class="rounded-2xl border-b border-light last:border-b-0"
                                            >
                                                <td
                                                    class="px-6 py-4 tablet-md:min-w-[300px] whitespace-nowrap relative font-medium text-sm text-base-100 text-left align-middle"
                                                >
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
                                                                :value="
                                                                    trip.slug
                                                                "
                                                                v-model="
                                                                    checkedTrips
                                                                "
                                                            />
                                                            <label
                                                                :for="trip.slug"
                                                                class="rounded-md border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                            ></label>
                                                        </span>
                                                    </span>
                                                    <span
                                                        class="align-middle pl-8 inline-block mr-3"
                                                        v-if="trip.image"
                                                    >
                                                        <img
                                                            :src="trip.image"
                                                            :alt="trip.name"
                                                            class="w-10 h-10 rounded-lg"
                                                        />
                                                    </span>
                                                    <span
                                                        class="align-middle pl-8 inline-block mr-3"
                                                        v-else
                                                    >
                                                        <PlaceholderSvg
                                                            class="w-10 h-10 rounded-lg"
                                                        />
                                                    </span>

                                                    <span
                                                        class="align-middle inline-block overflow-hidden"
                                                    >
                                                        <router-link
                                                            class="line-clamp-1 hover:text-primary-100"
                                                            :to="{
                                                                name: 'trips-edit',
                                                                params: {
                                                                    slug: trip.slug,
                                                                },
                                                            }"
                                                        >
                                                            {{ trip.name }}
                                                            <span
                                                                class="text-sm italic font-light"
                                                                >({{
                                                                    trip.status
                                                                }})</span
                                                            >
                                                        </router-link>
                                                    </span>
                                                </td>

                                                <td class="px-6 py-4 text-sm">
                                                    <span class="line-clamp-2 [&_*]:inline [&_*]:px-1">
                                                        <editorjs-render
                                                            v-if="
                                                                trip.description &&
                                                                trip.description
                                                                    .blocks &&
                                                                trip.description
                                                                    .blocks
                                                                    .length > 0
                                                            "
                                                            :blocks="[
                                                                trip.description
                                                                    .blocks[0],
                                                            ]"
                                                         
                                                        />
                                                        <span v-else> ― </span>
                                                    </span>
                                                </td>
                                                <td
                                                    class="px-6 py-4 whitespace-nowrap text-center"
                                                >
                                                    <span class="space-x-6">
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
                                                                class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
                                                            >
                                                                <span
                                                                    class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                                ></span>
                                                                Edit
                                                            </span>
                                                        </router-link>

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
                                                                class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
                                                            >
                                                                <span
                                                                    class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                                ></span>
                                                                Delete
                                                            </span>
                                                        </span>

                                                        <span
                                                            class="inline-block relative group text-base-50 hover:text-alert-green cursor-pointer"
                                                            @click="
                                                                cloneTrip(
                                                                    trip.slug,
                                                                )
                                                            "
                                                        >
                                                            <CopySvg />
                                                            <span
                                                                class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
                                                            >
                                                                <span
                                                                    class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                                ></span>
                                                                Clone
                                                            </span>
                                                        </span>
                                                    </span>
                                                </td>
                                            </tr>
                                        </transition-group>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                        <Pagination
                            v-if="
                                trips.meta && trips.meta.total > filters.perPage
                            "
                            :meta="trips.meta"
                            :class="'pb-0'"
                            :links="trips.links"
                            @buttonClicked="paginationData"
                        ></Pagination>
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
