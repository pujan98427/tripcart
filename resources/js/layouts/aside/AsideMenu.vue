<script setup>
import { ref } from "vue";
import DashboardSvg from "@/svgs/DashboardSvg.vue";
import AppMenuItem from "@/layouts/aside/components/AppMenuItem.vue";

const model = ref([
    {
        label: "Home",
        items: [{ label: "Dashboard", icon: DashboardSvg, to: "/" }],
    },
    {
        label: "Pages",
        icon: DashboardSvg,
        to: "/pages",
        items: [
            {
                label: "Landing",
                icon: DashboardSvg,
                to: "/landing",
            },
            {
                label: "Auth",
                icon: DashboardSvg,
                items: [
                    {
                        label: "Login",
                        icon: DashboardSvg,
                        to: "/auth/login",
                    },
                    {
                        label: "Error",
                        icon: DashboardSvg,
                        to: "/auth/error",
                    },
                    {
                        label: "Access Denied",
                        icon: DashboardSvg,
                        to: "/auth/access",
                    },
                ],
            },
            {
                label: "Crud",
                icon: DashboardSvg,
                to: "/pages/crud",
            },
        ],
    },
    {
        label: "Hierarchy",
        items: [
            {
                label: "Submenu 1",
                icon: DashboardSvg,
                items: [
                    {
                        label: "Submenu 1.1",
                        icon: DashboardSvg,
                        items: [
                            { label: "Submenu 1.1.1", icon: DashboardSvg },
                            { label: "Submenu 1.1.2", icon: DashboardSvg },
                            { label: "Submenu 1.1.3", icon: DashboardSvg },
                        ],
                    },
                    {
                        label: "Submenu 1.2",
                        icon: DashboardSvg,
                        items: [{ label: "Submenu 1.2.1", icon: DashboardSvg }],
                    },
                ],
            },
            {
                label: "Submenu 2",
                icon: DashboardSvg,
                items: [
                    {
                        label: "Submenu 2.1",
                        icon: DashboardSvg,
                        items: [
                            { label: "Submenu 2.1.1", icon: DashboardSvg },
                            { label: "Submenu 2.1.2", icon: DashboardSvg },
                        ],
                    },
                    {
                        label: "Submenu 2.2",
                        icon: DashboardSvg,
                        items: [{ label: "Submenu 2.2.1", icon: DashboardSvg }],
                    },
                ],
            },
        ],
    },
]);
</script>

<template>
    <div class="aside-overlay w-[280px] bg-white fixed top-0 z-[1] left-0 bottom-0"></div>
    <aside class="d-menu min-w-[280px] w-[280px] bg-white relative z-[9999]">
        <ul class="py-8 d-menu-list">

            <template v-for="(item, i) in model" :key="item">
                <app-menu-item v-if="!item.separator" :item="item" :index="i"></app-menu-item>
                <li v-if="item.separator" class="menu-separator"></li>
            </template>
        </ul>
    </aside>
</template>
