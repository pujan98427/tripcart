<script  setup>
import Layout from '@/layouts/Layout.vue';
import Header from './component/Header/Header.vue';
import PopularPackage from './component/PopularPackage.vue';
import Destination from './component/Destination.vue';
import TourPackages from './component/TourPackages.vue';
import Activity from './component/Activity.vue';
import TripGallery from './component/TripGallery.vue';
import EditorAside from './component/nav/EditorAside.vue';
import GoBackButton from '../Trips/nav/GoBackButton.vue';
import HeaderSvg from '@/svgs/HeaderSvg.vue';
import SettingSvg from '@/svgs/SettingSvg.vue';
import AddInsideCircleSvg from '@/svgs/AddInsideCircleSvg.vue';

</script>
<template>
<Layout>
        <Header />
        <main class="">
            <aside
                class="w-[320px] fixed top-0 bg-white bottom-0 left-0 z-[9998] transition-all duration-300 ease-in-out"
            >
                <div class="pt-[104px] h-screen overflow-y-auto small-scroll">
                    <!-- <div
                        class="ml-4 pl-4 mr-4 border-b border-base-20 pb-4 mb-3"
                    >
                        <GoBackButton  />
                    </div> -->
                    
                    <EditorAside />
                </div>
            </aside>
            <EditorAside />
            <section class="pl-[353px]">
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
</template>

