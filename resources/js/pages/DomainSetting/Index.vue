<script setup lang="ts">
import Button from "@/components/Button.vue";
import ButtonOutline from "@/components/ButtonOutline.vue";
import Header from "@/components/Header.vue";
import Input from "@/components/Input.vue";
import { useAuthStore } from "@/store/useAuthStore";
import ToolTip from "@/components/ToolTip.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import { onMounted, ref, watchEffect } from "vue";
import { createToaster } from "@/toast";
import ExternalLinkSvg from "@/svgs/ExternalLinkSvg.vue";
import EditSvg from "@/svgs/EditSvg.vue";
import WarningSvg from "@/svgs/WarningSvg.vue";
import CheckedCircleSvg from "@/svgs/CheckedCircleSvg.vue";
import CancelCircleSvg from "@/svgs/CancelCircleSvg.vue";
import PaymentUpgradeAlert from "@/components/PaymentUpgradeAlert.vue";
import {
    updateDomainData,
    getDomainData,
    checkDomainConnection,
} from "@/services/domain";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import YoutubeSvg from "@/svgs/YoutubeSvg.vue";
import FileSvg from "@/svgs/FileSvg.vue";

const toast = createToaster();
const is_saved = ref<Boolean>(false);
const authStore = useAuthStore();
const domainSubmitting = ref(false);
const toggleSubDomainAction = ref(false);
const toggleCustomDomainAction = ref(false);

const domain = authStore.user.domain;
interface agencyDataInterface {
    subdomain: string;
    has_custom_domain: boolean;
    has_sub_domain: boolean;
    check_custom_domain: boolean;
    custom_domain: string;
    nameserver_1: string;
    nameserver_2: string;
}

const agencyData = ref<agencyDataInterface>({
    subdomain: null,
    has_sub_domain: false,
    check_custom_domain: null,
    has_custom_domain: false,
    custom_domain: null,
    nameserver_1: null,
    nameserver_2: null,
});

const connectionStatus = ref(null);

onMounted(() => {
    getDomain();
});
const updateDomain = async (): void => {
    domainSubmitting.value = true;
    try {
        const response = await updateDomainData(agencyData.value);
        is_saved.value = !is_saved.value;
        toast.success(response.data.message);
    } catch (error) {
        if (error.response?.data?.message) {
            toast.error(error.response.data.message);
        }
    } finally {
        authStore.fetchUser();
        getDomain();
        domainSubmitting.value = false;
        toggleSubDomainAction.value = false;
    }
};
const getDomain = async (): void => {
    try {
        const response = await getDomainData();
        agencyData.value = response.data.data;
        agencyData.value.has_sub_domain = true;
        agencyData.value.check_custom_domain = true;
    } catch (error) {
        toast.error("Error while accessing domain information");
    }
};

const testConnection = async (): void => {
    if (agencyData.value.custom_domain) {
        try {
            let url = agencyData.value.custom_domain.replace(
                /(^\w+:|^)\/\//,
                "",
            );
            const response = await checkDomainConnection({ url: url });
            if (response) {
                connectionStatus.value = true;
            }
        } catch (error) {
            if (error.response.status == 418) {
                connectionStatus.value = false;
            }
        }
    }
};

const siteDomain = ref<string>("");
watchEffect(() => {
    if (authStore.user.agency_domain) {
        siteDomain.value = `${authStore.user.agency_domain}`;
    }
});

function SaveSubDomain() {
    agencyData.value.check_custom_domain =
        !agencyData.value.check_custom_domain;
}
async function SaveCustomDomain() {
    agencyData.value.check_custom_domain =
        !agencyData.value.check_custom_domain;
    await updateDomain();
    toggleCustomDomainAction.value = false;
}
</script>

<template>
    <Layout>
        <Header />

        <AsideMenu />
        <main class="pl-[282px] h-full custom-domain">
            <section class="max-w-[1139px] p-8 max-laptop-xl:pr-14 bg-white mx-auto">
                <div class="flex items-center justify-between">
                    <h2 class="text-3xl text-base-90 leading-[1.5]">
                        Custom Domain
                    </h2>
                    <div
                        class="inline-flex items-center [&>*:not(:first-child)]:border-l [&>*:not(:first-child)]:border-base-30 [&>*:not(:first-child)]:pl-3 [&>*:not(:first-child)]:ml-3"
                    >
                        <a
                            href="https://www.youtube.com/watch?v=Bl-J9G97B6U"
                            rel="noopener noreferrer nofollow"
                            target="_blank"
                            class="font-medium inline-flex items-center gap-3 text-sm hover:opacity-75"
                        >
                            <span class="text-alert-red">
                                <YoutubeSvg />
                            </span>
                            Video Tutorial
                        </a>
                        <a
                            href="https://docs.tripcart.com/article/custom-domain/"
                            rel="noopener noreferrer nofollow"
                            target="_blank"
                            class="font-medium inline-flex items-center gap-3 text-sm hover:opacity-75"
                        >
                            <span class="text-base-50">
                                <FileSvg />
                            </span>
                            Documentation
                        </a>
                    </div>
                </div>
                <div class="border-t border-base-30 my-2"></div>
                <Subdued class="text-base-70 text-sm">
                    When your website setup is complete and you’re ready to go
                    live, add your custom domain here! After adding it, DNS
                    propagation may take up to 24–48 hours to complete. During
                    this time, your site will not be accessible, and your new
                    domain may take a little while to fully connect. Don’t worry
                    - this is normal, and your site will be live soon!
                </Subdued>
                <div class="border-t border-base-20 my-6"></div>
                <div class="space-y-6">
                    <div class="flex flex-col tablet-md:flex-row gap-2 tablet-md:gap-4 mt-4">
                        <div
                            class="tablet-md:basis-[248px] inline-flex items-center gap-1.5"
                        >
                            <label
                                for="email_address"
                                class="text-sm font-semibold text-base-100"
                            >
                                Your Subdomain</label
                            >
                        </div>

                        <div class="flex-1 flex items-center gap-3">
                            <div
                                class="relative flex-1 transition-all duration-200 ease-in-out"
                            >
                                <Input
                                    type="text"
                                    placeholder="subdomain"
                                    class="w-full"
                                    v-model="agencyData.subdomain"
                                    :disabled="!toggleSubDomainAction"
                                />

                                <a
                                    :href="
                                        siteDomain +
                                        '?sessionId=' +
                                        authStore.user.agency.session_id
                                    "
                                    target="_blank"
                                    class="py-[11px] absolute top-2/4 -translate-y-2/4 right-0 text-primary-100 hover:bg-primary-100 hover:text-white border border-primary-40 bg-white inline-flex gap-2 items-center font-normal text-sm px-6 rounded-r"
                                >
                                    Preview
                                    <span>
                                        <ExternalLinkSvg />
                                    </span>
                                </a>
                            </div>
                            <transition
                                enter-active-class="transition ease-out duration-100"
                                enter-from-class="transform opacity-0 scale-95"
                                enter-to-class="transform opacity-100 scale-100"
                                leave-active-class="transition ease-in duration-75"
                                leave-from-class="transform opacity-100 scale-100"
                                leave-to-class="transform opacity-0 scale-95"
                            >
                                <span
                                    class="cursor-pointer text-base-50 hover:text-primary-100"
                                    @click.prevent="
                                        toggleSubDomainAction =
                                            !toggleSubDomainAction
                                    "
                                    v-if="!toggleSubDomainAction"
                                >
                                    <EditSvg />
                                </span>
                            </transition>
                            <transition
                                enter-active-class="transition ease-out duration-100"
                                enter-from-class="transform opacity-0 scale-95"
                                enter-to-class="transform opacity-100 scale-100"
                                leave-active-class="transition ease-in duration-75"
                                leave-from-class="transform opacity-100 scale-100"
                                leave-to-class="transform opacity-0 scale-95"
                            >
                                <div
                                    class="flex items-center gap-2"
                                    v-if="toggleSubDomainAction"
                                >
                                    <button
                                        class="text-alert-green"
                                        @click.prevent="
                                            (agencyData.has_sub_domain =
                                                !agencyData.has_sub_domain),
                                                updateDomain()
                                        "
                                    >
                                        <SpinnerSvg1 v-if="domainSubmitting" />
                                        <CheckedCircleSvg v-else />
                                    </button>
                                    <button
                                        class="text-alert-red"
                                        @click="
                                            toggleSubDomainAction =
                                                !toggleSubDomainAction
                                        "
                                    >
                                        <CancelCircleSvg />
                                    </button>
                                </div>
                            </transition>
                        </div>
                    </div>
                    <div
                        class="relative"
                        :class="
                            !authStore.user.plansAndUsages.accommodation
                                ? 'pb-20'
                                : ''
                        "
                    >
                        <div
                            class="flex flex-col tablet-md:flex-row gap-2 tablet-md:gap-4 mt-4"
                        >
                            <div
                                class="tablet-md:basis-[248px] inline-flex items-center gap-1.5"
                            >
                                <label
                                    for="email_address"
                                    class="text-sm font-semibold text-base-100"
                                >
                                    Custom Domain</label
                                >
                            </div>
                            <div class="flex-1 flex items-center gap-3">
                                <div
                                    class="flex items-center flex-1 transition-all"
                                >
                                    <Input
                                        type="url"
                                        class="text-base-40 pointer-events-none !border-r-0 basis-[100px] bg-base-10 rounded-tr-[0] rounded-br-[0]"
                                        value="https://"
                                        readonly
                                    />
                                    <Input
                                        type="text"
                                        class="w-full rounded-tl-[0] flex-1 rounded-bl-[0] transition-all"
                                        placeholder="example.com"
                                        v-model="agencyData.custom_domain"
                                        :disabled="!toggleCustomDomainAction"
                                    />
                                </div>
                                <transition
                                    enter-active-class="transition ease-out duration-100"
                                    enter-from-class="transform opacity-0 scale-95"
                                    enter-to-class="transform opacity-100 scale-100"
                                    leave-active-class="transition ease-in duration-75"
                                    leave-from-class="transform opacity-100 scale-100"
                                    leave-to-class="transform opacity-0 scale-95"
                                >
                                    <span
                                        v-if="!authStore.user.has_subscription"
                                    >
                                        <EditSvg />
                                    </span>
                                    <span
                                        class="cursor-pointer text-base-50 hover:text-primary-100"
                                        @click="
                                            toggleCustomDomainAction =
                                                !toggleCustomDomainAction
                                        "
                                        v-else-if="!toggleCustomDomainAction"
                                    >
                                        <EditSvg />
                                    </span>
                                </transition>
                                <transition
                                    enter-active-class="transition ease-out duration-100"
                                    enter-from-class="transform opacity-0 scale-95"
                                    enter-to-class="transform opacity-100 scale-100"
                                    leave-active-class="transition ease-in duration-75"
                                    leave-from-class="transform opacity-100 scale-100"
                                    leave-to-class="transform opacity-0 scale-95"
                                >
                                    <div
                                        class="flex items-center gap-2 transition-all"
                                        v-if="toggleCustomDomainAction"
                                    >
                                        <button
                                            class="text-alert-green"
                                            @click="SaveCustomDomain"
                                        >
                                            <SpinnerSvg1
                                                v-if="domainSubmitting"
                                            />
                                            <CheckedCircleSvg v-else />
                                        </button>
                                        <button
                                            class="text-alert-red"
                                            @click="
                                                toggleCustomDomainAction =
                                                    !toggleCustomDomainAction
                                            "
                                        >
                                            <CancelCircleSvg />
                                        </button>
                                    </div>
                                </transition>
                            </div>
                        </div>
                        <PaymentUpgradeAlert
                            :padding="true"
                            :margin="'mt-14'"
                            button-label="Select a Plan"
                            v-if="!authStore.user.has_subscription"
                            >Custom domain feature is available for subscribed
                            users only. Please upgrade to a paid plan to enable
                            this feature.</PaymentUpgradeAlert
                        >
                    </div>
                    <div
                        class="flex flex-col tablet-md:flex-row gap-4 mt-4"
                        v-if="agencyData.custom_domain"
                    >
                        <div
                            class="basis-[248px] inline-flex items-center gap-1.5"
                        >
                            <label
                                for="email_address"
                                class="text-sm font-semibold text-base-100"
                            >
                                Domain Status
                            </label>
                        </div>
                        <div class="flex items-center gap-4 flex-1">
                            <!-- if not active class="text-base-50"-->
                            <div
                                class="flex items-center gap-10 border-r border-base-30 pr-4"
                                v-if="connectionStatus !== null"
                            >
                                <div
                                    class="inline-flex items-center gap-1.5"
                                    v-if="connectionStatus"
                                >
                                    <!-- if not active class="text-base-50"-->
                                    <span class="inline-block text-alert-green">
                                        <svg
                                            width="20"
                                            height="20"
                                            viewBox="0 0 20 20"
                                            fill="none"
                                            xmlns="http://www.w3.org/2000/svg"
                                        >
                                            <path
                                                d="M8.6 14.6L15.65 7.55L14.25 6.15L8.6 11.8L5.75 8.95L4.35 10.35L8.6 14.6ZM10 20C8.61667 20 7.31667 19.7375 6.1 19.2125C4.88333 18.6875 3.825 17.975 2.925 17.075C2.025 16.175 1.3125 15.1167 0.7875 13.9C0.2625 12.6833 0 11.3833 0 10C0 8.61667 0.2625 7.31667 0.7875 6.1C1.3125 4.88333 2.025 3.825 2.925 2.925C3.825 2.025 4.88333 1.3125 6.1 0.7875C7.31667 0.2625 8.61667 0 10 0C11.3833 0 12.6833 0.2625 13.9 0.7875C15.1167 1.3125 16.175 2.025 17.075 2.925C17.975 3.825 18.6875 4.88333 19.2125 6.1C19.7375 7.31667 20 8.61667 20 10C20 11.3833 19.7375 12.6833 19.2125 13.9C18.6875 15.1167 17.975 16.175 17.075 17.075C16.175 17.975 15.1167 18.6875 13.9 19.2125C12.6833 19.7375 11.3833 20 10 20Z"
                                                fill="currentcolor"
                                            />
                                        </svg>
                                    </span>
                                    Pinging
                                </div>
                                <div
                                    class="inline-flex items-center gap-1.5"
                                    v-else
                                >
                                    <span class="inline-block text-alert-red">
                                        <svg
                                            width="20"
                                            height="20"
                                            viewBox="0 0 20 20"
                                            fill="none"
                                            xmlns="http://www.w3.org/2000/svg"
                                        >
                                            <path
                                                d="M10 20C7.34784 20 4.8043 18.9464 2.92893 17.0711C1.05357 15.1957 0 12.6522 0 10C0 7.34784 1.05357 4.8043 2.92893 2.92893C4.8043 1.05357 7.34784 0 10 0C12.6522 0 15.1957 1.05357 17.0711 2.92893C18.9464 4.8043 20 7.34784 20 10C20 12.6522 18.9464 15.1957 17.0711 17.0711C15.1957 18.9464 12.6522 20 10 20ZM15 9H5V11H15V9Z"
                                                fill="currentcolor"
                                            />
                                        </svg>
                                    </span>
                                    Outage
                                </div>
                            </div>
                            <ButtonOutline
                                class="px-4 py-[7px] text-sm"
                                @click="testConnection"
                            >
                                <span>
                                    <svg
                                        width="20"
                                        height="20"
                                        viewBox="0 0 20 20"
                                        fill="none"
                                        xmlns="http://www.w3.org/2000/svg"
                                    >
                                        <path
                                            d="M1.6665 8.33333C1.6665 8.33333 3.33732 6.05685 4.6947 4.69854C6.05208 3.34022 7.92784 2.5 9.99984 2.5C14.142 2.5 17.4998 5.85786 17.4998 10C17.4998 14.1421 14.142 17.5 9.99984 17.5C6.58059 17.5 3.69576 15.2119 2.79298 12.0833M1.6665 8.33333V3.33333M1.6665 8.33333H6.6665"
                                            stroke="currentcolor"
                                            stroke-width="1.67"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                        />
                                    </svg>
                                </span>
                                Refresh</ButtonOutline
                            >
                        </div>
                    </div>
                    <div
                        v-if="agencyData.has_custom_domain"
                        class="bg-[rgba(247,_144,_9,_0.06)] border border-[#F79009] py-3 px-4 rounded-lg"
                    >
                        <div class="">
                            <label
                                class="font-semibold text-base-100 pl-9 relative"
                            >
                                <span
                                    class="inline-block mr-4 align-text-bottom absolute left-0 -top-[3px]"
                                >
                                    <WarningSvg />
                                </span>
                                Instructions
                            </label>
                            <p class="text-base-80 mt-4 pl-9">
                                To complete your custom domain setup, add the
                                CNAME provided below to your domain’s DNS
                                settings. Need help? Check out our
                                <a
                                    href="https://docs.tripcart.com/article/custom-domain/"
                                    target="_blank"
                                    class="inline-block relative group hover:text-primary-100 cursor-pointer"
                                    rel="no-follow"
                                    >setup guide</a
                                >
                                for a step-by-step tutorial. If you run into any
                                issues, reach out via chat or email - we’re here
                                to help!
                            </p>
                            <div class="flex gap-6 mt-4 pl-9">
                                <div class="basis-[120px]">
                                    <span for="" class="font-semibold"
                                        >Type</span
                                    >
                                    <p class="mt-3 text-base-80">CNAME</p>
                                </div>
                                <div class="basis-[120px]">
                                    <span for="" class="font-semibold"
                                        >Host</span
                                    >
                                    <p class="mt-3 text-base-80">@</p>
                                </div>
                                <div class="">
                                    <span for="" class="font-semibold"
                                        >Value</span
                                    >
                                    <p class="mt-3 text-base-80">
                                        cname.ontripcart.com
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>
<style>
#app:has(.custom-domain) {
    height: 100%;
}
</style>
