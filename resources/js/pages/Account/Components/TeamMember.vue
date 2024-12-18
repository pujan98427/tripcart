<script setup lang="ts">
import SearchField from "@/components/SearchField.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import EditSvg from "@/svgs/EditSvg.vue";
import { useRouter } from "vue-router";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import { onMounted, ref, watch } from "vue";
import { useAccountStore } from "@/store/account.store.js";
import TableLoader from "@/components/TableLoader.vue";
import EmptyCase from "@/components/EmptyCase.vue";
import { useDebounceFn } from "@vueuse/core";
import { computed } from "vue";
import MultiDelete from "@/components/MultiDelete.vue";
import DeleteModal from "@/components/DeleteModal.vue";
import { createToaster } from "@/toast";
import LaravelPagination from "@/components/LaravelPagination.vue";
import { ListRequestPayload } from "@/services/account/types.ts";
import { useAuthStore } from "@/store/useAuthStore";
const router = useRouter();
const store = useAccountStore();
const toast = createToaster();
const showDeleteModal = ref(false);
const deleteId = ref(null);
const loading = ref(false);
const deleteSubmitting = ref(false);
const checkedUsers = ref([]);
const isAllSelected = ref(false);

const authStore = useAuthStore();

const meta = ref<ListRequestPayload>(<ListRequestPayload>{
    page: 1,
    filter: "",
    perPage: 10,
});

async function getUsers(page = 1) {
    meta.value.page = page;
    await init();
}
async function init() {
    loading.value = true;
    await store.dispatchGetAgencyUsers(meta.value);
    await authStore.fetchUser();
    loading.value = false;
}

const checkAllUsers = () => {
    isAllSelected.value = !isAllSelected.value;

    if (isAllSelected.value == true) {
        checkedUsers.value = store.users.data.map((user) => user.id);
    } else {
        checkedUsers.value = [];
    }
};

const isAllChecked = computed(() => {
    return checkedUsers.value.length === store.users?.data.length;
});

const confirmDelete = async () => {
    try {
        deleteSubmitting.value = true;
        let formData;
        if (checkedUsers.value.length > 0) {
            formData = { userId: checkedUsers.value };
        } else {
            formData = { userId: deleteId.value };
        }
        const response = await store.dispatchDeleteAgencyUser(formData);
        if (response) {
            showDeleteModal.value = false;
            checkedUsers.value = [];
            deleteId.value = null;
            toast.success(response.data.message);
            await init();
        }
    } catch (e) {
        toast.error(e.response.data.message);
    } finally {
        deleteSubmitting.value = false;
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

const handleAddUserClick = () => {
    if (!authStore || !authStore.user) {
        toast.error(
            "Authentication store is undefined or user data is missing.",
        );
        return;
    }
    const teamUsedPercentage =
        authStore?.user?.plansAndUsages?.team_used_percentage ?? 0;

    if (teamUsedPercentage >= 100) {
        toast.error("You have exceeded the user limit.");
        return;
    }

    router.push({ name: "team-management-create" });
};

const debounceFn = useDebounceFn(() => {
    init();
}, 500);

onMounted(async () => {
    await init();
});

watch(
    meta,
    () => {
        debounceFn();
    },
    { deep: true },
);
</script>

<template>
    <div class="team-member">
        <div class="flex items-center justify-between">
            <h2 class="inline-flex text-3xl text-base-90 items-center gap-2">
                Team Members
            </h2>

            <div class="flex justify-center items-center gap-3">
                <SearchField v-model="meta.filter" class="max-w-[320px]" />
                <a
                    @click="handleAddUserClick()"
                    class="group relative overflow-hidden rounded border font-medium cursor-pointer transition-all text-white border-primary-100 bg-primary-100 hover:bg-white hover:text-primary-100 hover:border-primary-100 py-[11px] gap-2 inline-flex px-6 text-sm"
                >
                    <span class="inline-flex"><AddSvg /></span>Add User
                </a>
            </div>
        </div>
        <div
            class="border-t border-base-30 my-6 mx-[calc(50%_-_50vw)] w-screen"
        ></div>
        <div class="-mt-6" v-if="loading">
            <TableLoader />
        </div>
        <template v-else>
            <EmptyCase
                v-if="store.users.data?.length < 1"
                title="You haven't added any team members."
            />
            <div
                v-else
                class="text-left bg-white border border-base-20 rounded-lg small-v-scroll max-[1366px]:overflow-x-auto max-[1366px]:overflow-y-hidden"
            >
                <table class="w-full rounded-lg">
                    <thead class="w-full">
                        <tr class="rounded-t-2xl bg-base-10">
                            <th
                                class="px-6 flex items-center gap-3 py-3 border-b border-base-20 text-base-70 text-left font-medium text-sm"
                            >
                                <span class="inline-flex items-center">
                                    <input
                                        id="checkAllUsers"
                                        v-model="isAllSelected"
                                        class="hidden select-all-checkbox"
                                        type="checkbox"
                                        :checked="isAllChecked"
                                        @click="checkAllUsers"
                                    />
                                    <label
                                        for="checkAllUsers"
                                        class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                    ></label>
                                </span>
                                <span class="inline-flex items-center gap-1"
                                    >Users
                                </span>
                            </th>
                            <th
                                class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-sm"
                            >
                                Email
                            </th>
                            <th
                                class="px-6 py-3 border-b max-w-[461px] text-left border-base-20 text-base-70 font-medium text-sm"
                            >
                                Role
                            </th>
                            <th
                                class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-sm"
                            >
                                Date Added
                            </th>
                            <th
                                class="px-6 py-3 border-b border-base-20 text-base-70 text-center font-medium text-sm"
                            >
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="w-full">
                        <div class="" v-if="loading">
                            <TableLoader />
                        </div>
                        <template
                            v-for="(items, index) in store.users.data"
                            :key="index"
                        >
                            <tr
                                class="odd:bg-base-150 rounded-2xl border-b border-base-20 last:border-b-0"
                            >
                                <td
                                    class="px-6 py-4 tablet-md:min-w-[300px] whitespace-nowrap relative font-medium text-sm text-base-100 text-left align-middle"
                                >
                                    <span
                                        class="mr-3 inline-block absolute top-2/4 -translate-y-2/4"
                                    >
                                        <span class="inline-flex items-center">
                                            <input
                                                :id="items.id.toString()"
                                                v-model="checkedUsers"
                                                :value="items.id.toString()"
                                                class="hidden simple-checkbox"
                                                v-if="
                                                    items.user_type !==
                                                    'travel_admin'
                                                "
                                                type="checkbox"
                                            />
                                            <label
                                                v-if="
                                                    items.user_type !==
                                                    'travel_admin'
                                                "
                                                :for="items.id.toString()"
                                                class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                            ></label>
                                        </span>
                                    </span>
                                    <span
                                        class="inline-block overflow-hidden pl-8"
                                    >
                                        <router-link
                                            :to="{
                                                name: 'team-management-edit',
                                                params: { id: items.id },
                                            }"
                                            class="line-clamp-1 hover:text-primary-100 cursor-pointer"
                                        >
                                            {{ items.name }}
                                        </router-link>
                                    </span>
                                </td>

                                <td class="px-6 py-4 text-sm text-base-60">
                                    <span class="whitespace-nowrap">{{
                                        items.email
                                    }}</span>
                                </td>
                                <td class="px-6 py-4 text-sm text-base-60">
                                    <span class="whitespace-nowrap">
                                        {{ items.designation }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-base-60">
                                    <span class="whitespace-nowrap">{{
                                        items.created_at
                                    }}</span>
                                </td>

                                <td
                                    class="px-6 py-4 text-center whitespace-nowrap"
                                >
                                    <span
                                        class="space-x-4"
                                        v-if="
                                            items.user_type !== 'travel_admin'
                                        "
                                    >
                                        <router-link
                                            :to="{
                                                name: 'team-management-edit',
                                                params: { id: items.id },
                                            }"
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
                                        </router-link>

                                        <span
                                            v-if="can('travel_admin')"
                                            class="inline-block relative group text-base-50 hover:text-alert-red cursor-pointer"
                                            @click="toggleDeleteModal(items.id)"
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
                </table>
                <div>
                    <laravel-pagination
                        class="mt-8 border-t border-base-20"
                        :data="store.users"
                        @change-page="getUsers"
                    />
                </div>
            </div>
        </template>

        <DeleteModal
            v-if="showDeleteModal"
            @confirm-delete="confirmDelete"
            @cancel-delete="
                showDeleteModal = false;
                deleteId = null;
            "
        />

        <MultiDelete
            v-if="checkedUsers.length > 0"
            :image-ids="checkedUsers"
            @delete-clicked="toggleDeleteModal"
            @delete-cancelled="cancelDeleteSelected"
        ></MultiDelete>
    </div>
</template>

<style >

</style>
