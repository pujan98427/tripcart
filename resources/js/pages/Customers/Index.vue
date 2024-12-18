<script setup lang="ts">
import Header from "@/components/Header.vue";
import SearchField from "@/components/SearchField.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import TableLoader from "@/components/TableLoader.vue";
import Pagination from "@/components/Pagination.vue";
import EmptyCase from "@/components/EmptyCase.vue";
import PreviewLink from "@/components/PreviewLink.vue";
import DeleteModal from "@/components/DeleteModal.vue";
import MultiDelete from "@/components/MultiDelete.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import { onMounted, ref, computed, watch } from "vue";
import { fetchCustomer, dropCustomer, dropMultiCustomer } from "@/services/customer";
import { createToaster } from "@/toast";

const toast = createToaster();
const customerLists = ref([]);
const checkedCustomers = ref([]);
const isLoading = ref(false);
const showDeleteModal = ref(false);
const showMultiDeleteModal = ref(false);
const isAllSelected = ref(false);
const deleteId = ref(null);
const filters = ref({
    searchKey:'',
    page:1
})
onMounted(async () => {
    await getCustomerData();
});

const isAllChecked = computed(() => {
    return checkedCustomers.value.length === customerLists.value.length;
});

const checkAllCustomers = () => {
    isAllSelected.value = !isAllSelected.value;
    if (isAllSelected.value == true) {
        checkedCustomers.value = customerLists.value?.data?.map((customer) => customer.code)??[];
    } else {
        checkedCustomers.value = [];
    }
};

const getCustomerData = async () => {
    try {
        isLoading.value = true;
        const response = await fetchCustomer({...filters.value});
        if (response?.data?.status == "success") {
            customerLists.value = response.data.data ?? [];
        } else {
            toast.error(response?.data?.message);
        }
    } catch (error) {
        toast.error("Unable to fetch customer data");
    } finally {
        isLoading.value = false;
    }
};
const toggleDeleteModal = (id) => {
    showDeleteModal.value = !showDeleteModal.value;
    deleteId.value = id;
};

const deleteSelectedCustomers= async () => {    
    const response = await dropMultiCustomer(checkedCustomers.value);
    if (response) {
        await getCustomerData();       
        showMultiDeleteModal.value = !showMultiDeleteModal.value;
        checkedCustomers.value = [];
        toast.success(response.data.message);
    }
};

const confirmDelete = async () => {
    try {
        const response = await dropCustomer(deleteId.value);
        if (response) {
            await getCustomerData();       
            toast.success(response.data.message);
        }
    } catch (e) {
        toast.error(e.response.data.message);
    } finally {
        showDeleteModal.value = !showDeleteModal.value;
        deleteId.value = null;
    }
};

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
    getCustomerData();
}
watch(filters, (newValue) => {
    if (newValue) {
        getCustomerData();
    }
}, { deep: true });
</script>

<template>
    <Layout>
        <Header />
        <main>
            <AsideMenu />
            <section class="pl-[282px]">
                <div class="max-w-[1200px] p-8 bg-white mx-auto">
                    <div class="flex justify-between items-center mb-6">
                        <div class="inline-flex items-center gap-3">
                            <h1 class="text-3xl">Customers</h1>
                            <span
                                class="inline-block text-alert-green bg-[#E6F5EE] text-sm font-medium px-3 py-0.5 rounded-2xl capitalize whitespace-nowrap"
                            >
                                {{customerLists?.meta?.total??0}}
                            </span>
                        </div>
                        <SearchField v-model="filters.searchKey" class="max-w-[280px]" />
                    </div>
                    <div v-if="isLoading" class="-mt-6">
                        <TableLoader />
                    </div>
                    <div v-else>
                        <div
                            class="text-left bg-white mt-6 border border-base-20 rounded-lg small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden"
                        >
                            <EmptyCase v-if="!customerLists?.data?.length" title="You do not have any customers at this time."></EmptyCase>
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
                                                    class="hidden select-all-checkbox"
                                                    type="checkbox"
                                                    id="checkAllCustomers"
                                                    v-model="isAllSelected"
                                                    :checked="isAllChecked"
                                                    @click="checkAllCustomers"
                                                />
                                                <label
                                                    for="checkAllCustomers"
                                                    class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                ></label>
                                            </span>

                                            <span
                                                class="inline-flex items-center gap-1"
                                                >Name
                                            </span>
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b text-left border-base-20 text-base-70 font-medium text-sm"
                                        >
                                            Email
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b text-left border-base-20 text-base-70 font-medium text-sm"
                                        >
                                            Tour(s) Booked
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b text-left border-base-20 text-base-70 font-medium text-sm"
                                        >
                                            Spent
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b text-left border-base-20 text-base-70 font-medium text-sm"
                                        >
                                            Date
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b border-base-20 text-base-70 text-center font-medium text-sm"
                                        ></th>
                                    </tr>
                                </thead>
                                <tbody class="w-full">
                                    <template v-for="(customer, index) in customerLists.data" :key="`customer-${index}`">
                                        <transition-group name="slide-up" appear>
                                            <tr class="rounded-2xl border-b border-base-20 last:border-b-0">
                                                <td
                                                    class="px-6 py-4 w-[192px] max-[1024px]:whitespace-nowrap relative font-medium text-sm text-base-100 text-left align-middle"
                                                >
                                                    <span
                                                        class="mr-3 inline-block absolute top-2/4 -translate-y-2/4"
                                                    >
                                                        <span
                                                            class="inline-flex items-center"
                                                        >
                                                            <input class="hidden simple-checkbox" type="checkbox" :id="`customer-checkbox-${index}`" :value="customer.code" v-model="checkedCustomers"/>
                                                            <label :for="`customer-checkbox-${index}`" class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"></label>
                                                        </span>
                                                    </span>
                                                    <div
                                                        class="flex items-center pl-8"
                                                    >
                                                        <span
                                                            class="align-middle inline-block overflow-hidden flex-1"
                                                        >
                                                            <a
                                                                target="_blank"
                                                                class="line-clamp-2 hover:text-primary-100"
                                                            >
                                                                {{
                                                                    customer.name
                                                                }}
                                                            </a>
                                                        </span>
                                                    </div>
                                                </td>
                                                <td
                                                    class="px-6 py-4 text-base-70 w-[270px] text-sm text-left whitespace-nowrap"
                                                >
                                                    <a
                                                        target="_blank"
                                                        class="line-clamp-2 text-base-70 hover:text-primary-100"
                                                    >
                                                        {{ customer.email }}
                                                    </a>
                                                </td>
                                                <td
                                                    class="px-6 py-4 text-sm text-base-70 w-[270px] text-left whitespace-nowrap"
                                                >
                                                    {{ customer.trip }}
                                                </td>

                                                <td
                                                    class="px-6 py-4 text-base-70 text-sm whitespace-nowrap"
                                                >
                                                    {{ customer.paid_amount }}
                                                </td>
                                                <td
                                                    class="px-6 py-4 text-base-70 text-sm whitespace-nowrap"
                                                >
                                                    {{ customer.date }}
                                                </td>
                                                <td
                                                    class="px-6 py-4 whitespace-nowrap text-center w-[100px]"
                                                >
                                                    <span class="space-x-4">
                                                        <!-- <PreviewLink :url="`/${customer.code}`"/> -->
                                                        <span
                                                            class="inline-block relative group text-alert-red hover:text-alert-red/90 cursor-pointer"
                                                        >
                                                            <DeleteSvg @click="toggleDeleteModal(customer.code)"/>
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
                                        </transition-group>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                        <Pagination :meta="customerLists?.meta??{}" :class="'pb-0'" :links="customerLists?.links??{}" @button-clicked="paginationData"></Pagination>
                    </div>
                </div>
                <DeleteModal v-if="showDeleteModal" @confirm-delete="confirmDelete" @cancel-delete="showDeleteModal = false; deleteId = null;"/>
                <MultiDelete v-if="checkedCustomers.length > 0" :image-ids="checkedCustomers" @delete-clicked="showMultiDeleteModal = !showMultiDeleteModal;" @delete-cancelled="checkedCustomers=[]"></MultiDelete>
                <DeleteModal v-if="showMultiDeleteModal" @confirm-delete="deleteSelectedCustomers" @cancel-delete="showMultiDeleteModal = false;"/>
            </section>
        </main>
    </Layout>
</template>
