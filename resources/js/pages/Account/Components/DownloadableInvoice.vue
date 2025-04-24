<script setup>
import { ref, onMounted } from "vue";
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

onMounted(async () => {
    await store.dispatchGetAgencyProfile();
    getInvoice();
    country.value = store.countries.filter(
        (i) => store.companyProfile.country_id === i.id,
    );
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
   
       
            <div
                class="invoice-content bg-white  py-10 px-8 max-w-[824px] "
                style="padding: 20px; font-family: Arial, sans-serif"
            >
                <div class="flex gap-4 mt-3 justify-between">
                    <div class="flex gap-4">
                        <div class="site-name">
                            <h2 style="font-size: 24px; font-weight: bold">
                                INVOICE
                            </h2>
                            <h3 style="font-size: 20px; margin-top: 32px">
                                {{ store.companyProfile.title }}
                            </h3>
                            <p style="color: #4a5578; margin-top: 5px">
                                {{ store.companyProfile.address1
                                }}{{
                                    store.companyProfile.address2
                                        ? "," + store.companyProfile.address2
                                        : ""
                                }}
                            </p>
                            <p style="color: #4a5578">
                                {{
                                    store.companyProfile.city
                                        ? store.companyProfile.city + ", "
                                        : ""
                                }}
                                {{ store.companyProfile.state }}
                                {{ store.companyProfile.zipcode }}
                                {{
                                    country && country[0] ? country[0].name : ""
                                }}
                            </p>
                            <p style="color: #4a5578">{{ invoice.email }}</p>
                        </div>
                    </div>
                    <div style="text-align: right">
                        <figure class="">
                                <img
                                    class="ml-auto"
                                    src="/images/fav-icon.svg"
                                    alt=""
                                />
                            </figure>
                        <h2
                            style="
                                font-size: 18px;
                                color: #111322;
                                margin-top: 5px;
                            "
                        >
                            Tripcart
                        </h2>
                        <p style="color: #4a5578; margin-top: 4px;">789 Oak Avenue, Suite 5A</p>
                        <p style="color: #4a5578; margin-top: 4px;">San Francisco, CA 94103</p>
                        <p style="color: #4a5578; margin-top: 4px;">United States</p>
                    </div>
                </div>

                <div
                    style="
                        background-color: #f5f5f5;
                        padding: 32px;
                        margin-top: 24px;
                        border-radius: 12px;
                    "
                >
                    <div style="color: #4a5578; font-weight: 500">
                        <p>Invoice Number: {{ invoice.id }}</p>
                        <p class="margin-top:4px;">Issued Date: {{ invoice.issued_at }}</p>
                        
                    </div>
                </div>

                <div
                    style="
                        margin-top: 32px;
                        border: 1px solid #eff1f5;
                        border-radius: 16px;
                    "
                >
                    <table style="width: 100%; border-radius: 16px; ">
                        <thead class="border-top-left-radius: 16px; border-top-right-radius: 16px;">
                            <tr style="background-color: #f9f9f9; border-bottom: 1px solid #eff1f5; border-top-left-radius: 16px; border-top-right-radius: 16px;">
                                <th
                                    style="
                                       padding: 24px 12px;
                                        text-align: left;
                                        color: #111322;
                                    "
                                >
                                    Plan
                                </th>
                                <th
                                    style="
                                        padding: 24px 12px;
                                        text-align: left;
                                        color: #111322;
                                    "
                                >
                                    Price
                                </th>
                                <th
                                    style="
                                       padding: 24px 12px;
                                        text-align: left;
                                      color: #111322;
                                    "
                                >
                                    Total
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td
                                    style="
                                       padding: 24px 12px;
                                      color: #111322;
                                    "
                                >
                                    {{ invoice.plan.title }}
                                </td>
                                <td
                                    style="
                                        padding: 24px 12px;
                                        color: #111322;
                                    "
                                >
                                    {{ invoice.plan.subtotal }}
                                </td>
                                <td
                                    style="
                                        padding: 24px 12px;
                                        color: #111322;
                                    "
                                >
                                    {{ invoice.plan.subtotal }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div
                    style="
                        margin-top: 20px;
                        text-align: right;
                        max-width: 300px;
                        margin-left: auto;
                    "
                >
                    <div
                        style="
                            display: flex;
                            justify-content: space-between;
                            color: #111322;
                        "
                    >
                        <span>Sub Total:</span>
                        <span>{{ invoice.plan.subtotal }}</span>
                    </div>
                    <div
                        style="
                            display: flex;
                            justify-content: space-between;
                            color: #111322;
                            margin-top: 5px;
                        "
                    >
                        <span>Total Discount</span>
                        <span>-{{ invoice.plan.discount }}</span>
                    </div>
                    <div
                        style="
                            display: flex;
                            justify-content: space-between;
                            color: #111322;
                            margin-top: 5px;
                        "
                    >
                        <span>Total Tax</span>
                        <span>{{ invoice.plan.tax }}</span>
                    </div>
                    <div
                        style="border-top: 1px solid #eff1f5; margin: 15px 0"
                    ></div>
                    <div
                        style="
                            display: flex;
                            justify-content: space-between;
                            color: #111322;
                            font-weight: bold;
                        "
                    >
                        <span>Total Amount</span>
                        <span>{{ invoice.plan.total }}</span>
                    </div>
                </div>
            </div>
  
</template>