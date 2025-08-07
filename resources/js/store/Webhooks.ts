
import { useRouter } from "vue-router";
import { ref, onMounted } from "vue";
import { createToaster } from "@/toast";
import { defineStore } from "pinia";
import {
  getWebhooks,
  updateWebhook,
  deleteWebhook as deleteWebhookService,
  changeWebhookStatus,
} from "@/services/webhooks";

export const useWebhooks = defineStore("webhooks", () => {
const router = useRouter();
const toast = createToaster();

const loading = ref({
  fetchWebhooks: false,
  deleteWebhook: false,
  toggleWebhookStatus: false,
});
const webhooks = ref<any[]>([]);
const showDeleteModal = ref(false);
const selectedWebhookIndex = ref<number | null>(null);

const fetchWebhooks = async () => {
  loading.value.fetchWebhooks = true;
  try {
    const { data } = await getWebhooks();
    webhooks.value = data?.data || [];
  } catch (error) {
    console.error("Error fetching webhooks:", error);
    toast.error("Failed to fetch webhooks.");
  } finally {
    loading.value.fetchWebhooks = false;
  }
};

const openDeleteModal = (idx: number) => {
  selectedWebhookIndex.value = idx;
  showDeleteModal.value = true;
};

const cancelDelete = () => {
  showDeleteModal.value = false;
  selectedWebhookIndex.value = null;
};

const deleteWebhook = async () => {
  if (selectedWebhookIndex.value === null) return;
  
  loading.value.deleteWebhook = true;
  try {
    const webhook = webhooks.value[selectedWebhookIndex.value];
    const response = await deleteWebhookService(webhook.code);
    webhooks.value.splice(selectedWebhookIndex.value, 1);
    toast.success(response?.data?.message || "Webhook deleted successfully.");
    showDeleteModal.value = false;
    selectedWebhookIndex.value = null;
  } catch (error: any) {
    console.error("Error deleting webhook:", error);
    toast.error(error?.response?.data?.message || "Failed to delete webhook.");
  } finally {
    loading.value.deleteWebhook = false;
  }
};

const toggleWebhookStatus = async (webhook: any) => {
  loading.value.toggleWebhookStatus = true;
  try {
    await changeWebhookStatus(webhook.code, { is_active: !webhook.is_active });
    webhook.is_active = !webhook.is_active;
    toast.success(webhook.is_active ? "Webhook activated successfully." : "Webhook deactivated successfully.");
  } catch (error) {
    console.error("Error updating webhook status:", error);
    toast.error("Failed to update webhook status.");
  } finally {
    loading.value.toggleWebhookStatus = false;
  }
};

const editWebhook = (code: string) => {
  router.push({ name: "edit-webhook", params: { code: code } });
};

const addNewWebhook = () => {
  router.push({ name: "create-webhook" });
};

onMounted(fetchWebhooks);

return {
  webhooks,
  loading,
  showDeleteModal,
  selectedWebhookIndex,
  fetchWebhooks,
  openDeleteModal,
  cancelDelete,
  deleteWebhook,
  toggleWebhookStatus,
  addNewWebhook,
  editWebhook,
};
});