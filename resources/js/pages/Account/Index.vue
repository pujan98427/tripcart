<script setup>
import GoBackButton from "@/pages/Trips/nav/GoBackButton.vue";
import Layout from "@/layouts/Layout.vue";
import Header from "@/components/Header.vue";
import { useRoute, useRouter } from "vue-router";
import { onMounted, shallowRef } from "vue";
import BillingSvg from "@/svgs/BillingSvg.vue";
import UserEditSvg from "@/svgs/UserEditSvg.vue";
import AccountSettingSvg from "@/svgs/AccountSettingSvg.vue";
import UserCircleSvg from "@/svgs/UserCircleSvg.vue";
import { useAccountStore } from "@/store/account.store";
import ChevronDownSvg from "@/svgs/ChevronDownSvg.vue";

const accountStore = useAccountStore();
const router = useRouter();

const menuItems = shallowRef([
    { type: "Header", label: "Account Setting", icon: UserCircleSvg },
    { type: "ITEM", label: "Personal Info", to: "/account/personal-info", },
    { type: "ITEM", label: "Company Info", to: "/account/company-info", },
    { type: "ITEM", label: "Change Password", to: "/account/change-password", },
    { type: "Header", label: "User Management", icon: UserEditSvg },
    { type: "ITEM", label: "Team Member", to: "/account/team-members", },
    { type: "Header", label: "Billing", icon: BillingSvg },
    { type: "ITEM", label: "Plans", to: "/account/plans", },
    { type: "ITEM", label: "Payment History", to: "/account/payment-history", },
    { type: "Header", label: "Misc Settings", icon: AccountSettingSvg },
    { type: "ITEM", label: "Custom Domain", to: "/account/custom-domain", },
    { type: "ITEM", label: "Translation", to: "/account/translation", },
    { type: "ITEM", label: "Usage", to: "/account/usage", },
]);

const route = useRoute();
const checkActiveRoute = (item) => {
    return route.path === item.to;
};
async function initData() {
    await accountStore.dispatchGetCountries();
    await accountStore.dispatchGetTimezones();
}

onMounted(() => {
    initData();
});
</script>

<template>
    <div>
        <Layout>
            <Header />
            <main class="">
                <div class="aside-overlay w-[265px] h-screen fixed top-0 z-[1] left-0 bottom-0"></div>
                <aside class="w-[265px] fixed top-0 bg-base-10 bottom-0 left-0 z-[9998] border-r border-base-30 transition-all duration-300 ease-in-out">
                    <div class="pt-[104px] h-screen overflow-y-auto small-scroll">
                        <div class="ml-4 pl-4 mr-4 border-b border-base-20 pb-4 mb-3">
                            <GoBackButton @back="router.push({name: 'dashboard'})">Back</GoBackButton>
                        </div>
                        <ul class="pb-10 d-menu-list mx-4 text-sm ">
                            <template v-for="(item, i) in menuItems" :key="item">
                                <li
                                    v-if="item.type === 'Header'"
                                    class="d-menu-list-content relative cursor-pointer font-medium  text-base-50 hyphen">
                                    <div class="layout-menuitem-root-text inline-flex items-center" :class="item.label ? 'px-3 py-3  text-base-50 ' : 'hidden'">

                                    <span class="inline-flex items-center">
                                        <template v-if="item.icon">
                                            <component :is="item.icon" class="text-base-50" />
                                        </template>
                                        <span class="layout-menuitem-text ml-3">{{ item.label }}</span>
                                    </span>
                                    </div>
                                </li>
                                <li v-else class=" mt-[2px]">

                                    <router-link
                                        class="flex items-center gap-4 ml-5 transition-all duration-300 rounded-lg ease-in-out py-2.5 px-3 hover:bg-black/[0.06] group"
                                        :class="[{'active-route bg-black/[0.06] ': checkActiveRoute(item)}]"
                                        tabindex="0"
                                        :to="item.to">
                                    <span class="inline-flex items-center gap-3">
                                        <span class="layout-menuitem-text ml-2">{{ item.label }}</span>
                                    </span>
                                        <span
                                            v-if="item.items"
                                            class="d-menu-toggle layout-submenu-toggler absolute right-0 top-1.5 text-base-100 hover:text-inherit"
                                            :class="[{ ' text-primary-100': checkActiveRoute(item) }]">
                                        <ChevronDownSvg />
                                    </span>
                                    </router-link>
                                </li>

                                <li v-if="item.separator" class="menu-separator"></li>
                            </template>
                        </ul>
                    </div>
                </aside>
                <section class="pl-[265px] flex-1 h-full relative overflow-hidden">
                    <div class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto">
                        <router-view/>
                    </div>
                </section>
            </main>
        </Layout>
    </div>
</template>

<style scoped>

</style>
