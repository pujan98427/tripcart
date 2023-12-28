<script setup >
import { onMounted, onBeforeUnmount } from "vue";
const tripDetailMenu = [
    {
        name: 'Overview',
        id: 'overview',
        isActive: false,
    },
    {
        name: 'Itinerary',
        id: 'itinerary',
        isActive: false,
    },
    {
        name: 'Cost',
        id: 'cost',
        isActive: false,
    },
    {
        name: 'Availability',
        id: 'availability',
        isActive: false,
    },
    {
        name: 'FAQs',
        id: 'faq',
        isActive: false,
    },
    {
        name: 'Map',
        id: 'map',
        isActive: false,
    },
    {
        name: 'Reviews',
        id: 'reviews',
        isActive: false,
    },
]
onMounted(() => {
    window.addEventListener('scroll', handleScroll);
});

function handleScroll() {
    const scrollPosition = window.scrollY || window.pageYOffset;

    for (let i = 0; i < tripDetailMenu.length; i++) {
        const section = tripDetailMenu[i];
        console.log(section);
        const targetElement = document.getElementById(section.id);
        console.log(targetElement);
        if (targetElement) {
            const top = targetElement.offsetTop;
            const bottom = top + targetElement.offsetHeight;
            
            if (scrollPosition >= top && scrollPosition < bottom) {
                section.isActive = true;
            } else {
                section.isActive = false;
            }
        }
    }
}

onBeforeUnmount(() => {
    window.removeEventListener('scroll', handleScroll);
  });
</script>
<template>
    <ul class="flex flex-wrap items-center gap-10  border-b border-base-20 ">
        <li v-for="(menuName, index) in   tripDetailMenu  " :key="index" 
        :class="{ 'pujan': menuName.isActive }"
        >
            <a :href=" '#' + menuName.Id "
                class="border-b-2 border-white px-1 pb-2 inline-block font-semibold text-base-50  hover:text-primary-100 hover:border-primary-100">
                {{ menuName.name }}
            </a>
        </li>



    </ul>
</template>

