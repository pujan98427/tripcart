<script setup lang="ts">
import { onMounted, onUnmounted, ref } from "vue";
import useAuthHelper from "@/composables/useAuthHelper";
import { useEventBus } from "@/eventBus";
import SiteBranding from "@/components/SiteBranding.vue";
import FeaturedIconSvg from "@/svgs/FeaturedIconSvg.vue";
import FileSvg from "@/svgs/FileSvg.vue";
import LocationSvg from "@/svgs/LocationSvg.vue";

const { redirectIfAuthenticated } = useAuthHelper();
const disabled = ref(true);
const { onEvent, offEvent } = useEventBus();
const getRouterLinkTo = (routeName) => {
    return disabled.value==true ? null: { name: routeName };
};
onMounted(() => {
    redirectIfAuthenticated();
    onEvent("enableLink", () => {
        disabled.value = false;
    });
});

onUnmounted(() => {
    offEvent("enableLink");
});
</script>

<template>
    <div class="h-screen overflow-y-auto p-4">
        <div class="flex h-full">
            <div class="max-w-[476px] p-8 w-full bg-primary-10">
                <SiteBranding />
                <div
                    class="mt-24 [&>*:not(:last-child)]:pb-8 [&>*:not(:last-child)]:before:content-[''] [&>*:not(:last-child)]:before:absolute [&>*:not(:last-child)]:before:top-[12px] [&>*:not(:last-child)]:before:h-[calc(100%_+_10px)] [&>*:not(:last-child)]:before:border-l [&>*:not(:last-child)]:before:border [&>*:not(:last-child)]:before:border-[rgb(var(--base-color-30))] [&>*:not(:last-child)]:before:w-[1px] [&>*:not(:last-child)]:before:left-[16px] sm:[&>*:not(:last-child)]:before:left-[24px]"
                >
                    <router-link
                        :to="getRouterLinkTo('agency-info') "
                        @enable-link="disabled"
                        active-class="active"
                        aria-current="step"
                        class="group relative flex items-start gap-4"
                    >
                        <span
                            class="flex items-center shadow-[0px_1px_2px_0px_rgba(16,_24,_40,_0.05)]"
                            aria-hidden="true"
                        >
                            <span
                                class="relative z-10 flex h-12 w-12 items-center justify-center rounded-lg border border-base-30 bg-white"
                            >
                                <FeaturedIconSvg />
                            </span>
                        </span>
                        <span class="flex min-w-0 flex-col">
                            <span class="font-semibold text-base-100">
                                Website Setup
                            </span>
                            <span class="text-base-90">
                                Enter company name and subdomain
                            </span>
                        </span>
                    </router-link>
                    <router-link
                        :to="getRouterLinkTo('website-info') "
                        active-class="active"
                        aria-current="step"
                        class="group relative flex items-start gap-4"
                        :class="disabled ? 'opacity-50': ''"
                        :disabled="disabled"
                    >
                        <span
                            class="flex items-center shadow-[0px_1px_2px_0px_rgba(16,_24,_40,_0.05)]"
                            aria-hidden="true"
                        >
                            <span
                                class="relative z-10 flex h-12 w-12 items-center justify-center rounded-lg border border-base-30 bg-white"
                            >
                                <FileSvg />
                            </span>
                        </span>
                        <span class="flex min-w-0 flex-col">
                            <span class="font-semibold text-base-100">
                                Website Information
                            </span>
                            <span class="text-base-90">
                                A few details about your company
                            </span>
                        </span>
                    </router-link>
                    <router-link
                        :to="getRouterLinkTo('agency-address') "
                        active-class="active"
                        aria-current="step"
                        class="group relative flex items-start gap-4"
                    >
                        <span
                            class="flex items-center shadow-[0px_1px_2px_0px_rgba(16,_24,_40,_0.05)]"
                            aria-hidden="true"
                        >
                            <span
                                class="relative z-10 flex h-12 w-12 items-center justify-center rounded-lg border border-base-30 bg-white"
                            >
                                <LocationSvg />
                            </span>
                        </span>
                        <span class="flex min-w-0 flex-col">
                            <span class="font-semibold text-base-100">
                                Business Address
                            </span>
                            <span class="text-base-90">
                                Start collaborating with your team
                            </span>
                        </span>
                    </router-link>
                    <!-- <component
                        :is="disabled ? 'span' : 'router-link'"
                        active-class="active"
                        :to="{ name: 'website-info' }"
                        >Website Information</component
                    >
                    <component
                        :is="disabled ? 'span' : 'router-link'"
                        active-class="active"
                        :to="{ name: 'agency-address' }"
                        >Business Address</component
                    > -->
                </div>
            </div>

            <div class="mt-4 self-center flex-1">
                <div class="max-w-[530px] mx-auto">
                    <router-view />
                </div>
            </div>
        </div>
    </div>
</template>
<style scoped>

</style>
