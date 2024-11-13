<script setup lang="ts">
import { onMounted, ref } from "vue";
import { getTrips } from "@/services/trip";
import {
    getDomainData,
} from "@/services/domain";
import { isGlobalSettingSaved } from "@/services/global_setting/index.ts";
import FencyCheckedSvg from "@/svgs/FencyCheckedSvg.vue";


onMounted(() => {
 
    checkTripList();
    checkLandingPage();
    checkDomain();
});
const steps = ref([
    {
        name: "Add Your Tour Packages",
        description: "Upload and configure tour packages with descriptions, pricing, and images.",
        href: "#",
        status: "upcoming",
    },
    {
        name: "Connect Your Payment Gateway",
        description: "Set up secure payment methods to start accepting bookings.",
        href: "#",
        status: "upcoming",
    },
    {
        name: "Set Up Email Notifications",
        description: "Automate booking confirmations and follow-up emails for smooth communication.",
        href: "#",
        status: "upcoming",
    },
    {
        name: "Setup Your Landing Page",
        description: "Create a captivating landing page to highlight your top tours and offers.",
        href: "#",
        status: "upcoming",
    },
    {
        name: "Connect Your Domain",
        description: "Link a custom domain to personalize and enhance your website's branding.",
        href: "#",
        status: "upcoming",
    },
]);
const setupWidgetStatus = () => {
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

    if (!currentSet) {
        steps.value[steps.value.length - 1].status = "current";
    }
};


const setupWidget = ref({
    tripList: false,
    paymentGateway: false,
    emailNotification: false,
    landingPage: false,
    domain: false,
});
const checkTripList = async () => {
    try {
        const response = await getTrips();
        if (response.data && response.data.data && response.data.data.length > 1) {
            setupWidget.value.tripList = true;
            
        } else {
            setupWidget.value.tripList = false;
        }
    } catch (error) {
        setupWidget.value.tripList = false;
    } finally {
        setupWidgetStatus();
    }
};
const checkDomain = async () => {
    try {
        const response = await getDomainData();
        if ( response.data.data.has_custom_domain ) {
            setupWidget.value.domain = true;
        } else {
            setupWidget.value.domain = false;
        }
    } catch (error) {
        setupWidget.value.domain = false;
    } finally {
        setupWidgetStatus();
        
    }
};
const checkLandingPage = async () => {
    try {
        const response = await isGlobalSettingSaved();
        
        if (response.data.isGlobalSettingSaved) {
            setupWidget.value.landingPage = true;
        } else {
            setupWidget.value.landingPage = false;
        }
    } catch (error) {
        setupWidget.value.landingPage = false;
    } finally {
        setupWidgetStatus();

     
    }
};


</script>

<template>
  <div class="border border-base-30 rounded-xl pb-6 mb-8">
                        <h2
                            class="px-6 py-4 text-xl border-b border-base-30 mb-6"
                        >
                            Getting Started
                        </h2>
                        <nav aria-label="Progress" class="px-6">
                            <ol role="list" class="overflow-hidden">
                                <li
                                    v-for="(step, stepIdx) in steps"
                                    :key="step.name"
                                    :class="[
                                        stepIdx !== steps.length - 1
                                            ? 'pb-10'
                                            : '',
                                        'relative',
                                        step.status !== 'complete' &&
                                        step.status !== 'current'
                                            ? 'opacity-40'
                                            : '',
                                    ]"
                                >
                                    <template v-if="step.status === 'complete'">
                                        <div
                                            v-if="stepIdx !== steps.length - 1"
                                            class="absolute left-3 h-[calc(100%_-_36px)] top-[33px] -ml-px mt-0.5  w-0.5 bg-primary-100"
                                            aria-hidden="true"
                                        />
                                        <a
                                            :href="step.href"
                                            class="group relative flex items-start"
                                        >
                                            <span class="flex h-9 items-center">
                                                <span
                                                    class="relative z-10 flex h-6 w-6 items-center justify-center rounded-full bg-primary-100"
                                                >
                                                    <FencyCheckedSvg
                                                        class="text-white"
                                                        aria-hidden="true"
                                                    />
                                                </span>
                                            </span>
                                            <span
                                                class="ml-3 flex min-w-0 flex-col"
                                            >
                                                <span
                                                    class="text-sm font-medium"
                                                    >{{ step.name }}</span
                                                >
                                                <span
                                                    class="text-sm text-base-70"
                                                    >{{
                                                        step.description
                                                    }}</span
                                                >
                                            </span>
                                        </a>
                                    </template>
                                    <template
                                        v-else-if="step.status === 'current'"
                                    >
                                        <div
                                            v-if="stepIdx !== steps.length - 1"
                                            class="absolute left-3 h-[calc(100%_-_36px)] top-[33px] -ml-px mt-0.5  w-0.5 bg-base-30"
                                            aria-hidden="true"
                                        />
                                        <a
                                            :href="step.href"
                                            class="group relative flex items-start"
                                            aria-current="step"
                                        >
                                            <span
                                                class="flex h-9 items-center"
                                                aria-hidden="true"
                                            >
                                                <span
                                                    class="relative z-10 flex h-6 w-6 items-center justify-center rounded-full border border-primary-100 bg-white"
                                                >
                                                    <span
                                                        class="text-sm font-semibold text-primary-100"
                                                    >
                                                        {{ stepIdx + 1 }}</span
                                                    >
                                                </span>
                                            </span>
                                            <span
                                                class="ml-3 flex min-w-0 flex-col"
                                            >
                                                <span
                                                    class="text-sm font-medium "
                                                    >{{ step.name }}</span
                                                >
                                                <span
                                                    class="text-sm text-base-70"
                                                    >{{
                                                        step.description
                                                    }}</span
                                                >
                                            </span>
                                        </a>
                                    </template>
                                    <template v-else>
                                        <div
                                            v-if="stepIdx !== steps.length - 1"
                                            class="absolute left-3 h-[calc(100%_-_36px)] top-[33px] -ml-px mt-0.5  w-0.5 bg-base-30"
                                            aria-hidden="true"
                                        />
                                        <a
                                            :href="step.href"
                                            class="group relative flex items-start bg-white"
                                        >
                                            <span
                                                class="flex h-9 items-center bg-white"
                                                aria-hidden="true"
                                            >
                                                <span
                                                    class="relative z-10 flex h-6 w-6 items-center justify-center rounded-full border border-gray-300 bg-white group-hover:border-gray-400"
                                                >
                                                    <span
                                                        class="text-sm font-semibold text-base-40"
                                                        >{{ stepIdx + 1 }}</span
                                                    >
                                                </span>
                                            </span>
                                            <span
                                                class="ml-3 flex min-w-0 flex-col"
                                            >
                                                <span
                                                    class="text-sm font-medium text-base-100"
                                                    >{{ step.name }}</span
                                                >
                                                <span
                                                    class="text-sm text-base-70"
                                                    >{{
                                                        step.description
                                                    }}</span
                                                >
                                            </span>
                                        </a>
                                    </template>
                                </li>
                            </ol>
                        </nav>
                    </div>
</template>
