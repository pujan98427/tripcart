<script setup lang="ts">
import { onMounted, computed, ref, watch } from "vue";
import { useDebounceFn } from "@vueuse/shared";
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Button from "@/components/Button.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import SearchField from "@/components/SearchField.vue";
import CopySvg from "@/svgs/CopySvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import { useRouter } from "vue-router";
import EditSvg from "@/svgs/EditSvg.vue";
import DeleteModal from "@/components/DeleteModal.vue";
import MultiDelete from "@/components/MultiDelete.vue";
import TableLoader from "@/components/TableLoader.vue";
import EmptyCase from "@/components/EmptyCase.vue";
import { createToaster } from "@/toast";
import { fetchForms, cloneForm, deleteForm, deleteSelectedForms } from "@/services/form";

    const router = useRouter();
    const loading = ref(false);
    const formLists = ref([]);
    const toast = createToaster();
    const searchKey = ref("");
    const showDeleteModal = ref(false);
    const deleteSlug = ref("");
    const isAllSelected = ref(false);
    const selectedForms = ref([]);
    const deleteOption = ref('single');
    onMounted(async () => {
        fetchFormData();
    });

    const fetchFormData = async () => {
        loading.value = true;
        const response = await fetchForms(searchKey.value);
        if(response.data.status === "success"){
            formLists.value = response.data.data;
        }else{
            toast.error(response.data.message);
        }
        loading.value = false;      
    };

    const cloneCustomForm = async (slug: string) => {
        const response = await cloneForm(slug);
        if(response.data.status === "success"){
            formLists.value = response.data.data;
            toast.success(response.data.message);
        }else{
            toast.error(response.data.message);
        }
    };

    function addNewForm() {
        router.push({
            name: "form-create",
        });
    }
    const toggleDeleteModal = (slug) => {
        deleteOption.value = 'single';
        showDeleteModal.value = !showDeleteModal.value;
        deleteSlug.value = slug;
    };
    const confirmDelete = async() => {
        showDeleteModal.value = false;
        if(deleteOption.value == 'multiple'){
            const response = await deleteSelectedForms(selectedForms.value);
            if (response.data.status === "success") {
                toast.success(response.data.message);
                formLists.value = [];
                selectedForms.value = [];
            } else {
                toast.error(response.data.message);
            }            
        }else{
            const response = await deleteForm(deleteSlug.value);
            if (response.data.status === "success") {
                toast.success(response.data.message);
                formLists.value = formLists.value.filter((form) => form.slug !== deleteSlug.value);
            } else {
                toast.error(response.data.message);
            } 
        }        
    };

    const cancelDelete = () => {
        showDeleteModal.value = false;
    };   

    const isAllChecked = computed(() => {
        return selectedForms.value?.length === formLists.value?.length;
    });

    const checkAllTrips = () => {
        isAllSelected.value = !isAllSelected.value;
        if (isAllSelected.value == true) {
            selectedForms.value = formLists.value.map((form) => form.slug);
        } else {
            selectedForms.value = [];
        }
    };

    const toggleMultiDeleteModal = (): void => {
        deleteOption.value = 'multiple';
        showDeleteModal.value = !showDeleteModal.value;
    };
    const cancelDeleteSelected = () => {
        selectedForms.value = [];
        isAllSelected.value = false;
    };


const searchForm = useDebounceFn((event) => { fetchFormData(); },500,{ maxWait: 1500 });    
    
</script>

<template>
    <Layout>
        <Header />
        <AsideMenu />
        <main class="pl-[298px] bg-white min-h-full overflow-hidden">
            <section class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto">
                <div class="flex items-center justify-between">
                    <h2 class="text-3xl">All Forms</h2>

                    <div class="flex items-center gap-4">
                        <SearchField class="max-w-[280px]" placeholder="Search" v-model="searchKey" @input="searchForm"/>
                        <Button classes="py-[11px] gap-2 inline-flex  px-6  text-sm" @click="addNewForm">
                            <span class="inline-flex">
                                <AddSvg />
                            </span>
                            Add New Form
                        </Button>
                    </div>
                </div>
                <div v-if="loading" class="mt-8">
                    <TableLoader />
                </div>
                <div v-if="formLists?.length" class="text-left bg-white mt-8 border border-base-20 rounded-lg small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden">
                    <table class="w-full rounded-lg">
                        <thead class="w-full">
                            <tr class="rounded-t-2xl bg-base-10">
                                <th class="px-6 flex items-center gap-3 py-3 border-b border-base-20 text-base-70 text-left font-medium text-sm">
                                    <span class="inline-flex items-center">
                                        <input class="hidden select-all-checkbox" type="checkbox" id="checkAllForm" :checked="isAllChecked" @click="checkAllTrips" v-model="isAllSelected"/>
                                        <label for="checkAllForm" class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"></label>
                                    </span>
                                    <span class="align-middle inline-flex items-center gap-1">Title</span>
                                </th>
                                <th class="px-6 py-3 border-b max-w-[461px] text-center border-base-20 text-base-70 font-medium text-sm">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="w-full">
                            <tr v-for="(form, index) in formLists" :key="index" class="odd:bg-base-150 rounded-2xl border-b border-base-20 last:border-b-0">
                                <td class="px-6 py-4 w-[200px] md:w-[400px] relative font-medium text-sm text-base-100 text-left align-middle">
                                    <span class="mr-3 inline-block absolute top-2/4 -translate-y-2/4">
                                        <span class="inline-flex items-center">
                                            <input class="hidden simple-checkbox" type="checkbox" :id="form.slug" :value="form.slug" v-model="selectedForms"/>
                                            <label :for="form.slug" class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"></label>
                                        </span>
                                    </span>
                                    <div class="flex items-center pl-8">
                                        <span class="align-middle inline-block overflow-hidden flex-1">
                                            <router-link :to="{ name: 'form-edit', params:{slug:form.slug} }" class="line-clamp-2 hover:text-primary-100">
                                                {{form.title}}
                                            </router-link>
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center w-[200px]">
                                    <span class="space-x-6">
                                        <router-link :to="{ name: 'form-edit', params:{slug:form.slug} }" class="inline-block text-base-50 relative group hover:text-primary-100 cursor-pointer">
                                            <EditSvg />
                                            <span class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]">
                                                <span class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"></span>
                                                Edit
                                            </span>
                                        </router-link>
                                        <span @click.prevent="cloneCustomForm(form.slug)" class="inline-block relative group text-base-50 hover:text-primary-100 cursor-pointer">
                                            <CopySvg />
                                            <span class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]">
                                                <span class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"></span>
                                                Duplicate
                                            </span>
                                        </span>
                                        <button @click.prevent="toggleDeleteModal(form.slug)" class="inline-block relative group text-alert-red hover:text-alert-red/90 cursor-pointer">
                                            <DeleteSvg />
                                            <span class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]">
                                                <span class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"></span>
                                                Delete
                                            </span>
                                        </button>
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                        <transition enter-active-class="transition ease-out duration-100" enter-from-class="transform opacity-0 scale-95" enter-to-class="transform opacity-100 scale-100" leave-active-class="transition ease-in duration-75" leave-from-class="transform opacity-100 scale-100" leave-to-class="transform opacity-0 scale-95">
                            <DeleteModal v-if="showDeleteModal" @confirmDelete="confirmDelete" @cancelDelete="cancelDelete"/>
                        </transition>
                        <transition enter-active-class="transition-all ease duration-200" enter-from-class="opacity-0" enter-to-class="translate-y-0" leave-active-class="transition-all ease duration-200" leave-from-class="translate-y-0" leave-to-class="opacity-0 translate-y-10">
                            <MultiDelete v-if="selectedForms.length > 0" :imageIds="selectedForms" @deleteClicked="toggleMultiDeleteModal" @deleteCancelled="cancelDeleteSelected"></MultiDelete>
                        </transition>
                    </table>
                </div>
                <EmptyCase v-if="!loading && !formLists?.length" title="Currently, there is no form available."></EmptyCase>
            </section>
        </main>
    </Layout>
</template>
