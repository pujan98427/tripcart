<script setup>
import { onMounted, ref } from "vue";
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import TrendUpSvg from "@/svgs/TrendUpSvg.vue";
import VueDatePicker from "@vuepic/vue-datepicker";
import "@vuepic/vue-datepicker/dist/main.css";
import EyeSvg from "@/svgs/EyeSvg.vue";
import { fetchRecords } from "@/services/dashboard";
const chart = [
    { label: "Bookings Chart", current: "booking" },
    { label: "Revenue Chart", current: "revenue" },
];
const chartInterval = [
    { label: "Upcoming Departures", current: "upcoming" },
    { label: "Recent Bookings", current: "recent" },
];
const records = ref([]);

const fetchData = async () => {
    try {
        const response = await fetchRecords();
        records.value = await response.data.data;
    } catch (error) {
        console.error(error);
    }
};
// onMounted get data from api
onMounted(() => {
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

</script>

<template>
    <Layout>
        <Header />
        <main class="flex h-full relative">
            <AsideMenu />
            <section class="pl-[298px] flex-1 h-full relative overflow-hidden">
                <div class="max-w-[1139px] p-8 2xl:mx-auto">
                    <div class="grid gap-5 grid-cols-3">
                        <div
                            class="border border-base-30 rounded-xl p-4 gap-2 flex items-end justify-between"
                        >
                            <div class="">
                                <p class="text-sm font-medium">
                                    No. of Booking
                                </p>
                                <h2 class="text-5xl mt-4">{{ records.no_of_bookings}}</h2>
                                <p
                                    class="inline-flex item-center gap-2 text-base-60 mt-2"
                                >
                                    <span
                                        class="inline-flex items-center gap-1 text-alert-green"
                                        ><TrendUpSvg /> 40%</span
                                    >
                                    vs last month
                                </p>
                            </div>
                            <figure class="">
                                <img src="/images/trendupChart.png" alt="" />
                            </figure>
                        </div>
                        <div
                            class="border border-base-30 rounded-xl p-4 gap-2 flex items-end justify-between"
                        >
                            <div class="">
                                <p class="text-sm font-medium">
                                    Completed Tours
                                </p>
                                <h2 class="text-5xl mt-4">{{ records.completed_tours}}</h2>
                                <p
                                    class="inline-flex item-center gap-2 text-base-60 mt-2"
                                >
                                    <span
                                        class="inline-flex items-center gap-1 text-alert-red"
                                        ><TrendUpSvg /> 40%</span
                                    >
                                    vs last month
                                </p>
                            </div>
                            <figure class="">
                                <img src="/images/trenddownChart.png" alt="" />
                            </figure>
                        </div>
                        <div
                            class="border border-base-30 rounded-xl p-4 gap-2 flex items-end justify-between"
                        >
                            <div class="">
                                <p class="text-sm font-medium">Booking Value</p>
                                <h2 class="text-5xl mt-4">${{ records.booking_value}}</h2>
                                <p
                                    class="inline-flex item-center gap-2 text-base-60 mt-2"
                                >
                                    <span
                                        class="inline-flex items-center gap-1 text-alert-green"
                                        ><TrendUpSvg /> 20%</span
                                    >
                                    vs last month
                                </p>
                            </div>
                            <figure class="">
                                <img src="/images/trendupChart.png" alt="" />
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
                                        chartCurrent == item.current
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
                                class="border border-base-30 rounded-xl"
                            >
                                <div
                                    class="flex items-center justify-between p-4 border-b border-base-30"
                                >
                                    <h3 class="text-xl">Bookings</h3>

                                    <vue-date-picker
                                        placeholder="Select dates"
                                        :enable-time-picker="false"
                                        class="w-full max-w-[150px]"
                                        format="yyyy-MM-dd"
                                    />
                                </div>

                                <div class="p-6">here chart</div>
                            </div>

                            <div
                                v-if="chartCurrent === 'revenue'"
                                class="border border-base-30 rounded-xl"
                            >
                                <div
                                    class="flex items-center justify-between p-4 border-b border-base-30"
                                >
                                    <h3 class="text-xl">Revenue</h3>

                                    <vue-date-picker
                                        placeholder="Select dates"
                                        :enable-time-picker="false"
                                        class="w-full max-w-[150px]"
                                        format="yyyy-MM-dd"
                                    />
                                </div>

                                <div class="p-6">here chart</div>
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
                                    @click.prevent="toggleTableHandler(item.current)"
                                >
                                    {{ item.label }}
                                </button>
                            </nav>
                        </div>
                        <div>
                            <div v-if="chartIntervalCurrent === 'upcoming'" class="">
                                <div
                                    class="mt-8 border border-base-20 rounded-lg small-v-scroll overflow-x-auto overflow-y-hidden"
                                >
                                    <table class="w-full rounded-lg">
                                        <thead class="w-full">
                                            <tr
                                                class="rounded-t-2xl bg-base-10 border-b border-base-20"
                                            >
                                                <th
                                                    class="px-6 py-3 text-base-70 text-left font-medium text-xs"
                                                >
                                                    <span
                                                        class="align-middle inline-flex items-center gap-1"
                                                        >Booking ID
                                                    </span>
                                                </th>
                                                <th
                                                    class="px-6 py-3 border-b whitespace-nowrap text-left text-base-70 font-medium text-xs"
                                                >
                                                    Lead Traveller
                                                </th>
                                                <th
                                                    class="px-6 py-3 text-base-70 font-medium text-xs text-left"
                                                >
                                                    Trip Name
                                                </th>
                                                <th
                                                    class="px-6 py-3 text-base-70 font-medium text-xs text-left"
                                                >
                                                    Date
                                                </th>
                                                <th
                                                    class="px-6 py-3 text-base-70 font-medium text-xs"
                                                >
                                                    Travellers
                                                </th>

                                                <th
                                                    class="px-6 py-3 text-base-70 font-medium text-xs"
                                                >
                                                    Status
                                                </th>
                                                <th
                                                    class="px-6 py-3 text-base-70 font-medium text-xs"
                                                >
                                                    Total Cost
                                                </th>
                                                <th
                                                    class="px-6 py-3 text-base-70 font-medium text-xs"
                                                ></th>
                                            </tr>
                                        </thead>
                                        <tbody class="w-full">
                                            <template
                                                v-for="(departure, key) in records.upcoming_departures"
                                                :key="key"
                                            >
                                                <tr
                                                    class="rounded-2xl border-b border-light last:border-b-0"
                                                >
                                                    <td
                                                        class="px-6 py-4 relative font-medium text-sm text-base-100 text-left align-middle"
                                                    >
                                                        <router-link
                                                            class="align-middle text-primary-100 inline-block overflow-hidden"
                                                            :to="{ name: 'single-booking-report', params: { slug: departure.booking_id }}"
                                                            >{{ departure.booking_id}}
                                                        </router-link>
                                                    </td>

                                                    <td
                                                        class="px-6 py-4 font-semibold whitespace-nowrap text-sm"
                                                    >
                                                        {{ departure.lead_traveller}}
                                                    </td>

                                                    <td
                                                        class="px-6 py-4 text-sm min-w-[200px] text-base-70"
                                                    >
                                                       {{ departure.trip_name}}
                                                    </td>
                                                    <td
                                                        class="px-6 py-4 text-sm whitespace-nowrap text-base-70"
                                                    >
                                                        {{ departure.date}}
                                                    </td>
                                                    <td
                                                        class="px-6 py-4 text-sm text-center text-base-70"
                                                    >
                                                        {{ departure.travellers}}
                                                    </td>
                                                    <td
                                                        class="px-6 py-4 text-center text-sm"
                                                    >
                                                        <span
                                                            class="inline-block text-xs font-medium px-3 py-0.5 rounded-2xl capitalize"
                                                            :class="
                                                                departure.status ===
                                                                'Booked'
                                                                    ? 'text-alert-green bg-[#E6F5EE]'
                                                                    : 'text-[#F79009] bg-[#FFF6EB]'
                                                            "
                                                        >
                                                            {{ departure.status}}
                                                        </span>
                                                    </td>
                                                    <td
                                                        class="px-6 py-4 text-sm text-center whitespace-nowrap text-base-70"
                                                    >
                                                        ${{ departure.total_cost}}
                                                    </td>
                                                    <td
                                                        class="px-6 py-4 text-center whitespace-nowrap"
                                                    >

                                                        <router-link
                                                            class="inline-block text-base-50 relative group hover:text-primary-100 cursor-pointer"
                                                            :to="{ name: 'single-booking-report', params: { slug: departure.booking_id }}"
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
                                        class="text-center p-5 border-t border-base-30"
                                    >
                                        <router-link
                                            :to="{ name: 'booking-report' }"
                                            class="text-primary-100 text-sm font-medium"
                                        >
                                            View All
                                        </router-link>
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
                                                    class="px-6 py-3 text-base-70 text-left font-medium text-xs"
                                                >
                                                    <span
                                                        class="align-middle inline-flex items-center gap-1"
                                                        >Booking ID
                                                    </span>
                                                </th>
                                                <th
                                                    class="px-6 py-3 border-b whitespace-nowrap text-left text-base-70 font-medium text-xs"
                                                >
                                                    Lead Traveller
                                                </th>
                                                <th
                                                    class="px-6 py-3 text-base-70 font-medium text-xs text-left"
                                                >
                                                    Trip Name
                                                </th>
                                                <th
                                                    class="px-6 py-3 text-base-70 font-medium text-xs text-left"
                                                >
                                                    Date
                                                </th>
                                                <th
                                                    class="px-6 py-3 text-base-70 font-medium text-xs"
                                                >
                                                    Travellers
                                                </th>

                                                <th
                                                    class="px-6 py-3 text-base-70 font-medium text-xs"
                                                >
                                                    Status
                                                </th>
                                                <th
                                                    class="px-6 py-3 text-base-70 font-medium text-xs"
                                                >
                                                    Total Cost
                                                </th>
                                                <th
                                                    class="px-6 py-3 text-base-70 font-medium text-xs"
                                                ></th>
                                            </tr>
                                        </thead>
                                        <tbody class="w-full">
                                            <template
                                                v-for="(booking, key) in records.recent_bookings"
                                                :key="key"
                                            >
                                                <tr
                                                    class="rounded-2xl border-b border-light last:border-b-0"
                                                >
                                                    <td
                                                        class="px-6 py-4 relative font-medium text-sm text-base-100 text-left align-middle"
                                                    >
                                                        <router-link
                                                            class="align-middle text-primary-100 inline-block overflow-hidden"
                                                            :to="{ name: 'single-booking-report', params: { slug: booking.booking_id }}"
                                                            >{{ booking.booking_id}}
                                                        </router-link>
                                                    </td>

                                                    <td
                                                        class="px-6 py-4 font-semibold whitespace-nowrap text-sm"
                                                    >
                                                        {{ booking.lead_traveller}}
                                                    </td>

                                                    <td
                                                        class="px-6 py-4 text-sm min-w-[200px] text-base-70"
                                                    >
                                                        {{ booking.trip_name}}
                                                    </td>
                                                    <td
                                                        class="px-6 py-4 text-sm whitespace-nowrap text-base-70"
                                                    >
                                                        {{ booking.date}}
                                                    </td>
                                                    <td
                                                        class="px-6 py-4 text-sm text-center text-base-70"
                                                    >
                                                        {{ booking.travellers}}
                                                    </td>
                                                    <td
                                                        class="px-6 py-4 text-center text-sm"
                                                    >
                                                        <span
                                                            class="inline-block text-xs font-medium px-3 py-0.5 rounded-2xl capitalize"
                                                            :class="
                                                                booking.status ===
                                                                'Booked'
                                                                    ? 'text-alert-green bg-[#E6F5EE]'
                                                                    : 'text-[#F79009] bg-[#FFF6EB]'
                                                            "
                                                        >
                                                            {{ booking.status}}
                                                        </span>
                                                    </td>
                                                    <td
                                                        class="px-6 py-4 text-sm text-center whitespace-nowrap text-base-70"
                                                    >
                                                        ${{ booking.total_cost}}
                                                    </td>
                                                    <td
                                                        class="px-6 py-4 text-center whitespace-nowrap"
                                                    >
                                                        <router-link
                                                            :to="{ name: 'single-booking-report', params: { slug: booking.booking_id }}"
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
                                        class="text-center p-5 border-t border-base-30"
                                    >
                                        <router-link
                                            :to="{ name: 'booking-report' }"
                                            class="text-primary-100 text-sm font-medium"
                                        >
                                            View All
                                        </router-link>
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
