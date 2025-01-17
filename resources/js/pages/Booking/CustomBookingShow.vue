<script setup lang="ts">
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import { AxiosError, AxiosResponse } from "axios";
import { computed, onMounted, ref, watch } from "vue";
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
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
import PreviewSvg from "@/svgs/PreviewSvg.vue";
import { useAuthStore } from "@/store/useAuthStore.ts";
import { useSeoStore } from "@/store/seo.store.ts";
import AlertBox from "@/components/AlertBox.vue";

const authStore = useAuthStore();
const seoStore = useSeoStore();
const location = useRoute();
const router = useRouter();
const toast = createToaster();
const honorifics = ref([{ title: "Mr." }, { title: "Mrs." }, { title: "Ms." }]);
const editable = ref(false);

const booking = ref<Booking>({
    source:{
        booking_code:'',
        title:'',
        isCompleted:false,
        start_at:'',
        end_at:'',
        max_travelers:'',
        payment_type:'',
        price:null,
        description:'',
        lead_traveler:{
            honorifics:'',
            first_name:'',
            last_name:'',
            phone:'',
            email:'',
            dob: {
                day: 0,
                month: 0,
                year: 0,
            },
            country:'',

        },
        trip:{
            duration_type: '',
            duration_value_day:'',
            hours:'',
            minutes:'',
            name:'',
            slug:'',
            type:'',
        },
    },
    payment:{
        amount: null,
        booked_at:'',
        currency:'',
        status:'',
        payment_gateway:{
            id:null,
            name:'',
        },
    },

    type:''
});
 const bookedDate = computed(() => {
      return booking.value.payment.booked_at.split(' ')[0];
    });

const loading = ref(false);


interface Booking {
    source?:{
        booking_code:string,
        title:string,
        isCompleted:boolean,
        start_at:string,
        end_at:string,
        max_travelers:string,
        payment_type:string,
        price:number,
        description:string,
        lead_traveler?:{
            honorifics:string,
            first_name:string,
            last_name:string,
            phone:string,
            email:string,
            dob?:{
                day?:number,
                month?:number,
                year?:number,
            },
            country?:string,
        }
        trip?:{
            duration_type: string,
            duration_value_day:string,
            hours:string,
            minutes:string,
            name:string,
            slug:string,
            type:string,
        },
    },
    payment?:{
        amount:number,
        booked_at:string,
        currency:string,
        status:string,
        payment_gateway?:{
            id:number,
            name:string,
        }
    },
    type?:string
}





async function fetchBooking(): void {
    try {
        const response = await getBookingBySlug(location.params.code);
        booking.value = response.data;
    } catch (error) {
        toast.error(error.response);
    }
}

const paymentPreferences = ref([
        { title: 'Group Payment', slug: 'group-payment', value: 0, is_default: true },
        { title: 'Individual Payment', slug: 'individual-payment', value: 1, is_default: false },
    ]);

onMounted(() => {
    fetchBooking();
});

function goBack(): void {
    router.go(-1);
}



    const formattedDescription = computed(() => {
      const description = booking.value.source.description;
      if (description?.blocks?.length) {
        return description.blocks.map((block) => block.data.text).join('\n');
      }
      return '';
    });
</script>

<template>
    <Layout>
        <Header />
        <main>
            <AsideMenu />
            <section class=" pl-[282px] overflow-x-hidden">
                <div class="max-w-[1139px] py-6 px-8 bg-white mx-auto">
                    <div class="flex items-center justify-between gap-4">
                        <div class="flex items-center">
                            <router-link
                                :to="{ name: 'custom-booking' }"
                                class="hover:text-primary-100 border-r border-base-30 mr-4 pr-4"
                            >
                                <ArrowLeftSvg />
                            </router-link>
                            <h2 class="text-3xl">
                                 #{{ booking.source.booking_code }} - 
                                 {{ booking.source.lead_traveler.full_name }} 
                            </h2>
                            <span
                                v-if="booking.payment.status == 'Pending'"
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
                                            v-model="bookedDate"
                                          
                                        />
                                        <!-- <ValidationError
                                            :errors="
                                                validationErrors[
                                                    'booking.date.booked'
                                                ]
                                            "
                                        /> -->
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
                                             v-model="booking.source.start_at"
                                            format="yyyy-MM-dd"
                                            :readonly="!editable"
                                         
                                        />
                                        <!-- <ValidationError
                                            :errors="
                                                validationErrors[
                                                    'booking.date.start'
                                                ]
                                            "
                                        /> -->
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
                                             v-model="booking.source.end_at"
                                            format="yyyy-MM-dd"
                                            :readonly="!editable"
                                          
                                        />
                                        <!-- <ValidationError
                                            :errors="
                                                validationErrors[
                                                    'booking.date.end'
                                                ]
                                            "
                                        /> -->
                                    </div>
                                    <div class="" v-if="booking.type=='custom-booking'">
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
                                                <div>
                                                    <v-select
                                                        v-model="
                                                           booking.source.lead_traveler.honorific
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
                                             
                                                </div>

                                                <div class="flex-1">
                                                    <Input
                                                        placeholder="First Name"
                                                        type="text"
                                                        class="min-h-[56px]"
                                                        v-model="booking.source.lead_traveler.first_name "
                                                        :readonly="!editable"
                                                    />
                                                   
                                                </div>
                                                <div class="flex-1">
                                                    <Input
                                                        placeholder="Last Name"
                                                        type="text"
                                                        class="min-h-[56px]"
                                                        v-model="
                                                                booking.source.lead_traveler.last_name 
                                                            "
                                                        :readonly="!editable"
                                                    />
                                                  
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
                                                <Input
                                                    placeholder="Email Address"
                                                    type="email"
                                                    class="min-h-[56px]"
                                                     v-model="  booking.source.lead_traveler.email"
                                                    :readonly="!editable"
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
                                                    v-model="  booking.source.lead_traveler.phone"
                                                    :readonly="!editable"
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
                                                        v-model="booking.source.lead_traveler.dob.day"
                                                        :readonly="!editable"
                                                    />

                                                    <Input
                                                        placeholder="MM"
                                                        type="number"
                                                        class="min-h-[56px]"
                                                        v-model="
                                                            booking.source.lead_traveler.dob.month
                                                        "
                                                        :readonly="!editable"
                                                    />

                                                    <Input
                                                        placeholder="YYYY"
                                                        type="number"
                                                        class="min-h-[56px]"
                                                        v-model="booking.source.lead_traveler.dob.year"
                                                        :readonly="!editable"
                                                    />
                                                </div>
                                              
                                               
                                               
                                            </div>

                                            <div class="space-y-3 flex-1">
                                                <label class="font-semibold"
                                                >Nationality
                                                    <span class="text-alert-red"
                                                    >*</span
                                                    ></label
                                                >

                                                <v-select
                                                    v-model="booking.source.lead_traveler.country"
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
                                               
                                            </div>
                                        </div>
                             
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
                                        
                                    >
                                        <div class="space-y-1.5 flex-1" 
                                       >
                                            <label class="font-semibold"
                                            >Payment Gateway
                                            </label>
                                            <Input
                                                placeholder="Stripe"
                                                type="text"
                                                class="min-h-[56px]"
                                                v-model="booking.payment.payment_gateway.name"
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
                                                        booking.payment.amount
                                                    "
                                                    readonly
                                                />
                                                <span
                                                    class="border flex items-center border-base-30 rounded-r-lg px-3 font-medium py-2"
                                                >{{  booking.payment.currency }}</span
                                                >
                                            </div>
                                        </div>
                                    </div>

                                    <div class="space-y-4 mt-12" v-if="booking.source.description">
                                        <label class="font-semibold text-xl"
                                        >Customer Notes
                                        </label>
                                        <textarea
                                            v-autoResize
                                            rows="2"
                                            readonly="true"
                                            class="mt-1.5 w-full border border-base-30 min-h-[180px] text-sm rounded shadow-1 py-2.5 px-4"
                                            :value="formattedDescription"
                                        ></textarea>
                                    </div>
                                    
                                  
                                </div>
                            </div> 
                        </div>
                         <div class=" max-w-[352px] w-full">
                            <div
                                class="   bg-primary-10 sticky top-20  rounded-lg p-6"
                               
                            >
                                <h4 class="text-xl text-base-90">
                                    Booking Summary
                                </h4>
                                <div class="" v-if="booking.type=='custom-booking'">
                                    <div class="my-4 border-base-30 border-b"></div>
                                    <div
                                        class="space-y-1.5"
                                           v-if="booking.source?.trip?.type == 'Day' "
                                    >
                                        <div
                                            class="flex text-sm justify-between gap-3"
                                        >
                                            <label class="basis-[135px] text-base-70 "
                                            >Duration:</label
                                            >
                                            <strong class="flex-1">
                                                {{
                                                    booking.source.trip.hours
                                                        ? `${booking.source.trip.hours} hrs`
                                                        : ""
                                                }}
                                                {{
                                                    booking.source.trip.minutes
                                                        ? `${booking.source.trip.minutes} mins`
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
                                                    booking.source.time ??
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
                                                    booking.source.max_travelers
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
                                                {{  booking.source.duration_value_day }}</strong
                                            >
                                        </div>
                                        <div
                                            class="flex text-sm justify-between gap-3"
                                        >
                                            <label class="basis-[135px] text-base-70"
                                            >Starts on:</label
                                            >
                                            <strong class="flex-1">
                                                {{ booking.source.start_at }}
                                            </strong>
                                        </div>
                                        <div
                                            class="flex text-sm justify-between gap-3"
                                        >
                                            <label class="basis-[135px] text-base-70"
                                            >Ends on:</label
                                            >
                                            <strong class="flex-1">
                                                {{ booking.source.end_at }}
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
                                                    booking.source.max_travelers
                                                }}</strong
                                            >
                                        </div>
                                    </div>
                                </div>
                                <div class="my-3 border-base-30 border-b"></div>
                                <h4 class="text-lg text-base-90">
                                    Price Details
                                </h4>

                              
                                <div class="my-3 border-base-30 border-b"></div>
                                <div
                                    class="flex items-center text-base-100 font-semibold justify-between mt-2"
                                >
                                    <p class="">Total:</p>
                                    <p class="text-xl">
                                        {{  booking.payment.currency }} {{  booking.source.price }}
                                    </p>
                                </div>

                                <div >
                                    <div class="my-3 border-base-30 border-b"></div>
                                    <div
                                        class="flex items-center text-base-100 justify-between mt-2"
                                    >
                                        <p class="text-sm text-base-70">Paid Amount</p>
                                        <p class=" font-semibold ">
                                            {{ booking.payment.currency }} {{ booking.payment.amount }}
                                        </p>
                                    </div>
                                    <div
                                        class="flex items-center text-base-100 justify-between mt-2"
                                        v-if="booking.payment.price > booking.payment.amount"
                                    >
                                        <p class="text-sm text-base-70">Amount Due</p>
                                        <p class=" font-semibold ">
                                            {{ booking.payment.currency }} {{ booking.payment.price -booking.payment.amount   }}
                                        </p>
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
    @apply min-h-[56px];
}
</style>
