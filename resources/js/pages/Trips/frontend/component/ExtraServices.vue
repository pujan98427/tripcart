<script setup>
import Button from '@/components/Button.vue';
import Modal from '@/components/Modal.vue';
import ArrowDownSvg from '@/svgs/ArrowDownSvg.vue';
import ChevronDownSvg from '@/svgs/ChevronDownSvg.vue';
import DeleteSvg from '@/svgs/DeleteSvg.vue';
import EditSvg from '@/svgs/EditSvg.vue';
import axios from 'axios';
import { onMounted, ref } from 'vue';
import vSelect from 'vue-select';
import 'vue-select/dist/vue-select.css';

const newXtraModal = ref(false);
const extraService = ref([]);
const chooseXtraServices = ref([
    {
        label: 'Service Name 1',
    },
    {
        label: 'Service Name 2',
    },
    {
        label: 'Service Name 3',
    },
]);

onMounted(() => {
    fetchExtraServices();
});

const fetchExtraServices = () => {
    axios
        .get('/api/v1/extra-services')
        .then((response) => {
            log(response);
            // console.log("Extra Services Fetched Successfully");
        })
        .catch((error) => {
            console.log('Error in fetching extra services');
        });
};

function toggleXtraServicesModal() {
    newXtraModal.value = !newXtraModal.value;
}
function closeModal() {
    document.body.classList.remove('overflow-hidden');
    newXtraModal.value = false;
}
</script>
<template>
    <div class=" ">
        <h2 class="text-xl text-base-90 mb-4">Extra Services</h2>
        <div class="border-b border-base-20 mb-6"></div>

        <v-select
            class="w-full max-w-[448px]"
            :options="chooseXtraServices"
            clearable
            select-on-tab
            placeholder="Choose Services"
        >
            <template #list-footer>
                <div
                    class="text-right pt-2.5 pb-4 px-2 border-t border-base-20 bg-white sticky bottom-0 left-0 w-full"
                >
                    <button
                        type="button"
                        class="text-primary-100 font-normal text-sm hover:text-primary-100 underline-offset-4 hover:underline-offset-[6px] underline"
                        @click="toggleXtraServicesModal"
                    >
                        Add New Services
                    </button>
                </div>
            </template>
        </v-select>
        <div
            class="text-left mt-8 border border-base-20 rounded-lg small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden"
        >
            <table class="w-full rounded-lg">
                <thead class="w-full">
                    <tr class="rounded-t-2xl bg-base-10">
                        <th
                            class="px-6 py-3 border-b border-base-20 text-left text-base-70 font-medium text-xs"
                        >
                            <span
                                class="align-middle inline-flex items-center gap-1 cursor-pointer"
                                >Name
                                <span
                                    class="inline-block transition-all rotate-0"
                                >
                                    <ArrowDownSvg />
                                </span>
                            </span>
                        </th>

                        <th
                            class="px-6 py-3 border-b border-base-20 w-24 text-base-70 font-medium text-xs text-right"
                        >
                            Action
                        </th>
                    </tr>
                </thead>
                <tbody class="w-full">
                    <tr class="border-b border-light last:border-b-0">
                        <td
                            class="px-6 py-4 font-medium text-sm text-base-500 text-left align-middle xl:w-[50%]"
                        >
                            <p>
                                Airport Pickup
                                <span
                                    class="ml-4 inline-block text-base-50 group-hover:text-primary-100"
                                >
                                    <ChevronDownSvg />
                                </span>
                            </p>
                            <p class="mt-3 space-y-3 ml-3">
                                <span class="block text-base-70"
                                    >Airport Pickup in Taxi ― $50.00</span
                                >
                                <span class="block text-base-70"
                                    >Airport Pickup in Private Car ―
                                    $100.00</span
                                >
                            </p>
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap text-right">
                            <span class="space-x-6">
                                <router-link
                                    to="#"
                                    class="inline-block relative hoverElement text-base-50 hover:text-primary-100 cursor-pointer"
                                >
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
                </tbody>
            </table>
        </div>
        <div class="border-t border-base-20 my-6"></div>
        <Button classes="py-[7px] px-6">Save</Button>

        <Modal
            v-if="newXtraModal"
            title="Add New Extra Services"
            max-width="max-w-[1139px]"
            @close-modal="closeModal"
        >
            <p class="text-base-70 mt-1 text-sm">
                Add one or more of this extra service. Traveller will be able to
                selecct one of the option.
            </p>
            <div class="border-t border-base-20 my-6"></div>
            <input
                type="text"
                class="text-4xl openInput text-base-100 font-medium p-1 w-full"
                placeholder="Untitled"
                autofocus
            />
            <div class="border-t border-base-20 mb-6 mt-3"></div>
            <div
                class="text-left bg-white mt-8 border border-base-20 rounded-lg small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden"
            >
                <table class="w-full rounded-lg">
                    <thead class="w-full">
                        <tr class="rounded-t-2xl bg-base-10">
                            <th
                                class="px-6 py-3 border-b border-base-20 text-base-70 text-left font-medium text-xs"
                            >
                                <span
                                    class="align-middle inline-flex items-center gap-1"
                                    >Title
                                    <span class="inline-block">
                                        <ArrowDownSvg />
                                    </span>
                                </span>
                            </th>
                            <th
                                class="px-6 py-3 border-b max-w-[461px] text-left border-base-20 text-base-70 font-medium text-xs"
                            >
                                Price
                            </th>

                            <th
                                class="px-6 py-3 border-b max-w-[461px] text-left border-gray-200 text-base-70 font-medium text-xs"
                            >
                                Description
                            </th>

                            <th
                                class="px-6 py-3 border-b border-gray-200 text-base-70 font-medium text-xs"
                            >
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="w-full">
                        <tr
                            class="odd:bg-base-150 rounded-2xl border-b border-light last:border-b-0"
                        >
                            <td
                                class="px-6 py-4 tablet-md:min-w-[300px] whitespace-nowrap relative font-medium text-sm text-base-500 text-left align-middle"
                            >
                                <input
                                    type="text"
                                    class="XtraTitle openInput text-sm font-medium"
                                    placeholder="Title here"
                                />
                            </td>

                            <td class="px-6 py-4 text-sm">
                                <input
                                    type="text"
                                    class="openInput text-sm font-medium"
                                    placeholder="Cost here"
                                />
                            </td>

                            <td class="px-6 py-4 text-sm">
                                <input
                                    type="text"
                                    class="openInput text-sm font-medium"
                                    placeholder="Description here"
                                />
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="inline-block relative hoverElement text-base-50 hover:text-primary-100 cursor-pointer"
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
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </Modal>
    </div>
</template>
