<script  setup>
import axios from 'axios';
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
</template>