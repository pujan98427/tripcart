<script setup lang="ts">
import Button from '@/components/Button.vue';
import ButtonOutline from '@/components/ButtonOutline.vue';
import Modal from '@/components/Modal.vue';
import AddSvg from '@/svgs/AddSvg.vue';
import { useTripStore } from '@/store/useTripStore.js';
import ArrowDownSvg from '@/svgs/ArrowDownSvg.vue';
import ChevronDownSvg from '@/svgs/ChevronDownSvg.vue';
import DeleteSvg from '@/svgs/DeleteSvg.vue';
import EditSvg from '@/svgs/EditSvg.vue';
import { createToaster } from '@/toast';
import axios, { AxiosResponse } from 'axios';
import { debounce } from 'lodash';
import { onMounted, ref, watch } from 'vue';
import { useRoute, useRouter } from "vue-router";
import vSelect from 'vue-select';
import 'vue-select/dist/vue-select.css';
import { storeToRefs } from "pinia";

const router = useRouter();
const route = useRoute();
const routeSlug = ref(null);
const showEditModal = ref(false);
const showData = ref(false);
const singleExtraService = ref([]);
const useTrip = useTripStore();
const {extraService, extraServiceWithItems, selectExtraServices} = storeToRefs(useTrip);
const toast = createToaster();
const newXtraModal = ref(false);
const formData = ref<extraServiceItemInterface>([]);

watch(
    () => selectExtraServices.value,
    debounce(() => {
        fetchExtraServiceWithItems(
            selectExtraServices.value.map((data) => data.slug),
        );
    }, 600),
);

interface ExtraServiceInterface {
    title: string;
}

const formExtraServiceTitle = ref<ExtraServiceInterface>({
    title: '',
});

interface extraServiceItemInterface {
    title?: string;
    price?: number;
    description?: string;
}

const addExtraService = (): void => {
    formData.value.push({
        title: '',
        price: '',
        description: '',
    });
};

onMounted(() => {
    fetchExtraService();
    routeSlug.value = route.params.slug;
    if(typeof routeSlug.value != 'undefined'){
        fetchTripExtraService();
    }
    if(selectExtraServices.value){
        fetchExtraServiceWithItems(
            selectExtraServices.value.map((data) => data.slug),
        );
    }
});

const emits = defineEmits<{
    (event: 'saved', menu: string): void;
}>();

const fetchTripExtraService = () => {
    axios
        .get(`/api/v1/trip-extra-service/${routeSlug.value}`)
        .then((response) => {
            selectExtraServices.value = response.data.data.extraServices.map(
                (data) => ({ label: data.title, slug: data.slug }),
            );
        })
        .catch((error) => {
            console.log('Error in fetching extra services');
        });
}

const fetchExtraService = () => {
    axios
        .get('/api/v1/extra-services-parent')
        .then((response) => {
            extraService.value = response.data.data.extraServices.map(
                (data) => ({ label: data.title, slug: data.slug }),
            );
        })
        .catch((error) => {
            console.log('Error in fetching extra services');
        });
};
const fetchSingleExtraService = (slug) => {
    axios
        .get(`/api/v1/single-extra-service/${slug}`)
        .then((response) => {
            singleExtraService.value = response.data;
            console.log('Fetched Successfully');
        })
        .catch((error) => {
            console.log('Error in fetching single extra service');
        });
};
const fetchExtraServiceWithItems = (value) => {
    axios
        .get(`/api/v1/extra-services-with-items/${value}`)
        .then((response) => {
            extraServiceWithItems.value = response.data.data;
            if(extraServiceWithItems.value.extraServices.length > 0){
                showData.value = true;
            }else{
                showData.value =false;
            }
        })
        .catch((error) => {
            console.log('Error in fetching extra services');
            showData.value =false;
        });
};

const createExtraService = () => {
    axios
        .post('/api/v1/extra-services', {
            title: formExtraServiceTitle.value.title,
            serviceItems: formData.value,
        })
        .then((response: AxiosResponse) => {
            newXtraModal.value = false;
            fetchExtraService();
            fetchExtraServiceWithItems(selectExtraServices.value);
            toast.success('Created Successfully');
        })
        .catch((error) => {
            newXtraModal.value = false;
            toast.error('Error while creating extra service');
        });
};

function toggleXtraServicesModal() {
    addExtraService();
    newXtraModal.value = !newXtraModal.value;
}

function editModal(slug) {
    showEditModal.value = true;
    fetchSingleExtraService(slug);
}

function closeModal() {
    document.body.classList.remove('overflow-hidden');
    formData.value =[];
    newXtraModal.value = false;
    showEditModal.value = false;
}

const deleteServiceItem = (index) => {
    formData.value.splice(index, 1);
};

const deleteEditServiceItem = (index) => {
    extraService.value.extra_service_items.splice(index, 1);
};

const deleteExtraService = (index) => {
    selectExtraServices.value.splice(index,1)
    extraServiceWithItems.value.extraServices.splice(index, 1);
};

const addEditExtraService = (): void => {
    singleExtraService.value.extra_service_items.push({
        title: '',
        price: '',
        description: '',
    });
};

const createTripExtraService = () => {
    if(typeof routeSlug.value == 'undefined'){
        if (!useTrip.isTripSaved) {
            toast.warning('Please, save trip first');
            return;
        }
    }

    axios
        .post(
            `/api/v1/trip-extra-service/${
                useTrip.getOldSlug
            }/${selectExtraServices.value.map((data) => data.slug)}`,
        )
        .then((response) => {
            toast.success('Created Successfully');
            emits('saved', 'TripInfoSetting');
        })
        .catch((error) => {
            toast.success('Failed to create');
        });
};

const updateExtraService = () => {
    axios
        .put(`/api/v1/extra-services/${singleExtraService.value.slug}`, {
            title: singleExtraService.value.title,
            serviceItems: singleExtraService.value.extra_service_items,
        })
        .then((response: AxiosResponse) => {
            showEditModal.value = false;
            fetchExtraServiceWithItems(selectExtraServices.value);
            toast.success('Updated Successfully');
        })
        .catch((error) => {
            console.log('error' + error);
            toast.error('Error while creating extra service');
        });
}
</script>
<template>
    <div class=" ">
        <h2 class="text-xl text-base-90 mb-4">Extra Services</h2>
        <div class="border-b border-base-20 mb-6"></div>

        <form @submit.prevent="createTripExtraService">
            <v-select
                class="w-full max-w-[448px]"
                :options="extraService"
                clearable
                select-on-tab
                placeholder="Choose Services"
                multiple
                v-model="selectExtraServices"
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
                                    >Title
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
                    <tbody class="w-full" v-if="showData">
                        <tr
                            class="border-b border-light last:border-b-0"
                            v-for="(
                                service, index
                            ) in extraServiceWithItems.extraServices"
                            :key="index"
                        >
                            <td
                                class="px-6 py-4 font-medium text-sm text-base-500 text-left align-middle xl:w-[50%]"
                            >
                                <p>
                                    {{ service.title }}
                                    <span
                                        class="ml-4 inline-block text-base-50 group-hover:text-primary-100"
                                    >
                                        <ChevronDownSvg />
                                    </span>
                                </p>
                                <p class="mt-3 space-y-3 ml-3">
                                    <span
                                        class="block text-base-70"
                                        v-for="(
                                            item, index
                                        ) in service.extra_service_items"
                                        >{{ item.title }}       ―   ${{ item.price }}</span
                                    >
                                </p>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <span class="space-x-6">
                                    <span class="inline-block relative hoverElement text-base-50 hover:text-primary-100 cursor-pointer"
                                      @click="editModal(service.slug)"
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
                                    </span>

                                    <span
                                        class="inline-block relative hoverElement text-base-50 hover:text-primary-100 cursor-pointer"
                                        @click="deleteExtraService(index)"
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
            <Button classes="py-[7px] px-6" type="submit">Save</Button>
        </form>
        <Modal
            v-if="newXtraModal"
            title="Add New Extra Services"
            max-width="max-w-[1139px]"
            @close-modal="closeModal"
        >
            <form @submit.prevent="createExtraService">
                <p class="text-base-70 mt-1 text-sm">
                    Add one or more of this extra service. Traveller will be
                    able to select one of the option.
                </p>
                <div class="border-t border-base-20 my-6"></div>
                <input
                    type="text"
                    class="text-4xl openInput text-base-100 font-medium p-1 w-full"
                    placeholder="Untitled"
                    autofocus
                    v-model="formExtraServiceTitle.title"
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
                            <template
                                v-for="(service, index) in formData"
                                :key="index"
                            >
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
                                            v-model="service.title"
                                        />
                                    </td>

                                    <td class="px-6 py-4 text-sm">
                                        <input
                                            type="text"
                                            class="openInput text-sm font-medium"
                                            placeholder="Cost here"
                                            v-model="service.price"
                                        />
                                    </td>

                                    <td class="px-6 py-4 text-sm">
                                        <textarea
                                            v-model="service.description"
                                            class="w-full border p-2"
                                        ></textarea>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="inline-block relative hoverElement text-base-50 hover:text-primary-100 cursor-pointer"
                                            @click="deleteServiceItem(index)"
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
                            </template>
                        </tbody>
                    </table>
                </div>
                <ButtonOutline
                    class="py-[7px] px-6 mt-4"
                    @click="addExtraService"
                >
                    <AddSvg />
                    Add More Options
                </ButtonOutline>

                <div class="border-t border-base-20 mb-6 mt-6"></div>

                <div class="flex gap-4 mt-6">
                    <Button type="submit" class="py-[7px] px-6"> Save </Button>

                    <ButtonOutline class="py-[7px] px-6" @click="closeModal">
                        Cancel
                    </ButtonOutline>
                </div>
            </form>
        </Modal>

        <Modal
            v-if="showEditModal"
            title="Add New Extra Services"
            max-width="max-w-[1139px]"
            @close-modal="closeModal"
        >
            <form @submit.prevent="updateExtraService">
                <p class="text-base-70 mt-1 text-sm">
                    Add one or more of this extra service. Traveller will be
                    able to select one of the option.
                </p>
                <div class="border-t border-base-20 my-6"></div>
                <input
                    type="text"
                    class="text-4xl openInput text-base-100 font-medium p-1 w-full"
                    placeholder="Untitled"
                    autofocus
                    v-model="singleExtraService.title"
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
                            <template
                                v-for="(service, index) in singleExtraService.extra_service_items"
                                :key="index"
                            >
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
                                            v-model="service.title"
                                        />
                                    </td>

                                    <td class="px-6 py-4 text-sm">
                                        <input
                                            type="text"
                                            class="openInput text-sm font-medium"
                                            placeholder="Cost here"
                                            v-model="service.price"
                                        />
                                    </td>

                                    <td class="px-6 py-4 text-sm">
                                        <textarea
                                            v-model="service.description"
                                            class="w-full border p-2"
                                        ></textarea>
                                    </td>
                                    <td class="px-6 py-4">
                                        <span
                                            class="inline-block relative hoverElement text-base-50 hover:text-primary-100 cursor-pointer"
                                            @click="deleteEditServiceItem(index)"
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
                            </template>
                        </tbody>
                    </table>
                </div>
                <ButtonOutline
                    class="py-[7px] px-6 mt-4"
                    @click="addEditExtraService"
                >
                    Add More Options
                </ButtonOutline>

                <div class="flex gap-4 mt-4">
                    <Button type="submit" class="py-[7px] px-6"> Save </Button>

                    <ButtonOutline class="py-[7px] px-6" @click="closeModal">
                        Cancel
                    </ButtonOutline>
                </div>
            </form>
        </Modal>
    </div>
</template>
