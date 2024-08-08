<script setup lang="ts">
import DeleteModal from "@/components/DeleteModal.vue";
import EmptyCase from "@/components/EmptyCase.vue";
import Header from "@/components/Header.vue";
import MultiDelete from "@/components/MultiDelete.vue";
import Pagination from "@/components/Pagination.vue";
import TableLoader from "@/components/TableLoader.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import EditSvg from "@/svgs/EditSvg.vue";
import PlaceholderSvg from "@/svgs/PlaceholderSvg.vue";
import { createToaster } from "@/toast";
import { computed } from "@vue/reactivity";
import { useDebounceFn } from "@vueuse/core";
import axios, { AxiosError, AxiosResponse } from "axios";
import { onMounted, onUnmounted, ref, watch } from "vue";
import { useRouter } from "vue-router";
import { deleteMultipleDestination, getDestination } from "@/services/trip";
import Button from "@/components/Button.vue";
import SettingSvg from "@/svgs/SettingSvg.vue";
import RankSvg from "@/svgs/RankSvg.vue";
import SearchField from "@/components/SearchField.vue";
import PageSeoSetting from "@/pages/PageSeoSetting/PageSeoSetting.vue";
import SelectFile from "@/pages/Gallery/SelectFile.vue";
import { useAuthStore } from "@/store/useAuthStore.ts";
import { useAccountStore } from "@/store/account.store.ts";
import { Image } from "@/services/gallery/types.ts";
import { getSeoData } from "@/services/seo";
import Modal from "@/components/Modal.vue";
import ValidationError from "@/components/ValidationError.vue";
import Input from "@/components/Input.vue";
import PreviewSvg from "@/svgs/PreviewSvg.vue";
import EditorjsRender from "@/editorjs/EditorjsRender.vue";
import Editor from "@/components/Editor.vue";
import { useEventBus } from "@/eventBus";
const { emitEvent, onEvent, offEvent } = useEventBus();

const toast = createToaster();
const authStore = useAuthStore();
const accountStore = useAccountStore();
const router = useRouter();

const destinations = ref<Array<any>>([]);
const totalDestinations = ref<Number>(0);
const loading = ref(true);
const fetchedSeoData = ref(false);
const show_delete_modal = ref(false);
const deleteSlug = ref("");
const seoImage = ref(null);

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
let seoSocialType = ref(null);
const selectedImage = ref(null);
const destinationSeo = ref(false);
let seoSelectedImage = ref({ facebook: null, twitter: null });
const seoData = ref({
    detail_title: "Destinations",
    detail_description: "",
    slug: "",
    name: "Destinations",
    activity: "",
    description: "",
});
const emptyMessage = ref({
    title: "No destinations available",
});

const filters = ref({
    perPage: 10,
    page: 1,
    search_destination: "",
});
const isAllSelected = ref(false);
const checkedDestination = ref([]);
const showDestinationSetting = ref(false);
const validationErrors = ref<ValidationErrorsInterface>({
    title: [],
    description: [],
});

onMounted(() => {
    onEvent("removeSeoSelectedImage", (data) => {
        removeSeoSelectedImage(data?.socialType);
    });
    fetchSeo();
    fetchDestinations();
});

onUnmounted(() => {
    offEvent("removeSeoSelectedImage");
});

const debounceFn = useDebounceFn(() => {
    fetchDestinations();
}, 500);
const fetchDestinations = async () => {
    // try {
    //     const response = await getDestination();
    //     if (response.data.data.length < 1 && filters.value.page > 1) {
    //         filters.value.page = filters.value.page - 1;
    //     } else {
    //         destinations.value = response.data;
    //         totalDestinations.value = response.data.meta.total;
    //     }
    // } catch (error) {
    //     toast.error(error.response.data.message);
    // } finally {
    //     loading.value = false;
    // }

    try {
        const response = await getDestination({ ...filters.value });
        if (response.data.data.length < 1 && filters.value.page > 1) {
            filters.value.page = filters.value.page - 1;
        } else {
            destinations.value = response.data;
            totalDestinations.value = response.data.meta.total;
        }

        if (
            filters.value.page != 1 &&
            response.data.data.length < 1 &&
            filters.value.search_destination.length > 0
        ) {
            loading.value = true;
            filters.value.page = 1;
        } else {
            filters.value.page = response.data.meta.current_page;
            loading.value = false;
        }
    } catch (error) {
        toast.error(error.response.data.message);
    } finally {
        loading.value = false;
        if (
            destinations.value.data?.length < 1 &&
            filters.value.search_destination.length > 0
        ) {
            emptyMessage.value.title = `${filters.value.search_destination} doesn't exist`;
        }
    }
};

const deleteDestination = (slug: string): void => {
    axios
        .delete(`/trip/destinations/${slug}`)
        .then((response: AxiosResponse) => {
            toast.success("Deleted successfully");
            fetchDestinations();
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            toast.error(error.response.data.message);
        });
};

const toggleDeleteModal = (slug: string): void => {
    show_delete_modal.value = !show_delete_modal.value;
    deleteSlug.value = slug;
};

const confirmDelete = (): void => {
    show_delete_modal.value = false;
    if (checkedDestination.value.length > 0) {
        deleteSelected();
        checkedDestination.value = [];
    } else {
        deleteDestination(deleteSlug.value);
    }
};

const deleteSelected = async () => {
    try {
        await deleteMultipleDestination({
            destination_slugs: checkedDestination.value,
        });
        await fetchDestinations();
        toast.success("Deleted successfully");
    } catch (error) {
        toast.error("Unable to delete");
    }
};

const cancelDelete = (): void => {
    show_delete_modal.value = false;
};

const cancelDeleteSelected = () => {
    checkedDestination.value = [];
    isAllSelected.value = false;
};

const checkAllDestinations = () => {
    isAllSelected.value = !isAllSelected.value;

    if (isAllSelected.value == true) {
        checkedDestination.value = destinations.value.data.map(
            (destination) => destination.slug,
        );
    } else {
        checkedDestination.value = [];
    }
};

const isAllChecked = computed(() => {
    return checkedDestination.value.length === destinations.value.data.length;
});

function addDestination() {
    router.push({
        name: "create-destination",
    });
}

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

const fetchSeo = async (): void => {
    try {
        const response = await getSeoData("destination");
        for (const [key, value] of Object.entries(response.data.data)) {
            if (value !== null) {
                seoData.value[key] = value;
            }
        }
        fetchedSeoData.value = true;
        // seoData.value = response.data.data;
    } catch (error) {
        fetchedSeoData.value = false;
        console.log(error);
    }
};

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

function toggleSeoModal() {
    destinationSeo.value = !destinationSeo.value;
}

function closeSeoModal() {
    document.body.classList.remove("overflow-hidden");
    destinationSeo.value = false;
    seoSocialType = null;
}

function toggleSeoImageDialog(socialType) {
    seoImage.value.openDialog(socialType);
}

const removeSeoSelectedImage = (socialType) => {
    seoSelectedImage.value[socialType] = null;
};

function selectThisImage(image: Image, socialType = null) {
    seoSocialType.value = socialType;
    if (seoSocialType) {
        seoSelectedImage.value[socialType] = image;
    } else {
        selectedImage.value = image;
        galleryFormData.value = <Image>{};
    }
}

interface ValidationErrorsInterface {
    title: Array<string>;
    description: Array<string>;
}

function toggleDestinationSetting() {
    showDestinationSetting.value = !showDestinationSetting.value;
}

function saveSetting() {
    const data = {
        title: seoData.value.detail_title,
        description: JSON.stringify(seoData.value.detail_description),
        seo_page_type_identifier: "destination",
    };
    axios
        .put("/seo/detail", data)
        .then((response: AxiosResponse) => {
            toast.success("SEO settings saved successfully");
            showDestinationSetting.value = false;
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            validationErrors.value = error.response.data.errors;
        });
}

const saveNote = (note) => {
    seoData.value.detail_description = note;
};
</script>

<template>
    <Layout>
        <Header />
        <main class="">
            <AsideMenu />
            <section class="pl-[282px]">
                <div class="max-w-[1139px] p-8 bg-white mx-auto">
                    <div
                        class="flex items-center justify-between gap-4"
                        v-if="destinations && fetchedSeoData"
                    >
                        <div class="flex items-center gap-4 flex-1">
                            <div class="flex items-center4">
                                <h2 class="text-3xl">Destinations</h2>
                                <button
                                    class="border-l inline-flex items-center border-base-30 ml-4 pl-4"
                                >
                                    <SettingSvg
                                        @click="toggleDestinationSetting"
                                    />
                                </button>
                            </div>
                            <button
                                @click.prevent="toggleSeoModal"
                                class="bg-[#ED807F] hover:bg-[#FF6F6D] rounded text-sm font-medium inline-flex items-center gap-2 hover:bg-[] text-white px-6 py-[11px]"
                            >
                                <span><RankSvg /></span>
                                SEO
                            </button>
                        </div>
                        <div class="flex items-center gap-4">
                            <SearchField
                                class="max-w-[280px]"
                                v-model="filters.search_destination"
                                placeholder="Search "
                            />
                            <Button
                                classes="py-[11px] gap-2 inline-flex  px-6  text-sm"
                                @click="addDestination"
                            >
                                <span class="inline-flex"><AddSvg /></span>
                                Add New Destination
                            </Button>
                        </div>
                    </div>
                    <transition name="slide-up" appear>
                        <div class="" v-if="loading">
                            <TableLoader />
                        </div>
                        <template v-else>
                            <EmptyCase
                                v-if="destinations.data.length < 1"
                                :title="emptyMessage.title"
                            >
                            </EmptyCase>
                            <div
                                v-else
                                class="text-left bg-white mt-8 border border-base-20 rounded-lg small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden"
                            >
                                <table class="w-full rounded-lg">
                                    <thead class="w-full">
                                        <tr class="rounded-t-2xl bg-base-10">
                                            <th
                                                class="px-6 flex items-center gap-3 py-3 border-b border-base-20 text-base-70 text-left font-medium text-sm"
                                            >
                                                <span
                                                    class="inline-flex items-center"
                                                >
                                                    <input
                                                        class="hidden select-all-checkbox"
                                                        type="checkbox"
                                                        id="checkAllDestination"
                                                        :checked="isAllChecked"
                                                        @click="
                                                            checkAllDestinations
                                                        "
                                                        v-model="isAllSelected"
                                                    />
                                                    <label
                                                        for="checkAllDestination"
                                                        class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                    ></label>
                                                </span>

                                                <span
                                                    class="align-middle inline-flex items-center gap-1"
                                                    >Destinations</span
                                                >
                                            </th>
                                            <th
                                                class="px-6 py-3 border-b max-w-[461px] text-left border-base-20 text-base-70 font-medium text-sm"
                                            >
                                                Description
                                            </th>
                                            <th
                                                class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-sm text-center"
                                            >
                                                Tours
                                            </th>
                                            <th
                                                class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-sm text-center"
                                            >
                                                Actions
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="w-full">
                                        <template
                                            v-for="(
                                                destination, index
                                            ) in destinations.data"
                                            :key="index"
                                        >
                                            <tr
                                                class="odd:bg-base-150 rounded-2xl border-b border-base-20 last:border-b-0"
                                            >
                                                <td
                                                    class="px-6 py-4 w-[200px] md:w-[400px] relative font-medium text-sm text-base-100 text-left align-middle"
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
                                                                :id="
                                                                    destination.slug
                                                                "
                                                                :value="
                                                                    destination.slug
                                                                "
                                                                v-model="
                                                                    checkedDestination
                                                                "
                                                            />
                                                            <label
                                                                :for="
                                                                    destination.slug
                                                                "
                                                                class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                            ></label>
                                                        </span>
                                                    </span>
                                                    <div
                                                        class="flex items-center pl-8"
                                                    >
                                                        <span
                                                            v-if="destination.image"
                                                            class="align-middle basis-10 inline-block mr-3"
                                                        >
                                                            <img
                                                                :src="
                                                                    destination.thumbnail
                                                                "
                                                                alt="Destination image"
                                                                class="w-10 h-10 object-cover rounded-lg"
                                                            />
                                                        </span>
                                                        <span
                                                            v-else
                                                            class="align-middle basis-10 inline-block mr-3"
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
                                                                    name: 'update-destination',
                                                                    params: {
                                                                        slug: destination.slug,
                                                                    },
                                                                }"
                                                            >
                                                                {{
                                                                    destination.parent_id
                                                                        ? "-"
                                                                        : ""
                                                                }}
                                                                {{
                                                                    destination.name
                                                                }}
                                                            </router-link>
                                                        </span>
                                                    </div>
                                                </td>

                                                <td
                                                    class="px-6 py-4 text-sm text-base-70 w-[200px] md:w-[400px]"
                                                >
                                                    <span class="line-clamp-2">
                                                        <editorjs-render
                                                            v-if="
                                                                destination.description &&
                                                                destination
                                                                    .description
                                                                    .blocks &&
                                                                destination
                                                                    .description
                                                                    .blocks.length >
                                                                    0
                                                            "
                                                            :blocks="[
                                                                destination
                                                                    .description
                                                                    .blocks[0],
                                                            ]"
                                                        />
                                                    </span>
                                                </td>
                                                <td
                                                    class="px-6 py-4 text-sm text-center w-[100px]"
                                                >
                                                    {{
                                                        destination.trips_count > 0
                                                            ? destination.trips_count
                                                            : "-"
                                                    }}
                                                </td>
                                                <td
                                                    class="px-6 py-4 whitespace-nowrap text-center"
                                                >
                                                    <span class="space-x-4">
                                                        <a
                                                            :href="`${authStore.user.agency_domain}/${seoData.destination ?? ''}/${destination.slug}/`"
                                                            target="_blank"
                                                            class="inline-block text-base-50 relative group hover:text-primary-100 cursor-pointer"
                                                        >
                                                            <PreviewSvg />
                                                            <span
                                                                class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
                                                            >
                                                                <span
                                                                    class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                                ></span>
                                                                Preview
                                                            </span>
                                                        </a>
                                                        <router-link
                                                            class="inline-block relative group text-base-50 hover:text-primary-100 cursor-pointer"
                                                            :to="{
                                                                name: 'update-destination',
                                                                params: {
                                                                    slug: destination.slug,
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
                                                            @click="
                                                                toggleDeleteModal(
                                                                    destination.slug,
                                                                )
                                                            "
                                                            class="inline-block relative group text-base-50 hover:text-alert-red cursor-pointer"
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
                                                    </span>
                                                </td>
                                            </tr>

                                            <tr
                                                v-for="(
                                                    child, c_index
                                                ) in destination.children"
                                                :key="c_index"
                                                class="odd:bg-base-150 rounded-2xl border-b border-base-20 last:border-b-0"
                                            >
                                                <td
                                                    class="px-6 py-4 w-[200px] md:w-[400px] relative font-medium text-sm text-base-100 text-left align-middle"
                                                >
                                                    <div
                                                        class="flex items-center pl-8"
                                                    >
                                                        <span
                                                            v-if="child.image"
                                                            class="align-middle basis-10 inline-block mr-3"
                                                        >
                                                            <img
                                                                :src="child.image"
                                                                alt="Destination image"
                                                                class="w-10 h-10 object-cover rounded-lg"
                                                            />
                                                        </span>
                                                        <span
                                                            v-else
                                                            class="align-middle basis-10 inline-block mr-3"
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
                                                                    name: 'update-destination',
                                                                    params: {
                                                                        slug: child.slug,
                                                                    },
                                                                }"
                                                            >
                                                                {{
                                                                    child.parent_id
                                                                        ? "-"
                                                                        : ""
                                                                }}
                                                                {{ child.name }}
                                                            </router-link>
                                                        </span>
                                                    </div>
                                                </td>

                                                <td
                                                    class="px-6 py-4 text-sm text-base-70 w-[200px] md:w-[400px]"
                                                >
                                                    <span class="line-clamp-2">
                                                        <editorjs-render
                                                        v-if="
                                                                child.description &&
                                                                child
                                                                    .description
                                                                    .blocks &&
                                                                child
                                                                    .description
                                                                    .blocks.length >
                                                                    0
                                                            "
                                                        :blocks="[
                                                                child
                                                                    .description
                                                                    .blocks[0],
                                                            ]"
                                                        />
                                                    </span>
                                                </td>
                                                <td
                                                    class="px-6 py-4 text-sm text-center w-[100px]"
                                                >
                                                    {{
                                                        child.trips_count > 0
                                                            ? child.trips_count
                                                            : "-"
                                                    }}
                                                </td>
                                                <td
                                                    class="px-6 py-4 whitespace-nowrap text-center"
                                                >
                                                    <span class="space-x-4">
                                                        <a
                                                            :href="`${authStore.user.agency_domain}/${seoData.destination ?? ''}/${destination.slug}/${child.slug}/`"
                                                            target="_blank"
                                                            class="inline-block text-base-50 relative group hover:text-primary-100 cursor-pointer"
                                                        >
                                                            <PreviewSvg />
                                                            <span
                                                                class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
                                                            >
                                                                <span
                                                                    class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                                ></span>
                                                                Preview
                                                            </span>
                                                        </a>
                                                        <router-link
                                                            class="inline-block relative group text-base-50 hover:text-primary-100 cursor-pointer"
                                                            :to="{
                                                                name: 'update-destination',
                                                                params: {
                                                                    slug: child.slug,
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
                                                            @click="
                                                                toggleDeleteModal(
                                                                    child.slug,
                                                                )
                                                            "
                                                            class="inline-block relative group text-base-50 hover:text-alert-red cursor-pointer"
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
                                                    </span>
                                                </td>
                                            </tr>
                                        </template>
                                    </tbody>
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
                                        <!-- <transition name="slide-up"> -->
                                        <MultiDelete
                                            v-if="checkedDestination.length > 0"
                                            :imageIds="checkedDestination"
                                            @deleteClicked="toggleDeleteModal"
                                            @deleteCancelled="cancelDeleteSelected"
                                        ></MultiDelete>
                                    </transition>
                                </table>
                            </div>
                            <Pagination
                                v-if="
                                    destinations.meta &&
                                    destinations.meta.total > filters.perPage
                                "
                                :meta="destinations.meta"
                                :class="'pb-0'"
                                :links="destinations.links"
                                @buttonClicked="paginationData"
                            ></Pagination>
                        </template>
                    </transition>
                </div>
                <PageSeoSetting
                    v-if="destinationSeo && accountStore.companyProfile.id"
                    :description="seoData.description"
                    :agency-id="accountStore.companyProfile.id"
                    :seoSelectedImage="seoSelectedImage"
                    :slug="seoData.slug"
                    :title="seoData.name"
                    :url="`${authStore.user.agency_domain}/${seoData.destination}/`"
                    page-type="destination"
                    @closeModal="closeSeoModal"
                    @openSeoGallery="toggleSeoImageDialog"
                    @selectSeoImage="selectThisImage"
                />
            </section>
        </main>

        <Modal
            v-if="showDestinationSetting"
            @closeModal="toggleDestinationSetting"
            title="Destinations Settings"
        >
            <div class="border-b border-base-30 my-6"></div>
            <div class="space-y-6">
                <div class="">
                    <label
                        for="setting_title"
                        class="text-sm font-medium text-base-100"
                        >Page Title <span class="text-alert-red">*</span>
                    </label>
                    <Input
                        v-model="seoData.detail_title"
                        type="text"
                        class="mt-1.5"
                        placeholder="Enter Page Title"
                    />
                    <ValidationError :errors="validationErrors.title" />
                </div>

                <div class="destination-setting">
                    <label
                        for="setting_description"
                        class="text-sm font-medium text-base-90"
                        >Description</label
                    >
                    <!--                    <textarea-->
                    <!--                        v-model="seoData.detail_description"-->
                    <!--                        v-autoResize-->
                    <!--                        rows="2"-->
                    <!--                        class="mt-1.5 w-full border min-h-[92px] border-base-30 text-sm rounded-lg shadow-1 py-2.5 px-4"-->
                    <!--                        placeholder="Enter Description"></textarea>-->
                    <Editor
                        class="w-full border-t border-base-20 mt-4 pt-6 min-h-[220]"
                        placeholder="Enter Description"
                        :note="seoData.detail_description"
                        @save-note="saveNote"
                    />
                    <ValidationError :errors="validationErrors.description" />
                </div>

                <Button
                    @click="saveSetting"
                    class="bg-primary-100 text-white px-6 py-[11px] mt-8"
                    >Save</Button
                >
            </div>
        </Modal>
        <select-file
            ref="seoImage"
            title="Featured Image"
            @file-selected="selectThisImage"
        />
    </Layout>
</template>
<style scoped>
.slide-up-enter {
    transform: translateY(-10px);
    opacity: 0;
}

.slide-up-enter-active,
.slide-up-leave-active {
    transition: all 0.2s ease;
}

.slide-up-leave-to {
    transform: translateY(10px);
    opacity: 0;
}
</style>
<style>
.destination-setting .ce-toolbar__settings-btn,
.destination-setting .ce-toolbar__plus {
    display: none;
}
</style>
