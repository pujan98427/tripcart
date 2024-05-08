<script lang="ts" setup>
import ArrowDownSvg from "@/svgs/ArrowDownSvg.vue";
import layout from "@/layouts/Layout.vue";
import Heading from "@/components/Header.vue";
import asideMenu from "@/layouts/aside/AsideMenu.vue";
import EditSvg from "@/svgs/EditSvg.vue";
import CopySvg from "@/svgs/CopySvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import SearchField from "@/components/SearchField.vue";
import PrimaryButtonOutline from "@/components/ButtonOutlinePrimary.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import { ref } from "vue";
import EyeSvg from "@/svgs/EyeSvg.vue";
import Pagination from "@/components/Pagination.vue";
const loading = ref(true);
const paginationDummyLinks = ref([1, 2]);
</script>
<template>
    <layout>
        <Heading />
        <main>
            <aside-menu />
            <section class="pl-[298px]">
                <div class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto">
                    <div class="flex items-center justify-between">
                        <h2
                            class="inline-flex text-2xl text-base-90 items-center gap-2"
                        >
                            All Posts
                        </h2>

                        <div class="flex justify-center items-center gap-3">
                            <SearchField class="max-w-[320px]" />

                            <router-link
                                :to="{ name: 'post-create' }"
                                class="group relative overflow-hidden rounded border font-medium transition-all text-white border-primary-100 bg-primary-100 hover:bg-white hover:text-primary-100 hover:border-primary-100 py-[11px] gap-2 inline-flex px-6 text-sm"
                            >
                                <span class="inline-flex">
                                    <AddSvg />
                                </span>
                                Add New Post
                            </router-link>
                        </div>
                    </div>
                    <div class="border-b border-base-30 my-6"></div>
                    <div
                        class="text-left bg-white border border-base-20 rounded-lg small-v-scroll max-[1366px]:overflow-x-auto max-[1366px]:overflow-y-hidden"
                    >
                        <table class="w-full rounded-lg">
                            <thead class="w-full">
                                <tr class="rounded-t-2xl bg-base-10">
                                    <th
                                        class="px-6 flex items-center gap-3 py-3 border-b border-base-20 text-base-70 text-left font-medium text-xs"
                                    >
                                        <span class="inline-flex items-center">
                                            <input
                                                class="hidden select-all-checkbox"
                                                type="checkbox"
                                                id="checkAllEmailslog"
                                            />
                                            <label
                                                for="checkAllEmailslog"
                                                class="rounded-md border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                            ></label>
                                        </span>

                                        <span
                                            class="inline-flex items-center gap-1"
                                            >Title
                                            <span
                                                class="inline-block transition-all"
                                            >
                                                <ArrowDownSvg />
                                            </span>
                                        </span>
                                    </th>
                                    <th
                                        class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-xs "
                                    >
                                        Status
                                    </th>
                                    <th
                                        class="px-6 py-3 border-b max-w-[461px] text-left border-base-20 text-base-70 font-medium text-xs"
                                    >
                                        Date Added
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
                                    v-for="(image, index) in 5"
                                    :key="index"
                                >
                                    <tr
                                        class="odd:bg-base-150 rounded-2xl border-b border-light last:border-b-0"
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
                                                        id="email-log"
                                                    />
                                                    <label
                                                        for="email-log"
                                                        class="rounded-md border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                    ></label>
                                                </span>
                                            </span>

                                            <span
                                                class=" inline-block overflow-hidden pl-8"
                                            >
                                                <router-link
                                                    :to="{
                                                        name: 'page-create',
                                                    }"
                                                    class="line-clamp-1 hover:text-primary-100 cursor-pointer"
                                                >
                                                    Empowering Sustainable
                                                    Tourism for a Greener Future
                                                </router-link>
                                            </span>
                                        </td>

                                        <td class="px-6 py-4 text-sm">
                                            <span
                                                class="inline-block text-xs font-medium px-3 py-0.5 rounded-2xl capitalize text-alert-green bg-[#E6F5EE]"
                                                >Published</span
                                            >
                                        </td>
                                        <td
                                            class="px-6 py-4  text-sm"
                                        >
                                            <span class="whitespace-nowrap">
                                                16 Feb, 2024
                                            </span>
                                        </td>

                                        <td
                                            class="px-6 py-4 text-center whitespace-nowrap"
                                        >
                                            <span class="space-x-4">
                                                <router-link
                                                    :to="{
                                                        name: 'page-create',
                                                    }"
                                                    class="inline-block text-base-50 relative group hover:text-primary-100 cursor-pointer"
                                                >
                                                    <EyeSvg />
                                                    <span
                                                        class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
                                                    >
                                                        <span
                                                            class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                        ></span>
                                                        Edit
                                                    </span>
                                                </router-link>
                                                <router-link
                                                    :to="{
                                                        name: 'page-create',
                                                    }"
                                                    class="inline-block text-base-50 relative group hover:text-primary-100 cursor-pointer"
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
                                                    class="inline-block text-base-50 relative group hover:text-primary-100 cursor-pointer"
                                                >
                                                    <a
                                                        :href="image.path"
                                                        download="image.jpg"
                                                    >
                                                        <CopySvg />
                                                        <span
                                                            class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
                                                        >
                                                            <span
                                                                class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                            ></span>
                                                            Duplicate
                                                        </span>
                                                    </a>
                                                </span>

                                                <span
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
                        </table>
                    </div>
                    <div class="mt-8">
                            <Pagination v-if="paginationDummyLinks[0] < paginationDummyLinks[1]
                                " :meta="paginationDummyLinks[0]" :links="paginationDummyLinks[1]" />
                        </div>


                </div>
            </section>
        </main>
    </layout>
</template>
<style lang="scss" scoped></style>
