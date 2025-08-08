<script setup lang="ts">
import Layout from "@/layouts/Layout.vue";
import TripAside from "@/pages/Trips/nav/TripAside.vue";
import { useTripStore } from "@/store/useTripStore";
import { storeToRefs } from "pinia";
import { computed, onBeforeMount, onMounted, ref, defineAsyncComponent } from "vue";
import { onBeforeRouteLeave } from "vue-router";
import TripGeneralSetting from "./TripGeneralSetting.vue";
import { deleteTrip } from "@/services/trip";
import TheSectionHeader from "@/pages/Trips/components/TheSectionHeader.vue";
import { useEventBus } from '@/eventBus';
import PreviewLink from "@/components/PreviewLink.vue";
import TripType from "./TripType.vue";
const { emitEvent, onEvent, offEvent } = useEventBus();

const tripStore = useTripStore();
const { generalTrip,tripCheckerStack } = storeToRefs(tripStore);

const currentSection = ref<string>("GeneralSetting");
const ProfileControl = ref<boolean>(true);
const showTripUrl = ref(false);
const useTrip = useTripStore();

const customizeField = computed(() => {
    switch (currentSection.value) {
        case "GeneralSetting":
            return TripGeneralSetting;
        case "ItinerarySetting":
            return defineAsyncComponent(
                () => import("./TripItinerarySetting.vue"),
            );
        case "IncludesSetting":
            return defineAsyncComponent(
                () => import("./TripIncludesSetting.vue"),
            );
        case "PriceSetting":
            return defineAsyncComponent(() => import("./TripPriceSetting.vue"));
        case "DateSetting":
            return defineAsyncComponent(() => import("./TripDateSetting.vue"));
        case "ExtraService":
            return defineAsyncComponent(() => import("./TripExtraServiceSetting.vue"));
        case "TripInfoSetting":
            return defineAsyncComponent(() => import("./TripInfoSetting.vue"));
        case "TripMapSetting":
            return defineAsyncComponent(() => import("./TripMapSetting.vue"));
        case "TripReviewSetting":
            return defineAsyncComponent(() => import("./TripReview/TripReviewSetting.vue"));
        case "TripFaqSetting":
            return defineAsyncComponent(() => import("./TripFaqSetting.vue"));
        case "TripOthersSetting":
            return defineAsyncComponent(() => import("./TripOthersSetting.vue"));
        case "CustomTourSetting":
            return defineAsyncComponent(() => import("./CustomTourSetting.vue"));
        case "TripRoomSetting":
            return defineAsyncComponent(() => import("./TripRoomSetting.vue"));
        case "CustomBookingLinkSetting":
            return defineAsyncComponent(() => import("./CustomBookingLink.vue"));
        case "TravelInsuranceSetting":
            return defineAsyncComponent(() => import("./TravelInsurance/TravelInsuranceSetting.vue"));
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

const seoData = ref<Array<any>>([]);

onBeforeRouteLeave(async (to, from, next) => {
    offEvent('tripSavedEventHandler');
    if (to.name === "402") {
        useTrip.$reset();
        next();
    } else {
        if (useTrip.isTripSaved) {
            useTrip.$reset();
            next();
        } else {
            const commandDelete = window.confirm(
                "The tour has not been saved. Are you sure you want to discard it?",
            );
            if (commandDelete) {
                await deleteTrip(useTrip.getOldSlug);
                next();
                useTrip.$reset();
            } else {
                next(false);
            }
        }
    }
    return;
});

onBeforeMount(() => {
    tripCheckerStack.value.is_back = false;
});
onMounted(() => {
    tripCheckerStack.value.slug='';
    tripCheckerStack.value.is_published=false;
    generalTrip.value.slug = '';
    onEvent('tripSavedEventHandler', (data) => {
        showTripUrl.value = true;
        setTimeout(() => {
            showTripUrl.value = false;
        }, 10000);
      });
});
</script>
<template>
    <Layout>
        <the-section-header
            :page-id="generalTrip.id ? generalTrip.id : null"
            :showPostCategory="false"
            :currentComponent="customizeField"
        >
            General
        </the-section-header>
        <main class="">
            <div
                class="aside-overlay w-[282px] h-screen fixed top-0 z-[1] left-0 bottom-0"
            ></div>
            <aside
                class="w-[282px] fixed small-scroll top-0 pb-8 bg-[#EEF4F9] bottom-0 left-0 z-[9998] transition-all duration-300 ease-in-out"
            >
                <div class="pt-[104px] pb-8">
                    <TripAside
                        :active="currentSection"
                        @click="selectedMenu"
                        @toggle-control="toggleProfileControl"
                    />
                </div>
            </aside>

            <section class="pl-[282px]">
                <div class="max-w-[1139px] p-8 pr-16 laptop-md:pr-20 bg-white mx-auto">
                    <div
                        v-if="customizeField"
                        class="transition-all duration-100"
                    >
                        <transition name="slide-anim">
                            <component :is="customizeField"></component>
                        </transition>
                    </div>
                </div>
                <div
                    class="fixed bottom-6 right-6 text-white text-sm bg-[#000000d9] z-[9999] rounded-lg py-3 px-6"
                    v-if="showTripUrl && useTrip.generalTrip.tripLink"
                >
                    <p class="inline-flex items-center">
                        Tour Created.
                        <PreviewLink
                            v-if="tripCheckerStack.is_published"
                            :url="useTrip.generalTrip.tripLink"
                            class="ml-6 underline-offset-4 font-normal hover:underline-offset-[6px] underline text-white hover:text-white/90 rounded-lg"
                        >
                            <template #linkContent>
                                View Tour
                            </template>
                        </PreviewLink>
                    </p>
                </div>
            </section>
        </main>
        <TripType />
    </Layout>
</template>
<style scoped>
@keyframes slide-up-enter {
    0% {
        transform: translateX(10px);
        opacity: 0;
    }
    100% {
        transform: translateX(0);
        opacity: 1;
    }
}

@keyframes slide-up-leave {
    0% {
        transform: translateX(0);
        opacity: 1;
    }
    100% {
        transform: translateX(-10px);
        opacity: 0;
    }
}

.slide-anim-enter-active,
.slide-anim-leave-active {
    animation-duration: 0.2s;
    animation-fill-mode: both;
}

.slide-anim-enter-active {
    animation-name: slide-up-enter;
}

.slide-anim-leave-active {
    animation-name: slide-up-leave;
    position: absolute;
}
</style>
