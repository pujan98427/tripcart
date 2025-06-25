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
import DeleteModal from "@/components/DeleteModal.vue";
import {
    getCustomCategories,
    arrangeCustomCategory,
    deleteCustomCategory
} from "@/services/custom-tour-category";
import EditSvg from "@/svgs/EditSvg.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import { useRouter } from "vue-router";
import EmptyCase from "@/components/EmptyCase.vue";
import TableLoader from "@/components/TableLoader.vue";

const router = useRouter();
const toast = createToaster();
const loading = ref(false);
const drag = ref(false);
const show_delete_modal = ref(false);
function addNewCategory() {
    router.push({
        name: "custom-category-create",
    });
}
const customCategories = ref([]);
const arrangeItemServices = async () => {
    const response = await arrangeCustomCategory({
        categories: customCategories.value
    });
    if (response.status == 200) {
        toast.success(response.data.message??'Categories arranged successfully');
    } else {
        toast.error(response.data.message??'Failed to arrange categories');
    }
};
onMounted(async () => {
    await fetchCategories();
});
const fetchCategories = async () => {
    try {
        loading.value = true;
        const response = await getCustomCategories();
        if (response.data) {
            customCategories.value = response.data.data;
        }
    } catch (error) {
        toast.error("Failed to load custom categories");
    } finally {
        loading.value = false;
    }
};

const deletableCategory = ref<any | null>(null);
const deletableCategoryIndex = ref<number>(0);
const deleteCategory = async (category: any, index: number): Promise<void> => {
    show_delete_modal.value = !show_delete_modal.value;
    deletableCategory.value = category;
    deletableCategoryIndex.value = index;    
};
const confirmDelete = async (): Promise<void> => {
    show_delete_modal.value = false;
    if (deletableCategory.value) {
        await deleteCustomCategory(deletableCategory.value.id);
        customCategories.value.splice(deletableCategoryIndex.value, 1);
        deletableCategory.value = null;
        toast.success("Category deleted successfully");
    }
};
</script>

<template>
    <Layout>
        <Header />
        <AsideMenu />
        <main class="bg-white min-h-full">
            <section class="pl-[282px] pb-8">
                <div class="max-w-[1139px] pt-8 pl-8  pr-16 laptop-md:pr-[80px] bg-white mx-auto" >
                   
                    <div class="flex items-center justify-between gap-8">
                        
                        <h2 class="text-3xl">Custom Filters</h2>
                        <Button
                            classes="py-[11px] gap-2 inline-flex  px-6  text-sm"
                            @click="addNewCategory"
                        >
                            <span class="inline-flex"><AddSvg /></span>
                            Add New Filter
                        </Button>
                    </div> 
                    <div class="border-t border-base-30 my-5"></div>
                      
                        <p class="text-base-70 font-normal text-sm leading-[2] mt-2">
                            <span class="block">Create flexible filter categories with custom options — like “Food Type,” “Difficulty,” or “Experience Style.”</span>
                            <span class="block py-1">
                                Assign these filters to your tours so customers can easily sort and find tours based on what matters to them — such as “Vegan Friendly,” “Easy Trek,” or “Best for Families.”

                            </span>

                            <span class="block">Improve tour discovery and help travelers navigate your offerings effortlessly.</span>
                        </p>
                    
                </div>

                
                <div class="max-w-[1139px] mx-auto pl-8  pr-16 laptop-md:pr-[80px]">
                    <div class="border-t border-base-30 my-6"></div>
                    <div class="" v-if="loading">
                        <TableLoader />
                    </div>
                    <template v-else>
                        <EmptyCase
                            v-if="customCategories.length < 1"
                            title="You don't have any Custom Categories yet"
                        >
                        </EmptyCase>
                        <div
                            v-if="customCategories.length > 0"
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
                                             
                                                <p>
                                                    <router-link class="no-underline"
                                                    :to="{
                                                        name: 'custom-category-edit',
                                                        params: { slug: element.slug },
                                                    }"
                                                    >
                                                        {{ element.title }}
                                                    </router-link>
                                                </p>
                                            </td>

                                            <td
                                                class="px-6 py-4 space-x-4 whitespace-nowrap text-right"
                                            >
                                                <router-link
                                                    class="inline-block relative group text-base-50 hover:text-primary-100 cursor-pointer"
                                                    :to="{
                                                        name: 'custom-category-edit',
                                                        params: { slug: element.slug },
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
                                                        deleteCategory(element, index)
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
                    </template>
                </div>
            </section>
            <transition
                enter-active-class="transition ease-out duration-100"
                enter-from-class="transform opacity-0 scale-95"
                enter-to-class="transform opacity-100 scale-100"
                leave-active-class="transition ease-in duration-75"
                leave-from-class="transform opacity-100 scale-100"
                leave-to-class="transform opacity-0 scale-95"
            >
                <DeleteModal
                    v-if="show_delete_modal"
                    @confirmDelete="confirmDelete"
                    @cancelDelete="show_delete_modal = false"
                />
            </transition>
        </main>
    </Layout>
</template>
