<script setup lang="ts">
import Header from "@/components/Header.vue";
import SearchField from "@/components/SearchField.vue";
import Layout from "@/layouts/Layout.vue";
import Modal from "@/components/Modal.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import TableLoader from "@/components/TableLoader.vue";
import Pagination from "@/components/Pagination.vue";
import EmptyCase from "@/components/EmptyCase.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import { onMounted, ref, watch } from "vue";
import { createToaster } from "@/toast";
import { deleteSingleLead, getCustomForms, getLeads } from "@/services/lead";
import { useDebounceFn } from "@vueuse/core";
import DeleteModal from "@/components/DeleteModal.vue";
import EyeSvg from "@/svgs/EyeSvg.vue";
import { useAuthStore } from "@/store/useAuthStore.ts";

const toast = createToaster();
const loading = ref(true);
const emptyMessage = ref({
    title: "No leads available",
});
const filters = ref({
    perPage: 10,
    page: 1,
    search_lead: "",
    custom_form_id: "all",
    sort_by: "id",
    sort_type: "desc",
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

const debounceFn = useDebounceFn(() => {
    fetchLeads();
}, 500);

const leads = ref<Array<any>>([]);
const customForms = ref<Array<any>>([]);
const logModal = ref(false);
const viewLead = ref<any>({});
const authStore = useAuthStore();

onMounted(() => {
    fetchLeads();
    fetchCustomForms();
});
const fetchLeads = async () => {
    try {
        const response = await getLeads({ params: filters.value });
        leads.value = response.data;

        if (
            filters.value.page != 1 &&
            response.data.data.length < 1 &&
            filters.value.search_lead.length > 0
        ) {
            loading.value = true;
            filters.value.page = 1;
        } else {
            filters.value.page = response.data.meta.current_page;
            loading.value = false;
        }
    } catch (error) {
        toast.error(error.response.data.message);
    } finally {
        loading.value = false;
        if (
            leads.value.data?.length < 1 &&
            filters.value.search_lead.length > 0
        ) {
            emptyMessage.value.title = `${filters.value.search_lead} doesn't exist`;
        }
    }
};
const fetchCustomForms = async () => {
    try {
        const response = await getCustomForms();
        customForms.value = response.data.data;
    } catch (error) {
        toast.error(error.response.data.message);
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
}

const showDeleteModal = ref(false);
const deleteSlug = ref("");

const toggleDeleteModal = (slug: string): void => {
    showDeleteModal.value = !showDeleteModal.value;
    deleteSlug.value = slug;
};

const confirmDelete = (): void => {
    showDeleteModal.value = false;
    deleteLead(deleteSlug.value);
};

const cancelDelete = (): void => {
    showDeleteModal.value = false;
};

async function deleteLead(slug: string) {
    try {
        await deleteSingleLead(slug);
        toast.success("Deleted successfully");
        await fetchLeads();
    } catch (e) {
        toast.error(e.response.data.message);
    }
}
function toggleModal() {
    logModal.value = !logModal.value;
}
function closeModal() {
    document.body.classList.remove("overflow-hidden");
    logModal.value = false;
}
</script>

<template>
    <Layout>
        <Header />
        <main>
            <AsideMenu />
            <section class="pl-[282px]">
                <div class="max-w-[1200px] p-8 pr-16 laptop-md:pr-[92px] bg-white mx-auto">
                    <div class="flex justify-between mb-6">
                        <div class="inline-flex items-center gap-3">
                            <h1 class="text-3xl">Leads</h1>
                            <span
                                class="text-[12px] inline-block text-white bg-alert-green font-medium px-3 py-0.5 rounded-2xl capitalize whitespace-nowrap"
                            >
                                {{ leads.meta?.total }}
                            </span>
                        </div>
                        <div class="flex gap-2">
                            <v-select
                                v-model="filters.custom_form_id"
                                :options="customForms"
                                :clearable="false"
                                class="w-[220px] text-sm"
                                placeholder="Select Filter"
                                :reduce="(customForm) => customForm.value"
                            >
                                <template #no-options>
                                    <span></span>
                                </template>
                            </v-select>
                            <SearchField
                                class="max-w-[280px] w-full"
                                v-model="filters.search_lead"
                            />
                        </div>
                    </div>
                    <div v-if="loading" class="-mt-6">
                        <TableLoader />
                    </div>
                    <div v-else>
                        <div
                            class="text-left bg-white mt-6 border border-base-30 rounded-lg small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden"
                        >
                            <EmptyCase
                                v-if="leads.data?.length < 1 && !loading"
                                :title="emptyMessage.title"
                            >
                            </EmptyCase>
                            <table v-else class="w-full rounded-lg">
                                <thead class="w-full">
                                    <tr class="rounded-t-2xl bg-base-10">
                                        <th
                                            class="px-6 py-3 border-b text-left border-base-30 text-base-70 font-medium text-sm"
                                        >
                                            S.N
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b border-base-30 text-base-70 text-left font-medium text-sm"
                                        >
                                            <span
                                                class="inline-flex items-center gap-1"
                                                >Name
                                            </span>
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b text-left border-base-30 text-base-70 font-medium text-sm"
                                        >
                                            Email
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b text-left border-base-30 text-base-70 font-medium text-sm"
                                        >
                                            Page
                                        </th>

                                        <th
                                            class="px-6 py-3 border-b text-left border-base-30 text-base-70 font-medium text-sm"
                                        >
                                            Date
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b border-base-30 text-base-70 text-center font-medium text-sm"
                                        ></th>
                                    </tr>
                                </thead>
                                <tbody class="w-full">
                                    <template
                                        v-for="(lead, index) in leads.data"
                                    >
                                        <transition-group
                                            name="slide-up"
                                            appear
                                        >
                                            <tr
                                                class="rounded-2xl border-b border-base-30 last:border-b-0"
                                            >
                                                <td
                                                    class="px-6 py-4 text-sm text-base-100 font-semibold w-[72px] text-center whitespace-nowrap"
                                                >
                                                    {{ leads.meta.total - (leads.meta.per_page * (leads.meta.current_page - 1) + index) }}
                                                </td>
                                                <td
                                                    class="px-6 py-4 w-[192px] max-[1024px]:whitespace-nowrap relative font-medium text-sm text-base-100 text-left align-middle"
                                                >
                                                    <span
                                                        class="align-middle inline-block overflow-hidden flex-1"
                                                        @click="
                                                            logModal =
                                                                !logModal; viewLead = lead"
                                                    >
                                                         <span class=" hover:text-primary-100 cursor-pointer">
                                                            {{ lead.name }}
                                                         </span>
                                                    </span>
                                                </td>
                                                <td
                                                    class="px-6 py-4 text-base-70 w-[270px] text-sm text-left whitespace-nowrap"
                                                >
                                                    {{ lead.email }}
                                                </td>
                                                <td
                                                    class="px-6 py-4 text-sm group relative text-base-100 w-[302px] text-left  hover:text-primary-100 cursor-pointer"
                                                >
                                                    <a class="line-clamp-1 overflow-hidden"
                                                        :href="`${authStore.user.agency_domain}/${lead.page_url}/`"
                                                        target="_blank">
                                                        {{ lead.page_title }}
                                                    </a>
                                                    <span
                                                        v-if="lead.page_title.length > 28"
                                                        class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-[14px] font-normal top-full rounded-lg block custom-transition"
                                                    >
                                                        <span
                                                            class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                        ></span>
                                                        {{ lead.page_title }}
                                                    </span>
                                                </td>

                                                <td
                                                    class="px-6 py-4 text-base-70 text-sm whitespace-nowrap"
                                                >
                                                    {{ lead.date }}
                                                </td>
                                                <td
                                                    class="px-6 py-4 whitespace-nowrap text-center w-[100px]"
                                                >
                                                    <span
                                                        class="inline-flex items-center space-x-4"
                                                    >
                                                        <span
                                                            @click="
                                                                logModal =
                                                                    !logModal; viewLead = lead
                                                            "
                                                            class="inline-block relative group text-base-50 hover:text-primary-100 cursor-pointer"
                                                        >
                                                            <EyeSvg />
                                                            <span
                                                                class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block custom-transition"
                                                            >
                                                                <span
                                                                    class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                                ></span>
                                                                Preview
                                                            </span>
                                                        </span>
                                                        <span
                                                            class="inline-block relative group text-alert-red hover:text-alert-red/90 cursor-pointer"
                                                            @click="
                                                                toggleDeleteModal(
                                                                    lead.slug,
                                                                )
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
                                                        </span>
                                                    </span>
                                                </td>
                                            </tr>
                                        </transition-group>
                                    </template>
                                </tbody>
                                <DeleteModal
                                    v-if="showDeleteModal"
                                    @confirmDelete="confirmDelete"
                                    @cancelDelete="cancelDelete"
                                />
                            </table>
                        </div>
                        <Pagination
                            v-if="
                                leads.meta && leads.meta.total > filters.perPage
                            "
                            :meta="leads.meta"
                            :class="'pb-0 !px-0'"
                            :links="leads.links"
                            @button-clicked="paginationData"
                        ></Pagination>
                    </div>
                </div>

                <Modal
                    v-if="logModal"
                    title="Lead"
                    @closeModal="closeModal"
                >
                    <div class="border-t border-base-30 my-4"></div>
                    <div class="flex items-center">
                        <div class="flex gap-4 items-center flex-1">
                            <label
                                for=""
                                class="text-base-80 text-sm font-semibold"
                                >Name:</label
                            >
                            <span class="text-sm text-base-80 font-medium"
                            >{{ viewLead.name }}</span
                            >
                        </div>
                        <div class="flex gap-4 items-center flex-1">
                            <label
                                for=""
                                class="text-base-80 text-sm font-semibold"
                                >Email:</label
                            >
                            <span class="text-sm text-base-80 font-medium"
                                >{{ viewLead.email }}</span
                            >
                        </div>
                    </div>
                    <div class="border-t border-base-30 my-4"></div>
                    <div class="flex items-center">
                        <div class="flex-1 flex items-center gap-4">
                            <label
                                for=""
                                class="text-base-80 text-sm font-semibold"
                                >Date:
                            </label>
                            <p class="text-sm text-base-80  font-medium">
                                {{ viewLead.date }}
                            </p>
                        </div>
                        <div class="flex-1 flex items-center gap-4">
                            <label
                                for=""
                                class="text-base-80 text-sm font-semibold"
                                >Form:</label
                            >
                            <p class="text-sm text-base-80 font-medium">
                                {{  viewLead.custom_form }}
                            </p>
                        </div>
                    </div>
                    <div class="border-t border-base-30 my-4"></div>
                    <div class="flex items-center">
                        <div class="flex-1 flex items-center gap-4">
                            <label
                                for=""
                                class="text-base-80 text-sm font-semibold"
                            >Page:</label
                            >
                            <p class="text-sm  text-base-80 font-medium hover:text-primary-100 cursor-pointer">
                                <a
                                    :href="`${authStore.user.agency_domain}/${viewLead.page_url}/`"
                                    class="no-underline"
                                    target="_blank">
                                    {{ viewLead.page_title }}
                                </a>
                            </p>
                        </div>
                    </div>
                    <div class="border-t border-base-30 my-4"></div>
                    <label for="" class="text-base-80 rounded-lg text-sm font-semibold"
                        >Lead Details:</label
                    >
                    <div class="border border-base-30 rounded-lg  mt-4">
                        <template v-for="(value, key) in viewLead.other_details">
                            <div
                                class="bg-primary-20 first-child:rounded-t-lg px-4 py-2 font-semibold"
                            >
                            <!--capitalize first letter of key-->
                                {{ key.charAt(0).toUpperCase() + key.slice(1) }}
                            </div>
                            <p class="px-12 py-2 font-medium">{{ value }}</p>
                        </template>
                    </div>
                </Modal>
            </section>
        </main>
    </Layout>
</template>
