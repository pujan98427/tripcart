<script setup lang="ts">
import { ref, onMounted } from "vue";
import VueDatePicker from "@vuepic/vue-datepicker";
import "@vuepic/vue-datepicker/dist/main.css";
import SwitchToggle from "@/components/SwitchToggle.vue";
import Layout from "@/layouts/Layout.vue";
import Header from "@/components/Header.vue";
import Subdued from "@/components/Subdued.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import monthToReadableLabel from "@/helpers/monthProvider";
import Button from "@/components/Button.vue";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import DeleteModal from "@/components/DeleteModal.vue";

import {
    getBlockDates,
    storeBlockDates,
    deleteBlockDates,
} from "@/services/trip";
import { createToaster } from "@/toast";
import ArticleLoader from "@/components/ArticleLoader.vue";

const loading = ref(false);
const isDataLoading = ref(false);
const showDeleteModal = ref(false);
const currentIndex = ref(null);
const deleteId = ref(null);

const dates=ref([
    {
        start_date: null,
        end_date: null,
        trip_slug: null,
        identifier: null,
        repeat_every_year: false,
    },
]);
const toast = createToaster();

onMounted(() => {
    fetchBlockDates();
});


function __formatLocalDate(selectedDate: string): string {
    const date = new Date(selectedDate);
    return `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(
        2,
        "0",
    )}-${String(date.getDate()).padStart(2, "0")}`;
}

function createDate(date: string): void {
    const start = __formatLocalDate(date[0]);
    const end = __formatLocalDate(date[1] ?? date[0]);
    dates.value.push({
        start_date: start,
        end_date: end,
        trip_slug: null,
        identifier: null,
        repeat_every_year: false,
    });
    
}

/**
 * Remove date
 */
 function removeDateFromList(index: string | number) {
    showDeleteModal.value = true;
    currentIndex.value = index;
    deleteId.value = dates.value[index].identifier;
}

/**
 * Fetch block dates
 */
async function fetchBlockDates() {
    isDataLoading.value = true;
    try {
        const response = await getBlockDates(null);
        if (response) {
            dates.value = response.data.data;
        }
    } catch (e) {
        toast.error("Error fetching block dates");
    } finally {
        isDataLoading.value = false;
    }
}

/**
 * Store block dates
 */

async function saveBlockDates() {
    try {
        loading.value = true;
        const response = await storeBlockDates(dates.value.filter((date) => date.start_date && date.end_date));
        if (response) {
            toast.success("Block dates saved successfully");
            dates.value = response.data.data.blockDates;
        }
    } catch (e) {
        toast.error("Error saving block dates");
    }finally{
        loading.value = false;
    }
}

/**
 * Confirm delete
 */

async function confirmDelete() {
    isDataLoading.value = true;
    // Delete the unsaved block date as the identifier is null
    if(!deleteId.value){
        dates.value = dates.value.filter((date, __index) => currentIndex.value !== __index);
        deleteId.value = null;
        showDeleteModal.value = false;
        toast.success("Block date deleted successfully");
        isDataLoading.value = false;
        return;
    }
    try {
        const response = await deleteBlockDates(deleteId.value);
        if (response) {            
            toast.success("Block date deleted successfully");
            dates.value = dates.value.filter((date) => date.identifier !== deleteId.value);
        }
    } catch (e) {
        toast.error("Error deleting block date");
    }finally{
        showDeleteModal.value = false;
        deleteId.value = null;
        isDataLoading.value = false;
    }
}

</script>

<template>
    <Layout>
        <Header />

        <AsideMenu />
        <main
            class="pl-[282px] bg-white min-h-[calc(100vh_-_80px)] overflow-hidden"
        >
            <section class="max-w-[1139px] p-8 pr-16 laptop-md:pr-20 bg-white mx-auto">
                <h2 class="text-3xl text-base-90">Block Dates</h2>
                <Subdued>
                    You can set multiple dates to specify when all your tours are unavailable for booking. 
                    For e.g.: Add a block date for Dec 25 to not take any bookings during Christmas.
                </Subdued>
                <div
                    class="border-t border-base-30 my-6 mx-[calc(50%_-_50vw)] w-screen"
                ></div>

                <form @submit.prevent="saveBlockDates">

                    <div class="flex flex-col tablet-md:flex-row gap-4">
                        <div class="basis-[248px] inline-flex items-center gap-1.5">
                            <label
                                for="email_address"
                                class="text-sm font-semibold text-base-100"
                            >
                                Select Dates</label
                            >
                        </div>
                        <div class="flex items-center gap-1.5 flex-1">
                            <vue-date-picker
                                :min-date="new Date()"
                                placeholder="Select starting date..."
                                :enable-time-picker="false"
                                class="w-full max-w-[336px] text-sm"
                                format="yyyy-MM-dd"
                                range
                                utc
                                @update:model-value="createDate"
                            />
                        </div>
                    </div>
                    
                    <template v-if="isDataLoading">
                        <div class="mt-8">
                            <ArticleLoader :editor="true"/>
                        </div>
                    </template>
                    <template v-else>
                        <div class="space-y-6 mt-8">
                            <div class="flex items-start gap-4"  v-for="(date, index) in dates"
                            :key="index">
                                <template v-if="date.start_date && date.end_date">
                                    <div
                                        class="border border-base-30 flex flex-1 justify-between shadow-1 rounded-xl p-5"
                                    >
                                        <p
                                            class="text-base-100 ml-3 inline font-medium cursor-pointer"
                                            v-if="date.start_date !== date.end_date && date.repeat_every_year"
                                        >
                                        {{ monthToReadableLabel(date.start_date).split(',')[0] }} - {{ monthToReadableLabel(date.end_date).split(',')[0] }}
                                        </p>
                                        <p
                                            class="text-base-100 ml-3 inline font-medium cursor-pointer"
                                            v-else-if="date.start_date !== date.end_date"
                                        >
                                        {{ monthToReadableLabel(date.start_date) }} - {{ monthToReadableLabel(date.end_date) }}
                                        </p>
                                        <p
                                            class="text-base-100 ml-3 inline font-medium cursor-pointer"
                                            v-else-if="date.start_date === date.end_date && date.repeat_every_year"
                                        >
                                        {{ monthToReadableLabel(date.start_date).split(", ")[0] }}
                                        </p>
                                        <p
                                            class="text-base-100 ml-3 inline font-medium cursor-pointer"
                                            v-else
                                        >
                                        {{ monthToReadableLabel(date.start_date) }}
                                        </p>
                                        <div class="flex items-center gap-3">
                                            <p class="text-base-100 text-sm inline  cursor-pointer">Repeat every year: </p>
                                            <SwitchToggle v-model="date.repeat_every_year" />
                                        </div>
                                    </div>
                                    <button
                                        class="text-alert-red hover:text-alert-red/90 mt-6"
                                        @click.prevent="removeDateFromList(index)"
                                    >
                                        <DeleteSvg />
                                    </button>
                                </template>
                            </div>
                        </div>
                    </template>
                    <Button
                        type="submit"
                        classes=" block mt-6 inline-flex"
                    >
                        <spinner-svg1 v-if="loading" class="mr-1 mt-0.5" />Save
                    </Button>
                </form>
                <DeleteModal
                    v-if="showDeleteModal"
                    @confirm-delete="confirmDelete"
                    @cancel-delete="
                        showDeleteModal = false;
                        deleteId = null;
                    "
                />

            </section>
        </main>
    </Layout>
</template>
