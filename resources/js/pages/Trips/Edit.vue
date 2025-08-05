<script setup lang="ts">
import Layout from "@/layouts/Layout.vue";
import TripAside from "@/pages/Trips/nav/TripAside.vue";
import { useAuthStore } from "@/store/useAuthStore";
import { useTripStore } from "@/store/useTripStore";
import { storeToRefs } from "pinia";
import { computed, onBeforeMount, onMounted, onUnmounted, ref, watchEffect } from "vue";
import { onBeforeRouteLeave, useRouter, useRoute } from "vue-router";
import TripDateSetting from "./TripDateSetting.vue";
import TripFaqSetting from "./TripFaqSetting.vue";
import TripGeneralSetting from "./TripGeneralSetting.vue";
import TripIncludesSetting from "./TripIncludesSetting.vue";
import TripInfoSetting from "./TripInfoSetting.vue";
import TripItinerarySetting from "./TripItinerarySetting.vue";
import TripMapSetting from "./TripMapSetting.vue";
import TripOthersSetting from "./TripOthersSetting.vue";
import CustomTourSetting from "./CustomTourSetting.vue";
import TripRoomSetting from "./TripRoomSetting.vue";
import TripPriceSetting from "./TripPriceSetting.vue";
import ExtraServices from "./TripExtraServiceSetting.vue";
import { getSeoData } from "@/services/seo";
import TheSectionHeader from "@/pages/Trips/components/TheSectionHeader.vue";
import SelectFile from "@/pages/Gallery/SelectFile.vue";
import { useEventBus } from "@/eventBus";
import PreviewLink from "@/components/PreviewLink.vue";
import CustomBookingLink from "./CustomBookingLink.vue";
import TripReviewSetting from "./TripReview/TripReviewSetting.vue";
import TravelInsuranceSetting from "./TravelInsurance/TravelInsuranceSetting.vue";
const { onEvent, offEvent } = useEventBus();

const authStore = useAuthStore();
const tripStore = useTripStore();
const { generalTrip, tripCheckerStack } = storeToRefs(tripStore);

const currentSection = ref<string>("GeneralSetting");
const ProfileControl = ref<boolean>(true);
const showTripUrl = ref(false);
const router = useRouter();
const route = useRoute();

const customizeField = computed(() => {
    switch (currentSection.value) {
        case "GeneralSetting":
            return TripGeneralSetting;
        case "ItinerarySetting":
            return TripItinerarySetting;
        case "IncludesSetting":
            return TripIncludesSetting;
        case "TripInfoSetting":
            return TripInfoSetting;
        case "PriceSetting":
            return TripPriceSetting;
        case "DateSetting":
            return TripDateSetting;
        case "TripMapSetting":
            return TripMapSetting;
        case "TripReviewSetting":
            return TripReviewSetting;
        case "TripFaqSetting":
            return TripFaqSetting;
        case "TripOthersSetting":
            return TripOthersSetting;
        case "CustomTourSetting":
            return CustomTourSetting;
        case "ExtraService":
            return ExtraServices;
        case "TripRoomSetting":
            return TripRoomSetting;
        case "CustomBookingLinkSetting":
            return CustomBookingLink;
        case "TravelInsuranceSetting":
            return TravelInsuranceSetting;
        default:
            if (currentSection.value.includes('CustomTourSetting')) {
                return CustomTourSetting;
            }
            return TripGeneralSetting;
    }
});

const selectedMenu = (menu: string) => {
    currentSection.value = menu;
};
// let seoSocialType = ref(null);
let seoSelectedImage = ref({
    facebook: null,
    twitter: null,
});
const seoData = ref<Array<any>>([]);
const fetchSeo = async (): void => {
    try {
        const response = await getSeoData();
        seoData.value = response.data.data;
    } catch (error) {
        console.log(error);
    }
};

function toggleProfileControl() {
    ProfileControl.value = !ProfileControl.value;
}

function showNextComponent(menu: string) {
    if (menu !== "CycleComplete") {
        currentSection.value = menu;
    }
    showTripUrl.value = true;
    setTimeout(() => {
        showTripUrl.value = false;
    }, 10000);
}

onBeforeRouteLeave((to, from, next) => {
    offEvent("tripSavedEventHandler");
    offEvent("removeSeoSelectedImage");

    if (to.name === "402") {
        tripStore.$reset();
        next();
    } else {
        tripStore.$reset();
        next();
    }
    return;
});
const goBack = (): void => {
    router.push({ name: "tour-listing" });
};
onBeforeMount(() => {
    tripCheckerStack.value.is_back = false;
    tripCheckerStack.value.slug = route.params.slug;
    generalTrip.value.slug = route.params.slug;
});

onMounted(() => {
    fetchSeo();
    onEvent("tripSavedEventHandler", (data) => {
        showTripUrl.value = true;
        setTimeout(() => {
            showTripUrl.value = false;
        }, 10000);
    });
    onEvent("removeSeoSelectedImage", (data) => {
        removeSeoSelectedImage(data?.socialType);
    });
});

const seoImage = ref(null);
const toggleImageModalGeneral = (socialType = null): void => {
    // seoSocialType = socialType;
    seoImage.value.openDialog(socialType);
};
const updateSelectedImages = (image, socialType = null): void => {
    // seoSocialType = socialType;
    seoSelectedImage.value[socialType] = image;
};

const removeSeoSelectedImage = (socialType) => {
    seoSelectedImage.value[socialType] = null;
};
// const tripUrl = computed(() => {
//     const { agency_domain } = authStore.user;
//     const { is_published } = tripCheckerStack.value;
//     const tripPath = seoData.value?.trip ?? '';
//     const { slug } = generalTrip.value;
//
//     if (is_published) {
//         return `${agency_domain}/${tripPath}/${slug}/`;
//     }
//
//     return `${agency_domain}/preview/${tripPath}/${slug}/`;
// });

watchEffect(() => {
    if (authStore.user.agency_domain && generalTrip.value.slug && (seoData.value.trip ?? "")) {
        const { is_published } = tripCheckerStack.value;
        if (is_published) {
            generalTrip.value.tripLink = `${authStore.user.agency_domain}/${
                seoData.value.trip ?? ""
            }/${generalTrip.value.slug}/`;
        } else {
            generalTrip.value.tripLink = `${authStore.user.agency_domain}/preview/${
                seoData.value.trip ?? ""
            }/${generalTrip.value.slug}/`;
        }
    }
});

</script>
<template>
    <Layout>
        <the-section-header
            :page-id="generalTrip.id ? generalTrip.id : null"
            :seoSelectedImage="seoSelectedImage"
            :showPostCategory="false"
            :trip-url="generalTrip.tripLink"
            :seoTripData="seoData.trip"
            @toggleImageModalGeneral="toggleImageModalGeneral"
            @updateSelectedImages="updateSelectedImages"
            :currentComponent="customizeField"
        >
        </the-section-header>
        <select-file
            ref="seoImage"
            title="Seo Image"
            @file-selected="updateSelectedImages"
        />
        <main class="">
            <div
                class="aside-overlay w-[282px] h-screen fixed top-0 z-[1] left-0 bottom-0"
            ></div>
            <aside
                class="w-[282px] fixed small-scroll top-0 bg-[#EEF4F9] bottom-0 left-0 z-[9998] overflow-y-auto transition-all duration-300 ease-in-out"
            >
                <div class="pt-[104px] pb-8">
                    <TripAside
                        :active="currentSection"
                        @click="selectedMenu"
                        @toggle-control="toggleProfileControl"
                    />
                </div>
            </aside>
            <section class="pl-[282px] ">
                <div class="max-w-[1139px] p-8 pr-16 laptop-md:pr-20 bg-white mx-auto ">
                    <div v-if="customizeField">
                        <transition name="slide-anim">
                            <component
                                :is="customizeField"
                                :current-section="currentSection"
                                @saved="showNextComponent"
                            ></component>
                        </transition>
                    </div>
                </div>
                <div
                    class="fixed bottom-6 right-8 text-white text-sm bg-[#000000d9] z-[9999] rounded-lg py-3 px-6"
                    v-if="showTripUrl && generalTrip.tripLink"
                >
                    <p class="inline-flex items-center">
                        Tour Updated.
                        <PreviewLink
                            v-if="tripCheckerStack.is_published"
                            :url="generalTrip.tripLink"
                            class="ml-6 underline-offset-4 font-normal hover:underline-offset-[6px] underline text-white hover:text-white/90 rounded-lg"
                        >
                            <template #linkContent> View Tour </template>
                        </PreviewLink>
                    </p>
                </div>
            </section>
        </main>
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
