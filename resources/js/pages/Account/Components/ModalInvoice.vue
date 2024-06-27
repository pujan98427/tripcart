<script setup>
import { ref, onMounted } from "vue";
import DeleteAlertSvg from "@/svgs/DeleteAlertSvg.vue";
import { fetchInvoice } from "@/services/invoice";
import { useAccountStore } from "@/store/account.store";

const props = defineProps({
    invoiceId: {
        type: String,
        required: true,
    },
});
const country = ref(null);

const invoice = ref({
    id: "",
    email: "",
    company: "",
    issued_at: "",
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

const store = useAccountStore();
onMounted(async() => {
    await store.dispatchGetAgencyProfile();
    getInvoice();
    country.value = store.countries.filter(i => store.companyProfile.country_id === i.id);
});
async function getInvoice() {
    try {
        const response = await fetchInvoice(props.invoiceId);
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
               @click="$emit('close')"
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
                    <div class="flex gap-4 mt-3 justify-between">
                        <div class="flex gap-4">
                            <div class="site-name">
                                <h2 class="text-5xl font-bold">INVOICE</h2>
                                <h3 class="text-2xl mt-8">
                                    {{ store.companyProfile.title }}
                                </h3>
                                <p class="text-base-70 mt-1">{{ store.companyProfile.address1 }}{{ store.companyProfile.address2?','+store.companyProfile.address2:'' }}</p>
                                <p class="text-base-70">
                                    {{ store.companyProfile.city?store.companyProfile.city + ', ':''}}
                                    {{ store.companyProfile.state }}
                                    {{ store.companyProfile.zipcode }}
                                    {{ country && country[0]?country[0].name:'' }}
                                </p>
                                <p class="text-base-70">{{ invoice.email }}</p>
                            </div>
                        </div>
                        <div class="text-right space-y-1">
                            <figure class="">
                                <img
                                    class="ml-auto"
                                    src="/images/travelLogo.svg"
                                    alt=""
                                />
                            </figure>
                            <h2 class="text-xl text-base-100 mt-8">Tripcart</h2>
                            <p class="text-base-70">789 Oak Avenue, Suite 5A</p>
                            <p class="text-base-70">San Francisco, CA 94103</p>
                            <p class="text-base-70">United States</p>
                        </div>
                    </div>
                    <div
                        class="bg-light-grey  p-8 mt-6 rounded-xl"
                    >
                        <div class="space-y-1 text-base-70 font-medium">
                            <p>Invoice Number: {{ invoice.id }}</p>
                            <p>Issued Date: {{ invoice.issued_at }}</p>
                            <p v-if="invoice.method_type">
                                Payment Method: {{ invoice.method_type }}
                            </p>
                        </div>
                       
                    </div>

                    <div
                        class="text-left bg-white mt-8 border border-base-20 rounded-lg small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden"
                    >
                        <table class="w-full rounded-lg">
                            <thead class="w-full">
                                <tr class="rounded-t-2xl bg-base-10">
                                    <th
                                        class="px-6 flex items-center gap-3 py-3 border-b border-base-20 text-base-70 text-left font-medium text-sm"
                                    >
                                        <span class="align-middle">Plan </span>
                                    </th>

                                    <th
                                        class="px-6 py-3 border-b max-w-[461px] text-left border-base-20 text-base-70 font-medium text-sm"
                                    >
                                        Price
                                    </th>

                                    <th
                                        class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-sm"
                                    >
                                        Total
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="w-full">
                                <tr
                                    class="odd:bg-base-150 rounded-2xl border-b border-base-20 last:border-b-0"
                                >
                                    <td
                                        class="px-6 py-4 tablet-md:min-w-[300px] whitespace-nowrap relative font-medium text-sm text-base-100 text-left align-middle"
                                    >
                                        {{ invoice.plan.title }}
                                    </td>

                                    <td class="px-6 py-4 text-sm text-base-100">
                                        {{ invoice.plan.unit_price }}
                                    </td>
                                    <td class="px-6 py-4 text-sm text-base-100">
                                        {{ invoice.plan.unit_price }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-8 text-right max-w-[276px] ml-auto">
                        <div
                            class="flex items-center gap-4 justify-between text-base-100"
                        >
                            <span>Sub Total:</span>
                            <span>{{ invoice.plan.subtotal }}</span>
                        </div>
                        <div
                            class="flex items-center gap-4 justify-between text-base-70 mt-1"
                        >
                            <span class="text-base-200">Total Discount</span>
                            <span>-{{ invoice.plan.discount }}</span>
                        </div>
                        <div
                            class="flex items-center gap-4 justify-between text-base-70 mt-1"
                        >
                            <span class="">Total Tax</span>
                            <span>{{ invoice.plan.tax }}</span>
                        </div>
                        <div class="separator my-4 border-t border-base-20"></div>
                        <div
                            class="flex items-center gap-4 justify-between text-base-500"
                        >
                            <span class="text-base-70">Total Amount</span>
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
