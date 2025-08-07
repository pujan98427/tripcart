<script setup >
import Layout from "@/layouts/Layout.vue";
import Header from "@/components/Header.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Button from "@/components/Button.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import EditSvg from "@/svgs/EditSvg.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import Modal from "@/components/Modal.vue";
import CheckBox from "@/components/CheckBox.vue";
import Input from "@/components/Input.vue";
import { useAccessCredential } from "@/store/AccessCredential";
import EmptyCase from "@/components/EmptyCase.vue";
import TableLoader from "@/components/TableLoader.vue";
import { storeToRefs } from "pinia";
import DeleteModal from "@/components/DeleteModal.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import PaymentUpgradeAlert from "@/components/PaymentUpgradeAlert.vue";


const store = useAccessCredential();
const {
    accessTypeLists,
    formData,
    isEditing,
    loadingEffect,
    apiKeys,
    maxKeys,
    showModal,
    showDeleteModal,
} = storeToRefs(store);

const authStore = store.authStore;

const {
    handleAddApiKey,
    handleSaveApiKey,
    handleGenerateApiSecret,
    openDeleteModal,
    handleDeleteApiKey,
    handleEditApiKey,
    copyApiKey,
    isAllSelected,
    cancelDelete,
    toggleEventCategory,
    toggleEvent,
    toggleApiKeyStatus,
} = store;
</script>

<template>
    <Layout>
        <Header />
        <AsideMenu />
        <main
            class="pl-[282px]  bg-white min-h-[calc(100vh_-_80px)] overflow-hidden"
        >
            <section
                class="max-w-[1139px] relative p-8 pr-16 laptop-md:pr-[80px] bg-white mx-auto"
            >
                <div class="flex justify-between items-center gap-8">
                    <div>
                        <h2 class="text-3xl text-base-90">API Keys</h2>
                    </div>
                    <div>
                        <Button
                            classes="py-[11px] gap-2 inline-flex px-6 text-sm"
                            @click="handleAddApiKey"
                            :disabled="
                                loadingEffect.generateApiKeyAndSecret ||
                                apiKeys.length >= maxKeys
                            "
                        >
                            <span class="inline-flex">
                                <AddSvg />
                            </span>
                            {{
                                loadingEffect.generateApiKeyAndSecret
                                    ? "Generating..."
                                    : "Add API Key"
                            }}
                        </Button>
                    </div>
                </div>

                <div class="border-t border-base-20 my-6"></div>

                <div
                    class="text-left bg-white border border-base-20 rounded-lg small-v-scroll max-[1366px]:overflow-x-auto max-[1366px]:overflow-y-hidden mt-4"
                >
                 
                    <TableLoader v-if="loadingEffect.fetchApiKeys" />
                    <EmptyCase
                        v-else-if="apiKeys.length === 0"
                        :title="'No API Keys found'"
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
                                    <span>Title</span>
                                </th>
                                <th
                                    class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-sm text-center"
                                >
                                    Status
                                </th>
                                <th
                                    class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-center text-sm"
                                >
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody v-if="apiKeys?.length">
                            <tr
                                v-for="(apiKey, index) in apiKeys"
                                :key="apiKey.uuid"
                                class="odd:bg-base-150 rounded-2xl border-b  even:bg-base-10 border-base-20 last:border-b-0"
                            >
                                <td class="pl-6 py-4 text-sm  text-base-70">
                                    <span class="whitespace-nowrap">{{
                                        index + 1
                                    }}</span>
                                </td>
                                <td
                                    class="px-6 py-4 tablet-md:min-w-[500px] tablet-md:max-w-[400px] relative font-medium text-sm text-base-100 text-left align-middle"
                                >
                                    <span class="inline-block"  @click="handleEditApiKey(apiKey)">
                                        <span
                                            class="hover:text-primary-100 cursor-pointer"
                                            >{{ apiKey.name }}</span
                                        >
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-center">
                                  
                                    <SwitchToggle v-model="apiKey.is_active" :disabled="loadingEffect.toggleApiKeyStatus" @update:model-value="
                                            toggleApiKeyStatus(apiKey)
                                        "/>
                              
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-center">
                                    <span class="space-x-4">
                                       
                                        <span
                                            @click="handleEditApiKey(apiKey)"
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
                                            @click="openDeleteModal(index)"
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
                    v-if="!authStore.user.plansAndUsages.access_credentials"
                    :padding="true"
                    :buttonLabel="'Upgrade Now'"
                    class="mt-24"
                    >
                    API Keys feature is not available in your current plan. Upgrade
                    your plan to use this feature.
                    </PaymentUpgradeAlert
                    >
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
            <form @submit.prevent="handleSaveApiKey" class="space-y-6">
                <div class="flex flex-col tablet-md:flex-row gap-4">
                    <div class="basis-[248px] inline-flex items-center gap-1.5">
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
                <div class="flex flex-col tablet-md:flex-row gap-4">
                    <div class="basis-[248px] inline-flex items-start gap-1.5">
                        <label
                            class="text-sm font-semibold text-base-100"
                            for="access_type"
                        >
                            Type of Access
                        </label>
                    </div>
                    <div
                        class="flex-1 border-base-30 border rounded-lg p-4 max-h-[370px] overflow-y-auto"
                    >
                        <ul class="space-y-4">
                            <li
                                v-for="(category, key) in accessTypeLists"
                                :key="key"
                            >
                                <CheckBox
                                    :label="category.title"
                                    :checked="isAllSelected(key)"
                                    @change="() => toggleEventCategory(key)"
                                />
                                <ul class="space-y-2 ml-8 mt-2">
                                    <li
                                        v-for="(
                                            event, index
                                        ) in category.events"
                                        :key="index"
                                    >
                                        <CheckBox
                                            :label="event.title"
                                            :checked="
                                                formData.access_type.includes(
                                                    event.event,
                                                )
                                            "
                                            @change="
                                                () => toggleEvent(key, index)
                                            "
                                        />
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="flex flex-col tablet-md:flex-row gap-4">
                    <div class="basis-[248px] inline-flex items-center gap-1.5">
                        <label
                            class="text-sm font-semibold text-base-100"
                            for="api_key"
                        >
                            API Key
                            <span class="text-alert-red">*</span>
                        </label>
                    </div>
                    <div class="flex-1">
                        <Input
                            v-model="formData.api_key"
                            id="api_key"
                            class="w-full bg-base-10"
                            placeholder="API Key"
                            type="text"
                            required
                            readonly
                        />
                        <p class="text-xs mt-2 text-base-50">Click <span @click="copyApiKey(formData.api_key)" class="cursor-pointer underline-offset-4 font-medium hover:underline-offset-[6px] underline text-primary-100 hover:text-primary-100/90">here</span> to copy the API Key to your clipboard</p>
                    </div>
                </div>
                <div class="flex flex-col tablet-md:flex-row gap-4">
                    <div class="basis-[248px] inline-flex items-center gap-1.5">
                        <label
                            class="text-sm font-semibold text-base-100"
                            for="api_secret"
                        >
                            API Secret
                            <span class="text-alert-red">*</span>
                        </label>
                    </div>
                    <div class="flex-1">
                        <div class="flex- flex flex-row relative">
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
                                @click="handleGenerateApiSecret"
                                class="rounded-l-none absolute right-0 top-0 bottom-0"
                                type="button"
                            >
                                Generate
                            </Button>
                        </div>

                        <p class="text-xs mt-2 text-base-50">Click <span @click="copyApiKey(formData.api_secret)" class="cursor-pointer underline-offset-4 font-medium hover:underline-offset-[6px] underline text-primary-100 hover:text-primary-100/90">here</span> to copy the API Secret to your clipboard</p>
                    </div>
                </div>
                <div class="flex flex-col tablet-md:flex-row gap-4">
                    <div class="basis-[248px] inline-flex items-center gap-1.5">
                        <label
                            class="text-sm font-semibold text-base-100"
                            for="is_active"
                        >
                            Active
                        </label>
                    </div>
                    <div class="flex-1">
                        <SwitchToggle v-model="formData.is_active" />

                    </div>
                </div>
                <div class="border-b border-base-30"></div>
                <div class="flex gap-3">
                    <Button
                        :disabled="
                            loadingEffect.createApiKey ||
                            loadingEffect.updateApiKey
                        "
                        class="px-6 py-2 flex items-center gap-1"
                        type="submit"
                    >
                        <span
                            v-if="
                                loadingEffect.createApiKey ||
                                loadingEffect.updateApiKey
                            "
                            class="animate-spin rounded-full h-4 w-4 border-b-2 border-white"
                        ></span>
                        {{ isEditing ? "Update" : "Save" }}
                    </Button>
                </div>
            </form>
        </Modal>
        <DeleteModal
            v-if="showDeleteModal"
            :submitting="loadingEffect.deleteApiKey"
            title="Delete API Key"
            @confirmDelete="handleDeleteApiKey"
            @cancelDelete="cancelDelete"
        />
    </Layout>
</template>
