<script setup>

const props = defineProps({
    label: {
        type: String,
        required: true,
    },


});
</script>

<template>
  <li  class="relative cursor-pointer font-semibold text-sm group hyphen mt-1 mx-4 text-base-70 transition-all duration-300 rounded  ease-in-out  hover:text-primary-100 hover:bg-primary-20">
    <a
href="javascript:void(0)"
      class=" block px-4 py-2   "
    >
      <div class="relative">
        <span class="inline-block align-middle icon mr-3.5 text-base-50 max-w-[20px] w-full group-hover:text-primary-100 transition-all duration-300 rounded  ease-in-out">
          <slot></slot>
        </span>
        <span class="align-middle">{{ props.label }}</span>

      </div>
    </a>
  </li>
    <!-- Render divider-->

</template>
<style scoped>
.menu-active .icon{
    color:#2A85FF;
}
</style>