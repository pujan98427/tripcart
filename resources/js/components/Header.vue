<script setup lang="ts">
import Avatar from './Avatar.vue';
import SiteBranding from '@/components/SiteBranding.vue';
</script>

<template>
    <header
        class="bg-extraPrimary-100 px-8 py-4 flex sticky top-0 items-center justify-between   z-[9999]"
    >
    <SiteBranding
            :location="{ name: 'dashboard' }"
            class="max-w-[200px] "
            white
        />
            <Avatar />
        
    </header>
</template>
