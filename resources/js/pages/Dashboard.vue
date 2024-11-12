<script setup>
import { onMounted, ref } from "vue";
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import TrendUpSvg from "@/svgs/TrendUpSvg.vue";
import VueDatePicker from "@vuepic/vue-datepicker";
import "@vuepic/vue-datepicker/dist/main.css";
import EyeSvg from "@/svgs/EyeSvg.vue";
import { fetchRecords, getBookingsAndRevenues } from "@/services/dashboard";
import LineChart from "@/chart/LineChart.vue";
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import { useAuthStore } from "@/store/useAuthStore";
import FencyCheckedSvg from "@/svgs/FencyCheckedSvg.vue";

import useAuthHelper from "@/composables/useAuthHelper";

const { redirectIfAuthenticated } = useAuthHelper();
const authStore = useAuthStore();
const chartBookings = ref([]);
const chartRevenues = ref([]);
const chartBookingLabels = ref([]);
const chartRevenueLabels = ref([]);

const filters = ref({
    booking_chart: "",
    revenue_chart: "",
});
const bookingSelectedFilter = ref("");
const revenueSelectedFilter = ref("");
const bookingDate = ref([]);
const revenueDate = ref([]);

const chart = [
    { label: "Bookings Chart", current: "booking" },
    { label: "Revenue Chart", current: "revenue" },
];
const chartInterval = [
    { label: "Upcoming Departures", current: "upcoming" },
    { label: "Recent Bookings", current: "recent" },
];
const dateFilters = [
    { label: "Today", key: "today" },
    { label: "Yesterday", key: "yesterday" },
    { label: "This Week", key: "this_week" },
    { label: "Last Week", key: "last_week" },
    { label: "This Month", key: "this_month" },
    { label: "Last Month", key: "last_month" },
    { label: "Year to Date", key: "year_to_date" },
    { label: "Last Year", key: "last_year" },
    { label: "Custom", key: "custom" },
];
const records = ref([]);

const fetchData = async () => {
    try {
        const response = await fetchRecords();
        records.value = await response.data.data;
        chartBookingLabels.value = records.value.chart_labels;
        chartRevenueLabels.value = records.value.chart_labels;
        chartBookings.value = records.value.chart_bookings;
        chartRevenues.value = records.value.chart_revenues;
    } catch (error) {
        console.error(error);
    }
};
// onMounted get data from api
onMounted(() => {
    redirectIfAuthenticated();
    fetchData();
});

const chartCurrent = ref(chart[0].current);
const chartIntervalCurrent = ref(chartInterval[0].current);

function toggleTableHandler(index) {
    chartIntervalCurrent.value = index;
}

function toggleHandler(index) {
    chartCurrent.value = index;
}

async function handleDate(dates, type) {
    if (dates != null) {
        const response = await getBookingsAndRevenues(
            bookingSelectedFilter.value,
            type,
            dates,
        );
        if (type === "booking") {
            chartBookings.value = response.data.chart_bookings;
            chartBookingLabels.value = response.data.chart_labels;
        } else {
            chartRevenues.value = response.data.chart_revenues;
            chartRevenueLabels.value = response.data.chart_labels;
        }
    }
}

async function handleDateFilter(date, type) {
    if (date !== "custom") {
        const response = await getBookingsAndRevenues(date);
        if (type === "booking") {
            bookingSelectedFilter.value = date;
            chartBookings.value = response.data.chart_bookings;
            chartBookingLabels.value = response.data.chart_labels;
        } else {
            chartRevenues.value = response.data.chart_revenues;
            chartRevenueLabels.value = response.data.chart_labels;
            revenueSelectedFilter.value = date;
        }
    } else {
        if (type === "booking") {
            bookingSelectedFilter.value = date;
        } else {
            revenueSelectedFilter.value = date;
        }
    }
}
const steps = [
    {
        name: "Add Your Tour Packages",
        description:
            "Upload and configure tour packages with descriptions, pricing, and images.",
        href: "#",
        status: "complete",
    },
    {
        name: "Connect Your Payment Gateway",
        description:
            "Set up secure payment methods to start accepting bookings.",
        href: "#",
        status: "current",
    },
    {
        name: "Set Up Email Notifications",
        description:
            "Automate booking confirmations and follow-up emails for smooth communication.",
        href: "#",
        status: "upcoming",
    },
    {
        name: "Setup Your Landing Page",
        description:
            "Create a captivating landing page to highlight your top tours and offers.",
        href: "#",
        status: "upcoming",
    },
    {
        name: "Connect Your Domain",
        description:
            "Link a custom domain to personalize and enhance your website's branding.",
        href: "#",
        status: "upcoming",
    },
];
</script>

<template>
    <Layout>
        <Header />
        <main class="flex h-full relative">
            <AsideMenu />
            <section class="pl-[282px] flex-1 h-full relative overflow-hidden">
                <div class="max-w-[1139px] p-8 mx-auto">
                    <div class="border border-base-30 rounded-xl pb-6">
                        <h2 class='px-6 py-4 text-xl border-b border-base-30 mb-6'>Getting Started</h2>
                        <nav aria-label="Progress" class="px-6">
                            <ol role="list" class="overflow-hidden">
                                <li
                                    v-for="(step, stepIdx) in steps"
                                    :key="step.name"
                                    :class="[
                                        stepIdx !== steps.length - 1 ? 'pb-10' : '',
                                        'relative',
                                    ]"
                                >
                                    <template v-if="step.status === 'complete'">
                                        <div
                                            v-if="stepIdx !== steps.length - 1"
                                            class="absolute left-3 top-4 -ml-px mt-0.5 h-full w-0.5 bg-primary-100"
                                            aria-hidden="true"
                                        />
                                        <a
                                            :href="step.href"
                                            class="group relative flex items-start"
                                        >
                                            <span class="flex h-9 items-center">
                                                <span
                                                    class="relative z-10 flex h-6 w-6 items-center justify-center rounded-full bg-primary-100 group-hover:bg-indigo-800"
                                                >
                                                    <FencyCheckedSvg
                                                        class="text-white"
                                                        aria-hidden="true"
                                                    />
                                                </span>
                                            </span>
                                            <span
                                                class="ml-3 flex min-w-0 flex-col"
                                            >
                                                <span class="text-sm font-medium">{{
                                                    step.name
                                                }}</span>
                                                <span
                                                    class="text-sm text-gray-500"
                                                    >{{ step.description }}</span
                                                >
                                            </span>
                                        </a>
                                    </template>
                                    <template v-else-if="step.status === 'current'">
                                        <div
                                            v-if="stepIdx !== steps.length - 1"
                                            class="absolute left-3 top-4 -ml-px mt-0.5 h-full w-0.5 bg-gray-300"
                                            aria-hidden="true"
                                        />
                                        <a
                                            :href="step.href"
                                            class="group relative flex items-start"
                                            aria-current="step"
                                        >
                                            <span
                                                class="flex h-9 items-center"
                                                aria-hidden="true"
                                            >
                                                <span
                                                    class="relative z-10 flex h-6 w-6 items-center justify-center rounded-full border border-primary-100 bg-white"
                                                >
                                                    <span
                                                        class="text-sm font-semibold text-primary-100"
                                                    > {{ stepIdx }}</span>
                                                </span>
                                            </span>
                                            <span
                                                class="ml-3 flex min-w-0 flex-col"
                                            >
                                                <span
                                                    class="text-sm font-medium text-primary-100"
                                                    >{{ step.name }}</span
                                                >
                                                <span
                                                    class="text-sm text-gray-500"
                                                    >{{ step.description }}</span
                                                >
                                            </span>
                                        </a>
                                    </template>
                                    <template v-else>
                                        <div
                                            v-if="stepIdx !== steps.length - 1"
                                            class="absolute left-3 top-4 -ml-px mt-0.5 h-full w-0.5 bg-gray-300"
                                            aria-hidden="true"
                                        />
                                        <a
                                            :href="step.href"
                                            class="group relative flex items-start"
                                        >
                                            <span
                                                class="flex h-9 items-center"
                                                aria-hidden="true"
                                            >
                                                <span
                                                    class="relative z-10 flex h-6 w-6 items-center justify-center rounded-full border-2 border-gray-300 bg-white group-hover:border-gray-400"
                                                >
                                                    <span
                                                        class="text-sm font-semibold text-base-40 group-hover:bg-gray-300"
                                                    >{{ stepIdx }}</span>
                                                </span>
                                            </span>
                                            <span
                                                class="ml-3 flex min-w-0 flex-col"
                                            >
                                                <span
                                                    class="text-sm font-medium text-gray-500"
                                                    >{{ step.name }}</span
                                                >
                                                <span
                                                    class="text-sm text-gray-500"
                                                    >{{ step.description }}</span
                                                >
                                            </span>
                                        </a>
                                    </template>
                                </li>
                            </ol>
                        </nav>

                    </div>
                    <!-- <div
                        class="bg-[#FFF5EB] border border-[#E3B98E] px-6 py-4 rounded-2xl mb-6"
                        v-if="
                            authStore.user?.trial_remaining_days &&
                            authStore.user?.is_subscribed === false
                        "
                    >
                        <div class="space-y-1">
                            <p class="text-sm pl-9 relative text-base-100">
                                <span
                                    class=" inline-block mr-4 align-text-bottom absolute left-0 top-0"
                                >
                                    <svg
                                        width="22"
                                        height="19"
                                        viewBox="0 0 22 19"
                                        fill="none"
                                        xmlns="http://www.w3.org/2000/svg"
                                    >
                                        <path
                                            d="M0 19L11 0L22 19H0ZM11 16C11.2833 16 11.5208 15.9042 11.7125 15.7125C11.9042 15.5208 12 15.2833 12 15C12 14.7167 11.9042 14.4792 11.7125 14.2875C11.5208 14.0958 11.2833 14 11 14C10.7167 14 10.4792 14.0958 10.2875 14.2875C10.0958 14.4792 10 14.7167 10 15C10 15.2833 10.0958 15.5208 10.2875 15.7125C10.4792 15.9042 10.7167 16 11 16ZM10 13H12V8H10V13Z"
                                            fill="#F2983E"
                                        />
                                    </svg>
                                </span>
                                Your free trial will expire in
                                {{ authStore.user?.trial_remaining_days }} days. To continue using Tripcart, please   <router-link
                                    :to="{ name: 'plans' }"
                                    class="text-primary-100 font-semibold underline-offset-4 mt-1 underline hover:underline-offset-[6px]"
                                >
                                    subscribe to a plan
                                </router-link>
                                before the trial ends.
                            </p>

                        </div>
                    </div> -->
                    <div class="grid gap-5 grid-cols-3">
                        <div
                            class="border border-base-30 rounded-xl p-4 gap-2 flex items-end justify-between"
                        >
                            <div class="">
                                <p class="text-sm font-medium">
                                    No. of Booking
                                </p>
                                <h2 class="text-5xl mt-4">
                                    {{ records.total_bookings }}
                                </h2>
                                <p
                                    class="inline-flex item-center gap-2 text-base-60 mt-2 text-sm"
                                >
                                    <span
                                        v-if="records.booking_difference > 0"
                                        class="inline-flex items-center gap-1 text-alert-green"
                                        ><TrendUpSvg />
                                        {{ records.booking_difference }}%</span
                                    >
                                    <span
                                        v-else-if="
                                            records.booking_difference === 0
                                        "
                                        class="inline-flex items-center gap-1 text-alert-grey"
                                        ><TrendUpSvg />
                                        {{ records.booking_difference }}%</span
                                    >
                                    <span
                                        v-else
                                        class="inline-flex items-center gap-1 text-alert-red"
                                        ><TrendUpSvg class="rotate-180" />
                                        {{ records.booking_difference }}%</span
                                    >
                                    vs last month
                                </p>
                            </div>
                            <figure class="">
                                <img
                                    v-if="records.booking_difference >= 0"
                                    src="/images/trendupChart.png"
                                    alt=""
                                />
                                <img
                                    v-if="records.booking_difference < 0"
                                    src="/images/trenddownChart.png"
                                    alt=""
                                />
                            </figure>
                        </div>
                        <div
                            class="border border-base-30 rounded-xl p-4 gap-2 flex items-end justify-between"
                        >
                            <div class="">
                                <p class="text-sm font-medium">
                                    Completed Tours
                                </p>
                                <h2 class="text-5xl mt-4">
                                    {{ records.completed_tours }}
                                </h2>
                                <p
                                    class="inline-flex item-center gap-2 text-base-60 mt-2 text-sm"
                                >
                                    <span
                                        v-if="
                                            records.completed_tours_difference >
                                            0
                                        "
                                        class="inline-flex items-center gap-1 text-alert-green"
                                        ><TrendUpSvg />
                                        {{
                                            records.completed_tours_difference
                                        }}%</span
                                    >
                                    <span
                                        v-else-if="
                                            records.completed_tours_difference ===
                                            0
                                        "
                                        class="inline-flex items-center gap-1 text-alert-grey"
                                        ><TrendUpSvg />
                                        {{
                                            records.completed_tours_difference
                                        }}%</span
                                    >
                                    <span
                                        v-else
                                        class="inline-flex items-center gap-1 text-alert-red"
                                        ><TrendUpSvg class="rotate-180" />
                                        {{
                                            records.completed_tours_difference
                                        }}%</span
                                    >
                                    vs last month
                                </p>
                            </div>
                            <figure class="">
                                <img
                                    v-if="
                                        records.completed_tours_difference >= 0
                                    "
                                    src="/images/trendupChart.png"
                                    alt=""
                                />
                                <img
                                    v-if="
                                        records.completed_tours_difference < 0
                                    "
                                    src="/images/trenddownChart.png"
                                    alt=""
                                />
                            </figure>
                        </div>
                        <div
                            class="border border-base-30 rounded-xl p-4 gap-2 flex items-end justify-between"
                        >
                            <div class="">
                                <p class="text-sm font-medium">Booking Value</p>
                                <h2 class="text-5xl mt-4">
                                    ${{ records.booking_value }}
                                </h2>
                                <p
                                    class="inline-flex item-center gap-2 text-base-60 mt-2 text-sm"
                                >
                                    <span
                                        v-if="
                                            records.booking_value_difference > 0
                                        "
                                        class="inline-flex items-center gap-1 text-alert-green"
                                        ><TrendUpSvg />
                                        {{
                                            records.booking_value_difference
                                        }}%</span
                                    >
                                    <span
                                        v-else-if="
                                            records.booking_value_difference ===
                                            0
                                        "
                                        class="inline-flex items-center gap-1 text-alert-grey"
                                        ><TrendUpSvg />
                                        {{
                                            records.booking_value_difference
                                        }}%</span
                                    >
                                    <span
                                        v-else
                                        class="inline-flex items-center gap-1 text-alert-red"
                                        ><TrendUpSvg class="rotate-180" />
                                        {{
                                            records.booking_value_difference
                                        }}%</span
                                    >
                                    vs last month
                                </p>
                            </div>
                            <figure class="">
                                <img
                                    v-if="records.booking_value_difference >= 0"
                                    src="/images/trendupChart.png"
                                    alt=""
                                />
                                <img
                                    v-if="records.booking_value_difference < 0"
                                    src="/images/trenddownChart.png"
                                    alt=""
                                />
                            </figure>
                        </div>
                    </div>
                    <!-- chart -->
                    <div class="mt-12">
                        <div class="border-b border-base-30 mb-6">
                            <nav
                                aria-label="Tabs"
                                class="-mb-px flex space-x-5"
                            >
                                <button
                                    v-for="(item, index) in chart"
                                    :key="item.label"
                                    :class="[
                                        chartCurrent === item.current
                                            ? 'border-primary-100 text-primary-100'
                                            : ' border-base-30 hover:border-primary-100 hover:text-primary-100 text-base-50',
                                        'inline-flex items-center border-b text-sm px-3 pb-3 text-This is whatsm font-medium',
                                    ]"
                                    @click.prevent="toggleHandler(item.current)"
                                >
                                    {{ item.label }}
                                </button>
                            </nav>
                        </div>
                        <div>
                            <div
                                v-if="chartCurrent === 'booking'"
                                class="border border-base-30 rounded-xl relative"
                            >
                                <div
                                    class="flex items-center justify-between p-4 border-b border-base-30"
                                >
                                    <h3 class="text-xl">Bookings</h3>

                                    <vue-date-picker
                                        v-if="
                                            bookingSelectedFilter === 'custom'
                                        "
                                        v-model="bookingDate"
                                        placeholder="Select dates"
                                        :enable-time-picker="false"
                                        class="w-full max-w-[300px] [--dp-font-size:14px;]"
                                        format="yyyy-MM-dd"
                                        range
                                        utc
                                        @update:model-value="
                                            handleDate($event, 'booking')
                                        "
                                    />

                                    <!--                  when changes call handleDateFilter with changed value-->
                                    <v-select
                                        v-model="filters.booking_chart"
                                        :options="dateFilters"
                                        class="w-full max-w-[250px] text-sm"
                                        placeholder="Select Filter"
                                        :reduce="(date) => date.key"
                                        @update:model-value="
                                            handleDateFilter($event, 'booking')
                                        "
                                    >
                                        <template #no-options>
                                            <span></span>
                                        </template>
                                    </v-select>
                                </div>
                                <div
                                    class="relative overflow-hidden rounded-2xl"
                                    v-if="
                                        chartBookings.every(
                                            (value) => value === 0,
                                        )
                                    "
                                >
                                    <div class="absolute inset-0 rounded-lg">
                                        <img
                                            src="/images/static/fallback_graph.jpg"
                                            alt=""
                                            class="h-full w-full rounded-lg object-cover object-center"
                                        />
                                    </div>
                                    <div
                                        class="relative rounded-lg px-6 py-20 sm:px-12 sm:py-36 lg:px-16"
                                    >
                                        <div
                                            class="relative mx-auto flex max-w-3xl flex-col items-center text-center"
                                        >
                                            <h3 class="text-3xl">
                                                The chart will show data once
                                                you have booking data.
                                            </h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="p-6" v-else>
                                    <LineChart
                                        chart-id="bookingChart"
                                        label="Booking"
                                        :data="chartBookings"
                                        :labels="chartBookingLabels"
                                    />
                                </div>
                            </div>

                            <div
                                v-if="chartCurrent === 'revenue'"
                                class="border border-base-30 rounded-xl"
                            >
                                <div
                                    class="flex items-center justify-between p-4 border-b border-base-30"
                                >
                                    <h3 class="text-xl">Revenue</h3>

                                    <!--                  <vue-date-picker-->
                                    <!--                    placeholder="Select dates"-->
                                    <!--                    :enable-time-picker="false"-->
                                    <!--                    class="w-full max-w-[150px]"-->
                                    <!--                    format="yyyy-MM-dd"-->
                                    <!--                  />-->
                                    <vue-date-picker
                                        v-if="
                                            revenueSelectedFilter === 'custom'
                                        "
                                        v-model="revenueDate"
                                        placeholder="Select dates"
                                        :enable-time-picker="false"
                                        class="w-full max-w-[300px]"
                                        format="yyyy-MM-dd"
                                        range
                                        utc
                                        @update:model-value="
                                            handleDate($event, 'revenue')
                                        "
                                    />

                                    <v-select
                                        v-model="filters.revenue_chart"
                                        :options="dateFilters"
                                        class="w-full max-w-[250px] text-sm"
                                        placeholder="Select Filter"
                                        :reduce="(date) => date.key"
                                        @update:model-value="
                                            handleDateFilter($event, 'revenue')
                                        "
                                    >
                                        <template #no-options>
                                            <span></span>
                                        </template>
                                    </v-select>
                                </div>
                                <div
                                    class="relative overflow-hidden rounded-2xl"
                                    v-if="
                                        chartBookings.every(
                                            (value) => value === 0,
                                        )
                                    "
                                >
                                    <div class="absolute inset-0 rounded-lg">
                                        <img
                                            src="/images/static/fallback_graph.jpg"
                                            alt=""
                                            class="h-full w-full rounded-lg object-cover object-center"
                                        />
                                    </div>
                                    <div
                                        class="relative rounded-lg px-6 py-20 sm:px-12 sm:py-36 lg:px-16"
                                    >
                                        <div
                                            class="relative mx-auto flex max-w-3xl flex-col items-center text-center"
                                        >
                                            <h3 class="text-3xl">
                                                The chart will show data once
                                                you have revenue data.
                                            </h3>
                                        </div>
                                    </div>
                                </div>
                                <div class="p-6" v-else>
                                    <LineChart
                                        v-if="
                                            chartRevenues.length &&
                                            chartRevenueLabels.length
                                        "
                                        chart-id="revenueChart"
                                        label="Revenue"
                                        :data="chartRevenues"
                                        :labels="chartRevenueLabels"
                                    />
                                    <div v-else class="text-center">
                                        No Data
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- table-->
                    <div class="mt-12">
                        <div class="border-b border-base-30 mb-6">
                            <nav
                                aria-label="Tabs"
                                class="-mb-px flex space-x-5"
                            >
                                <button
                                    v-for="item in chartInterval"
                                    :key="item.label"
                                    :class="[
                                        chartIntervalCurrent == item.current
                                            ? 'border-primary-100 text-primary-100'
                                            : ' border-base-30 hover:border-primary-100 hover:text-primary-100 text-base-50',
                                        'inline-flex items-center border-b text-sm px-3 pb-3 text-This is whatsm font-medium',
                                    ]"
                                    @click.prevent="
                                        toggleTableHandler(item.current)
                                    "
                                >
                                    {{ item.label }}
                                </button>
                            </nav>
                        </div>
                        <div>
                            <div
                                v-if="chartIntervalCurrent === 'upcoming'"
                                class=""
                            >
                                <div
                                    class="mt-8 border border-base-20 rounded-lg small-v-scroll overflow-x-auto overflow-y-hidden"
                                >
                                    <table class="w-full rounded-lg">
                                        <thead class="w-full">
                                            <tr
                                                class="rounded-t-2xl bg-base-10 border-b border-base-20"
                                            >
                                                <th
                                                    class="px-6 py-3 text-base-70 text-left font-medium text-sm"
                                                >
                                                    <span
                                                        class="align-middle inline-flex items-center gap-1"
                                                    >
                                                        ID
                                                    </span>
                                                </th>
                                                <th
                                                    class="px-6 py-3 whitespace-nowrap text-left text-base-70 font-medium text-sm"
                                                >
                                                    Lead Traveller
                                                </th>
                                                <th
                                                    class="px-6 py-3 text-base-70 font-medium text-sm text-left"
                                                >
                                                    Trip Name
                                                </th>
                                                <th
                                                    class="px-6 py-3 text-base-70 font-medium text-sm text-left"
                                                >
                                                    Date
                                                </th>
                                                <th
                                                    class="px-6 py-3 text-base-70 font-medium text-sm"
                                                >
                                                    Travellers
                                                </th>

                                                <th
                                                    class="px-6 py-3 text-base-70 font-medium text-sm"
                                                >
                                                    Status
                                                </th>
                                                <th
                                                    class="px-6 py-3 text-base-70 font-medium text-sm"
                                                >
                                                    Total Cost
                                                </th>
                                                <th
                                                    class="px-6 py-3 text-base-70 font-medium text-sm"
                                                ></th>
                                            </tr>
                                        </thead>
                                        <tbody class="w-full">
                                            <template
                                                v-for="(
                                                    departure, key
                                                ) in records.upcoming_departures"
                                                :key="key"
                                            >
                                                <tr
                                                    class="rounded-2xl border-b border-base-20 last:border-b-0"
                                                >
                                                    <td
                                                        class="px-6 py-4 relative font-medium text-sm text-base-100 text-left align-middle"
                                                    >
                                                        <router-link
                                                            class="align-middle text-primary-100 inline-block overflow-hidden"
                                                            :to="{
                                                                name: 'single-booking-report',
                                                                params: {
                                                                    slug: departure.slug,
                                                                },
                                                            }"
                                                            >{{
                                                                departure.booking_id
                                                            }}
                                                        </router-link>
                                                    </td>

                                                    <td
                                                        class="px-6 py-4 font-semibold whitespace-nowrap text-sm"
                                                    >
                                                        {{
                                                            departure.lead_traveller
                                                        }}
                                                    </td>

                                                    <td
                                                        class="px-6 py-4 text-sm min-w-[200px] text-base-70 overflow-hidden"
                                                    >
                                                        <span
                                                            class="line-clamp-2"
                                                        >
                                                            {{
                                                                departure.trip_name
                                                            }}
                                                        </span>
                                                    </td>
                                                    <td
                                                        class="px-6 py-4 text-sm whitespace-nowrap text-base-70"
                                                    >
                                                        {{ departure.date }}
                                                    </td>
                                                    <td
                                                        class="px-6 py-4 text-sm text-center text-base-70"
                                                    >
                                                        {{
                                                            departure.travellers
                                                        }}
                                                    </td>
                                                    <td
                                                        class="px-6 py-4 text-center text-sm"
                                                    >
                                                        <span
                                                            class="inline-block whitespace-nowrap text-xs font-medium px-3 py-0.5 rounded-2xl capitalize"
                                                            :class="
                                                                departure.status ===
                                                                'Completed'
                                                                    ? 'text-alert-green bg-[#E6F5EE]'
                                                                    : 'text-[#F79009] bg-[#FFF6EB]'
                                                            "
                                                        >
                                                            {{
                                                                departure.status
                                                            }}
                                                        </span>
                                                    </td>
                                                    <td
                                                        class="px-6 py-4 text-sm text-center whitespace-nowrap text-base-70"
                                                    >
                                                        ${{
                                                            departure.total_cost
                                                        }}
                                                    </td>
                                                    <td
                                                        class="px-6 py-4 text-center whitespace-nowrap"
                                                    >
                                                        <router-link
                                                            class="inline-block text-base-50 relative group hover:text-primary-100 cursor-pointer"
                                                            :to="{
                                                                name: 'single-booking-report',
                                                                params: {
                                                                    slug: departure.slug,
                                                                },
                                                            }"
                                                        >
                                                            <EyeSvg />
                                                            <span
                                                                class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
                                                            >
                                                                <span
                                                                    class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                                ></span>
                                                                Preview
                                                            </span>
                                                        </router-link>
                                                    </td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                    <p
                                        v-if="
                                            records &&
                                            records.upcoming_departures &&
                                            records.upcoming_departures.length >
                                                0
                                        "
                                        class="text-center p-5 border-t border-base-30"
                                    >
                                        <router-link
                                            :to="{ name: 'booking-report' }"
                                            class="text-primary-100 text-sm font-medium"
                                        >
                                            View All
                                        </router-link>
                                    </p>
                                    <p
                                        v-else
                                        class="text-center p-5 border-t border-base-30"
                                    >
                                        No booking data available.
                                    </p>
                                </div>
                            </div>

                            <div
                                v-if="chartIntervalCurrent === 'recent'"
                                class=""
                            >
                                <div
                                    class="mt-8 border border-base-20 rounded-lg small-v-scroll overflow-x-auto overflow-y-hidden"
                                >
                                    <table class="w-full rounded-lg">
                                        <thead class="w-full">
                                            <tr
                                                class="rounded-t-2xl bg-base-10 border-b border-base-20"
                                            >
                                                <th
                                                    class="px-6 py-3 text-base-70 text-left font-medium text-sm"
                                                >
                                                    <span
                                                        class="align-middle inline-flex items-center gap-1"
                                                    >
                                                        ID
                                                    </span>
                                                </th>
                                                <th
                                                    class="px-6 py-3 whitespace-nowrap text-left text-base-70 font-medium text-sm"
                                                >
                                                    Lead Traveller
                                                </th>
                                                <th
                                                    class="px-6 py-3 text-base-70 font-medium text-sm text-left"
                                                >
                                                    Trip Name
                                                </th>
                                                <th
                                                    class="px-6 py-3 text-base-70 font-medium text-sm text-left"
                                                >
                                                    Date
                                                </th>
                                                <th
                                                    class="px-6 py-3 text-base-70 font-medium text-sm"
                                                >
                                                    Travellers
                                                </th>

                                                <th
                                                    class="px-6 py-3 text-base-70 font-medium text-sm"
                                                >
                                                    Status
                                                </th>
                                                <th
                                                    class="px-6 py-3 text-base-70 font-medium text-sm"
                                                >
                                                    Total Cost
                                                </th>
                                                <th
                                                    class="px-6 py-3 text-base-70 font-medium text-sm"
                                                ></th>
                                            </tr>
                                        </thead>
                                        <tbody class="w-full">
                                            <template
                                                v-for="(
                                                    booking, key
                                                ) in records.recent_bookings"
                                                :key="key"
                                            >
                                                <tr
                                                    class="rounded-2xl border-b border-base-20 last:border-b-0"
                                                >
                                                    <td
                                                        class="px-6 py-4 relative font-medium text-sm text-base-100 text-left align-middle"
                                                    >
                                                        <router-link
                                                            class="align-middle text-primary-100 inline-block overflow-hidden"
                                                            :to="{
                                                                name: 'single-booking-report',
                                                                params: {
                                                                    slug: booking.slug,
                                                                },
                                                            }"
                                                            >{{
                                                                booking.booking_id
                                                            }}
                                                        </router-link>
                                                    </td>

                                                    <td
                                                        class="px-6 py-4 font-semibold whitespace-nowrap text-sm"
                                                    >
                                                        {{
                                                            booking.lead_traveller
                                                        }}
                                                    </td>

                                                    <td
                                                        class="px-6 py-4 text-sm min-w-[200px] text-base-70 overflow-hidden"
                                                    >
                                                        <span
                                                            class="line-clamp-2"
                                                        >
                                                            {{
                                                                booking.trip_name
                                                            }}
                                                        </span>
                                                    </td>
                                                    <td
                                                        class="px-6 py-4 text-sm whitespace-nowrap text-base-70"
                                                    >
                                                        {{ booking.date }}
                                                    </td>
                                                    <td
                                                        class="px-6 py-4 text-sm text-center text-base-70"
                                                    >
                                                        {{ booking.travellers }}
                                                    </td>
                                                    <td
                                                        class="px-6 py-4 text-center text-sm"
                                                    >
                                                        <span
                                                            class="inline-block whitespace-nowrap text-xs font-medium px-3 py-0.5 rounded-2xl capitalize"
                                                            :class="
                                                                booking.status ===
                                                                'Completed'
                                                                    ? 'text-alert-green bg-[#E6F5EE]'
                                                                    : 'text-[#F79009] bg-[#FFF6EB]'
                                                            "
                                                        >
                                                            {{ booking.status }}
                                                        </span>
                                                    </td>
                                                    <td
                                                        class="px-6 py-4 text-sm text-center whitespace-nowrap text-base-70"
                                                    >
                                                        ${{
                                                            booking.total_cost
                                                        }}
                                                    </td>
                                                    <td
                                                        class="px-6 py-4 text-center whitespace-nowrap"
                                                    >
                                                        <router-link
                                                            :to="{
                                                                name: 'single-booking-report',
                                                                params: {
                                                                    slug: booking.slug,
                                                                },
                                                            }"
                                                            class="inline-block text-base-50 relative group hover:text-primary-100 cursor-pointer"
                                                        >
                                                            <EyeSvg />
                                                            <span
                                                                class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
                                                            >
                                                                <span
                                                                    class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                                ></span>
                                                                Preview
                                                            </span>
                                                        </router-link>
                                                    </td>
                                                </tr>
                                            </template>
                                        </tbody>
                                    </table>
                                    <p
                                        v-if="
                                            records.recent_bookings.length > 0
                                        "
                                        class="text-center p-5 border-t border-base-30"
                                    >
                                        <router-link
                                            :to="{ name: 'booking-report' }"
                                            class="text-primary-100 text-sm font-medium"
                                        >
                                            View All
                                        </router-link>
                                    </p>
                                    <p
                                        v-else
                                        class="text-center p-5 border-t border-base-30"
                                    >
                                        No booking data available.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>
