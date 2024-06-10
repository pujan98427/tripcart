<script setup>
import { ref, onMounted, computed } from "vue";
import Tooltip from "@/components/Tooltip.vue";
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
import { getPlan } from "@/services/invoice";
const activePlan = ref("free_annual");
let plans = ref([]);
const displayPlan = ref(false);
let paymentActive = ref(displayPlan.value == true ? 1 : 0);

onMounted(getPlans);
const activate = (index) => {
    paymentActive.value = index;
};

async function getPlans() {
    let response = await getPlan();
    plans.value = response.data.plans;
    activePlan.value = response.data.active_plan;
}

const starterPlans = computed(() => {
    return plans.value[0];
});
const useAuth = useAuthStore();

const yourPlan = ref([
    {
        name: "Standard Free",
        value: "standard",
    },
    {
        name: "plus",
        value: "plus",
    },
]);
</script>

<template>
    <div class="">
        <h2 class="text-3xl">Plans</h2>
        <div
            class="border-t border-base-30 mt-6 mb-8 mx-[calc(50%_-_50vw)] w-screen"
        ></div>

        <div class="grid gap-5 grid-cols-2">
            <div class="border border-base-30 rounded-lg">
                <div class="p-6">
                    <span class="font-semibold">Your Plan</span>
                    <h3 class="mt-1 text-3xl">Standard Free</h3>
                    <p class="mt-1 text-base-60">3 days left</p>
                </div>
                <div class="border-b border-base-30"></div>
                <div class="p-6">
                    <v-select
                        class="w-full text-sm mt-1"
                        :options="yourPlan"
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
                    <h3 class="mt-1 text-3xl">$120.00</h3>
                    <p class="mt-1 text-base-60">on 15 may, 2025</p>
                </div>
                <div class="border-b border-base-30"></div>
                <div class="p-6">
                    <Button :outline="true" class="w-full"
                        >View Transaction History</Button
                    >
                </div>
            </div>
        </div>
        <h2 class="text-3xl text-center mt-12">
            Simple and Transparent Pricing
        </h2>
        <p class="text-sm mt-2 text-center text-base-80">
            Simple Pricing. No Hidden Fees. Advanced Features for your Agency.
        </p>
        <div class="mt-6">
            <div class="flex item-center text-center justify-center">
                <div class="relative">
                    <div
                        class="flex items-center text-sm justify-center font-medium text-base-80 gap-4"
                    >
                        <span :class="!displayPlan ? 'text-primary-100' : ''"
                            >Monthly</span
                        >
                        <SwitchToggle v-model="displayPlan" />
                        <span :class="displayPlan ? 'text-primary-100' : ''"
                            >Yearly</span
                        >
                    </div>

                    <div
                        class="flex items-center gap-2 absolute left-[calc(100%_+_16px)] -top-1 w-[160px]"
                        :class="displayPlan ? 'block' : ' hidden'"
                    >
                        <img src="/images/arrow.png" alt="" />
                        <p class="text-sm font-medium text-primary-100">
                            Save up to 25%
                        </p>
                    </div>
                </div>
            </div>

            <div v-if="paymentActive === 0" class="mt-10 grid gap-5 grid-cols-3"  >
                <!-- grid item -->
                <div
                    class="border border-base-30 pt-8 px-8 pb-4 rounded-lg flex flex-col justify-between"
                >
                    <div class="">
                        <span class="text-primary-100 inline-block">
                            <SendSvg />
                        </span>
                        <h2 class="text-3xl font-semibold mt-4">{{ starterPlans.name }}</h2>
                        <p class="text-base-80 text-sm mt-1">
                            Perfect plan for Starters
                        </p>
                        <div class="inline-flex items-stretch mt-6">
                            <span class="text-base-50 inline-block mr-2"
                                >$</span
                            >
                            <strong class="text-[60px] leading-[60px]"
                                >{{ starterPlans.monthly_charge }}</strong
                            >
                            <span class="text-base-80 text-sm ml-2 self-end">
                                /month</span
                            >
                        </div>
                        <div class="border-b border-base-30 my-6"></div>
                        <div class="">
                            <p class="text-sm">Featured Include:</p>
                            <ul class="text-sm space-y-4 mt-4">
                                <li>
                                    <CheckedCircleSvg
                                        class="inline-flex w-5 h-5 mr-4 text-alert-green/40"
                                    />
                                    <del class="text-base-50"
                                        >Unlimited Tours</del
                                    >
                                </li>
                                <li>
                                    <CheckedCircleSvg
                                        class="inline-flex w-5 h-5 mr-4 text-alert-green"
                                    />
                                    Unlimited Bookings
                                </li>
                                <li>
                                    <CheckedCircleSvg
                                        class="inline-flex w-5 h-5 mr-4 text-alert-green"
                                    />
                                    200/emails per month
                                </li>
                                <li>
                                    <CheckedCircleSvg
                                        class="inline-flex w-5 h-5 mr-4 text-alert-green"
                                    />
                                    10GB Storage
                                </li>
                            </ul>
                        </div>
                    </div>

                    <a
                            :href="`/${starterPlans.monthly_string}/stripe/checkout`"
                            class="rounded-lg block mt-3 w-full border shadow-1  text-sm  cursor-pointer font-semibold    py-3 px-8 text-center"
                            :class="useAuth.user.subscription ? 'border-base-30  rounded text-base-40 hover:bg-primary-100 hover:border-primary-100 hover:text-white' : 'border-primary-100 bg-primary-100 text-white hover:bg-transparent hover:text-primary-100'"
                        >
                            Get Started
                           {{ useAuth.user.subscription ? 'Your Current Plan' : 'Get Started' }}
                        </a>
                </div>
                <!-- grid item -->
                <div class="border border-base-30 pt-8 px-8 pb-4 rounded-lg">
                    <span class="text-primary-100 inline-block">
                        <PlaneSvg />
                    </span>
                    <h2 class="text-3xl font-semibold mt-4">Plus</h2>
                    <p class="text-base-80 text-sm mt-1">
                        Perfect plan for Advanced Users
                    </p>
                    <div class="inline-flex items-stretch mt-6">
                        <span class="text-base-50 inline-block mr-2">$</span>
                        <strong class="text-[60px] leading-[60px]">79</strong>
                        <span class="text-base-80 text-sm ml-2 self-end">
                            /month</span
                        >
                    </div>
                    <div class="border-b border-base-30 my-6"></div>
                    <div class="">
                        <p class="text-sm">Featured Include:</p>
                        <ul class="text-sm space-y-4 mt-4">
                            <li>
                                <CheckedCircleSvg
                                    class="inline-flex w-5 h-5 mr-4 text-alert-green"
                                />
                                Unlimited Tours
                            </li>
                            <li>
                                <CheckedCircleSvg
                                    class="inline-flex w-5 h-5 mr-4 text-alert-green"
                                />
                                Unlimited bookings
                            </li>
                            <li>
                                <CheckedCircleSvg
                                    class="inline-flex w-5 h-5 mr-4 text-alert-green"
                                />
                                500/emails per month
                            </li>
                            <li>
                                <CheckedCircleSvg
                                    class="inline-flex w-5 h-5 mr-4 text-alert-green"
                                />
                                20GB Storage
                            </li>
                            <li>
                                <CheckedCircleSvg
                                    class="inline-flex w-5 h-5 mr-4 text-alert-green"
                                />
                                3 additional team members
                            </li>
                        </ul>
                    </div>

                    <Button class="w-full mt-6">Get Started</Button>
                </div>
                <!-- grid item -->
                <div
                    class="border border-base-30 text-white pt-8 px-8 pb-4 rounded-lg bg-primary-100"
                >
                    <span class="inline-block">
                        <PlaneUpSvg />
                    </span>
                    <h2 class="text-3xl font-semibold mt-4 text-white">Plus</h2>
                    <p class="text-sm mt-1">Perfect plan for Advanced Users</p>
                    <div class="inline-flex items-stretch mt-6">
                        <span class="opacity-60 inline-block mr-2">$</span>
                        <strong class="text-[60px] leading-[60px]">79</strong>
                        <span class="opacity-60 text-sm ml-2 self-end">
                            /month</span
                        >
                    </div>
                    <div class="border-b border-base-30 my-6"></div>
                    <div class="">
                        <p class="text-sm">Featured Include:</p>
                        <ul class="text-sm space-y-4 mt-4">
                            <li>
                                <CheckedCircleSvg
                                    class="inline-flex w-5 h-5 mr-4 text-white"
                                />
                                Unlimited Tours
                            </li>
                            <li>
                                <CheckedCircleSvg
                                    class="inline-flex w-5 h-5 mr-4 text-white"
                                />
                                Unlimited bookings
                            </li>
                            <li>
                                <CheckedCircleSvg
                                    class="inline-flex w-5 h-5 mr-4 text-white"
                                />
                                500/emails per month
                            </li>
                            <li>
                                <CheckedCircleSvg
                                    class="inline-flex w-5 h-5 mr-4 text-white"
                                />
                                20GB Storage
                            </li>
                            <li>
                                <CheckedCircleSvg
                                    class="inline-flex w-5 h-5 mr-4 text-white"
                                />
                                3 additional team members
                            </li>
                        </ul>
                    </div>

                    <Button
                        class="w-full mt-6 bg-white !text-primary-100 hover:!bg-primary-100 hover:!border-white hover:!text-white"
                        >Get Started</Button
                    >
                </div>
            </div>
          
        </div>

      

        <div class="border rounded-lg border-base-30 flex items-center justify-between py-3  px-4  mt-6">
            <div class="flex items-center ">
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
                <span class="text-lg font-semibold ">Secure payments provided by</span>
                <img class="ml-2" src="/images/dimstripe.png" alt="">
            </div>
            <figure>
                <img src="/images/payment-support.png" alt="">
            </figure>
        </div>

        <div class="text-center mt-8">
            <a href="" class="underline-offset-4  font-normal hover:underline-offset-[6px] underline text-primary-100 hover:text-primary-100/90"> View Comparison Table</a>
        </div>
        <h2 class="text-center relative before:content-[''] mt-12 before:absolute before:top-4 before:left-0 before:w-full before:h-[1px] before:bg-base-30 before:z-[0]"><span class="bg-white relative text-3xl inline-block px-6">All Plans Include:</span></h2>
        <div class="mt-6 grid gap-5 grid-cols-3">
            <div class="">
                <ul class="space-y-4">
                    <li class="text-sm flex items-center gap-4 text-base-100"><CheckedSmallSvg class="text-alert-green"/>SEO Settings </li>
                    <li class="text-sm flex items-center gap-4 text-base-100"><CheckedSmallSvg class="text-alert-green"/>Website </li>
                    <li class="text-sm flex items-center gap-4 text-base-100"><CheckedSmallSvg class="text-alert-green"/>Unlimited Posts </li>
                    <li class="text-sm flex items-center gap-4 text-base-100"><CheckedSmallSvg class="text-alert-green"/>Unlimited Pages </li>
                    <li class="text-sm flex items-center gap-4 text-base-100"><CheckedSmallSvg class="text-alert-green"/>Redirection </li>
                </ul>

            </div>
            <div class="">
                <ul class="space-y-4">
                    <li class="text-sm flex items-center gap-4 text-base-100"><CheckedSmallSvg class="text-alert-green"/>Custom Scripts </li>
                    <li class="text-sm flex items-center gap-4 text-base-100"><CheckedSmallSvg class="text-alert-green"/>Custom CSS</li>
                    <li class="text-sm flex items-center gap-4 text-base-100"><CheckedSmallSvg class="text-alert-green"/>Payment Gateways</li>
                    <li class="text-sm flex items-center gap-4 text-base-100"><CheckedSmallSvg class="text-alert-green"/>Site Builder </li>
                    <li class="text-sm flex items-center gap-4 text-base-100"><CheckedSmallSvg class="text-alert-green"/>Email Notifications </li>
                </ul>

            </div>
            <div class="">
                <ul class="space-y-4">
                    <li class="text-sm flex items-center gap-4 text-base-100"><CheckedSmallSvg class="text-alert-green"/>Custom Domain </li>
                    <li class="text-sm flex items-center gap-4 text-base-100"><CheckedSmallSvg class="text-alert-green"/>Translation</li>
                    <li class="text-sm flex items-center gap-4 text-base-100"><CheckedSmallSvg class="text-alert-green"/>Group Discount</li>
                    <li class="text-sm flex items-center gap-4 text-base-100"><CheckedSmallSvg class="text-alert-green"/>Tour Add-ons</li>
                    <li class="text-sm flex items-center gap-4 text-base-100"><CheckedSmallSvg class="text-alert-green"/>reCaptcha Integration</li>
                </ul>

            </div>
        </div>
    </div>
</template>
