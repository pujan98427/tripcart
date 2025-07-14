<script setup lang="ts">
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import { AxiosError, AxiosResponse } from "axios";
import { onMounted, ref, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import { createToaster } from "@/toast";
import { getBookingBySlug, deleteBooking } from "@/services/booking";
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
import DeleteModal from "@/components/DeleteModal.vue";
import { CheckIcon } from "@heroicons/vue/20/solid";
import CopySvg from "@/svgs/CopySvg.vue";
import RadioToggle from "@/components/RadioToggle.vue";
import CheckBox from "@/components/CheckBox.vue";

const authStore = useAuthStore();
const seoStore = useSeoStore();
const location = useRoute();
const router = useRouter();
const toast = createToaster();
const showDeleteModal = ref(false);

const editable = ref(false);
const paymentComplete = ref(true);
const roundOffDiscount = ref(0);
const showMarkAsCompleteModal = ref(false);
const nationalities = ref([]);
const add_ons = ref([]);
const rooms = ref([]);
const booking_fee = ref<BookingFee>([]);
const currency = ref(null);
const honorifics = ref([{ title: "Mr." }, { title: "Mrs." }, { title: "Ms." }]);
const price_details = ref<PriceDetails[]>([]);
const price_categories = ref<PriceCategories[]>([]);
const isDeleting = ref(false);
const payment_link = ref("");
const isCopied = ref(false);
const isDynamicTraveller = ref(false);
const booking = ref<Booking>({
    booking_id: 0,
    package_name: "",
    trip: {
        name: "",
        slug: "",
        duration: "",
        group_discounts: {}
    },
    note: "",
    customer_note: "",
    status: "",
    is_status_updated: false,
    status_updated_at: "",
    status_updated_by_user: "",
    mark_complete: false,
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
        price_per_traveller: 0,
        list: [
            {
                leader: false,
                honorific: "",
                name: "",
                first_name: "",
                last_name: "",
                email: "",
                phone: "",
                child: false,
                adult: false,
                dob: {
                    day: 0,
                    month: 0,
                    year: 0
                },
                country: "",
                is_newly_added: false
            }
        ]
    },
    payment: {
        id: "",
        status: "",
        vendor: "",
        total: 0,
        paid: 0,
        due_amount: 0,
        updated: ""
    },
    incompletepayment: {
        id: "",
        status: "",
        vendor: "",
        total: 0,
        paid: 0,
        due_amount: 0,
        updated: ""
    },
    coupon_discount: null,
    discount_on_full_payment: null,
    manually_completed: false,
    manually_completed_by_user: "",
    manually_completed_at: ""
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

const statusOptions = ref(["Completed", "Pending", "Partial Paid"]);


interface PriceDetails {
    slug: string;
    quantity: number;
    label: string;
    price: number;
    cost: number;
}

interface BookingFee {
    amount: number;
    label: string;
    show_booking_fee: boolean;
    tooltip: string;
}

interface PriceCategories {
    slug: string;
    label: string;
}

interface Booking {
    booking_id: number;
    package_name: string;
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
    is_status_updated: boolean;
    status_updated_at: string;
    status_updated_by_user: string;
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
    coupon_discount: null;
    discount_on_full_payment: null;
    manually_completed: boolean;
    manually_completed_by_user: string;
    manually_completed_at: string;
}

// watch booking.value.travelers.list.length and update total travellers
watch(
    () => booking.value.travelers.list.length,
    (newVal) => {
        booking.value.travelers.total = newVal;
    }
);

async function fetchBooking(): void {
    try {
        const response = await getBookingBySlug(location.params.slug);
        booking.value = response.data.data.booking;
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
        payment_link.value = response.data.data.payment_link;
        isDynamicTraveller.value = response?.data?.data?.is_dynamic_traveller??false;
    } catch (error) {
        toast.error(error.response.data.message);
    }
}

onMounted(() => {
    fetchBooking();
    seoStore.dispatchGetSeoData();
});

const updateBooking = (): void => {
    loading.value = true;
    let payload = {
        is_dynamic_traveller: isDynamicTraveller.value,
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

const toggleDeleteModal = () => {
    showDeleteModal.value = !showDeleteModal.value;
}

const deleteCurrentBooking = async () => {
    isDeleting.value = true;
    try {
        await deleteBooking(location.params.slug as string);
            showDeleteModal.value = false;
            toast.success("Booking deleted successfully");
            router.push({ name: "booking-report" });
    } catch (error) {
        toast.error("Error deleting booking");
    } finally {
        isDeleting.value = false;
    }
}


function copyToClipboard() {
    const inputText = document.getElementById("payment_link");
    if (inputText) {
        inputText.select();
        inputText.setSelectionRange(0, inputText.value.length);
        try {
            const successful = document.execCommand("copy");
            if (!successful) {
                console.error("Failed to copy text");
            }
        } catch (err) {
            console.error("Error copying text to clipboard:", err);
        }
        isCopied.value = true;
        setTimeout(() => {
            isCopied.value = false;
        }, 3000);
    } else {
        console.error('Element with ID "payment_full_link" not found.');
    }
}

function isArrayAndIncludes(arr, val) {
    return Array.isArray(arr) && arr.includes(val);
}

function ensureArray(obj) {
    return Array.isArray(obj) ? obj : [];
}
</script>

<template>
    <Layout>
        <Header />
        <main>
            <AsideMenu />
            <section class=" pl-[282px] ">
                <div class="bg-white pb-6">
                    <div class="pt-6 bg-white sticky top-[60px] z-20">
                        <div class=" max-w-[1139px] pl-8 pr-16 laptop-md:pr-[80px] mx-auto flex items-center justify-between gap-4">
                            <div class="flex items-center">
                                <router-link
                                    :to="{ name: 'booking-report' }"
                                    class="hover:text-primary-100 border-r border-base-30 mr-4 pr-4"
                                >
                                    <ArrowLeftSvg />
                                </router-link>
                                <h2 class="text-3xl">
                                    #{{ booking.booking_id }} -
                                    {{ booking.travelers.leader.name }}
                                </h2>
                                <span
                                    class="inline-block text-sm font-medium ml-4 px-3 py-0.5 rounded-2xl capitalize "
                                    :class="booking.status ==='Completed'
                                                ? 'text-alert-green bg-[#E6F5EE]'
                                                : (booking.status === 'Pending' ? 'text-alert-red bg-alert-red/10' : 'text-alert-yellow bg-[#FEEFEE]')"
                                >
                                    {{ booking.status }}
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
                                <Button
                                    :outline="false"
                                    @click="toggleDeleteModal"
                                    danger="true"
                                >
                                    Delete
                                </Button
                                >
                            </div>
                        </div>

                        <div
                            class="border-t border-base-30 mb-8 mt-6 "
                        ></div>
                    </div>
                    <div class="max-w-[1139px] mx-auto  pl-8 pr-16 laptop-md:pr-[80px]">
                        <div class="flex flex-wrap  gap-8">
                            <div class="flex-1">
                                <h3 class="text-xl mb-6">
                                    {{ booking.trip.name }} -
                                    {{ booking.trip.duration }}
                                    <a
                                        :href="`${authStore.user.agency_domain}/${seoStore.seoData.trip}/${booking.trip.slug}/`"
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
                                                v-model="booking.date.booked"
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
                                                v-model="booking.date.start"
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
                                                v-model="booking.date.end"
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
                                            >No. of Travelers</label
                                            >
                                            <div class="relative mt-1.5">
                                                <Input
                                                    type="number"
                                                    class="pl-10"
                                                    v-model="
                                                        booking.travelers.total
                                                    "
                                                    placeholder="No. of Travelers"
                                                    readonly
                                                />
                                                <span
                                                    class="text-base-30 absolute left-3.5 top-3"
                                                ><UserSvg
                                                /></span>
                                            </div>
                                        </div>
                                        <div class="" v-if="booking.travelers.price_per_traveller">
                                            <label
                                                for="name"
                                                class="text-base-90 text-sm font-medium"
                                            >Price Per Traveler</label
                                            >
                                            <div class="flex mt-1.5">
                                                <div
                                                    class="flex items-center gap-1.5  pl-1 rounded border border-base-30"
                                                >
                                                    <span
                                                        class="flex items-center text-base-100 whitespace-nowrap py-[9px] px-3  rounded-sm bg-base-20 text-[13px] font-medium"
                                                        >{{ currency }}</span
                                                    >
                                                    <Input
                                                        v-model="
                                                            booking.travelers.price_per_traveller
                                                        "
                                                        placeholder="$100"
                                                        class="w-full max-h-[42px] border-transparent"
                                                        type="number"
                                                        min="1"
                                                        :readonly="!editable"
                                                    />
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                                <!-- Traveller(s) Details -->

                                <div class="mt-12" v-if="isDynamicTraveller">
                                    <h3 class="text-xl">Traveler(s) Details</h3>
                                    <div class="border-b border-base-30 mt-4 mb-6"></div>
                                    <div class="space-y-6">
                                       
                                        <template v-for="(traveller, index) in booking.travelers.list" :key="`traveller-section-${index}`">
                                            
                                            <div class="space-y-6">
                                                <h4 class="mt-6 text-lg">
                                                    Traveler {{ index + 1 }}
                                                    <template v-if="!traveller.is_newly_added && index == 0">
                                                        (Lead Traveler)
                                                        <!-- {{ index === 0 ? "(Lead Traveler)" : (traveller.category ? `(${traveller.category})` : '') }} -->
                                                    </template>
                                                </h4>
                                                <div class="space-y-6">
                                                    <template v-for="(row, rowIndex) in traveller.additional_info" :key="`traveller-row-${index}-${rowIndex}`">
                                                       <div class="">
                                                           <div v-if="row.groupLabel" >
                                                               <label class="font-semibold block mb-3">
                                                                   {{ row.groupLabel }} <span class="text-alert-red">*</span>
                                                               </label>
                                                           </div>
                                                           <div class="flex gap-4 items-center ">
                                                               <template v-for="(column, columnIndex) in row.columns" :key="`traveller-column-${index}-${rowIndex}-${columnIndex}`">
                                                                   <div v-for="(field, fieldIndex) in column.fields" :key="fieldIndex" class="flex-1" :class="field.class">
                                                                       <label class="font-semibold block mb-3" v-if="field.label">
                                                                           {{ field.label }} <span  v-if="field.required" class="text-alert-red">*</span>
                                                                       </label>
                                                                       <!-- Select Field -->
           
                                                                       <template v-if="field.type === 'select' ">
                                                                           <v-select
                                                                               v-model="traveller[field.name]"
                                                                               :options="field.options"
                                                                               class="min-w-[147px] nationality"
                                                                               :label="field.options.label"
                                                                               :reduce="option => option.value"
                                                                               :disabled="!editable"
                                                                               :clearable="false"
                                                                           >
                                                                               <template #no-options>
                                                                                   <span>{{ field.placeholder }}</span>
                                                                               </template>
                                                                           </v-select>
                                                                       </template>
                                                                       <template v-else-if="field.type === 'paragraph' ">
                                                                        <div class="paragraph-wrapper">
                                                                            <component :is="'style'">
                                                                                .paragraph-wrapper {
                                                                                    --paragraphFontSize:{{ field.fontSize }}px;
                                                                                    --paragraphtextColor:{{field.textColor}};
                                                                                }
                                                                                
                                                                            </component>
                                                                            <p :style="{
                                                                                fontSize: field.fontSize,
                                                                                color: field.textColor
                                                                            }" class="text-[--paragraphtextColor] [font-size:var(--paragraphFontSize)]">{{ field.description }}</p>
                                                                        </div>
                                                                       </template>
           
                                                                       <!-- Text Field -->
                                                                       <template v-else-if="['text', 'number'].includes(field.type)">
                                                                           <Input
                                                                               :placeholder="field.placeholder"
                                                                               :type="field.type === 'number' ? 'number' : 'text'"
                                                                               class="min-h-[56px]"
                                                                               v-model="traveller[field.name]"
                                                                               :readonly="!editable"
                                                                           />
                                                                       </template>
           
                                                                       <!-- Email Field -->
                                                                       <template v-else-if="field.type === 'email'">
                                                                           <Input
                                                                               :placeholder="field.placeholder"
                                                                               type="email"
                                                                               class="min-h-[56px]"
                                                                               v-model="traveller[field.name]"
                                                                               :readonly="!editable"
                                                                           />
                                                                       </template>
           
                                                                       <!-- Telephone Field -->
                                                                       <template v-else-if="field.type === 'tel'">
                                                                           <Input
                                                                               :placeholder="field.placeholder"
                                                                               type="tel"
                                                                               class="min-h-[56px]"
                                                                               v-model="traveller[field.name]"
                                                                               :readonly="!editable"
                                                                           />
                                                                       </template>
           
                                                                       <!-- Date Field -->
                                                                       <template v-else-if="field.type === 'date'">
                                                                           <vue-date-picker
                                                                               :placeholder="field.label"
                                                                               :enable-time-picker="false"
                                                                               class="w-full dynamic-date-picker"
                                                                               format="yyyy-MM-dd"
                                                                               :readonly="!editable"
                                                                               v-model="traveller[field.name]"
                                                                           />
                                                                       </template>
           
                                                                       <!-- Country Field -->
                                                                       <template v-else-if="field.type === 'country'">
                                                                           <v-select
                                                                               v-model="traveller[field.name]"
                                                                               :options="nationalities"
                                                                               class="w-full nationality"
                                                                               :disabled="!editable"
                                                                           >
                                                                               <template #no-options>
                                                                                   <span>{{ field.placeholder }}</span>
                                                                               </template>
                                                                           </v-select>
                                                                       </template>
           
                                                                       <!-- Textarea Field -->
                                                                       <template v-else-if="field.type === 'textarea'">
                                                                           <textarea
                                                                               v-autoResize
                                                                               rows="2"
                                                                               :placeholder="field.placeholder"
                                                                               :readonly="!editable"
                                                                               class="mt-1.5 w-full border border-base-30 min-h-[180px] text-sm rounded shadow-1 py-2.5 px-4"
                                                                               v-model="traveller[field.name]"
                                                                           ></textarea>
                                                                       </template>
                                                                       <template v-else-if="field.type === 'radio'">
                                                                        <ul
                                                                            class="space-y-2 mt-1.5"
                                                                            
                                                                        >
                                                                            <li
                                                                                v-for="option in field.options"
                                                                                :key="
                                                                                    option.value
                                                                                "
                                                                            >
                                                                                <RadioToggle
                                                                                    :modelValue="traveller[field.name]"
                                                                                    @update:modelValue="
                                                                                        (val) => {
                                                                                            traveller[field.name] = val;
                                                                                        }
                                                                                    "
                                                                                    :label="
                                                                                        option.label
                                                                                    "
                                                                                    cssClass="!font-normal  !text-base-80"
                                                                                    :value="
                                                                                        option.label
                                                                                    "
                                                                                    :checked="traveller[field.name] === option.label"
                                                                                    :name="
                                                                                        field.name ??
                                                                                        'no-name'
                                                                                    "
                                                                                    :disabled="!editable"
                                                                                    :class="{
                                                                                        'opacity-50 ':
                                                                                            field.disable,
                                                                                    }"
                                                                                />
                                                                            </li>
                                                                        </ul>
                                                                       </template>
                                                                       <template v-else-if="field.type === 'checkbox'">
                                                                        <ul
                                                                            class="space-y-2 mt-1.5"
                                                                            
                                                                        >
                                                                            <li
                                                                                v-for="option in field.options"
                                                                                :key="
                                                                                    option.label
                                                                                "
                                                                                :class="{
                                                                                    'pointer-events-none cursor-pointer':
                                                                                        !editable,
                                                                                }"
                                                                            >
                                                                                <CheckBox
                                                                                    :name="
                                                                                        field.name ??
                                                                                        'no-name'
                                                                                    "
                                                                                    :label="
                                                                                        option.label
                                                                                    "
                                                                                    :disabled="!editable"
                                                                                    :checked="isArrayAndIncludes(field.value, option.label)"
                                                                                    cssClass="font-normal  text-base-80"
                                                                                    :value="
                                                                                        option.label
                                                                                    "
                                                                                    :class="{
                                                                                        'opacity-50 ':
                                                                                            field.disable,
                                                                                    }"
                                                                                    @click.prevent="
                                                                                        (() => {
                                                                                            let arr = ensureArray(field.value);
                                                                                            if (arr.includes(option.label)) {
                                                                                                arr.splice(arr.indexOf(option.label), 1);
                                                                                            } else {
                                                                                                arr.push(option.label);
                                                                                            }
                                                                                            field.value = arr;
                                                                                            traveller[field.name] = arr;
                                                                                        })()
                                                                                    "
                                                                                />
                                                                            </li>
                                                                        </ul>
                                                                       </template>
           
                                                                       <ValidationError
                                                                           :errors="validationErrors[`booking.travelers.list.${index}.${field.name}`]"
                                                                       />
                                                                   </div>
                                                               </template>
                                                           </div>

                                                       </div>
                                                    </template>

                                                </div>

                                            </div>
                                        </template>
                                    </div>
                                </div>
                                <div class="mt-12" v-else>
                                    <h3 class="text-xl">Traveler(s) Details</h3>
                                    <div
                                        class="border-b border-base-30 mt-4 mb-6"
                                    ></div>
                                    <div class="space-y-6">
                                        <template
                                            v-for="(traveller, index) in booking
                                                .travelers.list"
                                        >
                                            <h4 class="mt-6 text-lg">
                                                Traveler {{ index + 1 }}
                                                <template
                                                    v-if="!traveller.is_newly_added && index == 0"
                                                > (Lead Traveler) 
                                                <!-- {{ index == 0 ? "(Lead Traveler)" : (traveller.category ? `(${traveller.category})` : '') }} -->
                                            </template>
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
                                                    <div>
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
                                                            :disabled="!editable"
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
                                                                validationErrors[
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
                                                            :readonly="!editable"
                                                        />
                                                        <ValidationError
                                                            :errors="
                                                                validationErrors[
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
                                                            :readonly="!editable"
                                                        />
                                                        <ValidationError
                                                            :errors="
                                                                validationErrors[
                                                                    `booking.travelers.list.${index}.last_name`
                                                                ]
                                                            "
                                                        />
                                                    </div>
                                                </div>
                                            </div>
                                            <div
                                                v-if="traveller.leader"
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
                                                        :readonly="!editable"
                                                    />
                                                    <ValidationError
                                                        :errors="
                                                            validationErrors[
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
                                                        type="email"
                                                        class="min-h-[56px]"
                                                        v-model="traveller.phone"
                                                        :readonly="!editable"
                                                    />
                                                    <ValidationError
                                                        :errors="
                                                            validationErrors[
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
                                                            :readonly="!editable"
                                                        />

                                                        <Input
                                                            placeholder="MM"
                                                            type="number"
                                                            class="min-h-[56px]"
                                                            v-model="
                                                                traveller.dob.month
                                                            "
                                                            :readonly="!editable"
                                                        />

                                                        <Input
                                                            placeholder="YYYY"
                                                            type="number"
                                                            class="min-h-[56px]"
                                                            v-model="
                                                                traveller.dob.year
                                                            "
                                                            :readonly="!editable"
                                                        />
                                                    </div>
                                                    <ValidationError
                                                        :errors="
                                                            validationErrors[
                                                                `booking.travelers.list.${index}.dob.year`
                                                            ]
                                                        "
                                                    />
                                                    <ValidationError
                                                        :errors="
                                                            validationErrors[
                                                                `booking.travelers.list.${index}.dob.month`
                                                            ]
                                                        "
                                                    />
                                                    <ValidationError
                                                        :errors="
                                                            validationErrors[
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
                                                        label="Select Filter"
                                                        :disabled="!editable"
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
                                                            validationErrors[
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
                                <div class="mt-12" v-if="add_ons.length > 0">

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
                                                    class="px-6 py-3 text-base-70 font-medium text-sm text-center"
                                                >
                                                    S.N
                                                </th>
                                                <th
                                                    class="px-6 py-3 text-base-70 font-medium text-sm text-left"
                                                >
                                                    Add-on
                                                </th>
                                                <th
                                                    class="px-6 py-3 text-base-70 font-medium text-sm text-left"
                                                >
                                                    Qty
                                                </th>
                                                <th
                                                    class="px-6 py-3 text-base-70 font-medium text-sm w-[130px]"
                                                >
                                                    Cost
                                                </th>
                                            </tr>
                                            </thead>
                                            <tbody class="w-full">
                                            <template
                                                v-for="(
                                                        add_on, index
                                                    ) in add_ons"
                                            >
                                                <tr
                                                    class="even:bg-base-10  odd:rounded-lg rounded-2xl border-b border-base-20 last:border-b-0"
                                                >
                                                    <td
                                                        class="px-6 py-4 font-medium whitespace-nowrap text-sm text-base-90 w-[72px]"
                                                    >
                                                        {{ index + 1 }}.
                                                    </td>

                                                    <td
                                                        class="px-6 py-4 text-sm min-w-[200px] text-base-100"
                                                    >
                                                        {{ add_on.title }}
                                                    </td>

                                                    <td
                                                        class="px-6 py-4 text-sm min-w-[200px] text-base-100"
                                                    >
                                                        {{ add_on.quantity }}
                                                    </td>

                                                    <td
                                                        class="px-6 py-4 text-sm text-center text-base-70"
                                                    >
                                                        {{ add_on.cost }}
                                                    </td>
                                                </tr>
                                            </template>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <!-- Room Details -->
                                <div class="mt-12" v-if="rooms.length > 0">
                                    <h3 class="text-xl">Rooms Details</h3>

                                    <div
                                        class="mt-8 border border-base-20 rounded-lg small-v-scroll overflow-x-auto overflow-y-hidden"
                                    >
                                        <table class="w-full rounded-lg">
                                            <thead class="w-full">
                                            <tr
                                                class="rounded-t-2xl bg-base-10 border-b border-base-20"
                                            >
                                                <th
                                                    class="px-6 py-3 text-base-70 font-medium text-sm text-center"
                                                >
                                                    S.N
                                                </th>
                                                <th
                                                    class="px-6 py-3 text-base-70 font-medium text-sm text-left"
                                                >
                                                    Room
                                                </th>
                                                <th
                                                    class="px-6 py-3 text-base-70 font-medium text-sm text-left"
                                                >
                                                    Qty
                                                </th>
                                                <th
                                                    class="px-6 py-3 text-base-70 font-medium text-sm w-[130px]"
                                                >
                                                    Cost
                                                </th>
                                            </tr>
                                            </thead>
                                            <tbody class="w-full">
                                            <template
                                                v-for="(room, index) in rooms"
                                            >
                                                <tr
                                                    class="rounded-2xl border-b border-base-20 last:border-b-0"
                                                >
                                                    <td
                                                        class="px-6 py-4 font-medium whitespace-nowrap text-sm text-base-90 w-[72px]"
                                                    >
                                                        {{ index + 1 }}.
                                                    </td>

                                                    <td
                                                        class="px-6 py-4 text-sm min-w-[200px] text-base-100"
                                                    >
                                                        {{ room.title }}
                                                    </td>

                                                    <td
                                                        class="px-6 py-4 text-sm min-w-[200px] text-base-100"
                                                    >
                                                        {{ room.quantity }}
                                                    </td>

                                                    <td
                                                        class="px-6 py-4 text-sm text-center text-base-70"
                                                    >
                                                        {{ room.cost }}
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
                                                    <div
                                                        class="flex items-center gap-1.5  pl-1 rounded border border-base-30"
                                                    >
                                                        <span
                                                            class="flex items-center text-base-100 whitespace-nowrap py-[13px] px-3  rounded-sm bg-base-20 text-[13px] font-medium"
                                                            >{{ currency }}</span
                                                        >
                                                        <Input
                                                        v-model="
                                                            booking.payment.total
                                                        "
                                                            placeholder="$6000"

                                                            class="w-full min-h-[54px] border-transparent"
                                                            type="text"
                                                            readonly
                                                        />
                                                    </div>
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
                                                        booking.incompletepayment
                                                            .total
                                                    "
                                                            placeholder="$6000"

                                                            class="w-full min-h-[54px] border-transparent"
                                                            type="text"
                                                            readonly
                                                        />
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                        <AlertBox v-if="booking.travelers.price_per_traveller && booking.date.booked" class="mt-4">
                                            This booking was manually added on <span class="font-semibold">{{ booking.date.booked}}</span>.
                                        </AlertBox>
                                        
                                        <AlertBox v-else-if="booking.is_status_updated && booking.status_updated_at && booking.status_updated_by_user" class="mt-4">
                                            This booking was marked as <strong class="lowercase">{{ booking.status }}</strong> by <span class="font-semibold">{{ booking.status_updated_by_user}}</span> on <span class="font-semibold">{{ booking.status_updated_at}}</span>.
                                        </AlertBox>
                                        
                                        <AlertBox v-else-if="booking.manually_completed && booking.manually_completed_at && booking.manually_completed_by_user" class="mt-4">
                                            This booking was marked as <strong class="font-semibold">complete</strong> by <span class="font-semibold">{{ booking.manually_completed_by_user}}</span> on <span class="font-semibold">{{ booking.manually_completed_at}}</span>.
                                        </AlertBox>
                                         
                                        <div class="space-y-4 mt-12" v-if="booking.customer_note">
                                            <label class="font-semibold text-xl"
                                            >Special Requests/Comments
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
                                            >Your Notes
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
                                </div>
                            </div>
                            <div class=" max-w-[352px] w-full ">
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
                                            <div
                                                class="flex text-sm justify-between gap-3"
                                                v-if="booking.package_name"
                                            >
                                                <label class="basis-[135px] text-base-70 "
                                                >Package:</label
                                                >
                                                <strong class="flex-1 text-right">
                                                    {{
                                                        booking.package_name
                                                    }}
                                                </strong>
                                            </div>
                                            <div  class="space-y-1.5"  v-if="booking.trip?.type == 'single day'">
                                                <div
                                                    class="flex text-sm justify-between gap-3"
                                                    v-if="booking.trip?.hours || booking.trip?.minutes"
                                                >
                                                    <label class="basis-[135px] text-base-70 "
                                                    >Duration:</label
                                                    >
                                                    <strong class="flex-1 text-right">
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
                                                    <strong class="flex-1 text-right">
                                                        {{
                                                            booking?.bookingDate?.date ??
                                                            booking.date.start
                                                        }}
                                                    </strong>
                                                </div>
                                                <div v-if="booking?.bookingDate?.time"
                                                     class="flex text-sm justify-between gap-3"
                                                >
                                                    <label class="basis-[135px] text-base-70">
                                                        Time:
                                                    </label>
                                                    <strong class="flex-1 text-right">
                                                        {{ booking.bookingDate.time }}
                                                    </strong>
                                                </div>
                                                <div
                                                    class="flex text-sm justify-between gap-3"
                                                >
                                                    <label class="basis-[135px] text-base-70">
                                                        No. of Travelers:
                                                    </label>
                                                    <strong class="flex-1 text-right">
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
                                                    <strong class="flex-1 text-right">
                                                        {{ booking.trip.duration }}</strong
                                                    >
                                                </div>
                                                <div
                                                    class="flex text-sm justify-between gap-3"
                                                >
                                                    <label class="basis-[135px] text-base-70"
                                                    >Starts on:</label
                                                    >
                                                    <strong class="flex-1 text-right">
                                                        {{ booking.date.start }}
                                                    </strong>
                                                </div>
                                                <div
                                                    class="flex text-sm justify-between gap-3"
                                                >
                                                    <label class="basis-[135px] text-base-70"
                                                    >Ends on:</label
                                                    >
                                                    <strong class="flex-1 text-right">
                                                        {{ booking.date.end }}
                                                    </strong>
                                                </div>
                                                <div
                                                    class="flex text-sm justify-between gap-3"
                                                >
                                                    <label class="basis-[135px] text-base-70"
                                                    >No. of Travelers:</label
                                                    >
                                                    <strong class="flex-1 text-right">
                                                        {{
                                                            booking.travelers.total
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
                                                        Traveler(s):
                                                    </label>
                                                    <div
                                                        v-if="booking.travelers.price_per_traveller"
                                                        class="flex justify-between items-center gap-4">
                                                        <span class="block mt-1 flex-1 text-sm text-[rgb(var(--base-color-70))]">
                                                        {{ booking.travelers.total }} x
                                                        {{ currency }}
                                                        {{ booking.travelers?.price_per_traveller}}
                                                        </span>
                                                        <strong class="font-semibold text-base-100 text-sm">
                                                            {{ currency }}{{  booking.travelers.total * booking.travelers.price_per_traveller }}
                                                        </strong>
                                                    </div>
                                                    <div v-else v-for="(price_detail, index) in price_details" :key="index"
                                                        class="flex justify-between items-center gap-4">
                                                        <span class="block mt-1 flex-1 text-sm text-[rgb(var(--base-color-70))]">
                                                        {{ price_detail.label }}: {{ price_detail.quantity }} x
                                                        {{ currency }}
                                                        {{ price_detail.price}}
                                                        <span
                                                            v-if="price_detail.discount > 0"
                                                            class="bg-alert-green py-[1px] inline-block px-2 text-[12px] align-text-bottom rounded-[32px] font-semibold text-white"
                                                        >
                                                            <span v-if="roundOffDiscount == 0">
                                                                {{ parseFloat(Number((price_detail.discount / (price_detail.base_price + price_detail.discount)) * 100).toFixed(2)) }}% Off
                                                            </span>
                                                            <span v-else>
                                                                {{ Math.round(Number((price_detail.discount / (price_detail.base_price + price_detail.discount)) * 100)) }}% Off
                                                            </span>
                                                        </span>
                                                        </span>
                                                        <strong class="font-semibold text-base-100 text-sm">
                                                            {{ currency }}{{ (price_detail.base_price) * price_detail.quantity }}
                                                        </strong>
                                                    </div>
                                                </p>
                                            </div>

                                            <!-- Accommodation(s) Section -->
                                            <div  v-if="rooms.length">
                                                <label class="text-sm block font-semibold">
                                                    Accommodation(s):
                                                </label>
                                                <p v-for="(room, index) in rooms" :key="index"
                                                class="flex justify-between  text-base-100">
                                                    <span class="block mt-1 flex-1 text-sm text-[rgb(var(--base-color-70))]">
                                                    {{ room.title }}: {{ room.quantity }} x
                                                    {{ currency }}{{ room.base_price }}
                                                    </span>
                                                    <strong class="font-semibold text-base-100">
                                                        {{ currency }}{{ room.base_price * room.quantity }}
                                                    </strong>
                                                </p>
                                            </div>

                                            <!-- Add-ons Section -->
                                            <div class=" space-y-1">
                                                <div v-if="add_ons.length">
                                                    <p class="text-base-100">
                                                        <label class="text-sm block font-semibold">
                                                            Add-ons
                                                        </label>
                                                        <div v-for="(add_on, index) in add_ons" :key="index"
                                                            class="flex justify-between items-center gap-4">
                                                            <span class="block mt-1 flex-1 text-sm text-[rgb(var(--base-color-70))]">
                                                            {{ add_on.title }}: {{ add_on.quantity }} x
                                                            {{ currency }}{{ add_on.base_price }}
                                                            </span>
                                                            <strong class="font-semibold text-base-100 text-sm">
                                                                {{ currency }}{{ add_on.quantity * add_on.base_price }}
                                                            </strong>
                                                        </div>
                                                    </p>
                                                </div>

                                                <!-- Booking Fee Section -->
                                                <div v-if="booking_fee && booking_fee.show_booking_fee && booking_fee.amount > 0" class="flex items-center justify-between">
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

                                                <div v-if="booking.coupon_discount" class="flex items-center justify-between">
                                                    <span class="inline-flex gap-2 text-sm text-[rgb(var(--base-color-70))]">
                                                    Coupon Discount</span>
                                                        <strong class="font-semibold text-base-100 text-sm">
                                                            -{{ currency }}{{ booking.coupon_discount }}
                                                        </strong>
                                                </div>
                                                <div v-if="booking.discount_on_full_payment" class="flex items-center justify-between">
                                                    <span class="inline-flex gap-2 text-sm text-[rgb(var(--base-color-70))]">
                                                    Discount</span>
                                                        <strong class="font-semibold text-base-100 text-sm">
                                                            -{{ currency }}{{ booking.discount_on_full_payment }}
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
                                                v-if="payment.due_amount > 0"
                                                class="flex items-center text-base-100 justify-between mt-2"
                                            >
                                                <p class="text-sm text-base-70">Amount Due</p>
                                                <p class=" font-semibold ">
                                                    {{ currency }}{{ payment.due_amount }}
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-6 px-4">
                                        <div
                                            v-if="!paymentComplete && booking.status == 'Partial Paid' && payment_link"
                                            class="text-base-100 mt-2"
                                        >
                                            <label for="status" class=" font-semibold my-4 block">Remaining Payment Link:</label>
                                            <div class="relative">
                                                <input
                                                    id="payment_link"
                                                    class="rounded shadow-1 h-11 border border-base-30 w-full text-base-100 placeholder-base-50 text-sm py-2.5 pl-4 pr-12 overflow-hidden text-ellipsis "
                                                    type="text"
                                                    readonly
                                                    :value="
                                                        payment_link
                                                    "
                                                />
                                               <button
                                                    type="button"
                                                    class="absolute top-1/2 right-2 -translate-y-1/2 text-sm font-medium text-base-70 hover:text-primary-100 p-2"
                                                    @click="copyToClipboard"
                                                >
                                                    <CheckIcon
                                                        class="w-5 h-5 inline-block"
                                                        v-if="isCopied"
                                                    />
                                                    <CopySvg 
                                                        v-else
                                                        class="w-5 h-5 inline-block"
                                                    />
                                                </button>
                                            </div>
                                        </div>
                                        <!-- <button @click="showMarkAsCompleteModal = !showMarkAsCompleteModal"
                                                class="bg-secondary-100 inline-flex gap-3 hover:opacity-90 items-center text-white pl-2 pr-6 py-2 text-lg rounded-full"
                                        >
                                            <span
                                                class="w-12 h-12 bg-white text-secondary-100 rounded-full flex items-center justify-center"
                                            >
                                                <svg
                                                    width="24"
                                                    height="24"
                                                    viewBox="0 0 24 24"
                                                    fill="none"
                                                    xmlns="http://www.w3.org/2000/svg"
                                                >
                                                    <path
                                                        d="M0.818848 11.7609C4.16338 15.3797 7.40619 18.6375 10.5234 22.7578C13.9124 16.0172 17.3812 9.25312 23.1046 1.92796L21.5624 1.22156C16.7296 6.34687 12.9749 11.1984 9.71244 16.9641C7.44369 14.9203 3.77713 12.0281 1.53838 10.5422L0.818848 11.7609Z"
                                                        fill="currentcolor"
                                                    />
                                                </svg>
                                            </span>
                                            Payment Complete
                                        </button> -->
                                        <div
                                            class="text-base-100 mt-2"
                                        >
                                            <label for="status" class=" font-semibold my-4 block">Booking Status:</label>
                                            <v-select
                                                v-model="booking.status"
                                                class="w-full payment-status text-sm"
                                                :options="statusOptions"
                                                clearable
                                                label="status"
                                                selectOnTab
                                                placeholder="Choose Status"
                                                :value="'Completed'"
                                                :disabled="!editable"
                                            >
                                            </v-select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <Modal v-if="showMarkAsCompleteModal"
                   class=""
                   :max-height="'max-height-auto'"
                   :maxWidth="'max-w-[537px]'"
                   :overflow-true="'overflow-y-hidden'"
                   title=""
                   @closeModal="closeCompletedModal"
            >
                <div class="text-center">
                    <span
                        class="w-12 h-12 mx-auto text-white bg-secondary-100 rounded-full flex items-center justify-center"
                    >
                        <svg
                            width="24"
                            height="24"
                            viewBox="0 0 24 24"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <path
                                d="M0.818848 11.7609C4.16338 15.3797 7.40619 18.6375 10.5234 22.7578C13.9124 16.0172 17.3812 9.25312 23.1046 1.92796L21.5624 1.22156C16.7296 6.34687 12.9749 11.1984 9.71244 16.9641C7.44369 14.9203 3.77713 12.0281 1.53838 10.5422L0.818848 11.7609Z"
                                fill="currentcolor"
                            />
                        </svg>
                    </span>
                    <h3 class="mt-4 text-xl">Mark This Payment Complete</h3>
                    <p class="mt-3 text-base-70">
                        By confirming, you acknowledge that this payment will be
                        marked as complete and cannot be reversed. Please ensure
                        all details are accurate before proceeding. Are you
                        certain you want to finalize this action?
                    </p>
                    <div class="mt-6">
                        <Button :disabled="loading" @click.once="markAsComplete">
                            <spinner-svg1
                                v-if="loading"
                                class="mr-1 inline mb-0.5"
                            />
                            Confirm!
                        </Button>
                    </div>
                </div>
            </Modal>
            <DeleteModal
                v-if="showDeleteModal"
                :submitting="isDeleting"
                @confirm-delete="deleteCurrentBooking"
                @cancel-delete="
                    showDeleteModal = false;
                "
            />
        </main>
    </Layout>
</template>
<style lang="scss">
.nationality.vs--searchable .vs__dropdown-toggle {
    @apply min-h-[56px];
}
.payment-status .vs__dropdown-menu {
    @apply relative transition-all duration-300 ease-in-out;
}
.dynamic-date-picker .dp__input{
    @apply h-14;
}
</style>
