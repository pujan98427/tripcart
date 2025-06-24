<script setup lang="ts">
import Accordion from "@/components/Accordion.vue";
import Button from "@/components/Button.vue";
import Input from "@/components/Input.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import ToolTip from "@/components/ToolTip.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import UploadSvg from "@/svgs/UploadSvg.vue";
import draggable from "vuedraggable";
import { ref, onMounted, onUnmounted, watch } from "vue";
import Editor from "@/components/Editor.vue";
import { usePackageStore } from "@/store/usePackageStore.js";
import { useTripStore } from "@/store/useTripStore.js";
import { storeToRefs } from "pinia";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import {
    fetchMultiPackages,
} from "@/services/trip";
import { createToaster } from "@/toast";
import SelectFile from "@/pages/Gallery/SelectFile.vue";
import { Image } from "@/services/gallery/types.ts";
import DragSvg from "@/svgs/DragSvg.vue";
import List from "@editorjs/list";
import {getSelectedTools} from "@/editorjs/editorTools.ts";
import DeleteModal from "@/components/DeleteModal.vue";
import ValidationError from "@/components/ValidationError.vue";
import TheDerivedGroupDiscountMultiPackage from "@/pages/Trips/components/TheDerivedGroupDiscountMultiPackage.vue";
import { debounce } from "lodash";

// Add interfaces for type safety
interface PackageGeneral {
    slug: string;
    name: string;
    label: string;
    is_default: boolean;
}

interface PriceCategory {
    name: string;
    key: string;
    selling_price: number;
    crossed_price: number;
    min_pax: number;
    max_pax: number;
    is_selling_price_changed: boolean;
    group_discounts: Array<GroupDiscount>;
}

interface GroupDiscount {
    min_person: number;
    max_person: number;
    price: number;
}

interface PackageDetails {
    gallery: Array<Image>;
    highlights: string;
    description: string;
    confirm_while_delete: boolean;
}

interface TourPackage {
    general: PackageGeneral;
    priceCategories: Array<PriceCategory>;
    details: PackageDetails;
}

interface Props {
  priceError?: {
    [key: string]: string[];
  };
}

const props = withDefaults(defineProps<Props>(), {
  priceError: () => ({})
});

const toast = createToaster();
const selectedEditorTools = getSelectedTools(["header", "nestedList", "Marker", "table", "quote"]);
const packageStore = usePackageStore();
const useTrip = useTripStore();
const { generalTrip } = storeToRefs(useTrip);
const tourPackages = ref<Array<TourPackage>>([]);
const currentPackageCategories = ref<Array<{label: string, key: string}>>([]);
const navigation = ref([
    { label: "General", key: "general" },
    { label: "Details", key: "details" },
]);

// Add new ref for active accordion
const activeAccordionIndex = ref<number | null>(null);

// Add function to fetch packages
async function fetchPackages() {
    try {
        const response = await fetchMultiPackages(generalTrip.value.slug);
        if (response.data.data) {
            tourPackages.value = response.data.data;
        }
    } catch (error) {
        console.error('Error fetching packages:', error);
        toast.error('Failed to fetch packages');
    }
}

function handleDefaultPackageChange() {
    const defaultCount = tourPackages.value.filter(p => p.general.is_default).length;
    if (defaultCount > 0) {
        tourPackages.value.forEach((p) => {
             p.general.is_default = false;
        });
    }
}
const reOrderNavigation = (priceCategorySlug) =>{
    if (priceCategorySlug){
        // Reorder navigation to show the selected category first
        const reorderedCategories = useTrip.priceCategories
            .map((category) => ({
                label: category.name,
                key: category.slug,
            }))
            .filter((category) => category.key !== priceCategorySlug);

        navigation.value = [
            { label: "General", key: "general" },
            ...[{ label: useTrip.priceCategories.find((category) => category.slug === priceCategorySlug)?.name, key: priceCategorySlug }],
            ...reorderedCategories,
            { label: "Details", key: "details" },
        ];
    }
}


// Add watch for reordering navigation
watch(
    () => useTrip.primaryPriceCategorySlug,
    (newValue, oldValue) => {
        reOrderNavigation(newValue);
    },
    { immediate: true }
);

// Watch for min_pax changes and sync with first discount
watch(
    () => tourPackages.value,
    (newTourPackages) => {
        if (newTourPackages && newTourPackages.length > 0) {
            newTourPackages.forEach((tourPackage, packageIndex) => {
                tourPackage.priceCategories.forEach((priceCategory, categoryIndex) => {
                    // Watch for min_pax changes in each price category
                    watch(
                        () => priceCategory.min_pax,
                        (newMinPax) => {
                            if (priceCategory.is_group_discount_enabled) {
                                syncFirstDiscountWithMinPax(packageIndex, categoryIndex);
                            }
                        },
                        { deep: true }
                    );
                });
            });
        }
    },
    { deep: true, immediate: true }
);

onMounted(async () => {
    await fetchPackages();
    //     mutate navigation(adult and child categories) with priceCategories
    // navigation.value = [
    //     { label: "General", key: "general" },
    //     ...useTrip.priceCategories.map((category) => ({
    //         label: category.name,
    //         key: category.slug,
    //     })),
    //     { label: "Details", key: "details" },
    // ];
    reOrderNavigation(useTrip.primaryPriceCategorySlug);
    if (tourPackages.value.length == 0) {
        tourPackages.value = [
            {
                general: {
                    slug: "",
                    name: "Default",
                    label: "",
                    is_default: true,
                },
                priceCategories: [...useTrip.priceCategories.map((category) => ({
                    name: category.name,
                    key: category.slug,
                    selling_price: null,
                    crossed_price: null,
                    min_pax: useTrip.primaryPriceCategorySlug === category.slug ? 1 : null,
                    max_pax: null,
                    is_group_discount_enabled:false,
                    group_discounts: [],
                }))],
                details: {
                    gallery: [],
                    highlights: "",
                    description: "",
                    confirm_while_delete: false,
                },
            },
        ];
    }

    // Initialize currentPackageCategories for each package
    currentPackageCategories.value = tourPackages.value.map(() => ({
        label: "General",
        key: "general"
    }));
});

onUnmounted(() => {
    // Keep any cleanup code that's not related to saving
});

function addNewPackage() {
    tourPackages.value.push({
        general: {
            slug: "",
            name: `Package ${tourPackages.value.length + 1}`,
            label: "",
            is_default: false,
        },
        priceCategories: [...useTrip.priceCategories.map((category) => ({
            name: category.name,
            key: category.slug,
            selling_price: null,
            crossed_price: null,
            min_pax: null,
            max_pax: null,
            is_group_discount_enabled: false,
            group_discounts: [],
        }))],
        details: {
            gallery: [],
            highlights: "",
            description: "",
            confirm_while_delete: false,
        },
    });

    // Add new category selection for the new package
    currentPackageCategories.value.push({
        label: "General",
        key: "general"
    });

    // Set the new package as active
    activeAccordionIndex.value = tourPackages.value.length - 1;
}

// Add ref for delete modal
const showDeleteModal = ref(false);
const packageToDelete = ref(null);

// Update removeTourPackage function
function removeTourPackage(index) {
    // Don't allow deleting if it's the last package
    if (tourPackages.value.length <= 1) {
        toast.error('Cannot delete the last package');
        return;
    }

    // Don't allow deleting if it's the default package
    if (tourPackages.value[index].general.is_default) {
        toast.error('Cannot delete the default package');
        return;
    }

    if (tourPackages.value[index].details.confirm_while_delete) {
        packageToDelete.value = index;
        showDeleteModal.value = true;
    } else {
        tourPackages.value.splice(index, 1);
        currentPackageCategories.value.splice(index, 1);
        // handleDefaultPackageChange();
    }
}

// Add function to handle confirmed deletion
function handleConfirmDelete() {
    if (packageToDelete.value !== null) {
        // Double check the validations here too
        if (tourPackages.value.length <= 1) {
            toast.error('Cannot delete the last package');
            showDeleteModal.value = false;
            packageToDelete.value = null;
            return;
        }

        if (tourPackages.value[packageToDelete.value].general.is_default) {
            toast.error('Cannot delete the default package');
            showDeleteModal.value = false;
            packageToDelete.value = null;
            return;
        }

        tourPackages.value.splice(packageToDelete.value, 1);
        currentPackageCategories.value.splice(packageToDelete.value, 1);
        // handleDefaultPackageChange();
        showDeleteModal.value = false;
        packageToDelete.value = null;
    }
}

// Add function to handle cancel deletion
function handleCancelDelete() {
    showDeleteModal.value = false;
    packageToDelete.value = null;
}
const debouncedUpdateDiscounts = debounce((packageIndex, categoryIndex, discountIndex) => {
    updateDiscounts(packageIndex, categoryIndex, discountIndex);
}, 600); // 600ms delay
function updateDiscounts(packageIndex: number, categoryIndex: number, discountIndex: number): void {
    const priceCategory = tourPackages.value[packageIndex].priceCategories[categoryIndex];
    const currentMinValue = Number(priceCategory.group_discounts[discountIndex].min_person);
    const currentMaxValue = Number(priceCategory.group_discounts[discountIndex].max_person);
    if (currentMaxValue === 0) {
        return;
    }
    let priceMaxPax = Number(priceCategory.max_pax);
    priceMaxPax = Number.isNaN(priceMaxPax) ? 0 : priceMaxPax;

    // Add dynamic min/max constraints for max input
    const maxInput = document.querySelector(`input[data-discount-max="${packageIndex}-${categoryIndex}-${discountIndex}"]`) as HTMLInputElement;
    if (maxInput) {
        // Set min constraint - allow max to be equal to min
        if (discountIndex === 0) {
            maxInput.min = String(priceCategory.min_pax ?? 1); // First discount min is min_pax, so max can be min_pax
        } else {
            maxInput.min = String(currentMinValue);
        }

        // Set max constraint only if there's a limit
        if (priceMaxPax !== 0) {
            maxInput.max = String(priceMaxPax);
        } else if (discountIndex < priceCategory.group_discounts.length - 1) {
            const nextMin = Number(priceCategory.group_discounts[discountIndex + 1].min_person);
            maxInput.max = String(nextMin);
        } else {
            maxInput.removeAttribute('max'); // Remove max constraint if no limit
        }
    }

    // Auto-set min field when max is added
    if (currentMaxValue && !currentMinValue) {
        priceCategory.group_discounts[discountIndex].min_person = discountIndex === 0 ? (priceCategory.min_pax ?? 1) :
            (discountIndex > 0 ? Number(priceCategory.group_discounts[discountIndex - 1].max_person) + 1 : priceCategory.min_pax ?? 1);
    }

    if (priceMaxPax !== 0) {
        if (priceMaxPax <= currentMaxValue) {
            priceCategory.group_discounts[discountIndex].max_person = priceMaxPax;
            priceCategory.group_discounts.length = Number(discountIndex) + 1;
            return;
        }
    }

    if (discountIndex === 0) {
        priceCategory.group_discounts[discountIndex].min_person = priceCategory.min_pax ?? 1;
        if (priceCategory.group_discounts.length === 1) {
            priceCategory.group_discounts.push({
                min_person: currentMaxValue + 1,
                max_person: priceCategory.max_pax ?? null,
                price: priceCategory.selling_price,
            });
        } else {
            // If max equals next min, decrease next min
            if (currentMaxValue === Number(priceCategory.group_discounts[discountIndex + 1].min_person)) {
                priceCategory.group_discounts[discountIndex + 1].min_person = currentMaxValue + 1;
            } else {
                priceCategory.group_discounts[discountIndex + 1].min_person = currentMaxValue + 1;
            }
        }
        if (priceCategory.group_discounts.length > 1 && (priceCategory.group_discounts[discountIndex].max_person == null || priceCategory.group_discounts[discountIndex].max_person == '')) {
            priceCategory.group_discounts[discountIndex].max_person = priceCategory.group_discounts[discountIndex].min_person;
        }
        return;
    }

    if (currentMaxValue >= currentMinValue) {
        if (priceCategory.group_discounts.length - 1 === discountIndex) {
            priceCategory.group_discounts.push({
                min_person: currentMaxValue + 1,
                max_person: priceCategory.max_pax ?? null,
                price: priceCategory.selling_price,
            });
        } else {
            // If max equals next min, decrease next min
            if (currentMaxValue === Number(priceCategory.group_discounts[discountIndex + 1].min_person)) {
                priceCategory.group_discounts[discountIndex + 1].min_person = currentMaxValue + 1;
            } else {
                priceCategory.group_discounts[discountIndex + 1].min_person = currentMaxValue + 1;
            }
        }
    }
    validateGroupDiscount(packageIndex, categoryIndex, discountIndex);
}

function validateGroupDiscount(packageIndex: number, categoryIndex: number, discountIndex: number): void {
    const priceCategory = tourPackages.value[packageIndex].priceCategories[categoryIndex];
    const discountElement = priceCategory.group_discounts[discountIndex];
    const sellingPrice = parseFloat(priceCategory.selling_price) || 0;

    if (
        (!discountElement.max_person || discountElement.max_person <= 0) &&
        (!discountElement.price || discountElement.price <= 0)
    ) {
        removeGroupDiscount(packageIndex, categoryIndex, discountIndex);
        return;
    }

    if (parseFloat(discountElement.price) > sellingPrice) {
        discountElement.price = sellingPrice;
    }

    if (discountElement.max_person && discountElement.max_person <= discountElement.min_person) {
        discountElement.max_person = discountElement.min_person;
    }

    if (discountElement.max_person == '' || discountElement.max_person == null) {
        //check if there is a next discount
        if (Number(discountIndex) < priceCategory.group_discounts.length - 1) {
            discountElement.max_person = priceCategory.group_discounts[Number(discountIndex) + 1].min_person - 1;
            if (discountElement.max_person < discountElement.min_person) {
                discountElement.max_person = discountElement.min_person + 1;
            }
        }
    }
}

function populateDiscountField(packageIndex: number, categoryIndex: number): void {
    const priceCategory = tourPackages.value[packageIndex].priceCategories[categoryIndex];
    if (priceCategory.group_discounts.length == 0) {
        priceCategory.group_discounts.push({
            min_person: priceCategory.min_pax?? 1,
            max_person: priceCategory.max_pax,
            price: priceCategory.selling_price,
        });
    }
}

// Sync first discount min_person value with min_pax
function syncFirstDiscountWithMinPax(packageIndex: number, categoryIndex: number): void {
    const priceCategory = tourPackages.value[packageIndex].priceCategories[categoryIndex];
    if (priceCategory.group_discounts.length > 0) {
        // Update the first discount's min_person value to match min_pax
        priceCategory.group_discounts[0].min_person = priceCategory.min_pax ?? 1;
        
    
    }
}

function removeGroupDiscount(packageIndex: number, categoryIndex: number, discountIndex: number): void {
    const priceCategory = tourPackages.value[packageIndex].priceCategories[categoryIndex];

    priceCategory.group_discounts.splice(discountIndex, 1);

    if (priceCategory.group_discounts.length === 0) {
        priceCategory.is_group_discount_enabled = false;
        return;
    }

    priceCategory.group_discounts.forEach((discount, index) => {
        if (index === 0) {
            discount.min_person = priceCategory.min_pax ?? 1;
        } else {
            discount.min_person = parseInt(priceCategory.group_discounts[index - 1].max_person) + 1;
        }

        if (index === priceCategory.group_discounts.length - 1) {
            discount.max_person = priceCategory.max_pax ?? null;
        }
    });
}

// Update the updateSelectedImages function to handle multiple images
const updateSelectedImages = (images: Image | Image[], packageIndex: number) => {
    if (Array.isArray(images)) {
        // If multiple images were selected, add them all
        tourPackages.value[packageIndex].details.gallery.push(...images);
    } else {
        // If single image was selected, add it
        tourPackages.value[packageIndex].details.gallery.push(images);
    }
};

// Add function to remove image from gallery
const removeGalleryImage = (packageIndex: number, imageIndex: number) => {
    tourPackages.value[packageIndex].details.gallery.splice(imageIndex, 1);
};

const tripMultiplePackageGallery = ref<SelectFile | null>(null);
const currentGalleryPackageIndex = ref(0);
const toggleImageModalGeneral = (packageIndex): void => {
    currentGalleryPackageIndex.value = packageIndex;
    tripMultiplePackageGallery.value.openDialog();
};

// Add drag ref
const drag = ref(false);

// Add defineExpose at the end of the script section
defineExpose({
    tourPackages,
    fetchPackages
});
</script>

<template>
    <div class="mt-6">
        <div class="space-y-5">
            <div v-for="(tourPackage, packageIndex) in tourPackages" :key="packageIndex" class="flex items-start gap-4">
                <div class="border border-base-20 rounded-2xl p-1 flex-1">
                    <Accordion
                        :class="'py-4 rounded-2xl bg-base-20 px-6'"
                        :is-active="activeAccordionIndex === packageIndex"
                    >
                        <template #AccodionTitle>
                            <h4 class="text-xl">{{ tourPackage.general.name}}</h4>
                        </template>
                        <div class="px-6 pt-4 pb-6">
                            <div class="border-b border-base-20">
                                <nav
                                    aria-label="Tabs"
                                    class="-mb-px flex space-x-5"
                                >
                                    <button
                                        v-for="(item, index) in navigation"
                                        :key="`tab-${index}`"
                                        :class="[
                                        currentPackageCategories[packageIndex].key == item.key
                                            ? 'border-primary-100 text-primary-100'
                                            : ' border-transparent hover:border-primary-100 hover:text-primary-100 text-base-80',
                                        'inline-flex items-center border-b  px-1 pb-3 text-sm font-semibold',
                                    ]"
                                        @click.prevent="
                                        currentPackageCategories[packageIndex] = item
                                    "
                                    >
                                        {{ item.label }}
                                    </button>
                                </nav>
                            </div>

                            <!-- general -->
                            <div
                                v-if="currentPackageCategories[packageIndex].key == 'general'"
                                class="space-y-5 mt-5"
                            >
                                <div
                                    class="flex md:items-center flex-col tablet-md:flex-row gap:4 md:gap-8"
                                >
                                    <div
                                        class="basis-[280px] inline-flex items-center gap-1.5"
                                    >
                                        <label
                                            class="text-sm font-medium text-base-100"
                                            for="package_type"
                                        >Package Name
                                        </label>
                                        <span
                                            class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                        >
                                        <HelpToolSvg />
                                        <ToolTip
                                            class="!z-[99999]"
                                            :center-mode="true"
                                            :bottom-mode="true"
                                        >The title shown on the tour listing to differentiate packages.</ToolTip
                                        >
                                    </span>
                                    </div>
                                    <div class="flex-1">
                                        <Input
                                            v-model="tourPackage.general.name"
                                            type="text"
                                            placeholder="Budget Explorer"
                                            class="w-full"
                                        />
                                        <ValidationError
                                            :errors="props.priceError[`packages.${packageIndex}.general.name`]"
                                        />
                                    </div>
                                </div>
                                <div
                                    class="flex md:items-center flex-col tablet-md:flex-row gap:4 md:gap-8"
                                >
                                    <div
                                        class="basis-[280px] inline-flex items-center gap-1.5"
                                    >
                                        <label
                                            class="text-sm font-medium text-base-100"
                                            for="package_type"
                                        >Label
                                        </label>
                                        <span
                                            class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                        >
                                        <HelpToolSvg />
                                        <ToolTip
                                            class="!z-[99999]"
                                            :center-mode="true"
                                            :bottom-mode="true"
                                        >A short tag above the package name to highlight recommendations or special features. For example, Most Popular, Recommended, etc.</ToolTip
                                        >
                                    </span>
                                    </div>
                                    <div class="flex-1">
                                        <Input
                                            v-model="tourPackage.general.label"
                                            type="text"
                                            placeholder="Recommended"
                                            class="w-full"
                                        />
                                    </div>
                                </div>
                                <div
                                    class="flex md:items-center flex-col tablet-md:flex-row gap:4 md:gap-8"
                                >
                                    <div
                                        class="basis-[280px] inline-flex items-center gap-1.5"
                                    >
                                        <label
                                            class="text-sm font-medium text-base-100"
                                            for="package_type"
                                        >Make this Default
                                        </label>
                                        <span
                                            class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                        >
                                        <HelpToolSvg />
                                        <ToolTip
                                            class="!z-[99999]"
                                            :center-mode="true"
                                            :bottom-mode="true"
                                        >Set this package as the default option when users browse.</ToolTip
                                        >
                                    </span>
                                    </div>
                                    <div class="flex-1">
                                    <span class="inline-flex items-center">
                                        <input
                                            :id="`make-this-default${packageIndex}`"
                                            v-model="tourPackage.general.is_default"
                                            class="hidden simple-checkbox"
                                            type="checkbox"
                                            :disabled="tourPackage.general.is_default"
                                            @click="handleDefaultPackageChange"
                                        />
                                        <label
                                            :for="`make-this-default${packageIndex}`"
                                            class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                        ></label>
                                    </span>
                                    </div>
                                </div>
                            </div>

                            <!-- categories -->
                            <template
                                    v-for="(priceCategory, categoryIndex) in tourPackage.priceCategories"
                                    :key="categoryIndex"
                            >
                                <div
                                    v-if="currentPackageCategories[packageIndex].key == priceCategory.key"
                                    class="space-y-5 mt-5"
                                >
                                    <div
                                        class="flex md:items-center flex-col tablet-md:flex-row gap:4 md:gap-8"
                                    >
                                        <div
                                            class="basis-[280px] inline-flex items-center gap-1.5"
                                        >
                                            <label
                                                class="text-sm font-medium text-base-100"
                                                for="package_type"
                                            >Selling Price
                                            </label>
                                            <span
                                                class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                            >
                                        <HelpToolSvg />
                                        <ToolTip
                                            class="!z-[99999]"
                                            :center-mode="true"
                                            :bottom-mode="true"
                                        >The actual booking cost, shown next to the Crossed Price to highlight discounts.</ToolTip
                                        >
                                    </span>
                                        </div>
                                        <div class="flex-1">
                                            <div
                                                class="flex items-center gap-1.5 max-w-[320px] pl-1 rounded border border-base-30"
                                            >
                                        <span
                                            class="flex items-center text-base-100 whitespace-nowrap py-0.5 px-3 min-h-[36px] rounded-sm bg-base-20 text-[13px] font-medium"
                                        >{{ packageStore.currency}}</span
                                        >
                                                <Input
                                                    v-model="priceCategory.selling_price"
                                                    class="w-full border-transparent"
                                                    type="text"
                                                    placeholder="250"
                                                />
                                            </div>
                                            <ValidationError
                                                :errors="props.priceError[`packages.${packageIndex}.priceCategories.${categoryIndex}.selling_price`]"
                                            />
                                        </div>
                                    </div>
                                    <div
                                        class="flex md:items-center flex-col tablet-md:flex-row gap:4 md:gap-8"
                                    >
                                        <div
                                            class="basis-[280px] inline-flex items-center gap-1.5"
                                        >
                                            <label
                                                class="text-sm font-medium text-base-100"
                                                for="package_type"
                                            >Crossed Price
                                            </label>
                                            <span
                                                class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                            >
                                        <HelpToolSvg />
                                        <ToolTip
                                            class="!z-[99999]"
                                            :center-mode="true"
                                            :bottom-mode="true"
                                        >The original, higher price that appears crossed out to indicate a discount.</ToolTip
                                        >
                                    </span>
                                        </div>
                                        <div class="flex-1">
                                            <div
                                                class="flex items-center gap-1.5 max-w-[320px] pl-1 rounded border border-base-30"
                                            >
                                        <span
                                            class="flex items-center text-base-100 whitespace-nowrap py-0.5 px-3 min-h-[36px] rounded-sm bg-base-20 text-[13px] font-medium"
                                        >{{ packageStore.currency}}</span
                                        >
                                                <Input
                                                    v-model="priceCategory.crossed_price"
                                                    class="w-full border-transparent"
                                                    type="text"
                                                    placeholder="320"
                                                />
                                            </div>
                                            <ValidationError
                                                :errors="props.priceError[`packages.${packageIndex}.priceCategories.${categoryIndex}.crossed_price`]"
                                            />
                                        </div>
                                    </div>
                                    <div
                                        class="flex md:items-center flex-col tablet-md:flex-row gap:4 md:gap-8"
                                    >
                                        <div
                                            class="basis-[280px] inline-flex items-center gap-1.5"
                                        >
                                            <label
                                                class="text-sm font-medium text-base-100"
                                                for="package_type"
                                            >Number of Pax.
                                            </label>
                                            <span
                                                class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                            >
                                        <HelpToolSvg />
                                        <ToolTip
                                            class="!z-[99999]"
                                            :center-mode="true"
                                            :bottom-mode="true"
                                        >Set the minimum and maximum number of participants required to book this tour. If there's no minimum needed, just leave the fields blank or enter 0.</ToolTip
                                        >
                                    </span>
                                        </div>
                                        <div class="flex-1 flex items-center gap-4">
                                            <div class="">
                                                <label
                                                    class="text-sm block font-medium text-base-100"
                                                    for="package_type"
                                                >Min Pax.
                                                </label>
                                                <Input
                                                    v-model="priceCategory.min_pax"
                                                    type="number"
                                                    placeholder="0"
                                                    min="0"
                                                    class="max-w-[152px] mt-1.5"
                                                    @update:model-value="
                                                        priceCategory.is_group_discount_enabled && 
                                                        syncFirstDiscountWithMinPax(packageIndex, categoryIndex)
                                                    "
                                                />
                                                <ValidationError
                                                    :errors="props.priceError[`packages.${packageIndex}.priceCategories.${categoryIndex}.min_pax`]"
                                                />
                                            </div>
                                            <div class="">
                                                <label
                                                    class="text-sm block font-medium text-base-100"
                                                    for="package_type"
                                                >Max Pax.
                                                </label>
                                                <Input
                                                    v-model="priceCategory.max_pax"
                                                    type="number"
                                                    placeholder="∞"
                                                    class="max-w-[152px] mt-1.5"
                                                />
                                                <ValidationError
                                                    :errors="props.priceError[`packages.${packageIndex}.priceCategories.${categoryIndex}.max_pax`]"
                                                />
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Group Discount -->
                                    <div
                                        class="flex md:items-center flex-col tablet-md:flex-row gap:4 md:gap-8"
                                    >
                                        <div class="basis-[280px]">
                                            <label
                                                class="text-sm font-medium text-base-100"
                                                for="package_type"
                                            >Group Discount
                                            </label>
                                        </div>
                                        <div class="flex-1">
                                            <SwitchToggle
                                                v-model="priceCategory.is_group_discount_enabled"
                                                label="Group Discount"
                                                @update:model-value="populateDiscountField(packageIndex, categoryIndex)"
                                            />
                                        </div>
                                    </div>

                                    <div
                                        v-if="priceCategory.is_group_discount_enabled"
                                        class="bg-base-10 p-6 mt-6 rounded-lg border border-base-20"
                                    >
                                        <p class="text-sm text-base-70">
                                            Group discount for selling price - {{ priceCategory.selling_price }}
                                        </p>
                                        <div class="max-w-[688px] flex gap-5 mt-6">
                                            <div class="max-w-[344px]">
                                                <div
                                                    class="inline-flex items-center gap-1.5 mb-1.5"
                                                >
                                                    <label
                                                        for="email_address"
                                                        class="text-sm font-semibold text-base-100"
                                                    >
                                                        Number of Person
                                                    </label>
                                                    <span
                                                        class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                                    >
                                                        <HelpToolSvg />
                                                        <ToolTip
                                                            class="!z-[99999]"
                                                            :center-mode="true"
                                                            :bottom-mode="true"
                                                        >
                                                            Set the number of persons for group discount
                                                        </ToolTip>
                                                    </span>
                                                </div>
                                                <div class="space-y-4">
                                                    <div
                                                        v-for="(discount, discountIndex) in priceCategory.group_discounts"
                                                        :key="discountIndex"
                                                        class="flex items-center"
                                                    >
                                                        <Input
                                                            v-model="discount.min_person"
                                                            type="number"
                                                            min="0"
                                                            readonly
                                                            tabindex="-1"
                                                            v-numericOnly
                                                        />
                                                        <span
                                                            class="text-black inline-block mx-3"
                                                        >
                                                            -
                                                        </span>
                                                        <Input
                                                            v-model="discount.max_person"
                                                            type="number"
                                                            min="0"
                                                            placeholder="∞"
                                                            :data-discount-max="`${packageIndex}-${categoryIndex}-${discountIndex}`"
                                                            @update:model-value="debouncedUpdateDiscounts(packageIndex, categoryIndex, discountIndex)"
                                                            v-numericOnly
                                                        />
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="">
                                                <div
                                                    class="inline-flex items-center gap-1.5 mb-1.5"
                                                >
                                                    <label
                                                        for="email_address"
                                                        class="text-sm font-semibold text-base-100"
                                                    >
                                                        Price/person
                                                    </label>
                                                    <span
                                                        class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                                    >
                                                        <HelpToolSvg />
                                                        <ToolTip
                                                            class="!z-[99999]"
                                                            :center-mode="true"
                                                            :bottom-mode="true"
                                                        >
                                                            Set the price per person for this group size
                                                        </ToolTip>
                                                    </span>
                                                </div>
                                                <div class="space-y-4">
                                                    <div class="flex items-center gap-2"   v-for="(discount, discountIndex) in priceCategory.group_discounts"
                                                    :key="discountIndex">
                                                        <div

                                                            class="flex-1 flex items-center bg-white gap-1.5 max-w-[320px] pl-1 rounded border border-base-30"
                                                        >
                                                            <span
                                                                class="flex items-center text-base-100 whitespace-nowrap py-0.5 px-3 min-h-[36px] rounded-sm bg-base-20 text-[13px] font-medium"
                                                            >
                                                                {{ packageStore.currency }}
                                                            </span>
                                                            <Input
                                                                v-model="discount.price"
                                                                class="w-full border-transparent h-[42px]"
                                                                type="number"
                                                                @update:model-value="validateGroupDiscount(packageIndex, categoryIndex, discountIndex)"
                                                                v-numericOnly
                                                            />

                                                        </div>
                                                        <button
                                                            class="text-base-50 hover:text-alert-red/90"
                                                            @click="removeGroupDiscount(packageIndex, categoryIndex, discountIndex)"
                                                        >
                                                            <DeleteSvg />
                                                        </button>
                                                        <ValidationError
                                                            :errors="props.priceError[`packages.${packageIndex}.priceCategories.${categoryIndex}.group_discounts.${discountIndex}.price`]"
                                                        />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <the-derived-group-discount-multi-package
                                        v-if="priceCategory.is_group_discount_enabled"
                                        :price-slug="priceCategory.key"
                                        :package-slug="tourPackage.general.slug"
                                    />


                                </div>
                            </template>

                            <!-- details -->
                            <div
                                v-if="currentPackageCategories[packageIndex].key == 'details'"
                                class="space-y-5 mt-5"
                            >
                                <div
                                    class="flex flex-col tablet-md:flex-row gap:4 md:gap-10"
                                >
                                    <div class="max-w-[320px] w-full">
                                        <div
                                            class="basis-[165px] inline-flex items-center gap-1.5"
                                        >
                                            <label
                                                class="text-sm font-semibold text-base-100"
                                                for="email_address"
                                            >
                                                Add Gallery</label
                                            >
                                        </div>
                                        <div class="mt-4">
                                            <div
                                                class="rounded-xl p-4 cursor-pointer text-center border border-base-30 w-full"
                                                @click="toggleImageModalGeneral(packageIndex)"
                                            >
                                                <span class="inline-block text-center text-primary-100">
                                                    <UploadSvg />
                                                </span>
                                                <p class="text-sm leading-[2] text-base-50">
                                                    <span class="font-semibold text-primary-100">Open Image Gallery</span>
                                                </p>
                                            </div>
                                        </div>

                                        <!-- Display selected images with draggable -->
                                        <div v-if="tourPackage.details.gallery && tourPackage.details.gallery.length > 0">
                                            <draggable
                                                v-model="tourPackage.details.gallery"
                                                item-key="id"
                                                handle=".handle"
                                                name="flip-list"
                                                class="grid grid-cols-2 tablet-md:grid-cols-3 mt-4 gap-4"
                                                :animation="200"
                                                tag="ul"
                                                @end="drag = false"
                                                @start="drag = true"
                                            >
                                                <template #item="{ element: image, index }">
                                                    <transition-group
                                                        tag="li"
                                                        class="mx-auto group w-full h-[70px] relative"
                                                        name="slide-up"
                                                        :animation="200"
                                                        :key="index"
                                                    >
                                                        <img
                                                            :alt="image.alt_text"
                                                            v-lazy="{ src: image.thumbnail }"
                                                            class="rounded-lg w-full h-full object-cover"
                                                        />
                                                        <button
                                                            class="bg-white absolute group-hover:opacity-100 opacity-0 top-2/4 left-2/4 -translate-x-2/4 -translate-y-2/4 w-8 h-8 rounded-full flex items-center justify-center text-base-50 hover:text-alert-red"
                                                            type="button"
                                                            @click="removeGalleryImage(packageIndex, index)"
                                                        >
                                                            <DeleteSvg />
                                                        </button>
                                                        <span
                                                            class="text-base-50 handle hover:text-primary-100 absolute left-0 top-2/4 shadow-2 -translate-x-2/4 -translate-y-2/4 bg-white rounded cursor-move"
                                                        >
                                                            <DragSvg />
                                                        </span>
                                                    </transition-group>
                                                </template>
                                            </draggable>
                                        </div>
                                    </div>
                                    <div class="flex-1">
                                        <div
                                            class="basis-[280px] inline-flex items-center gap-1.5"
                                        >
                                            <label
                                                class="text-sm font-medium text-base-100"
                                                for="package_type"
                                            >Package Highlights
                                            </label>
                                            <span
                                                class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                            >
                                            <HelpToolSvg />
                                            <ToolTip
                                                class="!z-[99999]"
                                                :center-mode="true"
                                                :bottom-mode="true"
                                            >Key features or selling points that make this package stand out.</ToolTip
                                            >
                                        </span>
                                        </div>
                                        <div
                                            class="mt-4 border-t border-base-20 pt-2 multipackage-editor highlight"
                                        >
                                            <Editor
                                                :note="tourPackage.details.highlights"
                                                @saveNote="(data) => (tourPackage.details.highlights = data)"
                                                default-block="unorderedList"
                                                :tools="{unorderedList: {class: List,inlineToolbar: true}, paragraph: false}"
                                            />
                                        </div>
                                    </div>
                                </div>
                                <div class="">
                                    <div
                                        class="basis-[280px] inline-flex items-center gap-1.5"
                                    >
                                        <label
                                            class="text-sm font-medium text-base-100"
                                            for="package_type"
                                        >Description
                                        </label>
                                        <span
                                            class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                        >
                                        <HelpToolSvg />
                                        <ToolTip
                                            class="!z-[99999]"
                                            :center-mode="true"
                                            :bottom-mode="true"
                                        >A detailed overview, including itinerary, inclusions, and essential travel information.</ToolTip
                                        >
                                    </span>
                                    </div>
                                    <div class="mt-4 border-t border-base-20 pt-2 multipackage-editor">
                                        <Editor
                                            :note="tourPackage.details.description"
                                            @saveNote="(data) => (tourPackage.details.description = data)"
                                            :tools="selectedEditorTools"
                                        />
                                    </div>
                                    <ValidationError
                                        :errors="props.priceError[`packages.${packageIndex}.details.description`]"
                                    />
                                </div>

                            </div>
                        </div>
                    </Accordion>
                </div>
                <button
                    class="text-base-50 hover:text-alert-red/90 mt-6"
                    @click="removeTourPackage(packageIndex)"
                >
                    <DeleteSvg />
                </button>
            </div>
            <Button
                classes="py-[11px] gap-2 inline-flex  px-6  text-sm mt-6"
                button-type="button"
                :outline="true"
                @click="addNewPackage"
            >
                <span class="inline-flex">
                    <AddSvg />
                </span>
                Add New Package
            </Button>
        </div>
        <div class="border-t border-base-20 my-6"></div>
        <select-file
            ref="tripMultiplePackageGallery"
            title="Gallery Image"
            :select-multiple="true"
            @file-selected="(images) => updateSelectedImages(images, currentGalleryPackageIndex)"
        />

        <!-- Add DeleteModal component -->
        <DeleteModal
            v-if="showDeleteModal"
            title="Delete Package"
            @cancel-delete="handleCancelDelete"
            @confirm-delete="handleConfirmDelete"
        />
    </div>
</template>

<style scoped>
.slide-up-enter-active,
.slide-up-leave-active {
    transition: all 0.3s ease;
}

.slide-up-enter-from,
.slide-up-leave-to {
    opacity: 0;
    transform: translateY(20px);
}

.shadow-2 {
    box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1), 0 1px 2px -1px rgb(0 0 0 / 0.1);
}

</style>
<style>
.multipackage-editor .codex-editor__redactor {
    padding-bottom: 30px !important;

}

.multipackage-editor .editorx_body {
    min-height: 200px;
}
.highlight .ce-toolbar__actions.ce-toolbar__actions--opened {
    right: 96%;
}
</style>
