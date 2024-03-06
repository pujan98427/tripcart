<script  setup>
import Layout from '@/layouts/Layout.vue';
import AsideMenu from '@/layouts/aside/AsideMenu.vue';
import Header from '@/components/Header.vue';
import PopularPackage from './component/PopularPackage.vue';
import Destination from './component/Destination.vue';
import TourPackages from './component/TourPackages.vue';
import Activity from './component/Activity.vue';
import TripGallery from './component/TripGallery.vue';

</script>
<template>
<Layout>
        <Header />
        <main class="">
            <AsideMenu />
            <section class="pl-[298px]">
                <div class="container-1320 p-8 bg-white ml-auto 2xl:mx-auto">
                    <h2 class="text-3xl">
                        this is index page
                    </h2>
                    <PopularPackage />
                    <Destination />
                    <TourPackages />
                     <Activity />
                     <TripGallery />
                </div>
             
            </section>
        </main>
    </Layout>
</template>./component/PopularPackage.vue./component/Activity.vue
