<script setup>
import GoBackButton from "@/pages/Trips/nav/GoBackButton.vue";
import Layout from "@/layouts/Layout.vue";
import Header from "@/components/Header.vue";
import { useRouter } from "vue-router";
import { onMounted, shallowRef } from "vue";
import BillingSvg from "@/svgs/BillingSvg.vue";
import SubMenuItem from "@/components/SubMenuItem.vue";
import UserEditSvg from "@/svgs/UserEditSvg.vue";
import AccountSettingSvg from "@/svgs/AccountSettingSvg.vue";
import UserCircleSvg from "@/svgs/UserCircleSvg.vue";
import { useGalleryStore } from "@/store/gallery.store.ts";

const store = useGalleryStore();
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
            {
                label: "Translation",
                to: "/account/translation",
            },
        ],
    },
]);

async function initData() {
    await store.dispatchGetGalleryImages();
}

onMounted(() => {
    initData();
});

</script>

<template>
    <div>
        <div class="bg-white min-h-full">
            <Header />
            <main class="">
                <div
                    class="aside-overlay w-[265px] bg-base-10 h-screen fixed top-0 z-[1] left-0 bottom-0"
                ></div>
                <AsideMenu />
                <section
                    class="pl-[298px] flex-1 h-full relative overflow-hidden"
                >
                    <div
                        class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto"
                    >
                        <router-view />
                    </div>
                    <ul class="pb-10 d-menu-list mx-4">
                        <template v-for="(item, i) in model" :key="item">
                            <sub-menu-item v-if="!item.separator" :index="i" :item="item"></sub-menu-item>
                            <li v-if="item.separator" class="menu-separator"></li>
                        </template>
                    </ul>
                </div>
            </aside>
            <section class="pl-[298px] flex-1 h-full relative overflow-hidden">
                <div class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto">
                <router-view/>
                </div>
            </section>
        </main>
    </Layout>
</div>
</template>

<style scoped></style>
