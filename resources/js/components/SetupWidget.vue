<script setup lang="ts">
import { onMounted, ref, computed } from "vue";
import { getTrips } from "@/services/trip";
import { getDomainData } from "@/services/domain";
import { isGlobalSettingSaved } from "@/services/global_setting/index.ts";
import { isGatewayConfigured } from "@/services/payment";
import FencyCheckedSvg from "@/svgs/FencyCheckedSvg.vue";
import CheckedSvg from "@/svgs/CheckedSvg.vue";
import ChevronRightSvg from "@/svgs/ChevronRightSvg.vue";
import { useEventBus } from "@/eventBus";

const { emitEvent } = useEventBus();

onMounted(async () => {
    await Promise.all([
        checkTripList(),
        checkLandingPage(),
        checkDomain(),
        checkPayment(),
    ]);
});
const steps = ref([
    {
        name: "Create a Tour",
        description:
            "Build your first tour package with itinerary, dates, pricing, and other details.",
        href: "trips-create",
        status: "upcoming",
        label: "Customize",
    },
    {
        name: "Customize Your Website",
        description:
            "Tailor your site to match your brand and attract more customers.",
        href: "editor",
        status: "upcoming",
        label: "Customize",
    },
    {
        name: "Set Up Payment",
        description:
            "Enable secure payments to start accepting bookings online.",
        href: "payment-gateways",
        status: "upcoming",
        label: "Connect",
    },

    {
        name: "Set Up Your Custom Domain",
        description:
            "Use your own domain to give your site a professional look. ",
        href: "custom-domain",
        status: "upcoming",
        label: "Connect",
    },
]);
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




const setupWidget = ref({
    tripList: false,
    paymentGateway: false,
    landingPage: false,
    domain: false,
});

// Check trip list
const checkTripList = async () => {
    try {
        const response = await getTrips();
        setupWidget.value.tripList = response.data?.data?.length > 1;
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
        const response = await isGlobalSettingSaved();
        setupWidget.value.landingPage =
            response.data?.isGlobalSettingSaved ?? false;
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
        console.log(setupWidget.value);
        console.log(steps.value);
    }
};



</script>

<template>
    <div class="border border-base-30 rounded-xl pb-6 mb-8">
        <div class="px-6 py-4 border-b border-base-30 mb-6">
            <h2 class="text-xl">Setup Guide</h2>
            <p class="text-base-70">
                Follow these quick steps to launch your site.
            </p>
        </div>
        <nav aria-label="Progress" class="px-6">
            <ol role="list" class="overflow-hidden">
                <li
                    v-for="(step, stepIdx) in steps"
                    :key="step.name"
                    :class="[
                        stepIdx !== steps.length - 1 ? 'pb-10' : '',
                        'relative',
                    ]"
                >
                    <template v-if="step.status === 'complete'">
                        <div
                            v-if="stepIdx !== steps.length - 1"
                            class="absolute left-3 h-[calc(100%_-_36px)] top-[33px] -ml-px mt-0.5 w-0.5 bg-primary-100"
                            aria-hidden="true"
                        />
                        <div class="flex items-center justify-between">
                            <a
                                href="javascript:void(0)"
                                class="group relative flex items-baseline cursor-default"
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
                                <span class="ml-3 flex min-w-0 flex-col">
                                    <span class="text-sm font-medium">{{
                                        step.name
                                    }}</span>
                                    <span class="text-sm text-base-70">{{
                                        step.description
                                    }}</span>
                                </span>
                            </a>
                            <span
                                class="text-base-40 inline-flex items-center gap-2 font-medium"
                                >Completed
                                <CheckedSvg class="w-4 h-4" />
                            </span>
                        </div>
                    </template>
                    <template v-else-if="step.status === 'current'">
                        <div
                            v-if="stepIdx !== steps.length - 1"
                            class="absolute left-3 h-[calc(100%_-_36px)] top-[33px] -ml-px mt-0.5 w-0.5 bg-base-30"
                            :class="
                                step.status !== 'complete' ? 'opacity-40' : ''
                            "
                            aria-hidden="true"
                        />
                        <div class="flex items-center justify-between">
                            <router-link
                                :to="{ name: `${step.href}` }"
                                class="group relative flex items-baseline"
                                :class="
                                    (step.status !== 'complete') &
                                    (step.status !== 'current')
                                        ? 'opacity-40'
                                        : ''
                                "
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
                                <span class="ml-3 flex min-w-0 flex-col">
                                    <span class="text-sm font-medium">{{
                                        step.name
                                    }}</span>
                                    <span class="text-sm text-base-70">{{
                                        step.description
                                    }}</span>
                                </span>
                            </router-link>
                            <router-link
                                :to="{ name: `${step.href}` }"
                                class="text-base-100 inline-flex hover:text-primary-100 items-center gap-2 font-medium"
                                >{{ step.label }}
                                <ChevronRightSvg class="w-4 h-4" />
                            </router-link>
                        </div>
                    </template>
                    <template v-else>
                        <div
                            v-if="stepIdx !== steps.length - 1"
                            class="absolute left-3 h-[calc(100%_-_36px)] top-[33px] -ml-px mt-0.5 w-0.5 bg-base-30"
                            :class="
                                (step.status !== 'complete') &
                                (step.status !== 'current')
                                    ? 'opacity-40'
                                    : ''
                            "
                            aria-hidden="true"
                        />
                        <div class="flex items-center justify-between">
                            <router-link
                                :to="{ name: `${step.href}` }"
                                :class="
                                    (step.status !== 'complete') &
                                    (step.status !== 'current')
                                        ? 'opacity-40'
                                        : ''
                                "
                                class="group relative flex items-baseline bg-white"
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
                                <span class="ml-3 flex min-w-0 flex-col">
                                    <span
                                        class="text-sm font-medium text-base-100"
                                        >{{ step.name }}</span
                                    >
                                    <span class="text-sm text-base-70">{{
                                        step.description
                                    }}</span>
                                </span>
                            </router-link>

                            <router-link
                                :to="{ name: `${step.href}` }"
                                class="text-base-100 inline-flex hover:text-primary-100 items-center gap-2 font-medium"
                                >{{ step.label }}
                                <ChevronRightSvg class="w-4 h-4" />
                            </router-link>
                        </div>
                    </template>
                </li>
            </ol>
        </nav>
    </div>
</template>
