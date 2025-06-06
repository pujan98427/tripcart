<script setup lang="ts">
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import { onMounted, ref, watch } from "vue";
import {
    getUserPaymentGateways,
} from "@/services/payment";
import { bookingFeeData } from "@/services/payment";
import { saveManualBooking, getNationalities } from "@/services/booking";
import VueDatePicker from "@vuepic/vue-datepicker";
import "@vuepic/vue-datepicker/dist/main.css";
import Input from "@/components/Input.vue";
import UserSvg from "@/svgs/UserSvg.vue";
import Button from "@/components/Button.vue";
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import ValidationError from "@/components/ValidationError.vue";
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
import { useAuthStore } from "@/store/useAuthStore.ts";
import { useAccountStore } from "@/store/account.store.ts";
import { useSeoStore } from "@/store/seo.store.ts";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import { fetchBasicTours } from "@/services/trip";
import { useRouter } from "vue-router";
import { createToaster } from "@/toast";

const accountStore = useAccountStore();
const authStore = useAuthStore();
const seoStore = useSeoStore();

const router = useRouter();
const toast = createToaster();
const nationalities = ref([]);
const booking_fee = ref<BookingFee>({});
const currency = accountStore.companyProfile.currency ?? authStore.user.currency;
const honorifics = ref([{ title: "Mr." }, { title: "Mrs." }, { title: "Ms." }]);
const trips = ref([]);
const paymentGateways = ref([]);

interface BookingFee {
    booking_fee_percentage: number;
    booking_fee_label: string;
    show_booking_fee: boolean;
    booking_fee_tooltip: string;
}

interface Booking {
    trip: {
        name: string;
        slug: string;
        duration: number;
    };
    note: string;
    booking_fee: number;
    customer_note: string,
    status: string;
    date: {
        start: string;
        end: string;
        booked: string;
    };
    travelers?: {
        total: number;
        price_per_traveller: number;
        list?: [
            {
                leader?: boolean;
                honorific: string;
                name: string;
                first_name: string;
                last_name: string;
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
                category: string;
            },
        ];
    };
    payment?: {
        vendor: string;
        total: number;
    };
}

interface BookingValidationErrors {
    trip?: {
        name?: string[];
        slug?: string[];
        duration?: string[];
    };
    note?: string[];
    customer_note?: string[];
    status?: string[];
    date?: {
        start?: string[];
        end?: string[];
        booked?: string[];
    };
    travelers?: {
        total?: string[];
        price_per_traveller?: string[];
        list?: Array<{
            leader?: string[];
            honorific?: string[];
            name?: string[];
            first_name?: string[];
            last_name?: string[];
            email?: string[];
            phone?: string[];
            child?: string[];
            adult?: string[];
            dob?: {
                day?: string[];
                month?: string[];
                year?: string[];
            };
            country?: string[];
            category?: string[];
        }>;
    };
    payment?: {
        vendor?: string[];
        total?: string[];
    };
    add_ons?: {
        title?: string[];
        quantity?: string[];
        cost?: string[];
    };
    rooms?: {
        title?: string[];
        quantity?: string[];
        cost?: string[];
    };
}

const statusOptions = ref(["Completed", "Pending", "Partial Paid"]);

const bookingForm = ref<Booking>({
    trip: {
        name: "",
        slug: "",
        duration: null,
    },
    booking_fee: 0,
    note: "",
    customer_note: "",
    status: "Completed",
    date: {
        start: "",
        end: "",
        booked: ""
    },
    travelers: {
        total: 1,
        price_per_traveller: null,
        list: [
            {
                leader: true,
                honorific: "",
                name: "",
                first_name: "",
                last_name: "",
                email: "",
                phone: "",
                child: false,
                adult: true,
                dob: {
                    day: null,
                    month: null,
                    year: null
                },
                country: "",
                category: ""
            }
        ]
    },
    payment: {
        vendor: "",
        total: null,
    },
});

const bookingFormValidationError = ref<BookingValidationErrors>({});

interface Service {
    title: string;
    quantity: number;
    cost: number;
}

const add_ons = ref<Service[]>([
    {
        title: "",
        quantity: null,
        cost: null
    }
]);

const rooms = ref<Service[]>([
    {
        title: "",
        quantity: null,
        cost: null,
    }
]);


watch(
    () => bookingForm.value.travelers.total,
    (newVal) => {
        if(bookingForm.value.travelers?.list.length != newVal) {
            addTraveller(newVal);
            calculateTotal();
        }
    }
);

watch(
    [
        () => bookingForm.value.travelers?.price_per_traveller,
        () => bookingForm.value.travelers?.total
    ],
    () => {
        calculateTotal();
    }
);

const calculateTotal = () => {
    // travellers total
    let travellers_total = bookingForm.value.travelers.price_per_traveller * bookingForm.value.travelers.total;
    
    // add_ons total
    let add_ons_total = 0;
    if(add_ons.value.length > 0 && add_ons.value.some(add_on => add_on.cost && add_on.quantity)) {
        add_ons.value.forEach((add_on) => {
            add_ons_total += add_on.quantity * add_on.cost;
        });
    }

    // rooms total
    let rooms_total = 0;
    if(rooms.value.length > 0 && rooms.value.some(room => room.cost && room.quantity)) {
        rooms.value.forEach((room) => {
            rooms_total += room.quantity * room.cost;
        });
    }

    let total_cost = travellers_total + add_ons_total + rooms_total;
    
    // booking fee
    if(total_cost > 0) {
        if(booking_fee.value && booking_fee.value.show_booking_fee && booking_fee.value.booking_fee_percentage > 0) {
            bookingForm.value.booking_fee = ((booking_fee.value.booking_fee_percentage * total_cost) / 100);
        }
        bookingForm.value.payment.total = total_cost + bookingForm.value.booking_fee;
    }
}

const fetchTours = async () => {
    trips.value = [];
    try {
        const response = await fetchBasicTours();
        if (response.data.status == "success") {
            trips.value = response.data.data;
        }
    } catch (error) {
        trips.value = [];
    }
};

const fetchPaymentGateways = async () => {
    paymentGateways.value = [];
    try {
        const response = await getUserPaymentGateways();
        if (response.data.status == "success") {
            paymentGateways.value = response.data.data;
        }
    } catch (error) {
        paymentGateways.value = [];
    }
};

const fetchNationalities = async () => {
    try {
        const response = await getNationalities();
        if (response.data.status == "success") {
            nationalities.value = response.data.data;
        }
    } catch (error) {
        nationalities.value = [];
    }
}

const addTraveller = (count: number): void => {
    bookingForm.value.travelers.list = [];
    for(let i = 0; i < count; i++) {
        bookingForm.value.travelers.list.push({
            leader: i == 0 ? true : false,
            honorific: "",
            name: "",
            first_name: "",
            last_name: "",
            email: "",
            phone: "",
            child: false,
            adult: true,
            dob: {
                day: null,
                month: null,
                year: null
            },
            country: "",
            category: ""
        });
    }

};

onMounted(() => {
    fetchTours();
    fetchPaymentGateways();
    fetchNationalities();
    fetchBookingFee();
    seoStore.dispatchGetSeoData();
});


function __formatLocalDate(selectedDate: string): string {
    const date = new Date(selectedDate);

    return `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(
        2,
        "0"
    )}-${String(date.getDate()).padStart(2, "0")}`;
}

function handleDate(date, type): void {
    if (date === null) return;
    bookingForm.value.date[type] = __formatLocalDate(date);
}

const addRow = (type: string) => {
    if(type == "add_on") {
        add_ons.value.push({
            title: "",
            quantity: null,
            cost: null
        });
    }else {
        rooms.value.push({
            title: "",
            quantity: null,
            cost: null
        });
    }
}

const deleteRow = (type: string, index: number) => {
    if(type == "add_on") {
        add_ons.value.splice(index, 1);
    }else {
        rooms.value.splice(index, 1);
    }
}

const saveBooking = async () => {
    try {
        const response = await saveManualBooking(bookingForm.value, add_ons.value, rooms.value);
        if(response.data.status == "success") {
            toast.success("Booking saved successfully");
            bookingFormValidationError.value = {};
            router.push({ name: 'booking-report' });
        }
    } catch (error) {
        bookingFormValidationError.value = error.response.data.errors;
        toast.error("Unable to save booking");
    }
}

const fetchBookingFee = async (): void => {
    try {
        if(authStore.user.plansAndUsages.booking_fee) {
            const bookingFeeResponse = await bookingFeeData();
            booking_fee.value = bookingFeeResponse?.data?.data;
            calculateTotal();
        }
    } catch (error) {
    }
};


</script>

<template>
    <Layout>
        <Header />
        <main>
            <AsideMenu />
            <section class=" pl-[282px] ">
                <div class="bg-white pb-6">
                    <div class="pt-6 bg-white sticky top-[60px] z-20">
                        <div class=" max-w-[1139px] px-8 max-laptop-xl:pr-14 mx-auto flex items-center justify-between gap-4">
                            <div class="flex items-center">
                                <router-link
                                    :to="{ name: 'booking-report' }"
                                    class="hover:text-primary-100 border-r border-base-30 mr-4 pr-4"
                                >
                                    <ArrowLeftSvg />
                                </router-link>
                                <h2 class="text-3xl">
                                    {{ bookingForm.travelers?.list.length > 0 && (bookingForm.travelers?.list[0].first_name || bookingForm.travelers?.list[0].last_name )? bookingForm.travelers?.list[0].honorific + ' ' +bookingForm.travelers?.list[0].first_name + ' ' + bookingForm.travelers?.list[0].last_name : 'Booking' }}
                                </h2>
                            </div>
                         
                        </div>
                        <div
                            class="border-t border-base-30 mb-8 mt-4 "
                        ></div>
                    </div>
                    <div class="max-w-[1139px] mx-auto  pl-8 pr-16 laptop-md:pr-[92px]">
                        <div class="flex flex-col xl:flex-row   gap-8">
                            <div class="flex-1">
                             
                                <form action="  ">
                                    <div class="">
                                        <h4
                                            for="name"
                                            class="text-base-100 text-lg "
                                        >Choose Tour</h4
                                        >
                                        <v-select
                                            :options="trips"
                                            label="name"
                                            v-model="
                                                bookingForm.trip
                                            "
                                            :clearable="false"
                                            class=" text-sm mt-1.5"
                                            placeholder="Select Tour"
                                            required
                                        >
                                            <template #no-options>
                                                <span></span>
                                            </template>
                                        </v-select>
                                        <ValidationError
                                            :errors="
                                                bookingFormValidationError[
                                                    'booking.trip.slug'
                                                ]
                                            "
                                        />
                                    </div>
                                    <div class="border-b border-base-20 my-6"></div>
                                    <div class="grid gap-4 grid-cols-2 md:grid-cols-3 ">
                                        <div class="">
                                            <label
                                                for="name"
                                                class="text-base-90 text-sm font-medium"
                                            >Booked Date</label
                                            >
                                            <vue-date-picker
                                                placeholder="Select booking dates"
                                                :enable-time-picker="false"
                                                class="w-full mt-1.5 "
                                                format="yyyy-MM-dd"
                                                v-model="bookingForm.date.booked"
                                                @update:model-value="
                                                    handleDate($event, 'booked')
                                                "
                                            />
                                            <ValidationError
                                                :errors="
                                                    bookingFormValidationError[
                                                        'booking.date.booked'
                                                    ]
                                                "
                                            />
                                        </div>

                                        <div class="">
                                            <label
                                                for="name"
                                                class="text-base-90 text-sm font-medium"
                                            >Start Date</label
                                            >
                                            <vue-date-picker
                                                placeholder="Select start dates"
                                                :enable-time-picker="false"
                                                class="w-full mt-1.5"
                                                v-model="bookingForm.date.start"
                                                format="yyyy-MM-dd"
                                                @update:model-value="
                                                    handleDate($event, 'start')
                                                "
                                            />
                                            <ValidationError
                                                :errors="
                                                    bookingFormValidationError[
                                                        'booking.date.start'
                                                    ]
                                                "
                                            />
                                        </div>

                                        <div class="">
                                            <label
                                                for="name"
                                                class="text-base-90 text-sm font-medium"
                                            >End Date</label
                                            >
                                            <vue-date-picker
                                                placeholder="Select end dates"
                                                :enable-time-picker="false"
                                                class="w-full mt-1.5"
                                                v-model="bookingForm.date.end"
                                                format="yyyy-MM-dd"
                                                :min-date="bookingForm.date.start"
                                                @update:model-value="
                                                    handleDate($event, 'end')
                                                "
                                            />
                                            <ValidationError
                                                :errors="
                                                    bookingFormValidationError[
                                                        'booking.date.end'
                                                    ]
                                                "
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
                                                    v-model="
                                                        bookingForm.travelers.total
                                                    "
                                                    placeholder="No. of Travellers"
                                                    min="1"
                                                />
                                                <span
                                                    class="text-base-30 absolute left-3.5 top-3"
                                                ><UserSvg
                                                /></span>
                                                <ValidationError
                                                    :errors="
                                                        bookingFormValidationError[
                                                            'booking.travelers.total'
                                                        ]
                                                    "
                                                />
                                            </div>
                                        </div>
                                        <div class="">
                                            <label
                                                for="name"
                                                class="text-base-90 text-sm font-medium"
                                            >Price Per Traveller</label
                                            >
                                            <div class="flex mt-1.5">
                                                <div
                                                    class="flex items-center gap-1.5  pl-1 rounded border border-base-30"
                                                >
                                                    <span
                                                        class="flex items-center text-base-100 whitespace-nowrap py-[10px] px-3  rounded-sm bg-base-20 text-[13px] font-medium"
                                                        >{{ currency }}</span
                                                    >
                                                    <Input
                                                        v-model="
                                                            bookingForm.travelers.price_per_traveller
                                                        "
                                                        placeholder="$100"
                                                        class="w-full min-h-[45px] border-transparent "
                                                        type="number"
                                                        min="1"
                                                    />
                                                </div>
                                            </div>
                                            <ValidationError
                                                :errors="
                                                    bookingFormValidationError[
                                                        'booking.travelers.price_per_traveller'
                                                    ]
                                                "
                                            />
                                        </div>
                                    </div>
                                </form>
                                <!-- Traveller(s) Details -->

                                <div class="mt-8">
                                    <h3 class="text-xl">Traveller(s) Details</h3>
                                    <div
                                        class="border-b border-base-30 mt-4 mb-6"
                                    ></div>
                                    <div class="space-y-6">
                                        <template
                                            v-for="(traveller, index) in bookingForm
                                                .travelers.list"
                                        >
                                            <h4 class="mt-6 text-lg">
                                                Traveller {{ index + 1 }}
                                                <template
                                                    v-if="!traveller.is_newly_added"
                                                >{{ index == 0 ? "(Lead Traveller)" : "" }}</template>
                                            </h4>
                                            <div class="">
                                                <label class="font-semibold">
                                                    Full Name<span
                                                    class="text-alert-red"
                                                >*</span
                                                >
                                                </label>
                                                <div
                                                    class="flex gap-4 md:flex-row flex-col md:items-center mt-3"
                                                >
                                                    <div class="self-start">
                                                        <v-select
                                                            v-model="
                                                                traveller.honorific
                                                            "
                                                            :options="honorifics"
                                                            class="min-w-[147px] nationality"
                                                            label="title"
                                                            :reduce="
                                                                (honorific) =>
                                                                    honorific.title
                                                            "
                                                        >
                                                            <template #no-options>
                                                                <span
                                                                >Select
                                                                    Title</span
                                                                >
                                                            </template>
                                                        </v-select>
                                                        <ValidationError
                                                            :errors="
                                                                bookingFormValidationError[
                                                                    `booking.travelers.list.${index}.honorific`
                                                                ]
                                                            "
                                                        />
                                                    </div>

                                                    <div class="flex-1">
                                                        <Input
                                                            placeholder="First Name"
                                                            type="text"
                                                            class="min-h-[56px]"
                                                            v-model="
                                                                traveller.first_name
                                                            "
                                                        />
                                                        <ValidationError
                                                            :errors="
                                                                bookingFormValidationError[
                                                                    `booking.travelers.list.${index}.first_name`
                                                                ]
                                                            "
                                                        />
                                                    </div>
                                                    <div class="flex-1">
                                                        <Input
                                                            placeholder="Last Name"
                                                            type="text"
                                                            class="min-h-[56px]"
                                                            v-model="
                                                                traveller.last_name
                                                            "
                                                        />
                                                        <ValidationError
                                                            :errors="
                                                                bookingFormValidationError[
                                                                    `booking.travelers.list.${index}.last_name`
                                                                ]
                                                            "
                                                        />
                                                    </div>
                                                </div>
                                            </div>
                                            <div
                                                v-if="index == 0"
                                                class="flex gap-4 md:gap-6 flex-col md:flex-row"
                                            >
                                                <div class="space-y-3 flex-1">
                                                    <label class="font-semibold"
                                                    >Email Address
                                                        <span class="text-alert-red"
                                                        >*</span
                                                        ></label
                                                    >
                                                    <Input
                                                        placeholder="Email Address"
                                                        type="email"
                                                        class="min-h-[56px]"
                                                        v-model="traveller.email"
                                                    />
                                                    <ValidationError
                                                        :errors="
                                                            bookingFormValidationError[
                                                                `booking.travelers.list.${index}.email`
                                                            ]
                                                        "
                                                    />
                                                </div>
                                                <div class="space-y-3 flex-1">
                                                    <label class="font-semibold"
                                                    >Phone Number
                                                        <span class="text-alert-red"
                                                        >*</span
                                                        ></label
                                                    >
                                                    <Input
                                                        placeholder="Phone Number"
                                                        type="tel"
                                                        class="min-h-[56px]"
                                                        v-model="traveller.phone"
                                                    />
                                                    <ValidationError
                                                        :errors="
                                                            bookingFormValidationError[
                                                                `booking.travelers.list.${index}.phone`
                                                            ]
                                                        "
                                                    />
                                                </div>
                                            </div>
                                            <div
                                                class="flex gap-6 flex-col md:flex-row"
                                            >
                                                <div class="space-y-3 flex-1">
                                                    <label class="font-semibold"
                                                    >Date of Birth
                                                        <span class="text-alert-red"
                                                        >*</span
                                                        ></label
                                                    >
                                                    <div
                                                        class="flex gap-4 items-center mt-3"
                                                    >
                                                        <Input
                                                            placeholder="DD"
                                                            type="number"
                                                            class="min-h-[56px]"
                                                            v-model="
                                                                traveller.dob.day
                                                            "
                                                        />

                                                        <Input
                                                            placeholder="MM"
                                                            type="number"
                                                            class="min-h-[56px]"
                                                            v-model="
                                                                traveller.dob.month
                                                            "
                                                        />

                                                        <Input
                                                            placeholder="YYYY"
                                                            type="number"
                                                            class="min-h-[56px]"
                                                            v-model="
                                                                traveller.dob.year
                                                            "
                                                        />
                                                    </div>
                                                    <ValidationError
                                                        :errors="
                                                            bookingFormValidationError[
                                                                `booking.travelers.list.${index}.dob.year`
                                                            ]
                                                        "
                                                    />
                                                    <ValidationError
                                                        :errors="
                                                            bookingFormValidationError[
                                                                `booking.travelers.list.${index}.dob.month`
                                                            ]
                                                        "
                                                    />
                                                    <ValidationError
                                                        :errors="
                                                            bookingFormValidationError[
                                                                `booking.travelers.list.${index}.dob.day`
                                                            ]
                                                        "
                                                    />
                                                </div>

                                                <div class="space-y-3 flex-1">
                                                    <label class="font-semibold"
                                                    >Nationality
                                                        <span class="text-alert-red"
                                                        >*</span
                                                        ></label
                                                    >

                                                    <v-select
                                                        v-model="traveller.country"
                                                        :options="nationalities"
                                                        class="w-full nationality"
                                                        placeholder="Select Nationality"
                                                        label="Select Filter"
                                                    >
                                                        <template #no-options>
                                                            <span
                                                            >Select
                                                                Nationality</span
                                                            >
                                                        </template>
                                                    </v-select>
                                                    <ValidationError
                                                        :errors="
                                                            bookingFormValidationError[
                                                                `booking.travelers.list.${index}.country`
                                                            ]
                                                        "
                                                    />
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>

                                <!-- Add-ons Details -->
                                <div class="mt-8">
                                    <h3 class="text-xl">Add-ons Details</h3>
                                   
                                    <div
                                        class="mt-6 border border-base-20 rounded-lg small-v-scroll overflow-x-auto overflow-y-hidden"
                                    >
                                        <table class="w-full rounded-lg">
                                            <thead class="w-full">
                                            <tr
                                                class="rounded-t-2xl bg-base-10 border-b border-base-20"
                                            >
                                                <th
                                                    class="px-4 py-3 text-base-70 font-medium text-sm text-center"
                                                >
                                                    S.N
                                                </th>
                                                <th
                                                    class="px-4 py-3 text-base-70 font-medium text-sm text-left"
                                                >
                                                    Add-on
                                                </th>
                                                <th
                                                    class="px-4 py-3 text-base-70 font-medium text-sm text-left"
                                                >
                                                    Qty
                                                </th>
                                                <th
                                                    class="px-4 py-3 text-base-70 font-medium text-sm w-[130px]"
                                                >
                                                    Cost
                                                </th>
                                                <th
                                                    class="px-4 py-3 text-base-70 font-medium text-sm w-[130px]"
                                                >
                                                    Action
                                                </th>
                                            </tr>
                                            </thead>
                                            <tbody class="w-full" v-if="add_ons.length > 0">
                                            <template
                                                v-for="(
                                                        add_on, index
                                                    ) in add_ons"
                                                :key="index"
                                            >
                                                <tr
                                                    class="even:bg-base-10  odd:rounded-lg rounded-2xl border-b border-base-20 last:border-b-0"
                                                >
                                                    <td
                                                        class="px-4 py-4 font-medium whitespace-nowrap text-sm text-center text-base-90 w-40px] align-top"
                                                    >
                                                        <span class="block mt-[18px]">{{ index + 1 }}.</span>
                                                    </td>

                                                    <td
                                                        class="px-4 py-4  min-w-[200px] w-full text-base-100 align-top"
                                                    >
                                                        <Input
                                                            placeholder="Title"
                                                            type="text"
                                                            class="min-h-[56px]"
                                                            v-model="add_on.title"
                                                        />
                                                        <ValidationError
                                                            :errors="
                                                                bookingFormValidationError[
                                                                    `add_ons.${index}.title`
                                                                ]
                                                            "
                                                        />
                                                    </td>

                                                    <td
                                                        class="px-4 py-4  min-w-[115px] text-base-100  align-top"
                                                    >
                                                        <Input
                                                            placeholder="Qty"
                                                            type="number"
                                                            class="min-h-[56px]"
                                                            v-model="add_on.quantity"
                                                            min="1"
                                                            @change="calculateTotal"
                                                        />
                                                        <ValidationError
                                                            :errors="
                                                                bookingFormValidationError[
                                                                    `add_ons.${index}.quantity`
                                                                ]
                                                            "
                                                        />
                                                    </td>

                                                    <td
                                                        class="px-4 py-4 text-left min-w-[115px] text-base-70 align-top"
                                                    >
                                                        <Input
                                                            placeholder="Cost"
                                                            type="number"
                                                            class="min-h-[56px]"
                                                            v-model="add_on.cost"
                                                            min="1"
                                                            @change="calculateTotal"
                                                        />
                                                        <ValidationError
                                                            :errors="
                                                                bookingFormValidationError[
                                                                    `add_ons.${index}.cost`
                                                                ]
                                                            "
                                                        />
                                                    </td>
                                                    
                                                    <td class="text-center px-4 py-4 min-w-[75px] align-top">
                                                        <span class="inline-flex cursor-pointer text-alert-red mt-[18px]"  @click="deleteRow('add_on', index)"><DeleteSvg /></span>
                                                    </td>
                                                </tr>
                                            
                                            </template>
                                        </tbody>
                                        </table>
                                    </div>
                                    <div class="mt-6">
                                        <Button class="inline-flex gap-2 items-center  py-[11px] px-6 " outline="true" @click="addRow('add_on')"><AddSvg /> Add More Add-ons</Button>
                                    </div>
                                </div>

                                <!-- Room Details -->
                                <div class="mt-8">
                                    <h3 class="text-xl">Rooms Details</h3>

                                    <div
                                        class="mt-6 border border-base-20 rounded-lg small-v-scroll overflow-x-auto overflow-y-hidden"
                                    >
                                        <table class="w-full rounded-lg">
                                            <thead class="w-full">
                                            <tr
                                                class="rounded-t-2xl bg-base-10 border-b border-base-20"
                                            >
                                                <th
                                                    class="px-4 py-3 text-base-70 font-medium text-sm text-center"
                                                >
                                                    S.N
                                                </th>
                                                <th
                                                    class="px-4 py-3 text-base-70 font-medium text-sm text-left"
                                                >
                                                    Room
                                                </th>
                                                <th
                                                    class="px-4 py-3 text-base-70 font-medium text-sm text-left"
                                                >
                                                    Qty
                                                </th>
                                                <th
                                                    class="px-4 py-3 text-base-70 font-medium text-sm w-[130px]"
                                                >
                                                    Cost
                                                </th>
                                                <th
                                                    class="px-4 py-3 text-base-70 font-medium text-sm w-[130px]"
                                                >
                                                    Action
                                                </th>
                                            </tr>
                                            </thead>
                                            <tbody class="w-full" v-if="rooms.length > 0">
                                            <template
                                                v-for="(room, index) in rooms"
                                                :key="index"
                                            >
                                                <tr
                                                    class="even:bg-base-10  odd:rounded-lg rounded-2xl border-b border-base-20 last:border-b-0"
                                                >
                                                    <td
                                                        class="px-4 py-4 font-medium whitespace-nowrap text-center text-sm text-base-90 w-[40px] align-top"
                                                    >
                                                        <span class="block mt-[18px]">{{ index + 1 }}.</span>
                                                    </td>

                                                    <td
                                                        class="align-top px-4 py-4  min-w-[200px] w-full text-base-100"
                                                    >
                                                        <Input
                                                            placeholder="Title"
                                                            type="text"
                                                            class="min-h-[56px]"
                                                            v-model="room.title"
                                                        />
                                                        <ValidationError
                                                            :errors="
                                                                bookingFormValidationError[
                                                                    `rooms.${index}.title`
                                                                ]
                                                            "
                                                        />
                                                    </td>

                                                    <td
                                                        class="px-4 py-4 min-w-[115px] text-base-100 align-top"
                                                    >
                                                        <Input
                                                            placeholder="Qty"
                                                            type="number"
                                                            class="min-h-[56px]"
                                                            v-model="room.quantity"
                                                            min="1"
                                                            @change="calculateTotal"
                                                        />
                                                        <ValidationError
                                                            :errors="
                                                                bookingFormValidationError[
                                                                    `rooms.${index}.quantity`
                                                                ]
                                                            "
                                                        />
                                                    </td>

                                                    <td
                                                        class="px-4 py-4 text-left min-w-[115px] text-base-70 align-top"
                                                    >
                                                        <Input
                                                            placeholder="Cost"
                                                            type="number"
                                                            class="min-h-[56px] "
                                                            v-model="room.cost"
                                                            min="1"
                                                            @change="calculateTotal"
                                                        />
                                                        <ValidationError
                                                            :errors="
                                                                bookingFormValidationError[
                                                                    `rooms.${index}.cost`
                                                                ]
                                                            "
                                                        />
                                                    </td>
                                                    <td class="text-center px-4 py-4 min-w-[75px] align-top">
                                                        <span class="inline-flex cursor-pointer text-alert-red mt-[18px]" @click="deleteRow('room', index)"><DeleteSvg /></span>
                                                    </td>
                                                </tr>
                                            </template>
                                        </tbody>
                                        </table>
                                    </div>
                                    <div class="mt-6">
                                        <Button class="inline-flex gap-2 items-center  py-[11px] px-6 " outline="true" @click="addRow('room')"><AddSvg /> Add More Rooms</Button>
                                    </div>
                                </div>

                                <!-- Payment Details -->
                                <div class="mt-8">
                                    <h3 class="text-xl">Payment Details</h3>

                                    <div
                                        class="border-b border-base-30 mt-4 mb-6"
                                    ></div>
                                    <div class="">
                                        <div
                                            class="flex gap-4 md:gap-6 flex-col md:flex-row"
                                        >
                                            <div class="space-y-1.5 flex-1">
                                                <label class="font-semibold"
                                                >Payment Gateway
                                                </label>
                                                <v-select
                                                    v-model="bookingForm.payment.vendor"
                                                    :options="paymentGateways"
                                                    placeholder="Select Payment Gateway"
                                                    class="w-full payment-gateway-select"
                                                    label="name"
                                                />
                                                <ValidationError
                                                    :errors="
                                                        bookingFormValidationError[
                                                            'booking.payment.vendor.name'
                                                        ]
                                                    "
                                                />
                                            </div>
                                            <div class="space-y-1.5 flex-1">
                                                <label class="font-semibold"
                                                >Total Amount
                                                </label>

                                                <div class="flex">
                                                    <div
                                                        class="flex items-center gap-1.5  pl-1 rounded border border-base-30"
                                                    >
                                                        <span
                                                            class="flex items-center text-base-100 whitespace-nowrap py-[13px] px-3  rounded-sm bg-base-20 text-[13px] font-medium"
                                                            >{{ currency }}</span
                                                        >
                                                        <Input
                                                            v-model="
                                                                bookingForm.payment.total
                                                            "
                                                            placeholder="$6000"
                                                            @input="calculateTotal"
                                                            class="w-full min-h-[54px] border-transparent"
                                                            type="number"
                                                        />
                                                    </div>
                                                </div>
                                                <ValidationError
                                                    :errors="
                                                        bookingFormValidationError[
                                                            'booking.payment.total'
                                                        ]
                                                    "
                                                />
                                            </div>
                                        </div>
                                        <div class="space-y-4 mt-8">
                                            <label class="font-semibold text-xl"
                                            >Special Requests/Comments
                                            </label>
                                            <textarea
                                                v-autoResize
                                                rows="2"
                                                class="mt-1.5 w-full border border-base-30 min-h-[180px] text-sm rounded shadow-1 py-2.5 px-4"
                                                v-model="bookingForm.customer_note"
                                                placeholder="Enter your special requests/comments here..."
                                            ></textarea>
                                            <ValidationError
                                                :errors="
                                                    bookingFormValidationError[
                                                        'booking.customer_note'
                                                    ]
                                                "
                                            />
                                        </div>

                                        <div class="space-y-4 mt-8">
                                            <label class="font-semibold text-xl"
                                            >Your Notes
                                            </label>
                                            <textarea
                                                v-autoResize
                                                rows="2"
                                                v-model="bookingForm.note"
                                                class="mt-1.5 w-full border border-base-30 min-h-[180px] text-sm rounded shadow-1 py-2.5 px-4"
                                                placeholder="Enter your notes here..."
                                            ></textarea>
                                            <ValidationError
                                                :errors="
                                                    bookingFormValidationError[
                                                        'booking.note'
                                                    ]
                                                "
                                            />
                                        </div>
                                      
                                    </div>
                                </div>
                            </div>
                            <div class=" xl:max-w-[352px] w-full ">
                                <div class="sticky top-[180px] transition-all duration-300 ease-in-out">
                                    <div
                                        class="   bg-primary-10  rounded-lg p-6 "
                                    >
                                        <h4 class="text-xl text-base-90">
                                            Booking Summary
                                        </h4>
                                        <div class="my-4 border-base-30 border-b"></div>

                                        <div
                                            class="space-y-1.5"
                                        >
                                            <div  class="space-y-1.5"  v-if="bookingForm.trip?.type == 'single day'">
                                                <div
                                                    class="flex text-sm justify-between gap-3"
                                                    v-if="bookingForm.trip?.hours || bookingForm.trip?.minutes"
                                                >
                                                    <label class="basis-[135px] text-base-70 "
                                                    >Duration:</label
                                                    >
                                                    <strong class="flex-1">
                                                        {{
                                                            bookingForm.trip.hours
                                                                ? `${bookingForm.trip.hours} hrs`
                                                                : ""
                                                        }}
                                                        {{
                                                            bookingForm.trip.minutes
                                                                ? `${bookingForm.trip.minutes} mins`
                                                                : ""
                                                        }}
                                                    </strong>
                                                </div>
                                                <div
                                                    class="flex text-sm justify-between gap-3"
                                                >
                                                    <label class="basis-[135px] text-base-70">
                                                        Date:
                                                    </label>
                                                    <strong class="flex-1">
                                                        {{
                                                            bookingForm?.bookingDate?.date ??
                                                            bookingForm.date.start
                                                        }}
                                                    </strong>
                                                </div>
                                                <div v-if="bookingForm?.bookingDate?.time"
                                                     class="flex text-sm justify-between gap-3"
                                                >
                                                    <label class="basis-[135px] text-base-70">
                                                        Time:
                                                    </label>
                                                    <strong class="flex-1">
                                                        {{ bookingForm.bookingDate.time }}
                                                    </strong>
                                                </div>
                                                <div
                                                    class="flex text-sm justify-between gap-3"
                                                >
                                                    <label class="basis-[135px] text-base-70">
                                                        No. of Travellers:
                                                    </label>
                                                    <strong class="flex-1">
                                                        {{
                                                            bookingForm.travelers.total
                                                        }}</strong
                                                    >
                                                </div>
                                            </div>
                                            <div class="space-y-1.5">
                                                <div
                                                    class="flex text-sm justify-between gap-3"
                                                >
                                                    <label class="basis-[135px] text-base-70 "
                                                    >Duration: </label
                                                    >
                                                    <strong class="flex-1" v-if="bookingForm.date.end && bookingForm.date.start">
                                                    {{ Math.floor((new Date(bookingForm.date.end).getTime() - new Date(bookingForm.date.start).getTime()) / (24 * 60 * 60 * 1000)) }} days</strong>
                                                </div>
                                                <div
                                                    class="flex text-sm justify-between gap-3"
                                                >
                                                    <label class="basis-[135px] text-base-70"
                                                    >Starts on:</label
                                                    >
                                                    <strong class="flex-1">
                                                        {{ bookingForm.date.start ? new Date(bookingForm.date.start).toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' }).replace(/(\d{2}) (\w{3}) (\d{4})/, '$1 $2, $3') : '' }}
                                                    </strong>
                                                </div>
                                                <div
                                                    class="flex text-sm justify-between gap-3"
                                                >
                                                    <label class="basis-[135px] text-base-70"
                                                    >Ends on:</label
                                                    >
                                                    <strong class="flex-1">
                                                        {{ bookingForm.date.end ? new Date(bookingForm.date.end).toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' }).replace(/(\d{2}) (\w{3})/, '$1 $2,') : '' }}
                                                    </strong>
                                                </div>
                                                <div
                                                    class="flex text-sm justify-between gap-3"
                                                >
                                                    <label class="basis-[135px] text-base-70"
                                                    >No. of Travellers:</label
                                                    >
                                                    <strong class="flex-1">
                                                        {{
                                                            bookingForm.travelers.total
                                                        }}</strong
                                                    >
                                                </div>
                                            </div>
                                        </div>

                                        <div class="my-3 border-base-30 border-b"></div>
                                        <h4 class="text-lg text-base-90">
                                            Price Details
                                        </h4>

                                        <div class="space-y-2 mt-2">
                                            <!-- Traveller(s) Section -->
                                            <div>
                                                <p class="text-base-100">
                                                    <label class="text-sm block font-semibold">
                                                        Traveller(s):
                                                    </label>
                                                    <div
                                                        class="flex justify-between items-center gap-4">
                                                        <span class="block mt-1 flex-1 text-sm text-[rgb(var(--base-color-70))]">
                                                        {{ bookingForm.travelers.total }} x
                                                        {{ currency }}
                                                        {{ bookingForm.travelers?.price_per_traveller}}
                                                        </span>
                                                        <strong class="font-semibold text-base-100 text-sm">
                                                            {{ currency }}{{  bookingForm.travelers.total * bookingForm.travelers?.price_per_traveller }}
                                                        </strong>
                                                    </div>
                                                </p>
                                            </div>

                                            <!-- Accommodation(s) Section -->
                                             
                                            <div  v-if="rooms.length && rooms.some(room => room.title || room.quantity || room.cost)">
                                                <label class="text-sm block font-semibold">
                                                    Accommodation(s):
                                                </label>
                                                <p v-for="(room, index) in rooms" :key="index"
                                                class="flex justify-between  text-base-100">
                                                    <span class="block mt-1 flex-1 text-sm text-[rgb(var(--base-color-70))]">
                                                    {{ room.title }}: {{ room.quantity }} x
                                                    {{ currency }}{{ room.cost }}
                                                    </span>
                                                    <strong class="font-semibold text-base-100 text-sm">
                                                        {{ currency }}{{ room.cost * room.quantity }}
                                                    </strong>
                                                </p>
                                            </div>

                                            <!-- Add-ons Section -->
                                            <div class=" space-y-1">
                                                <div v-if="add_ons.length && add_ons.some(add_on => add_on.title || add_on.quantity || add_on.cost)">
                                                    <p class="text-base-100">
                                                        <label class="text-sm block font-semibold">
                                                            Add-ons:
                                                        </label>
                                                        <div v-for="(add_on, index) in add_ons" :key="index"
                                                            class="flex justify-between items-center gap-4">
                                                            <span class="block mt-1 flex-1 text-sm text-[rgb(var(--base-color-70))]">
                                                            {{ add_on.title }}: {{ add_on.quantity }} x
                                                            {{ currency }}{{ add_on.cost }}
                                                            </span>
                                                            <strong class="font-semibold text-base-100 text-sm">
                                                                {{ currency }}{{ add_on.quantity * add_on.cost }}
                                                            </strong>
                                                        </div>
                                                    </p>
                                                </div>

                                                <!-- Booking Fee Section -->
                                                <div v-if="bookingForm.booking_fee && booking_fee && booking_fee.show_booking_fee && booking_fee.booking_fee_percentage > 0" class="flex items-center justify-between">
                                                    <span class="inline-flex gap-2 text-sm text-[rgb(var(--base-color-70))]">
                                                    {{ booking_fee.booking_fee_label }}
                                                        <span
                                                        v-if="booking_fee.booking_fee_tooltip"
                                                        class="cursor-pointer text-[rgb(var(--base-color-50))] group relative"
                                                        >
                                                        <HelpToolSvg />
                                                            <span
                                                                class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[250px] sm:max-w-[300px] shadow-9 p-5 text-[rgb(var(--white-color))] bg-[rgb(var(--base-color-90))] font-normal bottom-[calc(100%_+_20px)] rounded-lg block custom-transition"
                                                            >
                                                            <span class="border-[12px] -bottom-6 inline-block drop-shadow-1 absolute left-1/2 -translate-x-1/2 border-transparent border-t-base-90"></span>
                                                                <span>
                                                                {{ booking_fee.booking_fee_tooltip }}
                                                            </span>
                                                            </span>
                                                        </span>
                                                    </span>
                                                    <strong class="font-semibold text-base-100 text-sm">
                                                        {{ currency }}{{ bookingForm.booking_fee }}
                                                    </strong>
                                                </div>

                                                <div v-if="bookingForm.coupon_discount" class="flex items-center justify-between">
                                                    <span class="inline-flex gap-2 text-sm text-[rgb(var(--base-color-70))]">
                                                    Coupon Discount</span>
                                                        <strong class="font-semibold text-base-100 text-sm">
                                                            -{{ currency }}{{ bookingForm.coupon_discount }}
                                                        </strong>
                                                </div>
                                                <div v-if="bookingForm.discount_on_full_payment" class="flex items-center justify-between">
                                                    <span class="inline-flex gap-2 text-sm text-[rgb(var(--base-color-70))]">
                                                    Discount</span>
                                                        <strong class="font-semibold text-base-100 text-sm">
                                                            -{{ currency }}{{ bookingForm.discount_on_full_payment }}
                                                        </strong>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="my-3 border-base-30 border-b"></div>
                                        <div
                                            class="flex items-center text-base-100 font-semibold justify-between mt-2"
                                        >
                                            <p class="">Total:</p>
                                            <p class="text-xl">
                                                {{ currency }}{{ bookingForm.payment.total }}
                                            </p>
                                        </div>
                                    </div>
                                    <div
                                        class="text-base-100 font-semibold mt-2"
                                    >
                                    <!-- Make completed as default value -->
                                        <label for="status" class="font-semibold my-4 block">Booking Status:</label>
                                        <v-select
                                            v-model="bookingForm.status"
                                            class="  w-full payment-status text-sm"
                                            :options="statusOptions"
                                            clearable
                                            label="status"
                                            selectOnTab
                                            placeholder="Choose Status"
                                            :value="'Completed'"
                                        >
                                        </v-select>
                                    </div>
                                   
                                </div>
                            </div>
                        </div>
                        <Button class="mt-8" @click="saveBooking">Save</Button>
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>
<style lang="scss">

.nationality.vs--searchable .vs__dropdown-toggle ,
.payment-gateway-select.vs--searchable .vs__dropdown-toggle {
    @apply min-h-[56px];
}
.payment-status .vs__dropdown-menu {
    @apply relative transition-all duration-300 ease-in-out;
}
</style>
