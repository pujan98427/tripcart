<script setup lang="ts">
import TableLoader from "@/components/TableLoader.vue";
import ValidationError from "@/components/ValidationError.vue";
import { useRouter } from "vue-router";
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
const router = useRouter();
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import vSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import GoBackButton from "../Trips/nav/GoBackButton.vue";
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import MultiDelete from "@/components/MultiDelete.vue";
import DeleteModal from "@/components/DeleteModal.vue";
import EmptyCase from "@/components/EmptyCase.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import EditSvg from "@/svgs/EditSvg.vue";
import SearchField from "@/components/SearchField.vue";
import Pagination from "@/components/Pagination.vue";
import { useDebounceFn } from "@vueuse/core";
import { ref, onMounted, computed, watch } from "vue";
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
import {
    getFeatureWithRedirection,
    storeFeature,
    deleteMultiRedirection,
    bulkImportRedirections,
} from "@/services/features/index.ts";
import { createToaster } from "@/toast";
import Modal from "@/components/Modal.vue";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import UploadSvg from "@/svgs/UploadSvg.vue";

const currentIndex = ref(0);
const toast = createToaster();
const redirection = ref({
    identifier: "",
    from: "",
    to: "",
    type: { name: "301 - Permanent Redirect", value: "301" },
});
const isLoading = ref(false);
const showDeleteModal = ref(false);
const isAllSelected = ref(false);
const addBtnLabel = ref("Add Redirection");
const emptyMessage = ref("No Redirections");

// Bulk Import Modal related variables
const showBulkImportModal = ref(false);
const isBulkImporting = ref(false);
const allBulkImportRedirections = ref([]);
const csvFile = ref(null);
const bulkImportError = ref(null);


const debounceFn = useDebounceFn(() => {
    getRedirections();
});

const filters = ref({
    perPage: 10,
    page: 1,
    search_redirection: "",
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

const redirectionValidation = ref({
    from: [],
    to: [],
    type: [],
});

const allRedirections = ref({
    data: [],
});
const redirectionTypes = [
    { name: "301 - Permanent Redirect", value: "301" },
    { name: "302 - Temporary Redirect", value: "302" },
    { name: "303 - See Other", value: "303" },
    { name: "307 - Temporary Redirect", value: "307" },
    { name: "308 - Permanent Redirect", value: "308" },
];
const checkedIndex = ref([]);

onMounted(async () => {
    isLoading.value = true;
    await getRedirections();
    isLoading.value = false;
});

async function getRedirections() {
    try {
        const response = await getFeatureWithRedirection({params: filters.value});
        allRedirections.value = response.data ?? allRedirections.value;
        currentIndex.value = allRedirections.value.data.length;
        if(filters.value.page != 1 && response.data.data.length < 1 && filters.value.search_redirection.length > 0){
            filters.value.page = 1;
            isLoading.value = true;

        }else{
            filters.value.page = response.data.meta.current_page;
            isLoading.value = false;
        }
    } finally {
        if(allRedirections.value.data.length < 1 && filters.value.search_redirection.length > 0){
            emptyMessage.value = `${filters.value.search_redirection} doesn't exist`;
        }
    }
}

const resetData = () => {
    redirection.value = {
        identifier: "",
        from: "",
        to: "",
        type: { name: "301 - Permanent Redirect", value: "301" },
    };
    redirectionValidation.value = {
        from: [],
        to: [],
        type: [],
    };
    addBtnLabel.value = "Add Redirection";
    checkedIndex.value = [];
};

async function addRedirection() {
    if (!redirection.value.from.endsWith("/")) redirection.value.from += "/";
    if (!redirection.value.to.endsWith("/")) redirection.value.to += "/";
    try {
        const response = await storeFeature({
            redirection: redirection.value,
        });
        checkIndex();
        allRedirections.value.data[currentIndex.value] = redirection.value;
        currentIndex.value = allRedirections.value.data.length;
        if(addBtnLabel.value === "Add Redirection"){
            toast.success("Saved successfully");
        } else{
            toast.success("Updated successfully");
        }
        resetData();
    } catch (error) {
        if(error.response.status === 422) {
            redirectionValidation.value.from = error.response.data.errors["redirection.from"] ?? [];
            redirectionValidation.value.to = error.response.data.errors["redirection.to"] ?? [];
        }
        toast.error("Error while adding redirection");
    }
}

const checkIndex = () => {
    allRedirections.value.data.map((redirect) => {
        if(redirect.from === redirection.value.from ){
            currentIndex.value = allRedirections.value.data.indexOf(redirect);
        }
    });
};

const updateRedirectionData = (index) => {
    addBtnLabel.value = "Update Redirection";
    redirection.value = allRedirections.value.data[index];
};

async function deleteMultipleRedirection() {
    let multiRedirects = [];
    checkedIndex.value.forEach((index) => {
        multiRedirects.push(allRedirections.value.data[index].from);
    });
    try {
        const response = await deleteMultiRedirection(multiRedirects);
        checkedIndex.value.sort((a, b) => b - a).forEach((index) => {
            allRedirections.value.data.splice(index, 1);
        });
        getRedirections();
        resetData();
        currentIndex.value = allRedirections.value.data.length;
        showDeleteModal.value = !showDeleteModal.value;
        toast.success("Deleted successfully");
    } catch (error) {
        toast.error("Error while deleting redirection");
    }
};

const initiateDelete = (hasIndex = false, index = 0) => {
    if(hasIndex){
        checkedIndex.value.push(index);
    }
    showDeleteModal.value = !showDeleteModal.value;
};

const redirectionDelete = () => {
    deleteMultipleRedirection();
};

const cancelDelete = () => {
    showDeleteModal.value = false;
    currentIndex.value = allRedirections.value.data.length;
    isAllSelected.value = false;
    checkedIndex.value = [];
};

const checkAllRedirections = () => {
    isAllSelected.value = !isAllSelected.value;

    if (isAllSelected.value == true) {
        checkedIndex.value = allRedirections.value.data.map((redirect, index) => index);
    } else {
        checkedIndex.value = [];
    }
};

const isAllChecked = computed(() => {
    return checkedIndex.value.length === allRedirections.value.data?.length;
});

const cancelDeleteSelected = () => {
    checkedIndex.value = [];
    isAllSelected.value = false;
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

/*
* Bulk Import Modal
*/
function closeBulkImportModal() {
    allBulkImportRedirections.value = [];
    document.body.classList.remove("overflow-hidden");
    bulkImportError.value = null;
    showBulkImportModal.value = false;
}

async function getBulkImportRedirections() {
    isBulkImporting.value = true;
    const importedFiles = csvFile.value.files;
    try {
        const formData = { file: importedFiles[0] };
        const response = await bulkImportRedirections(formData, { headers: { "Content-Type": "multipart/form-data" } });
        allBulkImportRedirections.value = response.data.data ?? allBulkImportRedirections.value;
        getRedirections();
        toast.success("Imported successfully");
        closeBulkImportModal();
    } catch (error) {
        bulkImportError.value = error?.response?.data?.errors?.file ?? ["Invalid CSV file format."];
        toast.error("Error while importing redirections");
    }finally{
        isBulkImporting.value = false;
    }
}

function saveAllRedirections() {
    console.log("saveAllRedirections");
}

function removeBulkImportRedirection(index) {
    allBulkImportRedirections.value.splice(index, 1);
}

</script>

<template>
    <Layout>
        <Header />
        <main class="">
            <AsideMenu />
            <section class="pl-[282px] overflow-hidden">
                <div class="max-w-[1139px] over px-8 py-4 bg-white mx-auto">
                    <div class="">
                        <div class="flex items-center text-base-90 font-medium">
                            <router-link
                                :to="{ name: 'features' }"
                                class="hover:text-primary-100 border-r border-base-30 mr-4 pr-4"
                                >
                                    <ArrowLeftSvg />
                            </router-link>
                            Back
                        </div>
                        <div
                            class="border-t border-base-30 mt-4 mb-6 mx-[calc(50%_-_50vw)] w-screen"
                        ></div>
                        <div class="flex justify-between items-center text-base-90 font-medium">
                            <h2 class="text-3xl">Add New Redirection</h2>
                            <Button
                                classes=" gap-2 inline-flex    text-sm"
                                @click="showBulkImportModal = true"
                            >
                                <span class="inline-flex">
                                    <AddSvg />
                                </span>
                                Import in Bulk 
                            </Button>
                        </div>
                        <div class="border-t border-base-30 my-6"></div>

                        <form @submit.prevent="addRedirection" class="space-y-8">
                            <div
                                class="flex flex-col md:items-center md:flex-row gap-4"
                            >
                                <div class="basis-[248px]">
                                    <label
                                        for="trip"
                                        class="text-sm font-semibold text-base-100"
                                        >From</label
                                    >
                                </div>
                                <div class="flex-1">
                                    <Input
                                        v-model="redirection.from"
                                        type="url"
                                        class=""
                                        placeholder="The URL you want to redirect from"
                                    />
                                    <ValidationError :errors="redirectionValidation.from" />
                                </div>
                            </div>
                            <div
                                class="flex flex-col md:items-center md:flex-row gap-4"
                            >
                                <div class="basis-[248px]">
                                    <label
                                        for="trip"
                                        class="text-sm font-semibold text-base-100"
                                        >To</label
                                    >
                                </div>
                                <div class="flex-1">
                                    <Input
                                        v-model="redirection.to"
                                        type="url"
                                        class=""
                                        placeholder="The target URL you want to redirect"
                                    />
                                    <ValidationError :errors="redirectionValidation.to" />
                                </div>
                            </div>
                            <div
                                class="flex flex-col md:items-center md:flex-row gap-4"
                            >
                                <div class="basis-[248px]">
                                    <label
                                        for="trip"
                                        class="text-sm font-semibold text-base-100"
                                        >Redirection Type</label
                                    >
                                </div>
                                <div class="flex-1">
                                    <v-select
                                        v-model="redirection.type"
                                        class="text-sm mt-1"
                                        :options="redirectionTypes"
                                        clearable
                                        label="name"
                                        placeholder="Choose Redirect Type"
                                    >
                                    </v-select>
                                </div>
                            </div>
                            <div
                                class="flex flex-col md:items-center md:flex-row gap-4"
                            >
                                <div class="basis-[248px]"></div>
                                <div class="flex-1">
                                    <Button
                                        type="submit"
                                        classes=" gap-2 inline-flex    text-sm"
                                    >
                                        <span class="inline-flex">
                                            <AddSvg />
                                        </span>
                                        {{ addBtnLabel }}
                                    </Button>
                                </div>
                            </div>
                        </form>

                        <div
                            class="border-t border-base-30 my-8 mx-[calc(50%_-_50vw)] w-screen"
                        ></div>
                        <div class="flex justify-between items-center mb-6">
                            <h2 class="text-3xl">All Redirections</h2>
                            <SearchField v-model="filters.search_redirection" class="max-w-[320px]" />
                        </div>
                        <EmptyCase v-if="allRedirections.data.length < 1 || isLoading" :title="emptyMessage"/>
                        <template v-else>
                            <div
                                class="text-left mb-20 mt-8 bg-white border border-base-20 rounded-lg small-v-scroll max-[1366px]:overflow-x-auto max-[1366px]:overflow-y-hidden"
                            >
                                <table class="w-full rounded-lg">
                                    <thead class="w-full">
                                        <tr class="rounded-t-2xl bg-base-10">
                                            <th
                                                class="px-6 flex items-center gap-3 py-3 border-b border-base-20 text-base-70 text-left font-medium text-xs"
                                            >
                                                <span
                                                    class="inline-flex items-center"
                                                >
                                                    <input
                                                        id="checkAllRedirections"
                                                        v-model="isAllSelected"
                                                        class="hidden select-all-checkbox"
                                                        type="checkbox"
                                                        :checked="isAllChecked"
                                                        @click="checkAllRedirections"
                                                    />
                                                    <label
                                                        for="checkAllRedirections"
                                                        class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                    ></label>
                                                </span>

                                                <span
                                                    class="inline-flex items-center gap-1"
                                                    >From
                                                    
                                                </span>
                                            </th>
                                            <th
                                                class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-xs"
                                            >
                                            To
                                            </th>
                                            <th
                                                class="px-6 py-3 border-b max-w-[461px] text-left border-base-20 text-base-70 font-medium text-xs"
                                            >
                                            Type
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
                                            v-for="(redirect, index) in allRedirections.data"
                                            :key="index"
                                        >
                                            <tr
                                                class="odd:bg-base-150 rounded-2xl border-b border-base-20 last:border-b-0"
                                            >
                                                <td
                                                    class="px-6 py-4 tablet-md:min-w-[300px] tablet-md:max-w-[400px]  relative  text-sm text-base-100 text-left align-middle"
                                                >
                                                    <span
                                                        class="mr-3 inline-block absolute top-2/4 -translate-y-2/4"
                                                    >
                                                        <span
                                                            class="inline-flex items-center"
                                                        >
                                                        <input
                                                            :id="index.toString()" v-model="checkedIndex" :value="index.toString()" class="hidden simple-checkbox"
                                                            type="checkbox"
                                                        />
                                                            <label
                                                                :for="index.toString()"
                                                                class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                            ></label>
                                                        </span>
                                                    </span>

                                                    <span
                                                        class="inline-block  pl-8"
                                                    >
                                                        <a
                                                            :href="redirect.from"
                                                            target="_blank"
                                                            class=" hover:text-primary-100 cursor-pointer"
                                                        >
                                                        {{ redirect.from }}
                                                        </a>
                                                    </span>
                                                </td>

                                                <td class="px-6 py-4 text-sm">
                                                    <a
                                                        :href="redirect.to"
                                                        target="_blank"
                                                        class=" hover:text-primary-100 cursor-pointer"
                                                    >
                                                    {{ redirect.to }}
                                                    </a>
                                                
                                                </td>
                                                <td class="px-6 py-4 text-base-60 text-sm">
                                                    
                                                    {{ redirect.type.name  }}
                                                    
                                                </td>

                                                <td
                                                    class="px-6 py-4 text-center whitespace-nowrap"
                                                >
                                                    <span class="space-x-4" @click="updateRedirectionData(index)">
                                                        <span
                                                            class="inline-block text-base-50 relative group hover:text-primary-100 cursor-pointer"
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
                                                        </span>
                                                    

                                                        <span
                                                            class="inline-block relative group text-base-50 hover:text-alert-red cursor-pointer"
                                                            @click="initiateDelete(true, index)"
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
                                        </template>
                                    </tbody>
                                    <DeleteModal
                                        v-if="showDeleteModal"
                                        @confirmDelete="redirectionDelete"
                                        @cancelDelete="cancelDelete"
                                    />

                                    <MultiDelete
                                        v-if="checkedIndex.length > 0"
                                        :image-ids="checkedIndex"
                                        @deleteClicked="initiateDelete(false)"
                                        @deleteCancelled="cancelDeleteSelected"
                                    ></MultiDelete>
                                </table>
                            </div>
                            <Pagination
                                v-if="
                                    allRedirections.meta &&
                                    allRedirections.meta.total > filters.perPage
                                "
                                :meta="allRedirections.meta"
                                :class="'pb-0'"
                                :links="allRedirections.links"
                                @button-clicked="paginationData"
                            ></Pagination>
                        </template>

                    </div>
                </div>
                <transition
                    enter-active-class="transition ease-out duration-100"
                    enter-from-class="transform opacity-0 scale-95"
                    enter-to-class="transform opacity-100 scale-100"
                    leave-active-class="transition ease-in duration-75"
                    leave-from-class="transform opacity-100 scale-100"
                    leave-to-class="transform opacity-0 scale-95"
                >
                    <Modal
                        v-if="showBulkImportModal"
                        title="Import Redirections in Bulk"
                        :max-height="'max-h-auto'"
                        :overflow-true="'overflow-y-hidden'"
                        @close-modal="closeBulkImportModal"
                    >
                        <div class="border-b border-base-30 my-6"></div>
                        <div class="">
                            <div class="space-y-6">
                                <div class="flex items-center gap-2">
                                    <p>
                                        <a
                                            href="https://docs.tripcart.com/"
                                            class="text-primary-100"
                                            target="_blank"
                                            rel="noopener noreferrer nofollow"
                                        >
                                            Refer to this step by step guide</a
                                        >
                                        to import redirections.
                                    </p>
                                </div>
                                <form class="bg-white sticky top-0 z-10" @submit.prevent="saveAllRedirections">
                                    <input id="bulk-import-redirection" ref="csvFile" :disabled="isBulkImporting" type="file" name="bulk-import-redirection" accept=".csv" style="display: none" @change="getBulkImportRedirections" />
                                    
                                    <label 
                                        for="bulk-import-redirection" 
                                        @dragover.prevent="() => {}"
                                        @dragleave.prevent="() => {}"
                                    >
                                        <div  class="rounded-lg py-14 cursor-pointer text-center border border-base-30 w-full">
                                            <span v-if="isBulkImporting" class="inline-block text-center text-primary-100"><SpinnerSvg1/></span>
                                            <span v-else class="inline-block text-center text-primary-100"><UploadSvg /></span>
                                            <p class="text-sm mt-3">
                                                <span class="font-semibold text-primary-100">Upload the CSV file</span>
                                            </p>
                                        </div>
                                        <ValidationError :errors="bulkImportError" />
                                    </label>

                                    <div v-if="allBulkImportRedirections.length > 0">
                                        <div class="overflow-y-auto max-h-60">
                                            <table class="w-full rounded-lg mt-4">
                                                <thead class="w-full">
                                                    <tr class="rounded-t-2xl bg-base-10">
                                                        <th
                                                            class="px-6 flex items-center gap-3 py-3 border-b border-base-20 text-base-70 text-left font-medium text-xs"
                                                        >
                                                            <span
                                                                class="inline-flex items-center gap-1"
                                                                >From
                                                            </span>
                                                        </th>
                                                        <th
                                                            class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-xs"
                                                        >
                                                        To
                                                        </th>
                                                        <th
                                                            class="px-6 py-3 border-b max-w-[461px] text-left border-base-20 text-base-70 font-medium text-xs"
                                                        >
                                                        Type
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
                                                        v-for="(redirect, index) in allBulkImportRedirections"
                                                        :key="index"
                                                    >
                                                        <tr
                                                            class="odd:bg-base-150 rounded-2xl border-b border-base-20 last:border-b-0"
                                                        >
                                                            <td
                                                                class="px-6 py-4 tablet-md:min-w-[300px] tablet-md:max-w-[400px]  relative  text-sm text-base-100 text-left align-middle"
                                                            >
                                                                <span
                                                                    class="inline-block"
                                                                >
                                                                    <a
                                                                        :href="redirect.from"
                                                                        target="_blank"
                                                                        class=" hover:text-primary-100 cursor-pointer"
                                                                    >
                                                                    {{ redirect.from }}
                                                                    </a>
                                                                </span>
                                                            </td>

                                                            <td class="px-6 py-4 text-sm">
                                                                <a
                                                                    :href="redirect.to"
                                                                    target="_blank"
                                                                    class=" hover:text-primary-100 cursor-pointer"
                                                                >
                                                                {{ redirect.to }}
                                                                </a>
                                                            
                                                            </td>
                                                            <td class="px-6 py-4 text-base-60 text-sm">
                                                                
                                                                {{ redirect.type.name  }}
                                                                type
                                                                
                                                            </td>

                                                            <td
                                                                class="px-6 py-4 text-center whitespace-nowrap"
                                                            >
                                                                <span
                                                                    class="inline-block relative group text-base-50 hover:text-alert-red cursor-pointer"
                                                                    @click="removeBulkImportRedirection(index)"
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
                                                            </td>
                                                        </tr>
                                                    </template>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                    

                                     <Button
                                        type="submit"
                                        classes=" gap-2 inline-flex mt-4  text-sm"
                                    >
                                        <span class="inline-flex">
                                            <AddSvg />
                                        </span>
                                        Import
                                    </Button>
                                </form>
                            </div>
                        </div>
                    </Modal>
                </transition>
            </section>
        </main>
    </Layout>
</template>
<style scoped></style>
