<script setup >
import { ref } from "vue";
const tripDetailMenu = [
    {
        name: 'Overview',
        Id:'Overview'
    },
    {
        name: 'Itinerary',
        Id:'Itinerary'
    },
    {
        name: 'Cost',
        Id:'Cost'
    },
    {
        name: 'Availability',
        Id:'Availability'
    },
    {
        name: 'FAQs',
        Id:'FAQs'
    },
    {
        name: 'Map',
        Id:'Map'
    },
    {
        name: 'Reviews',
        Id:'Reviews'
    },
]
</script>
<template>
 
        <ul class="flex flex-wrap items-center gap-10  border-b border-base-20 ">
            <li v-for="(menuName, index) in tripDetailMenu" :key="index">
                    <a :href="menuName.Id"
                    class="border-b-2 border-white px-1 pb-2 inline-block font-semibold text-base-50  hover:text-primary-100 hover:border-primary-100">
                    {{ menuName.name }}
                </a>
            </li>
           
         
          
        </ul>
   
</template>

