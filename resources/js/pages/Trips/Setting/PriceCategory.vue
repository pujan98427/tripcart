<script setup lang="ts">
import Button from "@/components/Button.vue";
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
import axios, { AxiosError, AxiosResponse } from "axios";
import { onMounted, ref } from "vue";
import TableLoader from "@/components/TableLoader.vue";

const toast = createToaster();
const isLoading = ref(true);

interface CategoryInterface {
    name: string;
    slug: string;
    isDefault: boolean;
    status: boolean;
    canDelete: boolean;
}

const categories = ref<Array<CategoryInterface>>([]);

/**
 * Sorting
 */

const sorting = ref<"asc" | "desc">("asc");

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
function fetchPriceCategories(): void {
    axios
        .get("/api/v1/travel/price-categories")
        .then((response: AxiosResponse) => {
            sortCategories(response.data.data);
            isLoading.value = false;
        })
        .catch((error: AxiosResponse) => {
            toast.warning("Unable to fetch price categories");
        });
}

onMounted(fetchPriceCategories);

interface NewCategoryInterface {
    name: string | false;
}

const newCategory = ref<NewCategoryInterface>({
    name: false,
});

interface CategoryErrorInterface {
    name: string[];
}

const categoryError = ref<CategoryErrorInterface>({
    name: [],
});

function addNewCategory(): void {
    newCategory.value.name = "Adult";
    setTimeout(() => {
        const tripInfoTitle = document.querySelectorAll(".tripCategoryTitle");
        if (tripInfoTitle.length > 0) {
            const lastElement = tripInfoTitle[tripInfoTitle.length - 1];
            lastElement.classList.add("lastElementStyle");
            lastElement.focus();
        }
    }, 100);
}

function removeNewCategory(): void {
    newCategory.value.name = false;
}

function saveNewCategory(): void {
    axios
        .post("/api/v1/travel/price-categories", newCategory.value)
        .then((response: AxiosResponse) => {
            toast.success(response.data.message);
            newCategory.value.name = false;
            categoryError.value.name = [];
            fetchPriceCategories();
        })
        .catch((error: AxiosError) => {
            toast.error("Unable to create price category");
            if (error.response.status === 422) {
                categoryError.value = error.response.data.errors;
            }
        });
}

function updateCategory(slug: string, condition: string = "status"): void {
    axios
        .put(`/api/v1/travel/price-categories/${slug}?change=${condition}`)
        .then((response: AxiosResponse) => {
            toast.success(response.data.message);
            fetchPriceCategories();
        })
        .catch((error: AxiosError) => {
            toast.error(error.response.data.message);
            if (["status", "default"].includes(condition)) {
                fetchPriceCategories();
            }
        });
}

function deleteCategory(slug: string): void {
    axios
        .delete(`/api/v1/travel/price-categories/${slug}`)
        .then((response: AxiosResponse) => {
            fetchPriceCategories();
            toast.success("Deleted successfully");
        })
        .catch((error: AxiosError) => {
            toast.error("Deleted successfully");
        });
}

function orderCategories(): void {
    sorting.value = sorting.value === "asc" ? "desc" : "asc";
    sortCategories(categories.value);
}
</script>

<template>
    <layout>
        <heading />
        <main>
            <aside-menu />
            <section class="pl-[298px]">
                <div class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto">
                    <h2 class="text-3xl text-base-90">Price Category</h2>
                    <subdued>
                        Organize and categorize your listings based on pricing
                        tiers.
                    </subdued>
                    <div class="border-t border-base-20 my-6"></div>

                    <div class="mt-8" v-if="isLoading">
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
                                        class="px-6 py-3 border-b border-base-20 text-left text-base-70 font-medium text-xs"
                                    >
                                        <span
                                            class="align-middle inline-flex items-center gap-1 cursor-pointer"
                                            @click="orderCategories"
                                            >Category
                                            <span
                                                class="inline-block transition-all"
                                                :class="
                                                    sorting === 'asc'
                                                        ? 'rotate-0'
                                                        : 'rotate-180'
                                                "
                                            >
                                                <ArrowDownSvg />
                                            </span>
                                        </span>
                                    </th>
                                    <th
                                        class="px-6 py-3 border-b border-base-20"
                                    ></th>
                                    <th
                                        class="px-6 py-3 border-b border-base-20 w-24 text-base-70 font-medium text-xs text-center"
                                    >
                                        Action
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="w-full">
                                <transition-group name="slide-up" appear>
                                    <tr
                                        class="border-b border-light last:border-b-0"
                                        v-for="category in categories"
                                        :key="category.slug"
                                    >
                                        <td
                                            class="px-6 py-4 font-medium text-sm text-base-100 text-left align-middle xl:w-[50%]"
                                        >
                                            <span class="flex items-center"
                                                >{{ category.name }} ―
                                                <!-- <filled-star
                                        @click="
                                            updateCategory(
                                                category.slug,
                                                'default',
                                            )
                                        "
                                        v-if="category.isDefault" /> -->
                                                <span class="ml-3">
                                                    <star-svg
                                                        :class="[
                                                            category.isDefault
                                                                ? 'text-primary-100'
                                                                : 'text-base-50',
                                                            category.status
                                                                ? 'cursor-pointer'
                                                                : 'pointer-events-none',
                                                        ]"
                                                        @click="
                                                            updateCategory(
                                                                category.slug,
                                                                'default',
                                                            )
                                                        "
                                                    />
                                                </span>
                                            </span>
                                        </td>
                                        <td>
                                            <span
                                                v-if="category.canDelete"
                                                :class="[
                                                    category.status
                                                        ? 'bg-[#12B76A1A] text-[#12B76A]'
                                                        : 'bg-[#F044381A] text-[#F04438]',
                                                    'py-0.5 px-2.5 rounded-2xl text-sm',
                                                ]"
                                                v-text="
                                                    category.status
                                                        ? 'Active'
                                                        : 'Inactive'
                                                "
                                            />
                                        </td>
                                        <td
                                            class="px-6 py-4 text-center w-16 text-alert-red hover:text-alert-red/90"
                                        >
                                            <delete-svg
                                                class="cursor-pointer inline-block"
                                                @click="
                                                    deleteCategory(
                                                        category.slug,
                                                    )
                                                "
                                                v-if="category.canDelete"
                                            />
                                            <switch-toggle
                                                :is-default="category.isDefault"
                                                @update:model-value="
                                                    updateCategory(
                                                        category.slug,
                                                    )
                                                "
                                                v-model="category.status"
                                                v-else
                                            />
                                        </td>
                                    </tr>
                                </transition-group>
                                <transition name="slide-up">
                                    <tr
                                        class="border-b border-light last:border-b-0"
                                        v-if="newCategory.name !== false"
                                    >
                                        <td class="px-6 py-4">
                                            <input
                                                v-model="newCategory.name"
                                                placeholder="Adult"
                                                class="w-full tripCategoryTitle openInput"
                                            />
                                            <ValidationError
                                                :errors="
                                                    categoryError.name ?? []
                                                "
                                            />
                                        </td>
                                        <td class="px-6 py-4"></td>
                                        <td
                                            class="px-6 py-4 flex items-center space-x-2"
                                        >
                                            <button-outline-primary
                                                @button-clicked="
                                                    saveNewCategory
                                                "
                                                classes="py-2 px-6"
                                            >
                                                Add
                                            </button-outline-primary>
                                            <button-outline-primary
                                                @button-clicked="
                                                    removeNewCategory
                                                "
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
                        @button-clicked="addNewCategory"
                    >
                        <span>
                            <AddSvg />
                        </span>
                        Add Price Category
                    </button-outline>
                    <div class="border-t border-base-20 my-6"></div>
                    <Button classes="py-[7px] px-6">Save</Button>
                </div>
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
