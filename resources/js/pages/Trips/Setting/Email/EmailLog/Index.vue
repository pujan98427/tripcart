<script setup lang="ts">
import Button from "@/components/Button.vue";
import Modal from "@/components/Modal.vue";
import SearchField from "@/components/SearchField.vue";
import ArrowDownSvg from "@/svgs/ArrowDownSvg.vue";
import EyeSvg from "@/svgs/EyeSvg.vue";
import RecycleSvg from "@/svgs/RecycleSvg.vue";
import VueDatePicker from "@vuepic/vue-datepicker";
import "@vuepic/vue-datepicker/dist/main.css";
import { ref, onMounted } from "vue";
import { getEmailLogs, resendEmail } from "@/services/trip";

const logModal = ref(false);
interface EmailLogInterface{
    identifier: string,
    subject:  string,
    body:  string,
    status:  string,
    fromEmail:  string,
    fromName:  string,
    toName:  string,
    toEmail:  string,
    createdAt:  string,
}
const emailLogs = ref<EmailLogInterface[]>([]);
const currentIndex = ref(null);
const statusList = [
    { name: "All Status", value: "all_status" },
    { name: "Successful", value: "successful" },
    { name: "Failed", value: "failed" },
];
function toggleModal() {
    logModal.value = !logModal.value;
}
function closeModal() {
    document.body.classList.remove("overflow-hidden");
    logModal.value = false;
}

const filters = ref({
    perPage: 10,
    page: 1,
    search_email_log: "",
    status: "allStatus",
    dateTime: "",
    sort_by: "id",
    sort_type: "desc",
});

onMounted(() => {
    getLogs();
})

async function handleDate(dates) {
    if (dates != null) {
        console.log(dates);
        // const response = await getBookingsAndRevenues(
        //     bookingSelectedFilter.value,
        //     type,
        //     dates,
        // );
        // if (type === "booking") {
        //     chartBookings.value = response.data.chart_bookings;
        //     chartBookingLabels.value = response.data.chart_labels;
        // } else {
        //     chartRevenues.value = response.data.chart_revenues;
        //     chartRevenueLabels.value = response.data.chart_labels;
        // }
    }
}

const getLogs = async () => {
    try {
        const response = await getEmailLogs(filters.value);
        emailLogs.value = response.data.data;
        console.log(response);
    } catch (e) {
        console.log(e);
    }
};

const resendEmailLog = async (index) => {
    try {
        const response = await resendEmail(emailLogs.value[index].identifier);
        console.log(response);
    } catch (e) {
        console.log(e);
    }
};

const showLogModal = (index) => {
    logModal.value = true;
    currentIndex.value = index;
    console.log(emailLogs.value[currentIndex.value]);
    
}

</script>
<template>
    <div>
        <div class="mt-6 flex items-center justify-between gap-4">
            <ul class="flex">
                <li
                    v-for="(status, index) in statusList"
                    :key="index"
                    class="group"
                >
                    <input
                        type="radio"
                        name="status"
                        :id="status.value"
                        :value="status.value"
                        class="hidden peer"
                    />

                    <label
                        :for="status.value"
                        class="block py-2.5 px-4 cursor-pointer text-sm font-semibold border peer-checked:border-primary-100 peer:border-primary-100 group-first:rounded-l group-last:rounded-r peer-checked:bg-primary-100 peer-checked:text-white hover:bg-primary-100 hover:border-primary-100 hover:text-white transition-all duration-300 w-full text-center ease-in-out"
                    >
                        {{ status.name }}
                    </label>
                </li>
            </ul>
            <vue-date-picker
                :min-date="new Date()"
                placeholder="Select starting date..."
                :enable-time-picker="false"
                class="w-full max-w-[242px]"
                format="yyyy-MM-dd"
            />
            <div class="flex gap-3">
                <SearchField
                    placeholder="Search "
                    class="w-full max-w-[280px]"
                />
                <button class="flex items-center rounded bg-primary-100 hover:bg-primary-100/90  text-white justify-center w-11 h-11">
                    <RecycleSvg />
                </button>
            </div>
        </div>
        <div
            class="text-left bg-white mt-6 border border-base-20 rounded-lg small-v-scroll max-[1366px]:overflow-x-auto max-[1366px]:overflow-y-hidden"
        >
            <table class="w-full rounded-lg">
                <thead class="w-full">
                    <tr class="rounded-t-2xl bg-base-10">
                        <th
                            class="px-6 flex items-center gap-3 py-3 border-b border-base-20 text-base-70 text-left font-medium text-sm"
                        >
                            <span class="inline-flex items-center">
                                <input
                                    class="hidden select-all-checkbox"
                                    type="checkbox"
                                    id="checkAllEmailslog"
                                />
                                <label
                                    for="checkAllEmailslog"
                                    class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                ></label>
                            </span>

                            <span class="inline-flex items-center gap-1"
                                >Subject
                                <span class="inline-block transition-all">
                                    <ArrowDownSvg />
                                </span>
                            </span>
                        </th>

                        <th
                            class="px-6 py-3 border-b max-w-[461px] text-left border-base-20 text-base-70 font-medium text-sm"
                        >
                            To
                        </th>
                        <th
                            class="px-6 py-3 border-b max-w-[461px] text-left border-base-20 text-base-70 font-medium text-sm"
                        >
                            Status
                        </th>

                        <th
                            class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-sm text-left"
                        >
                            Date-Time
                        </th>
                        <th
                            class="px-6 py-3 border-b border-base-20 text-base-70 text-left font-medium text-sm"
                        >
                            Actions
                        </th>
                    </tr>
                </thead>
                <tbody class="w-full">
                    <template v-for="(log, index) in emailLogs" :key="index">
                        <tr
                            class="odd:bg-base-150 rounded-2xl border-b border-base-20 last:border-b-0"
                        >
                            <td
                                class="px-6 py-4 tablet-md:min-w-[300px] whitespace-nowrap relative font-medium text-sm text-base-100 text-left align-middle"
                            >
                                <span
                                    class="mr-3 inline-block absolute top-2/4 -translate-y-2/4"
                                >
                                    <span class="inline-flex items-center">
                                        <input
                                            class="hidden simple-checkbox"
                                            type="checkbox"
                                            id="email-log"
                                        />
                                        <label
                                            for="email-log"
                                            class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                        ></label>
                                    </span>
                                </span>

                                <span class="inline-block overflow-hidden pl-8">
                                    <span
                                        @click="showLogModal(index)"
                                        class="line-clamp-1 hover:text-primary-100 cursor-pointer"
                                    >
                                        {{ log.subject.substr(0, 30) + '...' }}
                                    </span>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-base-70 text-sm">
                                <span class="whitespace-nowrap">
                                    {{ log.toEmail }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm">
                            <!-- update based on the status for different -->
                                <span
                                    class="inline-block text-xs font-medium px-3 py-0.5 rounded-2xl capitalize text-alert-green bg-[#E6F5EE]"
                                    >{{ log.status }}</span
                                >
                            </td>
                            <td class="px-6 py-4 text-center text-base-70 text-sm">
                                <span class="whitespace-nowrap">
                                    {{ log.createdAt }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-center whitespace-nowrap">
                                <span class="space-x-4">
                                    <span
                                        class="inline-block text-base-50 relative group hover:text-primary-100 cursor-pointer"
                                        v-if="log.status == 'Failed'"
                                    >
                                        <button
                                            class="bg-alert-green text-white inline-flex items-center gap-2 py-2 px-2 text-sm rounded-lg"
                                            @click="resendEmailLog(index)"
                                        >
                                            <span>
                                                <svg
                                                    width="18"
                                                    height="18"
                                                    viewBox="0 0 18 18"
                                                    fill="none"
                                                    xmlns="http://www.w3.org/2000/svg"
                                                >
                                                    <path
                                                        d="M16.8328 7.33333C16.8328 7.33333 15.162 5.05685 13.8047 3.69854C12.4473 2.34022 10.5715 1.5 8.49951 1.5C4.35738 1.5 0.999512 4.85786 0.999512 9C0.999512 13.1421 4.35738 16.5 8.49951 16.5C11.9188 16.5 14.8036 14.2119 15.7064 11.0833M16.8328 7.33333V2.33333M16.8328 7.33333H11.8328"
                                                        stroke="white"
                                                        stroke-width="2"
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                    />
                                                </svg>
                                            </span>
                                            Resend
                                        </button>
                                    </span>
                                    <span
                                        class="inline-block text-base-50 relative group hover:text-primary-100 cursor-pointer"
                                    >
                                        <button @click="showLogModal(index)">
                                            <EyeSvg />
                                            <span
                                                class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
                                            >
                                                <span
                                                    class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                ></span>
                                                Preview
                                            </span>
                                        </button>
                                    </span>
                                </span>
                            </td>
                        </tr>
                    </template>
                </tbody>
            </table>
        </div>
    </div>

    <Modal v-if="logModal" title="Email Log" @closeModal="closeModal">
        <div class="border-t border-base-30 my-4"></div>
        <div class="flex items-center">
            <div class="flex gap-4 items-center flex-1">
                <label for="" class="text-base-80 text-sm font-semibold"
                    >Status:</label
                >
                <span
                    class="inline-block text-xs font-medium px-3 py-0.5 rounded-2xl capitalize text-alert-green bg-[#E6F5EE]"
                    >{{ emailLogs[currentIndex].status }}</span
                >
            </div>
            <div class="flex gap-4 items-center flex-1">
                <label for="" class="text-base-80 text-sm font-semibold"
                    >Date-Time:</label
                >
                <span class="text-sm text-base-80 font-medium"
                    >{{ emailLogs[currentIndex].createdAt }}</span
                >
            </div>
        </div>
        <div class="border-t border-base-30 my-4"></div>
        <div class="flex items-center">
            <div class="flex-1">
                <label for="" class="text-base-80 text-sm font-semibold"
                    >From
                </label>
                <p class="text-sm text-base-80 mt-1 font-medium">
                    {{ emailLogs[currentIndex].fromName }} &#x3c;{{ emailLogs[currentIndex].fromEmail }}&#x3e;
                </p>
            </div>
            <div class="flex-1">
                <label for="" class="text-base-80 text-sm font-semibold"
                    >To:</label
                >
                <p class="text-sm mt-1 text-base-80 font-medium">{{ emailLogs[currentIndex].toEmail }}</p>
            </div>
        </div>
        <div class="border-t border-base-30 my-4"></div>
        <div class="flex items-center">
            <div class="flex gap-4 items-center flex-1">
                <label for="" class="text-base-80 text-sm font-semibold"
                    >Subject:</label
                >
                <p class="text-sm text-base-80 font-medium">
                    {{ emailLogs[currentIndex].subject }}
                </p>
            </div>
            <div class="flex gap-4 items-center flex-1">
                <label for="" class="text-base-80 text-sm font-semibold"
                    >Mailer:</label
                >
                <span class="text-sm text-base-80 font-medium">
                    TripCart</span
                >
            </div>
        </div>
        <div class="border-t border-base-30 my-4"></div>
        <label for="" class="text-base-80 text-sm font-semibold"
            >Email Body:</label
        >
        <div class="border border-base-30 rounded-lg mt-4">
            <div class="bg-primary-20 rounded-t-lg px-4 py-2 font-semibold">
                Name
            </div>
            <p class="px-12 py-2 font-medium">{{ emailLogs[currentIndex].toName }}</p>
            <div class="bg-primary-20 px-4 py-2 font-semibold">Email</div>
            <p class="px-12 py-2 font-medium">{{ emailLogs[currentIndex].toEmail }}</p>
            <div class="bg-primary-20 px-4 py-2 font-semibold">Subject</div>
            <p class="px-12 py-2 font-medium">{{ emailLogs[currentIndex].subject }}</p>
            <div class="bg-primary-20 px-4 py-2 font-semibold">Body</div>
            <div v-html="emailLogs[currentIndex].body" class="p-4"></div>
        </div>
    </Modal>
</template>

<style scoped></style>
