<script setup lang="ts">
import ButtonOutline from '@/components/ButtonOutline.vue';
import Header from '@/components/Header.vue';
import EmptyCase from '@/components/EmptyCase.vue';
import Pagination from '@/components/Pagination.vue';
import TableLoader from '@/components/TableLoader.vue';
import EditorjsRender from '@/editorjs/EditorjsRender.vue';
import Layout from '@/layouts/Layout.vue';
import AsideMenu from '@/layouts/aside/AsideMenu.vue';
import AddSvg from '@/svgs/AddSvg.vue';
import ArrowDownSvg from '@/svgs/ArrowDownSvg.vue';
import DeleteSvg from '@/svgs/DeleteSvg.vue';
import EditSvg from '@/svgs/EditSvg.vue';
import PlaceholderSvg from '@/svgs/PlaceholderSvg.vue';
import {createToaster} from '@/toast';
import {useDebounceFn} from '@vueuse/core';
import axios, {AxiosError, AxiosResponse} from 'axios';
import {onMounted, ref, watch} from 'vue';
import {useRouter} from 'vue-router';
import DeleteModal from "@/components/DeleteModal.vue";
import {computed} from "@vue/reactivity";
import MultiDelete from '@/components/MultiDelete.vue';


const toast = createToaster();
const destinations = ref<Array<any>>([]);
const totalDestinations = ref<Number>(0);
const loading = ref(true);
const show_delete_modal = ref(false);
const deleteSlug = ref("");

const router = useRouter();

// const newDestinationModal = ref(false);

onMounted(() => {
    fetchDestinations();
});
const debounceFn = useDebounceFn(() => {
    fetchDestinations();
}, 500);
const fetchDestinations = (): void => {
    axios
        .get('/api/v1/trip/destinations', {params: filters.value})
        .then((response: AxiosResponse) => {
            destinations.value = response.data;
            totalDestinations.value = response.data.meta.total;
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            toast.error(error.response.data.message);
            console.log(error);
        })
        .finally(() => {
            loading.value = false;
        });
};

const deleteDestination = (slug: string): void => {
    axios
        .delete(`/api/v1/trip/destinations/${slug}`)
        .then((response: AxiosResponse) => {
            toast.success('Deleted successfully');
            fetchDestinations();
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            toast.error(error.response.data.message);
        });
};

const toggleDeleteModal = (slug: string): void => {
    show_delete_modal.value = !show_delete_modal.value
    deleteSlug.value = slug;
}

const confirmDelete = (): void => {
    show_delete_modal.value = false;
    if (checkedDestination.value.length > 0) {
        deleteSelected()
        checkedDestination.value = [];
    } else {
        deleteDestination(deleteSlug.value);
    }
}

const deleteSelected = ():void => {
    axios
        .post('/api/v1/trip/delete-selected-destinations', {
            destination_slugs: checkedDestination.value
        })
        .then(() => {
            fetchDestinations();
            toast.error("Deleted successfully");
        })
        .catch((error) => {
            toast.error("Unable to delete");
        })
}

const cancelDelete = (): void => {
    show_delete_modal.value = false;
}

const cancelDeleteSelected = () => {
    checkedDestination.value = [];
    isAllSelected.value = false;
}

const isAllSelected = ref(false);

const checkedDestination = ref([]);

const checkAllDestinations = () => {
    isAllSelected.value = !isAllSelected.value;

    if (isAllSelected.value == true) {
        checkedDestination.value = destinations.value.data.map(destination => destination.slug);
    } else {
        checkedDestination.value = [];
    }
}

const isAllChecked = computed(() => {
    return checkedDestination.value.length === destinations.value.data.length;
});

function addDestination() {
    router.push({
        name: 'create-destination',
    });
}

const filters = ref({
    perPage: 10,
    page: 1,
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
        case 'prev':
            filters.value.page = filters.value.page - 1;
            break;
        case 'page':
            filters.value.page = page_no;
            break;
        case 'next':
            filters.value.page = filters.value.page + 1;
            break;
        default:
            break;
    }
}
</script>

<template>
    <Layout>
        <Header/>
        <main class="">
            <AsideMenu/>
            <section class="pl-[298px]">
                <div
                    class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto"
                >
                    <div
                        class="flex items-center justify-between"
                        v-if="destinations"
                    >
                        <h1 class="inline-flex items-center gap-2">
                            Destinations
                            <span
                                class="inline-block text-xs font-medium px-3 py-0.5 text-primary-100 rounded-2xl capitalize bg-primary-10"
                            >{{ totalDestinations }}
                                {{
                                    totalDestinations > 1
                                        ? 'destinations'
                                        : 'destination'
                                }}</span
                            >
                        </h1>
                        <ButtonOutline
                            classes="py-[11px] gap-2 inline-flex  px-6  text-sm"
                            @click="addDestination"
                        >
                            <span class="inline-flex">
                                <AddSvg/>
                            </span>
                            Add New Destinations
                        </ButtonOutline>
                    </div>
                    <div class="mt-8 " v-if="loading">
                        <TableLoader/>
                    </div>
                    <template v-else>
                        <EmptyCase v-if="destinations.data.length < 1" title="You don't have any Destination  yet">
                        </EmptyCase>
                        <div
                            class="text-left bg-white mt-8 border border-base-20 rounded-lg small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden"
                            v-else>
                            <table class="w-full rounded-lg">
                                <thead class="w-full">
                                <tr class="rounded-t-2xl bg-base-10">
                                    <th
                                        class="px-6 flex items-center gap-3 py-3 border-b border-base-20 text-base-70 text-left font-medium text-xs"
                                    >
                                    
                                        <span class="inline-flex items-center">
                                           <input class="hidden select-all-checkbox" type="checkbox" id="checkAllDestination" :checked="isAllChecked" @click="checkAllDestinations"
                                                  v-model="isAllSelected"/>
                                            <label for="checkAllDestination" class="rounded-md border bg-white border-base-20 w-5 h-5 cursor-pointer"></label>
                                        </span>

                                        <span class="align-middle inline-flex items-center gap-1">Destinations
                                            <span
                                                class="inline-block transition-all"
                                            >
                                                <ArrowDownSvg />
                                            </span>
                                        </span>
                                    </th>
                                    <th
                                        class="px-6 py-3 border-b max-w-[461px] text-left border-base-20 text-base-70 font-medium text-xs"
                                    >
                                        Description
                                    </th>

                                    <th
                                        class="px-6 py-3 border-b max-w-[461px] text-left border-gray-200 text-base-70 font-medium text-xs"
                                    >
                                        Status
                                    </th>

                                    <th
                                        class="px-6 py-3 border-b border-gray-200 text-base-70 font-medium text-xs text-center"
                                    >
                                        Trip
                                    </th>
                                    <th
                                        class="px-6 py-3 border-b border-gray-200 text-base-70 font-medium text-xs"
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
                                        class="odd:bg-base-150 rounded-2xl border-b border-light last:border-b-0"
                                    >
                                        <td
                                            class="px-6 py-4 tablet-md:min-w-[300px] whitespace-nowrap relative font-medium text-sm text-base-500 text-left align-middle"
                                        >
                                                <span
                                                    class="mr-3 inline-block absolute top-2/4 -translate-y-2/4"
                                                >
                                                     <span class="inline-flex items-center">
                                                    <input class="hidden simple-checkbox1" type="checkbox" :id="destination.slug" :value="destination.slug"
                                                           v-model="checkedDestination"/>
                                                    <label :for="destination.slug" class="rounded-md border bg-white border-base-20 w-5 h-5 cursor-pointer"></label>
                                                     </span>
                                                </span>
                                            <span
                                                class="align-middle pl-8 inline-block mr-3"
                                            >
                                                     <img v-if="destination.image" :src="destination.image" alt="Destination image" class="w-10 h-10 rounded-lg">

                                                        <PlaceholderSvg v-else class="w-10 h-10 rounded-lg"/>
                                                </span>

                                            <span
                                                class="align-middle inline-block overflow-hidden"
                                            >
                                                    <router-link class="line-clamp-1 hover:text-primary-100"
                                                    :to="{
                                                            name: 'update-destination',
                                                            params: {
                                                                slug: destination.slug,
                                                            },
                                                        }">
                                                        {{ destination.name }}
                                                    </router-link>
                                                </span>
                                        </td>

                                        <td class="px-6 py-4 text-sm">
                                                <span class="line-clamp-2">
                                                    <editorjs-render
                                                        v-if="
                                                            destination.description
                                                        "
                                                        :blocks="[
                                                            destination.description
                                                                .blocks[0],
                                                        ]"
                                                    />
                                                    <!-- {{ destination.description }} -->
                                                </span>
                                        </td>

                                        <td class="px-6 py-4 text-sm">
                                                <span
                                                    class="inline-block text-xs font-medium px-3 py-0.5 rounded-2xl capitalize"
                                                    :class="
                                                        destination.is_active ==
                                                        true
                                                            ? 'text-primary-100 bg-primary-10'
                                                            : 'bg-red-100 text-red-800'
                                                    "
                                                >
                                                    {{
                                                        destination.is_active ==
                                                        true
                                                            ? 'Active '
                                                            : 'Inactive '
                                                    }}
                                                </span>
                                        </td>

                                        <td
                                            class="px-6 py-4 text-sm text-center tablet-md:min-w-[200px]"
                                        >
                                            -
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="space-x-6">
                                                    <router-link
                                                        class="inline-block relative hoverElement text-base-50 hover:text-primary-100 cursor-pointer"
                                                        :to="{
                                                            name: 'update-destination',
                                                            params: {
                                                                slug: destination.slug,
                                                            },
                                                        }"
                                                    >
                                                        <EditSvg/>
                                                        <span
                                                            class="invisible absolute left-1/2 -translate-x-1/2 py-2 px-3 hoveringElement bg-base-50 text-white text-xs top-[calc(100%_+_20px)] rounded-lg transition-all duration-300"
                                                        >
                                                            <span
                                                                class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-50"
                                                            ></span>
                                                            Edit
                                                        </span>
                                                    </router-link>

                                                    <span
                                                        class="inline-block relative hoverElement text-base-50 hover:text-primary-100 cursor-pointer"

                                                        @click="toggleDeleteModal(destination.slug)"
                                                    >
                                                        <DeleteSvg/>
                                                        <span
                                                            class="invisible absolute left-1/2 -translate-x-1/2 py-2 px-3 hoveringElement bg-base-50 text-white text-xs top-[calc(100%_+_20px)] rounded-lg transition-all duration-300"
                                                        >
                                                            <span
                                                                class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-50"
                                                            ></span>
                                                            Delete
                                                        </span>
                                                    </span>
                                                </span>
                                        </td>
                                    </tr>
                                    <template
                                        v-if="
                                                destination.child_destinations &&
                                                destination.child_destinations
                                                    .length
                                            "
                                    >
                                        <tr
                                            class="odd:bg-base-150 rounded-2xl border-b border-light last:border-b-0"
                                            v-for="(
                                                    child, childIndex
                                                ) in destination.child_destinations"
                                            :key="childIndex"
                                        >
                                            <td
                                                class="px-6 py-4 whitespace-nowrap relative font-medium text-sm text-base-500 text-left align-middle"
                                            >
                                                    <span
                                                        class="mr-3 inline-block absolute top-2/4 -translate-y-2/4"
                                                    >
                                                        <input
                                                            class="hidden simple-checkbox"
                                                            type="checkbox"
                                                        />
                                                        <label
                                                            class="align-middle inline-block rounded-md border border-dark w-5 h-5 cursor-pointer"
                                                        ></label>
                                                    </span>
                                                <span class="align-middle pl-8 inline-block mr-3">
                                                         <img v-if="child.image" :src="child.image" alt="Destination image" class="w-10 h-10 rounded-lg">

                                                    <PlaceholderSvg v-else class="w-10 h-10 rounded-lg"/>

                                                   </span>

                                                <span
                                                    class="align-middle inline-block overflow-hidden"
                                                >
                                                        <span class="line-clamp-1">
                                                            — {{ child.name }}
                                                        </span>
                                                    </span>
                                            </td>

                                            <td
                                                class="px-6 py-4 text-sm hoverElement relative"
                                            >
                                                    <span class="line-clamp-2">
                                                        <editorjs-render
                                                            v-if="child.description"
                                                            :blocks="[
                                                                child.description
                                                                    .blocks[0],
                                                            ]"
                                                        />
                                                    </span>
                                            </td>

                                            <td
                                                class="px-6 py-4 text-sm hoverElement relative"
                                            >
                                                    <span
                                                        class="inline-block text-xs font-medium px-3 py-0.5 rounded-2xl capitalize"
                                                        :class="
                                                            child.is_active == true
                                                                ? 'text-primary-100 bg-primary-10'
                                                                : 'bg-red-100 text-red-800'
                                                        "
                                                    >
                                                        {{
                                                            child.is_active == true
                                                                ? 'Active '
                                                                : 'Inactive '
                                                        }}
                                                    </span>
                                            </td>

                                            <td
                                                class="px-6 py-4 text-sm text-center tablet-md:min-w-[200px]"
                                            >
                                                -
                                            </td>
                                            <td
                                                class="px-6 py-4 whitespace-nowrap"
                                            >
                                                    <span class="space-x-6">
                                                        <span
                                                            class="inline-block relative hoverElement text-base-50 hover:text-primary-100 cursor-pointer"
                                                        >
                                                            <router-link
                                                                :to="{
                                                                    name: 'update-destination',
                                                                    params: {
                                                                        slug: child.slug,
                                                                    },
                                                                }"
                                                            >
                                                                <EditSvg/>
                                                            </router-link>
                                                            <span
                                                                class="invisible absolute left-1/2 -translate-x-1/2 py-2 px-3 hoveringElement bg-base-50 text-white text-xs top-[calc(100%_+_20px)] rounded-lg transition-all duration-300"
                                                            >
                                                                <span
                                                                    class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-50"
                                                                ></span>
                                                                Edit
                                                            </span>
                                                        </span>

                                                        <span
                                                            class="inline-block relative hoverElement text-base-50 hover:text-primary-100 cursor-pointer"
                                                            @click="toggleDeleteModal(child.slug)"
                                                        >
                                                            <DeleteSvg/>
                                                            <span
                                                                class="invisible absolute left-1/2 -translate-x-1/2 py-2 px-3 hoveringElement bg-base-50 text-white text-xs top-[calc(100%_+_20px)] rounded-lg transition-all duration-300"
                                                            >
                                                                <span
                                                                    class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-50"
                                                                ></span>
                                                                Delete
                                                            </span>
                                                        </span>
                                                    </span>
                                            </td>
                                        </tr>
                                    </template>
                                </template>
                                </tbody>
                                <DeleteModal v-if="show_delete_modal" @confirmDelete="confirmDelete" @cancelDelete="cancelDelete"/>

                                <MultiDelete
                                    v-if="checkedDestination.length > 1"
                                    :imageIds="checkedDestination"
                                    @deleteClicked="toggleDeleteModal"
                                    @deleteCancelled="cancelDeleteSelected"
                                ></MultiDelete>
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
                </div>

            </section>
        </main>
    </Layout>
</template>
