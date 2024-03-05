<script setup>
import axios from 'axios';
import { onMounted } from 'vue';

onMounted(()=>{
    fetchDestinations();
})
const fetchDestinations = () => {
    axios
        .get('/api/v1/trip/destinations')
        .then(response=>{
            console.log(response.data);
        })
}
</script>
<template>
<div class="mt-10 md:mt-24 ">
    <h2 class=" text-center text-6xl ">Next Travel Destinations</h2>
    <p class="mt-2 md:mt-4 text-center lg:text-xl font-medium text-base-60">Popular Destinations</p>
    <div class="container-1320 mx-auto grid md:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-[22px] mt-8 md:mt-14">
       
            
            <div class="relative group overflow-hidden" v-for="item in 3">
                <figure class="w-full h-full min-h-[426px]">
                    <img class="rounded-lg w-full object-cover h-full" srcset="https://img.freepik.com/free-photo/light-view-nature-blue-health_1203-4895.jpg?t=st=1709098857~exp=1709102457~hmac=36c7f2e83f44dbf89f16efbfe0f58182a1684655e413d424a562312260c0a381&w=1380 428w" sizes="(max-width: 767px) 428px,
                        427px" src="https://img.freepik.com/free-photo/light-view-nature-blue-health_1203-4895.jpg?t=st=1709098857~exp=1709102457~hmac=36c7f2e83f44dbf89f16efbfe0f58182a1684655e413d424a562312260c0a381&w=1380" alt="" />
                    
                </figure>
                <div class="absolute bottom-0 text-center left-0 right-0  ">
                    <div class="pb-8 rounded-b-lg  pt-24 bg-[linear-gradient(180deg,rgba(0,0,0,0)0%,rgba(0,0,0,0.8)100%)]">
                        <div class=" group-hover:translate-y-0 translate-y-[64px] duration-300 transition-all ease-in-out">
                            <h3 class="text-2xl text-white"><a href="" class="hover:text-primary-100">Nepal</a> </h3>
                            
                            <p class=" text-white mt-2 text-lg">
                                1,238 tours
                            </p>
                          
                        </div>
                        <div
                            class="relative mt-4  translate-y-[97px]  opacity-0 group-hover:opacity-100 group-hover:translate-y-0 group-hover:block duration-300 transition-all ease-in-out">
                            <a href="" class="inline-block rounded-lg py-[7px] px-6  group  text-white    font-medium transition-all   bg-gradient-custom">Explore All Tours</a>
                        </div>
                    </div>
                </div>
            </div>
       

    </div>
    <div class="mt-8 md:mt-14 text-center max-w-[326px] w-full mx-auto">
        <a href=""
            class=" inline-block group relative w-full overflow-hidden  rounded-lg border-2 text-primary-100 border-primary-100  font-medium transition-all  hover:bg-primary-100 hover:text-white hover:border-primary-100  py-3.5 px-6 ">View All Destinations</a>
    </div>
</div>
</template>