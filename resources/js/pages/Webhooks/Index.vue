<script setup lang="ts">
import Layout from "@/layouts/Layout.vue";
import Header from "@/components/Header.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Subdued from "@/components/Subdued.vue";
import Button from "@/components/Button.vue";
import FileSvg from "@/svgs/FileSvg.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import EditSvg from "@/svgs/EditSvg.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import EmptyCase from "@/components/EmptyCase.vue";
import TableLoader from "@/components/TableLoader.vue";
import DeleteModal from "@/components/DeleteModal.vue";
import PaymentUpgradeAlert from "@/components/PaymentUpgradeAlert.vue";
import { storeToRefs } from "pinia";
import { useWebhooks } from "@/store/Webhooks";
import { useAuthStore } from "@/store/useAuthStore";

const webhooksStore = useWebhooks();
const authStore = useAuthStore();
const { 
    webhooks,
    loading, 
    showDeleteModal,
} = storeToRefs(webhooksStore);
const {
    openDeleteModal,    
    cancelDelete,
    deleteWebhook,
    toggleWebhookStatus,
    addNewWebhook,
} = webhooksStore;
</script>

<template>
    <Layout>
        <Header />
        <AsideMenu />
        <main
            class="pl-[282px] bg-white min-h-[calc(100vh_-_80px)] overflow-hidden"
        >
            <section
                class="max-w-[1139px] relative p-8 pr-16 laptop-md:pr-[80px] bg-white mx-auto"
            >
                <div class="flex justify-between items-center gap-8">
                    <div class="flex-1">
                        <h2 class="text-3xl text-base-90">Webhooks</h2>
                        <Subdued>
                            Tripcart's Webhooks feature lets you automatically
                            send real-time data to external applications when
                            key events occur—like new bookings, payments, or
                            cancellations.
                        </Subdued>
                    </div>
                    <div class="flex items-center gap-4">
                        <a
                            href="https://docs.tripcart.com/article/reviews/"
                            rel="noopener noreferrer nofollow"
                            target="_blank"
                            class="font-medium inline-flex items-center gap-3 text-sm hover:opacity-75"
                        >
                            <span class="text-base-50">
                                <FileSvg />
                            </span>
                            Documentation
                        </a>
                        <Button
                            classes="py-[11px] gap-2 flex px-6 text-sm"
                            @click="addNewWebhook"
                        >
                            <span class="inline-flex">
                                <AddSvg />
                            </span>
                            Add Webhook
                        </Button>
                    </div>
                </div>

                <div class="border-t border-base-20 my-6"></div>

                <div
                    class="text-left bg-white border border-base-20 rounded-lg small-v-scroll max-[1440px]:overflow-x-auto max-[1440px]:overflow-y-hidden mt-4"
                >
                    <TableLoader v-if="loading.fetchWebhooks" />

                    <EmptyCase
                        v-else-if="webhooks.length === 0"
                        title="No webhooks found"
                    />

                    <table v-else class="w-full rounded-lg">
                        <thead>
                            <tr class="rounded-t-2xl bg-base-10">
                                <th
                                    class="pl-6 py-3 border-b border-base-20 text-base-70 font-medium text-sm text-left"
                                >
                                    S.N.
                                </th>
                                <th
                                    class="px-6 py-3 border-b border-base-20 text-base-70 text-left font-medium text-sm"
                                >
                                    Endpoint
                                </th>
                                <th
                                    class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-sm text-left"
                                >
                                    Access Type
                                </th>
                                <th
                                    class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-sm text-left"
                                >
                                    Events
                                </th>
                                <th
                                    class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-sm text-left"
                                >
                                    Error Count
                                </th>
                                <th
                                    class="px-6 py-3 border-b max-w-[461px] text-left border-base-20 text-base-70 font-medium text-sm"
                                >
                                    Status
                                </th>
                                <th
                                    class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-sm"
                                >
                                    Action
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="(webhook, idx) in webhooks"
                                :key="webhook.code"
                                class="odd:bg-base-150 rounded-2xl border-b even:bg-base-10 border-base-20 last:border-b-0"
                            >
                                <td
                                    class="pl-6 py-4 text-center text-sm text-base-70"
                                >
                                    <span class="whitespace-nowrap">
                                        {{ idx + 1 }}
                                    </span>
                                </td>
                                <td
                                    class="px-6 py-4 tablet-md:min-w-[250px] tablet-md:max-w-[250px] relative font-medium text-sm text-base-100 text-left align-middle"
                                >
                                    <span class="inline-block">
                                        <router-link
                                            :to="{
                                                name: 'edit-webhook',
                                                params: {
                                                    code: webhook.code,
                                                },
                                            }"
                                            class="hover:text-primary-100 break-word cursor-pointer"
                                        >
                                            {{ webhook.url }}
                                        </router-link>
                                    </span>
                                </td>
                                <td
                                    class="px-6 py-4 tablet-md:min-w-[330px] tablet-md:max-w-[330px] text-sm text-base-70"
                                >
                                    <span class="flex flex-wrap gap-2">
                                        <template
                                            v-if="
                                                Array.isArray(
                                                    webhook.access_type,
                                                )
                                            "
                                        >
                                            <span
                                                v-for="(
                                                    type, i
                                                ) in webhook.access_type"
                                                :key="i"
                                                class="inline-block bg-primary-10 text-base-80 px-2 py-0.5 rounded mr-1"
                                            >
                                                {{ type }}
                                            </span>
                                        </template>
                                        <template
                                            v-else-if="webhook.access_type"
                                        >
                                            <span
                                                class="inline-block bg-base-20 text-base-80 px-2 py-0.5 rounded"
                                            >
                                                {{ webhook.access_type }}
                                            </span>
                                        </template>
                                        <template v-else>
                                            <span class="text-base-40">—</span>
                                        </template>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-base-70">
                                    <span class="whitespace-nowrap">
                                        {{ webhook.events_count || 0 }}
                                        {{
                                            (webhook.events_count || 0) > 1
                                                ? "events"
                                                : "event"
                                        }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-base-70">
                                    <span class="whitespace-nowrap">
                                        {{ webhook.error_count || 0 }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-base-70">
                                    <SwitchToggle
                                        :model-value="webhook.is_active"
                                        @update:model-value="
                                            toggleWebhookStatus(webhook)
                                        "
                                    />
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="space-x-4">
                                        <router-link
                                            :to="{
                                                name: 'edit-webhook',
                                                params: {
                                                    code: webhook.code,
                                                },
                                            }"
                                            class="inline-block text-base-50 relative group hover:text-primary-100 cursor-pointer"
                                        >
                                            <EditSvg />
                                            <span
                                                class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block custom-transition"
                                            >
                                                <span
                                                    class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                ></span>
                                                Edit
                                            </span>
                                        </router-link>
                                        <span
                                            @click="openDeleteModal(idx)"
                                            class="inline-block relative group text-alert-red hover:text-alert-red/90 cursor-pointer"
                                        >
                                            <DeleteSvg />
                                            <span
                                                class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block custom-transition"
                                            >
                                                <span
                                                    class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                ></span>
                                                Delete
                                            </span>
                                        </span>
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <PaymentUpgradeAlert
                    v-if="!authStore.user.plansAndUsages.webhooks"
                    :padding="true"
                    :buttonLabel="'Upgrade Now'"
                    class="mt-8"
                >
                    Webhooks feature is not available in your current plan. Upgrade
                    your plan to use this feature.
                </PaymentUpgradeAlert>
            </section>
        </main>
        <DeleteModal
            v-if="showDeleteModal"
            :submitting="loading.deleteWebhook"
            title="Delete Webhook"
            @confirmDelete="deleteWebhook"
            @cancelDelete="cancelDelete"
        />
    </Layout>
</template>
