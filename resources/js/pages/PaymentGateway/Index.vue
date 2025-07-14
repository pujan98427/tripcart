<script lang="ts" setup>
import { storeToRefs } from "pinia";
import Header from "@/components/Header.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Layout from "@/layouts/Layout.vue";

import { onMounted, ref, computed } from "vue";

import { useRouter } from "vue-router";
import { createToaster } from "@/toast";
import Button from "@/components/Button.vue";
import Modal from "@/components/Modal.vue";
import Input from "@/components/Input.vue";
import EyeOffSvg from "@/svgs/EyeOffSvg.vue";
import EyeSvg from "@/svgs/EyeSvg.vue";
import TableLoader from "@/components/TableLoader.vue";
import Settings from "./Settings.vue";
import BookingFee from "./BookingFee.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import ToolTip from "@/components/ToolTip.vue";
import ValidationError from "@/components/ValidationError.vue";
import { useAuthStore } from "@/store/useAuthStore";
import {
    getPaymentGateways,
    savePaymentRequest,
    updatePaymentGatewayStatus,
    savePaymentConfiguration,
} from "@/services/payment";
import SwitchToggle from "@/components/SwitchToggle.vue";
import { useGatewayStore } from "@/store/paymentGateway";
import Editor from "@/components/Editor.vue";
import List from "@editorjs/list";
import SelectFile from "@/pages/Gallery/SelectFile.vue";
import PaymentUpgradeAlert from "@/components/PaymentUpgradeAlert.vue";
import AlertBox from "@/components/AlertBox.vue";
import ChevronDownSvg from "@/svgs/ChevronDownSvg.vue";
import CheckedSvg from "@/svgs/CheckedSvg.vue";


const useGateway = useGatewayStore();
const { gateway, gatewayModal } = storeToRefs(useGateway);

const webhooksSigningSecret = ref("");
const webhooksVisibility = ref(false);
const toast = createToaster();
const paymentGateways = ref<Array<any>>([]);
const loading = ref(true);
const loadingPaymentRequest = ref(false);
const currentIntegration = ref({
    label: "Payment Gateways",
    key: "payment-gateways",
});

const paymentMethods = ref([
    { type: "card", name: "Card",isDefault:true },
    { type: "link", name: "Link",isDefault:false },
    { type: "amazon_pay", name: "Amazon Pay",isDefault:false },
    { type: "cashapp", name: "Cash App Pay",isDefault:false },
    { type: "ideal", name: " iDEAL ",isDefault:false },
    { type: "sepa_debit", name: "SEPA Direct Debit",isDefault:false },
    { type: "us_bank_account", name: "Bank Transfer",isDefault:false },
]);
const webhooksEndpointUrl = computed(() => {
    const domain = authStore.user?.agency_domain?.replace(/\/$/, "");
    return `${domain}/webhooks/stripe/handle`;
});

const isCopied = ref(false);
const stripeMethods = ref<Array<any>>([]);
const selectedPaymentMethods = ref([]);

// Initialize selectedPaymentMethods with default values
const initializeSelectedPaymentMethods = () => {
    selectedPaymentMethods.value = paymentMethods.value
        .filter(method => method.isDefault)
        .map(method => method.type);
};

interface RequestPaymentGatewayInterface {
    name: string | null;
    website: string | null;
    message: object;
}

const formData = ref<RequestPaymentGatewayInterface>({
    name: null,
    website: null,
    message: null,
});


// Combine country info into a single ref object for each gateway
const supportedCountries = {
  stripe: {
    countries: ['United States', 'United Kingdom', 'France', 'Germany', 'Australia', 'Canada', 'Italy and 40+ Countries.'],
    total: 47,
    link: 'https://stripe.com/global',
  },
  paypal: {
    countries: ['United States', 'Germany', 'United Kingdom', 'Italy', 'France', 'Canada', 'Australia and 200+ Countries.'],
    total: 207,
    link: 'https://www.paypal.com/us/webapps/mpp/country-worldwide',
  },
  authorize_net: {
    countries: ['United States', 'Canada', 'Australia.'],
    total: 3,
    link: 'https://www.zoho.com/checkout/faq/payment-gateways/countries-authorizenet.html',
  },
  revolut: {
    countries: ['United Kingdom','United States', 'Netherlands', ' New Zealand', 'Norway', 'Poland', 'Portugal', 'Romania and 20+ Countries.'],
    total: 27,
    link: 'https://help.revolut.com/en-US/business/help/setting-up-an-account/is-my-business-eligible/what-country-of-residence-is-eligible-to-open-a-revolut-business-account/',
  },
  xendit: {
    countries: ['Indonesia', 'Philippines', 'Malaysia', 'Thailand', 'Vietnam','Singapore.'],
    total: 6,
    link: 'https://www.xendit.co/en/',
  },
   
  midtrans: {
    countries: ['Indonesia'],
    total: 1,
    link: 'https://docs.tripcart.com/docs-category/payment-gateways/',
  },
  himalayan_bank: {
    countries: ['Nepal'],
    total: 1,
    link: 'https://docs.tripcart.com/docs-category/payment-gateways/',
  },
  nabil_bank: {
    countries: ['Nepal'],
    total: 1,
    link: 'https://docs.tripcart.com/docs-category/payment-gateways/',
  },
  global_ime: {
    countries: ['Nepal'],
    total: 1,
    link: 'https://docs.tripcart.com/docs-category/payment-gateways/',
  },
  cybersource: {
    countries: ['United States', 'United Kingdom', 'Australia', 'New Zealand', 'Canada', 'Singapore', 'India and 18+ Countries.'],
    total: 25,
    link: 'https://developer.cybersource.com/library/documentation/dev_guides/VCO_Getting_Started/html/Topics/Supported_Countries.htm',
  },
  razor_pay: {
    countries: ['India'],
    total: 1,
    link: 'https://docs.tripcart.com/docs-category/payment-gateways/',
  },
//   getnet: {
//     countries: ['Chile', ],
//     total: 7,
//     link: 'https://www.getnet.com.br/en/solutions/merchants/',
//   },
};
const showSupportedCountries = ref({});
const toggleSupportedCountries = (type) => {
    showSupportedCountries.value[type] = !showSupportedCountries.value[type];
}
interface ValidationErrorsInterface {
    name: Array<string>;
    website: Array<string>;
    message: Array<string>;
}

const validationErrors = ref<ValidationErrorsInterface>({
    name: [],
    website: [],
    message: [],
});

const GatewayErrors = ref({});

const paymentLabel = ref("");
const authStore = useAuthStore();

onMounted(() => {
    fetchPaymentGateways();
    initializeSelectedPaymentMethods();
});
const fetchPaymentGateways = async (): void => {
    loading.value = true;
    try {
        const response = await getPaymentGateways();
        paymentGateways.value = response?.data?.data?.payment_gateways ?? [];
        stripeMethods.value = response?.data?.data?.stripe_methods ?? [];
        // Update the credential_fields to the correct order of retrieving the credentials of Himalayan Bank
        const orderedArray = [
            "officeId",
            "pacoSigningPublicKey",
            "pacoEncryptionPublicKey",
            "encryptionKeyId",
            "merchantSigningPrivateKey",
            "merchantDecryptionPrivateKey",
            "apikey",
        ];
        paymentGateways.value.map((gateway) => {
            if (gateway.type == "himalayan_bank") {
                gateway.credential_fields = orderedArray.map((fieldName) =>
                    gateway.credential_fields.find(
                        (field) => field.field_name === fieldName,
                    ),
                );
            }
        });
    } catch (error) {
        toast.error(error.response.data.message);
    } finally {
        loading.value = false;
    }
};
const sendRequestPayment = async (): void => {
    try {
        loadingPaymentRequest.value = true;
        const response = await savePaymentRequest({ ...formData.value });
        toast.success(response.data.message);
        formData.value = {
            name: null,
            website: null,
            message: null,
        };
        validationErrors.value = {
            name: [],
            website: [],
            message: [],
        };
        loadingPaymentRequest.value = false;
        closeModal();
    } catch (error) {
        loadingPaymentRequest.value = false;
        if (error.response?.status !== 422) {
            toast.error(error.response.data.message);
        }
        if (error.response?.status === 422) {
            validationErrors.value = error.response.data.errors;
        }
    }
};

const navigation = ref([
    { label: "Payment Gateways", key: "payment-gateways" },
    { label: "Settings", key: "settings" },
    { label: "Booking Fee", key: "booking-fee" },
]);

// link for documentation of payment gateways
const documentationLinks = ref({
    paypal: "paypal-payment-gateway",
    stripe: "stripe-payment-gateway",
    cybersource: "cybersource-payment-gateway",
    nabil_bank: "nabil-bank",
    authorize_net: "authorize-net",
    xendit: "xendit-payment-gateway/",
    himalayan_bank: "hbl-payment-gateway",
    custom_booking_link: "custom-booking-link-for-your-tours",
    book_now_and_pay_later: "book-now-and-pay-later",
    global_ime: "global-ime-payment-gateway/",
    razor_pay: "razorpay-payment-gateway/",
    revolut: "revolut-payment-gateway/",
    midtrans: "midtrans-payment-gateway/",
    getnet: "getnet-payment-gateway/",
});



// Tooltips for the credential fields of Himalayan Bank
const credentialFieldTooltips = ref({
    officeId: "Office ID will be provided to you by Himalayan Bank.",
    pacoSigningPublicKey:
        "Paco Signing Public Key will be provided to you by Himalayan Bank.",
    pacoEncryptionPublicKey:
        "Paco Encryption Public Key will be provided to you by Himalayan Bank.",
    apikey: "Himalayan Bank will provide you with the API Key once you submit the Merchant Signing Public Key and Merchant Encryption Public Key.",
    merchantSigningPrivateKey:
        "Copy the Merchant Signing Private Key from the site where you generated the RSA key pairs and paste here.",
    merchantDecryptionPrivateKey:
        "Copy the Merchant Decryption Private Key from the site where you generated the RSA key pair and paste here.",
    encryptionKeyId:
        "Encryption Key ID will be provided to you by Himalayan Bank.",
});

const requestPaymentGateway = ref(false);

function closeModal() {
    document.body.classList.remove("overflow-hidden");
    requestPaymentGateway.value = false;
}

const handleGatewayToggleChange = async (index, status) => {
    try {
        const response = await updatePaymentGatewayStatus(
            paymentGateways.value[index].type,
            {
                is_active: status,
            },
        );

        if (response.data?.status == "success") {
            await authStore.fetchUser();
            toast.success(
                response.data?.message ??
                    "Payment gateway status updated successfully",
            );
        } else {
            toast.error("Failed to update payment gateway status");
        }
    } catch (error) {
        toast.error(error.response.data.message);
    }
};

const handleGatewayConfiguration = (gatewayDetail) => {
    gatewayModal.value.isOpen = true;
    gateway.value = { ...gatewayDetail, input_type: "password" };
    paymentLabel.value = gatewayDetail?.payment_label;
    if (gatewayDetail.type == "stripe") {
        // Use existing stripe methods if available, otherwise initialize with defaults
        selectedPaymentMethods.value = stripeMethods.value.length > 0 
            ? stripeMethods.value 
            : paymentMethods.value.filter(method => method.isDefault).map(method => method.type);
    }
};

const closeGatewayModal = () => {
    gatewayModal.value.isOpen = false;
    // Reset selected payment methods to defaults when closing modal
    initializeSelectedPaymentMethods();
};

const saveGateway = async () => {
    try {
        const payload = Object.fromEntries(
            gateway.value.credential_fields.map((configuration) => [
                configuration.field_name,
                configuration.credential,
            ]),
        );
        const response = await savePaymentConfiguration(gateway.value.type, {
            ...payload,
            paymentLabel: paymentLabel.value,
            payment_methods: selectedPaymentMethods.value,
        });
        toast.success(response.data?.message);
        fetchPaymentGateways();
        useGateway.gatewayReset();
    } catch (error) {
        loadingPaymentRequest.value = false;
        if (error.response?.status !== 422) {
            toast.error(error.response.data.message);
        }
        if (error.response?.status === 422) {
            GatewayErrors.value = error.response.data.errors;
        }
    }
};

const emits = defineEmits<{
    (event: "saved", menu: string);
    (event: "toggleImageModal", data: object);
}>();
// const emitterFunction = () => {
//     alert("sdf");
// };

let editorImage = ref(null);
const pageCover = ref(null);
const tools = {
    unorderedList: { class: List, inlineToolbar: true },
    paragraph: false,
};

const toggleImageModalCart = (args = null): void => {
    editorImage = args;
    validationErrors.value.images = [];
    pageCover.value.openDialog();
};

function selectThisImage(image, socialType = null) {
    editorImage.showImage(image);
}

const copyToClipboard = async (text: string): Promise<void> => {
    try {
        if (navigator.clipboard) {
            await navigator.clipboard.writeText(text);
        } else {
            // Fallback for older browsers
            const textArea = document.createElement('textarea');
            textArea.value = text;
            document.body.appendChild(textArea);
            textArea.select();
            document.execCommand('copy');
            document.body.removeChild(textArea);
        }
        isCopied.value = true;
        setTimeout(() => {
            isCopied.value = false;
        }, 2000);
    } catch (err) {
        console.error("Failed to copy text: ", err);
        // Could show a toast notification here
    }
};
</script>

<template>
    <Layout>
        <Header />
        <main class="">
            <AsideMenu />
            <section class="pl-[282px]">
                <div
                    class="max-w-[1139px] p-8 pr-16 laptop-md:pr-[80px] pb-[220px] relative bg-white mx-auto"
                >
                    <div class="flex justify-between items-center mb-6">
                        <!-- <h1 class="text-3xl">{{ currentIntegration.label }}</h1> -->
                        <h1 class="text-3xl">Payment Gateways</h1>
                        <!-- <SearchField class="max-w-[320px]" /> -->
                    </div>
                    <div class="border-b border-base-20">
                        <nav aria-label="Tabs" class="-mb-px flex space-x-5">
                            <button
                                v-for="(item, index) in navigation"
                                :key="`tab-${index}`"
                                @click.prevent="currentIntegration = item"
                                :class="[
                                    currentIntegration.key == item.key
                                        ? 'border-primary-100 text-primary-100'
                                        : ' border-transparent hover:border-primary-100 hover:text-primary-100 text-base-50',
                                    'inline-flex items-center border-b  px-1 py-3 text-sm font-semibold',
                                ]"
                            >
                                {{ item.label }}
                            </button>
                        </nav>
                    </div>
                    <div class="" v-if="loading">
                        <TableLoader />
                    </div>

                    <div v-if="currentIntegration.key == 'payment-gateways'">
                        <div
                            class="relative"
                            v-for="(paymentGateway, index) in paymentGateways"
                            :key="index"
                        >
                        <div class=" py-4">
                            <div class="flex items-center">
                                <div class="flex gap-4 items-center flex-1">
                                    <figure>
                                        <img
                                            :src="`/${paymentGateway.icon}`"
                                            alt=""
                                            class="rounded-lg"
                                        />
                                    </figure>
                                    <div class="">
                                        <h3 class="text-base-100">
                                            {{ paymentGateway.name }}
                                            <span
                                                v-if="
                                                    paymentGateway.type ==
                                                    'book_now_and_pay_later'
                                                "
                                                class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer mx-2"
                                            >
                                                <HelpToolSvg />
                                                <ToolTip
                                                    class="!z-[99999]"
                                                    :centerMode="true"
                                                    >Allow booking without
                                                    advance payment. But, if
                                                    another booking is made with
                                                    advance payment for the same
                                                    slot, the paid booking takes
                                                    the slot, canceling the
                                                    unpaid booking.
                                                </ToolTip>
                                            </span>
                                            <span v-if="supportedCountries[paymentGateway.type] && supportedCountries[paymentGateway.type].countries.length == 1">
                                                ({{ supportedCountries[paymentGateway.type].countries[0] }})
                                            </span>
                                        </h3>
                                        <p class="mt-0.5 text-sm ">
                                            {{ paymentGateway.description }}

                                            <button class="bg-base-20 py-1 px-3  font-medium text-[12px] inline-flex items-center group hover:text-white hover:bg-primary-100 rounded-2xl" v-if="supportedCountries[paymentGateway.type] && supportedCountries[paymentGateway.type].countries.length > 1" @click="toggleSupportedCountries(paymentGateway.type)">
                                                View Supported Countries
                                                <span class="ml-1 inline-flex items-center justify-center transition-all duration-300 w-4 h-4"
                                                :class="showSupportedCountries[paymentGateway.type] ? 'rotate-0' : 'rotate-180'"
                                                >
                                                    <ChevronDownSvg />
                                                </span>
                                            </button>
                                        </p>
                                    </div>
                                </div>
                                <div
                                    class="inline-flex gap-4 items-center mt-4"
                                    :class="
                                        paymentGateway?.credential_fields
                                            ?.length
                                            ? 'flex-[0_0_178px]'
                                            : ''
                                    "
                                >
                                    <SwitchToggle
                                        v-model="paymentGateway.is_active"
                                        @click="
                                            handleGatewayToggleChange(
                                                index,
                                                !paymentGateway.is_active,
                                            )
                                        "
                                    />

                                    <Button
                                        v-if="
                                            paymentGateway?.credential_fields
                                                ?.length
                                        "
                                        class="py-[11px] px-6"
                                        @click.prevent="
                                            handleGatewayConfiguration(
                                                paymentGateway,
                                            )
                                        "
                                    >
                                        Configure
                                    </Button>
                                </div>
                            </div>
                            <transition name="slide-left" mode="out-in">
                                <div class="bg-primary-10 px-6 py-2.5 rounded mt-2 text-sm" v-if="showSupportedCountries[paymentGateway.type] && supportedCountries[paymentGateway.type] && supportedCountries[paymentGateway.type].countries.length > 1">

                                <template v-for="country in supportedCountries[paymentGateway.type].countries">
                                    {{ country }} 
                                    <template v-if="country !== supportedCountries[paymentGateway.type].countries[supportedCountries[paymentGateway.type].countries.length - 1]"> , </template>

                                </template>

                                <p class="ml-2 inline-block" v-if="supportedCountries[paymentGateway.type].total > 7"><a  :href="supportedCountries[paymentGateway.type].link" target="_blank" class="text-primary-100" >
                                    See all countries
                                </a></p>
                                </div>
                            </transition>
                        </div>
                            <div
                                v-if="index !== paymentGateways.length - 1"
                                class="border-t border-base-30"
                            ></div>
                            <!-- v-if="!authStore.user.plansAndUsages.booking_fee" -->

                            <div
                                class="absolute inset-0 top-2.5 bg-white/60 z-[9997]"
                                v-if="
                                    !authStore.user.plansAndUsages
                                        .deposit_payment &&
                                    paymentGateway.type == 'custom_booking_link'
                                "
                            >
                                <div class="max-w-[636px] ml-auto">
                                    <div
                                        class="p-4 border bg-[#FFF8F0] border-alert-yellow rounded-lg [box-shadow:_0px_12px_24px_0px_#00000014]"
                                    >
                                        Upgrade your plan to access the Custom
                                        Booking Link feature.
                                        <router-link
                                            :to="{ name: 'plans' }"
                                            class="basis-[133px] ml-2 align-middle underline underline-offset-4 hover:underline-offset-[6px] hover:opacity-90 text-alert-yellow rounded font-semibold"
                                        >
                                            Select a Plan
                                        </router-link>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div
                            class="fixed left-[282px] right-0 bg-white z-[999] bottom-0"
                        >
                            <div class="max-w-[1139px] px-8 pb-8 mx-auto">
                                <div
                                    class="py-12 bg-primary-10 mt-8 px-8 rounded-2xl"
                                >
                                    <div
                                        class="flex items-center justify-between gap-6"
                                    >
                                        <h3 class="text-3xl font-semibold">
                                            Can’t find the payment gateway you
                                            are looking for?
                                        </h3>

                                        <a
                                            href="https://tripcart.com/request-payment-gateway-integration/"
                                            target="_blank"
                                            class="group rounded text-sm border font-medium transition-all text-white border-primary-100 shadow-1 bg-primary-100 hover:bg-white hover:text-primary-100 py-[11px] px-6 cursor-pointer"
                                        >
                                            Request Payment Gateway
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div v-if="currentIntegration.key == 'settings'">
                        <Settings />
                    </div>
                    <div v-if="currentIntegration.key == 'booking-fee'">
                        <BookingFee />
                    </div>
                </div>
            </section>
            <Modal
                v-if="requestPaymentGateway"
                title="Request Payment Gateway Integration "
                @closeModal="closeModal"
            >
                <p class="mt-1 text-base-70 text-sm">
                    Is your preferred payment gateway not available on our
                    platform? No worries! Fill out this form to request the
                    integration of your chosen payment gateway. Our team will
                    review your request and work to incorporate the payment
                    gateway.
                </p>
                <div class="border-b border-base-30 my-6"></div>
                <form class="space-y-6">
                    <!-- field -->
                    <div class="flex flex-col tablet-md:flex-row gap-4">
                        <div
                            class="basis-[248px] inline-flex items-center gap-1.5"
                        >
                            <label
                                class="text-sm font-semibold text-base-100"
                                for="email_address"
                            >
                                Payment Gateway Name
                                <span class="text-alert-red">*</span>
                            </label>
                        </div>
                        <div class="flex-1">
                            <Input
                                v-model="formData.name"
                                class="w-full"
                                placeholder="Payment gateway name"
                                type="text"
                            />
                            <ValidationError :errors="validationErrors.name" />
                        </div>
                    </div>
                    <!-- field -->
                    <div class="flex flex-col tablet-md:flex-row gap-4">
                        <div
                            class="basis-[248px] inline-flex items-center gap-1.5"
                        >
                            <label
                                class="text-sm font-semibold text-base-100"
                                for="email_address"
                            >
                                Payment Gateway Website
                                <span class="text-alert-red">*</span>
                            </label>
                        </div>
                        <div class="flex-1">
                            <Input
                                v-model="formData.website"
                                class="w-full"
                                placeholder="Payment gateway website"
                                type="text"
                            />
                            <ValidationError
                                :errors="validationErrors.website"
                            />
                        </div>
                    </div>
                    <div class="border-b border-base-30"></div>
                    <div class="">
                        <div class="inline-flex items-center gap-1.5">
                            <label
                                class="text-sm font-semibold text-base-100"
                                for="email_address"
                            >
                                Message <span class="text-alert-red">*</span>
                            </label>
                        </div>
                        <div class="mt-4">
                            <textarea
                                v-model="formData.message"
                                class="w-full border border-base-30 text-sm rounded shadow-1 py-2.5 px-4 min-h-[115px]"
                                placeholder="Enter Message"
                            />
                            <ValidationError
                                :errors="validationErrors.message"
                            />
                        </div>
                    </div>
                    <div class="border-b border-base-30"></div>
                    <div class="">
                        <Button
                            :loading="loadingPaymentRequest"
                            class="px-6 py-2 flex items-center gap-1"
                            type="button"
                            @click="sendRequestPayment"
                        >
                            Send</Button
                        >
                    </div>
                </form>
            </Modal>
            <!-- payment gateways configuration modal -->
            <Modal
                v-if="gatewayModal.isOpen"
                :maxHeight="'max-h-auto'"
                :title="
                    gateway.name == 'Bank Transfer'
                        ? 'Add Bank Payment Details'
                        : `Connect ${gateway.name}`
                "
                @closeModal="closeGatewayModal"
            >
                <p
                    v-if="gateway.name == 'Bank Transfer'"
                    class="mt-1 text-base-70 text-sm"
                >
                    Enable secure and seamless bank transfers for bookings, with
                    real-time tracking and robust security.
                </p>
                <p class="mt-1 text-base-70 text-sm" v-else>
                    You can
                    <a
                        :href="
                            documentationLinks.hasOwnProperty(gateway.type) &&
                            documentationLinks[gateway.type]
                                ? 'https://docs.tripcart.com/article/' +
                                  documentationLinks[gateway.type]
                                : 'https://docs.tripcart.com/docs-category/payment-gateways/'
                        "
                        class="text-primary-100"
                        target="_blank"
                        rel="noopener noreferrer nofollow"
                    >
                        refer to this guide</a
                    >
                    to obtain the necessary keys.
                </p>
                <div class="border-b border-base-30 my-6"></div>
                <form class="space-y-6 " @submit.prevent="saveGateway">
                    <div class="flex flex-col tablet-md:flex-row gap-4">
                        <div
                            class="basis-[264px] inline-flex items-center gap-1.5"
                        >
                            <label
                                class="text-sm font-semibold text-base-100"
                                for="email_address"
                            >
                                Payment Label
                            </label>
                        </div>
                        <div class="flex-1">
                            <div class="relative">
                                <Input
                                    v-model="paymentLabel"
                                    class="w-full flex-1 pr-10"
                                    :placeholder="
                                        gateway.payment_label ?? gateway.name
                                    "
                                    type="text"
                                />
                            </div>
                            <ValidationError
                                :errors="GatewayErrors?.paymentLabel"
                            />
                        </div>
                    </div>
                    <!-- field -->
                    <template v-if="gateway.name == 'Bank Transfer'">
                        <!-- <textarea v-model="gateway.credential_fields[0].credential" v-autoResize rows="2" class="mt-1.5 w-full border border-base-30 min-h-[180px] text-sm rounded-lg shadow-1 py-2.5 px-4" placeholder="Your bank details here..."></textarea> -->
                        <div class="bank-payment">
                            <Editor
                                :gallery-image-tool="true"
                                :note="gateway.credential_fields[0].credential"
                                @saveNote="
                                    (data) =>
                                        (gateway.credential_fields[0].credential =
                                            data)
                                "
                                :autofocus="true"
                                default-block="unorderedList"
                                :tools="tools"
                                @toggleImageModal="toggleImageModalCart"
                            />
                        </div>
                    </template>
                    <div
                        v-for="(
                            credential, credentialIndex
                        ) in gateway.credential_fields"
                        v-else
                        class=""
                        :class="(gateway.name == 'Stripe' && credential.field_name == 'webhooksSigningSecret') ? 'space-y-6' : ''"
                        :key="`credential-${credentialIndex}`"
                    >
                        <!-- Static Webhooks Endpoint URL field for Stripe -->
                        <template v-if="gateway.name == 'Stripe' && credential.field_name == 'webhooksSigningSecret'">
                            <div class="flex flex-col tablet-md:flex-row gap-4">
                                <div class="basis-[264px] inline-flex items-center gap-1.5">
                                    <label
                                        class="text-sm font-semibold text-base-100"
                                        for="webhooks_endpoint_url"
                                    >
                                        Webhooks Endpoint URL
                                    </label>
                                </div>
                                <div class="flex-1">
                                    <div class="relative flex gap-2">
                                        <Input 
                                            class="w-full flex-1 pr-10 text-base-40 bg-base-10" 
                                            :value="webhooksEndpointUrl" 
                                            readonly 
                                        />
                                        <Button 
                                            class="relative" 
                                            :primaryOutline="true" 
                                            @click="copyToClipboard(webhooksEndpointUrl)"
                                        >
                                            <CheckedSvg
                                                class="w-4 h-4 inline-block"
                                                v-if="isCopied"
                                            />
                                            <span
                                                class="ml-0 transition-[margin] duration-200 ease-in-out"
                                                :class="{ 'ml-1': isCopied }"
                                            >
                                                {{
                                                    isCopied
                                                        ? "Copied to clipboard"
                                                        : "Click to Copy"
                                                }}
                                            </span>
                                        </Button>
                                    </div>
                                    <p class="text-base-70 text-xs mt-2">
                                        View how to obtain 
                                        <a 
                                            href="https://docs.tripcart.com/article/stripe-payment-gateway/#webhooks-signing-secret" 
                                            target="_blank" 
                                            class="text-primary-100"
                                        >
                                            Webhooks Signing Secret
                                        </a> 
                                        from Stripe.
                                    </p>
                                </div>

                            </div>
                        </template>

                        <div class="flex flex-col tablet-md:flex-row gap-4">
                            <div
                                class="basis-[264px] inline-flex items-center gap-1.5"
                            >
                                <label
                                    class="text-sm font-semibold text-base-100"
                                    for="email_address"
                                    >{{ credential.label }}</label
                                >
                                <span
                                    v-if="gateway.type == 'himalayan_bank'"
                                    class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer mx-2"
                                >
                                    <HelpToolSvg />
                                    <ToolTip class="!z-[999999]" :leftMode="true">
                                        {{
                                            credentialFieldTooltips[
                                                credential.field_name
                                            ]
                                        }}
                                    </ToolTip>
                                </span>
                                <span
                                    v-else-if="credential.description"
                                    class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer mx-2"
                                >
                                    <HelpToolSvg />
                                    <ToolTip class="!z-[999999]" :leftMode="true">
                                        {{
                                            credential.description
                                        }}
                                    </ToolTip>
                                </span>
                            </div>
                            <div class="flex-1">
                                <div class="relative">
                                    <Input
                                        v-model="credential.credential"
                                        class="w-full flex-1 pr-10"
                                        :placeholder="credential.label"
                                        :type="credential.input_type ?? 'password'"
                                    />
                                    <span
                                        v-if="credential.input_type == 'text'"
                                        class="pw-icon absolute text-base-50 right-4 bottom-4 cursor-pointer"
                                    >
                                        <EyeSvg
                                            class="stroke-base-50 w-5"
                                            @click.prevent="
                                                credential.input_type = 'password'
                                            "
                                        />
                                    </span>
                                    <span
                                        v-else
                                        class="pw-icon absolute text-base-50 right-4 bottom-3 cursor-pointer"
                                    >
                                        <EyeOffSvg
                                            class="stroke-base-50 w-5"
                                            @click.prevent="
                                                credential.input_type = 'text'
                                            "
                                        />
                                    </span>
                                </div>
                                <ValidationError
                                    :errors="GatewayErrors[credential.field_name]"
                                />
                            </div>

                        </div>
                    </div>

                    <template v-if="gateway.name == 'Stripe'">
                        <div
                            class="flex items-start flex-col tablet-md:flex-row gap-4"
                        >
                            <div
                                class="basis-[264px] w-full inline-flex items-center gap-1.5"
                            >
                                <label
                                    for="email_address"
                                    class="text-sm font-semibold text-base-100"
                                >
                                    Payment Methods</label
                                >
                            </div>
                            <div class="flex-1">
                                <fieldset>
                                    <div class="space-y-5">
                                        <div
                                            class="grid grid-cols-2 gap-6 items-center"
                                        >
                                            <template
                                                v-for="(
                                                    method, keyindex
                                                ) in paymentMethods"
                                                :key="keyindex"
                                            >
                                                <span class="flex items-center">
                                                    <span
                                                        class="inline-flex items-center"
                                                    >
                                                        <input
                                                            class="hidden simple-checkbox"
                                                            type="checkbox"
                                                            :id="method.type"
                                                            :value="method.type"
                                                            v-model="
                                                                selectedPaymentMethods
                                                            "
                                                        />
                                                        <label
                                                            :for="method.type"
                                                            class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                        ></label>
                                                    </span>
                                                    <label
                                                        :for="method.type"
                                                        class="text-base-100 ml-3 font-medium text-sm cursor-pointer"
                                                    >
                                                        {{ method.name }}
                                                    </label>
                                                </span>
                                            </template>
                                        </div>
                                    </div>
                                </fieldset>
                            </div>
                        </div>
                    </template>
                    <AlertBox class="mb-6" v-if="gateway.name == 'Stripe'">
                        After enabling your preferred payment methods here, you
                        will also need to enable them from your Stripe
                        Dashboard. To enable them, please visit the
                        <a
                            href="https://dashboard.stripe.com/test/settings/payment_methods"
                            target="_blank"
                            class="text-primary-100"
                            >Stripe payment settings page</a
                        >.
                    </AlertBox>
                    <div class="border-b border-base-30"></div>
                    <div class="flex gap-4 pt-2">
                        <Button class="px-6 py-[11px]" type="submit">
                            {{
                                gateway.name == "Bank Transfer"
                                    ? "Save"
                                    : "Save Credentials"
                            }}
                        </Button>
                    </div>
                </form>
            </Modal>
            <!-- // end of payment gateways configuration modal -->
            <select-file
                ref="pageCover"
                title="Select Image"
                @file-selected="selectThisImage"
            />
        </main>
    </Layout>
</template>
<style>
.bank-payment .ce-toolbar__settings-btn,
.bank-payment .ce-toolbar__plus {
    display: none;
}
</style>
