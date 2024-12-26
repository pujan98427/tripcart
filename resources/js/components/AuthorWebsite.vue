<script setup lang="ts">
import DropdownCard from "./DropdownCard.vue";
import { getCurrentInstance, onMounted, ref } from "vue";
import ChevronDownSvg from "@/svgs/ChevronDownSvg.vue";
import { useAuthStore } from "@/store/useAuthStore.ts";
import LockSvg from "@/svgs/LockSvg.vue";
import Input from "./Input.vue";
import CopySvg from "@/svgs/CopySvg.vue";
import LinkSvg from "@/svgs/LinkSvg.vue";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import ExternalLinkSvg from "@/svgs/ExternalLinkSvg.vue";
import { useOnBoardingStore } from "@/store/useOnBoarding";
import OnboardingToolTip from "@/components/OnboardingToolTip.vue";
import { createToaster } from "@/toast";
import { useAccountStore } from "@/store/account.store.ts";
import SwitchToggle from "@/components/SwitchToggle.vue";

const authStore = useAuthStore();
const counter = ref<number>(1);
const expandDropdown = ref<boolean>(false);
const useOnBoarding = useOnBoardingStore();

const store = useAccountStore();
const toast = createToaster();
const allCacheLoading = ref(false);
const cloudflareCacheLoading = ref(false);
const siteCacheLoading = ref(false);
const hasSitePassword = ref(false);

function showDropdown() {
    if (expandDropdown.value) {
        expandDropdown.value = false;
        counter.value = 1;
    } else {
        expandDropdown.value = true;
    }
}

function outsideClicked() {
    if (expandDropdown.value) {
        if (counter.value > 1) {
            counter.value = 1;
            expandDropdown.value = false;
        } else {
            counter.value++;
        }
    }
}
function copyToClipboard() {
    const inputText = document.querySelector(".site-pwd");
    inputText.select();
    navigator.clipboard.writeText(inputText.value);
}
function nextWizard() {
    useOnBoarding.completeOnboarding();
}
const skipWizard = () => {
    useOnBoarding.isAsideMenuOnboarding = false; // Skip aside menu onboarding
    localStorage.setItem("showOnboardingModal", String(false));
};

async function clearAllCache() {
    try {
        allCacheLoading.value = true;
        const response = await store.allCacheClear();
        if (response?.data?.status == "success") {
            toast.success(response?.data?.message);
        } else {
            toast.error(response?.data?.message);
        }
    } catch (error) {
        toast.error(error?.response?.data?.message);
        allCacheLoading.value = false;
    } finally {
        allCacheLoading.value = false;
    }
}

async function clearSiteCache() {
    try {
        siteCacheLoading.value = true;
        const response = await store.cacheClear();
        if (response?.data?.status == "success") {
            toast.success(response?.data?.message);
        } else {
            toast.error(response?.data?.message);
        }
    } catch (error) {
        toast.error(error?.response?.data?.message);
        siteCacheLoading.value = false;
    } finally {
        siteCacheLoading.value = false;
    }
}

async function clearCloudflareCache() {
    try {
        cloudflareCacheLoading.value = true;
        const response = await store.purgeCloudflareCache();
        if (response?.data?.status == "success") {
            toast.success(response?.data?.message);
        } else {
            toast.error(response?.data?.message);
        }
    } catch (error) {
        toast.error(error?.response?.data?.message);
        cloudflareCacheLoading.value = false;
    } finally {
        cloudflareCacheLoading.value = false;
    }
}

const toggleSitePassword = async () => {
    try {
        const formData = {
            has_site_password: hasSitePassword.value,
        };
        const response = await store.dispatchToggleSitePassword(formData);
        if (response?.data?.status == "success") {
            toast.success(response?.data?.message);
        } else {
            toast.error(response?.data?.message);
        }
    } catch (error) {
        toast.error(error?.response?.data?.message);
    }
};
onMounted(() => {
    hasSitePassword.value = authStore.user?.agency?.has_site_password;
});
</script>

<template>
    <div class="relative">
        <button
            href="javascript:void(0);"
            class=""
            :aria-expanded="expandDropdown"
            aria-controls="website-list"
            @click.prevent="showDropdown"
        >
            <div
                class="text-sm w-[185px] px-6 py-[11px] text-white inline-flex gap-1.5 font-medium [background-image:linear-gradient(0deg,_rgba(0,_0,_0,_0.24)_0%,_rgba(0,_0,_0,_0.24)_100%)] rounded-full"
                :class="
                    expandDropdown
                        ? 'border-primary-100 border shadow-[0px_0px_0px_4px_rgba(42,_133,_255,_0.30)]'
                        : 'no-border'
                "
            >
                <span class="">
                    <svg
                        width="20"
                        height="20"
                        viewBox="0 0 20 20"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <g clip-path="url(#clip0_5802_495)">
                            <path
                                d="M1.6665 10H18.3332M1.6665 10C1.6665 14.6024 5.39746 18.3334 9.99984 18.3334M1.6665 10C1.6665 5.39765 5.39746 1.66669 9.99984 1.66669M18.3332 10C18.3332 14.6024 14.6022 18.3334 9.99984 18.3334M18.3332 10C18.3332 5.39765 14.6022 1.66669 9.99984 1.66669M9.99984 1.66669C12.0842 3.94865 13.2688 6.91005 13.3332 10C13.2688 13.09 12.0842 16.0514 9.99984 18.3334M9.99984 1.66669C7.91544 3.94865 6.73088 6.91005 6.6665 10C6.73088 13.09 7.91544 16.0514 9.99984 18.3334"
                                stroke="white"
                                stroke-width="1.67"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </g>
                        <defs>
                            <clipPath id="clip0_5802_495">
                                <rect width="20" height="20" fill="white" />
                            </clipPath>
                        </defs>
                    </svg>
                </span>
                <div class="flex-1 inline-flex justify-between items-center">
                    Visit Website
                    <span class="" :class="expandDropdown ? '' : 'rotate-180'">
                        <ChevronDownSvg />
                    </span>
                </div>
            </div>
        </button>
        <OnboardingToolTip
            v-if="useOnBoarding.isAuthorWebsiteOnboarding"
            :dropdown="true"
            :previous="false"
            :next="useOnBoarding.showNext"
            :title="'Visit Website'"
            :description="'Take a peek at your live website and let others see it too with shareable passwords.'"
            @nextClick="nextWizard"
            @onboardingAsideChange="skipWizard"
        />
        <!-- drop down -->
        <transition
            enter-active-class="transition ease-out duration-100"
            enter-from-class="transform opacity-0 scale-95"
            enter-to-class="transform opacity-100 scale-100"
            leave-active-class="transition ease-in duration-75"
            leave-from-class="transform opacity-100 scale-100"
            leave-to-class="transform opacity-0 scale-95"
        >
            <DropdownCard
                v-if="expandDropdown"
                id="website-list"
                class="min-w-[250px] top-[calc(100%_+_5px)] !py-0 left-2/4 -translate-x-2/4"
                :pointedArrow="false"
                @outside="outsideClicked"
            >
                <div class="m-3">
                    <a
                        :href="
                            authStore.user?.agency_domain +
                            '?sessionId=' +
                            authStore.user?.agency?.session_id
                        "
                        target="_blank"
                        class="px-3 cursor-pointer w-full text-left py-2.5 rounded-md flex items-center text-primary-100 gap-2 font-semibold text-sm bg-primary-10 text-base-50 hover:bg-primary-100 hover:text-white"
                    >
                        <span class=""> <ExternalLinkSvg /> </span>
                        {{ authStore.user?.agency?.title }}
                    </a>
                    <div class="flex items-center justify-between mt-3">
                        <label for="" class="text-sm font-medium"
                            >Site Protection</label
                        >
                        <SwitchToggle
                            v-model="hasSitePassword"
                            @update:model-value="toggleSitePassword"
                        />
                    </div>
                    <div
                        class="flex mt-2"
                        v-if="
                            authStore.user?.agency?.site_password &&
                            hasSitePassword
                        "
                    >
                        <span class="relative">
                            <span class="absolute top-2.5 left-2 text-base-50"
                                ><LockSvg
                            /></span>
                            <Input
                                ref="passwordInput"
                                readonly
                                class="pl-11 site-pwd openInput font-medium text-base-50 rounded-r-[0]"
                                :value="authStore.user?.agency?.site_password"
                            />
                        </span>
                        <span
                            title="Copy site password"
                            class="border border-base-30 p-2.5 cursor-pointer rounded-r-lg text-primary-100"
                            @click="copyToClipboard"
                        >
                            <CopySvg />
                        </span>
                    </div>

                    <div class="my-3"></div>
                    <span class="text-xs font-medium text-base-50"
                        >PURGE CACHE</span
                    >
                    <div class="border-t border-base-20 my-2"></div>
                    <button
                        class="inline-flex text-sm font-medium hover:text-primary-100"
                        :disabled="siteCacheLoading"
                        @click="clearSiteCache"
                    >
                        <SpinnerSvg1
                            v-if="siteCacheLoading"
                            class="mr-1 mt-0.5"
                        />
                        Site Cache
                    </button>
                    <div class="border-t border-base-20 my-2"></div>
                    <button
                        class="inline-flex text-sm font-medium hover:text-primary-100"
                        :disabled="cloudflareCacheLoading"
                        @click="clearCloudflareCache"
                    >
                        <SpinnerSvg1
                            v-if="cloudflareCacheLoading"
                            class="mr-1 mt-0.5"
                        />
                        Cloudflare Cache
                    </button>
                    <div class="border-t border-base-20 my-2"></div>
                    <button
                        class="inline-flex text-primary-100 text-sm mb-2 font-medium underline-offset-4 mt-1 underline hover:underline-offset-[6px]"
                        @click="clearAllCache"
                        :disabled="allCacheLoading"
                    >
                        <SpinnerSvg1
                            v-if="allCacheLoading"
                            class="mr-1 mt-0.5"
                        />
                        Clear All Cache
                    </button>
                </div>
            </DropdownCard>
        </transition>
    </div>
</template>
