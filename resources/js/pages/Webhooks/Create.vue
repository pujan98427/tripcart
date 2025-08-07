<script setup lang="ts">
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
import CheckBox from "@/components/CheckBox.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import { ref, onMounted } from "vue";
import { useRouter } from "vue-router";
import { createToaster } from "@/toast";
import { createWebhook as createWebhookService, getAccessTypeLists, updateWebhook, getWebhook } from "@/services/webhooks";
import { useRoute } from "vue-router";
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";

const router = useRouter();
const route = useRoute();
const toast = createToaster();

const loading = ref({
  createWebhook: false,
  fetchAccessTypeLists: false,
});

const formData = ref<{
  code: string;
  url: string;
  access_type: string[];
  is_active: boolean;
}>({
  code: "",
  url: "",
  access_type: [],
  is_active: true,
});

const accessTypeLists = ref<any[]>([]);
const maxKeys = ref<number>(25);

/**
 * Toggle all events in a category.
 */
function toggleEventCategory(categoryIdx: number) {
  const events = accessTypeLists.value[categoryIdx]?.events?.map((event: any) => event.event) || [];
  const allSelected = events.length > 0 && events.every((event: string) => formData.value.access_type.includes(event));
  if (allSelected) {
    formData.value.access_type = formData.value.access_type.filter((event: string) => !events.includes(event));
  } else {
    formData.value.access_type = Array.from(new Set([...formData.value.access_type, ...events]));
  }
}

/**
 * Toggle a single event's checked state.
 */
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

/**
 * Check if all events in a category are selected.
 */
function isAllSelected(categoryIdx: number): boolean {
  const events = accessTypeLists.value[categoryIdx]?.events || [];
  return events.length > 0 && events.every((event: any) =>
    formData.value.access_type.includes(event.event)
  );
}

/**
 * Handle webhook creation or update.
 */
async function createWebhook() {
  if (!formData.value.url.trim()) {
    toast.error("Please enter an endpoint URL");
    return;
  }

  if (!formData.value.access_type.length) {
    toast.error("Please select at least one event");
    return;
  }

  loading.value.createWebhook = true;
  try {
    const payload = {
      url: formData.value.url,
      is_active: formData.value.is_active,
      access_type: formData.value.access_type,
    };

    if (formData.value.code) {
      await updateWebhook(formData.value.code, payload);
      toast.success("Webhook updated successfully");
    } else {
      const { data } = await createWebhookService(payload);
      toast.success("Webhook created successfully");
      router.push({ name: "edit-webhook", params: { code: data?.data?.code } });
    }
  } catch (error: any) {
    const isUpdate = !!formData.value.code;
    const defaultMsg = isUpdate ? "Error updating webhook" : "Error creating webhook";
    const errorMsg = error?.response?.data?.message || defaultMsg;
    console.error(defaultMsg + ":", error);
    toast.error(errorMsg);
  } finally {
    loading.value.createWebhook = false;
  }
}

/**
 * Cancel webhook creation and navigate back.
 */
function cancelCreation() {
  router.push({ name: "webhooks" });
}

async function fetchAccessTypeLists() {
  loading.value.fetchAccessTypeLists = true;
  try {
    const { data } = await getAccessTypeLists();
    accessTypeLists.value = data?.data?.lists || [];
    maxKeys.value = data?.data?.max_keys || 25;
  } catch (error) {
    console.error("Error fetching access type lists:", error);
  } finally {
    loading.value.fetchAccessTypeLists = false;
  }
}
onMounted(async () => {
  await fetchAccessTypeLists();
  if (route.params.code) {
    const { data } = await getWebhook(route.params.code as string);
    formData.value = data?.data || {};
  }
});
</script>

<template>
  <Layout>
    <Header />
    <AsideMenu />
    <main class="bg-white min-h-full">
      <section class="pl-[282px] pb-8">
        <div>
          <div class="max-w-[1139px] pt-8 px-8 bg-white mx-auto">
            <div class=" flex items-center text-base-90 ">
                        <router-link
                            :to="{ name: 'webhooks' }"
                            class="hover:text-primary-100 border-r border-base-30 mr-4 pr-4"
                            >
                                <ArrowLeftSvg />
                        </router-link>
                        <h2 class="text-3xl text-base-90">New Webhook</h2>
                    </div>
          
          </div>
          <div class="border-t border-base-30 my-6"></div>
        </div>
        <div class="max-w-[1139px] mx-auto px-8">
          <form @submit.prevent="createWebhook" class="space-y-6">
            <!-- Endpoint URL -->
            <div class="flex flex-col tablet-md:items-center tablet-md:flex-row gap-4">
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
                  v-model="formData.url"
                  id="endpoint_url"
                  type="text"
                  placeholder="Enter endpoint url"
                  required
                />
              </div>
            </div>
            <!-- Events Selection -->
            <div class="flex flex-col tablet-md:items-start tablet-md:flex-row gap-4">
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
                  <li v-for="(category, idx) in accessTypeLists" :key="idx">
                    <CheckBox
                      :label="category.title"
                      :checked="isAllSelected(idx)"
                      @change="() => toggleEventCategory(idx)"
                    />
                    <ul class="space-y-2 ml-8 mt-2">
                      <li v-for="(event, index) in category.events" :key="index">
                        <CheckBox
                          :label="event.title"
                          :checked="formData.access_type.includes(event.event)"
                          @change="() => toggleEvent(idx, index)"
                        />
                      </li>
                    </ul>
                  </li>
                </ul>
              </div>
            </div>
            <!-- Active Switch -->
            <div class="flex flex-col tablet-md:items-center tablet-md:flex-row gap-4">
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
            <!-- Actions -->
            <div class="space-x-4">
              <Button
                type="submit"
                :loading="loading.createWebhook"
                classes="py-[11px] px-6"
              >
                Create Webhook
              </Button>
              <Button
                @click="cancelCreation"
                classes="py-[11px] px-6"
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
