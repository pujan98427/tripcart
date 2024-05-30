<script setup lang="ts">
import SearchField from "@/components/SearchField.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import EditSvg from "@/svgs/EditSvg.vue";
import ArrowDownSvg from "@/svgs/ArrowDownSvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import { onMounted, ref, watch } from "vue";
import { useAccountStore } from "@/store/account.store.js";
import TableLoader from "@/components/TableLoader.vue";
import EmptyCase from "@/components/EmptyCase.vue";
import { useDebounceFn } from "@vueuse/core";
import { computed } from "@vue/reactivity";
import MultiDelete from "@/components/MultiDelete.vue";
import DeleteModal from "@/components/DeleteModal.vue";
import { createToaster } from "@/toast";

const store = useAccountStore();
const toast = createToaster();
const showDeleteModal = ref(false);
const deleteId = ref(null);
const loading = ref(false);
const filter = ref("");
const checkedUsers = ref([]);
const isAllSelected = ref(false);

async function init(){
    loading.value = true;
    await store.dispatchGetAgencyUsers(filter.value, 10);
    loading.value = false;
}

const checkAllUsers = () => {
    isAllSelected.value = !isAllSelected.value;

    if (isAllSelected.value == true) {
        checkedUsers.value = store.users.map((user) => user.id);
    } else {
        checkedUsers.value = [];
    }
};

const isAllChecked = computed(() => {
    return checkedUsers.value.length === store.users?.length;
});

const confirmDelete = async() => {
    let formData;
    if (checkedUsers.value.length > 0) {
        formData = { userId: checkedUsers.value };
    } else {
        formData = { userId: deleteId.value };
    }
    const response = await store.dispatchDeleteAgencyUser(formData)
    if (response){
        showDeleteModal.value = false;
        toast.success(response.data.message);
        await store.dispatchGetAgencyUsers(filter.value, 10);
    }
};

const toggleDeleteModal = (id) => {
    showDeleteModal.value = !showDeleteModal.value;
    deleteId.value = id;
};
const cancelDeleteSelected = () => {
    checkedUsers.value = [];
    isAllSelected.value = false;
};

const debounceFn = useDebounceFn(() => {
    init();
}, 500);

onMounted( () => {
    init();
});

watch(
    filter,
    () => {debounceFn();},
    { deep: true, },
);
</script>

<template>
    <div>
        <div class="flex items-center justify-between">
            <h2 class="inline-flex text-2xl text-base-90 items-center gap-2">
                Team Members
            </h2>

            <div class="flex justify-center items-center gap-3">
                <SearchField v-model="filter" class="max-w-[320px]"/>
                <router-link :to="{name: 'team-management-create',}" class="group relative overflow-hidden rounded-lg border font-medium transition-all text-white border-primary-100 bg-primary-100 hover:bg-white hover:text-primary-100 hover:border-primary-100 py-[11px] gap-2 inline-flex px-6 text-sm">
                    <span class="inline-flex"><AddSvg /></span>Add User
                </router-link>
            </div>
        </div>
        <div class="border-b border-base-30 my-6"></div>
        <div v-if="loading" class="mt-8">
            <TableLoader />
        </div>
        <template v-else>
            <EmptyCase v-if="store.users.length < 1 && !loading" title="Data not available"/>
            <div v-else class="text-left bg-white border border-base-20 rounded-lg small-v-scroll max-[1366px]:overflow-x-auto max-[1366px]:overflow-y-hidden">
                <table class="w-full rounded-lg">
                    <thead class="w-full">
                    <tr class="rounded-t-2xl bg-base-10">
                        <th class="px-6 flex items-center gap-3 py-3 border-b border-base-20 text-base-70 text-left font-medium text-xs">
                    <span class="inline-flex items-center">
                         <input
                             class="hidden select-all-checkbox"
                             type="checkbox"
                             id="checkAllUsers"
                             :checked="isAllChecked"
                             @click="checkAllUsers"
                             v-model="isAllSelected"
                         />
                        <label for="checkAllUsers" class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"></label>
                    </span>
                            <span class="inline-flex items-center gap-1">Users
                        <span class="inline-block transition-all"><ArrowDownSvg /></span>
                    </span>
                        </th>
                        <th class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-xs">Email</th>
                        <th class="px-6 py-3 border-b max-w-[461px] text-left border-base-20 text-base-70 font-medium text-xs">Role</th>
                        <th class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-xs">Date Added</th>
                        <th class="px-6 py-3 border-b border-base-20 text-base-70 text-center font-medium text-xs">Actions</th>
                    </tr>
                    </thead>
                    <tbody class="w-full">
                    <template v-for="(items, index) in store.users" :key="index">
                        <tr class="odd:bg-base-150 rounded-2xl border-b border-light last:border-b-0">
                            <td class="px-6 py-4 tablet-md:min-w-[300px] whitespace-nowrap relative font-medium text-sm text-base-100 text-left align-middle">
                                <span class="mr-3 inline-block absolute top-2/4 -translate-y-2/4">
                                    <span class="inline-flex items-center">
                                        <input :id="items.id.toString()" v-model="checkedUsers" :value="items.id.toString()" class="hidden simple-checkbox" type="checkbox" />
                                        <label :for="items.id.toString()" class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"></label>
                                    </span>
                                </span>
                                <span class="inline-block overflow-hidden pl-8">
                                    <router-link :to="{name: 'team-management-edit', params:{id: items.id}}" class="line-clamp-1 hover:text-primary-100 cursor-pointer">
                                       {{ items.name }}
                                    </router-link>
                                </span>
                            </td>

                            <td class="px-6 py-4 text-sm text-base-60">
                                <span class="whitespace-nowrap">{{ items.email }}</span>
                            </td>
                            <td class="px-6 py-4 text-sm text-base-60">
                                <span class="whitespace-nowrap"> {{ items.user_type.toUpperCase() }} </span>
                            </td>
                            <td class="px-6 py-4 text-sm text-base-60">
                                <span class="whitespace-nowrap">{{ items.created_at }}</span>
                            </td>

                            <td class="px-6 py-4 text-center whitespace-nowrap">
                        <span class="space-x-4">
                            <router-link :to="{name: 'team-management-edit', params:{id: items.id}}" class="inline-block text-base-50 relative group hover:text-primary-100 cursor-pointer">
                                <EditSvg />
                                <span class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]">
                                    <span class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"></span>
                                    Edit
                                </span>
                            </router-link>

                            <span @click="toggleDeleteModal(items.id)" class="inline-block relative group text-base-50 hover:text-alert-red cursor-pointer">
                                <DeleteSvg />
                                <span class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]">
                                    <span class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"></span>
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
                        @confirmDelete="confirmDelete"
                        @cancelDelete="showDeleteModal = false; deleteId = null;"
                    />

                    <MultiDelete
                        v-if="checkedUsers.length > 0"
                        :imageIds="checkedUsers"
                        @deleteClicked="toggleDeleteModal"
                        @deleteCancelled="cancelDeleteSelected"
                    ></MultiDelete>
                </table>
            </div>
            <div class="mt-8">
                <Pagination :meta="''" :class="'pb-0'" :links="''"></Pagination>
            </div>
        </template>
    </div>
</template>

<style scoped></style>
