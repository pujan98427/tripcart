<script setup lang="ts">
import { ref } from "vue";
import Header from "@/components/Header.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
import TableLoader from "@/components/TableLoader.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import ValidationError from "@/components/ValidationError.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import ToolTip from "@/components/ToolTip.vue";
import ChevronRightSvg from "@/svgs/ChevronRightSvg.vue";
import SlashDividerSvg from "@/svgs/SlashDividerSvg.vue";
import PreviewSvg from "@/svgs/PreviewSvg.vue";
import RadioHiddenToggle from "@/components/RadioHiddenToggle.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import SearchField from "@/components/SearchField.vue";
import EyeSvg from "@/svgs/EyeSvg.vue";
import CopySvg from "@/svgs/CopySvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import { useRouter } from "vue-router";
const router = useRouter();
const show_delete_modal = ref(false);

function addNewForm() {
    router.push({
        name: "form-create",
    });
}
// const confirmDelete = (): void => {
//     show_delete_modal.value = false;
// };
</script>

<template>
    <Header />
    <AsideMenu />
    <main class="pl-[298px] bg-white min-h-full overflow-hidden">
        <section class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto">
            <div class="flex items-center justify-between">
                <h2 class="text-3xl">All Forms</h2>

                <div class="flex items-center gap-4">
                    <SearchField
                        class="max-w-[280px]"
                        placeholder="Search Destination"
                    />
                    <Button
                    classes="py-[11px] gap-2 inline-flex  px-6  text-sm"
                    @click="addNewForm"
                    >
                        <span class="inline-flex">
                            <AddSvg />
                        </span>
                        Add New Form
                    </Button>
                </div>
            </div>
            <!-- <div class="mt-8" >
                <TableLoader />
            </div> -->
            <!-- <template> -->
            <!-- <EmptyCase
                    v-if="abc.length < 1"
                    :title="emptyMessage.title"
                >
                </EmptyCase> -->
            <div
                class="text-left bg-white mt-8 border border-base-20 rounded-lg small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden"
            >
                <table class="w-full rounded-lg">
                    <thead class="w-full">
                        <tr class="rounded-t-2xl bg-base-10">
                            <th
                                class="px-6 flex items-center gap-3 py-3 border-b border-base-20 text-base-70 text-left font-medium text-sm"
                            >
                                <span class="inline-flex items-center">
                                    <input
                                        class="hidden select-all-checkbox"
                                        type="checkbox"
                                        id="checkAllForm"
                                    />
                                    <label
                                        for="checkAllForm"
                                        class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                    ></label>
                                </span>
                                <span
                                    class="align-middle inline-flex items-center gap-1"
                                    >Title
                                </span>
                            </th>
                            <th
                                class="px-6 py-3 border-b max-w-[461px] text-left border-base-20 text-base-70 font-medium text-sm"
                            >
                                Status
                            </th>
                            <th
                                class="px-6 py-3 border-b max-w-[461px] text-left border-base-20 text-base-70 font-medium text-sm"
                            >
                                Date
                            </th>

                            <th
                                class="px-6 py-3 border-b max-w-[461px] text-center border-base-20 text-base-70 font-medium text-sm"
                            >
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="w-full">
                        <tr
                            class="odd:bg-base-150 rounded-2xl border-b border-base-20 last:border-b-0"
                            v-for="items in 10"
                        >
                            <td
                                class="px-6 py-4 w-[200px] md:w-[400px] relative font-medium text-sm text-base-100 text-left align-middle"
                            >
                                <span
                                    class="mr-3 inline-block absolute top-2/4 -translate-y-2/4"
                                >
                                    <span class="inline-flex items-center">
                                        <input
                                            class="hidden simple-checkbox"
                                            type="checkbox"
                                        />
                                        <label
                                            class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                        ></label>
                                    </span>
                                </span>
                                <div class="flex items-center pl-8">
                                    <span
                                        class="align-middle inline-block overflow-hidden flex-1"
                                    >
                                        <router-link
                                            class="line-clamp-2 hover:text-primary-100"
                                        >
                                            Customer Feedback Form
                                        </router-link>
                                    </span>
                                </div>
                            </td>

                            <td class="px-6 py-4">
                                <span
                                    class="inline-block text-xs font-medium px-3 py-0.5 rounded-2xl capitalize"
                                >
                                    <!-- :class="
                                                destination.is_active == true
                                                    ? 'text-primary-100 bg-primary-10'
                                                    : 'bg-red-100 text-red-800'
                                            " -->
                                    <!-- {{
                                                destination.is_active == true
                                                    ? "Active "
                                                    : "Inactive "
                                            }} -->
                                    Active
                                </span>
                            </td>

                            <td class="px-6 py-4 text-sm ">
                                16 Feb, 2024
                            </td>
                            <td class="px-6 py-4 ">
                                <span class="space-x-6">
                                    <a
                                        target="_blank"
                                        class="inline-block text-base-50 relative group hover:text-primary-100 cursor-pointer"
                                    >
                                        <EyeSvg />
                                        <span
                                            class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
                                        >
                                            <span
                                                class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                            ></span>
                                            Preview
                                        </span>
                                    </a>
                                    <span
                                        class="inline-block relative group text-base-50 hover:text-primary-100 cursor-pointer"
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
                    </tbody>
                    <!-- <transition
                            enter-active-class="transition ease-out duration-100"
                            enter-from-class="transform opacity-0 scale-95"
                            enter-to-class="transform opacity-100 scale-100"
                            leave-active-class="transition ease-in duration-75"
                            leave-from-class="transform opacity-100 scale-100"
                            leave-to-class="transform opacity-0 scale-95"
                        >
                            <DeleteModal
                                v-if="show_delete_modal"
                                @cancelDelete="cancelDelete"
                            />
                        </transition> -->
                </table>
            </div>
            <!-- </template> -->
        </section>
    </main>
</template>
