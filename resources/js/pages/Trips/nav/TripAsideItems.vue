<script setup>
import ChevronDownSvg from "@/svgs/ChevronDownSvg.vue";

const props = defineProps({
  label: {
    type: String,
    required: true,
  },

});
</script>

<template>
  <li class="relative cursor-pointer font-semibold text-sm hyphen mt-1 mx-4 text-base-50 transition-all duration-300 rounded  ease-in-out  hover:text-primary-100 hover:bg-primary-10">
    <a href="javascript:void(0)"
      class=" block px-6 py-3   "
    >
      <div class="relative">
        <span class="inline-block align-middle mr-3.5 max-w-[20px] w-full">
          <slot></slot>
        </span>
        <span class="align-middle">{{ props.label }}</span>
        <!-- <button class="absolute right-0 top-1.5 rotate-180 text-inherit">
          <ChevronDownSvg />
        </button> -->
      </div>
    </a>
  </li>
</template>
