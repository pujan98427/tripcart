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
import { createToaster } from "@/toast";
import DeleteModal from "@/components/DeleteModal.vue";
import {
    TravelInsuranceSettings,
    TravelInsurancePlan,
    PricingOptions,
} from "@/services/travel-insurance/type";
import {
    getTravelInsurance as fetchTravelInsurance,
    saveTravelInsurance as storeTravelInsurance,
    deleteTravelInsurancePlan as deletePlan,
    duplicateTravelInsurancePlan as duplicatePlan,
} from "@/services/travel-insurance/index";

const travelInsuranceSettings = ref<TravelInsuranceSettings>({
    slug: null,
    sectionTitle: "",
    description: {},
    travelInsuranceQuestion: "",
    yesLabel: "Yes",
    noLabel: "No",
    insurancePlansTitle: "Insurance Plans",
    viewDetailsButtonLabel: "View Details",
    displayPerDayPriceBreakdown: false,
});

const travelInsurancePlans = ref<TravelInsurancePlan[]>([]);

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

const isLoading = ref(false);
const isLoaded = ref(false);
const isSaving = ref(false);
const showDeleteModal = ref(false);
const deletePlanSlug = ref<string | null>(null);

const selectedEditorTools = getSelectedTools(["header", "nestedList"]);
const packageStore = usePackageStore();
const useAuth = useAuthStore();
const toast = createToaster();

// Handle Editor data changes like in Post create page
const saveDescription = (note) => {
    travelInsuranceSettings.value.description = note;
};

async function loadTravelInsurance() {
    try {
        isLoading.value = true;
        const response = await fetchTravelInsurance();
        const travelInsurance = response.data.data.travelInsurance;
        console.log(travelInsurance);
        // Object.assign(travelInsuranceSettings.value, travelInsurance.settings);
        travelInsuranceSettings.value = travelInsurance.settings;
        travelInsurancePlans.value = travelInsurance.plans;
        pricingOptions.value = travelInsurance.pricingOptions;
    } catch (error) {
        console.error("Failed to load travel insurance data:", error);
    } finally {
        isLoaded.value = true;
        isLoading.value = false;
    }
}

async function saveTravelInsurance() {
    try {
        isSaving.value = true;

        // Convert editor data to JSON strings like in Post create
        const settingsData = { ...travelInsuranceSettings.value };
        if (
            settingsData.description &&
            typeof settingsData.description !== "string"
        ) {
            settingsData.description = JSON.stringify(settingsData.description);
        }

        const plansData = travelInsurancePlans.value.map((plan) => {
            const planData = { ...plan };
            if (
                planData.coverageDetails &&
                typeof planData.coverageDetails !== "string"
            ) {
                planData.coverageDetails = JSON.stringify(
                    planData.coverageDetails,
                );
            }
            return planData;
        });

        await storeTravelInsurance({
            settings: settingsData,
            plans: plansData,
        });

        await loadTravelInsurance();
        // Show success message
        toast.success("Saved Successfully!");
    } catch (error) {
        console.error("Failed to save travel insurance:", error);
    } finally {
        isSaving.value = false;
    }
}

function handleDeletePlan(identifier: string | number) {
    // If identifier is a number, it's an array index for fresh data - delete directly
    if (typeof identifier === "number") {
        travelInsurancePlans.value.splice(identifier, 1);
        return;
    }

    // If identifier is a string (slug), show confirmation modal for stored data
    deletePlanSlug.value = identifier;
    showDeleteModal.value = true;
}

async function confirmDeletePlan() {
    try {
        if (deletePlanSlug.value) {
            await deletePlan( deletePlanSlug.value);
            travelInsurancePlans.value = travelInsurancePlans.value.filter(
                (plan) => plan.slug !== deletePlanSlug.value,
            );
            toast.success("Plan deleted successfully");
        }
        showDeleteModal.value = false;
        deletePlanSlug.value = null;
    } catch (error) {
        console.error("Failed to delete plan:", error);
        toast.error("Failed to delete plan");
    }
}

function cancelDeletePlan() {
    showDeleteModal.value = false;
    deletePlanSlug.value = null;
}

async function handleDuplicatePlan(identifier: string | number) {
    try {
        // If identifier is a number, it's an array index for fresh data - duplicate locally
        if (typeof identifier === "number") {
            const originalPlan = travelInsurancePlans.value[identifier];
            if (originalPlan) {
                const duplicatedPlan: TravelInsurancePlan = {
                    ...originalPlan,
                    slug: null, // Keep as fresh data
                    title: originalPlan.title + " (Copy)",
                };
                travelInsurancePlans.value.push(duplicatedPlan);
            }
            return;
        }

        // If identifier is a string (slug), duplicate from database
        const response = await duplicatePlan({ planSlug: identifier });
        travelInsurancePlans.value.push(response.data.data.plan);
        toast.success("Plan duplicated successfully");
    } catch (error) {
        console.error("Failed to duplicate plan:", error);
        toast.error("Failed to duplicate plan");
    }
}

function addNewPlan() {
    const newPlan: TravelInsurancePlan = {
        id: null, // null means fresh data not stored in database
        slug: null, // null for fresh data, will be generated on save
        title: "New Insurance Plan",
        price: 0,
        shortDescription: "",
        pricingType: "fixed",
        fixedPrice: 0,
        percentage: 0,
        coverageDetails: {},
        label: "",
    };
    travelInsurancePlans.value.push(newPlan);
}

onMounted(async () => {
    await packageStore.fetchCurrency(useAuth.user.currency);
    await loadTravelInsurance();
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
                                    Choose from flexible travel insurance plans
                                    that keep you safe and secure, with coverage
                                    for medical emergencies, lost baggage, trip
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
                                                    Set the title for the
                                                    section.
                                                </ToolTip>
                                            </span>
                                        </div>
                                        <div class="flex-1">
                                            <Input
                                                v-model="
                                                    travelInsuranceSettings.sectionTitle
                                                "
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
                                        <div
                                            class="max-w-[280px] w-full flex items-center gap-1.5"
                                        >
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
                                                    Set the title for the
                                                    section.
                                                </ToolTip>
                                            </span>
                                        </div>
                                        <div
                                            class="flex-1 border-t border-b border-base-30 px-6 py-3 insurance-description"
                                        >
                                            <Editor
                                                v-if="isLoaded"
                                                :note="travelInsuranceSettings.description"
                                                :tools="selectedEditorTools"
                                                @save-note="saveDescription"
                                            />
                                        </div>
                                    </div>
                                    <div
                                        class="flex flex-col md:items-center md:flex-row gap-8"
                                    >
                                        <div
                                            class="max-w-[280px] w-full flex items-center gap-1.5"
                                        >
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
                                                    Set the title for the
                                                    section.
                                                </ToolTip>
                                            </span>
                                        </div>
                                        <div class="flex-1">
                                            <Input
                                                v-model="
                                                    travelInsuranceSettings.travelInsuranceQuestion
                                                "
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
                                        <div
                                            class="max-w-[280px] w-full flex items-center gap-1.5"
                                        >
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
                                                    Set the title for the
                                                    section.
                                                </ToolTip>
                                            </span>
                                        </div>
                                        <div class="flex-1">
                                            <Input
                                                v-model="
                                                    travelInsuranceSettings.yesLabel
                                                "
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
                                        <div
                                            class="max-w-[280px] w-full flex items-center gap-1.5"
                                        >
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
                                                    Set the title for the
                                                    section.
                                                </ToolTip>
                                            </span>
                                        </div>
                                        <div class="flex-1">
                                            <Input
                                                v-model="
                                                    travelInsuranceSettings.noLabel
                                                "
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
                                        <div
                                            class="max-w-[280px] w-full flex items-center gap-1.5"
                                        >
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
                                                    Set the title for the
                                                    section.
                                                </ToolTip>
                                            </span>
                                        </div>
                                        <div class="flex-1">
                                            <Input
                                                v-model="
                                                    travelInsuranceSettings.insurancePlansTitle
                                                "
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
                                        <div
                                            class="max-w-[280px] w-full flex items-center gap-1.5"
                                        >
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
                                                    Set the title for the
                                                    section.
                                                </ToolTip>
                                            </span>
                                        </div>
                                        <div class="flex-1">
                                            <Input
                                                v-model="
                                                    travelInsuranceSettings.viewDetailsButtonLabel
                                                "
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
                                                v-model="
                                                    travelInsuranceSettings.displayPerDayPriceBreakdown
                                                "
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="small-v-scroll max-[1280px]:overflow-x-auto max-[1280px]:overflow-y-hidden">
                            <div
                                class="min-w-[860px] rounded-2xl border border-base-20 p-1.5"
                            >
                                <div class="rounded-xl bg-base-20 px-6 py-4">
                                    <h2 class="text-xl text-base-90">
                                        Add Your Travel Insurance Plan
                                    </h2>
                                </div>
                                <div class="px-2.5 pt-4 pb-2.5">
                                    <div class="rounded-lg bg-base-20 py-3">
                                        <div
                                            class="flex justify-between items-center"
                                        >
                                            <div
                                                class="flex-1 min-w-0 flex items-center gap-1.5 px-6"
                                            >
                                                <span
                                                    class="text-base-70 text-sm font-medium"
                                                >
                                                    Title
                                                </span>
                                                <span
                                                    class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                                >
                                                    <HelpToolSvg />
                                                    <ToolTip
                                                        class="!z-[99999]"
                                                        :rightMode="false"
                                                        :bottomMode="true"
                                                    >
                                                        Set the title for the
                                                        section.
                                                    </ToolTip>
                                                </span>
                                            </div>
                                            <div
                                                class="flex-shrink-0 max-w-[224px] w-full px-5"
                                            >
                                                <span
                                                    class="text-base-70 text-sm font-medium"
                                                    >Price</span
                                                >
                                            </div>
                                            <div
                                                class="flex-shrink-0 max-w-[132px] w-full text-center px-5"
                                            >
                                                <span
                                                    class="text-base-70 text-sm font-medium"
                                                    >Action</span
                                                >
                                            </div>
                                        </div>
                                    </div>
                                    <div class="space-y-6 mt-3">
                                        <template
                                            v-for="(
                                                plan, index
                                            ) in travelInsurancePlans"
                                            :key="plan.slug || index"
                                        >
                                            <InsurancePlan
                                                :currency="
                                                    useAuth.user.currency
                                                "
                                                :travelInsurancePlan="plan"
                                                :pricingOptions="pricingOptions"
                                                :editorTools="
                                                    selectedEditorTools
                                                "
                                                :is-loaded="isLoaded"
                                                @delete="
                                                    handleDeletePlan(
                                                        plan.slug || index,
                                                    )
                                                "
                                                @duplicate="
                                                    handleDuplicatePlan(
                                                        plan.slug || index,
                                                    )
                                                "
                                            />
                                        </template>
                                    </div>
                                    <Button
                                        :outline="true"
                                        classes="gap-2 inline-flex mt-6"
                                        @click="addNewPlan"
                                    >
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
                    <Button @click="saveTravelInsurance" :loading="isSaving">
                        Save
                    </Button>
                </div>
            </section>
        </main>

        <!-- Delete Modal -->
        <DeleteModal
            v-if="showDeleteModal"
            @confirmDelete="confirmDeletePlan"
            @cancelDelete="cancelDeletePlan"
        />
    </Layout>
</template>
<style>
.insurance-description .codex-editor__redactor {
    padding-bottom: 100px !important;
}
</style>
