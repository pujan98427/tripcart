<script setup lang="ts">
import { ref, watch } from "vue";

const props = defineProps({
  field: {
    type: Object,
    required: true,
  },
});

const emit = defineEmits(["update:field"]);

const localField = ref({ ...props.field });

watch(localField, (newValue) => {
  emit("update:field", newValue);
}, { deep: true });
</script>

<template>
  <div class="bg-white p-4 rounded-lg shadow-lg">
    <h3 class="text-lg font-semibold mb-4">Field Settings</h3>
    
    <div class="space-y-4">
      <div>
        <label class="block text-sm font-medium text-gray-700">Label</label>
        <input
          v-model="localField.label"
          type="text"
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
        />
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Placeholder</label>
        <input
          v-model="localField.placeholder"
          type="text"
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
        />
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700">Description</label>
        <textarea
          v-model="localField.description"
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
        ></textarea>
      </div>

      <div class="flex items-center">
        <input
          v-model="localField.required"
          type="checkbox"
          class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
        />
        <label class="ml-2 block text-sm text-gray-900">Required</label>
      </div>
    </div>
  </div>
</template> 