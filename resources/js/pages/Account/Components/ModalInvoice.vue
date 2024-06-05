<script setup>
import { ref, onMounted } from "vue";
import DeleteAlertSvg from "@/svgs/DeleteAlertSvg.vue";
import {fetchInvoice} from "@/services/invoice";
const props = defineProps({
    invoiceId: {
        type: String,
        required: true,
    },
});

const invoice = ref({
    id: "",
    email: "",
    company: "",
    issued_at: "",
    billing_address: {
        line: "",
        city: "",
        state: "",
        postal_code: "",
        country: "",
    },
    plan: {
        title: "",
        method_type: null,
        unit_price: "",
        subtotal: "",
        tax: "",
        discount: "",
        total: "",
    },
});

onMounted(() => {
    getInvoice();
});
async function getInvoice()
{
    try {
        const response = await fetchInvoice((props.invoiceId));
        invoice.value = response.data.invoice;
    } catch (error) {
        invoice.value = null;
    }

}
</script>

<template>
    <div class="fixed z-[9999] top-0 left-0 bottom-0 right-0">
        <div
            class="overlay absolute z-0 top-0 left-0 right-0 bottom-0 bg-primary-900 opacity-30"
        ></div>
        <div
            class="flex justify-center relative z-1 items-center h-full w-full p-4"
        >
            <div
                class="bg-white relative rounded-2xl py-10 px-8 max-w-[824px] small-scroll w-full max-h-screen overflow-y-auto"
            >
                <button
                    class="text-alert-red absolute top-[22px] right-[22px] hover:opacity-70"
                    @click="$emit('close')"
                >
                    <svg
                        width="14"
                        height="14"
                        viewBox="0 0 14 14"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            d="M13 1L1 13M1 1L13 13"
                            stroke="currentcolor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        ></path>
                    </svg>
                </button>

                <template v-if="invoice">
                    <div class="flex gap-4 justify-between">
                        <div class="flex items-center gap-4">
                            <figure>
                                <img src="/images/travelLogo.svg" alt="" />
                            </figure>
                            <div class="site-name">
                                <h2 class="text-2xl text-primary-500">
                                    Tripcart
                                </h2>
                                <p class="mt-1">hello@tripcart.com</p>
                            </div>
                        </div>
                        <div class="text-right space-y-1">
                            <p>Digital Thrive Labs Inc.</p>
                            <p>10905 Bornedale Drive</p>
                            <p>Adelphi, MD, 20783, US</p>
                        </div>
                    </div>
                    <div
                        class="bg-light-grey flex justify-between items-center p-8 mt-6 rounded-2xl"
                    >
                        <div class="space-y-1 font-medium">
                            <p>Invoice Number: {{ invoice.id }}</p>
                            <p>Issued Date: {{ invoice.issued_at }}</p>
                            <p v-if="invoice.method_type">
                                Payment Method: {{ invoice.method_type }}
                            </p>
                        </div>
                        <div class="space-y-1 text-right">
                            <h3 class="text-xl">{{ invoice.company }}</h3>
                            <p class="font-medium">
                                {{ invoice.billing_address.line }}
                            </p>
                            <p class="font-medium">
                                {{ invoice.billing_address.city }},
                                {{ invoice.billing_address.state }}
                                {{ invoice.billing_address.postal_code }}
                            </p>
                            <p class="font-medium">{{ invoice.email }}</p>
                        </div>
                    </div>
                    <div
                        class="text-left bg-white border-t border-light shadow-1 mt-8 rounded-2xl overflow-hidden"
                    >
                        <table
                            class="w-full rounded-lg block min-[1400px]:table overflow-x-auto overflow-y-hidden"
                        >
                            <thead class="w-full">
                                <tr
                                    class="bg-base-150 text-base-500 border-b font-medium border-light text-sm"
                                >
                                    <th class="px-6 py-3">Plan</th>
                                    <th class="px-6 py-3 border-b">Price</th>
                                </tr>
                            </thead>
                            <tbody class="w-full">
                                <tr
                                    class="even:bg-base-150 border-b text-sm text-base-500 border-light last:border-b-0 rounded-2xl"
                                >
                                    <td class="px-6 py-3">
                                        <span class="line-clamp-1">{{
                                            invoice.plan.title
                                        }}</span>
                                    </td>
                                    <td class="px-6 py-3 font-medium">
                                        {{ invoice.plan.unit_price }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-8 text-right max-w-[276px] ml-auto">
                        <div
                            class="flex items-center gap-4 justify-between text-base-500"
                        >
                            <span>Sub Total:</span>
                            <span>{{ invoice.plan.subtotal }}</span>
                        </div>
                        <div
                            class="flex items-center gap-4 justify-between text-base-500 mt-1"
                        >
                            <span class="text-base-200">Total Discount</span>
                            <span>-{{ invoice.plan.discount }}</span>
                        </div>
                        <div
                            class="flex items-center gap-4 justify-between text-base-500 mt-1"
                        >
                            <span class="text-base-200">Total Tax</span>
                            <span>{{ invoice.plan.tax }}</span>
                        </div>
                        <div class="separator my-4 border-t border-light"></div>
                        <div
                            class="flex items-center gap-4 justify-between text-base-500"
                        >
                            <span class="text-base-200">Total Amount</span>
                            <span class="font-bold">{{
                                invoice.plan.total
                            }}</span>
                        </div>
                    </div>
                </template>
                <span class="text-alert-red" v-else>
                    <DeleteAlertSvg />
                </span>
            </div>
        </div>
    </div>
</template>
