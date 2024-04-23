<script lang="ts" setup>
import { reactive } from 'vue';
const index = 10;
interface Styles{
    imageAlignment: string,
    titleFontSize: string,
    descriptionFontSize: string
}
const styles= reactive<Styles>({
    "imageAlignment": 'right',
    "titleFontSize": '40px',
    "descriptionFontSize": '18px',
})
</script>
<template>
    <component :is="'style'">
        .about-section{
            --titleFontSize:{{ styles.titleFontSize }};
            --descriptionFontSize:{{styles.descriptionFontSize}};
        }
    </component>
    <div  class="m-[var(--section-spacing)] relative about-section" :alignment="styles.imageAlignment">
        <div
            class="container-1320 mx-auto flex items-center  gap-10 md:gap-24 about-alignment"
        >
            <figure class="md:basis-[572px]">
                <!-- <img
                    class="md:max-h-[672px] max-w-[426px] w-full h-full object-cover rounded-full"
                    src="https://img.freepik.com/free-photo/full-shot-people-jumping_23-2149153254.jpg?t=st=1709097673~exp=1709101273~hmac=4ff12c5c63e4221d94b54ff8cec40144c862ba8c179f6310418dc97a3b88fd0b&w=740"
                    alt=""
                /> -->
                <div class=" bg-[rgba(var(--primary-color-20),1)] md:h-[672px] w-[426px]  object-cover rounded-full" ></div>
                <div class="border-8 border-white max-w-[256px] relative rounded-full h-[354px] ml-auto  -mt-[50%]">
                    <!-- <img
                        class=" w-full h-full object-cover rounded-full"
                        src="https://img.freepik.com/free-photo/3d-illustration-traditional-mexican-table-celebrating-dia-de-los-muertos_1142-42906.jpg?t=st=1711516953~exp=1711520553~hmac=71712d63d31842c57e931c1d612fb286d512df604fa46a4578f49f5e3c69b70c&w=826"
                        alt=""
                    /> -->
                    <div class=" bg-[rgba(var(--primary-color-10),1)] w-full h-full object-cover rounded-full" ></div>

                </div>
            </figure>
            <div class="flex-1">
                <h2 class="text-[clamp(28px,0.7896rem_+_2.0033vw,_var(--titleFontSize))]/[1.3]">
                    Unleashing the Power of Your Wanderlust
                </h2>
                <div class="space-y-6 mt-6 text-base-80 text-[clamp(16px,0.284vw_+_0.898rem,_var(--descriptionFontSize))]">
                    <p class="">
                        Welcome to Travel Engine, where every journey is an
                        exploration of passion, discovery, and the boundless
                        beauty our world has to offer. Established with the
                        vision of simplifying travel, we are not just a travel
                        agency; we are your ultimate partner in crafting
                        unforgettable experiences.
                    </p>
                    <p class="">
                        Welcome to Travel Engine, where every journey is an
                        exploration of passion, discovery, and the boundless
                        beauty our world has to offer. Established with the
                        vision of simplifying travel, we are not just a travel
                        agency; we are your ultimate partner in crafting
                        unforgettable experiences.
                    </p>
                </div>
                <a
                    href=""
                    class="inline-block group rounded-lg mt-10 text-[rgb(var(--white-color))] font-medium transition-all bg-gradient-custom py-3.5 px-6"
                    >More About Us</a
                >
            </div>
        </div>
    </div>
</template>
<style lang="scss" scoped>
.about-section{
    &[alignment="left"] .about-alignment {
        @apply flex-col-reverse md:flex-row-reverse;
    }
   
    &[alignment="right"] .about-alignment{
        @apply flex-col-reverse md:flex-row;
    }
  
}
</style>