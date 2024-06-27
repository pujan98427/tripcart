<script setup>
import GoBackButton from "@/pages/Trips/nav/GoBackButton.vue";
import { useRouter } from "vue-router";
import { shallowRef } from "vue";
import BillingSvg from "@/svgs/BillingSvg.vue";
import SubMenuItem from "./SubMenuItem.vue";
import UserEditSvg from "@/svgs/UserEditSvg.vue";
import AccountSettingSvg from "@/svgs/AccountSettingSvg.vue";
import UserCircleSvg from "@/svgs/UserCircleSvg.vue";

const router = useRouter();
const model = shallowRef([
    {
        label: "Account Setting",
        icon: UserCircleSvg,
        items: [
            {
                label: "Personal Info",
                to: "/account/personal-info",
            },

            {
                label: "Company Info",
                to: "/account/company-info",
            },
            {
                label: "Change Password",
                to: "/account/change-password",
            },
        ],
    },
    {
        label: "User Management",
        icon: UserEditSvg,
        items: [
            {
                label: "Team Member",
                to: "/account/team-members",
            },
        ],
    },
    {
        label: "Billing",
        icon: BillingSvg,
        items: [
            {
                label: "Plans",
                to: "/account/plans",
            },
            {
                label: "Payment History",
                to: "/account/payment-history",
            },
        ],
    },
    {
        label: "Misc Settings",
        icon: AccountSettingSvg,
        items: [
            {
                label: "Custom Domain",
                to: "/account/custom-domain",
            },
            // {
            //     label: "Translation",
            //     to: "/account/translation",
            // },
        ],
    },
]);
</script>

<template>
    <aside
        class="w-[265px] fixed top-0 bg-base-20 bottom-0 left-0 z-[9998] border-r border-base-30 transition-all duration-300 ease-in-out"
    >
        <div class="pt-[104px] h-screen overflow-y-auto small-scroll  px-6">
            <div class="">
                <GoBackButton @back="router.push({ name: 'dashboard' })" />
            </div>
            <div class="border-b border-base-30 mt-5 mb-3"></div>
            <ul class="pb-10 d-menu-list [&>*:not(:first-child)]:mt-2 text-sm">
                <template v-for="(item, i) in model" :key="item">
                    <sub-menu-item
                        v-if="!item.separator"
                        :index="i"
                        :item="item"
                    ></sub-menu-item>
                    <li v-if="item.separator" class="menu-separator"></li>
                </template>
            </ul>
        </div>
    </aside>
</template>
