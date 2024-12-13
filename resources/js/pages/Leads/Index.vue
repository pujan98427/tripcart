<script setup lang="ts">
import Header from "@/components/Header.vue";
import SearchField from "@/components/SearchField.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import TableLoader from "@/components/TableLoader.vue";
import Pagination from "@/components/Pagination.vue";
import EmptyCase from "@/components/EmptyCase.vue";
import PreviewLink from "@/components/PreviewLink.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import { onMounted, ref, watch } from "vue";
import { createToaster } from "@/toast";
import { deleteSingleLead, getCustomForms, getLeads } from "@/services/lead";
import { useDebounceFn } from "@vueuse/core";
import DeleteModal from "@/components/DeleteModal.vue";

const toast = createToaster();
const loading = ref(true);
const emptyMessage = ref({
    title: "No leads available",
});
const filters = ref({
    perPage: 10,
    page: 1,
    search_lead: "",
    custom_form_id: "all"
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

</script>

<template>
    <Layout>
        <Header />
        <main>
            <AsideMenu />
            <section class="pl-[282px]">
                <div class="max-w-[1200px] p-8 bg-white mx-auto">
                    <div class="flex justify-between  mb-6">
                        <div class="inline-flex items-center gap-3">
                            <h1 class="text-3xl">Leads</h1>
                            <span
                                class="inline-block text-white bg-alert-green text-sm font-medium px-3 py-0.5 rounded-2xl capitalize whitespace-nowrap"
                            >
                                {{ leads.meta?.total }}
                            </span>
                        </div>
                        <div class="flex gap-2">
                            <v-select
                                v-model="filters.custom_form_id"
                                :options="customForms"
                                class=" w-[200px] text-sm"
                                placeholder="Select Filter"
                                :reduce="(customForm) => customForm.value"
                            >
                                <template #no-options>
                                    <span></span>
                                </template>
                            </v-select>
                            <SearchField class="max-w-[280px] w-full" v-model="filters.search_lead"/>
                        </div>
                    </div>
                    <div v-if="loading" class="-mt-6">
                        <TableLoader />
                    </div>
                    <div v-else>
                        <div
                            class="text-left bg-white mt-6 border border-base-20 rounded-lg small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden"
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
                                            class="px-6 py-3 border-b text-left border-base-20 text-base-70 font-medium text-sm"
                                        >
                                            S.N
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b border-base-20 text-base-70 text-left font-medium text-sm"
                                        >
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
                                            Page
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
                                    <template v-for="(lead, index) in leads.data">
                                        <transition-group
                                            name="slide-up"
                                            appear
                                        >
                                            <tr
                                                class="rounded-2xl border-b border-base-20 last:border-b-0"
                                            >
                                                <td
                                                    class="px-6 py-4 text-sm text-base-100 font-semibold w-[72px] text-center whitespace-nowrap"
                                                >
                                                    {{ index + 1 }}
                                                </td>
                                                <td
                                                    class="px-6 py-4 w-[192px] max-[1024px]:whitespace-nowrap relative font-medium text-sm text-base-100 text-left align-middle"
                                                >
                                                    <span
                                                        class="align-middle inline-block overflow-hidden flex-1"
                                                    >
                                                        {{  lead.name }}
                                                    </span>
                                                </td>
                                                <td
                                                    class="px-6 py-4 text-base-70 w-[270px] text-sm text-left whitespace-nowrap"
                                                >
                                                    {{ lead.email }}
                                                </td>
                                                <td
                                                    class="px-6 py-4 text-sm text-base-70 w-[302px] text-left whitespace-nowrap"
                                                >
                                                    {{ lead.page }}
                                                </td>

                                                <td
                                                    class="px-6 py-4 text-base-70 text-sm whitespace-nowrap"
                                                >
                                                    {{ lead.date}}
                                                </td>
                                                <td
                                                    class="px-6 py-4 whitespace-nowrap text-center w-[100px]"
                                                >
                                                    <span class="space-x-4">
                                                        <PreviewLink />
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
                            :class="'pb-0'"
                            :links="leads.links"
                            @button-clicked="paginationData"
                        ></Pagination>
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>
