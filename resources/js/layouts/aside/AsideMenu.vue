<script setup>
import { ref } from 'vue';
import DashboardSvg from '@/svgs/DashboardSvg.vue';
import TripSvg from '@/svgs/TripSvg.vue';
import AppMenuItem from '@/layouts/aside/components/AppMenuItem.vue';
import SiteBranding from '@/components/SiteBranding.vue';

const model = ref([
    // {
    //     label: "Home",
    //     items: [{ label: "Dashboard", icon: DashboardSvg, to: "/" }],
    // },
    {
       
       items: [{ label: "Dashboard", icon: DashboardSvg, to: "/" }],
      
   },
    {
        label: '',
        items: [
            {
                label: 'Trips',
                icon: TripSvg,
                items: [
                    {
                        label: 'All Trips',
                        icon: DashboardSvg,
                        to: '/trips',
                    },
                    {
                        label: 'Add New',
                        icon: DashboardSvg,
                        to: 'trips/create',
                    },

                    {
                        label: 'Destination',
                        icon: DashboardSvg,
                        to: '/trip-destinations',
                    },
                    {
                        label: 'Activities',
                        icon: DashboardSvg,
                        to: '/trip-activities',
                    },
                ],
            },
            {
                label: 'Crud',
                icon: DashboardSvg,
                to: '/pages/crud',
            },
        ],
    },
    {
        label: 'Hierarchy',
        icon: DashboardSvg,
        items: [
            {
                label: 'Submenu 1',
                icon: DashboardSvg,
                items: [
                    {
                        label: 'Submenu 1.1',
                        icon: DashboardSvg,
                        items: [
                            { label: 'Submenu 1.1.1', icon: DashboardSvg },
                            { label: 'Submenu 1.1.2', icon: DashboardSvg },
                            { label: 'Submenu 1.1.3', icon: DashboardSvg },
                        ],
                    },
                    {
                        label: 'Submenu 1.2',
                        icon: DashboardSvg,
                        items: [{ label: 'Submenu 1.2.1', icon: DashboardSvg }],
                    },
                ],
            },
            {
                label: 'Submenu 2',
                icon: DashboardSvg,
                items: [
                    {
                        label: 'Submenu 2.1',
                        icon: DashboardSvg,
                        items: [
                            { label: 'Submenu 2.1.1', icon: DashboardSvg },
                            { label: 'Submenu 2.1.2', icon: DashboardSvg },
                        ],
                    },
                    {
                        label: 'Submenu 2.2',
                        icon: DashboardSvg,
                        items: [{ label: 'Submenu 2.2.1', icon: DashboardSvg }],
                    },
                ],
            },
        ],
    },
    {
        label: '',
        items:[
            {
                label: 'Settings',
                icon: '',
                items: [{
                    label: 'Permalink',
                    icon: '',
                    to: '/settings/permalink',
                }],
            }
        ],
    }
]);
</script>

<template>
    <div
        class="aside-overlay w-[280px] bg-white fixed top-0 z-[1] left-0 bottom-0"
    ></div>
    <aside class="d-menu min-w-[280px] w-[280px] bg-white relative z-[9999]">
        <SiteBranding :location="{ name: 'dashboard' }" class="max-w-[200px] pt-6 px-6" />
        <ul class="py-10 d-menu-list mx-2">
            <template v-for="(item, i) in model" :key="item">
                <app-menu-item
                    v-if="!item.separator"
                    :item="item"
                    :index="i"
                ></app-menu-item>
                <li v-if="item.separator" class="menu-separator"></li>
            </template>
        </ul>
    </aside>
</template>
