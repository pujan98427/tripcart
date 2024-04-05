<script lang="ts" setup>
import { reactive } from 'vue';
const index = 7;
interface Styles{
    imageAlignment: string,
    titleFontSize: string,
    descriptionFontSize: string
}
const styles= reactive<Styles>({
    "imageAlignment": 'center',
    "titleFontSize": '40px',
    "descriptionFontSize": '18px',
})
</script>
<template>
    
    <div :id="`userBlockLayout-${index}`" aria-labelledby="cta-section" class="m-[var(--section-spacing)] relative  rounded-[32px] cta "  :alignment="styles.imageAlignment">
        <div class="relative overflow-hidden rounded-[32px]">
          <div class="absolute inset-0 rounded-[32px]">
            <img src="https://img.freepik.com/free-photo/tourist-sitting-phu-sub-lek-viewpoint-sunset-lopburi-thailand_335224-1390.jpg?w=1380&t=st=1709020375~exp=1709020975~hmac=bf7b593c9bbaa78661ce78fd41d849fe1706417572529b6d8f1e590ee6753a62&quot" alt="" class="h-full w-full object-cover object-center" />
          </div>
          <div class="relative bg-[linear-gradient(90deg,rgba(0,0,0,0.8)_0%,rgba(0,0,0,0)_69.03%)] rounded-[32px]">
              <div class="relative container-1320 mx-auto    py-32 text-center">
                <!-- alignment default class text-left for left align, center align:text-center mx-auto, ml-auto text-right -->
                <div class="relative   max-w-[874px]    cta-alignment " style="">
                    <h2 class="text-[clamp(28px,0.7896rem_+_2.0033vw,_var(--titleFontSize))]/[1.3] text-[rgb(var(--white-color))]">Embark on Your Next Adventure: Where Every Journey Begins! </h2>
                    <div class="space-y-6 mt-6 text-[rgb(var(--white-color))]  text-lg">
                    <p class="text-[clamp(16px,0.284vw_+_0.898rem,_var(--descriptionFontSize))]">Start your next adventure with Travel Engine – your ultimate travel companion. Let your wanderlust soar! Start exploring today and let unforgettable experiences await!</p>
                    
                    </div>
                    <a href=""
                    class=" inline-block  rounded-lg  mt-8     font-medium transition-all  bg-[rgb(var(--white-color))] text-[rgb(var(--base-color-100))] hover:bg-[rgb(var(--primary-color-100))]  py-3.5 px-6 ">Plan Your Trip</a>
                </div>
              </div>
          </div>
        </div>
     
    </div>
</template>
<style lang="scss" scoped>
.cta{
    &[alignment="left"] .cta-alignment {
        @apply text-left;
    }
    &[alignment="center"] .cta-alignment{
        @apply mx-auto text-center;
    }
    &[alignment="right"] .cta-alignment{
        @apply ml-auto text-right;
    }
  
}

</style>
