<script setup lang="ts">
import {  computed } from "vue";
import SettingSvg from "@/svgs/SettingSvg.vue";

import MarkerPinSvg from "@/svgs/MarkerPinSvg.vue";


interface PropsInterface {
    active: string;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    active: "GeneralSetting",
});

const emits = defineEmits<{
    (event: "click", menu: string): void;
    (event: "toggleControl"): void;
}>();

function showProfileMenu(menu: string, index: number) {
    emits("click", menu);
    return activeTab;
}

const asideMenus = [
    {
        name: "Fields",
        icon: SettingSvg,
        event: "Field",
    },
    {
        name: "Settings",
        icon: MarkerPinSvg,
        event: "Settings",
    },
];

const activeTab = computed(() => {
    return asideMenus.findIndex((m) => m.event === props.active);
});
</script>

<template>
    <ul>
        <template v-for="(menu, index) in asideMenus" :key="index">
            <li
                class="relative cursor-pointer font-semibold text-sm hyphen mt-1 mx-4 text-base-50 transition-all duration-300 rounded ease-in-out hover:text-primary-100 hover:bg-primary-20"
                :class="
                    activeTab == index ? ' text-primary-100 bg-primary-20' : ''
                "
                 @click="showProfileMenu(menu.event, index)"
            >
                <a href="javascript:void(0)" class="block px-6 py-3">
                    <div class="relative">
                        <span
                            class="inline-block align-middle mr-3.5 max-w-[20px] w-full"
                        >
                            <component :is="menu.icon"></component>
                        </span>
                        <span class="align-middle">{{ menu.name }}</span>
                        <!-- <button class="absolute right-0 top-1.5 rotate-180 text-inherit">
          <ChevronDownSvg />
        </button> -->
                    </div>
                </a>
            </li>
        </template>
    </ul>
</template>
