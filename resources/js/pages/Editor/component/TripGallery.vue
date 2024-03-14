<script setup>
import axios from 'axios';
import AddSvg from '@/svgs/AddSvg.vue';
import CopySvg from '@/svgs/CopySvg.vue';
import DeleteSvg from '@/svgs/DeleteSvg.vue';
import EditSvg from '@/svgs/EditSvg.vue';
import ChevronRightDoubleSvg from '@/svgs/ChevronRightDoubleSvg.vue';
import { onMounted, ref } from 'vue';

onMounted(()=>{
    tripGallery();
});
const tripGallery = () => {
    axios
        .get('/api/v1/trip/gallery')
        .then(response=>{
            // console.log(response.data);
        })
}
</script>
<template>
    <section class="relative group  z-[9999]">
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
    <div class="md:flex md:items-center md:justify-between text-center md:text-left container-1320 mx-auto">
        <div class="">
            <h2 class="  text-6xl ">The Magnificence Gallery</h2>
            <p class="mt-2 md:mt-4 text-center md:text-left lg:text-xl font-medium text-base-60">Photos by the amazing travellers</p>
        </div>
       
            <a href="" class="hidden md:inline-block group text-center relative  overflow-hidden  rounded-lg border-2 text-primary-100 border-primary-100  font-medium transition-all  hover:bg-primary-100 hover:text-white hover:border-primary-100  py-3.5 md:px-20 ">View All Photos</a>
        
    </div>
    
    <div class=" mt-8 md:mt-14 overflow-hidden">
      
            <div class="  grid grid-flow-col auto-cols-[29rem]  gap-4 justify-stretch animate">
               
                <figure v-for="i in 6">
                    <img src="https://img.freepik.com/free-photo/portrait-beautiful-young-asian-woman-happy-smile-relax-swimming-pool-travel-vacation_74190-8322.jpg?t=st=1709114524~exp=1709118124~hmac=baf7dd3094acdefe6edf210e4154030fa281c3fb07f1cc888db6d9bc318101f6&w=1380"
                        class="rounded-2xl max-h-[230px] h-full max-w-[500px] w-full object-cover" alt="" srcset="">
                </figure>
             
               
            </div>
            <div class=" mt-5 grid grid-flow-col auto-cols-[29rem]  gap-4 justify-stretch animationRight">
             
                <figure v-for="i in 6">
                    <img src="https://img.freepik.com/free-photo/athletic-girl-standing-stairs-tying-shoelaces_23-2148264960.jpg?t=st=1709118206~exp=1709118806~hmac=f66aad66f9c97ed3ad327189800e868f165bf6ff91d01adc7f777e4a81fc0fe1"
                        class="rounded-2xl max-h-[230px] h-full max-w-[500px] w-full object-cover" alt="" srcset="">
                </figure>
             
           
            </div>

    </div>
    <div class="block md:hidden text-center mt-6 max-w-[326px] w-full mx-auto">
        <a href="" class="inline-block group text-center relative w-full  overflow-hidden  rounded-lg border-2 text-primary-100 border-primary-100  font-medium transition-all  hover:bg-primary-100 hover:text-white hover:border-primary-100  py-3.5 px-6 ">View All Photos</a>
    </div>
</div>
</section>
</template>
<style scoped>
    @keyframes scroll {
        to{
            translate:calc(-4 * 15rem)
        }
    }

    .animate{
        animation:scroll 10s linear infinite;
    }
    .animate:hover {
        animation-play-state: paused; /* Stop the animation on hover */
        transform: translatex(10px); /* Move the element up slightly */
        transition: transform 0.3s ease; /* Smooth transition duration and easing */
    }
    .animationRight{
        animation:scroll 10s reverse infinite;
    }
    .animationRight:hover {
        animation-play-state: paused; /* Stop the animation on hover */
        transform: translatex(-10px); /* Move the element up slightly */
        transition: transform 0.3s ease; /* Smooth transition duration and easing */
    }
    
</style>