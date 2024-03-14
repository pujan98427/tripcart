<script  setup>
import axios from 'axios';
import AddSvg from '@/svgs/AddSvg.vue';
import CopySvg from '@/svgs/CopySvg.vue';
import DeleteSvg from '@/svgs/DeleteSvg.vue';
import EditSvg from '@/svgs/EditSvg.vue';
import ChevronRightDoubleSvg from '@/svgs/ChevronRightDoubleSvg.vue';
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