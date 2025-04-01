<script setup>
import GoBackButton from "@/pages/Trips/nav/GoBackButton.vue";
import Header from "@/components/Header.vue";
import { useRoute, useRouter } from "vue-router";
import { getCurrentInstance, onMounted, shallowRef } from "vue";
import BillingSvg from "@/svgs/BillingSvg.vue";
import UserEditSvg from "@/svgs/UserEditSvg.vue";
import AccountSettingSvg from "@/svgs/AccountSettingSvg.vue";
import UserCircleSvg from "@/svgs/UserCircleSvg.vue";
import { useAccountStore } from "@/store/account.store";
import ChevronDownSvg from "@/svgs/ChevronDownSvg.vue";
import { useAuthStore } from "@/store/useAuthStore";


const accountStore = useAccountStore();
const router = useRouter();
const { proxy } = getCurrentInstance();
const menuItems = shallowRef([]);

const allMenuItems = [
    { type: "Header", label: "Account Setting", icon: UserCircleSvg },
    {
        type: "ITEM",
        label: "Personal Info",
        to: { name: "personal-info" },
    },
    {
        type: "ITEM",
        label: "Company Info",
        to: { name: "company-info" },
        permission: "admin_access | travel_admin",
    },
    { type: "ITEM", label: "Change Password", to: { name: "change-password" } },
    {
        type: "Header",
        label: "User Management",
        icon: UserEditSvg,
        permission: "admin_access | travel_admin",
    },
    {
        type: "ITEM",
        label: "Team Member",
        to: { name: "team-management" },
        permission: "admin_access | travel_admin",
    },
    {
        type: "Header",
        label: "Billing",
        icon: BillingSvg,
        permission: "admin_access | travel_admin",
    },
    {
        type: "ITEM",
        label: "Plans",
        to: { name: "plans" },
        permission: "admin_access | travel_admin",
    },
    {
        type: "ITEM",
        label: "Payment History",
        to: { name: "payment-history" },
        permission: "admin_access | travel_admin",
    },
    {
        type: "Header",
        label: "Misc Settings",
        icon: AccountSettingSvg,
        permission: "admin_access | travel_admin",
    },
    {
        type: "ITEM",
        label: "Usage",
        to: { name: "accountUsage" },
        permission: "admin_access | travel_admin",
    },
    {
        type: "ITEM",
        label: "Cache Settings",
        to: { name: "cache-settings" },
        permission: "admin_access | travel_admin",
    },
];

const route = useRoute();
const checkActiveRoute = (item) => {
    return route.name === item.to?.name;
};
async function initData() {
    await accountStore.dispatchGetCountries();
    await accountStore.dispatchGetLanguages();
    await accountStore.dispatchGetTimezones();
    await accountStore.dispatchGetAgencyProfile();
}

const initializeMenuItems = async () => {
    menuItems.value = allMenuItems.filter((item) => {
        if (item.type !== "DIVIDER" && item.permission) {
            return proxy.can(item.permission.toString());
        }
        return true;
    });
};
onMounted(() => {
    initData();
    initializeMenuItems();
});
const useAuth = useAuthStore();

</script>

<template>
    <Header />
    <div
        class="aside-overlay w-[265px] h-screen fixed top-0 z-[1] left-0 bottom-0"
    ></div>
    <aside
        v-if="useAuth.user?.is_subscribed || useAuth.user?.trial_remaining_days > 0"
        class="w-[265px] fixed top-0 bg-base-10 bottom-0 left-0 z-[9998] border-r border-base-30 transition-all duration-300 ease-in-out"
    >
        <div class="pt-24 h-screen overflow-y-auto small-scroll">
            <div class="ml-4 pl-4 mr-4 border-b border-base-20 pb-4 mb-3">
                <GoBackButton @back="router.push({ name: 'dashboard' })"
                    >Back</GoBackButton
                >
            </div>
            <ul class="pb-10 d-menu-list mx-4 text-sm">
                <template v-for="(item, i) in menuItems" :key="i">
                    <li
                        v-if="item.type === 'Header'"
                        class="d-menu-list-content relative cursor-pointer font-medium text-base-50 hyphen"
                    >
                        <div
                            class="layout-menuitem-root-text inline-flex items-center"
                            :class="
                                item.label
                                    ? 'px-3 py-3  text-base-50 '
                                    : 'hidden'
                            "
                        >
                            <span class="inline-flex items-center">
                                <template v-if="item.icon">
                                    <component
                                        :is="item.icon"
                                        class="text-base-50"
                                    />
                                </template>
                                <span class="layout-menuitem-text ml-3">{{
                                    item.label
                                }}</span>
                            </span>
                        </div>
                    </li>
                    <li v-else class="mt-[2px]">
                        <router-link
                            class="flex items-center gap-4 ml-5 transition-all font-medium duration-300 rounded-lg ease-in-out py-2.5 px-3 hover:bg-primary-20 group"
                            :class="[
                                {
                                    'active-route bg-primary-20 ':
                                        checkActiveRoute(item),
                                },
                            ]"
                            tabindex="0"
                            :to="item.to"
                        >
                            <span class="inline-flex items-center gap-3">
                                <span class="layout-menuitem-text ml-2">{{
                                    item.label
                                }}</span>
                            </span>
                            <span
                                v-if="item.items"
                                class="d-menu-toggle layout-submenu-toggler absolute right-0 top-1.5 text-base-100 hover:text-inherit"
                                :class="[
                                    {
                                        ' text-primary-100':
                                            checkActiveRoute(item),
                                    },
                                ]"
                            >
                                <ChevronDownSvg />
                            </span>
                        </router-link>
                    </li>

                    <li v-if="item.separator" class="menu-separator"></li>
                </template>
            </ul>
        </div>
    </aside>
    <main 
        class="bg-white min-h-full overflow-x-clip"
        :class="{ 'pl-[265px]': useAuth.user?.is_subscribed || useAuth.user?.trial_remaining_days > 0 }"
    >
        <section class="flex-1 h-full relative">
            <div class="max-w-[1139px] p-8 bg-white mx-auto">
                <router-view />
            </div>
        </section>
    </main>
</template>

<style scoped></style>
