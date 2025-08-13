<script setup lang="ts">
import TableLoader from "@/components/TableLoader.vue";
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
import { onMounted, ref, watch } from "vue";
import Button from "@/components/Button.vue";
import ReverseRightSvg from "@/svgs/ReverseRightSvg.vue";
import CodeBrowserSvg from "@/svgs/CodeBrowserSvg.vue";
import CssSvg from "@/svgs/CssSvg.vue";
import reCaptchaSvg from "@/svgs/reCaptchaSvg.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import EmptyCase from "@/components/EmptyCase.vue";
import { useAuthStore } from "@/store/useAuthStore";
import { useFeatureStore } from "@/store/useFeatureStore";
import { createToaster } from "@/toast";
import { storeToRefs } from "pinia";
import EasyIconSvg from "@/svgs/EasyIconSvg.vue";
import HardIconSvg from "@/svgs/HardIconSvg.vue";
import UserCircleSvg from "@/svgs/UserCircleSvg.vue";
import CookieSvg from "@/svgs/CookieSvg.vue";
import LineChartUpSvg from "@/svgs/LineChartUpSvg.vue";
import TripSvg from "@/svgs/TripSvg.vue";
import NoticeSvg from "@/svgs/NoticeSvg.vue";
import WhiteLabelSvg from "@/svgs/WhiteLabelSvg.vue";
import ShareSvg from "@/svgs/ShareSvg.vue";
import GoogleTranslateSvg from "@/svgs/GoogleTranslateSvg.vue";
import { useEventBus } from "@/eventBus";
import ReusableBlockSvg from "@/svgs/ReusableBlockSvg.vue";
import ShieldCheckSvg from "@/svgs/ShieldCheckSvg.vue";
import FormEditorSvg from "@/svgs/FormEditorSvg.vue";

const authStore = useAuthStore();
const featureStore = useFeatureStore();
const { enabledFeatures, isLoading } = storeToRefs(featureStore);
const toast = createToaster();
const { emitEvent } = useEventBus();

onMounted(() => {
    featureStore.fetchFeatures();
});

async function changeStatus(section, value) {
    try {
        const response = await featureStore.updateFeatureStatus(section, value);
        if (response) {
            toast.success(response.data.message);
            emitEvent("feature-updated");
        }
    } catch (error) {
        toast.error("Error while updating status");
    }
}

const updateFeatureStatus = (section, value) => {
    changeStatus(section, value);
};
</script>

<template>
    <Layout>
        <Header />
        <main class="">
            <AsideMenu />
            <section class="pl-[282px] overflow-hidden">
                <div
                    class="max-w-[1139px] p-8 pr-16 laptop-md:pr-[80px] bg-white mx-auto"
                >
                    <div class="">
                        <h2 class="text-3xl text-base-90">Tools</h2>

                        <p class="text-base-70 text-sm mt-2">
                            Add powerful tools to your website.
                        </p>
                        <div
                            class="border-t border-base-30 my-6 mx-[calc(50%_-_50vw)] w-screen"
                        ></div>
                        <EmptyCase v-if="isLoading" />

                        <div v-else class="grid gap-5 grid-cols-3">
                            <!-- //redirection -->
                            <div class="border border-base-30 rounded-lg">
                                <div class="p-4">
                                    <ReverseRightSvg class="text-primary-100" />
                                    <h3 class="mt-2">Redirection</h3>
                                    <p class="mt-2 text-sm text-base-70">
                                        Easily manage the redirection for your
                                        website to fix errors and boosts site
                                        ranking.
                                    </p>
                                </div>
                                <div class="border-t border-base-30"></div>

                                <div
                                    class="flex items-center justify-between p-4"
                                >
                                    <SwitchToggle
                                        v-model="enabledFeatures.redirection"
                                        @update:model-value="
                                            updateFeatureStatus(
                                                'redirect',
                                                enabledFeatures.redirection,
                                            )
                                        "
                                    />
                                    <router-link
                                        v-if="enabledFeatures.redirection"
                                        :to="{ name: 'redirection' }"
                                        class="group rounded px-6 py-2.5 text-sm border font-medium transition-all text-base-70 border-base-30 shadow-1 hover:bg-primary-100 hover:text-white hover:border-primary-100"
                                        >Configure</router-link
                                    >
                                    <button
                                        v-else
                                        class="group rounded px-6 py-2.5 text-sm border font-medium transition-all text-base-70 border-base-30 shadow-1 hover:bg-primary-100 hover:text-white hover:border-primary-100"
                                        disabled
                                    >
                                        Configure
                                    </button>
                                </div>
                            </div>
                            <!-- //Custom Scripts -->
                            <div class="border border-base-30 rounded-lg">
                                <div class="p-4">
                                    <CodeBrowserSvg class="text-primary-100" />
                                    <h3 class="mt-2">Custom Scripts</h3>
                                    <p class="mt-2 text-sm text-base-70">
                                        Add custom scripts to header, body and
                                        footer of your website.
                                    </p>
                                </div>
                                <div class="border-t border-base-30"></div>

                                <div
                                    class="flex items-center justify-between p-4"
                                >
                                    <SwitchToggle
                                        v-model="enabledFeatures.custom_script"
                                        @update:model-value="
                                            updateFeatureStatus(
                                                'custom_script',
                                                enabledFeatures.custom_script,
                                            )
                                        "
                                    />
                                    <router-link
                                        v-if="enabledFeatures.custom_script"
                                        :to="{ name: 'custom-scripts' }"
                                        class="group rounded px-6 py-2.5 text-sm border font-medium transition-all text-base-70 border-base-30 shadow-1 hover:bg-primary-100 hover:text-white hover:border-primary-100"
                                        >Configure</router-link
                                    >
                                    <button
                                        v-else
                                        class="group rounded px-6 py-2.5 text-sm border font-medium transition-all text-base-70 border-base-30 shadow-1 hover:bg-primary-100 hover:text-white hover:border-primary-100"
                                        disabled
                                    >
                                        Configure
                                    </button>
                                </div>
                            </div>
                            <!-- //Custom Css -->
                            <div class="border border-base-30 rounded-lg">
                                <div class="p-4">
                                    <CssSvg class="text-primary-100" />
                                    <h3 class="mt-2">Custom CSS</h3>
                                    <p class="mt-2 text-sm text-base-70">
                                        Add custom CSS to override your site's
                                        default styling.
                                    </p>
                                </div>
                                <div class="border-t border-base-30"></div>

                                <div
                                    class="flex items-center justify-between p-4"
                                >
                                    <SwitchToggle
                                        v-model="enabledFeatures.custom_css"
                                        @update:model-value="
                                            updateFeatureStatus(
                                                'custom_css',
                                                enabledFeatures.custom_css,
                                            )
                                        "
                                    />
                                    <router-link
                                        v-if="enabledFeatures.custom_css"
                                        :to="{ name: 'custom-css' }"
                                        class="group rounded px-6 py-2.5 text-sm border font-medium transition-all text-base-70 border-base-30 shadow-1 hover:bg-primary-100 hover:text-white hover:border-primary-100"
                                        >Configure</router-link
                                    >
                                    <button
                                        v-else
                                        class="group rounded px-6 py-2.5 text-sm border font-medium transition-all text-base-70 border-base-30 shadow-1 hover:bg-primary-100 hover:text-white hover:border-primary-100"
                                        disabled
                                    >
                                        Configure
                                    </button>
                                </div>
                            </div>

                            <!-- //ReCaptcha -->
                            <div class="border border-base-30 rounded-lg">
                                <div class="p-4">
                                    <reCaptchaSvg class="text-primary-100" />
                                    <h3 class="mt-2">reCaptcha Integration</h3>
                                    <p class="mt-2 text-sm text-base-70">
                                        Add reCaptcha to protect forms from bots
                                        and spam submission.
                                    </p>
                                </div>
                                <div class="border-t border-base-30"></div>

                                <div
                                    class="flex items-center justify-between p-4"
                                >
                                    <SwitchToggle
                                        v-model="enabledFeatures.reCaptcha"
                                        @update:model-value="
                                            updateFeatureStatus(
                                                'reCaptcha',
                                                enabledFeatures.reCaptcha,
                                            )
                                        "
                                    />
                                    <router-link
                                        v-if="enabledFeatures.reCaptcha"
                                        :to="{ name: 'recaptcha' }"
                                        class="group rounded px-6 py-2.5 text-sm border font-medium transition-all text-base-70 border-base-30 shadow-1 hover:bg-primary-100 hover:text-white hover:border-primary-100"
                                        >Configure</router-link
                                    >
                                    <button
                                        v-else
                                        class="group rounded px-6 py-2.5 text-sm border font-medium transition-all text-base-70 border-base-30 shadow-1 hover:bg-primary-100 hover:text-white hover:border-primary-100"
                                        disabled
                                    >
                                        Configure
                                    </button>
                                </div>
                            </div>

                            <!-- Group Size -->
                            <div class="border border-base-30 rounded-lg">
                                <div class="p-4">
                                    <UserCircleSvg class="text-primary-100" />
                                    <h3 class="mt-2">Group Size</h3>
                                    <p class="mt-2 text-sm text-base-70">
                                        This feature allows you to define group
                                        sizes for your tours.
                                    </p>
                                </div>
                                <div class="border-t border-base-30"></div>

                                <div
                                    class="flex items-center justify-between p-4"
                                >
                                    <SwitchToggle
                                        v-model="enabledFeatures.group_size"
                                        @update:model-value="
                                            updateFeatureStatus(
                                                'group_size',
                                                enabledFeatures.group_size,
                                            )
                                        "
                                    />
                                    <!--                                    <router-link v-if="enabledFeatures.group_size" :to="{ name: 'group-size' }" class="group rounded px-6 py-2.5 text-sm border font-medium transition-all text-base-70 border-base-30 shadow-1 hover:bg-primary-100 hover:text-white hover:border-primary-100">Configure</router-link>-->
                                    <!--                                    <button v-else   class="group rounded px-6 py-2.5 text-sm border font-medium transition-all text-base-70 border-base-30 shadow-1 hover:bg-primary-100 hover:text-white hover:border-primary-100" disabled>Configure</button>-->
                                </div>
                            </div>

                            <!-- Cookie Consent -->
                            <div class="border border-base-30 rounded-lg">
                                <div class="p-4">
                                    <CookieSvg class="text-primary-100" />
                                    <h3 class="mt-2">Cookie Consent</h3>
                                    <p class="mt-2 text-sm text-base-70">
                                        This feature offers a customizable
                                        consent banner for transparency and user
                                        trust.
                                    </p>
                                </div>
                                <div class="border-t border-base-30"></div>

                                <div
                                    class="flex items-center justify-between p-4"
                                >
                                    <SwitchToggle
                                        v-model="enabledFeatures.cookie_consent"
                                        @update:model-value="
                                            updateFeatureStatus(
                                                'cookie_consent',
                                                enabledFeatures.cookie_consent,
                                            )
                                        "
                                    />
                                    <router-link
                                        v-if="enabledFeatures.cookie_consent"
                                        :to="{ name: 'cookie-consent' }"
                                        class="group rounded px-6 py-2.5 text-sm border font-medium transition-all text-base-70 border-base-30 shadow-1 hover:bg-primary-100 hover:text-white hover:border-primary-100"
                                        >Configure</router-link
                                    >
                                    <button
                                        v-else
                                        class="group rounded px-6 py-2.5 text-sm border font-medium transition-all text-base-70 border-base-30 shadow-1 hover:bg-primary-100 hover:text-white hover:border-primary-100"
                                        disabled
                                    >
                                        Configure
                                    </button>
                                </div>
                            </div>
                            <!-- Notice Bar -->
                            <div class="border border-base-30 rounded-lg">
                                <div class="p-4">
                                    <NoticeSvg class="text-primary-100" />
                                    <h3 class="mt-2">Notice Bar</h3>
                                    <p class="mt-2 text-sm text-base-70">
                                        This feature lets you add a notice bar
                                        at the top of your site.
                                    </p>
                                </div>
                                <div class="border-t border-base-30"></div>

                                <div
                                    class="flex items-center justify-between p-4"
                                >
                                    <SwitchToggle
                                        v-model="enabledFeatures.notice_bar"
                                        @update:model-value="
                                            updateFeatureStatus(
                                                'notice_bar',
                                                enabledFeatures.notice_bar,
                                            )
                                        "
                                    />
                                    <router-link
                                        v-if="enabledFeatures.notice_bar"
                                        :to="{ name: 'notice-bar' }"
                                        class="group rounded px-6 py-2.5 text-sm border font-medium transition-all text-base-70 border-base-30 shadow-1 hover:bg-primary-100 hover:text-white hover:border-primary-100"
                                        >Configure</router-link
                                    >
                                    <button
                                        v-else
                                        class="group rounded px-6 py-2.5 text-sm border font-medium transition-all text-base-70 border-base-30 shadow-1 hover:bg-primary-100 hover:text-white hover:border-primary-100"
                                        disabled
                                    >
                                        Configure
                                    </button>
                                </div>
                            </div>

                            <!-- Altitude Chart -->
                            <div class="border border-base-30 rounded-lg">
                                <div class="p-4">
                                    <LineChartUpSvg class="text-primary-100" />
                                    <h3 class="mt-2">Altitude Chart</h3>
                                    <p class="mt-2 text-sm text-base-70">
                                        Add altitude chart to show elevation
                                        changes along the tour route.
                                    </p>
                                </div>
                                <div class="border-t border-base-30"></div>

                                <div
                                    class="flex items-center justify-between p-4"
                                >
                                    <SwitchToggle
                                        v-model="enabledFeatures.altitude_chart"
                                        @update:model-value="
                                            updateFeatureStatus(
                                                'altitude_chart',
                                                enabledFeatures.altitude_chart,
                                            )
                                        "
                                    />
                                    <router-link
                                        v-if="enabledFeatures.altitude_chart"
                                        :to="{ name: 'altitude-chart' }"
                                        class="group rounded px-6 py-2.5 text-sm border font-medium transition-all text-base-70 border-base-30 shadow-1 hover:bg-primary-100 hover:text-white hover:border-primary-100"
                                        >Configure</router-link
                                    >
                                    <button
                                        v-else
                                        class="group rounded px-6 py-2.5 text-sm border font-medium transition-all text-base-70 border-base-30 shadow-1 hover:bg-primary-100 hover:text-white hover:border-primary-100"
                                        disabled
                                    >
                                        Configure
                                    </button>
                                </div>
                            </div>

                            <!-- Itinerary Info -->
                            <div class="border border-base-30 rounded-lg">
                                <div class="p-4">
                                    <TripSvg class="text-primary-100" />
                                    <h3 class="mt-2">Itinerary Info</h3>
                                    <p class="mt-2 text-sm text-base-70">
                                        Add extra details for your itinerary to
                                        provide more information.
                                    </p>
                                </div>
                                <div class="border-t border-base-30"></div>

                                <div
                                    class="flex items-center justify-between p-4"
                                >
                                    <SwitchToggle
                                        v-model="enabledFeatures.itinerary_info"
                                        @update:model-value="
                                            updateFeatureStatus(
                                                'itinerary_info',
                                                enabledFeatures.itinerary_info,
                                            )
                                        "
                                    />
                                    <router-link
                                        v-if="enabledFeatures.itinerary_info"
                                        :to="{ name: 'itinerary-info' }"
                                        class="group rounded px-6 py-2.5 text-sm border font-medium transition-all text-base-70 border-base-30 shadow-1 hover:bg-primary-100 hover:text-white hover:border-primary-100"
                                        >Configure</router-link
                                    >
                                    <button
                                        v-else
                                        class="group rounded px-6 py-2.5 text-sm border font-medium transition-all text-base-70 border-base-30 shadow-1 hover:bg-primary-100 hover:text-white hover:border-primary-100"
                                        disabled
                                    >
                                        Configure
                                    </button>
                                </div>
                            </div>
                            <!-- Google Translate -->
                            <div class="border border-base-30 rounded-lg">
                                <div class="p-4">
                                    <GoogleTranslateSvg
                                        class="text-primary-100"
                                    />
                                    <h3 class="mt-2">Google Translate</h3>
                                    <p class="mt-2 text-sm text-base-70">
                                        Add instant multilingual support with
                                        the Google Translation widget.
                                    </p>
                                </div>
                                <div class="border-t border-base-30"></div>

                                <div
                                    class="flex items-center justify-between p-4"
                                >
                                    <SwitchToggle
                                        v-model="
                                            enabledFeatures.google_translate
                                        "
                                        @update:model-value="
                                            updateFeatureStatus(
                                                'google_translate',
                                                enabledFeatures.google_translate,
                                            )
                                        "
                                    />
                                </div>
                            </div>
                            <!-- white Label -->
                            <div
                                class="border relative border-base-30 rounded-lg"
                            >
                                <span
                                    class="font-medium absolute right-0 top-0 text-xs border-b border-l border-black/[0.08] bg-[#F5DF3A] px-2 py-1 rounded-tr-md rounded-bl-md"
                                    >Available in Scale Plan</span
                                >
                                <div class="p-4">
                                    <WhiteLabelSvg class="text-primary-100" />
                                    <h3 class="mt-2">White Label</h3>
                                    <p class="mt-2 text-sm text-base-70">
                                        This feature removes the "Powered by
                                        Tripcart" text from your site's footer.
                                    </p>
                                </div>
                                <div class="border-t border-base-30"></div>

                                <div
                                    class="flex items-center justify-between p-4"
                                >
                                    <SwitchToggle
                                        :isDefault="
                                            !authStore.user.plansAndUsages
                                                .white_label
                                        "
                                        v-model="enabledFeatures.white_label"
                                        @update:model-value="
                                            updateFeatureStatus(
                                                'white_label',
                                                enabledFeatures.white_label,
                                            )
                                        "
                                    />
                                </div>
                            </div>
                            <!-- social sharing -->
                            <div
                                class="border relative border-base-30 rounded-lg"
                            >
                                <div class="p-4">
                                    <ShareSvg class="text-primary-100" />
                                    <h3 class="mt-2">Social Sharing</h3>
                                    <p class="mt-2 text-sm text-base-70">
                                        This features add social sharing on your
                                        tours and articles.
                                    </p>
                                </div>
                                <div class="border-t border-base-30"></div>

                                <div
                                    class="flex items-center justify-between p-4"
                                >
                                    <SwitchToggle
                                        v-model="enabledFeatures.social_sharing"
                                        @update:model-value="
                                            updateFeatureStatus(
                                                'social_sharing',
                                                enabledFeatures.social_sharing,
                                            )
                                        "
                                    />
                                    <router-link
                                        v-if="enabledFeatures.social_sharing"
                                        :to="{ name: 'social-sharing' }"
                                        class="group rounded px-6 py-2.5 text-sm border font-medium transition-all text-base-70 border-base-30 shadow-1 hover:bg-primary-100 hover:text-white hover:border-primary-100"
                                        >Configure</router-link
                                    >
                                    <button
                                        v-else
                                        class="group rounded px-6 py-2.5 text-sm border font-medium transition-all text-base-70 border-base-30 shadow-1 hover:bg-primary-100 hover:text-white hover:border-primary-100"
                                        disabled
                                    >
                                        Configure
                                    </button>
                                </div>
                            </div>
                            <!--custom checkout  -->
                            <div
                                class="border relative border-base-30 rounded-lg flex flex-col justify-between"
                            >
                                <div class="p-4">
                                    <FormEditorSvg class="text-primary-100" />
                                    <h3 class="mt-2">Checkout Form Editor</h3>
                                    <p class="mt-2 text-sm text-base-70">
                                        This feature allows you to customize the
                                        travelers form on the checkout page.
                                    </p>
                                </div>
                                <div class="border-t border-base-30"></div>

                                <div
                                    class="flex items-center justify-between p-4"
                                >
                                    <SwitchToggle
                                        v-model="
                                            enabledFeatures.custom_checkout
                                        "
                                        @update:model-value="
                                            updateFeatureStatus(
                                                'custom_checkout',
                                                enabledFeatures.custom_checkout,
                                            )
                                        "
                                    />
                                    <router-link
                                        v-if="enabledFeatures.custom_checkout"
                                        :to="{ name: 'checkout-create' }"
                                        class="group rounded px-6 py-2.5 text-sm border font-medium transition-all text-base-70 border-base-30 shadow-1 hover:bg-primary-100 hover:text-white hover:border-primary-100"
                                        >Configure</router-link
                                    >
                                    <button
                                        v-else
                                        class="group rounded px-6 py-2.5 text-sm border font-medium transition-all text-base-70 border-base-30 shadow-1 hover:bg-primary-100 hover:text-white hover:border-primary-100"
                                        disabled
                                    >
                                        Configure
                                    </button>
                                </div>
                            </div>
                            <!-- Reusable Blocks -->
                            <div class="border border-base-30 rounded-lg">
                                <div class="p-4">
                                    <ReusableBlockSvg
                                        class="text-primary-100"
                                    />
                                    <h3 class="mt-2">Reusable Blocks</h3>
                                    <p class="mt-2 text-sm text-base-70">
                                        This feature allows to create reusable
                                        content blocks once and use them across
                                        tours, posts, and pages.
                                    </p>
                                </div>
                                <div class="border-t border-base-30"></div>

                                <div
                                    class="flex items-center justify-between p-4"
                                >
                                    <SwitchToggle
                                        v-model="
                                            enabledFeatures.reusable_blocks
                                        "
                                        @update:model-value="
                                            updateFeatureStatus(
                                                'reusable_blocks',
                                                enabledFeatures.reusable_blocks,
                                            )
                                        "
                                    />
                                </div>
                            </div>
                            <!-- Travel Insurance -->
                            <div
                                class="border relative border-base-30 rounded-lg flex flex-col justify-between"
                            >
                                <div class="p-4">
                                    <ShieldCheckSvg
                                        class="text-primary-100"
                                    />
                                    <h3 class="mt-2">Travel Insurance</h3>
                                    <p class="mt-2 text-sm text-base-70">
                                        This feature allows you to offer travel
                                        insurance with your tours.
                                    </p>
                                </div>
                                <div class="border-t border-base-30"></div>

                                <div
                                    class="flex items-center justify-between p-4"
                                >
                                    <SwitchToggle
                                        v-model="
                                            enabledFeatures.travel_insurance
                                        "
                                        @update:model-value="
                                            updateFeatureStatus(
                                                'travel_insurance',
                                                enabledFeatures.travel_insurance,
                                            )
                                        "
                                    />
                                    <router-link
                                        v-if="enabledFeatures.travel_insurance"
                                        :to="{
                                            name: 'travel-insurance-create',
                                        }"
                                        class="group rounded px-6 py-2.5 text-sm border font-medium transition-all text-base-70 border-base-30 shadow-1 hover:bg-primary-100 hover:text-white hover:border-primary-100"
                                        >Configure</router-link
                                    >
                                    <button
                                        v-else
                                        class="group rounded px-6 py-2.5 text-sm border font-medium transition-all text-base-70 border-base-30 shadow-1 hover:bg-primary-100 hover:text-white hover:border-primary-100"
                                        disabled
                                    >
                                        Configure
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>
<style scoped>
.slide-up-enter {
    transform: translateX(10px);
    opacity: 0;
}
.slide-up-enter-active,
.slide-up-leave-active {
    transition: all 0.2s ease;
}
.slide-up-leave-to {
    transform: translateX(-10px);
    opacity: 0;
}
.slide-up-move {
    transition: transform 0.5s ease-out;
}
</style>
