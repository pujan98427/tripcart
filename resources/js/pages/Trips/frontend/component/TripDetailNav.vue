<script setup >
import { ref, onMounted, onUnmounted } from "vue";


const currentSection = ref();
let section = ref();
const tripDetailMenu = [
    {
        name: 'Overview',
        id: 'overview',
    },
    {
        name: 'Itinerary',
        id: 'itinerary',
    },
    {
        name: 'Cost',
        id: 'includeExclude',
    },
    {
        name: 'Availability',
        id: 'availability',
    },
    {
        name: 'FAQs',
        id: 'faq',
    },
    {
        name: 'Map',
        id: 'map',
    },
    {
        name: 'Reviews',
        id: 'reviews',
    },
]



const target = ref();
const sticking = ref(false);
const observer = new IntersectionObserver(
    ([entry]) => {
        return sticking.value = !entry.isIntersecting;
    },
    { threshold: 0.0 }
);

onMounted(() => {
    section.value = document.querySelectorAll("section");

    window.addEventListener("scroll", updateScroll);
    observer.observe(target.value);
});


function updateScroll() {
    section.value.forEach((sec) => {
        let top = window.scrollY;
        let offset = sec.offsetTop - 150;
        let height = sec.offsetHeight;
        let id = sec.getAttribute("id");
        if (top >= offset && top < offset + height) {
            currentSection.value = id;

        }


    });
}

onUnmounted(() => {

    window.removeEventListener("scroll", updateScroll);
});


</script>
<template>
    <ul ref="target" class=" flex flex-wrap items-center gap-10  border-b border-base-20 max-[1024px]:snap-x max-[1024px]:snap-mandatory max-[1024px]:flex-nowrap overflow-auto  0" :class="{ sticking }">
        <li v-for="(menuName, index) in  tripDetailMenu" :key="index">
            <a :href="'#' + menuName.Id"
                class="border-b-2  px-1 pb-2 inline-block font-semibold text-base-50  hover:text-primary-100 hover:border-primary-100"
                :class="menuName.id === currentSection ? 'border-primary-100 text-primary-100' : 'border-white text-base-50'">
                {{ menuName.name }}
            </a>
        </li>



    </ul>
</template>

<style>
.sticking {
    background-color: rgba(65, 184, 131, 0.3);
    box-shadow: 0 8px 12px 0 rgba(0, 0, 0, 0.3)
}
</style>