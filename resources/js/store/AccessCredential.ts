import { ref, onMounted } from "vue";
import { createToaster } from "@/toast";
import { defineStore} from "pinia";
import {
  getApiKeys,
  getAccessTypeLists,
  createApiKey,
  updateApiKey,
  deleteApiKey as deleteApiKeyService,
  generateApiSecret as generateApiSecretService,
  generateApiKeyAndSecret as generateApiKeyAndSecretService,
  changeApiKeyStatus as changeApiKeyStatusService,
} from "@/services/access-credentials";
import { useAuthStore } from "@/store/useAuthStore";
export const useAccessCredential = defineStore("accessCredential", () => {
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
  toggleApiKeyStatus: false,
});
const apiKeys = ref<Array<any>>([]);
const selectedApiKey = ref<any>(null);
const accessTypeLists = ref<Array<any>>([]);
const maxKeys = ref<number>(5);
const showDeleteModal = ref(false);
const itemToDelete = ref<any>(null);
const authStore = useAuthStore();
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

const cancelDelete = (): void => {
    showDeleteModal.value = false;
    itemToDelete.value = null;
};
const copyApiKey = async (apiKey: string) => {
    try {
        // Check if clipboard API is available
        if (navigator.clipboard && navigator.clipboard.writeText) {
            await navigator.clipboard.writeText(apiKey);
            toast.success("API Key copied to clipboard");
        } else {
            // Fallback for older browsers or non-secure contexts
            const textArea = document.createElement("textarea");
            textArea.value = apiKey;
            textArea.style.position = "fixed";
            textArea.style.left = "-999999px";
            textArea.style.top = "-999999px";
            document.body.appendChild(textArea);
            textArea.focus();
            textArea.select();
            
            try {
                document.execCommand("copy");
                toast.success("API Key copied to clipboard");
            } catch (err) {
                toast.error("Failed to copy API Key. Please copy it manually.");
            } finally {
                document.body.removeChild(textArea);
            }
        }
    } catch (error) {
        console.error("Error copying to clipboard:", error);
        toast.error("Failed to copy API Key. Please copy it manually.");
    }
};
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

const fetchApiKeysList = async () => {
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
};

function openDeleteModal(index: number) {
  itemToDelete.value = { index, item: apiKeys.value[index] };
  showDeleteModal.value = true;
}

async function handleDeleteApiKey() {
  if (!itemToDelete.value) return;
  
  const { index, item } = itemToDelete.value;
  const uuid = item.uuid;
  
  loadingEffect.value.deleteApiKey = true;
  try {
    const response = await deleteApiKeyService(uuid);
    if (response.status === 200) {
      apiKeys.value.splice(index, 1);
      toast.success("API Key deleted successfully");
      showDeleteModal.value = false;
      itemToDelete.value = null;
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

async function toggleApiKeyStatus(apiKey: any) {
  loadingEffect.value.toggleApiKeyStatus = true;
  try {
    await changeApiKeyStatusService(apiKey.uuid, { is_active: apiKey.is_active });
    toast.success(apiKey.is_active ? "API Key activated successfully." : "API Key deactivated successfully.");
  } catch (error) {
    console.error("Error updating API key status:", error);
    toast.error("Failed to update API key status.");
  } finally {
    loadingEffect.value.toggleApiKeyStatus = false;
  }
}

onMounted(async () => {
  await fetchAccessTypeListsData();
  await fetchApiKeysList();
});

return {
    showDeleteModal,
    showModal,
    isEditing,
    loadingEffect,
    apiKeys,
    selectedApiKey,
    accessTypeLists,
    maxKeys,
    formData,
    resetForm,
    copyApiKey,
    cancelDelete,
    openDeleteModal,
    handleGenerateApiSecret,
    handleGenerateApiKeyAndSecret,
    fetchApiKeysList,
    handleDeleteApiKey,
    handleEditApiKey,
    handleAddApiKey,
    handleSaveApiKey,
    isAllSelected,
    toggleEventCategory,
    toggleApiKeyStatus,
    toggleEvent,
    authStore
};
});
