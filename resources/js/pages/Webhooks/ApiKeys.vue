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
import Modal from "@/components/Modal.vue";
import { ref, reactive, onMounted } from "vue";
import CheckBox from "@/components/CheckBox.vue";
import Input from "@/components/Input.vue";
import { createToaster } from "@/toast";
import EmptyCase from "@/components/EmptyCase.vue";
import TableLoader from "@/components/TableLoader.vue";

const router = useRouter();
const toast = createToaster();

// State management
const showModal = ref(false);
const isEditing = ref(false);
const loading = ref(false);
const apiKeys = ref([]);
const selectedApiKey = ref(null);

// Form data
const formData = reactive({
    name: "",
    api_key: "",
    api_secret: "",
    access_type_lists: {
        booking: {
            title: "Booking Events",
            events: [
                { title: "View individual booking details", event: "booking.single", checked: false },
                { title: "View list of bookings", event: "booking.list", checked: false },
            ],
        },
        customer: {
            title: "Customer Events",
            events: [
                { title: "View individual customer details", event: "customer.single", checked: false },
                { title: "View list of customers", event: "customer.list", checked: false },
            ],
        },
        enquiry_forms: {
            title: "Enquiry Form Events",
            events: [
                { title: "View individual enquiry form details", event: "enquiry_forms.single", checked: false },
                { title: "View submissions for enquiry forms", event: "enquiry_forms.list_submissions", checked: false },
                { title: "View list of enquiry forms", event: "enquiry_forms.list_forms", checked: false },
            ],
        },
        tours: {
            title: "Tour Events",
            events: [
                { title: "View individual tour details", event: "tours.single", checked: false },
                { title: "View list of tours", event: "tours.list", checked: false },
            ],
        },
        payments: {
            title: "Payment Events",
            events: [
                { title: "View individual payment details", event: "payments.single", checked: false },
                { title: "View list of payments", event: "payments.list", checked: false },
            ],
        },
    },
    is_active: true
});

// Reset form
const resetForm = () => {
    formData.name = "";
    formData.api_key = "";
    formData.api_secret = "";
    formData.access_type_lists = {
        booking: {
            title: "Booking Events",
            events: [
                { title: "View individual booking details", event: "booking.single", checked: false },
                { title: "View list of bookings", event: "booking.list", checked: false },
            ],
        },
        customer: {
            title: "Customer Events",
            events: [
                { title: "View individual customer details", event: "customer.single", checked: false },
                { title: "View list of customers", event: "customer.list", checked: false },
            ],
        },
        enquiry_forms: {
            title: "Enquiry Form Events",
            events: [
                { title: "View individual enquiry form details", event: "enquiry_forms.single", checked: false },
                { title: "View submissions for enquiry forms", event: "enquiry_forms.list_submissions", checked: false },
                { title: "View list of enquiry forms", event: "enquiry_forms.list_forms", checked: false },
            ],
        },
        tours: {
            title: "Tour Events",
            events: [
                { title: "View individual tour details", event: "tours.single", checked: false },
                { title: "View list of tours", event: "tours.list", checked: false },
            ],
        },
        payments: {
            title: "Payment Events",
            events: [
                { title: "View individual payment details", event: "payments.single", checked: false },
                { title: "View list of payments", event: "payments.list", checked: false },
            ],
        },
    };
    formData.is_active = true;
    isEditing.value = false;
    selectedApiKey.value = null;
};



// Generate API Secret
const generateApiSecret = async () => {
    try {
        loading.value = true;
        const response = await fetch("/api/v1/api-access-credentials/generate-secret", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
            }
        });
        
        if (response.ok) {
            const data = await response.json();
            formData.api_secret = data.api_secret;
            toast.success("API Secret generated successfully");
        } else {
            throw new Error("Failed to generate API secret");
        }
    } catch (error) {
        console.error("Error generating API secret:", error);
        toast.error("Error generating API secret");
    } finally {
        loading.value = false;
    }
};

// Fetch API Keys
const fetchApiKeys = async () => {
    try {
        loading.value = true;
        // Replace with actual API call
        const response = await fetch("/api/v1/api-access-credentials");
        const data = await response.json();
        apiKeys.value = data.data || [];
    } catch (error) {
        console.error("Error fetching API keys:", error);
        toast.error("Error fetching API keys");
    } finally {
        loading.value = false;
    }
};

// Create API Key
const createApiKey = async () => {
    try {
        loading.value = true;
        // Replace with actual API call
        const response = await fetch("/api/v1/api-access-credentials", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
            },
            body: JSON.stringify({
                name: formData.name,
                api_key: formData.api_key,
                api_secret: formData.api_secret,
                allowed_events: getSelectedEvents(),
                is_active: formData.is_active
            })
        });
        
        if (response.ok) {
            toast.success("API Key created successfully");
            showModal.value = false;
            resetForm();
            await fetchApiKeys();
        } else {
            throw new Error("Failed to create API key");
        }
    } catch (error) {
        console.error("Error creating API key:", error);
        toast.error("Error creating API key");
    } finally {
        loading.value = false;
    }
};

// Update API Key
const updateApiKey = async () => {
    try {
        loading.value = true;
        // Replace with actual API call
        const response = await fetch(`/api/v1/api-access-credentials/${selectedApiKey.value.id}`, {
            method: "PUT",
            headers: {
                "Content-Type": "application/json",
            },
            body: JSON.stringify({
                name: formData.name,
                api_key: formData.api_key,
                api_secret: formData.api_secret,
                allowed_events: getSelectedEvents(),
                is_active: formData.is_active
            })
        });
        
        if (response.ok) {
            toast.success("API Key updated successfully");
            showModal.value = false;
            resetForm();
            await fetchApiKeys();
        } else {
            throw new Error("Failed to update API key");
        }
    } catch (error) {
        console.error("Error updating API key:", error);
        toast.error("Error updating API key");
    } finally {
        loading.value = false;
    }
};

// Delete API Key
const deleteApiKey = async (id) => {
    if (!confirm("Are you sure you want to delete this API key?")) {
        return;
    }
    
    try {
        loading.value = true;
        // Replace with actual API call
        const response = await fetch(`/api/v1/api-access-credentials/${id}`, {
            method: "DELETE"
        });
        
        if (response.ok) {
            toast.success("API Key deleted successfully");
            await fetchApiKeys();
        } else {
            throw new Error("Failed to delete API key");
        }
    } catch (error) {
        console.error("Error deleting API key:", error);
        toast.error("Error deleting API key");
    } finally {
        loading.value = false;
    }
};

// Edit API Key
const editApiKey = (apiKey) => {
    selectedApiKey.value = apiKey;
    isEditing.value = true;
    formData.name = apiKey.name;
    formData.api_key = apiKey.api_key;
    formData.api_secret = apiKey.api_secret;
    formData.access_type_lists = apiKey.access_type_lists || {
        booking: {
            title: "Booking Events",
            events: [
                { title: "View individual booking details", event: "booking.single", checked: false },
                { title: "View list of bookings", event: "booking.list", checked: false },
            ],
        },
        customer: {
            title: "Customer Events",
            events: [
                { title: "View individual customer details", event: "customer.single", checked: false },
                { title: "View list of customers", event: "customer.list", checked: false },
            ],
        },
        enquiry_forms: {
            title: "Enquiry Form Events",
            events: [
                { title: "View individual enquiry form details", event: "enquiry_forms.single", checked: false },
                { title: "View submissions for enquiry forms", event: "enquiry_forms.list_submissions", checked: false },
                { title: "View list of enquiry forms", event: "enquiry_forms.list_forms", checked: false },
            ],
        },
        tours: {
            title: "Tour Events",
            events: [
                { title: "View individual tour details", event: "tours.single", checked: false },
                { title: "View list of tours", event: "tours.list", checked: false },
            ],
        },
        payments: {
            title: "Payment Events",
            events: [
                { title: "View individual payment details", event: "payments.single", checked: false },
                { title: "View list of payments", event: "payments.list", checked: false },
            ],
        },
    };
    formData.is_active = apiKey.is_active;
    showModal.value = true;
};

// Add new API Key
const addApiKey = () => {
    resetForm();
    showModal.value = true;
};

// Save API Key (create or update)
const saveApiKey = () => {
    if (isEditing.value) {
        updateApiKey();
    } else {
        createApiKey();
    }
};

// Toggle event category
const toggleEventCategory = (category) => {
    const allChecked = formData.access_type_lists[category].events.every(event => event.checked);
    formData.access_type_lists[category].events.forEach(event => {
        event.checked = !allChecked;
    });
};

// Toggle individual event
const toggleEvent = (category, eventIndex) => {
    formData.access_type_lists[category].events[eventIndex].checked = 
        !formData.access_type_lists[category].events[eventIndex].checked;
};

// Check if all events in category are selected
const isAllSelected = (category) => {
    return formData.access_type_lists[category].events.every(event => event.checked);
};

// Get selected events for API
const getSelectedEvents = () => {
    const selectedEvents = [];
    Object.keys(formData.access_type_lists).forEach(category => {
        formData.access_type_lists[category].events.forEach(event => {
            if (event.checked) {
                selectedEvents.push(event.event);
            }
        });
    });
    return selectedEvents;
};

// Initialize
onMounted(() => {
    fetchApiKeys();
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
                        <h2 class="text-3xl text-base-90">API Keys</h2>
                      
                    </div>
                    <div class="space-y-6">
                  
                        <Button
                            classes="py-[11px] gap-2 inline-flex  px-6  text-sm"
                            @click="addApiKey"
                        >
                            <span class="inline-flex">
                                <AddSvg />
                            </span>
                            Add API Key
                        </Button>
                      
                    </div>
                </div>

                <div class="border-t border-base-20 my-6"></div>

                <div
                    class="text-left bg-white border border-base-20 rounded-lg small-v-scroll max-[1366px]:overflow-x-auto max-[1366px]:overflow-y-hidden mt-4"
                >
                
                    <TableLoader v-if="loading" />
                
                    <EmptyCase v-else-if="apiKeys.length === 0"
                        :title="'No API Keys found'"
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
                                    class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-sm text-center"
                                >
                                    Status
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
                                v-for="apiKey in apiKeys"
                                :key="apiKey.id"
                            >
                                <tr
                                    class="odd:bg-base-150 rounded-2xl border-b even:bg-base-10 border-base-20 last:border-b-0"
                                >
                                <td class="px-6 py-4 text-sm text-base-70">
                                        <span class="whitespace-nowrap">
                                            {{ apiKey.id }}
                                        </span>
                                    </td>
                                    <td
                                        class="px-6 py-4 tablet-md:min-w-[500px] tablet-md:max-w-[400px] relative font-medium text-sm text-base-100 text-left align-middle"
                                    >
                                        <span class="inline-block">
                                            <span class="hover:text-primary-100 cursor-pointer">
                                                {{ apiKey.name }}
                                            </span>
                                        </span>
                                    </td>

                                    
                                    <td class="px-6 py-4 text-center">
                                            <span
                                                v-if="apiKey.is_active"
                                                class="inline-block text-xs font-medium px-3 py-0.5 rounded-2xl capitalize text-alert-green bg-[#E6F5EE]"
                                                >Active</span
                                            >
                                            <span
                                                v-else
                                                class="inline-block text-xs text-[#F79009] font-medium px-3 py-0.5 rounded-2xl capitalize bg-[#FFF6EB]"
                                                >Inactive</span
                                            >
                                        </td>
                                

                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="space-x-4">
                                            <span
                                                @click="editApiKey(apiKey)"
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
                                                @click="deleteApiKey(apiKey.id)"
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
        <Modal
            v-if="showModal"
            :max-height="'max-height-auto'"
            :smallPadding="true"
            :title="isEditing ? 'Edit API Key' : 'Add API Key'"
            class="!z-[9999999]"
            @close-modal="showModal = false"
        >
        <div class="border-b border-base-30 my-4"></div>
        <form @submit.prevent="saveApiKey" class="space-y-6">
                    <!-- field -->
                    <div class="flex flex-col tablet-md:flex-row gap-4">
                        <div
                            class="basis-[248px] inline-flex items-center gap-1.5"
                        >
                            <label
                                class="text-sm font-semibold text-base-100"
                                for="api_key_name"
                            >
                                API Key Name
                                <span class="text-alert-red">*</span>
                            </label>
                        </div>
                        <div class="flex-1">
                            <Input
                                v-model="formData.name"
                                id="api_key_name"
                                class="w-full"
                                placeholder="Enter API key name"
                                type="text"
                                required
                            />
                        </div>
                    </div>
                    <!-- field -->
                    <div class="flex flex-col tablet-md:flex-row gap-4">
                        <div
                            class="basis-[248px] inline-flex items-start gap-1.5"
                        >
                            <label
                                class="text-sm font-semibold text-base-100"
                                for="access_type"
                            >
                               Type of Access
                            </label>
                        </div>
                        <div class="flex-1 border-base-30 border rounded-lg p-4 max-h-[370px] overflow-y-auto">
                            <ul class="space-y-4">
                                <li v-for="(category, key) in formData.access_type_lists" :key="key">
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
                 
                    <div class="flex flex-col tablet-md:flex-row gap-4">
                        <div
                            class="basis-[248px] inline-flex items-center gap-1.5"
                        >
                            <label
                                class="text-sm font-semibold text-base-100"
                                for="api_key"
                            >
                            API Key 
                                <span class="text-alert-red">*</span>
                            </label>
                        </div>
                        <div class="flex-1 ">
                            <Input
                                v-model="formData.api_key"
                                id="api_key"
                                class="w-full bg-base-10"
                                placeholder="API Key"
                                type="text"
                                required
                                readonly
                            />
                           
                        </div>
                    </div>
                    <div class="flex flex-col tablet-md:flex-row gap-4">
                        <div
                            class="basis-[248px] inline-flex items-center gap-1.5"
                        >
                            <label
                                class="text-sm font-semibold text-base-100"
                                for="api_secret"
                            >
                            API Secret
                                <span class="text-alert-red">*</span>
                            </label>
                        </div>
                        <div class="flex-1 flex flex-row relative">
                            <Input
                                v-model="formData.api_secret"
                                id="api_secret"
                                class="w-full rounded-r-none bg-base-10 pr-[128px]"
                                placeholder="API Secret"
                                type="text"
                                required
                                readonly
                            />
                            <Button
                                @click="generateApiSecret"
                                class=" rounded-l-none absolute right-0 top-0 bottom-0"
                                type="button"
                            >
                                Generate 
                            </Button>
                        </div>
                    </div>
                    
                    <div class="border-b border-base-30"></div>
                    <div class="flex gap-3">
                        <Button
                            :disabled="loading"
                            class="px-6 py-2 flex items-center gap-1"
                            type="submit"
                        >
                            <span v-if="loading" class="animate-spin rounded-full h-4 w-4 border-b-2 border-white"></span>
                            {{ isEditing ? 'Update' : 'Save' }}
                        </Button>
                      
                    </div>
                </form>
    </Modal>
    </Layout>
</template>
