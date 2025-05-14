<script setup lang="ts">
import { onMounted, ref } from "vue";
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Subdued from "@/components/Subdued.vue";
import { createToaster } from "@/toast";
import Button from "@/components/Button.vue";
import draggable from "vuedraggable";
import DragSvg from "@/svgs/DragSvg.vue";
import Input from "@/components/Input.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import { useRoute, useRouter } from "vue-router";
const route = useRoute();
const router = useRouter();
import {
    getCustomCategory,
    createCustomCategory,
    updateCustomCategory,
    deleteCustomCategory,
    dropSubCategory,
} from "@/services/custom-tour-category";
import AddSvg from "@/svgs/AddSvg.vue";
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
import IconList from "@/components/IconList.vue";

const toast = createToaster();
const loading = ref(false);
const drag = ref(false);

const customTourCategory = ref({
    id: "",
    title: "",
    icon: "",
    subCategories: [
        {
            id: "",
            title: "",
            order: 1,
        },
    ],
});

const addNewCategory = () => {
    if (customTourCategory.value.subCategories?.length) {
        customTourCategory.value.subCategories.push({
            id: "",
            title: "",
            order: customTourCategory.value.subCategories.length + 1,
        });
    } else {
        customTourCategory.value.subCategories = [
            {
                id: "",
                title: "",
                order: 1,
            },
        ];
    }
};

const deleteSubCategory = async (subCategory: any, index: number) => {
    if (subCategory.id) {
        await dropSubCategory(subCategory.id);
    }
    customTourCategory.value.subCategories.splice(index, 1);
    toast.success("Sub category deleted successfully");
};

const saveCategory = async () => {
    try {
        if (!customTourCategory.value.title) {
            toast.error("Category name is required");
            return;
        }
        const emptySubCategory = customTourCategory.value.subCategories.find(
            (subCategory) => !subCategory.title,
        );
        if (emptySubCategory) {
            toast.error("Please provide titles for all subcategories");
            return;
        }

        loading.value = true;
        if (route.name == "custom-category-create") {
            const response = await createCustomCategory(
                customTourCategory.value,
            );
            if (response.status == 200) {
                toast.success(
                    response.data.message ?? "Category created successfully",
                );
                router.push({
                    name: "custom-category-edit",
                    params: { slug: response.data.data.slug },
                });
            } else {
                toast.error(
                    response.data.message ?? "Failed to create category",
                );
            }
        } else {
            const response = await updateCustomCategory(
                customTourCategory.value.id,
                customTourCategory.value,
            );
            if (response.status == 200) {
                toast.success(
                    response.data.message ?? "Category updated successfully",
                );
            } else {
                toast.error(
                    response.data.message ?? "Failed to update category",
                );
            }
        }
    } catch (error) {
        toast.error(error.response.data.message ?? "Failed to create category");
    } finally {
        loading.value = false;
    }
};

onMounted(async () => {
    if (route.name == "custom-category-edit") {
        await getCategory();
    }
});

const getCategory = async () => {
    const response = await getCustomCategory(route.params.slug);
    if (response.status == 200) {
        customTourCategory.value = response.data.data;
    }
};
</script>

<template>
    <Layout>
        <Header />
        <AsideMenu />
        <main class="bg-white min-h-full">
            <section class="pl-[282px] pb-8">
                <div class="max-w-[1139px] pt-8 px-8 bg-white mx-auto">
                    <div class="flex items-center">
                        <router-link
                            :to="{ name: 'custom-category' }"
                            class="hover:text-primary-100 border-r border-base-30 mr-4 pr-4"
                        >
                            <ArrowLeftSvg />
                        </router-link>
                        <input
                            v-model="customTourCategory.title"
                            type="text"
                            class="text-3xl openInput text-base-100 font-medium p-1"
                            placeholder="Category Name"
                            autofocus
                        />
                    </div>
                </div>
                <div class="border-t border-base-30 my-6"></div>

               

                <div class="max-w-[1139px] mx-auto px-8">
                    <div
                    class="flex flex-col tablet-md:flex-row gap-2 tablet-md:gap-8"
                >
                    <div
                        class="max-w-[280px] flex-shrink w-full inline-flex items-center gap-1.5"
                    >
                        <label class="text-sm font-semibold text-base-100"
                            >Select Icon</label
                        >
                    </div>
                    <div class="flex-1">
                        <IconList
                            v-model="customTourCategory.icon"
                            class="rounded-lg w-full text-sm twelve-cols"
                        />
                    </div>
                </div>
                    <form class="space-y-6" @submit.prevent="saveCategory">
                        <div
                            class="text-left mt-6 border border-base-20 rounded-lg small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden"
                        >
                            <table class="w-full rounded-lg">
                                <thead class="w-full">
                                    <tr class="rounded-t-2xl bg-base-10">
                                        <th
                                            class="px-6 py-3 border-b border-base-20 text-left text-base-70 font-medium text-[14px]"
                                        >
                                            <span
                                                class="align-middle inline-flex items-center gap-1 cursor-pointer"
                                                >Title
                                            </span>
                                        </th>

                                        <th
                                            class="px-6 py-3 border-b border-base-20 w-24 text-base-70 font-medium text-[14px] text-right"
                                        >
                                            Action
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template
                                        v-for="(
                                            subCategory, subCategoryIndex
                                        ) in customTourCategory.subCategories"
                                        :key="subCategoryIndex"
                                    >
                                        <tr
                                            class="odd:bg-base-150 relative rounded-2xl border-b border-base-20 last:border-b-0"
                                        >
                                            <td
                                                class="px-6 py-4 font-medium text-base-100 text-left align-middle xl:w-[50%] whitespace-nowrap"
                                            >
                                                <Input
                                                    class="min-w-[200px]"
                                                    placeholder="Enter category title"
                                                    v-model="subCategory.title"
                                                />
                                            </td>

                                            <td class="px-6 py-4 text-right">
                                                <span
                                                    class="inline-block relative group text-alert-red hover:text-alert-red/90 cursor-pointer"
                                                    @click="
                                                        deleteSubCategory(
                                                            subCategory,
                                                            subCategoryIndex,
                                                        )
                                                    "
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
                                                </span>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>

                        <!-- Submit Button -->
                        <div class="">
                            <Button
                                :outline="true"
                                classes="py-[11px] gap-2 inline-flex  px-6  text-sm"
                                @click="addNewCategory"
                            >
                                <span class="inline-flex">
                                    <AddSvg />
                                </span>
                                Add Category
                            </Button>

                            <div
                                class="border-t border-base-20 mt-6 mb-8"
                            ></div>
                            <Button type="submit" :disabled="loading">
                                {{ loading ? "Saving..." : "Save" }}
                            </Button>
                        </div>
                    </form>
                </div>
            </section>
        </main>
    </Layout>
</template>
