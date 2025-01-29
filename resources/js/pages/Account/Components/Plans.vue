<script setup>
import { ref, onMounted, computed, watch } from "vue";
import Button from "@/components/Button.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import CheckedCircleSvg from "@/svgs/CheckedCircleSvg.vue";
import CheckedSmallSvg from "@/svgs/CheckedSmallSvg.vue";
import SendSvg from "@/svgs/SendSvg.vue";
import PlaneSvg from "@/svgs/PlaneSvg.vue";
import PlaneUpSvg from "@/svgs/PlaneUpSvg.vue";
import vSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import { useAuthStore } from "@/store/useAuthStore";
import { cancelSubscription, getPlan } from "@/services/invoice";
import { useRoute, useRouter } from "vue-router";
import CancelCircleSvg from "@/svgs/CancelCircleSvg.vue";
import ToolTip from "@/components/ToolTip.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import { createToaster } from "@/toast";
import Modal from "@/components/Modal.vue";

const toast = createToaster();
const activePlan = ref({});
let plans = ref([]);
const isYearlyPlan = ref(true);
const cancellationModalToggle = ref(false);
const changePlan = ref("");
const agencySubscriptionTime = ref("");
const router = useRouter();
onMounted(getPlans);

async function getPlans() {
    let response = await getPlan();
    plans.value = response.data.plans;
    activePlan.value = response.data.active_plan;
    agencySubscriptionTime.value = response.data.agency_subscription_time;
}

const upgradablePlans = computed(() => {
    return plans.value.map((plan) => {
        return {
            name: plan.name,
            value:
                isYearlyPlan.value == true
                    ? plan.annual_string
                    : plan.monthly_string,
        };
    });
});
const useAuth = useAuthStore();

watch(
    () => changePlan.value,
    () => {
        if (changePlan.value) {
            window.location.href = `/${changePlan.value.value}/stripe/checkout`;
        }
    },
);

const CheckoutTo = (url) => {
    const plan_info = plans.value.find(
        (plan) =>
            plan.annual_string === url.split("/")[1] ||
            plan.monthly_string === url.split("/")[1],
    );
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({
        event: "begin_checkout",
        ecommerce: {
            items: [
                {
                    item_id: useAuth.user._agency_key,
                    item_name:
                        plan_info.name +
                        " - " +
                        (isYearlyPlan.value ? "Yearly" : "Monthly"),
                    currency: "USD",
                    price: isYearlyPlan.value
                        ? parseFloat(plan_info.annual_charge)
                        : parseFloat(plan_info.monthly_charge),
                    quantity: 1,
                },
            ],
        },
    });
    window.location.href = url;
};
const cancelLoading = ref(false);
const cancelSubscriptionPlan = async (payload) => {
    try {
        cancelLoading.value = true;
        const response = await cancelSubscription(payload);
        if (response.status === 200) {
            getPlans();
            window.scrollTo(0, 0);
        }
        toast.success(response.data.message);
    } catch (error) {
        toast.error(error.response.data.message);
    } finally {
        cancelLoading.value = false;
        cancellationModalToggle.value = false;
    }
};
function closeModal() {
    cancellationModalToggle.value = false;
}
</script>

<template>
    <div class="">
        <h2 class="text-3xl">Plans</h2>
        <div
            class="border-t border-base-30 mt-6 mx-[calc(50%_-_50vw)] w-screen"
        ></div>

        <div
            class="flex justify-between items-center gap-4 mt-8 border border-primary-100 rounded-lg py-4 px-6"
            v-if="activePlan.is_canceled"
        >
            <div class="flex-1">
                <h4 class="text-lg font-semibold">
                    Really Cancel Subscription
                </h4>
                <p class="mt-1">
            Your subscription to <strong>{{activePlan.title}}</strong> expires on
                    <strong>{{activePlan.next_bill_date}}</strong>. If you cancel your
                    subscription, you can undo the action and keep your
                    subscription active.
                </p>
            </div>
            <Button
                :loading="cancelLoading"
                class="max-w-[245px] px-6 py-4 md:whitespace-nowrap"
                @click.prevent="cancelSubscriptionPlan({ cancel: false })"
            >
                KEEP MY SUBSCRIPTION
            </Button>
        </div>
        <div
            class="bg-[#FFF5EB] border border-[#E3B98E] mt-12 px-6 py-4 rounded-lg mb-6"
            v-if="useAuth.user?.is_subscribed === false"
        >
            <div class="space-y-1">
                <p class="text-sm pl-9 relative text-base-100">
                    <span
                        class="inline-block mr-4 align-text-bottom absolute left-0 top-0"
                    >
                        <svg
                            width="22"
                            height="19"
                            viewBox="0 0 22 19"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path
                                d="M0 19L11 0L22 19H0ZM11 16C11.2833 16 11.5208 15.9042 11.7125 15.7125C11.9042 15.5208 12 15.2833 12 15C12 14.7167 11.9042 14.4792 11.7125 14.2875C11.5208 14.0958 11.2833 14 11 14C10.7167 14 10.4792 14.0958 10.2875 14.2875C10.0958 14.4792 10 14.7167 10 15C10 15.2833 10.0958 15.5208 10.2875 15.7125C10.4792 15.9042 10.7167 16 11 16ZM10 13H12V8H10V13Z"
                                fill="#F2983E"
                            />
                        </svg>
                    </span>
                    <span v-if="useAuth.user?.trial_remaining_days > 0">
                        Your free trial will expire in
                        {{ useAuth.user?.trial_remaining_days }} days.
                    </span>
                    <span v-else
                        >Your
                        <span
                            v-text="
                                useAuth.user?.has_subscription
                                    ? 'subscription'
                                    : 'free trial'
                            "
                        ></span>
                        has been expired.</span
                    >
                    Get first 3 months for just $1/month.
                </p>
            </div>
        </div>

        <div class="grid gap-5 grid-cols-2 mt-8" v-if="activePlan?.title">
            <div class="border border-base-30 rounded-lg">
                <div class="p-6">
                    <span class="font-semibold">Your Plan</span>
                    <h3 class="mt-2.5 text-3xl">{{ activePlan.title }}</h3>
                    <p
                        class="mt-2 text-base-60 text-sm"
                        v-if="activePlan.is_expired"
                    >
                        {{
                            activePlan.days > 0
                                ? `Expired ${activePlan.days} days ago`
                                : "Expired"
                        }}
                    </p>
                    <p class="mt-2 text-base-60 text-sm" v-else>
                        {{ activePlan.days }} days left
                    </p>
                </div>
                <div class="border-b border-base-30"></div>
                <div class="p-6">
                    <v-select
                        class="w-full text-sm mt-1 font-semibold"
                        v-model="changePlan"
                        :options="upgradablePlans"
                        clearable
                        label="name"
                        placeholder="Change Plan"
                    >
                    </v-select>
                </div>
            </div>
            <div class="border border-base-30 rounded-lg">
                <div class="p-6">
                    <span class="font-semibold">Next Bill</span>
                    <h3 class="mt-2.5 text-3xl">
                        <span v-if="activePlan.next_bill_amount">{{
                            activePlan.next_bill_amount
                        }}</span>
                    </h3>
                    <p class="mt-2 text-base-60 text-sm">
                        on {{ activePlan.next_bill_date }}
                    </p>
                </div>
                <div class="border-b border-base-30"></div>
                <div class="p-6">
                    <router-link
                        class="group rounded block text-center px-6 py-[13px] text-sm border font-semibold transition-all text-base-70 border-base-30 shadow-1 hover:bg-primary-100 hover:text-white hover:border-primary-100 w-full"
                        :to="{ name: 'payment-history' }"
                        >View Transaction History</router-link
                    >
                </div>
            </div>
        </div>

        <h2 class="text-3xl text-center mt-12">
            Plans to Grow Your Travel Business
        </h2>

        <div class="mt-6">
            <div class="flex item-center text-center justify-center">
                <div class="relative">
                    <div
                        class="flex items-center text-sm justify-center font-medium text-base-80 gap-4"
                    >
                        <span :class="!isYearlyPlan ? 'text-primary-100' : ''"
                            >Monthly</span
                        >
                        <SwitchToggle v-model="isYearlyPlan" />
                        <span :class="isYearlyPlan ? 'text-primary-100' : ''"
                            >Yearly</span
                        >
                    </div>
                </div>
            </div>

            <div class="mt-10 grid gap-5 grid-cols-3">
                <div
                    v-for="(plan, index) in plans"
                    :key="index"
                    class="border border-base-30 pt-8 px-4 pb-4 rounded-lg"
                    :class="
                        plans.length - 2 === index
                            ? 'text-white  bg-primary-100'
                            : 'flex flex-col justify-between'
                    "
                >
                    <div class="">
                        <div class="flex items-center justify-between">
                            <span
                                class="inline-block"
                                :class="
                                    plans.length - 2 === index
                                        ? ''
                                        : 'text-primary-100'
                                "
                            >
                                <SendSvg v-if="index === 0" />
                                <PlaneSvg v-else-if="index === 1" />
                                <PlaneUpSvg v-else-if="index === 2" />
                            </span>
                            <span
                                v-if="plans.length - 2 === index"
                                class="text-sm font-semibold rounded-[30px] leading-[14px] px-2.5 py-2 bg-[rgba(255,_255,_255,_0.16)]"
                                >🔥 Most Popular</span
                            >
                        </div>
                        <h2
                            class="text-3xl font-semibold mt-4"
                            :class="
                                plans.length - 2 === index ? 'text-white' : ''
                            "
                        >
                            {{ plan?.name }}
                        </h2>
                        <p
                            class="text-sm mt-1 leading-[1.7]"
                            :class="
                                plans.length - 2 === index ? '' : 'text-base-80'
                            "
                        >
                            {{ plan?.description }}
                        </p>

                        <p
                            v-if="isYearlyPlan || agencySubscriptionTime <= 3"
                            class="mt-4 text-lg relative font-semibold before:content-[''] before:absolute before:left-0 before:right-0 before:w-11 before:top-[12px] before:-translate-x-[3px] before:h-0.5 before:bg-alert-red"
                            :class="
                                plans.length - 2 === index ? '' : 'text-base-70'
                            "
                        >
                            <template v-if="agencySubscriptionTime <= 3">
                                <template v-if="isYearlyPlan">
                                    ${{ plan.annual_charge }}
                                </template>
                                <template v-else>
                                    ${{ plan.monthly_charge }}
                                </template>
                            </template>
                            <template v-else>
                                <template v-if="isYearlyPlan">
                                    ${{ plan.monthly_charge }}
                                </template>
                            </template>
                        </p>
                        <div class="inline-flex items-stretch mt-4">
                            <strong class="text-[64px] leading-[64px]">
                                <template v-if="agencySubscriptionTime <= 3">
                                    $1
                                </template>
                                <template v-else>
                                    ${{
                                        isYearlyPlan
                                            ? plan.annual_charge
                                            : plan.monthly_charge
                                    }}
                                </template>
                            </strong>
                            <span
                                class="text-sm ml-2 self-end"
                                :class="
                                    plans.length - 2 === index
                                        ? ''
                                        : 'text-base-70'
                                "
                                >/ month</span
                            >
                        </div>

                        <template v-if="agencySubscriptionTime <= 3">
                            <p
                                class="mt-4 text-sm"
                                :class="
                                    plans.length - 2 === index
                                        ? ''
                                        : 'text-base-80'
                                "
                            >
                                {{
                                    isYearlyPlan
                                        ? `$1/month for the first 3 months in your first year, then $${plan.annual_charge}/month. Billed annually.`
                                        : `$1/month for the first 3 months in your first year, then $${plan.monthly_charge}/month.`
                                }}
                            </p>
                        </template>
                        <div class="mt-4">
                            <a
                                v-if="
                                    useAuth.user.is_subscribed &&
                                    [
                                        plan.monthly_string,
                                        plan.annual_string,
                                    ].includes(activePlan.subscription_string)
                                "
                                @click="
                                    CheckoutTo(
                                        `/${isYearlyPlan ? plan.annual_string : plan.monthly_string}/stripe/checkout`,
                                    )
                                "
                                class="rounded block mt-3 w-full border shadow-1 text-sm text-base-40 cursor-pointer font-semibold px-6 py-2.5 text-center pointer-events-none"
                                disabled="true"
                            >
                                Your Current Plan
                            </a>
                            <Button
                                class="w-full"
                                @click="
                                    CheckoutTo(
                                        `/${isYearlyPlan ? plan.annual_string : plan.monthly_string}/stripe/checkout`,
                                    )
                                "
                                v-else
                                :class="
                                    plans.length - 2 === index
                                        ? '  !bg-white !text-primary-100 hover:!bg-primary-100 hover:!border-white hover:!text-white'
                                        : ''
                                "
                                >Get Started</Button
                            >
                        </div>
                        <div class="mt-6">
                            <p class="text-sm">Features Included:</p>
                            <ul class="text-sm space-y-4 mt-4">
                                <li
                                    v-for="(feature, fIndex) in plan.features"
                                    :key="fIndex"
                                >
                                    <CheckedCircleSvg
                                        class="inline-flex mr-4"
                                        :class="
                                            plans.length - 2 === index
                                                ? 'text-white'
                                                : 'text-alert-green'
                                        "
                                        v-if="feature.is_available"
                                    />
                                    <CancelCircleSvg
                                        class="inline-flex mr-4"
                                        :class="
                                            plans.length - 2 === index
                                                ? 'text-white'
                                                : 'text-alert-red'
                                        "
                                        v-else
                                    />
                                    <span class="">
                                        <span
                                            v-if="feature.is_available"
                                            v-html="feature.title"
                                        />
                                        <span
                                            class=""
                                            v-else
                                            v-html="feature.title"
                                        />
                                        <span
                                            class="group relative inline-block align-text-bottom"
                                        >
                                            <HelpToolSvg
                                                class="ml-1 cursor-pointer"
                                                :class="
                                                    plans.length - 2 === index
                                                        ? ''
                                                        : 'text-base-50'
                                                "
                                            />
                                            <ToolTip
                                                v-if="feature.tooltip"
                                                class="!z-[99999]"
                                                >{{ feature.tooltip }}
                                            </ToolTip>
                                        </span>
                                    </span>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <a
                        v-if="
                            useAuth.user.is_subscribed &&
                            [plan.monthly_string, plan.annual_string].includes(
                                activePlan.subscription_string,
                            )
                        "
                        @click="
                            CheckoutTo(
                                `/${isYearlyPlan ? plan.annual_string : plan.monthly_string}/stripe/checkout`,
                            )
                        "
                        class="rounded block mt-3 w-full border shadow-1 text-sm text-base-40 cursor-pointer font-semibold px-6 py-2.5 text-center pointer-events-none"
                        disabled="true"
                    >
                        Your Current Plan
                    </a>
                    <Button
                        class="w-full"
                        @click="
                            CheckoutTo(
                                `/${isYearlyPlan ? plan.annual_string : plan.monthly_string}/stripe/checkout`,
                            )
                        "
                        v-else
                        :class="
                            plans.length - 2 === index
                                ? 'mt-6 w-full !bg-white !text-primary-100 hover:!bg-primary-100 hover:!border-white hover:!text-white'
                                : ''
                        "
                        >Get Started</Button
                    >
                </div>
            </div>
        </div>

        <div
            class="border rounded-lg border-base-30 flex items-center justify-between py-2 px-4 mt-8"
        >
            <div class="flex items-center">
                <span class="inline-block mr-4">
                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        width="24"
                        height="25"
                        viewBox="0 0 24 25"
                        fill="none"
                    >
                        <g clip-path="url(#clip0_4181_2560)">
                            <path
                                d="M12 0.133545L11.43 0.403545L0.93 4.81354L0 5.20355V6.13354C0 11.1135 2.01 15.4935 4.41 18.7035C5.61 20.2935 6.9 21.6135 8.16 22.5435C9.42 23.4735 10.65 24.1335 12 24.1335C13.38 24.1335 14.58 23.4735 15.84 22.5435C17.1 21.6135 18.39 20.2935 19.59 18.7035C21.99 15.4935 24 11.1135 24 6.13354V5.20355L23.07 4.81354L12.57 0.403545L12 0.133545ZM12 3.40354V21.1335C11.88 21.1335 11.01 20.9235 10.02 20.2035C9.03 19.4835 7.89 18.3135 6.84 16.9335C4.70935 14.0682 3.43974 10.6548 3.18 7.09354L12 3.43355V3.40354Z"
                                fill="#12B76A"
                            />
                        </g>
                        <defs>
                            <clipPath id="clip0_4181_2560">
                                <rect
                                    width="24"
                                    height="24"
                                    fill="white"
                                    transform="translate(0 0.133545)"
                                />
                            </clipPath>
                        </defs>
                    </svg>
                </span>
                <span class="text-lg font-semibold"
                    >Secure payments provided by</span
                >
                <img class="ml-2" src="/images/payment/dimstripe.png" alt="" />
            </div>
            <figure>
                <img
                    class=""
                    src="/images/payment/payment-support.png"
                    alt=""
                />
            </figure>
        </div>

        <p class="max-w-[742px] mx-auto mt-8 text-center text-base-70">
            All plans auto-renew, with the standard price taking effect after 3
            months, based on your selected plan. You’re free to upgrade,
            downgrade, or cancel your subscription anytime.
        </p>
        <h2
            class="text-center relative before:content-[''] mt-12 before:absolute before:top-4 before:left-0 before:w-full before:h-[1px] before:bg-base-30 before:z-[0]"
        >
            <span class="bg-white relative text-3xl inline-block px-6"
                >All Plans Include:</span
            >
        </h2>
        <div class="mt-6 grid gap-5 grid-cols-3">
            <div class="">
                <ul class="space-y-4">
                    <li class="text-sm flex items-center gap-4 text-base-100">
                        <CheckedSmallSvg class="text-alert-green" />SEO Settings
                    </li>
                    <li class="text-sm flex items-center gap-4 text-base-100">
                        <CheckedSmallSvg class="text-alert-green" />Website
                    </li>
                    <li class="text-sm flex items-center gap-4 text-base-100">
                        <CheckedSmallSvg class="text-alert-green" />Unlimited
                        Posts
                    </li>
                    <li class="text-sm flex items-center gap-4 text-base-100">
                        <CheckedSmallSvg class="text-alert-green" />Unlimited
                        Pages
                    </li>
                    <li class="text-sm flex items-center gap-4 text-base-100">
                        <CheckedSmallSvg class="text-alert-green" />Redirection
                    </li>
                </ul>
            </div>
            <div class="">
                <ul class="space-y-4">
                    <li class="text-sm flex items-center gap-4 text-base-100">
                        <CheckedSmallSvg class="text-alert-green" />Custom
                        Scripts
                    </li>
                    <li class="text-sm flex items-center gap-4 text-base-100">
                        <CheckedSmallSvg class="text-alert-green" />Custom CSS
                    </li>
                    <li class="text-sm flex items-center gap-4 text-base-100">
                        <CheckedSmallSvg class="text-alert-green" />Payment
                        Gateways
                    </li>
                    <li class="text-sm flex items-center gap-4 text-base-100">
                        <CheckedSmallSvg class="text-alert-green" />Site Builder
                    </li>
                    <li class="text-sm flex items-center gap-4 text-base-100">
                        <CheckedSmallSvg class="text-alert-green" />Email
                        Notifications
                    </li>
                </ul>
            </div>
            <div class="">
                <ul class="space-y-4">
                    <li class="text-sm flex items-center gap-4 text-base-100">
                        <CheckedSmallSvg class="text-alert-green" />Custom
                        Domain
                    </li>
                    <li class="text-sm flex items-center gap-4 text-base-100">
                        <CheckedSmallSvg class="text-alert-green" />Translation
                    </li>
                    <li class="text-sm flex items-center gap-4 text-base-100">
                        <CheckedSmallSvg class="text-alert-green" />Group
                        Discount
                    </li>
                    <li class="text-sm flex items-center gap-4 text-base-100">
                        <CheckedSmallSvg class="text-alert-green" />Tour Add-ons
                    </li>
                    <li class="text-sm flex items-center gap-4 text-base-100">
                        <CheckedSmallSvg class="text-alert-green" />reCaptcha
                        Integration
                    </li>
                </ul>
            </div>
        </div>
        <div
            class="flex justify-between gap-4 items-center mt-8 border border-primary-100 rounded-lg py-4 px-6"
            v-if="!activePlan.is_canceled"
        >
            <div class="flex-1">
                <h4 class="text-lg font-semibold">Cancel Subscription</h4>
                <p class="mt-1">
                    Thinking of canceling your subscription plan? You can adjust
                    or cancel it at any time.
                </p>
            </div>
            <Button
                :loading="cancelLoading"
                class="max-w-[260px] md:whitespace-nowrap px-6 py-4"
                @click.prevent="cancellationModalToggle = true"
            >
                CANCEL MY SUBSCRIPTION
            </Button>
        </div>
    </div>
    <Modal
        v-if="cancellationModalToggle"
         :max-height="'max-height-auto'"
          max-width="max-w-[600px]"
        title="Final Cancellation"
        @closeModal="closeModal"
    >
    <div class="border-t border-base-30 mt-4 mb-6 "></div>
        <p class="">
            Are you sure you want to cancel your subscription to
            <strong class="font-medium uppercase">{{activePlan.title}}?</strong>
        </p>
        <div
                            class="flex items-center justify-end mt-6 space-x-4"
                        >
                            <Button
                                class="w-full flex items-center justify-center"
                                 :loading="cancelLoading"
                                :danger="true"
                               @click.prevent="cancelSubscriptionPlan({ cancel: true })"
                            >
                               YES
                            </Button>
                            <Button
                                class="w-full flex justify-center"
                                @button-clicked="cancellationModalToggle = false"
                            >
                               No
                            </Button>
                        </div>
    </Modal>
  
</template>
