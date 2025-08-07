<script setup lang="ts">
import Input from "@/components/Input.vue";
import { ref, computed } from "vue";
import EditSvg from "@/svgs/EditSvg.vue";
import CopySvg from "@/svgs/CopySvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import ToolTip from "@/components/ToolTip.vue";
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import Editor from "@/components/Editor.vue";
import {
    PricingOptions,
    TravelInsurancePlan,
} from "@/services/travel-insurance/type";
const props = defineProps<{
    travelInsurancePlan: TravelInsurancePlan;
    pricingOptions: PricingOptions[];
    currency: string;
    editorTools: object;
    isLoaded: boolean;
}>();

const emit = defineEmits<{
    (e: "delete"): void;
    (e: "duplicate"): void;
}>();

const togglePlanDetails = ref(false);

const displayPrice = computed(() => {
    return props.travelInsurancePlan.pricingType === "fixed"
        ? props.travelInsurancePlan.fixedPrice
        : props.travelInsurancePlan.percentage;
});

// Handle Editor data changes like in Post create page
const saveCoverageDetails = (note) => {
    props.travelInsurancePlan.coverageDetails = note;
};
</script>

<template>
    <div class="space-y-3">
        <div class="flex justify-between items-center">
            <div class="flex-1 min-w-0 flex items-center gap-1.5 pr-6">
                <Input
                    class="w-full"
                    placeholder="Title"
                    type="string"
                    v-model="props.travelInsurancePlan.title"
                />
            </div>
            <div class="flex-shrink-0 max-w-[224px] w-full px-5">
                <div
                    class="flex items-center bg-white w-full gap-1.5 px-1 rounded border border-base-30"
                >
                    <span
                        v-if="props.travelInsurancePlan.pricingType === 'fixed'"
                        class="flex items-center text-base-100 whitespace-nowrap py-0.5 px-3 min-h-[36px] rounded-sm bg-base-20 text-[13px] font-medium"
                    >
                        {{ props.currency }}
                    </span>
                    <Input
                        class="w-full border-transparent h-[42px] remove-spin-button"
                        type="number"
                        :value="displayPrice"
                        disabled
                    />
                    <span
                        v-if="
                            props.travelInsurancePlan.pricingType ===
                            'percentage'
                        "
                        class="flex items-center text-base-100 whitespace-nowrap py-0.5 px-3 min-h-[36px] rounded-sm bg-base-20 text-[13px] font-medium"
                    >
                        %
                    </span>
                </div>
            </div>
            <div class="flex-shrink-0 max-w-[132px] w-full text-center px-5">
                <div class="flex items-center gap-4">
                    <button
                        class="relative group text-base-50 hover:text-primary-100 cursor-pointer"
                        :class="{ 'text-primary-100': togglePlanDetails }"
                        @click="togglePlanDetails = !togglePlanDetails"
                    >
                        <EditSvg />
                        <span
                            class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block custom-transition"
                        >
                            <span
                                class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                            ></span>
                            Edit
                        </span>
                    </button>
                    <button
                        class="relative group text-base-50 hover:text-primary-100 cursor-pointer"
                        @click="emit('duplicate')"
                    >
                        <CopySvg />
                        <span
                            class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block custom-transition"
                        >
                            <span
                                class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                            ></span>
                            Duplicate
                        </span>
                    </button>
                    <button
                        class="relative group text-base-50 hover:text-alert-red cursor-pointer"
                        @click="emit('delete')"
                    >
                        <DeleteSvg />
                        <span
                            class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block custom-transition"
                        >
                            <span
                                class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                            ></span>
                            Delete
                        </span>
                    </button>
                </div>
            </div>
        </div>
        <template v-if="togglePlanDetails">
            <div class="p-6 bg-base-10 rounded-lg">
                <div class="space-y-5">
                    <div
                        class="flex flex-col md:items-center md:flex-row gap-8"
                    >
                        <div
                            class="max-w-[280px] w-full flex items-center gap-1.5"
                        >
                            <label
                                class="text-sm font-semibold text-base-100"
                                for="travel-plan-short-description"
                            >
                                Short Description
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
                                v-model="
                                    props.travelInsurancePlan.shortDescription
                                "
                                id="travel-plan-short-description"
                                class="w-full"
                                placeholder="Short Description"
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
                            <label class="text-sm font-semibold text-base-100">
                                Pricing Type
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
                        <div class="flex-1 max-w-[512px] bg-white text-sm">
                            <v-select
                                v-model="props.travelInsurancePlan.pricingType"
                                :options="props.pricingOptions"
                                class="w-full"
                                placeholder="Pricing Type"
                                :clearable="false"
                                :searchable="false"
                                :reduce="(option) => option.value"
                                label="label"
                            />
                        </div>
                    </div>
                    <div
                        class="flex flex-col md:items-center md:flex-row gap-8"
                    >
                        <div
                            class="max-w-[280px] w-full flex items-center gap-1.5"
                        >
                            <label class="text-sm font-semibold text-base-100">
                                Price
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
                        <div class="flex-1 flex items-center gap-4">
                            <div
                                v-if="props.travelInsurancePlan.pricingType === 'fixed'"
                                class="flex items-center bg-white w-full gap-1.5 px-1 rounded border border-base-30 max-w-[184px]"
                            >
                                <span
                                    class="flex items-center text-base-100 whitespace-nowrap py-0.5 px-3 min-h-[36px] rounded-sm bg-base-20 text-[13px] font-medium"
                                >
                                    {{ props.currency }}
                                </span>
                                <Input
                                    class="w-full border-transparent h-[42px] remove-spin-button"
                                    type="number"
                                    v-model="
                                        props.travelInsurancePlan.fixedPrice
                                    "
                                />
                            </div>
                            <div
                                v-if="props.travelInsurancePlan.pricingType === 'percentage'"
                                class="flex items-center bg-white w-full gap-1.5 px-1 rounded border border-base-30 max-w-[184px]"
                            >
                                <Input
                                    class="w-full border-transparent h-[42px] remove-spin-button"
                                    type="number"
                                    min="0"
                                    max="100"
                                    v-model="
                                        props.travelInsurancePlan.percentage
                                    "
                                />
                                <span
                                    class="flex items-center text-base-100 whitespace-nowrap py-0.5 px-3 min-h-[36px] rounded-sm bg-base-20 text-[13px] font-medium"
                                >
                                    %
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="flex flex-col md:items-start md:flex-row gap-8">
                        <div
                            class="max-w-[280px] w-full flex items-center gap-1.5"
                        >
                            <label class="text-sm font-semibold text-base-100">
                                Coverage Details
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
                            class="flex-1 rounded bg-white border border-base-30 pl-10 pr-6 py-3 insurance-description"
                        >
                            <Editor
                                v-if="isLoaded"
                                :note="props.travelInsurancePlan.coverageDetails"
                                :tools="props.editorTools"
                                @save-note="saveCoverageDetails"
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
                                for="travel-plan-label"
                            >
                                Label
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
                                v-model="props.travelInsurancePlan.label"
                                id="travel-plan-label"
                                class="w-full"
                                placeholder="Label"
                                type="string"
                            />
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </div>
</template>
<style scoped>
.remove-spin-button::-webkit-outer-spin-button,
.remove-spin-button::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

.remove-spin-button[type="number"] {
    -moz-appearance: textfield;
}
</style>