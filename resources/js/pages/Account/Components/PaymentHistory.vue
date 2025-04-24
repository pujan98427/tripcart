<script setup>
import DownloadSvg from "@/svgs/DownloadSvg.vue";
import CheckedSmallSvg from "@/svgs/CheckedSmallSvg.vue";
import CrossSvg from "@/svgs/CrossSvg.vue";
import SpinnerSvg from "@/svgs/SpinnerSvg.vue";
import EmptyCase from "@/components/EmptyCase.vue";
import ModalInvoice from "./ModalInvoice.vue";
import DownloadableInvoice from "./DownloadableInvoice.vue";
import TableLoader from "@/components/TableLoader.vue";
import { createToaster } from "@/toast";
import { useAuthStore } from "@/store/useAuthStore";
import { onMounted, ref } from "vue";
import { fetchInvoices } from "@/services/invoice";
import EyeSvg from "@/svgs/EyeSvg.vue";
import html2pdf from "html2pdf.js";

const downloadButtonIndex = ref(undefined);
const useAuth = useAuthStore();
const toast = createToaster();
const invoices = ref([]);
const isLoading = ref(true);
let invoiceModal = ref(false);
let invoiceId = ref("");
let downloadableInvoiceRef = ref(null);

function showEachInvoice(id) {
    invoiceId.value = id;
    invoiceModal.value = true;
}

onMounted(() => {
    fetchInvoice();
});
async function fetchInvoice() {
    try {
        const response = await fetchInvoices();
        invoices.value = response.data.invoices;
    } catch (error) {
        toast.error("Unable to fetch invoices. Please retry after sometime.");
    } finally {
        isLoading.value = false;
    }
}
function invoiceNameProvider(number, date) {
    const firstName = useAuth.user.first_name;
    let cleanDate = date.replace(",", "");
    const underscoredDate = cleanDate.replaceAll(" ", "_");
    return `${firstName}_Invoice_${underscoredDate}_${number}.pdf`;
}

async function downloadInvoice(id, number, date, index) {
    downloadButtonIndex.value = index;
    try {
        // Set the invoice ID for the downloadable component
        invoiceId.value = id;
        
        // Wait for the component to be mounted and data loaded
        await new Promise((resolve) => setTimeout(resolve, 2000));
        
        // Get the invoice content
        const invoiceContent = document.querySelector(".invoice-content");
        
        if (!invoiceContent) {
            throw new Error("Invoice content not found");
        }

        // Configure html2pdf options
        const options = {
            margin: 0.5,
            filename: invoiceNameProvider(number, date),
            image: { 
                type: "jpeg", 
                quality: 0.98 
            },
            html2canvas: { 
                scale: 1,
                useCORS: true,
                logging: true,
                backgroundColor: "#FFFFFF",
                windowWidth: invoiceContent.scrollWidth,
                windowHeight: invoiceContent.scrollHeight
            },
            jsPDF: { 
                unit: "in", 
                format: "letter", 
                orientation: "portrait" 
            }
        };

        // Generate and download PDF
        await html2pdf().set(options).from(invoiceContent).save();
        
    } catch (error) {
        console.error("PDF Generation Error:", error);
        toast.error(
            "Unable to download the invoice. Please retry after sometime.",
        );
    } finally {
        downloadButtonIndex.value = undefined;
    }
}
</script>

<template>
    <div class="">
        <h2 class="text-3xl">Payment History</h2>
        <div
            class="border-t border-base-30 mt-6 mb-8 mx-[calc(50%_-_50vw)] w-screen"
        ></div>

        <div v-if="isLoading" class="mt-8">
            <TableLoader />
        </div>

        <div
            class="text-left bg-white mt-8 border border-base-20 rounded-lg small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden"
            v-else
        >
            <EmptyCase
                v-if="invoices.length < 1"
                title="No invoice data are available."
            >
            </EmptyCase>
            <table class="w-full rounded-lg" v-else>
                <thead class="w-full">
                    <tr class="rounded-t-2xl bg-base-10">
                        <th
                            class="px-6 flex items-center gap-3 py-3 border-b border-base-20 text-base-70 text-left font-medium text-sm"
                        >
                            <span class="align-middle">Date </span>
                        </th>
                        <th
                            class="px-6 py-3 border-b max-w-[461px] text-left border-base-20 text-base-70 font-medium text-sm"
                        >
                            Plan
                        </th>

                        <th
                            class="px-6 py-3 border-b max-w-[461px] text-left border-base-20 text-base-70 font-medium text-sm"
                        >
                            Amount
                        </th>

                        <th
                            class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-sm"
                        >
                            Payment Status
                        </th>
                        <th
                            class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-sm"
                        >
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="w-full" v-if="invoices.length > 0">
                    <tr
                        v-for="(invoice, index) in invoices"
                        :key="index"
                        class="odd:bg-base-150 rounded-2xl border-b border-base-20 last:border-b-0"
                    >
                        <td
                            class="px-6 py-4 tablet-md:min-w-[300px] whitespace-nowrap relative font-medium text-sm text-base-100 text-left align-middle"
                        >
                            <span
                                class="hover:text-primary-100"
                                @click="showEachInvoice(invoice.id)"
                            >
                                Invoice #{{ invoice.number }} -{{
                                    invoice.date
                                }}
                            </span>
                        </td>

                        <td class="px-6 py-4 text-sm text-base-60">
                            {{ invoice.plan_name??'N/A' }}
                        </td>
                        <td class="px-6 py-4 text-sm text-base-60">
                            {{ invoice.total }}
                        </td>

                        <td class="px-6 py-4">
                            <span
                                class="inline-flex items-center text-xs gap-1 font-medium px-3 py-0.5 rounded-2xl capitalize"
                                :class="
                                    invoice.status
                                        ? ' bg-[#E6F5EE] text-alert-green'
                                        : 'text-alert-red bg-[#E6F5EE]'
                                "
                            >
                                <CheckedSmallSvg
                                    v-if="invoice.status"
                                    class="inline-block w-3 h-3 text-alert-green"
                                />
                                <CrossSvg
                                    v-if="!invoice.status"
                                    class="inline-block w-3 h-3 text-alert-red"
                                />
                                {{ invoice.status }}
                            </span>
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="space-x-6">
                                <button
                                    class="inline-block relative group text-base-50 hover:text-primary-100 cursor-pointer"
                                    @click="showEachInvoice(invoice.id)"
                                >
                                    <EyeSvg />
                                    <span
                                        class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block custom-transition"
                                    >
                                        <span
                                            class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                        ></span>
                                        View
                                    </span>
                                </button>

                                <button
                                    class="inline-block relative group text-base-50 hover:text-primary-100 cursor-pointer"
                                    :disabled="downloadButtonIndex === index"
                                    @click.prevent="
                                        downloadInvoice(
                                            invoice.id,
                                            invoice.number,
                                            invoice.date,
                                            index,
                                        )
                                    "
                                >
                                    <span
                                        class="text-base-100 w-5 h-5 inline-block"
                                        v-if="downloadButtonIndex === index"
                                    >
                                        <SpinnerSvg class="animate-spin" />
                                    </span>

                                    <span v-else>
                                        <DownloadSvg />
                                        <span
                                            class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block custom-transition"
                                        >
                                            <span
                                                class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                            ></span>

                                            Download
                                        </span>
                                    </span>
                                </button>
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- dummy spacing -->
        <div class="py-10"></div>

        <!--invoice download   -->
        <ModalInvoice
            v-if="invoiceModal"
            :invoice-id="invoiceId"
            @close="invoiceModal = false"
        />

        <!-- Add DownloadableInvoice component (hidden) -->
        <div v-if="invoiceId" style="display: none;">
            <DownloadableInvoice :invoice-id="invoiceId" ref="downloadableInvoiceRef" />
        </div>
    </div>
</template>
<style lang="scss" scoped>
@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}
.animate-spin {
    animation: spin 1s linear infinite;
}
</style>