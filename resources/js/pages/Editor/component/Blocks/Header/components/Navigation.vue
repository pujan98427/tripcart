<script setup lang="ts">
import { reactive, computed, watch, onMounted, ref } from "vue";
import Bars3IconSvgVue from "@/svgs/Bars3IconSvg.vue";
import ChevronDownSvgVue from "@/svgs/ChevronDownSvg.vue";
import UserCircleSvg from "@/svgs/UserCircleSvg.vue";
import { getSpecificNavigation } from "@/services/editor";
import { useBuilderStore } from "@/store/useBuilderStore.js";
const builderStore = useBuilderStore();
const navigations = ref({});

interface PropsInterface {
    navigation_id: string | number;
    stickyMenu?: boolean;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    navigation_id: "default",
    stickyMenu: false,
});
const getNavigations = async () => {
    try {
        const response = await getSpecificNavigation(props.navigation_id);
        navigations.value = response.data;
    } catch (error) {
        console.warn(error.message);
    }
};

onMounted(() => {
    getNavigations();
});

watch(props, () => {
    getNavigations();
}, { deep: true });
</script>
<template>
    <nav aria-label="Global" class="flex items-center justify-center">
        <div class="flex lg:hidden">
            <button
                class="-m-2.5 inline-flex items-center justify-center rounded-lg p-2.5 text-base-100"
                type="button"
            >
                <span class="sr-only">Open main menu</span>
                <Bars3IconSvgVue />
            </button>
        </div>
        <div class="hidden lg:block" v-if="props.stickyMenu">
            <ul
                class="lg:flex desktop-menu font-medium lg:gap-x-8 lg:gap-y-4 flex-wrap"
                
            >
                <li
                    v-for="(navigation, index) in navigations"
                    :key="index"
                    :class="
                        'relative group' +
                        (navigation.links && navigation.links.length > 0
                            ? ' has-children'
                            : '')
                    "
                >
                    <a
                        v-if="navigation.links && navigation.links.length < 1"
                        href="javascript:void(0);"
                        class="whitespace-nowrap text-[clamp(16px,5vw,var(--siteNavigationMenuFontSize))] text-base-100 group-hover:text-[rgb(var(--primary-color-100))]"
                       
                        >{{ navigation.label }}</a
                    >
                    <span
                        v-else
                        class="inline-flex group items-center gap-2 text-base-100 cursor-pointer text-[clamp(16px,5vw,var(--siteNavigationMenuFontSize))]"
                        
                    >
                        {{ navigation.label }}
                        <span
                            class="inline-block rotate-180 text-base-100 group-hover:text-[rgb(var(--primary-color-100))]"
                            
                        >
                            <ChevronDownSvgVue />
                        </span>
                    </span>
                    <ul
                        class="sub-menu opacity-0 font-semibold rounded-lg invisible absolute top-full right-0 z-10 shadow-8 min-w-[230px]"
                    >
                        <li
                            v-for="(
                                secondLevel, levelindex
                            ) in navigation.links"
                            :key="levelindex"
                            :class="
                                secondLevel.links &&
                                secondLevel.links.length > 0
                                    ? ' has-children'
                                    : ''
                            "
                            class="relative group"
                        >
                            <template
                                v-if="
                                    secondLevel.links &&
                                    secondLevel.links.length > 0
                                "
                            >
                                <a
                                    href="javascript:void(0);"
                                    class="px-3.5 py-2 flex justify-between items-center hover:text-primary-100"
                                >
                                    {{ secondLevel.label }}
                                    <span class="inline-block rotate-90">
                                        <ChevronDownSvgVue />
                                    </span>
                                </a>
                                <ul
                                    class="sub-menu opacity-0 font-semibold rounded-lg invisible absolute z-10 bg-white shadow-8 min-w-[230px]"
                                >
                                    <li
                                        v-for="(
                                            thirdLevel, thirdindex
                                        ) in secondLevel['links']"
                                        :key="thirdindex"
                                        class="relative group"
                                    >
                                        <a
                                            href="javascript:void(0);"
                                            class="px-3.5 py-2 block hover:text-primary-100"
                                            >{{ thirdLevel.label }}</a
                                        >
                                    </li>
                                </ul>
                            </template>
                            <a
                                v-else
                                href="javascript:void(0);"
                                class="px-3.5 py-2 block hover:text-primary-100"
                                >{{ secondLevel.label }}</a
                            >
                        </li>
                    </ul>
                </li>
            </ul>
        </div>

        <div class="hidden lg:block" v-else>
            <ul
                class="lg:flex font-medium desktop-menu flex-wrap"
                :class="
                    (builderStore.userBlockLayouts[0].identifier,
                    builderStore.userBlockLayouts[0].identifier == 'header_four'
                        ? ''
                        : 'lg:gap-x-8 lg:gap-y-4')
                "
            >
                <li
                    v-for="(navigation, index) in navigations"
                    :key="index"
                    :class="
                        'relative group' +
                        (navigation.links && navigation.links.length > 0
                            ? ' has-children'
                            : '')
                    "
                >
                    <a
                        v-if="navigation.links && navigation.links.length < 1"
                        href="javascript:void(0);"
                        class="whitespace-nowrap text-[clamp(16px,5vw,var(--siteNavigationMenuFontSize))] text-[rgb(var(--header-nav-text-color))]"
                        :class="
                            builderStore.userBlockLayouts[0].identifier ==
                            'header_four'
                                ? 'inline-block px-4 py-6 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]'
                                : 'group-hover:text-[rgb(var(--primary-color-100))]'
                           "
                        >
                            <span class="inline-block align-text-top mr-1" v-if="navigation.gid.includes(':id/client')">
                                <UserCircleSvg />
                            </span>
                            {{ navigation.label }}
                        </a>
                    <span
                        v-else
                        class="inline-flex group items-center gap-2 text-[rgb(var(--header-nav-text-color))] cursor-pointer text-[clamp(16px,5vw,var(--siteNavigationMenuFontSize))]"
                        :class="
                            builderStore.userBlockLayouts[0].identifier ==
                            'header_four'
                                ? 'px-4 py-6 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]'
                                : 'hover:text-[rgb(var(--primary-color-100))]'
                           "
                    >
                        {{ navigation.label }}
                        <span
                            class="inline-block rotate-180 text-[rgb(var(--header-nav-text-color))]"
                            :class="
                                builderStore.userBlockLayouts[0].identifier ==
                                'header_four'
                                    ? ' group-hover:text-[rgb(var(--white-color))]'
                                    : 'group-hover:text-[rgb(var(--primary-color-100))]'
                            "
                        >
                            <ChevronDownSvgVue />
                        </span>
                    </span>
                    <ul
                        class="sub-menu opacity-0 font-semibold rounded-lg invisible absolute top-full right-0 z-10 shadow-8 min-w-[230px]"
                    >
                        <li
                            v-for="(
                                secondLevel, levelindex
                            ) in navigation.links"
                            :key="levelindex"
                            :class="
                                secondLevel.links &&
                                secondLevel.links.length > 0
                                    ? ' has-children'
                                    : ''
                            "
                            class="relative group"
                        >
                            <template
                                v-if="
                                    secondLevel.links &&
                                    secondLevel.links.length > 0
                                "
                            >
                                <a
                                    href="javascript:void(0);"
                                    class="px-3.5 py-2 flex justify-between items-center hover:text-primary-100"
                                >
                                    {{ secondLevel.label }}
                                    <span class="inline-block rotate-90">
                                        <ChevronDownSvgVue />
                                    </span>
                                </a>
                                <ul
                                    class="sub-menu opacity-0 rounded-lg invisible absolute z-10 bg-white shadow-8 min-w-[230px]"
                                >
                                    <li
                                        v-for="(
                                            thirdLevel, thirdindex
                                        ) in secondLevel['links']"
                                        :key="thirdindex"
                                        class="relative group"
                                    >
                                        <a
                                            href="javascript:void(0);"
                                            class="px-3.5 py-2 block hover:text-primary-100"
                                            >{{ thirdLevel.label }}</a
                                        >
                                    </li>
                                </ul>
                            </template>
                            <a
                                v-else
                                href="javascript:void(0);"
                                class="px-3.5 py-2 block hover:text-primary-100"
                                >{{ secondLevel.label }}</a
                            >
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>
</template>
