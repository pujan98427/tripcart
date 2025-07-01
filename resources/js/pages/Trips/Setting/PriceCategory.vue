<script setup lang="ts">
import ButtonOutline from "@/components/ButtonOutline.vue";
import ButtonOutlinePrimary from "@/components/ButtonOutlinePrimary.vue";
import Heading from "@/components/Header.vue";
import Input from "@/components/Input.vue";
import Subdued from "@/components/Subdued.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import ValidationError from "@/components/ValidationError.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import ArrowDownSvg from "@/svgs/ArrowDownSvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import StarSvg from "@/svgs/StarSvg.vue";
import { createToaster } from "@/toast";
import { onMounted, ref } from "vue";
import TableLoader from "@/components/TableLoader.vue";
import {
    deletePriceCategory,
    getPriceCategory,
    savePriceCategory,
    updatePriceCategory,
    batchUpdatePriceCategories,
} from "@/services/trip";
import { useTripStore } from "@/store/useTripStore";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import Button from "@/components/Button.vue";

const toast = createToaster();
const isLoading = ref(true);
const mode = ref({
    create: false,
});
const processing = ref({
    inputChange: false,
});

interface CategoryInterface {
    name: string;
    slug: string;
    age_group: string;
    description: string;
    isDefault: boolean;
    status: boolean;
    canDelete: boolean;
    accommodation: boolean;
}

const categories = ref<Array<CategoryInterface>>([]);
const useTrip = useTripStore();

/**
 * Sorting
 */

const sorting = ref<"asc" | "desc">("asc");
const ageGroups = ref({
    adult: "24-50 Age",
    child: "0–17 Age",
});
function sortCategories(__categories: Array<CategoryInterface>): void {
    categories.value = __categories.sort(
        (a: CategoryInterface, b: CategoryInterface) => {
            const aName = a.name.toLowerCase();
            const bName = b.name.toLowerCase();

            if (aName > bName) {
                return -1;
            }

            if (aName < bName) {
                return 1;
            }

            return 0;
        },
    );
    if (sorting.value === "asc") {
        categories.value.reverse();
    }
}

/**
 * Fetching
 */
async function fetchPriceCategories(): void {
    try {
        const response = await getPriceCategory();
        sortCategories(response.data.data);
        isLoading.value = false;
        useTrip.fetchCategories(true);
    } catch (error) {
        toast.warning("Unable to fetch price categories");
    }
}

onMounted(fetchPriceCategories);

interface NewCategoryInterface {
    name: string;
    age_group: string;
    description: string;
    accommodation: boolean;
}

const category = ref<NewCategoryInterface>({
    name: "Adult",
    age_group: "",
    description: "",
    accommodation: true,
});

interface CategoryErrorInterface {
    name: string[];
    age_group: string[];
    description: string[];
}
const categoryError = ref<CategoryErrorInterface>({
    name: [],
    age_group: [],
    description: [],
});

function addCategory(): void {
    mode.value.create = true;
    setTimeout(() => {
        const tripInfoTitle = document.querySelectorAll(".tripCategoryTitle");
        if (tripInfoTitle.length > 0) {
            const lastElement = tripInfoTitle[tripInfoTitle.length - 1];
            lastElement.classList.add("lastElementStyle");
            lastElement.focus();
        }
    }, 100);
}

function removeCategory(): void {
    mode.value.create = false;
    category.value = {
        name: "Adult",
        age_group: "",
        description: "",
        accommodation: true,
    };
}

async function saveCategory(): void {
    try {
        const response = await savePriceCategory(category.value);
        toast.success(response.data.message);
        mode.value.create = false;
        categoryError.value = {
            name: [],
            age_group: [],
            description: [],
        };
        fetchPriceCategories();
    } catch (error) {
        if (error.response.status === 422) {
            categoryError.value = error.response.data.errors;
        }
    }
}

async function changeCategory(category): void {
    if (!processing.value.inputChange) {
        processing.value.inputChange = true;
        setTimeout(() => {
            updateCategory(category);
            processing.value.inputChange = false;
        }, 3000);
    }
}
async function updateCategory(category, condition = "field"): void {
    try {
        const response = await updatePriceCategory(category, condition);
        toast.success(response.data.message);
    } catch (error) {
        toast.error(error.response.data.message);
    }finally {
        fetchPriceCategories();
    }
}

async function deleteCategory(slug: string): void {
    try {
        await deletePriceCategory(slug);
        fetchPriceCategories();
        toast.success("Deleted successfully");
    } catch (error) {
        toast.error(error.response?.data?.message ?? "Unable to delete");
    }
}

function orderCategories(): void {
    sorting.value = sorting.value === "asc" ? "desc" : "asc";
    sortCategories(categories.value);
}

const submitting = ref(false);

async function saveAllCategories() {
    submitting.value = true;
    try {
        // Prepare the payload with all editable fields
        const payload = {
            categories: categories.value.map(cat => ({
                slug: cat.slug,
                name: cat.name,
                age_group: cat.age_group,
                description: cat.description,
                accommodation: cat.accommodation,
            })),
        };
        await batchUpdatePriceCategories(payload);
        toast.success("Saved Successfully!");
        fetchPriceCategories();
    } catch (error) {
        toast.error("Failed to save all categories.");
    } finally {
        submitting.value = false;
    }
}
</script>

<template>
    <layout>
        <heading />

        <aside-menu />
        <main class="pl-[282px] bg-white min-h-full overflow-hidden">
            <section class="max-w-[1139px] p-8 pr-16 laptop-md:pr-20 bg-white mx-auto">
                <h2 class="text-3xl text-base-90">Price Category</h2>
                <subdued> Add pricing categories for tours. </subdued>
                <div
                    class="border-t border-base-30 my-6 mx-[calc(50%_-_50vw)] w-screen"
                ></div>

                <div class="-mt-10" v-if="isLoading">
                    <TableLoader />
                </div>

                <div
                    class="text-left mt-8 border border-base-20 rounded-lg small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden"
                    v-if="!isLoading"
                >
                    <table class="w-full rounded-lg">
                        <thead class="w-full">
                            <tr class="rounded-t-2xl bg-base-10">
                                <th
                                    class="px-6 py-3 border-b border-base-20 text-left text-base-70 font-medium text-[14px]"
                                >
                                    <span
                                        class="align-middle inline-flex items-center gap-1 cursor-pointer"
                                        @click="orderCategories"
                                        >Category
                                    </span>
                                </th>
                                <th
                                    class="px-6 py-3 border-b border-base-20 text-left text-base-70 font-medium text-[14px]"
                                >
                                    <span
                                        class="align-middle inline-flex items-center gap-1 cursor-pointer"
                                        >Age Group
                                    </span>
                                </th>
                                <th
                                    class="px-6 py-3 border-b border-base-20 text-left text-base-70 font-medium text-[14px]"
                                >
                                    <span
                                        class="align-middle inline-flex items-center gap-1 cursor-pointer"
                                        >Description(Tooltip Text)
                                    </span>
                                </th>

                                <th
                                    class="px-6 py-3 border-b border-base-20 w-24 text-base-70 font-medium text-[14px] text-center"
                                >
                                    Action
                                </th>
                                <th
                                    class="px-6 py-3 border-b border-base-20 w-24 text-base-70 font-medium text-[14px] text-center"
                                >
                                    Accommodation
                                </th>
                            </tr>
                        </thead>
                        <tbody class="w-full">
                            <transition-group name="slide-up" appear>
                                <tr
                                    class="border-b border-base-20 last:border-b-0"
                                    v-for="pCategory in categories"
                                    :key="pCategory.slug"
                                >
                                    <td
                                        class="px-6 w-[250px] py-4 font-medium text-sm text-base-100 text-left align-middle"
                                    >
                                        <span class="flex items-center"
                                            >{{ pCategory.name }} ―
                                            <span class="ml-3">
                                                <star-svg
                                                    :class="[
                                                        pCategory.isDefault
                                                            ? 'text-primary-100'
                                                            : 'text-base-50',
                                                        pCategory.status
                                                            ? 'cursor-pointer'
                                                            : 'pointer-events-none',
                                                    ]"
                                                    @click="
                                                        updateCategory(
                                                            pCategory,
                                                            'default',
                                                        )
                                                    "
                                                />
                                            </span>
                                            <span
                                                v-if="pCategory.canDelete"
                                                :class="[
                                                    pCategory.status
                                                        ? 'bg-[#12B76A1A] text-[#12B76A]'
                                                        : 'bg-[#F044381A] text-[#F04438]',
                                                    'py-0.5 px-2.5 rounded-2xl text-sm ml-3',
                                                ]"
                                                v-text="
                                                    pCategory.status
                                                        ? 'Active'
                                                        : 'Inactive'
                                                "
                                            />
                                        </span>
                                    </td>
                                    <td
                                        class="px-6 py-4 w-[232px] font-medium text-base-100 text-left align-middle"
                                    >
                                        <Input
                                            v-model="pCategory.age_group"
                                            :placeholder="
                                                ageGroups[
                                                    pCategory.name.toLocaleLowerCase()
                                                ]
                                            "
                                            class="min-w-[200px]"
                                        />
                                    </td>
                                    <td
                                        class="px-6 py-4 w-[350px] font-medium text-base-100 text-left align-middle"
                                    >
                                        <textarea
                                            v-model="pCategory.description"
                                            class="w-full border border-base-30 py-2.5 px-4 [field-sizing:content] rounded"
                                        ></textarea>
                                    </td>

                                    <td
                                        class="px-6 py-4 text-center w-16 text-alert-red hover:text-alert-red/90"
                                    >
                                        <delete-svg
                                            class="cursor-pointer inline-block"
                                            @click="
                                                deleteCategory(pCategory.slug)
                                            "
                                            v-if="pCategory.canDelete"
                                        />
                                        <switch-toggle
                                            :is-default="pCategory.isDefault"
                                            @update:model-value="
                                                updateCategory(
                                                    pCategory,
                                                    'status',
                                                )
                                            "
                                            v-model="pCategory.status"
                                            v-else
                                        />
                                    </td>
                                    <td
                                        class="px-6 py-4 text-center w-16 text-alert-red hover:text-alert-red/90"
                                    >
                                        <switch-toggle
                                            v-model="pCategory.accommodation"
                                        />
                                    </td>
                                </tr>
                            </transition-group>
                            <transition name="slide-up">
                                <tr
                                    class="border-b border-base-20 last:border-b-0"
                                    v-if="mode.create"
                                >
                                    <td class="px-6 py-4">
                                        <Input
                                            v-model="category.name"
                                            placeholder="Adult"
                                            class="w-full tripCategoryTitle openInput min-w-[200px]"
                                        />
                                        <ValidationError
                                            :errors="categoryError.name ?? []"
                                        />
                                    </td>
                                    <td
                                        class="px-6 py-4 w-[232px] font-medium text-base-100 text-left align-middle"
                                    >
                                        <Input
                                            v-model="category.age_group"
                                            :placeholder="
                                                ageGroups[
                                                    category.name.toLocaleLowerCase()
                                                ]
                                            "
                                            class="min-w-[200px]"
                                        />
                                    </td>
                                    <td
                                        class="px-6 py-4 w-[350px] font-medium text-base-100 text-left align-middle"
                                    >
                                        <textarea
                                            v-model="category.description"
                                            class="w-full border border-base-30 py-2.5 px-4 [field-sizing:content] rounded"
                                        ></textarea>
                                    </td>
                                    <td
                                        class="px-6 py-4 flex items-center space-x-2"
                                    >
                                        <button-outline-primary
                                            @button-clicked="saveCategory"
                                            classes="py-2 px-6"
                                        >
                                            Add
                                        </button-outline-primary>
                                        <button-outline-primary
                                            @button-clicked="removeCategory"
                                            classes="py-2 px-6"
                                            danger
                                        >
                                            Delete
                                        </button-outline-primary>
                                    </td>

                                </tr>
                            </transition>
                        </tbody>
                    </table>
                </div>

                <button-outline
                    classes="py-[11px] gap-2 inline-flex  px-6  mt-6 text-sm"
                    @button-clicked="addCategory"
                >
                    <span>
                        <AddSvg />
                    </span>
                    Add Price Category
                </button-outline>
                <div class="border-t border-base-20 mt-6 mb-8"></div>
                    <Button type="submit" :disabled="submitting" classes="py-[11px] px-6" @click="saveAllCategories">
                        <SpinnerSvg1
                            v-if="submitting"
                            class="inline-block mr-2 mb-1"
                        />Save
                    </Button>

            </section>
        </main>
    </layout>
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
.slide-up-leave-active {
    position: absolute;
}
.slide-up-leave-to {
    transform: translateX(-10px);
    opacity: 0;
}
.slide-up-move {
    transition: transform 0.5s ease-out;
}
</style>
