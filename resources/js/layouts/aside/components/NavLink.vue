 <script setup>
 import {ref} from 'vue'
 import AppMenuItem from './AppMenuItem.vue';
 import DashboardSvg from "@/svgs/DashboardSvg.vue";
 const model = ref([
    {
        label: 'Home',
        items: [{ label: 'Dashboard', icon: DashboardSvg, to: '/' }]
    },
    {
        label: 'UI Components',
        items: [
            { label: 'Form Layout', icon: DashboardSvg, to: '/uikit/formlayout' },
            { label: 'Input', icon: DashboardSvg, to: '/uikit/input' },
            { label: 'Float Label', icon: DashboardSvg, to: '/uikit/floatlabel' },
            { label: 'Invalid State', icon: DashboardSvg, to: '/uikit/invalidstate' },
            { label: 'Button', icon: DashboardSvg, to: '/uikit/button', class: 'rotated-icon' },
            { label: 'Table', icon: DashboardSvg, to: '/uikit/table' },
            { label: 'List', icon: DashboardSvg, to: '/uikit/list' },
            { label: 'Tree', icon: DashboardSvg, to: '/uikit/tree' },
            { label: 'Panel', icon: DashboardSvg, to: '/uikit/panel' },
            { label: 'Overlay', icon: DashboardSvg, to: '/uikit/overlay' },
            { label: 'Media', icon: DashboardSvg, to: '/uikit/media' },
            { label: 'Menu', icon: DashboardSvg, to: '/uikit/menu', preventExact: true },
            { label: 'Message', icon: DashboardSvg, to: '/uikit/message' },
            { label: 'File', icon: DashboardSvg, to: '/uikit/file' },
            { label: 'Chart', icon: DashboardSvg, to: '/uikit/charts' },
            { label: 'Misc', icon: DashboardSvg, to: '/uikit/misc' }
        ]
    },
    {
        label: 'Prime Blocks',
        items: [
            { label: 'Free Blocks', icon: DashboardSvg, to: '/blocks', badge: 'NEW' },
            { label: 'All Blocks', icon: DashboardSvg, url: 'https://www.primefaces.org/primeblocks-vue', target: '_blank' }
        ]
    },
    {
        label: 'Utilities',
        items: [
            { label: 'PrimeIcons', icon: DashboardSvg, to: '/utilities/icons' },
            { label: 'PrimeFlex', icon: DashboardSvg, url: 'https://www.primefaces.org/primeflex/', target: '_blank' }
        ]
    },
    {
        label: 'Pages',
        icon: DashboardSvg,
        to: '/pages',
        items: [
            {
                label: 'Landing',
                icon: DashboardSvg,
                to: '/landing'
            },
            {
                label: 'Auth',
                icon: DashboardSvg,
                items: [
                    {
                        label: 'Login',
                        icon: DashboardSvg,
                        to: '/auth/login'
                    },
                    {
                        label: 'Error',
                        icon: DashboardSvg,
                        to: '/auth/error'
                    },
                    {
                        label: 'Access Denied',
                        icon: DashboardSvg,
                        to: '/auth/access'
                    }
                ]
            },
            {
                label: 'Crud',
                icon: DashboardSvg,
                to: '/pages/crud'
            },
            {
                label: 'Timeline',
                icon: DashboardSvg,
                to: '/pages/timeline'
            },
            {
                label: 'Not Found',
                icon: DashboardSvg,
                to: '/pages/notfound'
            },
            {
                label: 'Empty',
                icon: DashboardSvg,
                to: '/pages/empty'
            }
        ]
    },
    {
        label: 'Hierarchy',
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
                            { label: 'Submenu 1.1.3', icon: DashboardSvg }
                        ]
                    },
                    {
                        label: 'Submenu 1.2',
                        icon: DashboardSvg,
                        items: [{ label: 'Submenu 1.2.1', icon: DashboardSvg }]
                    }
                ]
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
                            { label: 'Submenu 2.1.2', icon: DashboardSvg }
                        ]
                    },
                    {
                        label: 'Submenu 2.2',
                        icon: DashboardSvg,
                        items: [{ label: 'Submenu 2.2.1', icon: DashboardSvg }]
                    }
                ]
            }
        ]
    },
    {
        label: 'Get Started',
        items: [
            {
                label: 'Documentation',
                icon: DashboardSvg,
                to: '/documentation'
            },
            {
                label: 'Figma',
                url: 'https://www.dropbox.com/scl/fi/bhfwymnk8wu0g5530ceas/sakai-2023.fig?rlkey=u0c8n6xgn44db9t4zkd1brr3l&dl=0',
                icon: DashboardSvg,
                target: '_blank'
            },
            {
                label: 'View Source',
                icon: DashboardSvg,
                url: 'https://github.com/primefaces/sakai-vue',
                target: '_blank'
            },
            {
                label: 'Nuxt Version',
                url: 'https://github.com/primefaces/sakai-nuxt',
                icon: DashboardSvg
            }
        ]
    }
]);
</script>

<template>

    <template v-for="(item, i) in model" :key="item">
            <app-menu-item v-if="!item.separator" :item="item" :index="i"></app-menu-item>
            <li v-if="item.separator" class="menu-separator"></li>
        </template>
        
</template>