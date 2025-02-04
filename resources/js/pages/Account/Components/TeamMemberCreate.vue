<script setup lang="ts">
import { onBeforeMount, onMounted, PropType, ref } from "vue";
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
import UserCheckSvg from "@/svgs/UserCheckSvg.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import TripSvg from "@/svgs/TripSvg.vue";
import PinSvg from "@/svgs/PinSvg.vue";
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
import FileSvg from "@/svgs/FileSvg.vue";
import {
    Profile,
    UpdateProfileValidation,
    UserAccess,
} from "@/services/account/types";
import { useAccountStore } from "@/store/account.store";
import { createToaster } from "@/toast";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import { useRoute, useRouter } from "vue-router";

const toast = createToaster();
const store = useAccountStore();
const route = useRoute();
const router = useRouter();

const adminAccess = ref(false);
const userAccess = ref<UserAccess>(<UserAccess>{});
const userResponse = ref();
const userData = ref<Profile>(<Profile>{});
const userAgency = ref();
const validationErrors = ref();
const submitting = ref(false);

async function storeUser() {
    submitting.value = true;
    try {
        const formData = {
            ...userData.value,
            permission: userAccess.value,
        };
        const response = await store.dispatchAddAgencyUsers(formData);
        if (response) {
            toast.success(response.data.message);
            userData.value = response.data.data;
            await router.push({
                name: "team-management-edit",
                params: { id: response.data.data.id },
            });
        }
    } catch (error) {
        validationErrors.value = error.response.data.errors;
        toast.error(error.response.data.message);
    } finally {
        submitting.value = false;
    }
}

function setAdminAccess(value: boolean) {
    userAccess.value.admin_access = value;
    adminAccess.value = value;
    if (value === true) {
        userAccess.value.admin_access = true;
        userAccess.value.manage_tours = true;
        userAccess.value.manage_posts = true;
        userAccess.value.manage_pages = true;
    }
}

onBeforeMount(async () => {
    if (route.params.id) {
        userResponse.value = await store.getUserById(route.params.id);
        userData.value = userResponse.value.user;
        userData.value.designation = userResponse.value.userAgency.designation;

        let permission = <UserAccess>{};
        await userResponse.value.permission.map((val) => {
            permission[val.name] = true;
        });
        userAccess.value = permission;
    }
});
</script>

<template>
    <div class=" ">
        <h2 class="text-3xl text-base-90 flex items-center">
            <router-link
                :to="{ name: 'team-management' }"
                class="hover:text-primary-100 border-r border-base-30 mr-4 pr-4"
            >
                <ArrowLeftSvg />
            </router-link>
            {{ route.params.id ? "Update User" : "Add New User" }}
        </h2>
        <p class="text-base-70 text-sm mt-2">
            New user account creation and site access.
        </p>
        <div
            class="border-t border-base-30 my-6 mx-[calc(50%_-_50vw)] w-screen"
        ></div>
        <form class="space-y-6" @submit.prevent="storeUser">
            <div class="flex flex-col md:flex-row gap-4">
                <div class="basis-[248px]">
                    <label for="trip" class="text-sm font-semibold text-base-60"
                        >Basic Information</label
                    >
                </div>
                <div
                    class="flex-1 space-y-6 border border-base-30 p-6 shadow-1 rounded-xl"
                >
                    <div class="">
                        <label
                            for="trip"
                            class="text-sm font-medium text-base-100"
                            >First Name</label
                        >
                        <Input
                            v-model="userData.first_name"
                            type="text"
                            class="mt-1.5"
                            placeholder="Enter first name"
                            name="first_name"
                        />
                    </div>
                    <div class="">
                        <label
                            for="trip"
                            class="text-sm font-medium text-base-100"
                            >Last Name</label
                        >
                        <Input
                            v-model="userData.last_name"
                            type="text"
                            class="mt-1.5"
                            placeholder="Enter last name"
                            name="last_name"
                        />
                    </div>
                    <div class="">
                        <label
                            for="trip"
                            class="text-sm font-medium text-base-100"
                            >Email</label
                        >
                        <Input
                            :disabled="
                                !can('travel_admin') && !can('admin_access')
                            "
                            v-model="userData.email"
                            type="email"
                            class="mt-1.5"
                            placeholder="Enter email address"
                        />
                    </div>
                    <div class="">
                        <label
                            for="trip"
                            class="text-sm font-medium text-base-100"
                            >Designation (Optional)</label
                        >
                        <Input
                            v-model="userData.designation"
                            type="text"
                            class="mt-1.5"
                            placeholder="Enter designation"
                            name="designation"
                        />
                    </div>
                </div>
            </div>
            <!-- form field -->
            <template v-if="can('travel_admin') || can('admin_access')">
                <div class="border-t border-base-30"></div>

                <!-- form field -->
                <div class="flex flex-col md:flex-row gap-4">
                    <div class="basis-[248px]">
                        <label
                            for="trip"
                            class="text-sm font-semibold text-base-60"
                            >Permissions</label
                        >
                    </div>
                    <div
                        class="flex-1 space-y-6 border border-base-30 p-6 shadow-1 rounded-xl"
                    >
                        <div class="">
                            <div class="flex items-center justify-between">
                                <label
                                    for="trip"
                                    class="text-sm inline-flex gap-2 font-medium text-base-100"
                                >
                                    <span class="text-base-50">
                                        <UserCheckSvg />
                                    </span>
                                    Allow Admin Access</label
                                >
                                <SwitchToggle
                                    v-model="userAccess.admin_access"
                                    @update:model-value="setAdminAccess"
                                />
                            </div>

                            <div
                                class="bg-primary-10 rounded-lg text-sm text-base-80 mt-4 px-4 py-2.5"
                            >
                                Enabling this access will provide your team
                                member full access to your site.
                            </div>
                        </div>
                        <div class="flex items-center justify-between">
                            <label
                                for="trip"
                                class="text-sm inline-flex gap-2 font-medium text-base-100"
                            >
                                <span class="text-base-50"><TripSvg /></span>
                                Manage Tours
                            </label>
                            <SwitchToggle
                                v-model="userAccess.manage_tours"
                                :disabled="adminAccess"
                            />
                        </div>
                        <div class="border-t border-base-30"></div>
                        <div class="flex items-center justify-between">
                            <label
                                for="trip"
                                class="text-sm inline-flex gap-2 font-medium text-base-100"
                            >
                                <span class="text-base-50"><PinSvg /></span>
                                Manage Posts
                            </label>
                            <SwitchToggle
                                v-model="userAccess.manage_posts"
                                :disabled="adminAccess"
                            />
                        </div>
                        <div class="border-t border-base-30"></div>
                        <div class="flex items-center justify-between">
                            <label
                                for="trip"
                                class="text-sm inline-flex gap-2 font-medium text-base-100"
                            >
                                <span class="text-base-50"><FileSvg /></span>
                                Manage Pages
                            </label>
                            <SwitchToggle
                                v-model="userAccess.manage_pages"
                                :disabled="adminAccess"
                            />
                        </div>
                    </div>
                </div>
            </template>

            <div class="border-t border-base-30 pb-2"></div>

            <Button type="submit" class="px-6 py-1.5 flex">
                <spinner-svg1 class="mr-1 mt-0.5" v-if="submitting" />
                <span v-if="route.params.id">Update User</span>
                <span v-else>Add New User </span>
            </Button>
        </form>
    </div>
</template>

<style scoped></style>
