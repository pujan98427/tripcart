<script setup lang="ts">
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import YoutubeSvg from "@/svgs/YoutubeSvg.vue";
import FileSvg from "@/svgs/FileSvg.vue";
import Editor from "@/components/Editor.vue";
import { getSelectedTools } from "@/editorjs/editorTools";
import Input from "@/components/Input.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import ToolTip from "@/components/ToolTip.vue";
import InsurancePlan from "./components/InsurancePlan.vue";
import { onMounted } from "vue";
import { usePackageStore } from "@/store/usePackageStore";
import { useAuthStore } from "@/store/useAuthStore";
import { ref } from "vue";
import Button from "@/components/Button.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import { TravelInsuranceSettings, TravelInsurancePlan, PricingOptions } from "@/services/travelInsurance/type";

const travelInsuranceSettings = ref<TravelInsuranceSettings>({
    id: 0,
    agencyId: 0,
    sectionTitle: "",
    description: {},
    travelInsuranceQuestion: "",
    yesLabel: "",
    noLabel: "",
    insurancePlansTitle: "",
    viewDetailsButtonLabel: "",
    displayPerDayPriceBreakdown: false,
});

const travelInsurancePlans = ref<TravelInsurancePlan[]>([
    {
        id: 1,
        agencyId: 1,
        title: "Travel Insurance",
        price: 100,
        shortDescription: "",
        pricingType: "fixed",
        fixedPrice: 100,
        percentage: 10,
        coverageDetails: {},
        label: "",
    },
    {
        id: 2,
        agencyId: 1,
        title: "Travel Insurance 2",
        price: 10,
        shortDescription: "",
        pricingType: "percentage",
        fixedPrice: 100,
        percentage: 10,
        coverageDetails: {},
        label: "",
    }
]);

const pricingOptions = ref<PricingOptions[]>([
    {
        label: "Fixed Per Person",
        value: "fixed",
    },
    {
        label: "Percentage of Trip Cost",
        value: "percentage",
    },
]);

const selectedEditorTools = getSelectedTools(["header", "nestedList"]);
const packageStore = usePackageStore();
const useAuth = useAuthStore();

function handleDeletePlan(id: number) {
    console.log(id);
}

function handleDuplicatePlan(id: number) {
    console.log(id);
}

onMounted(async () => {
    await packageStore.fetchCurrency(useAuth.user.currency);
});
</script>

<template>
    <Layout>
        <Header />
        <AsideMenu />
        <main
            class="pl-[282px] bg-white min-h-[calc(100vh_-_80px)] overflow-hidden"
        >
            <section
                class="max-w-[1139px] p-8 pr-16 laptop-md:pr-[80px] bg-white mx-auto"
            >
                <div class="space-y-6">
                    <div class="flex justify-between items-start gap-6">
                        <div class="flex-1">
                            <h2 class="text-3xl text-base-90">
                                Travel Insurance
                            </h2>
                            <p class="text-base-70 text-sm mt-2 leading-6">
                                Let customers add optional or mandatory
                                insurance at checkout. Supports fixed or
                                percentage pricing, multiple plans, policy
                                downloads, and affiliate links.
                            </p>
                        </div>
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
                    <div class="space-y-5">
                        <div class="rounded-2xl border border-base-20 p-1.5">
                            <div class="rounded-xl bg-base-20 px-6 py-4">
                                <h2 class="text-xl text-base-90">
                                    Checkout Page Fields Settings
                                </h2>
                                <p class="text-base-70 text-sm mt-1 leading-6">
                                    Choose from flexible travel insurance plans that
                                    keep you safe and secure, with coverage for
                                    medical emergencies, lost baggage, trip
                                    interruptions, and more.
                                </p>
                            </div>
                            <div class="px-2.5 py-4">
                                <div class="space-y-5">
                                    <div
                                        class="flex flex-col md:items-center md:flex-row gap-8"
                                    >
                                        <div
                                            class="max-w-[280px] w-full flex items-center gap-1.5"
                                        >
                                            <label
                                                class="text-sm font-semibold text-base-100"
                                                for="travel-insurance-title"
                                            >
                                                Section Title
                                            </label>
                                            <span
                                                class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                            >
                                                <HelpToolSvg />
                                                <ToolTip
                                                    class="!z-[99999]"
                                                    :centerMode="true"
                                                    :bottomMode="true"
                                                >
                                                    Set the title for the section.
                                                </ToolTip>
                                            </span>
                                        </div>
                                        <div class="flex-1">
                                            <Input
                                                v-model="travelInsuranceSettings.sectionTitle"
                                                id="travel-insurance-title"
                                                class="w-full"
                                                placeholder="Travel Insurance Title"
                                                type="string"
                                            />
                                        </div>
                                    </div>
                                    <div
                                        class="flex flex-col md:items-start md:flex-row gap-8"
                                    >
                                        <div class="max-w-[280px] w-full flex items-center gap-1.5">
                                            <label
                                                class="text-sm font-semibold text-base-100"
                                                for="travel-insurance-title"
                                            >
                                                Description
                                            </label>
                                            <span
                                                class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                            >
                                                <HelpToolSvg />
                                                <ToolTip
                                                    class="!z-[99999]"
                                                    :centerMode="true"
                                                    :bottomMode="true"
                                                >
                                                    Set the title for the section.
                                                </ToolTip>
                                            </span>
                                        </div>
                                        <div
                                            class="flex-1 border-t border-b border-base-30 px-6 py-3 insurance-description"
                                        >
                                            <Editor
                                                v-model="travelInsuranceSettings.description"
                                                :tools="selectedEditorTools"
                                            />
                                        </div>
                                    </div>
                                    <div
                                        class="flex flex-col md:items-center md:flex-row gap-8"
                                    >
                                        <div class="max-w-[280px] w-full flex items-center gap-1.5">
                                            <label
                                                class="text-sm font-semibold text-base-100"
                                                for="travel-insurance-question"
                                            >
                                                Question for Travel Insurance
                                            </label>
                                            <span
                                                class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                            >
                                                <HelpToolSvg />
                                                <ToolTip
                                                    class="!z-[99999]"
                                                    :centerMode="true"
                                                    :bottomMode="true"
                                                >
                                                    Set the title for the section.
                                                </ToolTip>
                                            </span>
                                        </div>
                                        <div class="flex-1">
                                            <Input
                                                id="travel-insurance-question"
                                                class="w-full"
                                                placeholder="Question for Travel Insurance"
                                                type="string"
                                            />
                                        </div>
                                    </div>
                                    <div
                                        class="flex flex-col md:items-center md:flex-row gap-8"
                                    >
                                        <div class="max-w-[280px] w-full flex items-center gap-1.5">
                                            <label
                                                class="text-sm font-semibold text-base-100"
                                                for="travel-insurance-yes-label"
                                            >
                                                Yes Label
                                            </label>
                                            <span
                                                class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                            >
                                                <HelpToolSvg />
                                                <ToolTip
                                                    class="!z-[99999]"
                                                    :centerMode="true"
                                                    :bottomMode="true"
                                                >
                                                    Set the title for the section.
                                                </ToolTip>
                                            </span>
                                        </div>
                                        <div class="flex-1">
                                            <Input
                                                v-model="travelInsuranceSettings.yesLabel"
                                                id="travel-insurance-yes-label"
                                                class="w-full"
                                                placeholder="Yes Label"
                                                type="string"
                                            />
                                        </div>
                                    </div>
                                    <div
                                        class="flex flex-col md:items-center md:flex-row gap-8"
                                    >
                                        <div class="max-w-[280px] w-full flex items-center gap-1.5">
                                            <label
                                                class="text-sm font-semibold text-base-100"
                                                for="travel-insurance-no-label"
                                            >
                                                No Label
                                            </label>
                                            <span
                                                class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                            >
                                                <HelpToolSvg />
                                                <ToolTip
                                                    class="!z-[99999]"
                                                    :centerMode="true"
                                                    :bottomMode="true"
                                                >
                                                    Set the title for the section.
                                                </ToolTip>
                                            </span>
                                        </div>
                                        <div class="flex-1">
                                            <Input
                                                v-model="travelInsuranceSettings.noLabel"
                                                id="travel-insurance-no-label"
                                                class="w-full"
                                                placeholder="No Label"
                                                type="string"
                                            />
                                        </div>
                                    </div>
                                    <div
                                        class="flex flex-col md:items-center md:flex-row gap-8"
                                    >
                                        <div class="max-w-[280px] w-full flex items-center gap-1.5">
                                            <label
                                                class="text-sm font-semibold text-base-100"
                                                for="travel-insurance-plans-title"
                                            >
                                                Travel Insurance Plans Title
                                            </label>
                                            <span
                                                class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                            >
                                                <HelpToolSvg />
                                                <ToolTip
                                                    class="!z-[99999]"
                                                    :centerMode="true"
                                                    :bottomMode="true"
                                                >
                                                    Set the title for the section.
                                                </ToolTip>
                                            </span>
                                        </div>
                                        <div class="flex-1">
                                            <Input
                                                v-model="travelInsuranceSettings.insurancePlansTitle"
                                                id="travel-insurance-plans-title"
                                                class="w-full"
                                                placeholder="Travel Insurance Plans Title"
                                                type="string"
                                            />
                                        </div>
                                    </div>
                                    <div
                                        class="flex flex-col md:items-center md:flex-row gap-8"
                                    >
                                        <div class="max-w-[280px] w-full flex items-center gap-1.5">
                                            <label
                                                class="text-sm font-semibold text-base-100"
                                                for="travel-insurance-view-details-label"
                                            >
                                                View Details Button Label
                                            </label>
                                            <span
                                                class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                            >
                                                <HelpToolSvg />
                                                <ToolTip
                                                    class="!z-[99999]"
                                                    :centerMode="true"
                                                    :bottomMode="true"
                                                >
                                                    Set the title for the section.
                                                </ToolTip>
                                            </span>
                                        </div>
                                        <div class="flex-1">
                                            <Input
                                                v-model="travelInsuranceSettings.viewDetailsButtonLabel"
                                                id="travel-insurance-view-details-label"
                                                class="w-full"
                                                placeholder="View Details Button Label"
                                                type="string"
                                            />
                                        </div>
                                    </div>
                                    <div
                                        class="flex flex-col md:items-center md:flex-row gap-8"
                                    >
                                        <div class="max-w-[280px] w-full">
                                            <label
                                                class="text-sm font-semibold text-base-100"
                                                for="travel-insurance-display-per-day-price-breakdown"
                                            >
                                                Display Per Day Price Breakdown
                                            </label>
                                        </div>
                                        <div class="flex-1">
                                            <SwitchToggle
                                                id="travel-insurance-display-per-day-price-breakdown"
                                                v-model="travelInsuranceSettings.displayPerDayPriceBreakdown"
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="small-v-scroll overflow-x-auto overflow-y-hidden">
                            <div class="min-w-[960px] rounded-2xl border border-base-20 p-1.5">
                                <div class="rounded-xl bg-base-20 px-6 py-4">
                                    <h2 class="text-xl text-base-90">
                                        Add Your Travel Insurance Plan
                                    </h2>
                                </div>
                                <div class="px-2.5 pt-4 pb-2.5">
                                    <div class="rounded-lg bg-base-20 py-3">
                                        <div class="flex justify-between items-center">
                                            <div class="flex-1 min-w-0 flex items-center gap-1.5 px-6">
                                                <span class="text-base-70 text-sm font-medium">
                                                    Title
                                                </span>
                                                <span
                                                    class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                                >
                                                    <HelpToolSvg />
                                                    <ToolTip
                                                        class="!z-[99999]"
                                                        :centerMode="true"
                                                        :bottomMode="true"
                                                    >
                                                        Set the title for the section.
                                                    </ToolTip>
                                                </span>
                                            </div>
                                            <div class="flex-shrink-0 max-w-[224px] w-full px-5">
                                                <span class="text-base-70 text-sm font-medium">Price</span>
                                            </div>
                                            <div class="flex-shrink-0 max-w-[132px] w-full text-center px-5">
                                                <span class="text-base-70 text-sm font-medium">Action</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="space-y-6 mt-3">
                                        <template v-for="plan in travelInsurancePlans" :key="plan.id">
                                            <InsurancePlan
                                                :currency="useAuth.user.currency"
                                                :travelInsurancePlan="plan"
                                                :pricingOptions="pricingOptions"
                                                :editorTools="selectedEditorTools"
                                                @delete="handleDeletePlan(plan.id)"
                                                @duplicate="handleDuplicatePlan(plan.id)"
                                            />
                                        </template>
                                    </div>
                                    <Button :outline="true" classes="gap-2 inline-flex mt-6">
                                        <span class="inline-flex">
                                            <AddSvg />
                                        </span>
                                        Add New Insurance Plan
                                    </Button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="border-b border-base-30"></div>
                    <Button>Save</Button>
                </div>
            </section>
        </main>
    </Layout>
</template>
<style>
.insurance-description .codex-editor__redactor { 
    padding-bottom: 100px !important;
}
</style>
