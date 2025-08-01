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
import { useRouter } from "vue-router";
import { ref, onMounted } from "vue";
import { createToaster } from "@/toast";
import EmptyCase from "@/components/EmptyCase.vue";
import TableLoader from "@/components/TableLoader.vue";

const router = useRouter();
const toast = createToaster();

// State management
const loading = ref(false);
const webhooks = ref([]);

// Fetch webhooks
const fetchWebhooks = async () => {
    try {
        loading.value = true;
        // Replace with actual API call
        const response = await fetch("/api/webhooks");
        const data = await response.json();
        webhooks.value = data.data || [];
    } catch (error) {
        console.error("Error fetching webhooks:", error);
        toast.error("Error fetching webhooks");
    } finally {
        loading.value = false;
    }
};

// Delete webhook
const deleteWebhook = async (id) => {
    if (!confirm("Are you sure you want to delete this webhook?")) {
        return;
    }
    
    try {
        loading.value = true;
        // Replace with actual API call
        const response = await fetch(`/api/webhooks/${id}`, {
            method: "DELETE"
        });
        
        if (response.ok) {
            toast.success("Webhook deleted successfully");
            await fetchWebhooks();
        } else {
            throw new Error("Failed to delete webhook");
        }
    } catch (error) {
        console.error("Error deleting webhook:", error);
        toast.error("Error deleting webhook");
    } finally {
        loading.value = false;
    }
};

// Toggle webhook status
const toggleWebhookStatus = async (webhook) => {
    try {
        // Replace with actual API call
        const response = await fetch(`/api/webhooks/${webhook.id}/toggle-status`, {
            method: "PUT",
            headers: {
                "Content-Type": "application/json",
            },
            body: JSON.stringify({ is_active: !webhook.is_active })
        });
        
        if (response.ok) {
            webhook.is_active = !webhook.is_active;
            toast.success(webhook.is_active ? "Webhook activated" : "Webhook deactivated");
        } else {
            throw new Error("Failed to update webhook status");
        }
    } catch (error) {
        console.error("Error updating webhook status:", error);
        toast.error("Error updating webhook status");
    }
};

// Edit webhook
const editWebhook = (webhook) => {
    router.push({
        name: "edit-webhook",
        params: { id: webhook.id }
    });
};

function addNewWebhook() {
    router.push({
        name: "create-webhook",
    });
}

// Initialize
onMounted(() => {
    fetchWebhooks();
});
</script>
<template>
    <Layout>
        <Header />
        <AsideMenu />
        <main
            class="pl-[282px] bg-white min-h-[calc(100vh_-_80px)] overflow-hidden"
        >
            <section
                class="max-w-[1139px] p-8 pr-16 laptop-md:pr-[80px] bg-white mx-auto"
            >
                <div class="flex justify-between items-center gap-8">
                    <div class="">
                        <h2 class="text-3xl text-base-90">Webhooks</h2>
                        <Subdued>
                            Tripcart's Webhooks feature allows you to
                            automatically send real-time data to external
                            applications whenever key events happen-like new
                            bookings, payments, or cancellations.
                        </Subdued>
                    </div>
                    <div class="space-y-6">
                  
                        <Button
                                    classes="py-[11px] gap-2 inline-flex  px-6  text-sm"
                                    @click="addNewWebhook"
                                >
                                    <span class="inline-flex">
                                        <AddSvg />
                                    </span>
                                    Add Webhook
                                </Button>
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
                    </div>
                </div>

                <div class="border-t border-base-20 my-6"></div>

                <div
                    class="text-left bg-white border border-base-20 rounded-lg small-v-scroll max-[1366px]:overflow-x-auto max-[1366px]:overflow-y-hidden mt-4"
                >
                    <TableLoader v-if="loading" />
                    
                    <EmptyCase v-else-if="webhooks.length === 0"
                        :title="'No webhooks found'"
                    >
                      
                    </EmptyCase>
                    
                    <table v-else class="w-full rounded-lg">
                        <thead class="w-full">
                            <tr class="rounded-t-2xl bg-base-10">
                                <th
                                    class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-sm text-left"
                                >
                                    ID
                                </th>
                                <th
                                    class="px-6  py-3 border-b border-base-20 text-base-70 text-left font-medium text-sm"
                                >
                                    <span class=" ">Title </span>
                                </th>
                                <th
                                    class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-sm text-left"
                                >
                                    Events
                                </th>
                                <th
                                    class="px-6 py-3 border-b max-w-[461px] text-left border-base-20 text-base-70 font-medium text-sm"
                                >
                                   Active
                                </th>
                                <th
                                    class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-sm"
                                >
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="w-full">
                            <template
                                v-for="webhook in webhooks"
                                :key="webhook.id"
                            >
                                <tr
                                    class="odd:bg-base-150 rounded-2xl border-b even:bg-base-10 border-base-20 last:border-b-0"
                                >
                                <td class="px-6 py-4 text-sm text-base-70">
                                        <span class="whitespace-nowrap">
                                            {{ webhook.id }}
                                        </span>
                                    </td>
                                    <td
                                        class="px-6 py-4 tablet-md:min-w-[500px] tablet-md:max-w-[400px] relative font-medium text-sm text-base-100 text-left align-middle"
                                    >
                                        <span class="inline-block">
                                            <span class="hover:text-primary-100 cursor-pointer">
                                                {{ webhook.endpoint_url }}
                                            </span>
                                        </span>
                                    </td>

                                    
                                    <td class="px-6 py-4 text-sm text-base-70">
                                        <span class="whitespace-nowrap">
                                            {{ webhook.allowed_events ? webhook.allowed_events.length : 0 }} events
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-base-70">
                                       <SwitchToggle 
                                           :model-value="webhook.is_active"
                                           @update:model-value="toggleWebhookStatus(webhook)"
                                       />
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="space-x-4">
                                            <span
                                                @click="editWebhook(webhook)"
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
                                            </span>
                                        
                                            <span
                                                @click="deleteWebhook(webhook.id)"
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
                            </template>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </Layout>
</template>
