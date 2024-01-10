<script setup>
import Button from './Button.vue';
import ButtonOutline from './ButtonOutline.vue';

const props = defineProps({
  travelSlugs: Array,
});


</script>
<template>
  <div class="fixed bottom-0 w-full left-[280px]">
    <div class="bg-white border-top border-light space-x-4 px-8 py-4">
      <span>{{ props.travelSlugs }} items Selected</span>
      <Button class="py-[7px] px-6">
        Delete
      </Button>
      <ButtonOutline class="py-[7px] px-6"
      >Cancel</ButtonOutline>
     
    </div>
  </div>
</template>
