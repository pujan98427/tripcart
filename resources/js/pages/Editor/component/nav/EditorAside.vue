<script setup lang="ts">
import HeaderSvg from '@/svgs/HeaderSvg.vue';
import FooterSvg from '@/svgs/FooterSvg.vue';
import BodySvg from '@/svgs/BodySvg.vue';
import SettingSvg from '@/svgs/SettingSvg.vue';
import AddInsideCircleSvg from '@/svgs/AddInsideCircleSvg.vue';
import DeleteSvg from '@/svgs/DeleteSvg.vue';
import DragSvg from '@/svgs/DragSvg.vue';
import ArrowLeftSvg from '@/svgs/ArrowLeftSvg.vue';

const emits = defineEmits(["closeModal"]);

const close = () => {
    return emits("closeModal");
};

</script>

<template>
    <div class="">
        <h2 class="text-xl px-6 py-4">
           <button>
            <ArrowLeftSvg />
           </button> Homepage
        </h2>
        <div class="border-b border-base-20"></div>
        <div class="pt-6">
            <div class="flex items-center justify-between text-sm px-6 ">
                <span class="font-semibold ">
                    Header
                </span>
                <span class="text-base-50">
                    <SettingSvg />
                </span>
            </div>
            <ul class="space-y-2 px-4 py-6">
                <li class="flex items-center justify-between text-sm p-2 rounded-lg hover:bg-[#F1F1F1] group">
                    <span class="flex items-center gap-2">
                        <HeaderSvg />
                        Top Header
                    </span>
                     <span class="text-base-50 group-hover:text-base-100 inline-flex items-center gap-2">
                        <SettingSvg />
                    </span>
                </li>
                <li class="flex items-center justify-between text-sm p-2 rounded-lg hover:bg-[#F1F1F1] group">
                    <span class="flex items-center gap-2">
                        <HeaderSvg />
                        Navigation
                    </span>
                     <span class="text-base-50 group-hover:text-base-100 inline-flex items-center gap-2">
                        <SettingSvg />
                    </span>
                </li>
                <li class="flex items-center justify-between text-sm p-2 rounded-lg text-primary-100 hover:bg-[#F1F1F1] group">
                    <span class="flex items-center gap-2">
                        <AddInsideCircleSvg />
                        Add Predesigned Block
                    </span>
                     <span class="text-base-50 group-hover:text-base-100 inline-flex items-center gap-2">
                         <SettingSvg />
                    </span>
                </li>
            </ul>
        </div>
        <div class="border-b border-base-30" ></div>
        <div class="pt-6">
            <div class="flex items-center justify-between text-sm px-6 ">
                <span class="font-semibold ">
                    Content
                </span>
                <span class="text-base-50">
                    <SettingSvg />
                </span>
            </div>
            <ul class="space-y-2 px-4 py-6">
                <li class="flex items-center justify-between text-sm p-2 rounded-lg hover:bg-[#F1F1F1] group">
                    <span class="flex items-center gap-2">
                        <span class="grid place-items-center w-4  relative">
                            <span class="group-hover:opacity-0 w-full grid transition-all  duration-100 opacity-100 absolute">
                                <BodySvg  />
                            </span>
                            <span class="opacity-0  w-full transition-all grid absolute duration-100 group-hover:opacity-100">
                                <DragSvg /></span> 
                            </span>
                        Featured Services
                    </span>
                    <span class="text-base-50 group-hover:text-base-100 inline-flex items-center gap-2">
                        <DeleteSvg class="invisible opacity-0 group-hover:opacity-100 transition-all duration-100  group-hover:visible" /> <SettingSvg />
                    </span>
                </li>
                <li class="flex items-center justify-between text-sm p-2 rounded-lg hover:bg-[#F1F1F1] group">
                    <span class="flex items-center gap-2">
                        <span class="grid place-items-center w-4  relative">
                            <span class="group-hover:opacity-0 w-full grid transition-all  duration-100 opacity-100 absolute">
                                <BodySvg  />
                            </span>
                            <span class="opacity-0  w-full transition-all grid absolute duration-100 group-hover:opacity-100">
                                <DragSvg /></span> 
                            </span>
                        Trips Collection 1
                    </span>
                     <span class="text-base-50 group-hover:text-base-100 inline-flex items-center gap-2">
                        <DeleteSvg class="invisible opacity-0 group-hover:opacity-100 transition-all duration-100  group-hover:visible" /> <SettingSvg />
                    </span>
                </li>
                <li class="flex items-center justify-between text-sm p-2 rounded-lg hover:bg-[#F1F1F1] group">
                    <span class="flex items-center gap-2">
                        <span class="grid place-items-center w-4  relative">
                            <span class="group-hover:opacity-0 w-full grid transition-all  duration-100 opacity-100 absolute">
                                <BodySvg  />
                            </span>
                            <span class="opacity-0  w-full transition-all grid absolute duration-100 group-hover:opacity-100">
                                <DragSvg /></span> 
                            </span>
                        About
                    </span>
                     <span class="text-base-50 group-hover:text-base-100 inline-flex items-center gap-2">
                        <DeleteSvg class="invisible opacity-0 group-hover:opacity-100 transition-all duration-100  group-hover:visible" /> <SettingSvg />
                    </span>
                </li>
                <li class="flex items-center justify-between text-sm p-2 rounded-lg hover:bg-[#F1F1F1] group">
                    <span class="flex items-center gap-2">
                        <span class="grid place-items-center w-4  relative">
                            <span class="group-hover:opacity-0 w-full grid transition-all  duration-100 opacity-100 absolute">
                                <BodySvg  />
                            </span>
                            <span class="opacity-0  w-full transition-all grid absolute duration-100 group-hover:opacity-100">
                                <DragSvg /></span> 
                            </span>
                        Destinations 1
                    </span>
                     <span class="text-base-50 group-hover:text-base-100 inline-flex items-center gap-2">
                        <DeleteSvg class="invisible opacity-0 group-hover:opacity-100 transition-all duration-100  group-hover:visible" /> <SettingSvg />
                    </span>
                </li>
                <li class="flex items-center justify-between text-sm p-2 rounded-lg hover:bg-[#F1F1F1] group">
                    <span class="flex items-center gap-2">
                        <span class="grid place-items-center w-4  relative">
                            <span class="group-hover:opacity-0 w-full grid transition-all  duration-100 opacity-100 absolute">
                                <BodySvg  />
                            </span>
                            <span class="opacity-0  w-full transition-all grid absolute duration-100 group-hover:opacity-100">
                                <DragSvg /></span> 
                            </span>
                        Trips Collection 2
                    </span>
                     <span class="text-base-50 group-hover:text-base-100 inline-flex items-center gap-2">
                        <DeleteSvg class="invisible opacity-0 group-hover:opacity-100 transition-all duration-100  group-hover:visible" /> <SettingSvg />
                    </span>
                </li>
                <li class="flex items-center justify-between text-sm p-2 rounded-lg hover:bg-[#F1F1F1] group">
                    <span class="flex items-center gap-2">
                        <span class="grid place-items-center w-4  relative">
                            <span class="group-hover:opacity-0 w-full grid transition-all  duration-100 opacity-100 absolute">
                                <BodySvg  />
                            </span>
                            <span class="opacity-0  w-full transition-all grid absolute duration-100 group-hover:opacity-100">
                                <DragSvg /></span> 
                            </span>
                        Activities 1
                    </span>
                     <span class="text-base-50 group-hover:text-base-100 inline-flex items-center gap-2">
                        <DeleteSvg class="invisible opacity-0 group-hover:opacity-100 transition-all duration-100  group-hover:visible" /> <SettingSvg />
                    </span>
                </li>
                <li class="flex items-center justify-between text-sm p-2 rounded-lg hover:bg-[#F1F1F1] group">
                    <span class="flex items-center gap-2">
                        <span class="grid place-items-center w-4  relative">
                            <span class="group-hover:opacity-0 w-full grid transition-all  duration-100 opacity-100 absolute">
                                <BodySvg  />
                            </span>
                            <span class="opacity-0  w-full transition-all grid absolute duration-100 group-hover:opacity-100">
                                <DragSvg /></span> 
                            </span>
                        Call To Action
                    </span>
                     <span class="text-base-50 group-hover:text-base-100 inline-flex items-center gap-2">
                        <DeleteSvg class="invisible opacity-0 group-hover:opacity-100 transition-all duration-100  group-hover:visible" /> <SettingSvg />
                    </span>
                </li>
                <li class="flex items-center justify-between text-sm p-2 rounded-lg hover:bg-[#F1F1F1] group">
                    <span class="flex items-center gap-2">
                        <span class="grid place-items-center w-4  relative">
                            <span class="group-hover:opacity-0 w-full grid transition-all  duration-100 opacity-100 absolute">
                                <BodySvg  />
                            </span>
                            <span class="opacity-0  w-full transition-all grid absolute duration-100 group-hover:opacity-100">
                                <DragSvg /></span> 
                            </span>
                        Gallery
                    </span>
                     <span class="text-base-50 group-hover:text-base-100 inline-flex items-center gap-2">
                        <DeleteSvg class="invisible opacity-0 group-hover:opacity-100 transition-all duration-100  group-hover:visible" /> <SettingSvg />
                    </span>
                </li>
                <li class="flex items-center justify-between text-sm p-2 rounded-lg hover:bg-[#F1F1F1] group">
                    <span class="flex items-center gap-2">
                        <span class="grid place-items-center w-4  relative">
                            <span class="group-hover:opacity-0 w-full grid transition-all  duration-100 opacity-100 absolute">
                                <BodySvg  />
                            </span>
                            <span class="opacity-0  w-full transition-all grid absolute duration-100 group-hover:opacity-100">
                                <DragSvg /></span> 
                            </span>
                        Blog 1
                    </span>
                     <span class="text-base-50 group-hover:text-base-100 inline-flex items-center gap-2">
                        <DeleteSvg class="invisible opacity-0 group-hover:opacity-100 transition-all duration-100  group-hover:visible" /> <SettingSvg />
                    </span>
                </li>
                <li class="flex items-center justify-between text-sm p-2 rounded-lg hover:bg-[#F1F1F1] group">
                    <span class="flex items-center gap-2">
                        <span class="grid place-items-center w-4  relative">
                            <span class="group-hover:opacity-0 w-full grid transition-all  duration-100 opacity-100 absolute">
                                <BodySvg  />
                            </span>
                            <span class="opacity-0  w-full transition-all grid absolute duration-100 group-hover:opacity-100">
                                <DragSvg /></span> 
                            </span>
                        Clients & Partners
                    </span>
                     <span class="text-base-50 group-hover:text-base-100 inline-flex items-center gap-2">
                        <DeleteSvg class="invisible opacity-0 group-hover:opacity-100 transition-all duration-100  group-hover:visible" /> <SettingSvg />
                    </span>
                </li>
          
                <li class="flex items-center justify-between text-sm p-2 rounded-lg text-primary-100 hover:bg-[#F1F1F1] group">
                    <span class="flex items-center gap-2">
                        <AddInsideCircleSvg />
                        Add Predesigned Block
                    </span>
                     <span class="text-base-50 group-hover:text-base-100 inline-flex items-center gap-2">
                        <DeleteSvg class="invisible opacity-0 group-hover:opacity-100 transition-all duration-100  group-hover:visible" /> <SettingSvg />
                    </span>
                </li>
            </ul>
        </div>
        <div class="border-b border-base-30" ></div>
        <div class="pt-6">
            <div class="flex items-center justify-between text-sm px-6 ">
                <span class="font-semibold ">
                    Footer
                </span>
                <span class="text-base-50">
                    <SettingSvg />
                </span>
            </div>
            <ul class="space-y-2 px-4 py-6">
                <li class="flex items-center justify-between text-sm p-2 rounded-lg hover:bg-[#F1F1F1] group">
                    <span class="flex items-center gap-2">
                        <FooterSvg />
                        Top Header
                    </span>
                     <span class="text-base-50 group-hover:text-base-100 inline-flex items-center gap-2">
                        <DeleteSvg class="invisible opacity-0 group-hover:opacity-100 transition-all duration-100  group-hover:visible" /> <SettingSvg />
                    </span>
                </li>
                <li class="flex items-center justify-between text-sm p-2 rounded-lg hover:bg-[#F1F1F1] group">
                    <span class="flex items-center gap-2">
                        <FooterSvg />
                        Info Footer
                    </span>
                     <span class="text-base-50 group-hover:text-base-100 inline-flex items-center gap-2">
                        <DeleteSvg class="invisible opacity-0 group-hover:opacity-100 transition-all duration-100  group-hover:visible" /> <SettingSvg />
                    </span>
                </li>
                <li class="flex items-center justify-between text-sm p-2 rounded-lg text-primary-100 hover:bg-[#F1F1F1] group" @click="showBlockPanel">
                    <span class="flex items-center gap-2">
                        <AddInsideCircleSvg />
                        Bottom Footer
                    </span>
                     <span class="text-base-50 group-hover:text-base-100 inline-flex items-center gap-2">
                        <DeleteSvg class="invisible opacity-0 group-hover:opacity-100 transition-all duration-100  group-hover:visible" /> <SettingSvg />
                    </span>
                </li>
            </ul>
        </div>
    </div>
</template>
