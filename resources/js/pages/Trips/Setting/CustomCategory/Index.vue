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
import {
    getCustomCategories,
    updateCustomCategories,
    type CustomCategory,
} from "@/services/custom-tour-category";
import EditSvg from "@/svgs/EditSvg.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import { useRouter } from "vue-router";

const router = useRouter();
const toast = createToaster();
const loading = ref(false);
const drag = ref(false);

function addNewCategory() {
    router.push({
        name: "custom-category-create",
    });
}

// Initialize with one empty category
const customCategories = ref<CustomCategory[]>([
    { id: 1, title: "", order: 0 },
]);


// Delete category
const deleteCategory = (index: number) => {
    if (customCategories.value.length === 1) {
        // If it's the last item, just clear it instead of removing
        customCategories.value[0].title = "";
        return;
    }
    customCategories.value.splice(index, 1);
};
const arrangeItemServices = () => {
    customCategories.value = customCategories.value.map((category, index) => ({
        ...category,
        order: index,
    }));
};
const saveCategories = async () => {
    try {
        loading.value = true;
        // Filter out empty categories and ensure proper order
        const validCategories = customCategories.value
            .filter((cat) => cat.title.trim())
            .map((cat, index) => ({
                ...cat,
                order: index,
            }));

        if (validCategories.length === 0) {
            toast.error("Please add at least one category");
            return;
        }

        const response = await updateCustomCategories(validCategories);

        if (response.data) {
            toast.success("Categories saved successfully");
            // Update the list with saved data
            customCategories.value = response.data.data.length
                ? response.data.data
                : [{ id: 1, title: "", order: 0 }];
        }
    } catch (error) {
        console.error("Save error:", error);
        toast.error("Failed to save categories");
    } finally {
        loading.value = false;
    }
};
// Update onMounted function
onMounted(async () => {
    try {
        loading.value = true;
        const response = await getCustomCategories();

        if (response.data) {
            customCategories.value = response.data.data.length
                ? response.data.data
                : [{ id: 1, title: "", order: 0 }];
        }
    } catch (error) {
        console.error("Fetch error:", error);
        toast.error("Failed to load custom categories");
    } finally {
        loading.value = false;
    }
});
</script>

<template>
    <Layout>
        <Header />
        <AsideMenu />
        <main class="bg-white min-h-full">
            <section class="pl-[282px] pb-8">
                <div class="max-w-[1139px] pt-8 px-8 bg-white mx-auto" >
                    <div
                        class="flex items-center justify-between gap-4"
                     
                    >
                        <h2 class="text-3xl">Custom Category</h2>

                        <Button
                            classes="py-[11px] gap-2 inline-flex  px-6  text-sm"
                            @click="addNewCategory"
                        >
                            <span class="inline-flex"><AddSvg /></span>
                            Add New Category
                        </Button>
                    </div>
                </div>

                <div class="border-t border-base-30 my-6"></div>
                <div class="max-w-[1139px] mx-auto px-8">
                    <form class="space-y-6" @submit.prevent="saveCategories">
                        <div
                            class="text-left mt-8 border border-base-20 rounded-lg small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden"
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
                                <draggable
                                    tag="tbody"
                                    v-model="customCategories"
                                    class="w-full"
                                    group="userBlockLayouts"
                                    item-key="id"
                                    @update="arrangeItemServices"
                                    @end="drag = false"
                                    @start="drag = true"
                                    handle=".handle"
                                >
                                    <template #item="{ element, index }">
                                        <transition-group
                                            tag="tr"
                                            class="odd:bg-base-150 relative rounded-2xl border-b border-base-20 last:border-b-0"
                                            name="slide-up"
                                            appear
                                        >
                                            <td
                                                class="px-6 py-4 font-medium text-base-100 text-left align-middle xl:w-[50%] whitespace-nowrap"
                                            >
                                                <span
                                                    class="text-base-50 handle hover:text-primary-100 absolute left-0 top-2/4 -translate-x-2/4 -translate-y-2/4 bg-white cursor-pointer"
                                                >
                                                    <DragSvg />
                                                </span>
                                             
                                                <p>{{ element.title }}</p>
                                            </td>

                                            <td
                                                class="px-6 py-4 space-x-4 whitespace-nowrap text-right"
                                            >
                                                <router-link
                                                    class="inline-block relative group text-base-50 hover:text-primary-100 cursor-pointer"
                                                    :to="{
                                                        name: 'custom-category-create',
                                                    }"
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
                                                </router-link>
                                                <span
                                                    class="inline-block relative group text-alert-red hover:text-alert-red/90 cursor-pointer"
                                                    @click="
                                                        deleteCategory(index)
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
                                        </transition-group>
                                    </template>
                                </draggable>
                            </table>
                        </div>

                        <!-- Submit Button -->
                        <div class="">
                      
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
