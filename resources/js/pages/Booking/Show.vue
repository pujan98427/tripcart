<script setup lang="ts">
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import { AxiosError, AxiosResponse } from "axios";
import { onMounted, ref, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import { createToaster } from "@/toast";
import { getBookingBySlug } from "@/services/booking";
import VueDatePicker from "@vuepic/vue-datepicker";
import "@vuepic/vue-datepicker/dist/main.css";
import Input from "@/components/Input.vue";
import UserSvg from "@/svgs/UserSvg.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import Button from "@/components/Button.vue";
import Api from "@/services/Api.ts";
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";

const location = useRoute();
const router = useRouter();
const toast = createToaster();

const editable = ref(false);
const nationalities = ref([]);
const add_ons = ref([]);
const honorifics = ref([
    { title: "Mr." },
    { title: "Mrs." },
    { title: "Ms." }
]);

interface PriceDetails {
    slug: string;
    quantity: number;
    label: string;
    price: number;
    cost: number;
}

interface PriceCategories {
    slug: string;
    label: string;
}
const price_details = ref<PriceDetails[]>([]);
const price_categories = ref<PriceCategories[]>([]);
interface Booking {
    trip: {
        name: string;
        duration: string;
    };
    note:string;
    date: {
        start: string;
        end: string;
        booked: string;
    };
    travelers?: {
        leader?: {
            name: string;
            email: string;
            phone: string;
            nationality: string;
            updated: string;
        };
        total: number;
        list?: [{
            honorific: string;
            name: string;
            email: string;
            phone: string;
            child: boolean;
            adult: boolean;
            dob: {
                day: number;
                month: number;
                year: number;
            };
            country: string;
        }];
    };
    payment?: {
        id: number | string;
        status: string;
        vendor: string;
        total: number;
        paid: number;
        due_amount: number;
        updated: string;
    };
}

const booking = ref<Booking>({
    trip: {
        name: "",
        duration: ""
    },
    note: "",
    date: {
        start: "",
        end: "",
        booked: ""
    },
    travelers: {
        leader: {
            name: "",
            email: "",
            phone: "",
            nationality: "",
            updated: ""
        },
        total: 0,
        list: [{
            honorific: "",
            name: "",
            email: "",
            phone: "",
            child: false,
            adult: false,
            dob: {
                day: 0,
                month: 0,
                year: 0
            },
            country: ""
        }]
    },
    payment: {
        id: "",
        status: "",
        vendor: "",
        total: 0,
        paid: 0,
        due_amount: 0,
        updated: ""
    }
});

// watch booking.value.travelers.list.length and update total travellers
watch(() => booking.value.travelers.list.length, (newVal) => {
    booking.value.travelers.total = newVal;
});


async function fetchBooking(): void {
    try {
        const response = await getBookingBySlug(location.params.slug);
        booking.value = response.data.data.booking;
        nationalities.value = response.data.data.nationalities;
        add_ons.value = response.data.data.extra_services;
        price_details.value = response.data.data.price_details;
        price_categories.value = response.data.data.price_categories;
    } catch (error) {
        toast.error(error.response.data.message);
    }
}
const route = useRoute();
const addTraveller = (): void => {
    booking.value.travelers.list.push({
        honorific: "",
        name: "",
        email: "",
        phone: "",
        child: false,
        adult: true,
        dob: {
            day: 0,
            month: 0,
            year: 0
        },
        country: ""
    });

    //update total costs and no of traveller
    booking.value.payment.total = add_ons.value.map(add_on => add_on.cost)
        .reduce((acc, cost) => acc + cost, 0);

    price_categories.value.forEach((category) => {
        Object.entries(price_details.value).forEach(entry => {
            const [key, detail] = entry;
            if (category.slug === "adult" && key === "adult") {
                price_details.value.adult.quantity = booking.value.travelers.list.filter(
                    (traveller) => traveller.adult
                ).length;
                detail.cost = detail.quantity * detail.price;
                booking.value.payment.total += (detail.quantity * detail.price);
            }
            if(category.slug === "child" && key === "child"){
                price_details.value.child.quantity = booking.value.travelers.list.filter(
                    (traveller) => traveller.child
                ).length;
                detail.cost = detail.quantity * detail.price;
                booking.value.payment.total += (detail.quantity * detail.price);
            }
        });
    });
};

onMounted(fetchBooking);

const updateBooking = (): void => {
    let payload = {booking: booking.value, price_details: price_details.value};
    Api()
        .put(`/bookings/${location.params.slug}`, payload)
        .then((response: AxiosResponse) => {
            fetchBooking();
            toast.success("Updated successfully");
        })
        .catch((error: AxiosError) => {
            toast.success("Error Occured!");
        });
};

function goBack(): void {
    router.go(-1);
}
</script>

<template>
    <Layout>
        <Header />
        <main>
            <AsideMenu />
            <section class="overflow-hidden pl-[298px]">
                <div class="max-w-[1200px]  p-8 bg-white ml-auto 2xl:mx-auto">
                    <div class="flex items-center justify-between gap-4">
                        <h2 class="text-3xl">
                            <!-- <button
                                class="group hover:text-primary-100"
                                @click="goBack"
                            >
                                <span
                                    class="inline-block text-base-50 group-hover:text-primary-100 mr-2"
                                    ><ArrowLeftSvg
                                /></span>
                                Booking #{{ location.params.slug }}
                            </button> -->
                            #{{ location.params.slug }} - {{ booking.travelers.leader.name }}
                        </h2>
                        <div class="inline-flex gap-4">
                            <Button :outline="true" @click="editable = true">Edit</Button>
                            <Button @click="updateBooking" v-show="editable">Save</Button>
                        </div>
                    </div>


                    <!-- <div class="border-t border-base-30 mt-4"></div>
                    <div class="flex flex-col lg:flex-row">
                        <div
                            class="space-y-6 lg:border-r border-base-20 py-4 lg:py-8 lg:pr-8 flex-1"
                        >
                            <h3>Trip Details:</h3>
                            <div class="flex gap-4">
                                <label class="text-base-70 basis-[128px]" for=""
                                    >Name:</label
                                >
                                <strong class="font-semibold flex-1">{{
                                    booking.trip.name
                                }}</strong>
                            </div>
                            <div class="flex gap-4">
                                <label class="text-base-70 basis-[128px]" for=""
                                    >Duration:</label
                                >
                                <strong class="font-semibold flex-1">{{
                                    booking.trip.duration
                                }}</strong>
                            </div>
                            <div class="flex gap-4">
                                <label class="text-base-70 basis-[128px]" for=""
                                    >Starts on:</label
                                >
                                <strong class="font-semibold flex-1">{{
                                    booking.date.start
                                }}</strong>
                            </div>
                            <div class="flex gap-4">
                                <label class="text-base-70 basis-[128px]" for=""
                                    >Ends on:</label
                                >
                                <strong class="font-semibold flex-1">{{
                                    booking.date.end
                                }}</strong>
                            </div>
                            <div class="flex gap-4" v-if="booking.travelers">
                                <label class="text-base-70 basis-[128px]" for=""
                                    >No. of Travellers:</label
                                >
                                <strong class="font-semibold flex-1">{{
                                    booking.travelers.total
                                }}</strong>
                            </div>
                        </div>
                        <div
                            class="space-y-6 lg:border-r border-base-20 shrink py-4 lg:py-8 lg:px-8 basis-[337px]"
                        >
                            <h3>Payment Details:</h3>
                            <div class="flex gap-4" v-if="booking?.payment">
                                <label class="text-base-70 basis-[128px]" for=""
                                    >Payment ID:</label
                                >
                                <strong
                                    class="font-semibold text-primary-100 flex-1"
                                    >{{ booking?.payment.id }}</strong
                                >
                            </div>
                            <div class="flex gap-4">
                                <label class="text-base-70 basis-[128px]" for=""
                                    >Status:</label
                                >
                                <strong class="font-semibold flex-1">{{
                                    booking?.payment?.status
                                }}</strong>
                            </div>
                            <div class="flex gap-4">
                                <label class="text-base-70 basis-[128px]" for=""
                                    >Gateway:</label
                                >
                                <strong class="font-semibold flex-1">{{
                                    booking.payment.vendor
                                }}</strong>
                            </div>
                            <div class="flex gap-4">
                                <label class="text-base-70 basis-[128px]" for=""
                                    >Total Cost:</label
                                >
                                <strong class="font-semibold flex-1"
                                    >US${{ booking.payment.total }}</strong
                                >
                            </div>
                            <div class="flex gap-4">
                                <label class="text-base-70 basis-[128px]" for=""
                                    >Paid:</label
                                >
                                <strong class="font-semibold flex-1"
                                    >US${{ booking.payment.paid }}</strong
                                >
                            </div>
                            <div class="flex gap-4">
                                <label class="text-base-70 basis-[128px]" for=""
                                    >Due Amount:</label
                                >
                                <strong class="font-semibold flex-1"
                                    >US${{ booking.payment.due_amount }}</strong
                                >
                            </div>
                            <div class="flex gap-4">
                                <label class="text-base-70 basis-[128px]" for=""
                                    >Last Updated:</label
                                >
                                <strong class="font-semibold flex-1">{{
                                    booking.payment.updated
                                }}</strong>
                            </div>
                        </div>
                        <div class="space-y-6 py-4 lg:py-8 lg:pl-8 flex-1">
                            <h3>Billing Details:</h3>
                            <div
                                class="flex gap-4"
                                v-if="booking.travelers.leader"
                            >
                                <label class="text-base-70 basis-[128px]" for=""
                                    >Full Name:</label
                                >
                                <strong class="font-semibold flex-1">{{
                                    booking.travelers.leader.name
                                }}</strong>
                            </div>
                            <div
                                class="flex gap-4"
                                v-if="booking.travelers.leader"
                            >
                                <label class="text-base-70 basis-[128px]" for=""
                                    >Email:</label
                                >
                                <strong class="font-semibold flex-1">{{
                                    booking.travelers.leader.email
                                }}</strong>
                            </div>
                            <div
                                class="flex gap-4"
                                v-if="booking.travelers.leader"
                            >
                                <label class="text-base-70 basis-[128px]" for=""
                                    >Phone:</label
                                >
                                <strong class="font-semibold flex-1">{{
                                    booking.travelers.leader.phone
                                }}</strong>
                            </div>
                            <div class="flex gap-4">
                                <label class="text-base-70 basis-[128px]" for=""
                                    >Nationality:</label
                                >
                                <strong class="font-semibold flex-1">{{
                                    booking.travelers.leader.nationality
                                }}</strong>
                            </div>
                            <div class="flex gap-4">
                                <label class="text-base-70 basis-[128px]" for=""
                                    >Last Updated:</label
                                >
                                <strong class="font-semibold flex-1">{{
                                    booking.travelers.leader.updated
                                }}</strong>
                            </div>
                        </div>
                    </div> -->

                    <div class="border-t border-base-30 mb-8 mt-6 mx-[calc(50%_-_50vw)] w-screen"></div>
                    <div class="flex gap-8">
                        <div class="flex-1">
                            <h3 class="text-xl  mb-6">{{ booking.trip.name }} - {{ booking.trip.duration }}</h3>
                            <form action="  ">
                                <div class="grid gap-4 grid-cols-3">
                                    <div class="">
                                        <label
                                            for="name"
                                            class="text-base-90 text-sm font-medium"
                                        >Booked Date</label
                                        >
                                        <vue-date-picker
                                            placeholder="select booking dates"
                                            :enable-time-picker="false"
                                            class="w-full mt-1.5"
                                            format="yyyy-MM-dd"
                                            :readonly="!editable"
                                            v-model="booking.date.booked"
                                        />
                                    </div>

                                    <div class="">
                                        <label
                                            for="name"
                                            class="text-base-90 text-sm font-medium"
                                        >Start Date</label
                                        >
                                        <vue-date-picker
                                            placeholder="select start dates"
                                            :enable-time-picker="false"
                                            class="w-full mt-1.5"
                                            v-model="booking.date.start"
                                            format="yyyy-MM-dd"
                                            utc
                                            :readonly="!editable"
                                        />
                                    </div>

                                    <div class="">
                                        <label
                                            for="name"
                                            class="text-base-90 text-sm font-medium"
                                        >End Date</label
                                        >
                                        <vue-date-picker
                                            placeholder="select end dates"
                                            :enable-time-picker="false"
                                            class="w-full mt-1.5"
                                            v-model="booking.date.end"
                                            format="yyyy-MM-dd"
                                            :readonly="!editable"
                                        />
                                    </div>
                                    <div class="">
                                        <label
                                            for="name"
                                            class="text-base-90 text-sm font-medium"
                                        >No. of Travellers</label
                                        >
                                        <div class="relative mt-1.5">
                                            <Input
                                                type="number"
                                                class="pl-10"
                                                v-model="booking.travelers.total"
                                                placeholder="No. of Travellers"
                                                readonly
                                            />
                                            <span
                                                class="text-base-30 absolute left-3.5 top-3"
                                            ><UserSvg
                                            /></span>
                                        </div>
                                    </div>
                                </div>
                            </form>
                            <!-- Traveller(s) Details -->

                            <div class="mt-12">
                                <h3 class="text-xl">Traveller(s) Details</h3>
                                <div class="border-b border-base-30 mt-4 mb-6"></div>
                                <div class="space-y-6">
                                    <template v-for="(traveller, index) in booking.travelers.list">
                                        <h4 class="mt-6 text-lg">Traveller {{ index + 1
                                            }}({{ index == 0 ? "Lead Traveller" : (traveller.child ? "Child" : "Adult") }})</h4>
                                        <div class="">

                                            <label class="font-semibold"
                                            >Full Name
                                                <span class="text-alert-red">*</span></label
                                            >
                                            <div class="flex gap-4 items-center mt-3">
                                                <v-select
                                                    v-model="traveller.honorific"
                                                    :options="honorifics"
                                                    class="min-w-[147px] nationality"
                                                    label="title"
                                                    :reduce="(honorific) => honorific.title"
                                                    :disabled="!editable"
                                                >
                                                    <template #no-options>
                                                        <span>Select Title</span>
                                                    </template>
                                                </v-select>
                                                <Input
                                                    placeholder="Full Name"
                                                    type="text"
                                                    class="min-h-[56px]"
                                                    v-model="traveller.name"
                                                    :readonly="!editable"
                                                />
                                            </div>
                                        </div>
                                        <div
                                            v-if="traveller.email"
                                            class="flex gap-4 md:gap-6 flex-col md:flex-row"
                                        >
                                            <div class="space-y-3 flex-1">
                                                <label class="font-semibold"
                                                >Email Address
                                                    <span class="text-alert-red">*</span></label
                                                >
                                                <Input
                                                    placeholder="Email Address"
                                                    type="email"
                                                    class="min-h-[56px]"
                                                    v-model="traveller.email"
                                                    :readonly="!editable"
                                                />
                                            </div>
                                            <div class="space-y-3 flex-1">
                                                <label class="font-semibold"
                                                >Phone Number
                                                    <span class="text-alert-red">*</span></label
                                                >
                                                <Input
                                                    placeholder="Phone Number"
                                                    type="email"
                                                    class="min-h-[56px]"
                                                    v-model="traveller.phone"
                                                    :readonly="!editable"
                                                />
                                            </div>
                                        </div>
                                        <div class="flex gap-6 flex-col md:flex-row">
                                            <div class="space-y-3 flex-1">
                                                <label class="font-semibold"
                                                >Date of Birth
                                                    <span class="text-alert-red">*</span></label
                                                >
                                                <div class="flex gap-4 items-center mt-3">
                                                    <Input
                                                        placeholder="DD"
                                                        type="number"
                                                        class="min-h-[56px]"
                                                        v-model="traveller.dob.day"
                                                        :readonly="!editable"
                                                    />
                                                    <Input
                                                        placeholder="MM"
                                                        type="number"
                                                        class="min-h-[56px]"
                                                        v-model="traveller.dob.month"
                                                        :readonly="!editable"
                                                    />
                                                    <Input
                                                        placeholder="YYYY"
                                                        type="number"
                                                        class="min-h-[56px]"
                                                        v-model="traveller.dob.year"
                                                        :readonly="!editable"
                                                    />
                                                </div>
                                            </div>

                                            <div class="space-y-3 flex-1">
                                                <label class="font-semibold"
                                                >Nationality
                                                    <span class="text-alert-red">*</span></label
                                                >

                                                <v-select
                                                    v-model="traveller.country"
                                                    :options="nationalities"
                                                    class="w-full nationality"
                                                    label="Select Filter"
                                                    :disabled="!editable"
                                                >
                                                    <template #no-options>
                                                        <span>Select Nationality</span>
                                                    </template>
                                                </v-select>

                                            </div>
                                        </div>
                                    </template>
                                    <div class="" v-if="editable">
                                        <button
                                            @click="addTraveller"
                                            class="inline-flex items-center  gap-1 border-b border-primary-100 text-sm font-normal text-primary-100 hover:text-primary-100/90 hover:pb-0.5">
                                            <span class="">
                                                <AddSvg />
                                            </span>
                                            Add New Traveller
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <!-- Add-ons Details -->
                            <div class="mt-12">
                                <h3 class="text-xl">Add-ons Details</h3>

                                <div
                                    class="mt-8 border border-base-20 rounded-lg small-v-scroll overflow-x-auto overflow-y-hidden"
                                >
                                    <table class="w-full rounded-lg">
                                        <thead class="w-full">
                                        <tr
                                            class="rounded-t-2xl bg-base-10 border-b border-base-20"
                                        >


                                            <th
                                                class="px-6 py-3 text-base-70 font-medium text-xs text-center"
                                            >
                                                S.N
                                            </th>
                                            <th
                                                class="px-6 py-3 text-base-70 font-medium text-xs text-left"
                                            >
                                                Add-on
                                            </th>
                                            <th
                                                class="px-6 py-3 text-base-70 font-medium text-sm w-[130px]"
                                            >
                                                Cost
                                            </th>


                                        </tr>
                                        </thead>
                                        <tbody class="w-full">
                                        <template v-for="(add_on, index) in add_ons">
                                            <tr
                                                class="rounded-2xl border-b border-light last:border-b-0"
                                            >
                                                <td
                                                    class="px-6 py-4 font-medium whitespace-nowrap text-sm text-base-90 w-[72px]"
                                                >
                                                    {{ index + 1}}.
                                                </td>

                                                <td
                                                    class="px-6 py-4 text-sm min-w-[200px] text-base-100"
                                                >
                                                    {{ add_on.title}}
                                                </td>

                                                <td
                                                    class="px-6 py-4 text-sm text-center text-base-70 "
                                                >
                                                    {{ add_on.cost}}
                                                </td>

                                            </tr>
                                        </template>
                                        </tbody>
                                    </table>

                                </div>
                            </div>
                            <!-- Payment Details -->

                            <div class="mt-12">
                                <h3 class="text-xl">Payment Details</h3>
                                <div class="border-b border-base-30 mt-4 mb-6"></div>
                                <div class="">

                                    <div
                                        class="flex gap-4 md:gap-6 flex-col md:flex-row "
                                    >
                                        <div class="space-y-1.5 flex-1">
                                            <label class="font-semibold"
                                            >Payment Gateway
                                            </label
                                            >
                                            <Input
                                                placeholder="Stripe"
                                                type="text"
                                                class="min-h-[56px]"
                                                v-model="booking.payment.vendor"
                                                readonly
                                            />
                                        </div>
                                        <div class="space-y-1.5 flex-1">
                                            <label class="font-semibold"
                                            >Total Amount
                                            </label
                                            >
                                            <Input
                                                placeholder="$6000"
                                                type="number"
                                                class="min-h-[56px]"
                                                v-model="booking.payment.total"
                                                readonly
                                            />
                                        </div>
                                    </div>
                                    <div class="space-y-4 mt-12">
                                        <label class="font-semibold text-xl"
                                        >Notes
                                        </label
                                        >
                                        <textarea v-autoResize rows="2"
                                                  v-model="booking.note"
                                                  :readonly="!editable"
                                                  class="mt-1.5 w-full border border-base-30 min-h-[180px] text-sm rounded-lg shadow-1 py-2.5 px-4"
                                                  placeholder="Enter your notes here..."></textarea>
                                    </div>

                                </div>


                            </div>

                        </div>
                        <div class="">
                            <div
                                class="bg-primary-10 max-w-[352px] w-full rounded-lg p-6"
                            >
                                <h4 class="text-lg text-base-90">Booking Summary</h4>
                                <div class="my-4 border-base-30 border-b"></div>
                                <div class="space-y-3">
                                    <div
                                        class="flex text-sm justify-between gap-3"
                                    >
                                        <label class="basis-[135px]"
                                        >Duration:</label
                                        >
                                        <strong class="flex-1">
                                            {{ booking.trip.duration}}</strong
                                        >
                                    </div>
                                    <div
                                        class="flex text-sm justify-between gap-3"
                                    >
                                        <label class="basis-[135px]"
                                        >Starts on:</label
                                        >
                                        <strong class="flex-1 ">
                                            Kathmandu, Nepal {{ booking.date.start}}</strong
                                        >
                                    </div>
                                    <div
                                        class="flex text-sm justify-between gap-3"
                                    >
                                        <label class="basis-[135px]"
                                        >Ends on:</label
                                        >
                                        <strong class="flex-1 ">
                                            Kathmandu, Nepal {{ booking.date.end}}</strong
                                        >
                                    </div>
                                    <div
                                        class="flex text-sm justify-between gap-3"
                                    >
                                        <label class="basis-[135px]"
                                        >No. of Travellers:</label
                                        >
                                        <strong
                                            class="flex-1"

                                        >
                                            {{ booking.travelers.total}}</strong
                                        >
                                    </div>
                                </div>
                                <div class="my-6 border-base-30 border-b"></div>
                                <h4 class="text-lg text-base-90">Price Details</h4>

                                <div class="space-y-4 mt-4">
                                    <div
                                        v-for="detail in price_details"
                                        class="flex text-sm justify-between gap-3"
                                    >
                                        <div class="basis-[190px]">
                                            <label class="block "
                                            >{{ detail.slug == "adult" ? "Base Price" : "Single Supplement"}}</label
                                            >
                                            <span class="text-base-70 ">{{ detail.quantity}} Travellers ({{ detail.label}}) x ${{detail.price}} </span>
                                        </div>
                                        <strong class="flex-1 text-right">
                                            ${{ detail.cost}}</strong
                                        >
                                    </div>
                                    <!--                  <div-->
                                    <!--                    class="flex text-sm justify-between gap-3"-->
                                    <!--                  >-->
                                    <!--                    <div class="basis-[190px]">-->
                                    <!--                      <label class="block "-->
                                    <!--                      >Single Supplement</label-->
                                    <!--                      >-->
                                    <!--                      <span class="text-base-70 ">2 Travellers (Child) x $2,500 </span>-->

                                    <!--                    </div>-->
                                    <!--                    <strong class="flex-1 text-right">-->
                                    <!--                      $2,240</strong-->
                                    <!--                    >-->
                                    <!--                  </div>-->
                                    <div class="border-b border-base-30 mt-6 mb-4"></div>
                                    <div
                                        class="flex text-sm justify-between gap-3"
                                    >
                                        <strong class="basis-[135px] text-lg font-semibold"
                                        >Total Price</strong
                                        >
                                        <strong class="flex-1 text-xl text-right">
                                            US$ {{ booking.payment.total}}</strong
                                        >
                                    </div>
                                    <div class="border-b border-base-30 my-6"></div>
                                    <div
                                        class="flex  justify-between gap-3"
                                    >
                                        <strong class="basis-[135px]"
                                        >Deposit Today:</strong
                                        >
                                        <strong class="flex-1 text-right">
                                            US$ 0</strong
                                        >
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>
<style lang="scss">
.nationality.vs--searchable .vs__dropdown-toggle {
    @apply min-h-[56px]
}
</style>
