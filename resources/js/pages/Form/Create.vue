<script setup lang="ts">
import { ref,computed } from "vue";
import Header from "./Header.vue";
import AsideMenu from "./AsideMenu.vue";
import Field from "./Field.vue";
import Settings from "./Settings.vue";
import Button from "@/components/Button.vue";
import TableLoader from "@/components/TableLoader.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import ValidationError from "@/components/ValidationError.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import ToolTip from "@/components/ToolTip.vue";
import ChevronRightSvg from "@/svgs/ChevronRightSvg.vue";
import SlashDividerSvg from "@/svgs/SlashDividerSvg.vue";
import PreviewSvg from "@/svgs/PreviewSvg.vue";

import AddSvg from "@/svgs/AddSvg.vue";
import SearchField from "@/components/SearchField.vue";
import EyeSvg from "@/svgs/EyeSvg.vue";
import CopySvg from "@/svgs/CopySvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";

const show_delete_modal = ref(false);
const currentSection = ref<string>("Field");
const ProfileControl = ref<boolean>(true);
// const confirmDelete = (): void => {
//     show_delete_modal.value = false;
// };
const customizeField = computed(() => {
    switch (currentSection.value) {
        case "Field":
            return Field;
        case "Settings":
            return Settings;
        default:
            return Field;
    }
});

const selectedMenu = (menu: string) => {
    currentSection.value = menu;
};

function toggleProfileControl() {
    ProfileControl.value = !ProfileControl.value;
}
</script>

<template>
    <Header />
    <div
        class="aside-overlay w-[265px] h-screen fixed top-0 z-[1] left-0 bottom-0"
    ></div>
    <aside
        class="w-[265px] fixed top-0 bg-primary-10 bottom-0 left-0 z-[9998] transition-all duration-300 ease-in-out"
    >
        <div class="pt-[104px] h-screen overflow-y-auto small-scroll">
            <AsideMenu
                :active="currentSection"
                @click="selectedMenu"
                @toggle-control="toggleProfileControl"
            />
        </div>
    </aside>
    <main class="pl-[298px]">
        <section class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto">
            <div v-if="customizeField" class="transition-all duration-100">
                <transition name="slide-anim">
                    <component
                        :is="customizeField"
                        @saved="showNextComponent"
                    ></component>
                </transition>
            </div>
        </section>
    </main>
</template>
