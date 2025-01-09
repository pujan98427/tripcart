<script setup lang="ts">
import { ref, onMounted } from "vue";
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import SearchField from "@/components/SearchField.vue";
import Button from "@/components/Button.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import EditSvg from "@/svgs/EditSvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import TableLoader from "@/components/TableLoader.vue";
import EmptyCase from "@/components/EmptyCase.vue";
import Pagination from "@/components/Pagination.vue";
import DeleteModal from "@/components/DeleteModal.vue";
import MultiDelete from "@/components/MultiDelete.vue";
import { useRouter } from "vue-router";

const loading = ref(false);
const show_delete_modal = ref(false);
const emptyMessage = ref({
    title: "You haven't created any custom payments yet.",
});
const router = useRouter();

function getCustomPayments() {
    loading.value = true;
    setTimeout(() => {
        loading.value = false;
    }, 2000);
}

function addCustomPayment() {
    router.push({
        name: "custom-payment-create",
    });
}

function toggleDeleteModal() {
    show_delete_modal.value = !show_delete_modal.value;
}

function confirmDelete() {
    show_delete_modal.value = false;
}

function cancelDelete() {
    show_delete_modal.value = false;
}

function cancelDeleteSelected() {
    show_delete_modal.value = false;
}

onMounted(() => {
    getCustomPayments();
});
</script>

<template>
    <Layout>
        <Header />
        <main>
            <AsideMenu />
            <section class="pl-[282px]">
                <div class="max-w-[1139px] p-8 bg-white mx-auto">
                    <div class="flex justify-between mb-6">
                        <div class="inline-flex items-center gap-3">
                            <h1 class="text-3xl">Custom Payments</h1>
                            <span
                                class="text-xs font-semibold text-white py-0.5 px-3 rounded-full bg-alert-green"
                                >120</span
                            >
                        </div>
                        <div class="flex gap-2">
                            <SearchField class="max-w-[280px] w-full h-full" />

                            <Button
                                classes="py-[11px] gap-2 inline-flex items-center px-6 text-sm"
                                @click="addCustomPayment"
                            >
                                <span class="inline-flex">
                                    <AddSvg />
                                </span>
                                Add New
                            </Button>
                        </div>
                    </div>
                    <transition name="slide-up" appear>
                        <div v-if="loading" class="-mt-6">
                            <TableLoader />
                        </div>
                        <div
                            v-else
                            class="text-left bg-white mt-8 border border-base-20 rounded-lg small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden"
                        >
                            <EmptyCase
                                v-if="false"
                                :title="emptyMessage.title"
                            />
                            <table v-else class="w-full rounded-lg">
                                <thead class="w-full">
                                    <tr class="rounded-t-2xl bg-base-10">
                                        <th
                                            class="px-6 py-3 flex items-center gap-3 border-b border-base-20 text-base-70 text-left font-medium text-sm"
                                        >
                                            <span
                                                class="inline-flex items-center"
                                            >
                                                <input
                                                    id="checkAllCustomPayments"
                                                    class="hidden select-all-checkbox"
                                                    type="checkbox"
                                                />
                                                <label
                                                    for="checkAllCustomPayments"
                                                    class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                ></label>
                                            </span>
                                            <span
                                                class="inline-flex items-center gap-1"
                                                >Title
                                            </span>
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b text-left border-base-20 text-base-70 font-medium text-sm"
                                        >
                                            Name
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b text-left border-base-20 text-base-70 font-medium text-sm"
                                        >
                                            Email
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b text-center border-base-20 text-base-70 font-medium text-sm"
                                        >
                                            Travelers
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b text-center border-base-20 text-base-70 font-medium text-sm"
                                        >
                                            Amount
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b text-left border-base-20 text-base-70 font-medium text-sm"
                                        >
                                            Type
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b text-center border-base-20 text-base-70 font-medium text-sm"
                                        >
                                            Status
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b text-center border-base-20 text-base-70 font-medium text-sm"
                                        >
                                            Action
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="w-full">
                                    <template v-for="index in 10" :key="index">
                                        <transition-group
                                            name="slide-up"
                                            appear
                                        >
                                            <tr
                                                class="rounded-2xl border-b border-base-20 last:border-b-0 even:bg-base-10"
                                            >
                                                <td
                                                    class="px-6 py-4 w-[200px] max-[1024px]:whitespace-nowrap tablet-md:w-[264px] relative font-medium text-sm text-base-100 text-left align-middle"
                                                >
                                                    <div
                                                        class="flex items-center gap-3"
                                                    >
                                                        <span
                                                            class="inline-flex items-center"
                                                        >
                                                            <input
                                                                class="hidden simple-checkbox"
                                                                type="checkbox"
                                                            />
                                                            <label
                                                                class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                            ></label>
                                                        </span>
                                                        <router-link
                                                            class="line-clamp-2 hover:text-primary-100"
                                                            :to="`#`"
                                                        >
                                                            Luxury Villa in Bali
                                                        </router-link>
                                                    </div>
                                                </td>
                                                <td
                                                    class="px-6 py-4 max-[1024px]:whitespace-nowrap tablet-md:w-[160px] text-sm text-base-70 text-left"
                                                >
                                                    <span class="line-clamp-2">
                                                        Walter Smith
                                                    </span>
                                                </td>
                                                <td
                                                    class="px-6 py-4 max-[1024px]:whitespace-nowrap tablet-md:w-[182px] text-sm text-base-70 text-left"
                                                >
                                                    <span class="line-clamp-2">
                                                        name@website.com
                                                    </span>
                                                </td>
                                                <td
                                                    class="px-6 py-4 whitespace-nowrap text-sm text-base-70 text-center"
                                                >
                                                    <span> 4 </span>
                                                </td>
                                                <td
                                                    class="px-6 py-4 whitespace-nowrap text-sm text-base-70 text-center"
                                                >
                                                    <span> $2000 </span>
                                                </td>
                                                <td
                                                    class="px-6 py-4 whitespace-nowrap text-sm text-base-70 text-left"
                                                >
                                                    <span> Custom </span>
                                                </td>
                                                <td
                                                    class="px-6 py-4 whitespace-nowrap"
                                                >
                                                    <span
                                                        v-if="true"
                                                        class="inline-block text-xs font-medium px-3 py-0.5 whitespace-nowrap rounded-2xl capitalize text-alert-green bg-green-100"
                                                        >Paid</span
                                                    >
                                                    <span
                                                        v-if="false"
                                                        class="inline-block text-xs font-medium px-3 py-0.5 whitespace-nowrap rounded-2xl capitalize text-alert-yellow bg-[#F790091A]"
                                                        >Pending</span
                                                    >
                                                </td>
                                                <td
                                                    class="px-6 py-4 whitespace-nowrap"
                                                >
                                                    <span class="space-x-4">
                                                        <router-link
                                                            class="inline-block relative group text-base-50 hover:text-primary-100 cursor-pointer"
                                                            :to="`#`"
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
                                                        <button
                                                            class="inline-block relative group text-alert-red hover:text-alert-red/90 cursor-pointer"
                                                            @click="
                                                                toggleDeleteModal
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
                                                        </button>
                                                    </span>
                                                </td>
                                            </tr>
                                        </transition-group>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </transition>
                    <!-- <Pagination
                        v-if="true"
                        :class="'pb-0'"
                    ></Pagination> -->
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
                            v-if="false"
                            @deleteClicked="toggleDeleteModal"
                            @deleteCancelled="cancelDeleteSelected"
                        ></MultiDelete>
                    </transition>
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
