<script setup lang="ts">
import { ref } from 'vue';
import YoutubeSvg from '@/svgs/YoutubeSvg.vue';
import Avatar from './Avatar.vue';
import SiteBranding from '@/components/SiteBranding.vue';
import AuthorWebsite from '@/components/AuthorWebsite.vue';
import ExternalLink from '@/components/ExternalLink.vue';


</script>

<template>
    <header
        class="bg-extraPrimary-100 px-8 py-2 flex sticky top-0 items-center justify-between   z-[9999]"
    >
    <SiteBranding
            :location="{ name: 'dashboard' }"
            class="max-w-[120px] "
            white
        />
        <div class="flex items-center gap-6">
            <!-- <a href="https://youtu.be/eQdF8JMCYWo?t=12" target="_blank" class="inline-flex  items-center gap-3  text-sm text-white hover:opacity-75">
                <YoutubeSvg />
                Video Tutorial
            </a> -->
           <AuthorWebsite />
           <ExternalLink />
            <Avatar />
        </div>
        
    </header>
</template>
