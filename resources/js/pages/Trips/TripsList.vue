<script setup lang="ts">
import ButtonOutline from '@/components/ButtonOutline.vue';
import EmptyCase from '@/components/EmptyCase.vue';
import Header from '@/components/Header.vue';
import Pagination from '@/components/Pagination.vue';
import TableLoader from '@/components/TableLoader.vue';
import EditorjsRender from '@/editorjs/EditorjsRender.vue';
import Layout from '@/layouts/Layout.vue';
import AsideMenu from '@/layouts/aside/AsideMenu.vue';
import AddSvg from '@/svgs/AddSvg.vue';
import DeleteSvg from '@/svgs/DeleteSvg.vue';
import EditSvg from '@/svgs/EditSvg.vue';
import PlaceholderSvg from '@/svgs/PlaceholderSvg.vue';
import {createToaster} from '@/toast';
import {useDebounceFn} from '@vueuse/core';
import axios, {AxiosError, AxiosResponse} from 'axios';
import {onMounted, ref, watch} from 'vue';
import {useRouter} from 'vue-router';

const toast = createToaster();
const trips = ref<Array<any>>([]);
const router = useRouter();
const loading = ref(true);
onMounted(() => {
    fetchTripList();
});

const fetchTripList = (): void => {
    axios
        .get('/api/v1/trips', {params: filters.value})
        .then((response: AxiosResponse) => {
            trips.value = response.data;
            loading.value = false;
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            toast.error(error.response.data.message);
        });
};

function addNewTrips() {
    router.push({
        name: 'trips-create',
    });
}

const debounceFn = useDebounceFn(() => {
    fetchTripList();
}, 500);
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

const deleteTrip = (tripSlug): void => {
    axios.post(`/api/v1/trips/${tripSlug}/force-delete`)
        .then((response: AxiosResponse) => {
            fetchTripList();
            toast.success("Deleted Successfully !");
        })
        .catch((error: AxiosError) => {
            toast.error(error.response.data.message);
        })
}
</script>

<!-- <template>
    <Layout>
        <Header/>
        <main class="flex h-full relative">
            <AsideMenu/>
            <section class="pl-8 flex-1 h-full relative p-8 overflow-hidden">
                <div class="max-w-[1200px] ml-auto mr-auto">
                    <div>
                        <h1>Destinations</h1>
                        <div class="py-8">

                            <table class="w-full rounded text-sm text-left text-gray-500 border border-dark">
                                <thead class="w-full">
                                <tr class="text-xs text-gray-700 uppercase bg-gray-50">
                                    <th class="px-6 py-3 text-sm text-center border-b border-base-20 font-medium">Name
                                    </th>
                                    <th class="px-6 py-3 text-sm text-center border-b border-base-20 font-medium">Edit
                                    </th>
                                    <th class="px-6 py-3 text-sm text-center border-b border-base-20 font-medium">Delete
                                    </th>
                                </tr>
                                </thead>
                                <tbody class="w-full">
                                <template v-for="(trip, index) in trips" :key="index">
                                    <tr class="odd:bg-base-150 border-b border-base-20 odd:rounded-lg last:border-b-0">
                                        <td class="px-6 py-3 text-center">{{ trip.name }}</td>
                                        <td class="px-6 py-3 text-center">
                                            <router-link :to="{name: 'trips-edit', params: {slug: trip.slug}}">Edit</router-link>
                                        </td>
                                        <td class="px-6 py-3 text-center">
                                            <button>Delete</button>
                                        </td>
                                    </tr>

                                </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template> -->
<template>
    <Layout>
        <Header/>
        <main class="">
            <AsideMenu/>
            <section class="pl-[298px]">
                <div class="max-w-[1200px] p-8 bg-white ml-auto 2xl:mx-auto">
                    <div class="mt-8" v-if="loading">
                        <TableLoader/>
                    </div>
                    <div v-else>
                        <div class="flex items-center justify-between">
                            <h1 class="inline-flex items-center gap-2">
                                All Trips
                            </h1>
                            <ButtonOutline
                                classes="py-[11px] gap-2 inline-flex  px-6  text-sm"
                                @click="addNewTrips"
                            >
                                <span class="inline-flex">
                                    <AddSvg/>
                                </span>
                                Add New Trips
                            </ButtonOutline>
                        </div>
                        <EmptyCase
                            v-if="trips.data.length < 1"
                            title="Your trip list is empty at the moment."
                        >
                        </EmptyCase>
                        <div
                            class="text-left bg-white mt-8 border border-base-20 rounded-lg small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden"
                            v-else
                        >
                            <table class="w-full rounded-lg">
                                <thead class="w-full">
                                <tr class="rounded-t-2xl bg-base-10">
                                    <th
                                        class="px-6 py-3 border-b border-base-20 text-base-70 text-left font-normal text-xs"
                                    >
                                            <span class="mr-3 inline-block">
                                                <input
                                                    class="hidden select-all-checkbox"
                                                    type="checkbox"
                                                />
                                                <label
                                                    for="selectSubmissionBulk"
                                                    class="align-middle inline-block rounded-md border border-dark w-5 h-5 cursor-pointer"
                                                ></label>
                                            </span>

                                        <span class="align-middle"
                                        >Trips</span
                                        >
                                    </th>
                                    <th
                                        class="px-6 py-3 border-b max-w-[461px] text-left border-base-20 text-base-70 font-normal text-xs"
                                    >
                                        Description
                                    </th>
                                    <th
                                        class="px-6 py-3 border-b border-base-20 text-base-70 font-normal text-xs"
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
                                        class="odd:bg-base-150 rounded-2xl border-b border-light last:border-b-0"
                                    >
                                        <td
                                            class="px-6 py-4 tablet-md:min-w-[300px] whitespace-nowrap relative font-medium text-sm text-base-500 text-left align-middle"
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
                                            <span
                                                class="align-middle pl-8 inline-block mr-3"
                                            >
                                                    <PlaceholderSvg
                                                        class="w-10 h-10 rounded-lg"
                                                    />
                                                </span>

                                            <span
                                                class="align-middle inline-block overflow-hidden"
                                            >
                                                    <span class="line-clamp-1">
                                                        {{ trip.name }}
                                                    </span>
                                                </span>
                                        </td>

                                        <td class="px-6 py-4 text-sm">
                                                <span class="line-clamp-2">
                                                    <editorjs-render
                                                        v-if="trip.description"
                                                        :blocks="[
                                                            trip.description
                                                                .blocks[0],
                                                        ]"
                                                    />
                                                </span>
                                        </td>
                                        <td
                                            class="px-6 py-4 whitespace-nowrap"
                                        >
                                                <span class="space-x-6">
                                                    <router-link
                                                        class="inline-block relative hoverElement text-base-50 hover:text-primary-100 cursor-pointer"
                                                        :to="{
                                                            name: 'trips-edit',
                                                            params: {
                                                                slug: trip.slug,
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
                                                        @click="deleteTrip(trip.slug)"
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
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>
