<script setup lang="ts">
import { onMounted, ref } from "vue";
import axios, { AxiosError, AxiosResponse } from "axios";
import { createToaster } from "@/toast";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Layout from "@/layouts/Layout.vue";
import Header from "@/components/Header.vue";
import EditSvg from "@/svgs/EditSvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import PlaceholderSvg from "@/svgs/PlaceholderSvg.vue";

const toast = createToaster();
const activities = ref<Array<any>>([]);

onMounted(() => {
    fetchActivities();
});

const fetchActivities = (): void => {
    axios
        .get("/api/v1/trip/activities")
        .then((response: AxiosResponse) => {
            activities.value = response.data.data.activities;
        })
        .catch((error: AxiosError) => {
            toast.error(error.response.data.message);
            console.log(error);
        });
};

const deleteActivity = (slug: string): void => {
    axios
        .delete(`/api/v1/trip/activities/${slug}`)
        .then((response: AxiosResponse) => {
            toast.success("Activity deleted successfully");
            fetchActivities();
        })
        .catch((error: AxiosError) => {
            toast.error(error.response.data.message);
            console.log(error);
        });
};

</script>

<template>
    <Layout>
        <Header />
        <main class="flex h-full relative">
            <AsideMenu />
            <section class="pl-8 flex-1 h-full relative p-8 overflow-hidden">
                <div class="max-w-[1200px] ml-auto mr-auto">
                    <div>
                        <h1>Activities</h1>
                        <div class="py-8">
                            <router-link
                                :to="{ name: 'create-activity' }"
                            >
                                Add Activity
                            </router-link>

<!--                            <table class="w-full rounded text-sm text-left text-gray-500 border border-dark">-->
<!--                                <thead class="w-full">-->
<!--                                <tr class="text-xs text-gray-700 uppercase bg-gray-50">-->
<!--                                    <th class="px-6 py-3 text-sm text-center border-b border-gray-200 font-medium">Name</th>-->
<!--                                    <th class="px-6 py-3 text-sm text-center border-b border-gray-200 font-medium">Edit</th>-->
<!--                                    <th class="px-6 py-3 text-sm text-center border-b border-gray-200 font-medium">delete</th>-->
<!--                                </tr>-->
<!--                                </thead>-->
<!--                                <tbody class="w-full">-->
<!--                                <tr v-for="(activity, index) in activities" :key="index" class="odd:bg-base-150 border-b border-gray-200 odd:rounded-lg last:border-b-0">-->
<!--                                    <td class="px-6 py-3 text-center">{{ activity.name }}</td>-->
<!--                                    <td class="px-6 py-3 text-center">-->
<!--                                        <router-link-->
<!--                                            :to="{ name: 'update-activity', params:{ slug: activity.slug} }"-->
<!--                                        >-->
<!--                                            Edit-->
<!--                                        </router-link>-->
<!--                                    </td>-->
<!--                                    <td class="px-6 py-3 text-center">-->
<!--                                        <button @click="deleteActivity(activity.slug)">Delete</button>-->
<!--                                    </td>-->
<!--                                </tr>-->
<!--                                </tbody>-->
<!--                            </table>-->


                            <div
                                class="text-left bg-white mt-8 rounded-lg small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden"
                            >

                                <table class="w-full rounded-lg">
                                    <thead class="w-full">
                                    <tr class="rounded-t-2xl bg-gray-25">
                                        <th
                                            class="px-6 py-3 border-b rounded-t-2xl  border-gray-200 text-base-70  text-left font-normal text-xs"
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
                                            >Activities</span
                                            >
                                        </th>
                                        <th
                                            class="px-6 py-3 rounded-t-2xl border-b max-w-[461px] text-left border-gray-200 text-base-70 font-normal text-xs "
                                        >
                                            Description
                                        </th>

                                        <th
                                            class="px-6 py-3 rounded-t-2xl border-b max-w-[461px] text-left border-gray-200 text-base-70 font-normal text-xs "
                                        >
                                            Status
                                        </th>

                                        <th
                                            class="px-6 py-3 border-b rounded-t-2xl border-gray-200 text-base-70 font-normal text-xs text-center"

                                        >
                                            Trip
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b rounded-t-2xl border-gray-200 text-base-70 font-normal text-xs"
                                        >
                                            Actions
                                        </th>
                                    </tr>
                                    </thead>
                                    <tbody class="w-full">
                                    <template v-for="(activity, index) in activities" :key="index">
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
                                                    <PlaceholderSvg  class="w-10 h-10 rounded-lg" />

                                                </span>

                                                <span
                                                    class="align-middle inline-block overflow-hidden"
                                                >
                                                    <span class="line-clamp-1">
                                                        {{ activity.name }}
                                                    </span>
                                                </span>
                                            </td>

                                            <td
                                                class="px-6 py-4 text-sm   "
                                            >
                                                <span class="line-clamp-2"
                                                >
                                                    {{activity.description}}
                                                </span>

                                            </td>

                                            <td
                                                class="px-6 py-4 text-sm   "

                                            >
                                                <span class="line-clamp-2"
                                                >
                                                    {{activity.is_active == true ? 'Active' : 'Inactive'}}
                                                </span>

                                            </td>

                                            <td class="px-6 py-4 text-sm text-center  tablet-md:min-w-[200px]">
                                                -
                                            </td>
                                            <td
                                                class="px-6 py-4 whitespace-nowrap"
                                            >
                                                <span class="space-x-6">
                                                        <router-link class="inline-block relative hoverElement text-base-50 hover:text-primary-100 cursor-pointer"
                                                                     :to="{ name: 'update-activity', params:{ slug: activity.slug} }">
                                                        <EditSvg />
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
                                                        @click="deleteActivity(activity.slug)"
                                                    >
                                                        <DeleteSvg />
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
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>

