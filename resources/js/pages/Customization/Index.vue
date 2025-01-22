<script setup lang="ts">
import { ref,watch, computed } from "vue";
import Header from "@/components/Header.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Button from "@/components/Button.vue";

import Layout from "@/layouts/Layout.vue";
import { valueOrDefault } from "chart.js/dist/helpers/helpers.core";

const tripBannerSelected = ref('trip_banner_default');

const bannerCustomizationLists =[
    {
        id: 'trip_banner_default',
        value: 'trip_banner_default',
        name: 'trip_banner',
        image: '/images/customization/banner_default.jpg'
    },
    {
        id: 'trip_banner_one',
        value: 'trip_banner_one',
        name: 'trip_banner',
        image: '/images/customization/banner_1.jpg'
    },
    {
        id: 'trip_banner_two',
        value: 'trip_banner_two',
        name: 'trip_banner',
        image: '/images/customization/banner_2.jpg'
    },
    {
        id: 'trip_banner_three',
        value: 'trip_banner_three',
        name: 'trip_banner',
        image: '/images/customization/banner_3.jpg'
    },
    {
        id: 'trip_banner_four',
        value: 'trip_banner_four',
        name: 'trip_banner',
        image: '/images/customization/banner_4.jpg'
    },
    {
        id: 'trip_banner_five',
        value: 'trip_banner_five',
        name: 'trip_banner',
        image: '/images/customization/banner_5.jpg'
    },
    {
        id: 'trip_banner_six',
        value: 'trip_banner_six',
        name: 'trip_banner',
        image: '/images/customization/banner_6.jpg'
    },
]

const selectedOption = computed(() => {
  return bannerCustomizationLists.find(option => option.value === tripBannerSelected.value);
});


</script>

<template>
    <Layout>
        <Header />
        <main>
            <AsideMenu />
            <section class="pl-[282px]">
                <div class="py-8 bg-white">
                    <div class="max-w-[1200px] mx-auto">
                        <h1 class="text-3xl">Tour Banner {{ tripBannerSelected }}</h1>
                    </div>
                    <div class="border-t border-base-30 my-6"></div>

                    <div class="max-w-[1200px] mx-auto">
                        <!-- <div v-if="loading" class="-mt-6">
                        <TableLoader />
                    </div> -->
                    <div class="grid grid-cols-4 gap-5"
                    >
                        <template v-for="(bannerCustomizationList,index) in bannerCustomizationLists" :key="index">
                            <fieldset
                                class=" rounded-lg flex items-center gap-5  "
                            >
                                <span  class="" >
                                    <input
                                        :id="bannerCustomizationList.id"
                                        :name="bannerCustomizationList.name"
                                        class="hidden peer"
                                        type="radio"
                                        v-model="tripBannerSelected"
                                        :value="bannerCustomizationList.value"
                                    />
                                    <label
                                        :for="bannerCustomizationList.id"
                                        class="gap-2 border border-primary-20  inline-block rounded-lg cursor-pointer text-sm  font-medium peer-checked:font-semibold peer-checked:border-primary-100 peer-checked:shadow-17 hover:shadow-17 peer-hover:border-primary-100 hover:bg-white transition-all duration-300 w-full text-center ease-in-out "
                                    >
                                        <img class="rounded-lg"
                                            :src="bannerCustomizationList.image"
                                            :alt="bannerCustomizationList.id" />
                                    </label>
                                </span>

                                
                            </fieldset>
                        </template>
                    </div>
                    </div>
                </div>
            </section>
        </main>
      
    </Layout>
</template>
