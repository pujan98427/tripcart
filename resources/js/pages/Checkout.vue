<script  lang="ts" setup >
import SiteBranding from "@/components/SiteBranding.vue";
import { onMounted, ref } from 'vue';
import AddSvg from '@/svgs/AddSvg.vue';
import Input from '@/components/Input.vue';
import Button from '@/components/Button.vue';
import RadioButton from "@/components/RadioButton.vue";
import RadioToggle from "@/components/RadioToggle.vue";
import CheckBox from "@/components/CheckBox.vue";
import vSelect from 'vue-select';
import 'vue-select/dist/vue-select.css';
import { useRouter } from 'vue-router';
import { Menu, MenuButton, MenuItem, MenuItems } from '@headlessui/vue';
import Warning from "@/components/Warning.vue";
import axios, { AxiosError, AxiosResponse } from 'axios';
import { createToaster } from '@/toast';

const amount = ref(null);
const paymentType = ref(null);
const redirectLink = ref(null);
const toast = createToaster();
const paymentGateways = ref<Array<any>>([]);
const router = useRouter();
const chooseXtraServices = ref([
    {
        label: 'Nepal',
    },
    {
        label: 'India',
    },
    {
        label: 'China',
    },
]);

onMounted(() => {
    fetchPaymentGateways();
    //   window.addEventListener('message', function(event) {
    //     if(event.data.paymentStatus === 'success'){
    //       router.push({
    //         name: 'payment-successful',
    //       });
    //     }else{
    //       router.push({
    //         name: 'payment-unsuccessful',
    //       });
    //     }
    //   }, false);
});

function goToPaymentUnsuccessfull() {
    router.push({
        name: 'payment-unsuccessful',
    });
}
function showSuccessfulInfo() {
    router.push({
        name: 'payment-successful',
    });
}

const fetchPaymentGateways = (): void => {
    axios
        .get('/api/v1/user-payment-gateways')
        .then((response: AxiosResponse) => {
            paymentGateways.value = response.data.data;
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            toast.error(error.response.data.message);
        });
};

const confirmBooking = (): void => {
    if (paymentType.value === null || amount.value == null) {
        toast.error('Please select payment type and enter amount');
    } else {
        const formData = ref({});
        formData.value['paymentType'] = paymentType.value;
        formData.value['amount'] = amount.value;
        axios
            .post('/api/v1/payments/book', { ...formData.value })
            .then((response: AxiosResponse) => {
                redirectLink.value = response.data.data.link;

                const myURL = redirectLink.value;
                const title = 'Booking payment';
                const myWidth = 1200;
                const myHeight = 900;

                const left = (screen.width - myWidth) / 2;
                const top = (screen.height - myHeight) / 4;

                const paymentWindow = window.open(
                    myURL,
                    title,
                    `toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=no, resizable=no, copyhistory=no, width=${myWidth}, height=${myHeight}, top=${top}, left=${left}`
                );
            })
            .catch((error: AxiosError) => {
                // @ts-expect-error
                toast.error(error.response.data.message);
            });
    }
};

</script>
<template>
    <div class="bg-base-20 min-h-full ">
        <div class="py-4  border-b border-base-20 bg-white">
            <div class="flex items-center justify-between gap-4 container-1320 mx-auto ">
                <SiteBranding class="inline-flex" main />
                <div class=" text-lg text-alert-green inline-flex gap-2">
                    <span>
                        <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M17 10.9579V8.95789C17 6.19646 14.7614 3.95789 12 3.95789C9.23858 3.95789 7 6.19646 7 8.95789V10.9579M12 15.4579V17.4579M8.8 21.9579H15.2C16.8802 21.9579 17.7202 21.9579 18.362 21.6309C18.9265 21.3433 19.3854 20.8843 19.673 20.3199C20 19.6781 20 18.838 20 17.1579V15.7579C20 14.0777 20 13.2376 19.673 12.5959C19.3854 12.0314 18.9265 11.5725 18.362 11.2849C17.7202 10.9579 16.8802 10.9579 15.2 10.9579H8.8C7.11984 10.9579 6.27976 10.9579 5.63803 11.2849C5.07354 11.5725 4.6146 12.0314 4.32698 12.5959C4 13.2376 4 14.0777 4 15.7579V17.1579C4 18.838 4 19.6781 4.32698 20.3199C4.6146 20.8843 5.07354 21.3433 5.63803 21.6309C6.27976 21.9579 7.11984 21.9579 8.8 21.9579Z"
                                stroke="currentcolor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                    Secure Payment
                </div>
            </div>

        </div>
        <div class="container-1200 pb-16 mx-auto mt-8">
            <h2 class="text-5xl ">Confirm & Pay</h2>
            <div class="flex flex-col-reverse lg:flex-row gap-8 mt-6">
                <div class="flex-1 space-y-8">


                    <div class="bg-white shadow-6 rounded-2xl p-6 border border-base-30">
                        <h3 class="text-2xl inline-flex items-center gap-4"><span
                                class="bg-primary-100 text-lg text-white  flex items-center justify-center w-10 h-10 rounded-full">1</span>Travellers
                        </h3>
                        <div class="border-b border-base-30 my-4"></div>
                        <div class="flex items-center justify-between gap-x-6 gap-y-2 max-[575px]:flex-wrap  ">
                            <span class="max-[575px]:order-1 ">No. of Travelers<span
                                    class="text-base-50">(adult)</span></span>

                            <Menu as="div" class=" max-[575px]:order-3 relative inline-block text-left">
                                <div>
                                    <MenuButton class="font-normal hover:text-primary-100 text-base-50 text-sm">
                                        Group Discount
                                    </MenuButton>
                                </div>

                                <transition enter-active-class="transition ease-out duration-100"
                                    enter-from-class="transform opacity-0 scale-95"
                                    enter-to-class="transform opacity-100 scale-100"
                                    leave-active-class="transition ease-in duration-75"
                                    leave-from-class="transform opacity-100 scale-100"
                                    leave-to-class="transform opacity-0 scale-95">
                                    <MenuItems
                                        class="absolute left-0 sm:left-2/4 top-[calc(100%_+_10px)] sm:-translate-x-2/4 z-10 mt-2 w-80 sm:w-96 origin-top-right rounded-2xl bg-white drop-shadow-1 ring-1 ring-base-20 ring-opacity-5 focus:outline-none">
                                        <span
                                            class="border-[12px] -top-6 inline-block drop-shadow-1 absolute left-10 sm:left-2/4 -translate-x-2/4  border-transparent border-b-white "></span>
                                        <div class="py-5 px-6">
                                            <div class="flex items-center justify-between">
                                                <strong class="font-medium">No. of Travellers</strong>
                                                <strong class="font-medium">Price/Person</strong>
                                            </div>
                                            <div class="border-b border-base-30 my-4  "></div>
                                            <div class="space-y-4    ">
                                                <div class="flex items-center justify-between ">
                                                    <span class="text-base-90 inline-block ">1 - 3 Pax</span>
                                                    <span
                                                        class="text-base-90 border-b border-base-40 border-dashed max-w-[80px] w-full"></span>
                                                    <span class="text-base-90">US$ 1350</span>
                                                </div>
                                                <div class="flex items-center justify-between ">
                                                    <span class="text-base-90 inline-block ">1 - 3 Pax</span>
                                                    <span
                                                        class="text-base-90 border-b border-base-40 border-dashed max-w-[80px] w-full"></span>
                                                    <span class="text-base-90">US$ 1350</span>
                                                </div>
                                            </div>

                                        </div>
                                    </MenuItems>
                                </transition>
                            </Menu>
                            <div class="flex max-[575px]:order-2 items-center gap-4">
                                <button
                                    class="border-primary-30 text-sm md:text-lg text-primary-30 border flex items-center justify-center rounded-full w-8 h-8 md:w-10 md:h-10 hover:text-primary-100 hover:border-primary-100">―</button>
                                <span>2</span>
                                <button
                                    class="border-primary-30 text-sm md:text-lg text-primary-30 border flex items-center justify-center rounded-full w-8 h-8 md:w-10 md:h-10 hover:text-primary-100 hover:border-primary-100">
                                    <AddSvg class="w-4 h-4 md:w-6 md:h-6" />
                                </button>
                            </div>
                        </div>
                        <div class="border-b border-base-30 my-4"></div>
                        <div class="flex items-center justify-between gap-x-6 gap-y-2 max-[575px]:flex-wrap  ">
                            <span class="max-[575px]:order-1 ">No. of Travelers<span
                                    class="text-base-50">(child)</span></span>

                            <Menu as="div" class=" max-[575px]:order-3 relative inline-block text-left">
                                <div>
                                    <MenuButton class="font-normal hover:text-primary-100 text-base-50 text-sm">
                                        Group Discount
                                    </MenuButton>
                                </div>

                                <transition enter-active-class="transition ease-out duration-100"
                                    enter-from-class="transform opacity-0 scale-95"
                                    enter-to-class="transform opacity-100 scale-100"
                                    leave-active-class="transition ease-in duration-75"
                                    leave-from-class="transform opacity-100 scale-100"
                                    leave-to-class="transform opacity-0 scale-95">
                                    <MenuItems
                                        class="absolute left-0 sm:left-2/4 top-[calc(100%_+_10px)] sm:-translate-x-2/4 z-10 mt-2 w-80 sm:w-96 origin-top-right rounded-2xl bg-white drop-shadow-1 ring-1 ring-base-20 ring-opacity-5 focus:outline-none">
                                        <span
                                            class="border-[12px] -top-6 inline-block drop-shadow-1 absolute left-10 sm:left-2/4 -translate-x-2/4  border-transparent border-b-white "></span>
                                        <div class="py-5 px-6">
                                            <div class="flex items-center justify-between">
                                                <strong class="font-medium">No. of Travellers</strong>
                                                <strong class="font-medium">Price/Person</strong>
                                            </div>
                                            <div class="border-b border-base-30 my-4  "></div>
                                            <div class="space-y-4    ">
                                                <div class="flex items-center justify-between ">
                                                    <span class="text-base-90 inline-block ">1 - 3 Pax</span>
                                                    <span
                                                        class="text-base-90 border-b border-base-40 border-dashed max-w-[80px] w-full"></span>
                                                    <span class="text-base-90">US$ 1350</span>
                                                </div>
                                                <div class="flex items-center justify-between ">
                                                    <span class="text-base-90 inline-block ">1 - 3 Pax</span>
                                                    <span
                                                        class="text-base-90 border-b border-base-40 border-dashed max-w-[80px] w-full"></span>
                                                    <span class="text-base-90">US$ 1350</span>
                                                </div>
                                            </div>

                                        </div>
                                    </MenuItems>
                                </transition>
                            </Menu>
                            <div class="flex max-[575px]:order-2 items-center gap-4">
                                <button
                                    class="border-primary-30 text-sm md:text-lg text-primary-30 border flex items-center justify-center rounded-full w-8 h-8 md:w-10 md:h-10 hover:text-primary-100 hover:border-primary-100">―</button>
                                <span>2</span>
                                <button
                                    class="border-primary-30 text-sm md:text-lg text-primary-30 border flex items-center justify-center rounded-full w-8 h-8 md:w-10 md:h-10 hover:text-primary-100 hover:border-primary-100">
                                    <AddSvg class="w-4 h-4 md:w-6 md:h-6" />
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white shadow-6 rounded-2xl p-6 border border-base-30">
                        <h3 class="text-2xl inline-flex items-center gap-4"><span
                                class="bg-primary-100 text-lg text-white  flex items-center justify-center w-10 h-10 rounded-full">2</span>Accommodation
                            Type
                        </h3>

                        <div class="border-b border-base-30 my-4"></div>

                        <div class="flex items-center gap-y-4 gap-x-8 md:gap-x-16 justify-between md:flex-nowrap flex-wrap">
                            <div class="space-y-2 flex-[0_1_260px]">
                                <strong class="font-semibold ">Double Bed Rooms </strong>
                                <p class="mt-2 text-base-90">Per person in a room for 2 people</p>
                            </div>
                            <div class="space-y-2 flex-[0_0_100px]">

                                <strong class="font-semibold ">$1,239 </strong>
                                <p class="mt-2 text-base-90">per travellers</p>
                            </div>
                            <div class=" flex-[1_0_150px]">
                                <v-select class="w-full " :options="chooseXtraServices" clearable selectOnTab
                                    placeholder="0 Traveller">
                                    <template v-slot:no-options>
                                        <span></span>
                                    </template>
                                </v-select>
                            </div>
                        </div>
                        <Warning class='mt-6'
                            title="This accommodation needs 2 travellers. Please add 2 travellers or choose another accommodation type." />
                        <div class="border-b border-base-30 my-4 md:my-6"></div>
                        <div class="flex items-center gap-y-4 gap-x-8 md:gap-x-16 justify-between md:flex-nowrap flex-wrap">
                            <div class="space-y-2 flex-[0_1_300px]">
                                <strong class="font-semibold ">Single Bed Room</strong>
                                <p class="mt-2 text-base-90">Enjoy the Confort & Privacy</p>
                            </div>
                            <div class="space-y-2 flex-[0_1_100px]">

                                <strong class="font-semibold ">$1,239 </strong>
                                <p class="mt-2 text-base-90">per travellers</p>
                            </div>
                            <div class=" flex-[1_0_150px]">
                                <v-select class="w-full " :options="chooseXtraServices" clearable selectOnTab
                                    placeholder="0 Traveller">
                                    <template v-slot:no-options>
                                        <span></span>
                                    </template>
                                </v-select>
                            </div>
                        </div>

                    </div>
                    <div class="bg-white shadow-6 rounded-2xl p-6 border border-base-30">
                        <h3 class="text-2xl inline-flex items-center gap-4"><span
                                class="bg-primary-100 text-lg text-white  flex items-center justify-center w-10 h-10 rounded-full">3</span>Extra
                            Service
                        </h3>

                        <div class="border-b border-base-30 my-4"></div>

                        <div class="flex items-center gap-y-4 gap-x-8 md:gap-x-16 justify-between md:flex-nowrap flex-wrap">
                            <div class="space-y-2 flex-[0_1_300px]">
                                <v-select class="w-full " :options="chooseXtraServices" clearable selectOnTab
                                    placeholder="0 Traveller">
                                    <template v-slot:no-options>
                                        <span></span>
                                    </template>
                                </v-select>
                                <p class="mt-2 text-base-90">Your hassle-free start to a seamless travel experience.</p>
                            </div>
                            <div class="space-y-2 flex-[0_1_100px]">
                                <strong class="font-semibold ">$199</strong>
                            </div>
                            <div class="flex-[1_0_150px]">
                                <v-select class="w-full " :options="chooseXtraServices" clearable selectOnTab
                                    placeholder="0 Traveller">
                                    <template v-slot:no-options>
                                        <span></span>
                                    </template>
                                </v-select>
                            </div>
                        </div>
                        <div class="border-b border-base-30 my-4"></div>

                        <div class="flex items-center gap-y-4 gap-x-8 md:gap-x-16 justify-between md:flex-nowrap flex-wrap">
                            <div class="space-y-2 flex-[0_1_300px]">
                                <strong class="font-semibold ">Private Tour </strong>
                                <p class="mt-2 text-base-90">Your journey, your way.</p>
                            </div>
                            <div class="space-y-2 flex-[0_1_100px]">

                                <strong class="font-semibold ">$288 </strong>

                            </div>
                            <div class=" flex-[1_0_150px]">
                                <v-select class="w-full " :options="chooseXtraServices" clearable selectOnTab
                                    placeholder="0 Traveller">
                                    <template v-slot:no-options>
                                        <span></span>
                                    </template>
                                </v-select>
                            </div>
                        </div>

                        <div class="border-b border-base-30 my-6"></div>
                        <div class="flex items-center gap-y-4 gap-x-8 md:gap-x-16 justify-between md:flex-nowrap flex-wrap">
                            <div class="space-y-2 flex-[0_1_300px]">
                                <strong class="font-semibold ">Porter</strong>
                                <p class="mt-2 text-base-90">Experience travel without the burden – our Porter Services are
                                    here to make your journey effortless.</p>
                            </div>
                            <div class="space-y-2 flex-[0_1_100px]">

                                <strong class="font-semibold ">$1,239 </strong>
                            </div>
                            <div class=" flex-[1_0_150px]">
                                <v-select class="w-full " :options="chooseXtraServices" clearable selectOnTab
                                    placeholder="0 Traveller">
                                    <template v-slot:no-options>
                                        <span></span>
                                    </template>
                                </v-select>
                            </div>
                        </div>

                    </div>
                    <div class="bg-white shadow-6 rounded-2xl p-6 border border-base-30">
                        <h3 class="text-2xl inline-flex items-center gap-4"><span
                                class="bg-primary-100 text-lg text-white  flex items-center justify-center w-10 h-10 rounded-full">1</span>Add
                            Traveller Details
                        </h3>
                        <div class="border-b border-base-30 my-4"></div>
                        <h4 class="text-2xl inline-flex items-center gap-4">Traveller 1 (Lead Traveller)
                        </h4>
                        <p class="mt-2 text-base-90 text-sm">This traveler will serve as the contact person for this
                            booking.</p>
                        <form class="mt-6 space-y-6">
                            <div class="">
                                <label class="font-semibold ">Full Name <span class="text-alert-red">*</span></label>
                                <div class="flex gap-4 items-center mt-3">
                                    <select
                                        class="rounded-lg px-4 max-w-[120px] shadow-1 h-11 border border-base-30 w-full text-sm text-base-100 placeholder-base-40">
                                        <option value="">Title</option>
                                        <option value="">Sub title</option>
                                        <option value="">Title</option>
                                    </select>
                                    <Input type="text" placeholder="Full name" class="w-full" />
                                </div>

                            </div>
                            <div class="flex gap-6 flex-col md:flex-row">
                                <div class="space-y-3">
                                    <label class="font-semibold ">Email Address <span
                                            class="text-alert-red">*</span></label>
                                    <Input type="Email" placeholder="Full name" class="w-full" />
                                </div>
                                <div class="space-y-3">
                                    <label class="font-semibold ">Phone Number <span class="text-alert-red">*</span></label>
                                    <Input type="number" placeholder="Mobile Number " />
                                </div>


                            </div>
                            <div class="flex gap-6 flex-col md:flex-row">
                                <div class="space-y-3 flex-1">
                                    <label class="font-semibold ">Date of Birth* <span
                                            class="text-alert-red">*</span></label>
                                    <div class="flex gap-4 items-center mt-3">
                                        <Input type="text" placeholder="DD" class="w-full" />
                                        <Input type="text" placeholder="MM" class="w-full" />
                                        <Input type="text" placeholder="YYYY" class="w-full" />
                                    </div>

                                </div>

                                <div class="space-y-3 flex-1">
                                    <label class="font-semibold ">Nationality <span class="text-alert-red">*</span></label>

                                    <v-select class="w-full " :options="chooseXtraServices" clearable selectOnTab
                                        placeholder="Select nationality">
                                        <template v-slot:no-options>
                                            <span></span>
                                        </template>
                                    </v-select>
                                </div>
                            </div>

                        </form>

                    </div>
                    <div class="block  md:hidden bg-white shadow-6 p-6 border border-base-30 rounded-2xl">
                        <div class="flex gap-4">
                            <figure class="max-w-[120px]">
                                <img class="rounded-2xl" src="https://fakeimg.pl/600x400" alt="">
                            </figure>
                            <h3 class="">Everest Base Camp Trek: See the Majestic Mt. Everest</h3>
                        </div>
                        <div class="border-b border-base-30 my-6 "></div>
                        <div class="space-y-4  ">

                            <div class="flex items-center gap-4 lg:gap-12">
                                <label class="max-w-[128px] w-full" for="">Duration:</label>
                                <span class="flex-1 font-semibold">14 Days</span>
                            </div>


                            <div class="flex items-center gap-4 lg:gap-12">
                                <label class="max-w-[128px] w-full" for="">Starts on:</label>
                                <span class="flex-1 font-semibold">Kathmandu, Nepal 13 Apr, 2024</span>
                            </div>


                            <div class="flex items-center gap-4 lg:gap-12">
                                <label class="max-w-[128px] w-full" for="">Ends on:</label>
                                <span class="flex-1 font-semibold">Kathmandu, Nepal 27 Apr, 2024</span>
                            </div>


                            <div class="flex items-center gap-4 lg:gap-12">
                                <label class="max-w-[128px] w-full" for="">No. of Travellers:</label>
                                <span class="flex-1 font-semibold">2</span>
                            </div>

                        </div>
                        <div class="border-b border-base-30 my-6 "></div>
                        <div class="space-y-4  ">

                            <div class="flex r justify-between gap-4 ">
                                <label class="max-w-[160px] w-full" for="">
                                    Base Price
                                    <span class="text-base-70">2 Travelers x $1,120</span>
                                </label>
                                <span class=" font-semibold">$2,240</span>
                            </div>
                            <div class="flex r justify-between gap-4 ">
                                <label class="max-w-[160px] w-full" for="">
                                    Single Supplement
                                    <span class="text-base-70">2 Travelers x $2,500</span>
                                </label>
                                <span class=" font-semibold">$2,240</span>
                            </div>
                            <div class="flex r justify-between gap-4 ">
                                <label class="max-w-[160px] text-alert-green w-full" for="">
                                    Discount
                                </label>
                                <span class="text-alert-green font-semibold">$2,240</span>
                            </div>
                        </div>
                        <div class="border-b border-base-30 my-6 "></div>
                        <div class="flex r justify-between gap-4 ">
                            <label class="font-semibold  text-lg" for="">
                                Total Price
                            </label>
                            <span class=" font-semibold text-xl">$2,240</span>
                        </div>
                        <div class="border-b border-base-30 my-6 "></div>
                        <div class="flex r justify-between gap-4 ">
                            <label class="font-semibold  text-lg" for="">
                                Deposit Today:
                            </label>
                            <span class=" font-semibold ">US$ 1,200</span>
                        </div>
                    </div>
                    <div class="bg-white shadow-6 rounded-2xl p-6 border border-base-30">
                        <h3 class="text-2xl inline-flex items-center gap-4"><span
                                class="bg-primary-100 text-lg text-white  flex items-center justify-center w-10 h-10 rounded-full">2</span>Add
                            Payment Details
                        </h3>
                        <div class="border-b border-base-30 my-4"></div>
                        <div
                            class="text-alert-green bg-alert-green/5 max-w-[656px]  flex py-4 px-6 gap-4 border border-alert-green rounded-xl">
                            <span class=""><svg width="24" height="25" viewBox="0 0 24 25" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M6 8.91577C6 7.32447 6.63214 5.79835 7.75736 4.67313C8.88258 3.54791 10.4087 2.91577 12 2.91577C13.5913 2.91577 15.1174 3.54791 16.2426 4.67313C17.3679 5.79835 18 7.32447 18 8.91577H19C19.5304 8.91577 20.0391 9.12648 20.4142 9.50156C20.7893 9.87663 21 10.3853 21 10.9158V20.9158C21 21.4462 20.7893 21.9549 20.4142 22.33C20.0391 22.7051 19.5304 22.9158 19 22.9158H5C4.46957 22.9158 3.96086 22.7051 3.58579 22.33C3.21071 21.9549 3 21.4462 3 20.9158V10.9158C3 10.3853 3.21071 9.87663 3.58579 9.50156C3.96086 9.12648 4.46957 8.91577 5 8.91577H6ZM12 4.91577C13.0609 4.91577 14.0783 5.3372 14.8284 6.08734C15.5786 6.83749 16 7.8549 16 8.91577H8C8 7.8549 8.42143 6.83749 9.17157 6.08734C9.92172 5.3372 10.9391 4.91577 12 4.91577ZM14 14.9158C14 15.2668 13.9076 15.6117 13.732 15.9157C13.5565 16.2198 13.304 16.4722 13 16.6478V17.9158C13 18.181 12.8946 18.4353 12.7071 18.6229C12.5196 18.8104 12.2652 18.9158 12 18.9158C11.7348 18.9158 11.4804 18.8104 11.2929 18.6229C11.1054 18.4353 11 18.181 11 17.9158V16.6478C10.6187 16.4276 10.3208 16.0878 10.1523 15.6811C9.98384 15.2743 9.95429 14.8234 10.0682 14.3981C10.1822 13.9729 10.4333 13.5971 10.7825 13.3291C11.1318 13.0611 11.5597 12.9158 12 12.9158C12.5304 12.9158 13.0391 13.1265 13.4142 13.5016C13.7893 13.8766 14 14.3853 14 14.9158Z"
                                        fill="currentcolor" />
                                </svg>
                            </span>
                            <span>This is a secure and SSL encrypted payment via Stripe. Your credit card details are
                                safe!</span>
                        </div>
                        <div class="mt-8">
                            <label class="font-semibold ">Choose Payment Option </label>
                            <div class=" mt-3">
                                <div class=" gap-4  relative">
                                    <input type="radio" id="pay-deposit"
                                        class="h-5 w-5 cursor-pointer align-middle accent-base-100 radioUIBlack focus:outline-none focus:ring-2 focus:ring-base-100 focus:ring-offset-2 absolute peer right-4 top-[18px]" />

                                    <label for="pay-deposit"
                                        class="inline-block peer-checked:bg-primary-10 border peer-checked:border-base-100 border-base-20 peer-checked:text-base-100  rounded-tl-xl rounded-tr-xl p-4 pr-9 w-full cursor-pointer text-sm font-semibold text-base-100">
                                        Pay in full
                                        <span class="block font-normal mt-2">Pay the total ($6000).</span>
                                    </label>
                                </div>
                                <div class=" gap-4  relative">
                                    <input type="radio" id="pay-deposit"
                                        class="h-5 w-5 cursor-pointer align-middle accent-base-100 radioUIBlack focus:outline-none focus:ring-2 focus:ring-base-100 focus:ring-offset-2 absolute peer right-4 top-[18px]" />

                                    <label for="pay-deposit"
                                        class="inline-block peer-checked:bg-primary-10 border peer-checked:border-base-100 border-base-20 peer-checked:text-base-100  rounded-bl-xl rounded-br-xl p-4 pr-9 w-full cursor-pointer text-sm font-semibold text-base-100">
                                        Pay part now, part later
                                        <span class="block font-normal mt-2">$4,800 due today, pay it on Feb 23, 2024. No
                                            extra fees.</span>
                                    </label>
                                    <button
                                        class="underline-offset-4 hover:underline-offset-[6px] underline hover:text-primary-100 mt-2"
                                        @click="showSuccessfulInfo">More
                                        info</button>

                                </div>

                            </div>
                        </div>
                        <div class="mt-8">
                            <label class="font-semibold ">Select Your Payment Method<span
                                    class="text-alert-red">*</span></label>
                            <div class=" gap-4 space-y-4  mt-3">
                                <span v-for="(paymentGateway, index) in paymentGateways" :key="index"
                                    class="border flex items-center justify-between border-base-30 shadow-10 rounded-xl py-5 px-4">
                                    <RadioToggle v-model="paymentType" :value="paymentGateway.type" class="gap-4">{{
                                        paymentGateway.name }}</RadioToggle>
                                    <img :src="'/images/' + paymentGateway.type + '.png'" alt="">
                                </span>
                            </div>
                            <div class=" gap-4 space-y-4  mt-3">
                                <Input type="text" class="mt-1.5" placeholder="Amount" v-model="amount" />
                            </div>
                        </div>
                        <div class="mt-6">

                            <CheckBox
                                label="I accept the terms of use and data policy and the tour's terms and conditions." />

                        </div>
                        <div class="mt-6">

                            <Button :classes="' py-3 px-4  w-full uppercase'" @click="confirmBooking">Confirm
                                Booking</Button>

                        </div>
                    </div>
                </div>
                <div class="flex-[0_0_380px] hidden  md:block ">
                    <div class="bg-white shadow-6  p-6 border border-base-30 rounded-2xl">
                        <div class="flex gap-4">
                            <figure class="max-w-[120px]">
                                <img class="rounded-2xl" src="https://fakeimg.pl/600x400" alt="">
                            </figure>
                            <h3 class="">Everest Base Camp Trek: See the Majestic Mt. Everest</h3>
                        </div>
                        <div class="border-b border-base-30 my-6 "></div>
                        <div class="space-y-4  ">

                            <div class="flex items-center gap-4 lg:gap-12">
                                <label class="max-w-[128px] w-full" for="">Duration:</label>
                                <span class="flex-1 font-semibold">14 Days</span>
                            </div>


                            <div class="flex items-center gap-4 lg:gap-12">
                                <label class="max-w-[128px] w-full" for="">Starts on:</label>
                                <span class="flex-1 font-semibold">Kathmandu, Nepal 13 Apr, 2024</span>
                            </div>


                            <div class="flex items-center gap-4 lg:gap-12">
                                <label class="max-w-[128px] w-full" for="">Ends on:</label>
                                <span class="flex-1 font-semibold">Kathmandu, Nepal 27 Apr, 2024</span>
                            </div>


                            <div class="flex items-center gap-4 lg:gap-12">
                                <label class="max-w-[128px] w-full" for="">No. of Travellers:</label>
                                <span class="flex-1 font-semibold">2</span>
                            </div>

                        </div>
                        <div class="border-b border-base-30 my-6 "></div>
                        <div class="space-y-4  ">

                            <div class="flex r justify-between gap-4 ">
                                <label class="max-w-[160px] w-full" for="">
                                    Base Price
                                    <span class="text-base-70">2 Travelers x $1,120</span>
                                </label>
                                <span class=" font-semibold">$2,240</span>
                            </div>
                            <div class="flex r justify-between gap-4 ">
                                <label class="max-w-[160px] w-full" for="">
                                    Single Supplement
                                    <span class="text-base-70">2 Travelers x $2,500</span>
                                </label>
                                <span class=" font-semibold">$2,240</span>
                            </div>
                            <div class="flex r justify-between gap-4 ">
                                <label class="max-w-[160px] text-alert-green w-full" for="">
                                    Discount
                                </label>
                                <span class="text-alert-green font-semibold">$2,240</span>
                            </div>
                        </div>
                        <div class="border-b border-base-30 my-6 "></div>
                        <div class="flex r justify-between gap-4 ">
                            <label class="font-semibold  text-lg" for="">
                                Total Price
                            </label>
                            <span class=" font-semibold text-xl">$2,240</span>
                        </div>
                        <div class="border-b border-base-30 my-6 "></div>
                        <div class="flex r justify-between gap-4 ">
                            <label class="font-semibold  text-lg" for="">
                                Deposit Today:
                            </label>
                            <span class=" font-semibold ">US$ 1,200</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <footer class="bg-base-70 text-white text-center py-6 px-4">
            <p>Copyright © WP Travel Engine. All Rights Reserved.</p>
        </footer>
    </div>
</template>
<style>
button[data-headlessui-state="open"] {
    @apply text-primary-100;
}
</style>
