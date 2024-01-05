<script setup lang="ts">
import ButtonOutline from '@/components/ButtonOutline.vue';
import Header from '@/components/Header.vue';
import Pagination from '@/components/Pagination.vue';
import EmptyCase from '@/components/EmptyCase.vue';
import TableLoader from '@/components/TableLoader.vue';
import EditorjsRender from '@/editorjs/EditorjsRender.vue';
import Layout from '@/layouts/Layout.vue';
import AsideMenu from '@/layouts/aside/AsideMenu.vue';
import AddSvg from '@/svgs/AddSvg.vue';
import ArrowDownSvg from '@/svgs/ArrowDownSvg.vue';
import DeleteSvg from '@/svgs/DeleteSvg.vue';
import EditSvg from '@/svgs/EditSvg.vue';
import PlaceholderSvg from '@/svgs/PlaceholderSvg.vue';
import { createToaster } from '@/toast';
import { useDebounceFn } from '@vueuse/core';
import axios, { AxiosError, AxiosResponse } from 'axios';
import { onMounted, ref, watch } from 'vue';
import { useRouter } from 'vue-router';

const toast = createToaster();
const activities = ref<Array<any>>([]);
const router = useRouter();
const totalActivities = ref<Number>(0);
const loading = ref(true);
onMounted(() => {
    fetchActivities();
});

const fetchActivities = (): void => {
    axios
        .get('/api/v1/trip/activities', { params: filters.value })
        .then((response: AxiosResponse) => {
            activities.value = response.data;
            totalActivities.value = response.data.meta.total;
        })
        .catch((error: AxiosError) => {
            toast.error(error.response.data.message);
            console.log(error);
        })
        .finally(() => {
            loading.value = false;
        });
};

const deleteActivity = (slug: string): void => {
    axios
        .delete(`/api/v1/trip/activities/${slug}`)
        .then((response: AxiosResponse) => {
            toast.success('Deleted successfully');
            fetchActivities();
        })
        .catch((error: AxiosError) => {
            toast.error(error.response.data.message);
            console.log(error);
        });
};

function addActivity() {
    router.push({
        name: 'create-activity',
    });
}
const debounceFn = useDebounceFn(() => {
    fetchActivities();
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
</script>

<template>
    <Layout>
        <Header />
        <main class="">
            <AsideMenu />
            <section class="pl-[298px]">
                <div class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto">
                    <div class="flex items-center justify-between">
                        <h1 class="inline-flex items-center gap-2">
                            Activities
                            <span
                                class="inline-block text-xs font-medium px-3 py-0.5 text-primary-100 rounded-2xl capitalize bg-primary-10">
                                {{ totalActivities }}
                                {{
                                    totalActivities > 1
                                    ? 'Activities'
                                    : 'Activity'
                                }}
                            </span>
                        </h1>
                        <ButtonOutline classes="py-[11px] gap-2 inline-flex  px-6  text-sm" @click="addActivity">
                            <span class="inline-flex">
                                <AddSvg />
                            </span>
                            Add New Activity
                        </ButtonOutline>
                    </div>
                    <div class="mt-8" v-if="loading">
                        <TableLoader />
                    </div>
                    <template v-else>
                        <EmptyCase v-if="activities.data.length < 1" title="You don't have any Activity  yet">
                        </EmptyCase> 
                        <div class="text-left bg-white mt-8 border border-base-20 rounded-lg small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden"
                        v-else   >
                            <table class="w-full rounded-lg">
                                <thead class="w-full">
                                    <tr class="rounded-t-2xl bg-base-10">
                                        <th
                                            class="px-6 py-3 border-b border-base-20 text-base-70 text-left font-normal text-xs">
                                            <span class="mr-3 inline-block">
                                                <input class="hidden select-all-checkbox" type="checkbox" />
                                                <label for="selectSubmissionBulk"
                                                    class="align-middle inline-block rounded-md border border-dark w-5 h-5 cursor-pointer"></label>
                                            </span>
                                        </span>
                                    </th>
                                    <th
                                        class="px-6 py-3 border-b max-w-[461px] text-left border-base-20 text-base-70 font-normal text-xs"
                                    >
                                        Description
                                    </th>

                                    <th
                                        class="px-6 py-3 border-b max-w-[461px] text-left border-base-20 text-base-70 font-normal text-xs"
                                    >
                                        Status
                                    </th>

                                    <th
                                        class="px-6 py-3 border-b border-base-20 text-base-70 font-normal text-xs text-center"
                                    >
                                        Trip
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
                                    v-for="(activity, index) in activities.data"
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
                                                <img v-if="activity.image" :src="activity.image" alt="Activity image" class="w-10 h-10 rounded-lg">

                                                <PlaceholderSvg v-else class="w-10 h-10 rounded-lg" />
                                            </span>

                                            <span
                                                class="align-middle inline-block overflow-hidden"
                                            >
                                                <span class="line-clamp-1">
                                                    {{ activity.name }}
                                                </span>
                                            </span>
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b max-w-[461px] text-left border-base-20 text-base-70 font-normal text-xs">
                                            Description
                                        </th>

                                        <th
                                            class="px-6 py-3 border-b max-w-[461px] text-left border-base-20 text-base-70 font-normal text-xs">
                                            Status
                                        </th>

                                        <th
                                            class="px-6 py-3 border-b border-base-20 text-base-70 font-normal text-xs text-center">
                                            Trip
                                        </th>
                                        <th class="px-6 py-3 border-b border-base-20 text-base-70 font-normal text-xs">
                                            Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="w-full">
                                    <template v-for="(activity, index) in activities.data" :key="index">
                                        <tr class="odd:bg-base-150 rounded-2xl border-b border-light last:border-b-0">
                                            <td
                                                class="px-6 py-4 tablet-md:min-w-[300px] whitespace-nowrap relative font-medium text-sm text-base-500 text-left align-middle">
                                                <span class="mr-3 inline-block absolute top-2/4 -translate-y-2/4">
                                                    <input class="hidden simple-checkbox" type="checkbox" />
                                                    <label
                                                        class="align-middle inline-block rounded-md border border-dark w-5 h-5 cursor-pointer"></label>
                                                </span>
                                                <span class="align-middle pl-8 inline-block mr-3">
                                                    <PlaceholderSvg class="w-10 h-10 rounded-lg" />
                                                </span>

                                                <span class="align-middle inline-block overflow-hidden">
                                                    <span class="line-clamp-1">
                                                        {{ activity.name }}
                                                    </span>
                                                </span>
                                            </td>

                                            <td class="px-6 py-4 text-sm">
                                                <span class="line-clamp-2">
                                                    <editorjs-render v-if="activity.description" :blocks="[
                                                        activity.description
                                                            .blocks[0],
                                                    ]" />
                                                </span>
                                            </td>

                                            <td class="px-6 py-4 text-sm">
                                                <span
                                                    class="inline-block text-xs font-medium px-3 py-0.5 rounded-2xl capitalize"
                                                    :class="activity.is_active == true
                                                        ? 'text-primary-100 bg-primary-10'
                                                        : 'bg-red-100 text-red-800'
                                                        ">
                                                    {{
                                                        activity.is_active == true
                                                        ? 'Active '
                                                        : 'Inactive '
                                                    }}
                                                </span>
                                            </td>

                                            <td class="px-6 py-4 text-sm text-center tablet-md:min-w-[200px]">
                                                -
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="space-x-6">
                                                    <router-link
                                                        class="inline-block relative hoverElement text-base-50 hover:text-primary-100 cursor-pointer"
                                                        :to="{
                                                                    name: 'update-activity',
                                                                    params: {
                                                                        slug: activity.slug,
                                                                    },
                                                                }">
                                                        <EditSvg />
                                                        <span
                                                            class="invisible absolute left-1/2 -translate-x-1/2 py-2 px-3 hoveringElement bg-base-50 text-white text-xs top-[calc(100%_+_20px)] rounded-lg transition-all duration-300">
                                                            <span
                                                                class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-50"></span>
                                                            Edit
                                                        </span>
                                                    </router-link>

                                                    <span
                                                        class="inline-block relative hoverElement text-base-50 hover:text-primary-100 cursor-pointer"
                                                        @click="
                                                            deleteActivity(
                                                                activity.slug,
                                                            )
                                                            ">
                                                        <DeleteSvg />
                                                        <span
                                                            class="invisible absolute left-1/2 -translate-x-1/2 py-2 px-3 hoveringElement bg-base-50 text-white text-xs top-[calc(100%_+_20px)] rounded-lg transition-all duration-300">
                                                            <span
                                                                class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-50"></span>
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
                        <Pagination v-if="activities.meta &&
                            activities.meta.total > filters.perPage
                            " :meta="activities.meta" :class="'pb-0'" :links="activities.links"
                            @buttonClicked="paginationData"></Pagination>
                    </template>

                </div>
            </section>
        </main>
    </Layout>
</template>
