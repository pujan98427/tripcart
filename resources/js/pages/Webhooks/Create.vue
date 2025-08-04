<script setup lang="ts">
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
import CheckBox from "@/components/CheckBox.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import { ref, reactive, onMounted } from "vue";
import { useRouter } from "vue-router";
import { createToaster } from "@/toast";

const router = useRouter();
const toast = createToaster();
const loading = ref(false);

// Form data
const formData = reactive({
    endpoint_url: "",
    is_active: true,
    allowed_events: {
        booking: {
            title: "Booking Events",
            events: [
                { title: "Booking Created", event: "booking.created", checked: false },
                { title: "Booking Updated", event: "booking.updated", checked: false },
            ],
        },
        customer: {
            title: "Customer Events",
            events: [
                { title: "Customer Created", event: "customer.created", checked: false },
                { title: "Customer Updated", event: "customer.updated", checked: false },
            ],
        },
        payment: {
            title: "Payment Events",
            events: [
                { title: "Payment Created", event: "payment.created", checked: false },
                { title: "Payment Updated", event: "payment.updated", checked: false },
                { title: "Payment Cancelled", event: "payment.cancelled", checked: false },
                { title: "Payment Completed", event: "payment.completed", checked: false },
            ],
        },
        form: {
            title: "Form Events",
            events: [
                { title: "Form Submitted", event: "form.submitted", checked: false },
            ],
        },
    }
});



// Toggle event category
const toggleEventCategory = (category) => {
    const allChecked = formData.allowed_events[category].events.every(event => event.checked);
    formData.allowed_events[category].events.forEach(event => {
        event.checked = !allChecked;
    });
};

// Toggle individual event
const toggleEvent = (category, eventIndex) => {
    formData.allowed_events[category].events[eventIndex].checked = 
        !formData.allowed_events[category].events[eventIndex].checked;
};

// Get selected events for API
const getSelectedEvents = () => {
    const selectedEvents = [];
    Object.keys(formData.allowed_events).forEach(category => {
        formData.allowed_events[category].events.forEach(event => {
            if (event.checked) {
                selectedEvents.push(event.event);
            }
        });
    });
    return selectedEvents;
};

// Check if all events in category are selected
const isAllSelected = (category) => {
    return formData.allowed_events[category].events.every(event => event.checked);
};

// Create webhook
const createWebhook = async () => {
    if (!formData.endpoint_url) {
        toast.error("Please enter an endpoint URL");
        return;
    }

    // Check if at least one event is selected
    const hasEvents = Object.values(formData.allowed_events).some(category => 
        category.events.some(event => event.checked)
    );

    if (!hasEvents) {
        toast.error("Please select at least one event");
        return;
    }

    try {
        loading.value = true;
        // Replace with actual API call
        const response = await fetch("/api/webhooks", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
            },
            body: JSON.stringify({
                endpoint_url: formData.endpoint_url,
                is_active: formData.is_active,
                allowed_events: getSelectedEvents()
            })
        });
        
        if (response.ok) {
            toast.success("Webhook created successfully");
            router.push({ name: "webhooks" });
        } else {
            throw new Error("Failed to create webhook");
        }
    } catch (error) {
        console.error("Error creating webhook:", error);
        toast.error("Error creating webhook");
    } finally {
        loading.value = false;
    }
};

// Cancel creation
const cancelCreation = () => {
    router.push({ name: "webhooks" });
};

// Initialize
onMounted(() => {
    // You can fetch any initial data here if needed
});
</script>
<template>
    <Layout>
        <Header />
        <AsideMenu />
        <main class="bg-white min-h-full">
            <section class="pl-[282px] pb-8">
              
                <div class="">
                    <div class="max-w-[1139px] pt-8 px-8 bg-white mx-auto">
                        <h2 class="text-3xl text-base-90">New Webhook</h2>

                    </div>
                   
                    <div class="border-t border-base-30 my-6"></div>
                </div>
                <div class="max-w-[1139px] mx-auto px-8">
                    <form @submit.prevent="createWebhook" class="space-y-6">
                        <div
                            class="flex flex-col tablet-md:items-center tablet-md:flex-row gap-4"
                        >
                            <div class="tablet-md:basis-[248px]">
                                <label
                                    class="text-sm font-semibold text-base-100 block"
                                    for="endpoint_url"
                                >
                                   Endpoint URL
                                   <span class="text-alert-red">*</span>
                                </label>
                            </div>
                            <div class="flex-1">
                                <Input
                                    v-model="formData.endpoint_url"
                                    id="endpoint_url"
                                    type="text"
                                    placeholder="Enter endpoint url"
                                    required
                                />
                            </div>
                        </div>
                        <div
                            class="flex flex-col tablet-md:items-start tablet-md:flex-row gap-4"
                        >
                            <div class="tablet-md:basis-[248px]">
                                <label
                                    class="text-sm font-semibold text-base-100 block"
                                    for="events"
                                >
                                  Choose events to send
                                  <span class="text-alert-red">*</span>
                                </label>
                            </div>
                            <div class="flex-1 border-base-30 border rounded-lg p-4 max-h-[370px] overflow-y-auto">
                                <ul class="space-y-4">
                                <li v-for="(category, key) in formData.allowed_events" :key="key">
                                    <CheckBox 
                                        :label="category.title" 
                                        :checked="isAllSelected(key)"
                                        @change="(checked) => toggleEventCategory(key)"
                                    />
                                    <ul class="space-y-2 ml-2 mt-2">
                                        <li v-for="(event, index) in category.events" :key="index">
                                            <CheckBox 
                                                :label="event.title" 
                                                :checked="event.checked"
                                                @change="(checked) => toggleEvent(key, index)"
                                            />
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                            </div>
                        </div>
                        <div
                            class="flex flex-col tablet-md:items-center tablet-md:flex-row gap-4"
                        >
                            <div class="tablet-md:basis-[248px]">
                                <label
                                    class="text-sm font-semibold text-base-100 block"
                                    for="is_active"
                                >
                                  Active
                                </label>
                            </div>
                            <div class="flex-1">
                               <SwitchToggle v-model="formData.is_active" />
                            </div>
                        </div>
                        <div class="border-t border-base-20"></div>
                        <div class="space-x-4">
                            <Button
                                type="submit"
                                :loading="loading"
                                classes="py-[11px] px-6 "
                            >
                               Create Webhook
                            </Button>
                            <Button
                                @click="cancelCreation"
                                classes="py-[11px] px-6 "
                                type="button"
                                variant="secondary"
                            >
                               Cancel
                            </Button>

                        </div>
                    </form>
                </div>
            </section>
        </main>
    </Layout>
</template>
