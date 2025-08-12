<script setup lang="ts">
import Button from "@/components/Button.vue";
import ButtonOutline from "@/components/ButtonOutline.vue";
import Header from "@/components/Header.vue";
import TableLoader from "@/components/TableLoader.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import ValidationError from "@/components/ValidationError.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import { createToaster } from "@/toast";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import { onMounted, ref } from "vue";
import draggable from "vuedraggable";
import Input from "@/components/Input.vue";
import DragSvg from "@/svgs/DragSvg.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import DeleteModal from "@/components/DeleteModal.vue";
import {
    getTourTabs,
    saveTourTabs,
    deleteTourTab,
} from "@/services/trip";

interface TourTabInterface {
    target_id: string;
    name: string;
    slug?: string;
    order?: number;
    status: boolean;
    is_default?: boolean;
}

interface TabError {
    [key: string]: Array<string>;
}

const toast = createToaster();
const tourTabs = ref<TourTabInterface[]>([]);
const loading = ref(true);
const saveLoading = ref(false);
const tabErrors = ref<TabError>({});
const drag = ref(false);
const show_delete_modal = ref(false);
onMounted(fetchTourTabs);

async function fetchTourTabs(): Promise<void> {
    try {
        loading.value = true;
        const response = await getTourTabs();
        tourTabs.value = response.data.data;
    } catch (error) {
        toast.error(error.response.data.message);
    } finally {
        loading.value = false;
    }
}

async function saveTabs(): Promise<void> {
    if (saveLoading.value) return;
    
    saveLoading.value = true;
    try {
        tabErrors.value = {};
        await saveTourTabs({ tabs: tourTabs.value });
        toast.success("Tour tabs saved successfully");
        await fetchTourTabs();
    } catch (error) {
        toast.error("Please validate your data before saving");
        if (error.response?.data?.errors) {
            tabErrors.value = error.response.data.errors;
        }
    } finally {
        saveLoading.value = false;
    }
}

function errorMessage(index: number, field: string): Array<string> {
    const key = `tabs.${index}.${field}`;
    return tabErrors.value[key] || [];
}

const addTab = (): void => {
    tourTabs.value.push({
        target_id: "",
        name: "",
        slug: "",
        order: tourTabs.value.length + 1,
        status: true,
        is_default: false
    });
};
const deletableTab = ref<TourTabInterface | null>(null);
const deletableTabIndex = ref<number>(0);
const deleteTab = async (tab: TourTabInterface, index: number): Promise<void> => {
    if (tab.is_default) return;
    show_delete_modal.value = !show_delete_modal.value;
    deletableTab.value = tab;
    deletableTabIndex.value = index;    
};
const confirmDelete = async (): Promise<void> => {
    show_delete_modal.value = false;
    if (deletableTab.value) {
        try {
            if(deletableTab.value.slug) {
                await deleteTourTab(deletableTab.value.slug);
            }
            tourTabs.value.splice(deletableTabIndex.value, 1);
            deletableTab.value = null;
            toast.success("Tour tab deleted successfully");
        } catch (error) {
            toast.error(error?.response?.data?.message || "An error occurred while deleting the tour tab.");
        }
    }
};
</script>

<template>
    <Layout>
        <Header />
        <AsideMenu />
        <main class="pl-[282px] bg-white overflow-hidden">
            <section class="max-w-[1139px] p-8 pr-16 laptop-md:pr-20 bg-white mx-auto">
                <h2 class="text-3xl">Tour Tabs</h2>
                <div class="border-t border-base-30 mt-6 mx-[calc(50%_-_50vw)] w-screen"></div>
                
                <transition name="slide-up" appear>
                    <div class="-mt-6" v-if="loading">
                        <TableLoader />
                    </div>
                </transition>

                <transition name="slide-up" appear>
                    <div class="mt-8" v-if="tourTabs.length > 0 && !loading">
                        <div class="text-left mt-8 border border-base-20 rounded-lg small-v-scroll max-md:overflow-x-auto max-md:overflow-y-hidden">
                            <table class="w-full rounded-lg">
                                <thead class="w-full rounded-lg">
                                    <tr class="rounded-t-2xl bg-base-10">
                                        <th class="px-6 py-3 border-b text-left border-base-20 text-base-70 font-medium text-[14px]">
                                            Title
                                        </th>
                                        <th class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-[14px] text-right">
                                            Action
                                        </th>
                                    </tr>
                                </thead>
                            
                                <draggable
                                    tag="tbody"
                                    v-model="tourTabs"
                                    class="w-full"
                                    group="userBlockLayouts"
                                    item-key="id"
                                    @end="drag = false"
                                    @start="drag = true"
                                    handle=".handle"
                                >
                                    <template #item="{ element: tab, index }">
                                        <transition-group
                                            tag="tr"
                                            class="odd:bg-base-150 relative rounded-2xl border-b border-base-20 last:border-b-0"
                                            name="slide-up"
                                            appear
                                        >
                                            <td class="px-6 py-4 md:w-[350px] relative font-medium text-base-100 text-left align-middle">
                                                <span class="text-base-50 handle hover:text-primary-100 absolute left-0 top-2/4 -translate-x-2/4 -translate-y-2/4 bg-white cursor-pointer">
                                                    <DragSvg />
                                                </span>
                                                <Input
                                                    class="min-w-[200px]"
                                                    :class="{ 'pointer-events-none': tab.is_default }"
                                                    placeholder="Enter tab name"
                                                    v-model="tab.name" 
                                                />
                                                <ValidationError :errors="errorMessage(index, 'name')" />
                                            </td>

                                            <td class="px-6 py-4 text-right whitespace-nowrap">
                                                <span class="space-x-6">
                                                    <SwitchToggle v-model="tab.status" />
                                                </span>
                                                <span v-if="!tab.is_default"
                                                        class="space-x-6 min-w-[48px] mx-auto text-center inline-block"
                                                    >
                                                        <span
                                                            class="inline-block relative group text-alert-red hover:text-alert-red/90 cursor-pointer"
                                                            @click="
                                                                deleteTab(
                                                                    tab,
                                                                    index,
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
                                                </span>
                                            </td>
                                        </transition-group>
                                    </template>
                                </draggable>
                            </table>
                        </div>
                        <ButtonOutline
                            classes="py-[11px] gap-2 inline-flex  px-6 mt-6  text-sm"
                            @click="addTab"
                        >
                            <span class="inline-flex">
                                <AddSvg />
                            </span>
                            Add Tour Info
                        </ButtonOutline>
                        <div class="border-t border-base-20 mt-6 mb-8"></div>
                        <Button 
                            classes="flex mt-1 py-[7px] px-6" 
                            @click="saveTabs" 
                            :disabled="saveLoading"
                        >
                            <SpinnerSvg1 class="mr-1 mt-0.5" v-if="saveLoading"/> 
                            Save
                        </Button>
                    </div>
                </transition>
                <transition
                    enter-active-class="transition ease-out duration-100"
                    enter-from-class="transform opacity-0 scale-95"
                    enter-to-class="transform opacity-100 scale-100"
                    leave-active-class="transition ease-in duration-75"
                    leave-from-class="transform opacity-100 scale-100"
                    leave-to-class="transform opacity-0 scale-95"
                >
                    <DeleteModal
                        title="Are you sure you want to delete this Tour Tab?"
                        description="Once deleted, it will be removed from all trips where it's used. This action cannot be undone."
                        classes="z-1 w-full max-w-[596px]"
                        v-if="show_delete_modal"
                        @confirmDelete="confirmDelete"
                        @cancelDelete="show_delete_modal = false"
                    />
                </transition>
            </section>
        </main>
    </Layout>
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
.slide-up-leave-to {
    transform: translateX(-10px);
    opacity: 0;
}
.slide-up-move {
    transition: transform 0.5s ease-out;
}
</style>
