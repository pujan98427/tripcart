<script setup lang="ts">
import Avatar from "./Avatar.vue";
import SiteBranding from "@/components/SiteBranding.vue";
</script>

<template>
    <header
        class="bg-primary-100 px-8 py-[13px] flex items-center justify-between relative z-[9999]"
    >
        <SiteBranding :location="{ name: 'dashboard' }" white />
        <div class="">
            <Avatar />
        </div>
    </header>
</template>