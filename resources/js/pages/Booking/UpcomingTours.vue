<script setup lang="ts">
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import TableLoader from "@/components/TableLoader.vue";
import Button from "@/components/Button.vue";
import FilterSvg from "@/svgs/FilterSvg.vue";
import { ref, onMounted } from "vue";
import EmptyCase from "@/components/EmptyCase.vue";
import ClockSvg from "@/svgs/ClockSvg.vue";
import UserSvg from "@/svgs/UserSvg.vue";
import PlaceholderSvg from "@/svgs/PlaceholderSvg.vue";
import TourDetailsOffCanvas from "@/pages/Booking/TourDetailsOffCanvas.vue";
import { fetchUpcomingTours } from "@/services/booking";
import { UpcomingTourList } from "@/services/booking/type";
import VueDatePicker from "@vuepic/vue-datepicker";
import "@vuepic/vue-datepicker/dist/main.css";

const payload = ref({
    filter: "this-week",
    customDate: [],
});
interface FilterOption {
    value: string;
    label: string;
}

interface EmptyMessage {
    title: string;
}

const filterOptions: FilterOption[] = [
    { value: "this-week", label: "This Week" },
    { value: "next-15-days", label: "Next 15 Days" },
    { value: "this-month", label: "This Month" },
    { value: "next-month", label: "Next Month" },
];

const handleDate = (event) => {
    if (event !== null && event[0]) {
        if (!event[1]) {
            payload.value.customDate = [event[0], event[0]];
        }
    }
    getUpcomingTours();
};

const loading = ref<boolean>(true);

const toggleOffCanvasEntry = ref<boolean>(false);

const selectedTour = ref(null);
function toggleOffCanvas(tour): void {
    if (!toggleOffCanvasEntry.value) {
        selectedTour.value = tour;
        toggleOffCanvasEntry.value = !toggleOffCanvasEntry.value;
    }
}

function closeOffCanvas(): void {
    toggleOffCanvasEntry.value = false;
}

const emptyMessage = ref<EmptyMessage>({
    title: "You don't have any upcoming tours.",
});
const tours = ref<UpcomingTourList>(null);
const getUpcomingTours = async () => {
    loading.value = true;
    const response = await fetchUpcomingTours(payload.value);
    if (response) {
        tours.value = response.data;
    }
    loading.value = false;
};

const filterUpcomingTours = () => {
    payload.value.customDate = [];
    getUpcomingTours();
};

onMounted(() => {
    getUpcomingTours();
});
</script>

<template>
    <Layout>
        <Header />
        <main>
            <AsideMenu />
            <section class="pl-[282px]">
                <div class="max-w-[1169px] pl-8 pr-16 laptop-md:pr-[92px] py-6 bg-white mx-auto">
                    <div
                        class="flex flex-wrap gap-5 justify-between items-center mb-6"
                    >
                        <h1 class="text-3xl">Upcoming Tours</h1>
                        <div
                            class="flex items-center tablet-md:justify-end flex-wrap gap-3 flex-1"
                        >
                            <div
                                class="flex items-center rounded border border-base-30 overflow-hidden"
                            >
                                <label
                                    v-for="(option, index) in filterOptions"
                                    :key="option.value"
                                    class="flex-1 cursor-pointer border-r border-base-30 last:border-r-0"
                                >
                                    <input
                                        type="radio"
                                        :value="option.value"
                                        name="upcoming-tours-filter"
                                        :checked="index === 0"
                                        class="sr-only peer"
                                        v-model="payload.filter"
                                        @change.prevent="filterUpcomingTours"
                                    />
                                    <span
                                        class="flex items-center text-center min-h-11 py-2.5 px-4 text-sm font-semibold whitespace-nowrap text-base-70 bg-white peer-checked:bg-base-20 peer-checked:text-base-100 peer-hover:bg-base-20 peer-hover:text-base-100 peer-focus:ring-2 peer-focus-visible:ring-primary-100 transition-colors"
                                    >
                                        {{ option.label }}
                                    </span>
                                </label>
                            </div>
                            <vue-date-picker
                                placeholder="Select dates"
                                :enable-time-picker="false"
                                class="w-full max-w-[300px] [--dp-font-size:14px;]"
                                format="MMM dd, yyyy"
                                v-model="payload.customDate"
                                range
                                utc
                                @update:model-value="handleDate"
                            />
                        </div>
                    </div>
                    <transition name="slide-up" appear>
                        <div v-if="loading" class="-mt-6">
                            <TableLoader />
                        </div>
                        <div v-else>
                            <EmptyCase
                                v-if="!loading && tours.data.length === 0"
                                :title="emptyMessage.title"
                                class="border rounded-lg border-base-20"
                            ></EmptyCase>
                            <div
                                v-else
                                class="small-v-scroll max-[992px]:overflow-x-auto"
                            >
                                <ul class="space-y-5">
                                    <li
                                        v-for="(tour, index) in tours.data"
                                        :key="index"
                                        class="group flex justify-between items-center w-fit tablet-md:w-full gap-6 rounded-xl px-6 py-4 border border-base-20 bg-white hover:bg-base-10 transition-colors"
                                    >
                                        <div
                                            class="text-center text-base-100 py-2 pr-6 border-r min-w-[65px] border-base-20 transition-colors"
                                        >
                                            <span
                                                class="block text-sm font-medium"
                                            >
                                                {{ tour.date["month"] }}
                                            </span>
                                            <span
                                                class="block text-5xl leading-[1.375] font-semibold"
                                            >
                                                {{ tour.date["date"] }}
                                            </span>
                                        </div>
                                        <div
                                            class="space-y-1 py-2 min-w-[120px]"
                                        >
                                            <div
                                                v-if="tour.date['time']"
                                                class="flex items-center gap-2"
                                            >
                                                <span class="text-base-50">
                                                    <ClockSvg class="w-4 h-4" />
                                                </span>
                                                <span
                                                    class="text-sm text-base-80"
                                                >
                                                    {{ tour.date["time"] }}
                                                </span>
                                            </div>
                                            <div
                                                class="flex items-center gap-2"
                                            >
                                                <span class="text-base-50">
                                                    <UserSvg class="w-4 h-4" />
                                                </span>
                                                <span
                                                    class="text-sm leading-6 text-base-80"
                                                >
                                                    {{ tour.total_travellers }}
                                                    Travellers
                                                </span>
                                            </div>
                                        </div>
                                        <div
                                            class="flex items-center gap-6 pr-6 py-2 border-r max-[1200px]:min-w-96 border-base-20 flex-grow"
                                        >
                                            <span
                                                v-if="tour.image_path"
                                                class="align-middle basis-16 inline-block flex-shrink-0"
                                            >
                                                <img
                                                    :src="tour.image_path"
                                                    class="w-16 h-16 object-cover rounded-lg"
                                                />
                                            </span>
                                            <span
                                                v-else
                                                class="align-middle basis-16 inline-block flex-shrink-0"
                                            >
                                                <PlaceholderSvg
                                                    class="w-16 h-16 rounded-lg"
                                                />
                                            </span>
                                            <router-link
                                                @click="toggleOffCanvas(tour)"
                                                :to="`#`"
                                                class="line-clamp-2 text-lg font-semibold text-base-100 hover:text-primary-100 leading-7"
                                            >
                                                {{ tour.tour_title }}
                                            </router-link>
                                        </div>
                                        <div class="py-2">
                                            <Button
                                                :outline="true"
                                                class="whitespace-nowrap text-primary-100 border-primary-100"
                                                @click="toggleOffCanvas(tour)"
                                            >
                                                View Details
                                            </Button>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </transition>
                </div>
                <transition name="slide">
                    <TourDetailsOffCanvas
                        v-if="toggleOffCanvasEntry"
                        :tour="selectedTour"
                        @close="closeOffCanvas"
                    />
                </transition>
            </section>
        </main>
    </Layout>
</template>

<style scoped>
.slide-enter-active,
.slide-leave-active {
    transition: transform 0.3s ease;
}

.slide-enter-from,
.slide-leave-to {
    transform: translateX(100%);
}

.slide-enter-to,
.slide-leave-from {
    transform: translateX(0);
}
</style>
