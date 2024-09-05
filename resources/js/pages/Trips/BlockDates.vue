<script setup lang="ts">
import { ref, computed } from "vue";
import VueDatePicker from "@vuepic/vue-datepicker";
import "@vuepic/vue-datepicker/dist/main.css";
import Header from "@/components/Header.vue";
import Subdued from "@/components/Subdued.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import monthToReadableLabel from "@/helpers/monthProvider";
import { createToaster } from "@/toast";

const dates=ref([]);


function __formatLocalDate(selectedDate: string): string {
    const date = new Date(selectedDate);
    return `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(
        2,
        "0",
    )}-${String(date.getDate()).padStart(2, "0")}`;
}

function createDate(date: string): void {
    const startDate = __formatLocalDate(date[0]);
    const endDate = __formatLocalDate(date[1]);
    dates.value.push(startDate + " - " + endDate);
}

/**
 * Remove date
 */
 function removeDateFromList(index: string | number) {
    dates.value = dates.value.filter((date, __index) => index !== __index);
}
</script>

<template>
    <Layout>
        <Header />

        <AsideMenu />
        <main
            class="pl-[282px] bg-white min-h-[calc(100vh_-_80px)] overflow-hidden"
        >
            <section class="max-w-[1139px] p-8 bg-white mx-auto">
                <h2 class="text-3xl text-base-90">Block Dates</h2>
                <Subdued>
                    Here, you can block specific dates to make your tours
                    unavailable for booking during those times.
                </Subdued>
                <div
                    class="border-t border-base-30 my-6 mx-[calc(50%_-_50vw)] w-screen"
                ></div>

                <div class="flex flex-col tablet-md:flex-row gap-4">
                    <div class="basis-[248px] inline-flex items-center gap-1.5">
                        <label
                            for="email_address"
                            class="text-sm font-semibold text-base-100"
                        >
                            Block Dates</label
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
                    <div class="space-y-6 mt-8">
                        <div class="flex items-start gap-4"  v-for="(date, index) in dates"
                        :key="index">
                            <div
                                class="border border-base-30 flex-1 shadow-1 rounded-xl p-5"
                            >
                                <p
                                    class="text-base-100 ml-3 font-medium curso/r-pointer"
                                >
                                {{ monthToReadableLabel(date.split(" - ")[0]) }} - {{ monthToReadableLabel(date.split(" - ")[1]) }}
                                </p>
                            </div>
                            <button
                                class="text-alert-red hover:text-alert-red/90 mt-6"
                                 @click="removeDateFromList(index)"
                            >
                                <DeleteSvg />
                            </button>
                        </div>
                    </div>
            </section>
        </main>
    </Layout>
</template>
