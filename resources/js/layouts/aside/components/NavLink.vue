<script setup>
import { shallowRef } from "vue";
import AppMenuItem from "./AppMenuItem.vue";
import DashboardSvg from "@/svgs/DashboardSvg.vue";
const model = shallowRef([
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
    <template v-for="(item, i) in model" :key="item">
        <app-menu-item
            v-if="!item.separator"
            :item="item"
            :index="i"
        ></app-menu-item>
        <li v-if="item.separator" class="menu-separator"></li>
    </template>
</template>
