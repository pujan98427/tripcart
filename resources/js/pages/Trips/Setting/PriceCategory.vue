<script setup lang="ts">
import Layout from '@/layouts/Layout.vue';
import Heading from '@/components/Header.vue';
import AsideMenu from '@/layouts/aside/AsideMenu.vue';
import Subdued from '@/components/Subdued.vue';
import ButtonOutline from '@/components/ButtonOutline.vue';
import ButtonOutlinePrimary from '@/components/ButtonOutlinePrimary.vue';
import Button from '@/components/Button.vue';
import DeleteSvg from '@/svgs/DeleteSvg.vue';
import ArrowDownSvg from '@/svgs/ArrowDownSvg.vue';
import SwitchToggle from '@/components/SwitchToggle.vue';
import StarSvg from '@/svgs/StarSvg.vue';
import FilledStar from '@/components/FilledStar.vue';
import Input from '@/components/Input.vue';
import ValidationError from '@/components/ValidationError.vue';
import { onMounted, ref } from 'vue';
import axios, { AxiosError, AxiosResponse } from 'axios';
import { createToaster } from '@/toast';
import { data } from 'autoprefixer';

const toast = createToaster();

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

const sorting = ref<'asc' | 'desc'>('asc');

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
    if (sorting.value === 'asc') {
        categories.value.reverse();
    }
}

/**
 * Fetching
 */
function fetchPriceCategories(): void {
    axios
        .get('/api/v1/travel/price-categories')
        .then((response: AxiosResponse) => {
            sortCategories(response.data.data);
        })
        .catch((error: AxiosResponse) => {
            toast.warning('Unable to fetch price categories');
        });
}

onMounted(fetchPriceCategories);

interface NewCategoryInterface {
    name?: string;
}

const newCategory = ref<NewCategoryInterface>({});

interface CategoryErrorInterface {
    name: string[];
}

const categoryError = ref<CategoryErrorInterface>({
    name: [],
});

function addNewCategory(): void {
    newCategory.value.name = 'Adult';
}

function saveNewCategory(): void {
    axios
        .post('/api/v1/travel/price-categories', newCategory.value)
        .then((response: AxiosResponse) => {
            toast.success(response.data.message);
            newCategory.value.name = '';
            categoryError.value.name = [];
            fetchPriceCategories();
        })
        .catch((error: AxiosError) => {
            toast.error('Unable to create price category');
            if (error.response.status === 422) {
                categoryError.value = error.response.data.errors;
            }
        });
}

function updateCategory(slug: string, condition: string = 'status'): void {
    axios
        .put(`/api/v1/travel/price-categories/${slug}?change=${condition}`)
        .then((response: AxiosResponse) => {
            toast.success(response.data.message);
            fetchPriceCategories();
        })
        .catch((error: AxiosError) => {
            toast.error(error.response.data.message);
        });
}

function deleteCategory(slug: string): void {
    axios
        .delete(`/api/v1/travel/price-categories/${slug}`)
        .then((response: AxiosResponse) => {
            fetchPriceCategories();
            toast.success('Price category deleted successfully');
        })
        .catch((error: AxiosError) => {
            toast.error('Price category deleted successfully');
        });
}

function orderCategories(): void {
    sorting.value = sorting.value === 'asc' ? 'desc' : 'asc';
    sortCategories(categories.value);
}
</script>

<template>
    <layout>
        <heading />
        <main>
            <aside-menu />
            <section class="pl-[298px]">
                <div
                    class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto"
                >
                    <h2 class="text-2xl text-base-90">Price Category</h2>
                    <subdued>
                        Organize and categorize your listings based on pricing
                        tiers.
                    </subdued>
                    <div class="border-t border-base-20 my-6"></div>
                    <div
                        class="text-left mt-8 border border-base-20 rounded-lg small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden"
                    >
                        <table
                            class="w-full rounded-lg border-collapse table-fixed"
                        >
                            <thead class="w-full">
                                <tr class="rounded-t-2xl bg-base-10">
                                    <th
                                        class="px-6 py-3 border-b text-left border-base-20 text-base-70 font-medium text-xs"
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
                                        class="px-6 py-3 border-b border-base-20 w-24 text-base-70 font-medium text-xs text-center"
                                    >
                                        Action
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="w-full">
                                <tr
                                    class="odd:bg-base-150 rounded-2xl border-b border-light last:border-b-0"
                                    v-for="category in categories"
                                    :key="category.slug"
                                >
                                    <td
                                        class="px-6 py-4 max-w-[208px] font-medium text-sm text-base-500 text-left align-middle"
                                    >
                                        <span
                                            class="flex items-center justify-between"
                                            ><span class="flex items-center"
                                                >{{ category.name }} -
                                                <filled-star
                                                    @click="
                                                        updateCategory(
                                                            category.slug,
                                                            'default',
                                                        )
                                                    "
                                                    v-if="category.isDefault" />
                                                <star-svg
                                                    @click="
                                                        updateCategory(
                                                            category.slug,
                                                            'default',
                                                        )
                                                    "
                                                    class="cursor-pointer"
                                                    v-else
                                            /></span>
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
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-center w-16">
                                        <delete-svg
                                            class="cursor-pointer"
                                            @click="
                                                deleteCategory(category.slug)
                                            "
                                            v-if="category.canDelete"
                                        />
                                        <switch-toggle
                                            @update:model-value="
                                                updateCategory(category.slug)
                                            "
                                            v-model="category.status"
                                            v-else
                                        />
                                    </td>
                                </tr>
                                <tr
                                    class="odd:bg-base-150 rounded-2xl border-b border-light last:border-b-0"
                                    v-if="newCategory.name"
                                >
                                    <td
                                        class="px-6 py-4 max-w-[208px] font-medium text-sm text-base-500 text-left align-middle"
                                    >
                                    <div class="flex gap-4 ">
                                        <Input
                                            v-model="newCategory.name"
                                            placeholder="Adult"
                                            class="max-w-[205px]"
                                        />
                                        <button-outline-primary
                                            @button-clicked="saveNewCategory"
                                            classes="py-2 px-4"
                                        >
                                            Add
                                        </button-outline-primary>

                                    </div>
                                        <ValidationError
                                            :errors="categoryError.name ?? []"
                                        />
                                    </td>
                                    <td class="px-6 py-4 text-center w-16">
                                       
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <button-outline
                        classes="py-[11px] gap-2 inline-flex  px-6  mt-6 text-sm"
                        @button-clicked="addNewCategory"
                    >
                        + Add Price Category
                    </button-outline>
                    <div class="border-t border-base-20 my-6"></div>
                    <Button classes="py-[7px] px-6">Save</Button>
                </div>
            </section>
        </main>
    </layout>
</template>
