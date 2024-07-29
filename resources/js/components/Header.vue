<script setup lang="ts">
import { ref } from 'vue';
import YoutubeSvg from '@/svgs/YoutubeSvg.vue';
import Avatar from './Avatar.vue';
import SiteBranding from '@/components/SiteBranding.vue';
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";
const selectWebsite= ref("");
const website= ref([
    { label: "English" ,
        slug:"en"
    },
    { label: "Spanish",
        slug:"es"
     },
    { label: "French",
        slug:"fr"
     },
]);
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
        <div class="flex items-center gap-6">
            <button class="inline-flex items-center gap-3 text-sm text-white hover:opacity-75">
                <YoutubeSvg />
                Video Tutorial
            </button>
            <div class="">
                <!-- <select class="sass-ui [background-image:linear-gradient(0deg,_rgba(0,_0,_0,_0.24)_0%,_rgba(0,_0,_0,_0.24)_100%)] rounded-full px-4 py-3" >
                    <option>English</option>
                    <option>Spanish</option>
                    <option>French</option>
                </select> -->
                <v-select
                    v-model="selectWebsite"
                    :options="website"
                    class="w-full max-w-[250px] text-sm"
                    placeholder="Visit Website"
                   
                >
                   
                </v-select>
            </div>
            <Avatar />
        </div>
        
    </header>
</template>
