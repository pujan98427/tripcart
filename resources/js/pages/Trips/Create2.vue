<script setup>
import { computed, ref, onMounted } from "vue";
import Profile from "@/components/PortfolioModal/Profile.vue";
import SocialLinks from "@/components/PortfolioModal/SocialLinks.vue";
import Faq from "@/components/PortfolioModal/Faq.vue";
import Testimonials from "@/components/PortfolioModal/Testimonials.vue";
import Package from "@/components/PortfolioModal/Package.vue";
import WheelofLifeModal from "@/components/PortfolioModal/WheelofLife.vue";
import AboutYou from "@/components/PortfolioModal/AboutYou.vue";
import Certifications from "@/components/PortfolioModal/Certifications.vue";
import ExtraInfo from "@/components/PortfolioModal/ExtraInfo.vue";
import PublicProfile from "@/components/PortfolioModal/PublicProfile.vue";
import Label from "@/components/PortfolioModal/Label.vue";
import TripAside from "@/pages/Trips/TripAside.vue";
const currentModal = ref(null);
const ProfileControl  = ref(true)
onMounted(() => {
    fetchProfile();
});


const customizeField = computed({
    get: () => {
        switch (currentModal.value) {
            case "profile":
                return Profile;
            case "links":
                return SocialLinks;
            case "wheelOfLife":
                return WheelofLifeModal;
            case "Package":
                return Package;
            case "aboutYou":
                return AboutYou;
            case "certifications":
                return Certifications;
            case "extraInformation":
                return ExtraInfo;
            case "testimonials":
                return Testimonials;
            case "faqs":
                return Faq;
            case "label":
                return Label;
            case "public_profile":
                return PublicProfile;
            default:
                return null;
        }
    },
});




function backFromMenu() {
    currentModal.value = null;
}

const customizeModal = ref();

const selectedMenu = (menu) => {
    currentModal.value = menu;
};

function toggleProfileControl(){
    ProfileControl.value= !(ProfileControl)
}
</script>

<template>
    <div class="min-h-full h-auto">
       
        <main class="relative">
             <div
                class="aside-overlay w-[390px] shadow-12 bg-white h-screen fixed top-0 z-[1] left-0 bottom-0"
            ></div> 
            <aside
                class="shadow-12 w-[340px] fixed top-0 bottom-0 left-0 z-[9999] transition-all duration-300 ease-in-out" v-if="ProfileControl" 
            >
                <TripAside v-if="!currentModal" @click="selectedMenu" @toggleControl ="toggleProfileControl" />
                <div 
                    class="p-6 h-screen overflow-y-auto small-scroll"
                    v-if="customizeField"
                >
                    <div class="pt-12">
                        <component
                            :is="customizeField"
                            @back="backFromMenu"
                            ref="customizeModal"
                        ></component>
                    </div>
                </div>
            </aside>

            <section class=" h-full overflow-hidden transition-all duration-100 ease-in-out">
                pujan
               
            </section>

        </main>
    </div>
</template>

