<script setup lang="ts">
import Layout from "@/layouts/Layout.vue";
import Header from "@/components/Header.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Button from "@/components/Button.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import EditSvg from "@/svgs/EditSvg.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import { useRouter } from "vue-router";
import Modal from "@/components/Modal.vue";
import { ref, onMounted } from "vue";
import CheckBox from "@/components/CheckBox.vue";
import Input from "@/components/Input.vue";
import { createToaster } from "@/toast";
import EmptyCase from "@/components/EmptyCase.vue";
import TableLoader from "@/components/TableLoader.vue";
import {
  getApiKeys,
  getAccessTypeLists,
  createApiKey,
  updateApiKey,
  deleteApiKey as deleteApiKeyService,
  generateApiSecret as generateApiSecretService,
  generateApiKeyAndSecret as generateApiKeyAndSecretService,
} from "@/services/access-credentials";

const router = useRouter();
const toast = createToaster();

const showModal = ref(false);
const isEditing = ref(false);
const loadingEffect = ref({
  generateApiKeyAndSecret: false,
  generateApiSecret: false,
  createApiKey: false,
  updateApiKey: false,
  deleteApiKey: false,
  fetchApiKeys: false,
  fetchAccessTypeLists: false,
});
const apiKeys = ref<any[]>([]);
const selectedApiKey = ref<any>(null);
const accessTypeLists = ref<any[]>([]);
const maxKeys = ref<number>(5);

const formData = ref({
  name: "",
  api_key: "",
  api_secret: "",
  access_type: [],
  is_active: true,
});

function resetForm() {
  formData.value = {
    name: "",
    api_key: "",
    api_secret: "",
    access_type: [],
    is_active: true,
  };
  isEditing.value = false;
  selectedApiKey.value = null;
}

async function handleGenerateApiSecret() {
  loadingEffect.value.generateApiSecret = true;
  try {
    const { data } = await generateApiSecretService();
    formData.value.api_secret = data.data;
  } catch (error) {
    console.error("Error generating API secret:", error);
    toast.error("Error generating API secret");
  } finally {
    loadingEffect.value.generateApiSecret = false;
  }
}

async function handleGenerateApiKeyAndSecret() {
  loadingEffect.value.generateApiKeyAndSecret = true;
  try {
    const { data } = await generateApiKeyAndSecretService();
    formData.value.api_key = data.data.api_key;
    formData.value.api_secret = data.data.api_secret;
  } catch (error) {
    console.error("Error generating API key and secret:", error);
    toast.error("Error generating API key and secret");
  } finally {
    loadingEffect.value.generateApiKeyAndSecret = false;
  }
}

async function fetchApiKeysList() {
  loadingEffect.value.fetchApiKeys = true;
  try {
    const { data } = await getApiKeys();
    apiKeys.value = data.data || [];
  } catch (error) {
    console.error("Error fetching API keys:", error);
    toast.error("Error fetching API keys");
  } finally {
    loadingEffect.value.fetchApiKeys = false;
  }
}

async function handleDeleteApiKey(index: number) {
  const uuid = apiKeys.value[index].uuid;
  if (!confirm(`Are you sure you want to delete this ${apiKeys.value[index].name} API key?`)) return;
  loadingEffect.value.deleteApiKey = true;
  try {
    const response = await deleteApiKeyService(uuid);
    if (response.status === 200) {
      apiKeys.value.splice(index, 1);
      toast.success("API Key deleted successfully");
    } else {
      throw new Error("Failed to delete API key");
    }
  } catch (error) {
    console.error("Error deleting API key:", error);
    toast.error("Error deleting API key");
  } finally {
    loadingEffect.value.deleteApiKey = false;
  }
}

function handleEditApiKey(apiKey: any) {
  selectedApiKey.value = apiKey;
  isEditing.value = true;
  formData.value = {
    name: apiKey.name || "",
    api_key: apiKey.api_key || "",
    api_secret: apiKey.api_secret || "",
    access_type: Array.isArray(apiKey.access_type) ? [...apiKey.access_type] : [],
    is_active: apiKey.is_active ?? true,
  };
  showModal.value = true;
}

function handleAddApiKey() {
  resetForm();
  handleGenerateApiKeyAndSecret();
  showModal.value = true;
}

async function handleSaveApiKey() {
  if (!formData.value.name || !formData.value.api_key || !formData.value.api_secret) {
    toast.error("Please enter API key name, API key and API secret");
    return;
  }

  loadingEffect.value.createApiKey = true;
  try {
    let response;
    if (isEditing.value && selectedApiKey.value?.uuid) {
      response = await updateApiKey(selectedApiKey.value.uuid, formData.value);
    } else {
      response = await createApiKey(formData.value);
    }

    if (response.status === 419) {
      toast.error("Session expired or CSRF token missing. Please refresh the page and try again.");
      return;
    }

    if (response.status === 200) {
      toast.success(isEditing.value ? "API Key updated successfully" : "API Key created successfully");
      await fetchApiKeysList();
      showModal.value = false;
    } else {
      let errorMsg = isEditing.value ? "Failed to update API key" : "Failed to create API key";
      try {
        const errorData = response.data;
        if (errorData && errorData.message) errorMsg = errorData.message;
      } catch {}
      throw new Error(errorMsg);
    }
  } catch (error) {
    console.error(isEditing.value ? "Error updating API key:" : "Error creating API key:", error);
    toast.error(isEditing.value ? "Error updating API key" : "Error creating API key");
  } finally {
    loadingEffect.value.createApiKey = false;
  }
}

function toggleEventCategory(categoryIdx: number) {
  const events = accessTypeLists.value[categoryIdx]?.events?.map((event: any) => event.event) || [];
  const allSelected = events.every((event: string) => formData.value.access_type.includes(event));
  if (allSelected) {
    formData.value.access_type = formData.value.access_type.filter((event: string) => !events.includes(event));
  } else {
    formData.value.access_type = Array.from(new Set([...formData.value.access_type, ...events]));
  }
}

function toggleEvent(categoryIdx: number, eventIdx: number) {
  const eventKey = accessTypeLists.value[categoryIdx]?.events?.[eventIdx]?.event;
  if (!eventKey) return;
  const idx = formData.value.access_type.indexOf(eventKey);
  if (idx !== -1) {
    formData.value.access_type.splice(idx, 1);
  } else {
    formData.value.access_type.push(eventKey);
  }
}

function isAllSelected(categoryIdx: number) {
  const events = accessTypeLists.value[categoryIdx]?.events || [];
  return events.length > 0 && events.every((event: any) =>
    formData.value.access_type.includes(event.event)
  );
}

async function fetchAccessTypeListsData() {
  loadingEffect.value.fetchAccessTypeLists = true;
  try {
    const { data } = await getAccessTypeLists();
    accessTypeLists.value = data.data.lists || [];
    maxKeys.value = data.data.max_keys || 5;
  } catch (error) {
    console.error("Error fetching access type lists:", error);
  } finally {
    loadingEffect.value.fetchAccessTypeLists = false;
  }
}

onMounted(async () => {
  await fetchAccessTypeListsData();
  await fetchApiKeysList();
});
</script>

<template>
  <Layout>
    <Header />
    <AsideMenu />
    <main class="pl-[282px] bg-white min-h-[calc(100vh_-_80px)] overflow-hidden">
      <section class="max-w-[1139px] p-8 pr-16 laptop-md:pr-[80px] bg-white mx-auto">
        <div class="flex justify-between items-center gap-8">
          <div>
            <h2 class="text-3xl text-base-90">API Keys</h2>
          </div>
          <div>
            <Button
              classes="py-[11px] gap-2 inline-flex px-6 text-sm"
              @click="handleAddApiKey"
              :disabled="loadingEffect.generateApiKeyAndSecret || apiKeys.length >= maxKeys"
            >
              <span class="inline-flex">
                <AddSvg />
              </span>
              {{ loadingEffect.generateApiKeyAndSecret ? 'Generating...' : 'Add API Key' }}
            </Button>
          </div>
        </div>

        <div class="border-t border-base-20 my-6"></div>

        <div class="text-left bg-white border border-base-20 rounded-lg small-v-scroll max-[1366px]:overflow-x-auto max-[1366px]:overflow-y-hidden mt-4">
          <TableLoader v-if="loadingEffect.fetchApiKeys" />
          <EmptyCase v-else-if="apiKeys.length === 0" :title="'No API Keys found'" />
          <table v-else class="w-full rounded-lg">
            <thead>
              <tr class="rounded-t-2xl bg-base-10">
                <th class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-sm text-left">S.N.</th>
                <th class="px-6 py-3 border-b border-base-20 text-base-70 text-left font-medium text-sm">
                  <span>Title</span>
                </th>
                <th class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-sm text-center">Status</th>
                <th class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-sm">Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr
                v-for="(apiKey, index) in apiKeys"
                :key="apiKey.uuid"
                class="odd:bg-base-150 rounded-2xl border-b even:bg-base-10 border-base-20 last:border-b-0"
              >
                <td class="px-6 py-4 text-sm text-base-70">
                  <span class="whitespace-nowrap">{{ index + 1 }}</span>
                </td>
                <td class="px-6 py-4 tablet-md:min-w-[500px] tablet-md:max-w-[400px] relative font-medium text-sm text-base-100 text-left align-middle">
                  <span class="inline-block">
                    <span class="hover:text-primary-100 cursor-pointer">{{ apiKey.name }}</span>
                  </span>
                </td>
                <td class="px-6 py-4 text-center">
                  <span
                    v-if="apiKey.is_active"
                    class="inline-block text-xs font-medium px-3 py-0.5 rounded-2xl capitalize text-alert-green bg-[#E6F5EE]"
                  >Active</span>
                  <span
                    v-else
                    class="inline-block text-xs text-[#F79009] font-medium px-3 py-0.5 rounded-2xl capitalize bg-[#FFF6EB]"
                  >Inactive</span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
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
                      @click="handleDeleteApiKey(index)"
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
            <label class="text-sm font-semibold text-base-100" for="api_key_name">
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
            <label class="text-sm font-semibold text-base-100" for="access_type">
              Type of Access
            </label>
          </div>
          <div class="flex-1 border-base-30 border rounded-lg p-4 max-h-[370px] overflow-y-auto">
            <ul class="space-y-4">
              <li v-for="(category, key) in accessTypeLists" :key="key">
                <CheckBox
                  :label="category.title"
                  :checked="isAllSelected(key)"
                  @change="() => toggleEventCategory(key)"
                />
                <ul class="space-y-2 ml-2 mt-2">
                  <li v-for="(event, index) in category.events" :key="index">
                    <CheckBox
                      :label="event.title"
                      :checked="formData.access_type.includes(event.event)"
                      @change="() => toggleEvent(key, index)"
                    />
                  </li>
                </ul>
              </li>
            </ul>
          </div>
        </div>
        <div class="flex flex-col tablet-md:flex-row gap-4">
          <div class="basis-[248px] inline-flex items-center gap-1.5">
            <label class="text-sm font-semibold text-base-100" for="api_key">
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
          </div>
        </div>
        <div class="flex flex-col tablet-md:flex-row gap-4">
          <div class="basis-[248px] inline-flex items-center gap-1.5">
            <label class="text-sm font-semibold text-base-100" for="api_secret">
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
              @click="handleGenerateApiSecret"
              class="rounded-l-none absolute right-0 top-0 bottom-0"
              type="button"
            >
              Generate
            </Button>
          </div>
        </div>
        <div class="border-b border-base-30"></div>
        <div class="flex gap-3">
          <Button
            :disabled="loadingEffect.createApiKey || loadingEffect.updateApiKey"
            class="px-6 py-2 flex items-center gap-1"
            type="submit"
          >
            <span
              v-if="loadingEffect.createApiKey || loadingEffect.updateApiKey"
              class="animate-spin rounded-full h-4 w-4 border-b-2 border-white"
            ></span>
            {{ isEditing ? 'Update' : 'Save' }}
          </Button>
        </div>
      </form>
    </Modal>
  </Layout>
</template>
