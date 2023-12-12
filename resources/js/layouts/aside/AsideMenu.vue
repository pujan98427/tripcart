<script setup>
import DashboardSvg from "@/svgs/DashboardSvg.vue";
import XDivider from "@/components/XDivider.vue";
import NavLink from "@/layouts/aside/components/NavLink.vue";
</script>

<template>
    <div
        class="aside-overlay w-[280px] bg-white fixed top-0 z-[1] left-0 bottom-0"
    ></div>
    <aside class="d-menu min-w-[280px] w-[280px] bg-white relative z-[9999]">
        <ul class="py-8 d-menu-list">
            <NavLink :to="{ name: 'dashboard' }" label="Dashboard">
                <DashboardSvg />
            </NavLink>
            <XDivider :separator="true" />
        </ul>
    </aside>
</template>
