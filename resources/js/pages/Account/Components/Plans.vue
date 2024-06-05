<script setup>
import { ref, onMounted, computed } from "vue";
import Tooltip from "@/components/Tooltip.vue";
import CheckedCircleSvg from "@/svgs/CheckedCircleSvg.vue";
import CrossSvg from "@/svgs/CrossSvg.vue";
import { useAuthStore } from "@/store/useAuthStore";
import { getPlan } from "@/services/invoice";
const activePlan = ref("free_annual");
let plans = ref([]);
let paymentActive = ref(0);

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
</script>

<template>
<div class="max-w-[1200px] ml-auto mr-auto">
          <h2 class="text-4xl text-center">Simple and Transparent Pricing</h2>
          <p class="text-sm mt-3 text-center">
            Simple pricing. No hidden fees. Cancel anytime.
          </p>
          <div class="text-center mt-6 relative">
            <div
              class="p-1 rounded-lg inline-block bg-[#EBF1F7] space-x-1 border border-[#E1E8F2]"
            >
              <span class="inline-block">
                <input
                  type="radio"
                  name="wheel-status"
                  id="Public"
                  checked
                  class="hidden peer"
                  @click="activate(0)"
                />
                <label
                  for="Public"
                  class="inline-block py-2 px-3 rounded-md cursor-pointer text-base-200 text-sm font-semibold peer-checked:text-primary-500 peer-checked:shadow-8 peer-checked:bg-white hover:text-primary-500 hover:shadow-8 hover:bg-white transition-all duration-300 ease-in-out"
                >
                  Monthly
                </label>
              </span>
              <span class="inline-block">
                <input
                  type="radio"
                  name="wheel-status"
                  id="Private"
                  class="hidden peer"
                  @click="activate(1)"
                />
                <label
                  for="Private"
                  class="inline-block py-2 px-3 rounded-md cursor-pointer text-base-200 text-sm font-semibold peer-checked:bg-white peer-checked:text-primary-500 peer-checked:shadow-8 hover:text-primary-500 hover:shadow-8 hover:bg-white transition-all duration-300 ease-in-out"
                >
                  Annually (Save 25%)
                </label>
              </span>
            </div>
          </div>

          <!-- pricing table -->

          <div
            class="mt-[34px] max-2xl:rounded-tl-2xl max-2xl:rounded-bl-2xl 2xl:rounded-2xl max-2xl:w-[calc(100%_+_32px)] bg-white mx-auto px-8 pt-4 pb-8"
            v-if="plans.length > 0"
          >
            <div
              class="grid mx-auto gap-8 tablet-md:gap-0 tablet-md:grid-cols-[1fr_1fr] tablet-lg:grid-cols-[1fr_220px_220px] laptop-md:grid-cols-[1fr_310px_310px]"
              v-if="paymentActive === 0"
            >
              <div class="flex flex-col justify-between max-tablet-lg:hidden">
                <div class="mt-16 border-b border-light"></div>

                <ul class="mt-6">
                  <li
                    class="font-medium text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    Create Wheel of Life Assessment
                    <span
                      class="inline-block ml-1 cursor-pointer relative hoverElement align-middle"
                    >
                      <Tooltip />
                      <span
                        class="invisible z-10 absolute -left-[28px] -translate-y-[30px] w-max max-w-[300px] shadow-9 p-5 hoveringElement bg-white text-base-500 text-sm font-normal bottom-[calc(100%_+_20px)] rounded-lg transition-all duration-300 block"
                      >
                        <span
                          class="border-[12px] -bottom-6 inline-block drop-shadow-1 absolute left-[10%] border-transparent border-t-white"
                        ></span>
                        <span>
                          Thank you for your interest in my work! I would love
                          to hear from you. Whether you have a question, a
                          collaboration opportunity, or simply want to say
                          hello, please don't hesitate to reach out.
                        </span>
                      </span>
                    </span>
                  </li>
                  <li
                    class="font-medium text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    Submissions / Prospects Across all Assessments
                    <span
                      class="inline-block ml-1 cursor-pointer relative hoverElement align-middle"
                    >
                      <Tooltip />
                      <span
                        class="invisible z-10 absolute -left-[28px] -translate-y-[30px] w-max max-w-[300px] shadow-9 p-5 hoveringElement bg-white text-base-500 text-sm font-normal bottom-[calc(100%_+_20px)] rounded-lg transition-all duration-300 block"
                      >
                        <span
                          class="border-[12px] -bottom-6 inline-block drop-shadow-1 absolute left-[10%] border-transparent border-t-white"
                        ></span>
                        <span>
                          It shows the number of responses or prospects you can
                          access across all your assessments.
                        </span>
                      </span>
                    </span>
                  </li>
                  <li
                    class="font-medium text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    Email Opt-in / Lead Capture
                    <span
                      class="inline-block ml-1 cursor-pointer relative hoverElement align-middle"
                    >
                      <Tooltip />
                      <span
                        class="invisible z-10 absolute -left-[28px] -translate-y-[30px] w-max max-w-[300px] shadow-9 p-5 hoveringElement bg-white text-base-500 text-sm font-normal bottom-[calc(100%_+_20px)] rounded-lg transition-all duration-300 block"
                      >
                        <span
                          class="border-[12px] -bottom-6 inline-block drop-shadow-1 absolute left-[10%] border-transparent border-t-white"
                        ></span>
                        <span>
                          It allows you to collect the email addresses of your
                          prospects before they take the assessment or view
                          their results. This serves as a powerful tool for lead
                          generation, enabling you to grow your email list and
                          expand your client base.
                        </span>
                      </span>
                    </span>
                  </li>
                  <li
                    class="font-medium text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    Call to Action (CTA) on Assessment Result Page
                    <span
                      class="inline-block ml-1 cursor-pointer relative hoverElement align-middle"
                    >
                      <Tooltip />
                      <span
                        class="invisible z-10 absolute -left-[28px] -translate-y-[30px] w-max max-w-[300px] shadow-9 p-5 hoveringElement bg-white text-base-500 text-sm font-normal bottom-[calc(100%_+_20px)] rounded-lg transition-all duration-300 block"
                      >
                        <span
                          class="border-[12px] -bottom-6 inline-block drop-shadow-1 absolute left-[10%] border-transparent border-t-white"
                        ></span>
                        <span>
                          It allows you to direct your prospects to take a
                          specific action—like booking a call, subscribing to a
                          newsletter, or purchasing a service—right after they
                          view their assessment results.
                        </span>
                      </span>
                    </span>
                  </li>
                  <li
                    class="font-medium text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    Branding Customization
                    <span
                      class="inline-block ml-1 cursor-pointer relative hoverElement align-middle"
                    >
                      <Tooltip />
                      <span
                        class="invisible z-10 absolute -left-[28px] -translate-y-[30px] w-max max-w-[300px] shadow-9 p-5 hoveringElement bg-white text-base-500 text-sm font-normal bottom-[calc(100%_+_20px)] rounded-lg transition-all duration-300 block"
                      >
                        <span
                          class="border-[12px] -bottom-6 inline-block drop-shadow-1 absolute left-[10%] border-transparent border-t-white"
                        ></span>
                        <span>
                          It allows you to adjust the color scheme to match your
                          brand's identity, enhancing brand consistency across
                          all platforms
                        </span>
                      </span>
                    </span>
                  </li>
                  <li
                    class="font-medium text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    Export Email
                    <span
                      class="inline-block ml-1 cursor-pointer relative hoverElement align-middle"
                    >
                      <Tooltip />
                      <span
                        class="invisible z-10 absolute -left-[28px] -translate-y-[30px] w-max max-w-[300px] shadow-9 p-5 hoveringElement bg-white text-base-500 text-sm font-normal bottom-[calc(100%_+_20px)] rounded-lg transition-all duration-300 block"
                      >
                        <span
                          class="border-[12px] -bottom-6 inline-block drop-shadow-1 absolute left-[10%] border-transparent border-t-white"
                        ></span>
                        <span>
                          It allows the export of prospect emails collected
                          during the Wheel of Life assessment.
                        </span>
                      </span>
                    </span>
                  </li>
                  <li
                    class="font-medium text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    Zapier Integration
                    <span
                      class="inline-block ml-1 cursor-pointer relative hoverElement align-middle"
                    >
                      <Tooltip />
                      <span
                        class="invisible z-10 absolute -left-[28px] -translate-y-[30px] w-max max-w-[300px] shadow-9 p-5 hoveringElement bg-white text-base-500 text-sm font-normal bottom-[calc(100%_+_20px)] rounded-lg transition-all duration-300 block"
                      >
                        <span
                          class="border-[12px] -bottom-6 inline-block drop-shadow-1 absolute left-[10%] border-transparent border-t-white"
                        ></span>
                        <span>
                          Zapier is a powerful online automation tool that
                          connects your favorite apps, such as Gmail,
                          Convertkit, Slack, and over 1,500 more, streamlining
                          your tasks and boosting productivity.
                        </span>
                      </span>
                    </span>
                  </li>
                  <li
                    class="font-medium text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    MailChimp Integration
                    <span
                      class="inline-block ml-1 cursor-pointer relative hoverElement align-middle"
                    >
                      <Tooltip />
                      <span
                        class="invisible z-10 absolute -left-[28px] -translate-y-[30px] w-max max-w-[300px] shadow-9 py-5 px-6 hoveringElement bg-white text-base-500 text-sm font-normal bottom-[calc(100%_+_20px)] rounded-lg transition-all duration-300 block"
                      >
                        <span
                          class="border-[12px] -bottom-6 inline-block drop-shadow-1 absolute left-[10%] border-transparent border-t-white"
                        ></span>
                        <span>
                          Mailchimp is a leading email marketing platform that
                          helps you design, automate, and manage your email
                          campaigns.
                        </span>
                      </span>
                    </span>
                  </li>
                  <li
                    class="font-medium text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    Brevo Integration
                    <span
                      class="inline-block ml-1 cursor-pointer relative hoverElement align-middle"
                    >
                      <Tooltip />
                      <span
                        class="invisible z-10 absolute -left-[28px] -translate-y-[30px] w-max max-w-[300px] shadow-9 py-5 px-6 hoveringElement bg-white text-base-500 text-sm font-normal bottom-[calc(100%_+_20px)] rounded-lg transition-all duration-300 block"
                      >
                        <span
                          class="border-[12px] -bottom-6 inline-block drop-shadow-1 absolute left-[10%] border-transparent border-t-white"
                        ></span>
                        <span>
                          Brevo is an email marketing tool for designing,
                          automating, and managing campaigns easily.
                        </span>
                      </span>
                    </span>
                  </li>
                  <li
                    class="font-medium text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    Email Sequence
                    <span
                      class="inline-block ml-1 cursor-pointer relative hoverElement align-middle"
                    >
                      <Tooltip />
                      <span
                        class="invisible z-10 absolute -left-[28px] -translate-y-[30px] w-max max-w-[300px] shadow-9 py-5 px-6 hoveringElement bg-white text-base-500 text-sm font-normal bottom-[calc(100%_+_20px)] rounded-lg transition-all duration-300 block"
                      >
                        <span
                          class="border-[12px] -bottom-6 inline-block drop-shadow-1 absolute left-[10%] border-transparent border-t-white"
                        ></span>
                        <span>
                          Send a strategic automated email campaign to
                          effectively engage your prospects.
                        </span>
                      </span>
                    </span>
                  </li>
                  <li
                    class="font-medium text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    Create a Coach Public Profile
                    <span
                      class="inline-block ml-1 cursor-pointer relative hoverElement align-middle"
                    >
                      <Tooltip />
                      <span
                        class="invisible z-10 absolute -left-[28px] -translate-y-[30px] w-max max-w-[300px] shadow-9 py-5 px-6 hoveringElement bg-white text-base-500 text-sm font-normal bottom-[calc(100%_+_20px)] rounded-lg transition-all duration-300 block"
                      >
                        <span
                          class="border-[12px] -bottom-6 inline-block drop-shadow-1 absolute left-[10%] border-transparent border-t-white"
                        ></span>
                        <span>
                          It allows you to develop a web page to establish your
                          public profile. Use it to display your expertise,
                          certifications, and accomplishments to attract
                          potential clients.
                        </span>
                      </span>
                    </span>
                  </li>
                  <li
                    class="font-medium text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    Visibility on Profile Listing Page
                    <span
                      class="inline-block ml-1 cursor-pointer relative hoverElement align-middle"
                    >
                      <Tooltip />
                      <span
                        class="invisible z-10 absolute -left-[28px] -translate-y-[30px] w-max max-w-[300px] shadow-9 py-5 px-6 hoveringElement bg-white text-base-500 text-sm font-normal bottom-[calc(100%_+_20px)] rounded-lg transition-all duration-300 block"
                      >
                        <span
                          class="border-[12px] -bottom-6 inline-block drop-shadow-1 absolute left-[10%] border-transparent border-t-white"
                        ></span>
                        <span>
                          It allows you to display your profile on the profile
                          listing page, allowing prospects to discover and
                          connect with you.
                        </span>
                      </span>
                    </span>
                  </li>
                  <li
                    class="font-medium text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    Remove CoachPodium Branding
                    <span
                      class="inline-block ml-1 cursor-pointer relative hoverElement align-middle"
                    >
                      <Tooltip />
                      <span
                        class="invisible z-10 absolute -left-[28px] -translate-y-[30px] w-max max-w-[300px] shadow-9 py-5 px-6 hoveringElement bg-white text-base-500 text-sm font-normal bottom-[calc(100%_+_20px)] rounded-lg transition-all duration-300 block"
                      >
                        <span
                          class="border-[12px] -bottom-6 inline-block drop-shadow-1 absolute left-[10%] border-transparent border-t-white"
                        ></span>
                        <span>
                          It allows you to remove the &quot;Powered by
                          CoachPodium&quot; label from the assessment page.
                        </span>
                      </span>
                    </span>
                  </li>
                  <li
                    class="font-medium text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    24/7 Email support
                  </li>
                </ul>
              </div>
              <div class="text-center relative">
                <div class="px-5">
                  <button
                    type="button"
                    class="rounded-lg mt-3 w-full border shadow-1 border-primary-500 text-sm bg-primary-500 cursor-pointer font-semibold text-white hover:bg-transparent hover:text-primary-500 py-3 px-8 text-center"
                    :disabled="useAuth.user.subscription ? '' : 'disabled'"
                  >
                    Sign Up Now
                  </button>
                </div>

                <ul class="mt-6">
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Create Create Wheel of Life Assessment</span
                    >
                    Unlimited
                  </li>
                  <li
                    class="font-medium text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Submissions / Prospects Across all Assessments
                    </span>
                    10
                  </li>
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Email Opt-in / Lead Capture
                    </span>
                    <span class="inline-flex w-5 h-5 text-alert-green">
                      <CheckedCircleSvg />
                    </span>
                  </li>
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Call to Action (CTA) on Assessment Result Page
                    </span>
                    <span
                      class="inline-flex items-center justify-center w-5 h-5 text-alert-green"
                    >
                      <CheckedCircleSvg />
                    </span>
                  </li>
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Branding Customization
                    </span>
                    <span class="inline-flex w-5 h-5 text-alert-green">
                      <CheckedCircleSvg />
                    </span>
                  </li>

                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Export Email
                    </span>
                    <span class="inline-flex w-5 h-5 text-alert-red">
                      <CrossCircleSvg />
                    </span>
                  </li>
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Zapier Integration
                    </span>
                    <span class="inline-flex w-5 h-5 text-alert-red">
                      <CrossCircleSvg />
                    </span>
                  </li>
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >MailChimp Integration
                    </span>
                    <span class="inline-flex w-5 h-5 text-alert-red">
                      <CrossCircleSvg />
                    </span>
                  </li>
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Brevo Integration
                    </span>
                    <span class="inline-flex w-5 h-5 text-alert-red">
                      <CrossCircleSvg />
                    </span>
                  </li>

                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Email Sequence</span
                    >
                    <span class="inline-flex w-5 h-5 text-alert-red">
                      <CrossCircleSvg />
                    </span>
                  </li>
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Create a Coach Public Profile</span
                    >
                    <span class="inline-flex w-5 h-5 text-alert-green">
                      <CheckedCircleSvg />
                    </span>
                  </li>
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Visibility on Profile Listing Page
                    </span>
                    <span class="inline-flex w-5 h-5 text-alert-red">
                      <CrossCircleSvg />
                    </span>
                  </li>
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Remove CoachPodium Branding
                    </span>
                    <span class="inline-flex w-5 h-5 text-alert-red">
                      <CrossCircleSvg />
                    </span>
                  </li>
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >24/7 Email support</span
                    >
                    <span class="inline-flex w-5 h-5 text-alert-green">
                      <CheckedCircleSvg />
                    </span>
                  </li>
                </ul>
              </div>

              <div
                class="text-center relative rounded-2xl outline outline-2 outline-primary-500"
              >
                <span
                  class="absolute w-[202px] -top-7 left-2/4 -translate-x-2/4 inline-block text-white text-xs font-medium px-3 py-0.5 rounded-2xl bg-primary-500"
                  v-if="activePlan === starterPlans.monthly_string"
                  >You are currently on this plan
                </span>
                <h3 class="text-xl pt-5 pb-3 border-b border-light">
                  {{ starterPlans.name }}
                </h3>
                <h4 class="text-4xl pt-4 pb-2">
                  ${{ starterPlans.monthly_charge }}
                  <span class="text-sm font-medium text-base-300">/ month</span>
                </h4>
                <p class="font-medium text-sm">billed monthly</p>
                <div class="px-5">
                  <a
                    :href="`/${starterPlans.monthly_string}/stripe/checkout`"
                    class="rounded-lg block mt-3 w-full border shadow-1 border-primary-500 text-sm bg-primary-500 cursor-pointer font-semibold text-white hover:bg-transparent hover:text-primary-500 py-3 px-8 text-center"
                    :class="useAuth.user.subscription ? 'disabled' : ''"
                  >
                    Get Started
                    <span class="inline-block ml-2.5">
                      <svg
                        width="18"
                        height="8"
                        viewBox="0 0 18 8"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M-1.31134e-07 3L14.175 3L12.6 1.4L14 -1.74846e-07L18 4L14 8L12.6 6.6L14.175 5L-2.18557e-07 5L-1.31134e-07 3Z"
                          fill="currentcolor"
                        />
                      </svg>
                    </span>
                  </a>
                </div>

                <ul class="mt-6">
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Create Create Wheel of Life Assessment</span
                    >
                    Unlimited
                  </li>
                  <li
                    class="font-medium text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Submissions / Prospects Across all Assessments
                    </span>
                    Unlimited
                  </li>
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Email Opt-in / Lead Capture
                    </span>
                    <span class="inline-flex w-5 h-5 text-alert-green">
                      <CheckedCircleSvg />
                    </span>
                  </li>
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Call to Action (CTA) on Assessment Result Page
                    </span>
                    <span
                      class="inline-flex items-center justify-center w-5 h-5 text-alert-green"
                    >
                      <CheckedCircleSvg />
                    </span>
                  </li>
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Branding Customization
                    </span>
                    <span class="inline-flex w-5 h-5 text-alert-green">
                      <CheckedCircleSvg />
                    </span>
                  </li>

                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Export Email
                    </span>
                    <span class="inline-flex w-5 h-5 text-alert-green">
                      <CheckedCircleSvg />
                    </span>
                  </li>
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Zapier Integration
                    </span>
                    <span class="inline-flex w-5 h-5 text-alert-green">
                      <CheckedCircleSvg />
                    </span>
                  </li>
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >MailChimp Integration
                    </span>
                    <span class="inline-flex w-5 h-5 text-alert-green">
                      <CheckedCircleSvg />
                    </span>
                  </li>
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Brevo Integration
                    </span>
                    <span class="inline-flex w-5 h-5 text-alert-green">
                      <CheckedCircleSvg />
                    </span>
                  </li>

                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Email Sequence</span
                    >
                    <span class="inline-flex w-5 h-5 text-alert-green">
                      <CheckedCircleSvg />
                    </span>
                  </li>
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Create a Coach Public Profile</span
                    >
                    <span class="inline-flex w-5 h-5 text-alert-green">
                      <CheckedCircleSvg />
                    </span>
                  </li>
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Visibility on Profile Listing Page
                    </span>
                    <span class="inline-flex w-5 h-5 text-alert-green">
                      <CheckedCircleSvg />
                    </span>
                  </li>
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Remove CoachPodium Branding
                    </span>
                    <span class="inline-flex w-5 h-5 text-alert-green">
                      <CheckedCircleSvg />
                    </span>
                  </li>
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >24/7 Email support</span
                    >
                    <span class="inline-flex w-5 h-5 text-alert-green">
                      <CheckedCircleSvg />
                    </span>
                  </li>
                </ul>
              </div>
            </div>
            <div
              class="grid mx-auto gap-8 tablet-md:gap-0 tablet-md:grid-cols-[1fr_1fr] tablet-lg:grid-cols-[1fr_220px_220px] laptop-md:grid-cols-[1fr_310px_310px]"
              v-if="paymentActive === 1"
            >
              <div class="flex flex-col justify-between max-tablet-lg:hidden">
                <div class="mt-16 border-b border-light"></div>

                <ul class="mt-6">
                  <li
                    class="font-medium text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    Create Wheel of Life Assessment
                    <span
                      class="inline-block ml-1 cursor-pointer relative hoverElement align-middle"
                    >
                      <Tooltip />
                      <span
                        class="invisible z-10 absolute -left-[28px] -translate-y-[30px] w-max max-w-[300px] shadow-9 p-5 hoveringElement bg-white text-base-500 text-sm font-normal bottom-[calc(100%_+_20px)] rounded-lg transition-all duration-300 block"
                      >
                        <span
                          class="border-[12px] -bottom-6 inline-block drop-shadow-1 absolute left-[10%] border-transparent border-t-white"
                        ></span>
                        <span>
                          Thank you for your interest in my work! I would love
                          to hear from you. Whether you have a question, a
                          collaboration opportunity, or simply want to say
                          hello, please don't hesitate to reach out.
                        </span>
                      </span>
                    </span>
                  </li>
                  <li
                    class="font-medium text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    Submissions / Prospects Across all Assessments
                    <span
                      class="inline-block ml-1 cursor-pointer relative hoverElement align-middle"
                    >
                      <Tooltip />
                      <span
                        class="invisible z-10 absolute -left-[28px] -translate-y-[30px] w-max max-w-[300px] shadow-9 p-5 hoveringElement bg-white text-base-500 text-sm font-normal bottom-[calc(100%_+_20px)] rounded-lg transition-all duration-300 block"
                      >
                        <span
                          class="border-[12px] -bottom-6 inline-block drop-shadow-1 absolute left-[10%] border-transparent border-t-white"
                        ></span>
                        <span>
                          It shows the number of responses or prospects you can
                          access across all your assessments.
                        </span>
                      </span>
                    </span>
                  </li>
                  <li
                    class="font-medium text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    Email Opt-in / Lead Capture
                    <span
                      class="inline-block ml-1 cursor-pointer relative hoverElement align-middle"
                    >
                      <Tooltip />
                      <span
                        class="invisible z-10 absolute -left-[28px] -translate-y-[30px] w-max max-w-[300px] shadow-9 p-5 hoveringElement bg-white text-base-500 text-sm font-normal bottom-[calc(100%_+_20px)] rounded-lg transition-all duration-300 block"
                      >
                        <span
                          class="border-[12px] -bottom-6 inline-block drop-shadow-1 absolute left-[10%] border-transparent border-t-white"
                        ></span>
                        <span>
                          It allows you to collect the email addresses of your
                          prospects before they take the assessment or view
                          their results. This serves as a powerful tool for lead
                          generation, enabling you to grow your email list and
                          expand your client base.
                        </span>
                      </span>
                    </span>
                  </li>
                  <li
                    class="font-medium text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    Call to Action (CTA) on Assessment Result Page
                    <span
                      class="inline-block ml-1 cursor-pointer relative hoverElement align-middle"
                    >
                      <Tooltip />
                      <span
                        class="invisible z-10 absolute -left-[28px] -translate-y-[30px] w-max max-w-[300px] shadow-9 p-5 hoveringElement bg-white text-base-500 text-sm font-normal bottom-[calc(100%_+_20px)] rounded-lg transition-all duration-300 block"
                      >
                        <span
                          class="border-[12px] -bottom-6 inline-block drop-shadow-1 absolute left-[10%] border-transparent border-t-white"
                        ></span>
                        <span>
                          It allows you to direct your prospects to take a
                          specific action—like booking a call, subscribing to a
                          newsletter, or purchasing a service—right after they
                          view their assessment results.
                        </span>
                      </span>
                    </span>
                  </li>
                  <li
                    class="font-medium text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    Branding Customization
                    <span
                      class="inline-block ml-1 cursor-pointer relative hoverElement align-middle"
                    >
                      <Tooltip />
                      <span
                        class="invisible z-10 absolute -left-[28px] -translate-y-[30px] w-max max-w-[300px] shadow-9 p-5 hoveringElement bg-white text-base-500 text-sm font-normal bottom-[calc(100%_+_20px)] rounded-lg transition-all duration-300 block"
                      >
                        <span
                          class="border-[12px] -bottom-6 inline-block drop-shadow-1 absolute left-[10%] border-transparent border-t-white"
                        ></span>
                        <span>
                          It allows you to adjust the color scheme to match your
                          brand's identity, enhancing brand consistency across
                          all platforms
                        </span>
                      </span>
                    </span>
                  </li>
                  <li
                    class="font-medium text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    Export Email
                    <span
                      class="inline-block ml-1 cursor-pointer relative hoverElement align-middle"
                    >
                      <Tooltip />
                      <span
                        class="invisible z-10 absolute -left-[28px] -translate-y-[30px] w-max max-w-[300px] shadow-9 p-5 hoveringElement bg-white text-base-500 text-sm font-normal bottom-[calc(100%_+_20px)] rounded-lg transition-all duration-300 block"
                      >
                        <span
                          class="border-[12px] -bottom-6 inline-block drop-shadow-1 absolute left-[10%] border-transparent border-t-white"
                        ></span>
                        <span>
                          It allows the export of prospect emails collected
                          during the Wheel of Life assessment.
                        </span>
                      </span>
                    </span>
                  </li>
                  <li
                    class="font-medium text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    Zapier Integration
                    <span
                      class="inline-block ml-1 cursor-pointer relative hoverElement align-middle"
                    >
                      <Tooltip />
                      <span
                        class="invisible z-10 absolute -left-[28px] -translate-y-[30px] w-max max-w-[300px] shadow-9 p-5 hoveringElement bg-white text-base-500 text-sm font-normal bottom-[calc(100%_+_20px)] rounded-lg transition-all duration-300 block"
                      >
                        <span
                          class="border-[12px] -bottom-6 inline-block drop-shadow-1 absolute left-[10%] border-transparent border-t-white"
                        ></span>
                        <span>
                          Zapier is a powerful online automation tool that
                          connects your favorite apps, such as Gmail,
                          Convertkit, Slack, and over 1,500 more, streamlining
                          your tasks and boosting productivity.
                        </span>
                      </span>
                    </span>
                  </li>
                  <li
                    class="font-medium text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    MailChimp Integration
                    <span
                      class="inline-block ml-1 cursor-pointer relative hoverElement align-middle"
                    >
                      <Tooltip />
                      <span
                        class="invisible z-10 absolute -left-[28px] -translate-y-[30px] w-max max-w-[300px] shadow-9 py-5 px-6 hoveringElement bg-white text-base-500 text-sm font-normal bottom-[calc(100%_+_20px)] rounded-lg transition-all duration-300 block"
                      >
                        <span
                          class="border-[12px] -bottom-6 inline-block drop-shadow-1 absolute left-[10%] border-transparent border-t-white"
                        ></span>
                        <span>
                          Mailchimp is a leading email marketing platform that
                          helps you design, automate, and manage your email
                          campaigns.
                        </span>
                      </span>
                    </span>
                  </li>
                  <li
                    class="font-medium text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    Brevo Integration
                    <span
                      class="inline-block ml-1 cursor-pointer relative hoverElement align-middle"
                    >
                      <Tooltip />
                      <span
                        class="invisible z-10 absolute -left-[28px] -translate-y-[30px] w-max max-w-[300px] shadow-9 py-5 px-6 hoveringElement bg-white text-base-500 text-sm font-normal bottom-[calc(100%_+_20px)] rounded-lg transition-all duration-300 block"
                      >
                        <span
                          class="border-[12px] -bottom-6 inline-block drop-shadow-1 absolute left-[10%] border-transparent border-t-white"
                        ></span>
                        <span>
                          Brevo is an email marketing tool for designing,
                          automating, and managing campaigns easily.
                        </span>
                      </span>
                    </span>
                  </li>
                  <li
                    class="font-medium text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    Email Sequence
                    <span
                      class="inline-block ml-1 cursor-pointer relative hoverElement align-middle"
                    >
                      <Tooltip />
                      <span
                        class="invisible z-10 absolute -left-[28px] -translate-y-[30px] w-max max-w-[300px] shadow-9 py-5 px-6 hoveringElement bg-white text-base-500 text-sm font-normal bottom-[calc(100%_+_20px)] rounded-lg transition-all duration-300 block"
                      >
                        <span
                          class="border-[12px] -bottom-6 inline-block drop-shadow-1 absolute left-[10%] border-transparent border-t-white"
                        ></span>
                        <span>
                          Send a strategic automated email campaign to
                          effectively engage your prospects.
                        </span>
                      </span>
                    </span>
                  </li>
                  <li
                    class="font-medium text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    Create a Coach Public Profile
                    <span
                      class="inline-block ml-1 cursor-pointer relative hoverElement align-middle"
                    >
                      <Tooltip />
                      <span
                        class="invisible z-10 absolute -left-[28px] -translate-y-[30px] w-max max-w-[300px] shadow-9 py-5 px-6 hoveringElement bg-white text-base-500 text-sm font-normal bottom-[calc(100%_+_20px)] rounded-lg transition-all duration-300 block"
                      >
                        <span
                          class="border-[12px] -bottom-6 inline-block drop-shadow-1 absolute left-[10%] border-transparent border-t-white"
                        ></span>
                        <span>
                          It allows you to develop a web page to establish your
                          public profile. Use it to display your expertise,
                          certifications, and accomplishments to attract
                          potential clients.
                        </span>
                      </span>
                    </span>
                  </li>
                  <li
                    class="font-medium text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    Visibility on Profile Listing Page
                    <span
                      class="inline-block ml-1 cursor-pointer relative hoverElement align-middle"
                    >
                      <Tooltip />
                      <span
                        class="invisible z-10 absolute -left-[28px] -translate-y-[30px] w-max max-w-[300px] shadow-9 py-5 px-6 hoveringElement bg-white text-base-500 text-sm font-normal bottom-[calc(100%_+_20px)] rounded-lg transition-all duration-300 block"
                      >
                        <span
                          class="border-[12px] -bottom-6 inline-block drop-shadow-1 absolute left-[10%] border-transparent border-t-white"
                        ></span>
                        <span>
                          It allows you to display your profile on the profile
                          listing page, allowing prospects to discover and
                          connect with you.
                        </span>
                      </span>
                    </span>
                  </li>
                  <li
                    class="font-medium text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    Remove CoachPodium Branding
                    <span
                      class="inline-block ml-1 cursor-pointer relative hoverElement align-middle"
                    >
                      <Tooltip />
                      <span
                        class="invisible z-10 absolute -left-[28px] -translate-y-[30px] w-max max-w-[300px] shadow-9 py-5 px-6 hoveringElement bg-white text-base-500 text-sm font-normal bottom-[calc(100%_+_20px)] rounded-lg transition-all duration-300 block"
                      >
                        <span
                          class="border-[12px] -bottom-6 inline-block drop-shadow-1 absolute left-[10%] border-transparent border-t-white"
                        ></span>
                        <span>
                          It allows you to remove the &quot;Powered by
                          CoachPodium&quot; label from the assessment page.
                        </span>
                      </span>
                    </span>
                  </li>
                  <li
                    class="font-medium text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    24/7 Email support
                  </li>
                </ul>
              </div>
              <div class="text-center relative">
                <div class="px-5">
                  <button
                    type="button"
                    class="rounded-lg mt-3 w-full border shadow-1 border-primary-500 text-sm bg-primary-500 cursor-pointer font-semibold text-white hover:bg-transparent hover:text-primary-500 py-3 px-8 text-center"
                    :disabled="useAuth.user.subscription ? '' : 'disabled'"
                  >
                    Sign Up Now
                  </button>
                </div>

                <ul class="mt-6">
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Create Create Wheel of Life Assessment</span
                    >
                    Unlimited
                  </li>
                  <li
                    class="font-medium text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Submissions / Prospects Across all Assessments
                    </span>
                    10
                  </li>
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Email Opt-in / Lead Capture
                    </span>
                    <span class="inline-flex w-5 h-5 text-alert-green">
                      <CheckedCircleSvg />
                    </span>
                  </li>
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Call to Action (CTA) on Assessment Result Page
                    </span>
                    <span
                      class="inline-flex items-center justify-center w-5 h-5 text-alert-green"
                    >
                      <CheckedCircleSvg />
                    </span>
                  </li>
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Branding Customization
                    </span>
                    <span class="inline-flex w-5 h-5 text-alert-green">
                      <CheckedCircleSvg />
                    </span>
                  </li>

                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Export Email
                    </span>
                    <span class="inline-flex w-5 h-5 text-alert-red">
                      <CrossCircleSvg />
                    </span>
                  </li>
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Zapier Integration
                    </span>
                    <span class="inline-flex w-5 h-5 text-alert-red">
                      <CrossCircleSvg />
                    </span>
                  </li>
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >MailChimp Integration
                    </span>
                    <span class="inline-flex w-5 h-5 text-alert-red">
                      <CrossCircleSvg />
                    </span>
                  </li>
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Brevo Integration
                    </span>
                    <span class="inline-flex w-5 h-5 text-alert-red">
                      <CrossCircleSvg />
                    </span>
                  </li>
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Email Sequence
                    </span>
                    <span class="inline-flex w-5 h-5 text-alert-red">
                      <CrossCircleSvg />
                    </span>
                  </li>

                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Create a Coach Public Profile</span
                    >
                    <span class="inline-flex w-5 h-5 text-alert-green">
                      <CheckedCircleSvg />
                    </span>
                  </li>
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Visibility on Profile Listing Page
                    </span>
                    <span class="inline-flex w-5 h-5 text-alert-red">
                      <CrossCircleSvg />
                    </span>
                  </li>
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Remove CoachPodium Branding
                    </span>
                    <span class="inline-flex w-5 h-5 text-alert-red">
                      <CrossCircleSvg />
                    </span>
                  </li>
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >24/7 Email support</span
                    >
                    <span class="inline-flex w-5 h-5 text-alert-green">
                      <CheckedCircleSvg />
                    </span>
                  </li>
                </ul>
              </div>

              <div
                class="text-center relative rounded-2xl outline outline-2 outline-primary-500"
              >
                <span
                  class="absolute w-[202px] -top-7 left-2/4 -translate-x-2/4 inline-block text-white text-xs font-medium px-3 py-0.5 rounded-2xl capitalize bg-primary-500"
                  v-if="activePlan === starterPlans.annual_string"
                  >You are currently on this plan
                </span>
                <h3 class="text-xl pt-5 pb-3 border-b border-light">
                  {{ starterPlans.name }}
                </h3>
                <h4 class="text-4xl pt-4 pb-2">
                  ${{ starterPlans.annual_charge }}
                  <span class="text-sm font-medium text-base-300">/ month</span>
                </h4>
                <p class="font-medium text-sm">billed annually</p>
                <div class="px-5">
                  <a
                    :href="`/${starterPlans.annual_string}/stripe/checkout`"
                    class="rounded-lg mt-3 w-full border shadow-1 border-primary-500 text-sm bg-primary-500 cursor-pointer font-semibold text-white hover:bg-transparent hover:text-primary-500 py-3 px-8 text-center block"
                    :class="useAuth.user.subscription ? 'disabled' : ''"
                  >
                    Get Started
                    <span class="inline-block ml-2.5">
                      <svg
                        width="18"
                        height="8"
                        viewBox="0 0 18 8"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                      >
                        <path
                          d="M-1.31134e-07 3L14.175 3L12.6 1.4L14 -1.74846e-07L18 4L14 8L12.6 6.6L14.175 5L-2.18557e-07 5L-1.31134e-07 3Z"
                          fill="currentcolor"
                        />
                      </svg>
                    </span>
                  </a>
                </div>

                <ul class="mt-6">
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Create Create Wheel of Life Assessment</span
                    >
                    Unlimited
                  </li>
                  <li
                    class="font-medium text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Submissions / Prospects Across all Assessments
                    </span>
                    Unlimited
                  </li>
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Email Opt-in / Lead Capture
                    </span>
                    <span class="inline-flex w-5 h-5 text-alert-green">
                      <CheckedCircleSvg />
                    </span>
                  </li>
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Call to Action (CTA) on Assessment Result Page
                    </span>
                    <span
                      class="inline-flex items-center justify-center w-5 h-5 text-alert-green"
                    >
                      <CheckedCircleSvg />
                    </span>
                  </li>
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Branding Customization
                    </span>
                    <span class="inline-flex w-5 h-5 text-alert-green">
                      <CheckedCircleSvg />
                    </span>
                  </li>

                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Export Email
                    </span>
                    <span class="inline-flex w-5 h-5 text-alert-green">
                      <CheckedCircleSvg />
                    </span>
                  </li>
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Zapier Integration
                    </span>
                    <span class="inline-flex w-5 h-5 text-alert-green">
                      <CheckedCircleSvg />
                    </span>
                  </li>
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >MailChimp Integration
                    </span>
                    <span class="inline-flex w-5 h-5 text-alert-green">
                      <CheckedCircleSvg />
                    </span>
                  </li>
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Brevo Integration
                    </span>
                    <span class="inline-flex w-5 h-5 text-alert-green">
                      <CheckedCircleSvg />
                    </span>
                  </li>

                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Email Sequence</span
                    >
                    <span class="inline-flex w-5 h-5 text-alert-green">
                      <CheckedCircleSvg />
                    </span>
                  </li>
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Create a Coach Public Profile</span
                    >
                    <span class="inline-flex w-5 h-5 text-alert-green">
                      <CheckedCircleSvg />
                    </span>
                  </li>
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Visibility on Profile Listing Page
                    </span>
                    <span class="inline-flex w-5 h-5 text-alert-green">
                      <CheckedCircleSvg />
                    </span>
                  </li>
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >Remove CoachPodium Branding
                    </span>
                    <span class="inline-flex w-5 h-5 text-alert-green">
                      <CheckedCircleSvg />
                    </span>
                  </li>
                  <li
                    class="font-medium flex items-center justify-center text-sm py-[22px] px-[24px] odd:bg-base-150"
                  >
                    <span
                      class="font-medium text-sm text-base-300 mr-2 tablet-lg:hidden"
                      >24/7 Email support</span
                    >
                    <span class="inline-flex w-5 h-5 text-alert-green">
                      <CheckedCircleSvg />
                    </span>
                  </li>
                </ul>
              </div>
            </div>
          </div>

          <p class="mt-6 max-w-[588px] font-medium text-center mx-auto">
            Reach out to our
            <a
              href="#"
              target="_blank"
              class="text-primary-500 underline hover:text-primary-500 underline-offset-4 hover:underline-offset-[6px] hover:underline"
              >customer support</a
            >
            team with any questions you may have.
          </p>
        </div>
</template>
