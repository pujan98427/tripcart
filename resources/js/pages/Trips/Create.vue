<script setup>
import { ref,computed } from "vue";
import TripAside from '@/pages/Trips/nav/TripAside.vue';
import TripGeneralSetting from "./TripGeneralSetting.vue"
import TripItinerarySetting from "./TripItinerarySetting.vue"
import TripIncludesSetting from "./TripIncludesSetting.vue"
import TripPriceSetting from "./TripPriceSetting.vue"
import TripDateSetting from "./TripDateSetting.vue"
import TripInfoSetting from "./TripInfoSetting.vue"
import TripMapSetting from "./TripMapSetting.vue"
import TripFaqSetting from "./TripFaqSetting.vue"
import TripOthersSetting from "./TripOthersSetting.vue"
import TripTopHeader from "./nav/TripTopHeader.vue";
const currentModal = ref(null);
const ProfileControl  = ref(true)
const customizeField = computed({
    get: () => {
        switch (currentModal.value) {
            case "GeneralSetting":
                return TripGeneralSetting;
            case "ItinerarySetting":
                return TripItinerarySetting;
            case "IncludesSetting":
                return TripIncludesSetting;
            case "PriceSetting":
                return TripPriceSetting;
            case "DateSetting":
                return TripDateSetting;
            case "TripInfoSetting":
                return TripInfoSetting;
            case "TripMapSetting":
                return TripMapSetting;
            case "TripFaqSetting":
                return TripFaqSetting;
            case "TripOthersSetting":
                return TripOthersSetting;
            default:
                return TripGeneralSetting;
        }
    },
});
function backFromMenu() {
    currentModal.value = null;
}
const selectedMenu = (menu) => {
    currentModal.value = menu;
};
function toggleProfileControl(){
    ProfileControl.value= !(ProfileControl)
}
</script>
<template>
    <div class="min-h-full h-auto bg-base-20">

        <main class=" h-auto">
            <div class="aside-overlay w-[265px]   h-screen fixed top-0 z-[1] left-0 bottom-0"></div>
            <aside class=" w-[265px] fixed top-0 bottom-0 left-0 z-[9999] transition-all duration-300 ease-in-out">
                <TripAside   @click="selectedMenu" @toggleControl ="toggleProfileControl"/>
            </aside>

            <section class=" h-auto  transition-all duration-100  ease-in-out pl-[265px]">
                <TripTopHeader /> 
                <div class=""  v-if="customizeField">
                        <component
                            :is="customizeField"
                            @back="backFromMenu"
                        ></component>
                    </div>
            </section>
        </main>
    </div>
</template>
