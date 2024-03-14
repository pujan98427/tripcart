<script setup>
import AddSvg from '@/svgs/AddSvg.vue';
import CopySvg from '@/svgs/CopySvg.vue';
import DeleteSvg from '@/svgs/DeleteSvg.vue';
import EditSvg from '@/svgs/EditSvg.vue';
import ChevronRightDoubleSvg from '@/svgs/ChevronRightDoubleSvg.vue';

</script>
<template>
      <section class="relative group z-[9999]">
        <div class="hidden group-focus-visible:block group-hover:block group-focus-within:block  group-target:block absolute top-0  left-0 right-0 bottom-0 after:content-[''] after:absolute  after:left-0.5 after:right-0.5 after:top-0.5 after:bottom-0.5 after:outline  after:outline-[3px] after:outline-primary-1003 after:outline-primary-100 after:animate-[customizer-pointer_0.75s] ">
            <span class="bg-primary-100 py-1.5 text-sm px-3 rounded-t z-[1] text-white rounded-br absolute -top-[33px]"> section Name</span>
            <span class="absolute -top-2.5 left-2/4 -translate-x-2/4 z-[2]"><button class="  bg-primary rounded-full  text-white hover:text-white/80 flex items-center justify-center w-5 h-5"> <AddSvg class="w-4 h-4" /> </button> </span>
           <span class="absolute -bottom-2.5 left-2/4 -translate-x-2/4 z-[2]"><button class="  bg-primary rounded-full  text-white hover:text-white/80 flex items-center justify-center w-5 h-5"> <AddSvg class="w-4 h-4" /> </button> </span>
            <div class=" absolute top-0 left-2/4 -translate-x-2/4 z-[1] ">                                                                                                                                                                                                                                                                                                                                                                                          
                <ul class=" h-9 px-4 py-1  text-white bg-alert-yellow rounded-b-lg flex items-center gap-3">
                   
                    <li class="inline-flex">
                        <button class="hover:opacity-80 rotate-180"> <ChevronRightDoubleSvg /> </button> 
                        
                    </li>
                    <li class="inline-flex">
                       <button class="hover:opacity-80"><EditSvg /></button> 
                    </li>
                    <li class="inline-flex">
                        <button class="hover:opacity-80"> <ChevronRightDoubleSvg /> </button> 
                        
                    </li>
                    
                </ul>
             
            </div>
            <div class=" absolute top-0 right-0  z-[1] ">
                <ul class="  flex  ">
                    <li class="h-9 px-4 py-1 bg-alert-red rounded-bl-lg flex items-center">
                        <button class=" text-white  hover:opacity-80"> <DeleteSvg /> </button> 
                        
                    </li>
                    <li class="h-9 px-4 py-1 bg-base-30 flex items-center">
                        <button class="  hover:opacity-80"> <CopySvg /> </button> 
                        
                    </li>
                </ul>
                
            </div>
        </div>
    <div class="mt-10 md:mt-24 ">
        <div class="container-1320 mx-auto grid md:grid-cols-3 gap-10 md:gap-20 ">
            <div class="text-center " v-for="i in 3">
                <span class="inline-block">
                    <svg width="70" height="70" viewBox="0 0 70 70" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="70" height="70" rx="16" fill="#F2F2FF" />
                        <path
                            d="M28.1337 41.8666L23.8671 39.5332L25.2671 38.1332L28.6004 38.5999L33.8004 33.3999L23.4004 27.7332L25.2671 25.8666L38.0004 29.1332L43.2337 23.9666C43.6115 23.5888 44.0839 23.3999 44.6511 23.3999C45.2182 23.3999 45.6902 23.5888 46.0671 23.9666C46.4448 24.3443 46.6337 24.8168 46.6337 25.3839C46.6337 25.951 46.4448 26.423 46.0671 26.7999L40.8671 31.9999L44.1337 44.7332L42.2671 46.5999L36.6004 36.1999L31.4004 41.3999L31.8671 44.7332L30.4671 46.1332L28.1337 41.8666Z"
                            fill="#878CFF" />
                    </svg>
                </span>
                <h2 class="text-3xl mt-4 md:mt-8">Best Price Guarantee</h2>
                <p class="mt-2">Discover diverse destinations tailored to your interests through our user-friendly
                    platform.
                </p>
            </div>

        </div>

    </div>
    </section>
</template>