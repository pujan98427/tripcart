<script setup lang="ts">

import ArrowLeftSvg from '@/svgs/ArrowLeftSvg.vue';
import HomeSvg from '@/svgs/HomeSvg.vue';
import HorizontalDotSvg from '@/svgs/HorizontalDotSvg.vue';
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";


const pageSelector=[
    {
        label:'home page',
        icon: HomeSvg

    },
    {
        label:'Blog page',
        icon: HomeSvg
    }
 ]
</script>

<template>
    <header
        class="bg-white px-6 py-4 border-b border-base-30 flex sticky top-0 items-center justify-between   z-[9999]"
    >
    <div class="flex items-center gap-4">
        <button class="bg-[#F1F1F1] p-3 rounded-xl">
            <ArrowLeftSvg />
        </button>
        <h1 class="text-sm font-medium ">Travelsaas</h1>
        <span class="text-xs text-alert-green bg-alert-green/10 px-2 py-1 rounded-2xl">
            Customer
        </span>
        <span class="text-base-100">
            <HorizontalDotSvg />
        </span>
    </div>
    <div class="">
        <v-select
        :options="pageSelector"
        class="w-full no-border min-w-[136px]"
        clearable
        placeholder=""
        selectOnTab>
        <template #option="option">
          <span><component :is="option.icon" /> {{ option.label }}</span>
        </template>
        </v-select>
    </div>
    <div class="flex items-center gap-6">
        <button class="hover:text-primary-100">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M1.33331 4.83333H9.66665C12.4281 4.83333 14.6666 7.07191 14.6666 9.83333C14.6666 12.5948 12.4281 14.8333 9.66665 14.8333H1.33331M1.33331 4.83333L4.66665 1.5M1.33331 4.83333L4.66665 8.16667" stroke="currentcolor" stroke-width="1.673" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </button>
        <button class="hover:text-primary-100 disabled:text-base-100/30 !opacity-100" disabled>
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M14.6667 4.83333H6.33335C3.57193 4.83333 1.33335 7.07191 1.33335 9.83333C1.33335 12.5948 3.57193 14.8333 6.33335 14.8333H14.6667M14.6667 4.83333L11.3334 1.5M14.6667 4.83333L11.3334 8.16667" stroke="currentcolor" stroke-width="1.673" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </button>
        <Button class="py-[7px] px-6 shadow-[0px_2px_0px_0px_#FFFFFF52_inset]  group rounded-lg  text-white  border border-[#165EBE]  font-medium transition-all  custom-bg">Save</Button>
    </div>
        
    </header>
</template>
<style>
.custom-bg{
    background: linear-gradient(180deg, #165EBE 0%, #2A85FF 100%);
}
.custom-bg:hover{
    background: linear-gradient(180deg, #1456af 0%, #4d95f4 100%);
}
.no-border ul li{
    display:flex !important;
    gap:8px !important;
    align-items: center;
    
}
.no-border ul li svg{
    display: inline-block;
}
</style>