<script  setup>
import axios from 'axios';
import AddSvg from '@/svgs/AddSvg.vue';
import CopySvg from '@/svgs/CopySvg.vue';
import DeleteSvg from '@/svgs/DeleteSvg.vue';
import EditSvg from '@/svgs/EditSvg.vue';
import ArrowLeftSvg from '@/svgs/ArrowLeftSvg.vue';
import { onMounted,ref } from 'vue';

const Activities = ref([]);
onMounted(()=>{
    fetchActivities();
});
const fetchActivities = () => {
    axios
        .get('/api/v1/trip/activities')
        .then((response) =>{
           Activities.value =response.data;
        })
};
</script>
<template>
      <section class="relative group z-[9999]">
        <div class="hidden group-focus-visible:block group-hover:block group-focus-within:block  group-target:block absolute top-0  left-0 right-0 bottom-0 after:content-[''] after:absolute  after:left-0.5 after:right-0.5 after:top-0.5 after:bottom-0.5 after:outline  after:outline-[3px] after:outline-primary-1003 after:outline-primary-100 after:animate-[customizer-pointer_0.75s] ">
            <span class="bg-extraPrimary-100 py-1.5 text-sm px-3 rounded-t-lg z-[1] text-white rounded-br-lg absolute -top-10">Activity</span>
            <span class="w-3 h-3 inline-block absolute -left-1.5 z-[1] bg-white -top-1.5 border-[3px] border-primary-100  "></span>
            <span class="w-3 h-3 inline-block absolute -right-1.5 -top-1.5 z-[1] bg-white border-[3px] border-primary-100  "></span>
            <span class="w-3 h-3 inline-block absolute -left-1.5 -bottom-1.5 z-[1] bg-white border-[3px] border-primary-100  "></span>
            <span class="w-3 h-3 inline-block absolute -right-1.5 -bottom-1.5 z-[1] bg-white border-[3px] border-primary-100  "></span>
            
            <div class="h-9 absolute top-0 left-2/4 -translate-x-2/4 -translate-y-full flex gap-1">
                <div class="px-4 py-2 text-white bg-extraPrimary-100 rounded-t-lg flex items-center gap-3">
                    <button class="inline-block hover:opacity-80"><ArrowLeftSvg /></button>
                </div>
                <ul class="  px-4 py-2 text-white bg-extraPrimary-100 rounded-t-lg flex gap-3">
                    <li class="">
                       <button class="hover:opacity-80"><EditSvg /></button> 
                    </li>
                    <li class="">
                        <button class="hover:opacity-80"> <AddSvg /> </button> 
                        
                    </li>
                    <li class="">
                        <button class="hover:opacity-80"> <CopySvg /> </button> 
                        
                    </li>
                    <li class="">
                        <button class="text-[#FF7E75] hover:opacity-80"> <DeleteSvg /> </button> 
                        
                    </li>
                </ul>
                <div class="px-4 py-2  text-white bg-extraPrimary-100 rounded-b-lg flex gap-3 rotate-180">
                    <button class="hover:opacity-80"><ArrowLeftSvg /></button>
                </div>
            </div>
        </div>
<div class="mt-10 md:mt-24 ">
    <div class="container-1320 mx-auto">
        <h2 class=" text-center text-6xl ">Most Popular Activities</h2>
        <p class=" mt-2 md:mt-4 text-center lg:text-xl font-medium text-base-60">Find and book a great experience.</p>
    </div>
    <div class="container-1320 mx-auto grid grid-cols-2 lg:grid-cols-6 gap-5 md:gap-[22px] mt-8 md:mt-14">
        
            <div class=" text-center" v-for="(activity,index) in Activities.data" :key="index">
                <figure >
                    <img :src="activity.image"
                        class="rounded-full max-w-[202px] max-h-[280px] mx-auto w-full h-full" alt="" srcset="">
                </figure>
                <div class=" pt-6 ">
                    <h2 class="text-2xl  "><a href="javascript:void()" class="hover:text-primary-100">{{activity.name}} 
                    </a></h2>
                    <p class="text-base-40 text-lg mt-1">{{activity.trips_count}} tours</p>
                </div>
            </div>
      

    </div>
    <div class="mt-8 md:mt-14 text-center max-w-[326px] w-full mx-auto">
        <a href="javascript:void()"
        class=" inline-block group relative w-full overflow-hidden  rounded-lg border-2 text-primary-100 border-primary-100  font-medium transition-all  hover:bg-primary-100 hover:text-white hover:border-primary-100  py-3.5 px-6 ">View All Activities</a>
    </div>
</div>
</section>
</template>