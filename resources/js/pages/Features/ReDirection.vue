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
import { ref, onMounted, computed } from "vue";
import {
    getFeature,
    storeFeature,
    deleteMultiRedirection,
} from "@/services/features/index.ts";
import { createToaster } from "@/toast";

const currentIndex = ref(0);
const toast = createToaster();
const redirection = ref({
    from: "",
    to: "",
    type: "",
});
const showDeleteModal = ref(false);
const isAllSelected = ref(false);
const addBtnLabel = ref("Add Redirection");

const redirectionValidation = ref({
    from: [],
    to: [],
    type: [],
});

const allRedirections = ref([]);
const redirectionTypes = [
    { name: "301 - Permanent Redirect", value: "301" },
    { name: "302 - Temporary Redirect", value: "302" },
    { name: "303 - See Other", value: "303" },
    { name: "307 - Temporary Redirect", value: "307" },
    { name: "308 - Permanent Redirect", value: "308" },
];
const checkedIndex = ref([]);

onMounted(() => {
    getRedirections();
});

async function getRedirections() {
    try {
        const response = await getFeature();
        allRedirections.value = response.data.redirection ?? allRedirections.value;
        currentIndex.value = allRedirections.value.length;
    } catch (error) {}
}

const resetData = () => {
    redirection.value = {
        from: "",
        to: "",
        type: "",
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
    if (!redirection.value.from) {
        redirectionValidation.value.from = ["The from field is required"];
        return;
    }
    try {
        const response = await storeFeature({
            redirection: redirection.value,
        });
        checkIndex();
        allRedirections.value[currentIndex.value] = redirection.value;
        currentIndex.value = allRedirections.value.length;
        if(addBtnLabel.value === "Add Redirection"){
            toast.success("Saved successfully");
        } else{
            toast.success("Updated successfully");
        }
        resetData();
    } catch (error) {
        if(error.response.status === 422) {
            redirectionValidation.value.from = ["The same from url cannot be used for multiple redirections"];
        }
        toast.error("Error while adding redirection");
    }
}

const checkIndex = () => {
    allRedirections.value.map((redirect) => {
        if(redirect.from === redirection.value.from ){
            currentIndex.value = allRedirections.value.indexOf(redirect);
        }
    });
};

const updateRedirectionData = (index) => {
    addBtnLabel.value = "Update Redirection";
    redirection.value = allRedirections.value[index];
};

async function deleteMultipleRedirection() {
    let multiRedirects = [];
    checkedIndex.value.forEach((index) => {
        multiRedirects.push(allRedirections.value[index].from);
    });
    try {
        const response = await deleteMultiRedirection(multiRedirects);
        checkedIndex.value.sort((a, b) => b - a).forEach((index) => {
            allRedirections.value.splice(index, 1);
        });
        resetData();
        currentIndex.value = allRedirections.value.length;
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
    currentIndex.value = allRedirections.value.length;
    isAllSelected.value = false;
    checkedIndex.value = [];
};

const checkAllRedirections = () => {
    isAllSelected.value = !isAllSelected.value;

    if (isAllSelected.value == true) {
        checkedIndex.value = allRedirections.value.map((redirect, index) => index);
    } else {
        checkedIndex.value = [];
    }
};

const isAllChecked = computed(() => {
    return checkedIndex.value.length === allRedirections.value?.length;
});

const cancelDeleteSelected = () => {
    checkedIndex.value = [];
    isAllSelected.value = false;
};

</script>

<template>
    <Layout>
        <Header />
        <main class="">
            <AsideMenu />
            <section class="pl-[298px] overflow-hidden">
                <div class="max-w-[1200px] over px-8 py-4 bg-white ml-auto 2xl:mx-auto">
                    <div class="">
                        <GoBackButton @back="router.push({ name: 'features' })"
                            >Back to Features</GoBackButton
                        >
                        <div
                            class="border-t border-base-30 mt-4 mb-6 mx-[calc(50%_-_50vw)] w-screen"
                        ></div>
                        <h2 class="text-3xl text-base-90">Add New Redirection</h2>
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
                        <EmptyCase v-if="allRedirections.length < 1" title="No Redirections"/>
                        <template v-else>
                            <h2 class="text-3xl">Redirections</h2>
                            <p class="text-base-70 text-sm mt-2">
                                Ensuring Seamless Navigation with URL Forwarding
                            </p>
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
                                            v-for="(redirect, index) in allRedirections"
                                            :key="index"
                                        >
                                            <tr
                                                class="odd:bg-base-150 rounded-2xl border-b border-light last:border-b-0"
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
                                                            class=" hover:text-primary-100 cursor-pointer"
                                                        >
                                                        {{ redirect.from }}
                                                        </a>
                                                    </span>
                                                </td>

                                                <td class="px-6 py-4 text-sm">
                                                    <a
                                                        :href="redirect.to"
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
                                                                class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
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
                        </template>

                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>
<style scoped></style>
