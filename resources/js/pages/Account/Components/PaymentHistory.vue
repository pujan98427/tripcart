<script setup>
import DownloadSvg from "@/svgs/DownloadSvg.vue";
import SpinnerSvg from "@/svgs/SpinnerSvg.vue";
import ModalInvoice from "./ModalInvoice.vue";
import TableLoader from "@/components/TableLoader.vue";
import { createToaster } from "@/toast";
import { useAuthStore } from "@/store/useAuthStore";
import { onMounted, ref } from "vue";
import { fetchInvoices,downloadInvoiceData } from "@/services/invoice";

const downloadButtonIndex = ref(undefined);
const useAuth = useAuthStore();
const toast = createToaster();
const invoices = ref([]);
const isLoading = ref(true);
let invoiceModal = ref(false);
let invoiceId = ref("");

function showEachInvoice(id) {
    invoiceId.value = id;
    invoiceModal.value = true;
}

onMounted(() => {
    fetchInvoice();
});
async function fetchInvoice(){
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
        const response = await downloadInvoiceData(id);
        const url = window.URL.createObjectURL(new Blob([response.data]));
        const anchorTag = document.createElement("a");
        anchorTag.href = url;
        anchorTag.download = invoiceNameProvider(number, date);
        document.body.appendChild(anchorTag);
        anchorTag.click();
        anchorTag.remove();
    } catch (error) {
        if (error.response.status == 429) {
            toast.warning(
                `Please, try to download the invoice after ${error.response.headers["retry-after"]} seconds.`
            );
        } else {
            toast.error(
                "Unable to download the invoice. Please retry after sometime."
            );
        }
    }finally{
        downloadButtonIndex.value = undefined;
    }
}
</script>

<template>
    <section class="pl-8 flex-1 h-full p-8 overflow-hidden">
        <div class="max-w-[1200px] ml-auto mr-auto">
            <div class="">
                <h3 class="text-4xl">Payment History</h3>
            </div>
            <div v-if="isLoading" class="mt-8">
                <TableLoader />
            </div>
            <div
                v-else
                class="text-left bg-white shadow-1 mt-8 rounded-lg overflow-x-auto overflow-y-hidden"
            >
                <table class="w-full rounded-lg" >
                    <thead class="w-full">
                        <tr>
                            <th
                                class="px-6 py-3 border-b whitespace-nowrap border-light text-base-100 text-sm text-left font-medium"
                            >
                                Invoice ID
                            </th>
                            <th
                                class="px-6 py-3 border-b border-light text-base-100 text-sm font-medium"
                            >
                                Date
                            </th>
                            <th
                                class="px-6 py-3 border-b border-light text-base-100 text-sm font-medium"
                            >
                                Amount
                            </th>
                            <th
                                class="px-6 py-3 border-b border-light text-base-100 text-sm font-medium"
                            >
                                Status
                            </th>
                            <th
                                class="px-6 py-3 border-b whitespace-nowrap border-light text-base-100 text-sm font-medium"
                            >
                                View Invoice
                            </th>
                            <th
                                class="px-6 py-3 border-b whitespace-nowrap border-light text-base-100 text-sm font-medium"
                            ></th>
                        </tr>
                    </thead>
                    <tbody v-if="invoices.length > 0" class="w-full">
                        <tr
                            v-for="(invoice, index) in invoices" :key="index"
                            class="odd:bg-base-150 border-b border-light last:border-b-0 rounded-lg"
                        >
                            <td
                                class="px-6 py-26 whitespace-nowrap relative font-medium text-sm text-base-500 text-left align-middle"
                            >
                                {{ invoice.number }}
                            </td>
                            <td class="px-6 py-26 text-sm">
                                <span class="line-clamp-1">{{
                                    invoice.date
                                }}</span>
                            </td>
                            <td class="px-6 py-26 font-medium text-sm">
                                <span class="line-clamp-1"
                                    >USD {{ invoice.total }}</span
                                >
                            </td>
                            <td
                                class="px-6 py-26 text-sm whitespace-nowrap"
                            >
                                <span
                                    :class="invoice.status"
                                    class="inline-block font-medium text-xs px-2 py-1 rounded-2xl capitalize"
                                >
                                    <span
                                        class="inline-block align-middle mr-1.5"
                                    >
                                     </span
                                    >{{ invoice.status }}
                                </span>
                            </td>
                            <td
                                class="px-6 py-26 text-left whitespace-nowrap"
                            >
                                <button
                                    type="button"
                                    @click="showEachInvoice(invoice.id)"
                                    class="text-sm underline-offset-4 text-primary-500 hover:text-primary-600 hover:underline"
                                >
                                    View
                                </button>
                            </td>
                            <td class="px-6 py-26 pr-[34px] text-right">
                                <button
                                    @click.prevent="
                                        downloadInvoice(
                                            invoice.id,
                                            invoice.number,
                                            invoice.date,
                                            index
                                        )
                                    "
                                    class="border text-base-400 whitespace-nowrap border-dark font-semibold shadow-1 rounded-8 px-4 py-2.5 hover:bg-primary-500 hover:border-primary-500 hover:text-white"
                                    :disabled="
                                        downloadButtonIndex === index
                                    "
                                >
                                    <span
                                        class="inline-block align-text-bottom mr-2 h-5 w-5"
                                    >
                                        <SpinnerSvg
                                            :class="
                                                downloadButtonIndex ===
                                                index
                                                    ? 'animate-spin'
                                                    : ''
                                            "
                                            v-if="
                                                downloadButtonIndex ===
                                                index
                                            "
                                        />
                                        <DownloadSvg v-else />
                                    </span>
                                    <template
                                        v-if="
                                            downloadButtonIndex ===
                                            index
                                        "
                                    >
                                        Downloading
                                    </template>
                                    <template v-else>
                                        Download
                                    </template>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                    <tfoot v-else>
                        <tr>
                            <td
                                colspan="6"
                                class="px-6 py-26 pr-[34px] bg-base-150 text-center"
                            >
                                No invoice to show
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <!-- dummy spacing -->
            <div class="py-10"></div>

            <!--invoice download   -->
            <ModalInvoice
                v-if="invoiceModal"
                :invoiceId="invoiceId"
                @close="invoiceModal = false"
            />
        </div>
    </section>
</template>
