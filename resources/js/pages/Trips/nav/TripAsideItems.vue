<script setup>
import ChevronDownSvg from "@/svgs/ChevronDownSvg.vue";

const props = defineProps({
  label: {
    type: String,
    required: true,
  },
  scrollLink: {
    type: String,
    required: true,
  },
});
</script>

<template>
  <li class="relative cursor-pointer font-semibold text-sm hyphen mt-1 ml-4">
    <a :href="'#'+ props.scrollLink"
      class="transition-all duration-300 rounded-tl-md rounded-bl-md ease-in-out block px-6 py-3  text-base-50 hover:bg-white hover:text-primary-100"
    >
      <div class="relative">
        <span class="inline-block align-middle mr-3.5">
          <slot></slot>
        </span>
        <span class="align-middle">{{ props.label }}</span>
        <button class="absolute right-0 top-1.5 rotate-180 text-inherit">
          <ChevronDownSvg />
        </button>
      </div>
    </a>
  </li>
</template>
