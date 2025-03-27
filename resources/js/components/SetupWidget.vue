<script setup lang="ts">
import { onMounted, ref, computed } from "vue";
import { getTrips } from "@/services/trip";
import { getDomainData } from "@/services/domain";
import { isWebsiteBuilderSaved } from "@/services/global_setting/index.ts";
import { isGatewayConfigured } from "@/services/payment";
import { checkSmtpConfig } from "@/services/trip";
import FencyCheckedSvg from "@/svgs/FencyCheckedSvg.vue";
import CheckedSvg from "@/svgs/CheckedSvg.vue";
import ChevronRightSvg from "@/svgs/ChevronRightSvg.vue";
import { useEventBus } from "@/eventBus";
import { useAuthStore } from "@/store/useAuthStore";

const authStore = useAuthStore();
const { emitEvent } = useEventBus();

onMounted(async () => {
    await Promise.all([
        checkTripList(),
        checkLandingPage(),
        checkPayment(),
        checkDomain(),
        checkEmailNotification(),
    ]);
});
const steps = ref([
    {
        name: "Create a Tour",
        description:
            "Build your first tour package with itinerary, dates, pricing, and other details.",
        href: "trips-create",
        status: "upcoming",
        cta:"Tour Settings",
        label: "Customize",
    },
    {
        name: "Customize Your Website",
        description:
            "Tailor your site to match your brand and attract more customers.",
        href: "editor",
        status: "upcoming",
        cta:"Website Builder",
        label: "Customize",
    },
    {
        name: "Set Up Payment",
        description:
            "Enable secure payments to start accepting bookings online.",
        href: "payment-gateways",
        status: "upcoming",
        cta:"Payment Settings",
        label: "Connect",
    },
    {
        name: "Set Up Your Email Settings",
        description:
            "Configure your SMTP in Tripcart to ensure emails are sent from your own domain.",
        href: "notifications",
        status: "upcoming",
        cta:"Email Settings",
        label: "Connect",
    },

    {
        name: "Set Up Your Custom Domain",
        description:
            "Use your own domain to give your site a professional look. ",
        href: "custom-domain",
        status: "upcoming",
        cta:"Domain Settings",
        label: "Connect",
    },
]);
const setupWidget = ref({
    tripList: false,
    landingPage: false,
    paymentGateway: false,
    emailNotification: false,
    domain: false,
});
const setupWidgetStatus = () => {
    // Initialize all steps to "upcoming"
    steps.value.forEach((step) => {
        step.status = "upcoming";
    });

    const widgetKeys = Object.keys(setupWidget.value);
    

    let currentSet = false;

    widgetKeys.forEach((key, index) => {
        if (setupWidget.value[key]) {
            steps.value[index].status = "complete";
        } else if (!currentSet) {
            steps.value[index].status = "current";
            currentSet = true;
           
        }
    });

    // Check if all steps are complete
    const allComplete = steps.value.every(step => step.status === "complete");

    if (allComplete) {
        // If all steps are complete, ensure all statuses reflect "complete"
        
        steps.value.forEach(step => {
            step.status = "complete";
            emitEvent("setup-complete");
        });
    } else if (!currentSet) {
        // If no step is set to "current," set the last step as "current"
        steps.value[steps.value.length - 1].status = "current";
    }
       
};


// Check trip list
const checkTripList = async () => {
    try {
        const response = await getTrips();
        setupWidget.value.tripList = response.data?.data?.length > 0;
    } catch (error) {
        setupWidget.value.tripList = false;
    } finally {
        setupWidgetStatus();
    }
};

// Check domain
const checkDomain = async () => {
    try {
        const response = await getDomainData();
        setupWidget.value.domain =
            response.data?.data?.has_custom_domain ?? false;
    } catch (error) {
        setupWidget.value.domain = false;
    } finally {
        setupWidgetStatus();
    }
};

// Check landing page
const checkLandingPage = async () => {
    try {
        const response = await isWebsiteBuilderSaved();
        
        setupWidget.value.landingPage =
            response.data?.isWebsiteBuilderSaved ?? false;
    } catch (error) {
        setupWidget.value.landingPage = false;
    } finally {
        setupWidgetStatus();
    }
};

// Check payment gateway connection
const checkPayment = async () => {
    try {
        const response = await isGatewayConfigured();
        setupWidget.value.paymentGateway =
            response.data?.data?.credentials_count > 0 ? true : false;
    } catch (error) {
        setupWidget.value.paymentGateway = false;
        
    } finally {
        setupWidgetStatus();
    }
};

//Check email notification
const checkEmailNotification = async () => {
    try {
        const response = await checkSmtpConfig();
        setupWidget.value.emailNotification =
            response.data?.data?.integration !== null;
    } catch (error) {
        setupWidget.value.emailNotification = false;
    } finally {
        setupWidgetStatus();
    }
};


</script>

<template>
    <div class="border border-base-30 rounded-xl pb-6 mb-8">
        <div class="px-6 py-4 border-b border-base-30 mb-6">
            <h2 class="text-xl">Setup Guide</h2>
            <p class="text-base-70 text-sm">
                Follow these quick steps to launch your site. You can visit your staging site at 
                <a :href="'https://'+authStore.user?.subdomain_url+'?sessionId=' +authStore.user?.agency?.session_id" target="_blank" class="text-primary-100">{{ authStore.user?.subdomain_url }}.</a>
            </p>
        </div>
        <nav aria-label="Progress" class="px-6">
            <ol role="list" class="overflow-hidden">
                <li
                class="group"
                    v-for="(step, stepIdx) in steps"
                    :key="step.name"
                    :class="[stepIdx !== steps.length - 1 ? 'pb-6' : '', 'relative']"
                >
                    <div
                        v-if="stepIdx !== steps.length - 1"
                        :class="{
                            'absolute left-3 h-[calc(100%_-_36px)] z-[1] top-[33px] -ml-px mt-0.5 w-0.5': true,
                            'bg-primary-100': step.status === 'complete',
                            'bg-base-30': step.status !== 'complete'
                        }"
                        aria-hidden="true"
                    ></div>
                    <div class="flex items-center justify-between">
                        <router-link
                            :to="{ name: `${step.href}` }"
                            class="group relative flex items-baseline"
                            :class="{
                                'bg-white': step.status !== 'complete',
                                'items-baseline': true
                            }"
                            :aria-current="step.status === 'current' ? 'step' : false"
                        >
                            <span class="flex h-9 items-center" aria-hidden="true">
                                <span
                                    class="relative z-10 flex h-6 w-6 items-center justify-center rounded-full"
                                    :class="{
                                        'bg-primary-100': step.status === 'complete',
                                        'border border-primary-100 bg-white': step.status === 'current',
                                        'border border-base-100 bg-white': step.status !== 'complete' && step.status !== 'current'
                                    }"
                                >
                                    <span
                                        v-if="step.status === 'complete'"
                                        class="text-white"
                                    >
                                        <FencyCheckedSvg aria-hidden="true" />
                                    </span>
                                    <span
                                        v-else
                                        class="text-sm font-semibold"
                                        :class="{
                                            'text-primary-100': step.status === 'current',
                                            'text-base-100': step.status !== 'complete' && step.status !== 'current'
                                        }"
                                    >
                                        {{ stepIdx + 1 }}
                                    </span>
                                </span>
                            </span>
                            <span class="ml-3 flex min-w-0 flex-col">
                                <span class="text-sm font-medium">{{ step.name }}</span>
                                <span class="text-sm text-base-70">{{ step.description }}</span>
                            </span>
                        </router-link>
                        <!-- <span
                            v-if="step.status === 'complete'"
                            class="text-base-40 inline-flex items-center gap-2 font-medium"
                        >
                            Completed
                            <CheckedSvg class="w-4 h-4" />
                        </span> -->
                        <router-link
                        
                            :to="{ name: `${step.href}` }"
                            class=" inline-flex  items-center gap-2 font-medium"
                            :class="{
                                ' text-base-100 group-hover:text-primary-100': step.status !== 'complete',
                                'text-base-40': step.status === 'complete' 
                            }"
                            >
                            {{ step.cta }}
                            <ChevronRightSvg class="w-4 h-4" />
                        </router-link>
                    </div>
                </li>
            </ol>
        </nav>
    </div>
</template>