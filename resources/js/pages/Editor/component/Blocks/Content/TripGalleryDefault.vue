<script lang="ts" setup>
import axios from 'axios';
import EditorSelection from '../../Selection/EditorSelection.vue';
import { onMounted, ref } from 'vue';

interface PropsInterface {
    name: string;
    index: string | number;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    name: 'Default Section',
    index: 0
});

// onMounted(()=>{
//     tripGallery();
// });
// const tripGallery = () => {
//     axios
//         .get('/api/v1/trip/gallery')
//         .then(response=>{
//             // console.log(response.data);
//         })
// }
</script>
<template>
    <section class="relative group ">
        <editor-selection :index="props.index">{{
                props.name
            }}
        </editor-selection>
        <div class="mt-10 md:mt-24">
            <div
                class="md:flex md:items-center md:justify-between text-center md:text-left container-1320 mx-auto"
            >
                <div class="">
                    <h2 class="text-6xl">The Magnificence Gallery</h2>
                    <p
                        class="mt-2 md:mt-4 text-center md:text-left lg:text-xl font-medium text-base-60"
                    >
                        Photos by the amazing travellers
                    </p>
                </div>

                <a
                    class="hidden md:inline-block group text-center relative overflow-hidden rounded-lg border-2 text-primary-100 border-primary-100 font-medium transition-all hover:bg-primary-100 hover:text-white hover:border-primary-100 py-3.5 md:px-20"
                    href=""
                >View All Photos</a
                >
            </div>

            <div class="mt-8 md:mt-14 overflow-hidden">
                <div
                    class="grid grid-flow-col auto-cols-[29rem] gap-4 justify-stretch animate"
                >
                    <figure v-for="i in 6">
                        <img
                            alt=""
                            class="rounded-2xl max-h-[230px] h-full max-w-[500px] w-full object-cover"
                            src="https://img.freepik.com/free-photo/portrait-beautiful-young-asian-woman-happy-smile-relax-swimming-pool-travel-vacation_74190-8322.jpg?t=st=1709114524~exp=1709118124~hmac=baf7dd3094acdefe6edf210e4154030fa281c3fb07f1cc888db6d9bc318101f6&w=1380"
                            srcset=""
                        />
                    </figure>
                </div>
                <div
                    class="mt-5 grid grid-flow-col auto-cols-[29rem] gap-4 justify-stretch animationRight"
                >
                    <figure v-for="i in 6">
                        <img
                            alt=""
                            class="rounded-2xl max-h-[230px] h-full max-w-[500px] w-full object-cover"
                            src="https://img.freepik.com/free-photo/athletic-girl-standing-stairs-tying-shoelaces_23-2148264960.jpg?t=st=1709118206~exp=1709118806~hmac=f66aad66f9c97ed3ad327189800e868f165bf6ff91d01adc7f777e4a81fc0fe1"
                            srcset=""
                        />
                    </figure>
                </div>
            </div>
            <div
                class="block md:hidden text-center mt-6 max-w-[326px] w-full mx-auto"
            >
                <a
                    class="inline-block group text-center relative w-full overflow-hidden rounded-lg border-2 text-primary-100 border-primary-100 font-medium transition-all hover:bg-primary-100 hover:text-white hover:border-primary-100 py-3.5 px-6"
                    href=""
                >View All Photos</a
                >
            </div>
        </div>
    </section>
</template>
<style scoped>
@keyframes scroll {
    to {
        translate: calc(-4 * 15rem);
    }
}

.animate {
    animation: scroll 10s linear infinite;
}

.animate:hover {
    animation-play-state: paused; /* Stop the animation on hover */
    transform: translatex(10px); /* Move the element up slightly */
    transition: transform 0.3s ease; /* Smooth transition duration and easing */
}

.animationRight {
    animation: scroll 10s reverse infinite;
}

.animationRight:hover {
    animation-play-state: paused; /* Stop the animation on hover */
    transform: translatex(-10px); /* Move the element up slightly */
    transition: transform 0.3s ease; /* Smooth transition duration and easing */
}
</style>
