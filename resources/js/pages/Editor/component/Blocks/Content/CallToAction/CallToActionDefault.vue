<script lang="ts" setup>
import { reactive } from 'vue';
const index = 7;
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
        .cta{
            --titleFontSize:{{ styles.titleFontSize }};
            --descriptionFontSize:{{styles.descriptionFontSize}};
        }
    </component>
    <div  class="m-[var(--section-spacing)] relative cta" :alignment="styles.imageAlignment">
        <div class="bg-primary-10 mx-5 rounded-[32px] py-6 md:py-14">
            <div
                class="container-1320 mx-auto flex items-center cta-alignment  gap-10 md:gap-24"
            >
                <div class="flex-1">
                    <h2 class="text-[clamp(28px,0.7896rem_+_2.0033vw,_var(--titleFontSize))]/[1.3]">
                        Embark on Your Next Adventure: Where Every Journey
                        Begins!
                    </h2>
                    <div class="space-y-6 mt-6 text-base-80 text-lg">
                        <p class="text-[clamp(16px,0.284vw_+_0.898rem,_var(--descriptionFontSize))]">
                            Start your next adventure with Travel Engine – your
                            ultimate travel companion. Let your wanderlust soar!
                            Start exploring today and let unforgettable
                            experiences await!
                        </p>
                    </div>
                    <a
                        href=""
                        class="inline-block group rounded-lg mt-8 text-[rgb(var(--white-color))] font-medium transition-all bg-gradient-custom py-3.5 px-6"
                        >Plan Your Trip</a
                    >
                </div>
                <figure class="md:basis-[561px]">
                    <!-- <img
                        class="max-h-[450px] w-full h-full object-cover rounded-3xl"
                        src="https://img.freepik.com/free-photo/paraglider-tandem-flying-sea-shore-with-blue-water-sky-horison-view-paraglider-blue-lagoon-turkey_158595-6947.jpg?t=st=1709106446~exp=1709110046~hmac=e3c7d343317aeaf99c1e2235513db52e652e138143333312454c8c8fddbd8b02&w=1380"
                        alt=""
                    /> -->
                    <div class=" bg-[rgba(var(--primary-color-20),1)]  h-[450px] w-full  object-cover rounded-3xl" ></div>
                             
                </figure>
            </div>
        </div>
    </div>
</template>
<style lang="scss" scoped>
.cta{
    &[alignment="left"] .cta-alignment {
        @apply flex-col-reverse md:flex-row-reverse;
    }
   
    &[alignment="right"] .cta-alignment{
        @apply flex-col-reverse md:flex-row;
    }
  
}
</style>
