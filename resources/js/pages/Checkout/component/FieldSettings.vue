<script setup lang="ts">
import Input from "@/components/Input.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import CrossSvg from "@/svgs/CrossSvg.vue";
import { ref, watch } from "vue";

const props = defineProps({
  field: {
    type: Object,
    required: true,
  },
});

const emit = defineEmits(["update:field"]);

const localField = ref({ ...props.field });

// Initialize options array if it's a select field
if (localField.value.type === 'select' && !localField.value.options) {
    localField.value.options = [{ label: '' }, { label: '' }];
}

const removeOption = (index) => {
    localField.value.options.splice(index, 1);
};

const addOption = () => {
    localField.value.options.push({ label: '' });
};

watch(localField, (newValue) => {
    emit("update:field", newValue);
}, { deep: true });
</script>

<template>
  <div class="">
    <div class="space-y-5">
      <fieldset>
        <label class="block text-sm font-medium text-base-100">Field Label</label>
        <Input
          v-model="localField.label"
          placeholder="Enter field label"
          type="text"
          class="mt-1.5 "
        />
      </fieldset>

      <fieldset>
        <label class="block text-sm font-medium text-base-100">Field Placeholder</label>
        <Input
          v-model="localField.placeholder"
          placeholder="Enter placeholder text"
          type="text"
          class="mt-1.5 "
        />
      </fieldset>

      <fieldset v-if="localField.type === 'select'">
        <label class="block text-sm font-medium text-base-100">Options</label>
        <div v-for="(option, index) in localField.options" :key="index" class="mt-1.5 flex items-center gap-4">
          <Input
            v-model="localField.options[index].label"
            :placeholder="`Option ${index + 1}`"
            type="text"
            class="flex-1"
          />
          <span class="text-alert-red text-alert-red/90 cursor-pointer" @click="removeOption(index)">
            <CrossSvg class="w-[18px]" />
          </span>
        </div>
        <button 
          class="mt-4 flex items-center gap-1.5 hover:gap-2 text-primary-100 hover:text-primary-100/90 font-medium text-sm "
          @click="addOption"
        >
        <AddSvg />
           Add new option
        </button>
      </fieldset>

      <fieldset class="flex items-center justify-between gap-4">
        <label class="text-sm font-medium text-base-100">Is Required</label>
        <SwitchToggle v-model="localField.required" />
      </fieldset>
    </div>
  </div>
</template> 