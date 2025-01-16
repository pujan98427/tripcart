<script setup lang="ts">
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import { AxiosError, AxiosResponse } from "axios";
import { onMounted, ref, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import { createToaster } from "@/toast";
import { getBookingBySlug } from "@/services/custom-booking";
import VueDatePicker from "@vuepic/vue-datepicker";
import "@vuepic/vue-datepicker/dist/main.css";
import Input from "@/components/Input.vue";
import UserSvg from "@/svgs/UserSvg.vue";
import Button from "@/components/Button.vue";
import Api from "@/services/Api.ts";
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import ValidationError from "@/components/ValidationError.vue";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import Checkbox from "@/components/CheckBox.vue";
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
import PreviewSvg from "@/svgs/PreviewSvg.vue";
import { useAuthStore } from "@/store/useAuthStore.ts";
import { useSeoStore } from "@/store/seo.store.ts";
import Modal from "@/components/Modal.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import AlertBox from "@/components/AlertBox.vue";

const authStore = useAuthStore();
const seoStore = useSeoStore();
const location = useRoute();
const router = useRouter();
const toast = createToaster();

const editable = ref(false);
const paymentComplete = ref(true);
const roundOffDiscount = ref(0);
const showMarkAsCompleteModal = ref(false);
const nationalities = ref([]);
const add_ons = ref([]);
const rooms = ref([]);
const booking_fee = ref([]);
const currency = ref(null);
const honorifics = ref([{ title: "Mr." }, { title: "Mrs." }, { title: "Ms." }]);
const price_details = ref<PriceDetails[]>([]);
const price_categories = ref<PriceCategories[]>([]);

const booking = ref<Booking>({
    source:{
        booking_code:'',
        title:'',
        isCompleted:false,
        start_at:'',
        end_at:'',
        max_travelers:'',
        lead_traveler:{
            full_name:'',
            email:'',
        }
    },
    payment:{
        amount:'',
        booked_at:'',
        currency:'',
        status:'',
    },
});

const payment = ref({});
const loading = ref(false);
const validationErrors = ref<ValidationErrorsInterface>({
    "booking.note": [],
    "booking.date.start": [],
    "booking.date.end": [],
    "booking.date.booked": [],
    "booking.travelers.total": []
});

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

interface Booking {
    booking_code: number;
    title:string;
    deposit_amount: number;
    trip: {
        name: string;
        slug: string;
        duration: string;
        group_discounts: object;
    };
    note: string;
    customer_note: string,
    status: string;
    mark_complete: boolean;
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
                is_newly_added: boolean;
            },
        ];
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
    incompletepayment?: {
        id: number | string;
        status: string;
        vendor: string;
        total: number;
        paid: number;
        due_amount: number;
        updated: string;
    };
}



// watch booking.value.travelers.list.length and update total travellers
// watch(
//     () => booking.value.travelers.list.length,
//     (newVal) => {
//         booking.value.travelers.total = newVal;
//     }
// );

async function fetchBooking(): void {
    try {
        const response = await getBookingBySlug(location.params.code);
        booking.value = response.data;
        console.log('booking.value',booking.value);
        
        nationalities.value = response.data.data.nationalities;
        add_ons.value = response.data.data.extra_services;
        rooms.value = response.data.data.rooms;
        booking_fee.value = response.data.data.booking_fee;
        currency.value = response.data.data.currency;
        price_details.value = response.data.data.price_details;
        price_categories.value = response.data.data.price_categories;
        paymentComplete.value = response.data.data.booking.is_payment_settled;
        roundOffDiscount.value = response.data.data.round_off_discount;
        payment.value = (response.data.data.booking.payment?.id) ? response.data.data.booking.payment : response.data.data.booking.incompletepayment;
    } catch (error) {
        toast.error(error.response.data.message);
    }
}

const addTraveller = (): void => {
    booking.value.travelers.list.push({
        leader: false,
        honorific: "",
        name: "",
        first_name: "",
        last_name: "",
        email: "",
        phone: "",
        child: false,
        adult: true,
        dob: {
            day: 0,
            month: 0,
            year: 0
        },
        country: "",
        is_newly_added: true
    });

    //update total costs and no of traveller
    booking.value.payment.total = add_ons.value
        .map((add_on) => add_on.cost)
        .reduce((acc, cost) => acc + cost, 0);

    price_categories.value.forEach((category) => {
        const group_discounts = booking.value.trip.group_discounts[category.id];
        Object.entries(price_details.value).forEach((entry) => {
            const [key, detail] = entry;
            if (category.slug == "adult" && key == "adult") {
                price_details.value[category.slug].quantity =
                    booking.value.travelers.list.filter(
                        (traveller) => traveller[key]
                    ).length;

                // adjust group discounts if available
                if (
                    group_discounts != undefined &&
                    price_details.value[category.slug] != undefined
                ) {
                    group_discounts.forEach((discount) => {
                        if (
                            price_details.value[category.slug].quantity >=
                            discount.min
                        ) {
                            detail.price = discount.price;
                        }
                    });
                }

                detail.cost = detail.quantity * detail.price;
                booking.value.payment.total += detail.quantity * detail.price;
            }
            if (category.slug == "child" && key == "child") {
                price_details.value[category.slug].quantity =
                    booking.value.travelers.list.filter(
                        (traveller) => traveller[key]
                    ).length;

                // adjust group discounts if available
                if (
                    group_discounts != undefined &&
                    price_details.value[category.slug] != undefined
                ) {
                    group_discounts.forEach((discount) => {
                        if (
                            price_details.value[category.slug].quantity >=
                            discount.min
                        ) {
                            detail.price = discount.price;
                        }
                    });
                }

                detail.cost = detail.quantity * detail.price;
                booking.value.payment.total += detail.quantity * detail.price;
            }
        });
    });
};


onMounted(() => {
    fetchBooking();
    seoStore.dispatchGetSeoData();
});

const updateBooking = (): void => {
    loading.value = true;
    let payload = {
        booking: booking.value,
        price_details: price_details.value
    };
    Api()
        .put(`/bookings/${location.params.slug}`, payload)
        .then((response: AxiosResponse) => {
            fetchBooking();
            toast.success("Updated successfully");
            validationErrors.value = {
                "booking.note": [],
                "booking.date.start": [],
                "booking.date.end": [],
                "booking.date.booked": [],
                "booking.travelers.total": []
            };
        })
        .catch((error: AxiosError) => {
            validationErrors.value = error.response.data.errors;
            // toast.success("Error Occurred!");
        })
        .finally(() => {
            loading.value = false;
            editable.value = false;
        });
};

interface ValidationErrorsInterface {
    "booking.note": Array<string>;
    "booking.date.start": Array<string>;
    "booking.date.end": Array<string>;
    "booking.date.booked": Array<string>;
    "booking.travelers.total": Array<string>;
}

function __formatLocalDate(selectedDate: string): string {
    const date = new Date(selectedDate);

    return `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(
        2,
        "0"
    )}-${String(date.getDate()).padStart(2, "0")}`;
}

function handleDate(date, type): void {
    if (date === null) return;
    booking.value.date[type] = __formatLocalDate(date);
}

function goBack(): void {
    router.go(-1);
}

function closeCompletedModal() {
    document.body.classList.remove("overflow-hidden");
    showMarkAsCompleteModal.value = false;
}

// mark booking as complete
const markAsComplete = (): void => {
    loading.value = true;
    Api()
        .put(`/bookings/${location.params.slug}/mark-as-complete`)
        .then((response: AxiosResponse) => {
            fetchBooking();
            toast.success("Booking marked as complete");
            showMarkAsCompleteModal.value = false;
            document.body.classList.remove("overflow-hidden");
        })
        .catch((error: AxiosError) => {
            toast.error(error.response.data.message);
        })
        .finally(() => {
            loading.value = false;
        });
};
</script>

<template>
    <Layout>
        <Header />
        <main>
            <AsideMenu />
            <section class=" pl-[282px] overflow-x-hidden">
                <div class="max-w-[1139px] pt-6 px-8 bg-white mx-auto">
                    <div class="flex items-center justify-between gap-4">
                        <div class="flex items-center">
                            <router-link
                                :to="{ name: 'booking-report' }"
                                class="hover:text-primary-100 border-r border-base-30 mr-4 pr-4"
                            >
                                <ArrowLeftSvg />
                            </router-link>
                            <h2 class="text-3xl">
                                 #{{ booking.source.booking_code }} - 
                                 {{ booking.source.lead_traveler.full_name }} 
                            </h2>
                            <span
                                v-if="booking.status == 'Pending'"
                                class="inline-block text-sm font-medium ml-4 px-3 py-0.5 rounded-2xl capitalize text-[#F79009] bg-[#FFF6EB]"
                            >
                                {{ booking.payment.status }}
                            </span>
                        </div>
                        <div class="inline-flex gap-4">
                            <Button
                                :outline="true"
                                @click="editable = !editable"
                            >{{ editable ? "Cancel" : "Edit" }}
                            </Button
                            >
                            <Button
                                @click="updateBooking"
                                v-show="editable"
                                class="inline-flex"
                            >
                                <spinner-svg1
                                    v-if="loading"
                                    class="mr-1 mt-0.5"
                                />
                                Save
                            </Button
                            >
                        </div>
                    </div>

                    <div
                        class="border-t border-base-30 mb-8 mt-6 mx-[calc(50%_-_50vw)] w-screen"
                    ></div>
                  
                    <div class="flex flex-wrap  gap-8">
                        <div class="flex-1">
                            <h3 class="text-xl mb-6" v-if="booking?.source?.trip?.name">
                                {{ booking?.source?.trip?.name }} 
                                <a
                                    :href="`${authStore.user.agency_domain}/${seoStore.seoData.trip}/${booking.source?.trip?.slug}/`"
                                    target="_blank"
                                    class="inline-block relative group text-base-50 hover:text-primary-100 cursor-pointer"
                                >
                                    <PreviewSvg />
                                    <span
                                        class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-[14px] font-normal top-[calc(100%_+_20px)] rounded-lg block custom-transition"
                                    >
                                        <span
                                            class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                        ></span>
                                        Preview
                                    </span>
                                </a>
                            </h3>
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
                                            class="w-full mt-1.5 "
                                             format="yyyy-MM-dd"
                                            :readonly="!editable"
                                            v-model="booking.source.booking_at"
                                            @update:model-value="
                                                handleDate($event, 'booked')
                                            " 
                                        />
                                        <ValidationError
                                            :errors="
                                                validationErrors[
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
                                            placeholder="select start dates"
                                            :enable-time-picker="false"
                                            class="w-full mt-1.5"
                                             v-model="booking.source.start"
                                            format="yyyy-MM-dd"
                                            :readonly="!editable"
                                            @update:model-value="
                                                handleDate($event, 'start')
                                            " 
                                        />
                                        <ValidationError
                                            :errors="
                                                validationErrors[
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
                                            placeholder="select end dates"
                                            :enable-time-picker="false"
                                            class="w-full mt-1.5"
                                             v-model="booking.source.end"
                                            format="yyyy-MM-dd"
                                            :readonly="!editable"
                                            @update:model-value="
                                                handleDate($event, 'end')
                                            " 
                                        />
                                        <ValidationError
                                            :errors="
                                                validationErrors[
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
                                        <!-- 
                                                -->
                                        <div class="relative mt-1.5">
                                            <Input
                                                type="number"
                                                class="pl-10"
                                                v-model="booking.source.max_travelers" 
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
                                <div
                                    class="border-b border-base-30 mt-4 mb-6"
                                ></div>
                                 <div class="space-y-6">
                                  
                                        <h4 class="mt-6 text-lg">
                                            Traveller 
                                          
                                        </h4>
                                        <div class="">
                                            <label class="font-semibold">
                                                Full Name<span
                                                class="text-alert-red"
                                            >*</span
                                            >
                                            </label>
                                            <div
                                                class="flex gap-4 items-center mt-3"
                                            >
                                            <!-- v-model="
                                                            traveller.honorific
                                                        " -->
                                                <div>
                                                   <v-select
                                                       
                                                        :options="honorifics"
                                                        class="min-w-[147px] nationality"
                                                        label="title"
                                                        :reduce="
                                                            (honorific) =>
                                                                honorific.title
                                                        "
                                                        :disabled="!editable"
                                                    >
                                                        <template #no-options>
                                                            <span
                                                            >Select
                                                                Title</span
                                                            >
                                                        </template>
                                                    </v-select> 
                                                    <!-- <ValidationError
                                                        :errors="
                                                            validationErrors[
                                                                `booking.travelers.list.${index}.honorific`
                                                            ]
                                                        "
                                                    /> -->
                                                </div>

                                                <div class="flex-1">
                                                    <Input
                                                        placeholder="First Name"
                                                        type="text"
                                                        class="min-h-[56px]"
                                                        v-model="
                                                            booking.source.lead_traveler.full_name 
                                                        "
                                                        :readonly="!editable"
                                                    />
                                                    <!-- <ValidationError
                                                        :errors="
                                                            validationErrors[
                                                                `booking.travelers.list.${index}.first_name`
                                                            ]
                                                        "
                                                    /> -->
                                                </div>
                                              
                                            </div>
                                        </div>
                                        <div
                                            
                                            class="flex gap-4 md:gap-6 flex-col md:flex-row"
                                        >
                                            <div class="space-y-3 flex-1">
                                                <label class="font-semibold"
                                                >Email Address
                                                    <span class="text-alert-red"
                                                    >*</span
                                                    ></label
                                                >
                                                <!-- v-model="traveller.email" -->
                                                <Input
                                                    placeholder="Email Address"
                                                    type="email"
                                                    class="min-h-[56px]"
                                                    v-model="  booking.source.lead_traveler.email"
                                                    :readonly="!editable"
                                                />
                                                <!-- <ValidationError
                                                    :errors="
                                                        validationErrors[
                                                            `booking.travelers.list.${index}.email`
                                                        ]
                                                    "
                                                /> -->
                                            </div>
                                          
                                        </div>
                             
                                </div> 
                            </div>

                        
                         
                            <!-- Payment Details -->
                            <!-- <div class="mt-12">
                                <h3 class="text-xl">Payment Details</h3>
                                <div
                                    class="border-b border-base-30 mt-4 mb-6"
                                ></div>
                                <div class="">
                                    <div
                                        class="flex gap-4 md:gap-6 flex-col md:flex-row"
                                        v-if="
                                            booking.payment &&
                                            booking.payment.id
                                        "
                                    >
                                        <div class="space-y-1.5 flex-1">
                                            <label class="font-semibold"
                                            >Payment Gateway
                                            </label>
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
                                            </label>
                                            <div class="flex">
                                                <Input
                                                    placeholder="$6000"
                                                    type="number"
                                                    class="min-h-[56px] rounded-r-[0]"
                                                    v-model="
                                                        booking.payment.total
                                                    "
                                                    readonly
                                                />
                                                <span
                                                    class="border flex items-center border-base-30 rounded-r-lg px-3 font-medium py-2"
                                                >{{ currency }}</span
                                                >
                                            </div>
                                        </div>
                                    </div>
                                    <div
                                        class="flex gap-4 md:gap-6 flex-col md:flex-row"
                                        v-if="
                                            booking.incompletepayment &&
                                            booking.incompletepayment.id
                                        "
                                    >
                                        <div class="space-y-1.5 flex-1">
                                            <label class="font-semibold"
                                            >Payment Gateway
                                            </label>
                                            <Input
                                                placeholder="Stripe"
                                                type="text"
                                                class="min-h-[56px]"
                                                v-model="
                                                    booking.incompletepayment
                                                        .vendor
                                                "
                                                readonly
                                            />
                                        </div>
                                        <div class="space-y-1.5 flex-1">
                                            <label class="font-semibold"
                                            >Total Amount
                                            </label>
                                            <Input
                                                placeholder="$6000"
                                                type="number"
                                                class="min-h-[56px]"
                                                v-model="
                                                    booking.incompletepayment
                                                        .total
                                                "
                                                readonly
                                            />
                                        </div>
                                    </div>

                                    <AlertBox v-if="booking.manually_completed" class="mt-4">
                                        This Booking has been marked as completed by {{ booking.manually_completed_by_user}} at {{ booking.manually_completed_at}}
                                    </AlertBox>

                                    <div class="space-y-4 mt-12" v-if="booking.customer_note">
                                        <label class="font-semibold text-xl"
                                        >Customer Notes
                                        </label>
                                        <textarea
                                            v-autoResize
                                            rows="2"
                                            readonly="true"
                                            class="mt-1.5 w-full border border-base-30 min-h-[180px] text-sm rounded shadow-1 py-2.5 px-4"
                                            :value="booking.customer_note"
                                        ></textarea>
                                    </div>
                                    
                                    <div class="space-y-4 mt-12">
                                        <label class="font-semibold text-xl"
                                        >Notes
                                        </label>
                                        <textarea
                                            v-autoResize
                                            rows="2"
                                            v-model="booking.note"
                                            :readonly="!editable"
                                            class="mt-1.5 w-full border border-base-30 min-h-[180px] text-sm rounded shadow-1 py-2.5 px-4"
                                            placeholder="Enter your notes here..."
                                        ></textarea>
                                        <ValidationError
                                            :errors="
                                                validationErrors['booking.note']
                                            "
                                        />
                                    </div>
                                </div>
                            </div> -->
                        </div>
                        <!-- <div class=" max-w-[352px] w-full">
                            <div
                                class="   bg-primary-10  rounded-lg p-6"
                                :class
                                ="
                                    paymentComplete ? 'sticky top-20' : ''
                                "
                            >
                                <h4 class="text-xl text-base-90">
                                    Booking Summary
                                </h4>
                                <div class="my-4 border-base-30 border-b"></div>
                                <div
                                    class="space-y-1.5"
                                    v-if="booking.trip?.type == 'single day'"
                                >
                                    <div
                                        class="flex text-sm justify-between gap-3"
                                    >
                                        <label class="basis-[135px] text-base-70 "
                                        >Duration:</label
                                        >
                                        <strong class="flex-1">
                                            {{
                                                booking.trip.hours
                                                    ? `${booking.trip.hours} hrs`
                                                    : ""
                                            }}
                                            {{
                                                booking.trip.minutes
                                                    ? `${booking.trip.minutes} mins`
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
                                                booking?.bookingDate?.date ??
                                                booking.date.start
                                            }}
                                        </strong>
                                    </div>
                                    <div
                                        class="flex text-sm justify-between gap-3"
                                    >
                                        <label class="basis-[135px] text-base-70">
                                            Time:
                                        </label>
                                        <strong class="flex-1">
                                            {{
                                                booking?.bookingDate?.time ??
                                                "-"
                                            }}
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
                                                booking.travelers.total
                                            }}</strong
                                        >
                                    </div>
                                </div>
                                <div v-else class="space-y-1.5">
                                    <div
                                        class="flex text-sm justify-between gap-3"
                                    >
                                        <label class="basis-[135px] text-base-70 "
                                        >Duration: </label
                                        >
                                        <strong class="flex-1">
                                            {{ booking.trip.duration }}</strong
                                        >
                                    </div>
                                    <div
                                        class="flex text-sm justify-between gap-3"
                                    >
                                        <label class="basis-[135px] text-base-70"
                                        >Starts on:</label
                                        >
                                        <strong class="flex-1">
                                            {{ booking.date.start }}
                                        </strong>
                                    </div>
                                    <div
                                        class="flex text-sm justify-between gap-3"
                                    >
                                        <label class="basis-[135px] text-base-70"
                                        >Ends on:</label
                                        >
                                        <strong class="flex-1">
                                            {{ booking.date.end }}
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
                                                booking.travelers.total
                                            }}</strong
                                        >
                                    </div>
                                </div>
                                <div class="my-3 border-base-30 border-b"></div>
                                <h4 class="text-lg text-base-90">
                                    Price Details
                                </h4>

                                <div class="space-y-2 mt-2">
                                     Traveller(s) Section 
                                    <div>
                                        <p class="text-base-100">
                                            <label class="text-sm block font-semibold">
                                                Traveller(s):
                                            </label>
                                            <div v-for="(price_detail, index) in price_details" :key="index"
                                                 class="flex justify-between items-center gap-4">
                                                <span class="block mt-1 text-sm text-[rgb(var(--base-color-70))]">
                                                {{ price_detail.label }}: {{ price_detail.quantity }} x
                                                {{ currency }}
                                                {{ price_detail.price}}
                                                <span
                                                    v-if="price_detail.discount > 0"
                                                    class="bg-alert-green py-[1px] px-2 text-[12px] align-text-bottom rounded-[32px] font-semibold text-white"
                                                >
                                                    <span v-if="roundOffDiscount == 0">
                                                        {{ parseFloat(Number((price_detail.discount / price_detail.base_price) * 100).toFixed(2)) }}% Off
                                                    </span>
                                                    <span v-else>
                                                        {{ Math.ceil(Number((price_detail.discount / price_detail.base_price) * 100)) }}% Off
                                                    </span>
                                                </span>
                                                </span>
                                                <strong class="font-semibold text-base-100 text-sm">
                                                    {{ currency }}{{ (price_detail.base_price - price_detail.discount) * price_detail.quantity }}
                                                </strong>
                                            </div>
                                        </p>
                                    </div>

                                     Accommodation(s) Section 
                                    <div  v-if="rooms.length">
                                        <label class="text-sm block font-semibold">
                                            Accommodation(s):
                                        </label>
                                        <p v-for="(room, index) in rooms" :key="index"
                                           class="flex justify-between  text-base-100">
                                            <span class="block mt-1 text-sm text-[rgb(var(--base-color-70))]">
                                              {{ room.quantity }}
                                              {{ room.title }} x
                                              {{ currency }}{{ room.base_price }}
                                            </span>
                                            <strong class="font-semibold text-base-100">
                                                {{ currency }}{{ room.base_price * room.quantity }}
                                            </strong>
                                        </p>
                                    </div>

                                    Add-ons Section 
                                    <div class=" space-y-1">
                                        <div v-if="add_ons.length">
                                            <p class="text-base-100">
                                                <label class="text-sm block font-semibold">
                                                    Add-ons
                                                </label>
                                                <div v-for="(add_on, index) in add_ons" :key="index"
                                                     class="flex justify-between items-center gap-4">
                                                    <span class="block mt-1 text-sm text-[rgb(var(--base-color-70))]">
                                                      {{ add_on.title }}: {{ add_on.quantity }} x
                                                      {{ currency }}{{ add_on.base_price }}
                                                    </span>
                                                    <strong class="font-semibold text-base-100 text-sm">
                                                        {{ currency }}{{ add_on.quantity * add_on.base_price }}
                                                    </strong>
                                                </div>
                                            </p>
                                        </div>



                                       Booking Fee Section 
                                        <div v-if="booking_fee" class="flex items-center justify-between">
                                            <span class="inline-flex gap-2 text-sm text-[rgb(var(--base-color-70))]">
                                              {{ booking_fee.label }}
                                              <span
                                                  v-if="booking_fee.tooltip"
                                                  class="cursor-pointer text-[rgb(var(--base-color-50))] group relative"
                                              >
                                                  <HelpToolSvg />
                                                <span
                                                    class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[250px] sm:max-w-[300px] shadow-9 p-5 text-[rgb(var(--white-color))] bg-[rgb(var(--base-color-90))] font-normal bottom-[calc(100%_+_20px)] rounded-lg block custom-transition"
                                                >
                                                  <span class="border-[12px] -bottom-6 inline-block drop-shadow-1 absolute left-1/2 -translate-x-1/2 border-transparent border-t-base-90"></span>
                                                <span>
                                                    {{ booking_fee.tooltip }}
                                                  </span>
                                                </span>
                                                </span>
                                                </span>
                                                <strong class="font-semibold text-base-100 text-sm">
                                                    {{ currency }}{{ booking_fee.amount }}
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
                                        {{ currency }}{{ booking.amount }}
                                    </p>
                                </div>

                                <div >
                                    <div class="my-3 border-base-30 border-b"></div>
                                    <div
                                        class="flex items-center text-base-100 justify-between mt-2"
                                    >
                                        <p class="text-sm text-base-70">Paid Amount</p>
                                        <p class=" font-semibold ">
                                            {{ currency }}{{ payment.paid }}
                                        </p>
                                    </div>
                                    <div
                                        class="flex items-center text-base-100 justify-between mt-2"
                                    >
                                        <p class="text-sm text-base-70">Amount Due</p>
                                        <p class=" font-semibold ">
                                            {{ currency }}{{ payment.due_amount }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                          
                        </div> -->
                    </div>
                </div>
            </section>
       
        </main>
    </Layout>
</template>
<style lang="scss">
.nationality.vs--searchable .vs__dropdown-toggle {
    @apply min-h-[56px];
}
</style>
