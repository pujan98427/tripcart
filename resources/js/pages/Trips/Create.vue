<script setup lang="ts">
import Header from '@/components/Header.vue';
import Layout from '@/layouts/Layout.vue';
import TripAside from '@/pages/Trips/nav/TripAside.vue';
import { useTripStore } from '@/store/useTripStore';
import axios from 'axios';
import { computed, ref, defineAsyncComponent } from 'vue';
import { onBeforeRouteLeave, useRouter } from 'vue-router';
import TripGeneralSetting from './TripGeneralSetting.vue';
import GoBackButton from './nav/GoBackButton.vue';

const currentSection = ref<string>('GeneralSetting');
const ProfileControl = ref<boolean>(true);
const useTrip = useTripStore();
const router = useRouter();

const customizeField = computed(() => {
    switch (currentSection.value) {
        case 'GeneralSetting':
            return TripGeneralSetting;
        case 'ItinerarySetting':
            return defineAsyncComponent(
                () => import('./TripItinerarySetting.vue'),
            );
        case 'IncludesSetting':
            return defineAsyncComponent(
                () => import('./TripIncludesSetting.vue'),
            );
        case 'PriceSetting':
            return defineAsyncComponent(() => import('./TripPriceSetting.vue'));
        case 'DateSetting':
            return defineAsyncComponent(() => import('./TripDateSetting.vue'));
        case 'ExtraService':
            return defineAsyncComponent(
                () => import('./TripExtraServiceSetting.vue'),
            );
        case 'TripInfoSetting':
            return defineAsyncComponent(() => import('./TripInfoSetting.vue'));
        case 'TripMapSetting':
            return defineAsyncComponent(() => import('./TripMapSetting.vue'));
        case 'TripFaqSetting':
            return defineAsyncComponent(() => import('./TripFaqSetting.vue'));
        case 'TripOthersSetting':
            return defineAsyncComponent(
                () => import('./TripOthersSetting.vue'),
            );
        default:
            return TripGeneralSetting;
    }
});

const selectedMenu = (menu: string) => {
    currentSection.value = menu;
};

function toggleProfileControl() {
    ProfileControl.value = !ProfileControl.value;
}

function showNextComponent(menu: string) {
    if (menu !== 'CycleComplete') {
        currentSection.value = menu;
    }
}

onBeforeRouteLeave((to, from, next) => {
    if (to.name === '402') {
        useTrip.$reset();
        next();
    } else {
        if (useTrip.isTripSaved) {
            next();
            useTrip.$reset();
        } else {
            const commandDelete = window.confirm(
                'The trip has not been saved. Are you sure you want to discard it?',
            );
            if (commandDelete) {
                axios.delete(`/api/v1/trip/${useTrip.getOldSlug}`);
                next();
                useTrip.$reset();
            } else {
                next(false);
            }
        }
    }
    return;
});
const goBack = (): void => {
    router.push({ name: 'trips-list' });
};
</script>
<template>
    <Layout>
        <Header />
        <main class="">
            <div
                class="aside-overlay w-[265px] h-screen fixed top-0 z-[1] left-0 bottom-0"
            ></div>
            <aside
                class="w-[265px] fixed top-0 bg-white bottom-0 left-0 z-[9998] transition-all duration-300 ease-in-out"
            >
                <div class="pt-[104px]">
                    <div
                        class="ml-4 pl-4 mr-4 border-b border-base-20 pb-4 mb-3"
                    >
                        <GoBackButton @back="goBack" />
                    </div>
                    <TripAside
                        :active="currentSection"
                        @click="selectedMenu"
                        @toggle-control="toggleProfileControl"
                    />
                </div>
            </aside>
            <section class="pl-[298px]">
                <div class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto">
                    <div
                        v-if="customizeField"
                        class="transition-all duration-100"
                    >
                        <Transition name="fade">
                            <component
                                :is="customizeField"
                                @saved="showNextComponent"
                            ></component>
                        </Transition>
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>
