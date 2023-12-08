<script setup>
const props = defineProps({
	text: {
		type: String,
		required: false,
	},
	separator: {
		type: Boolean,
		required: false,
		default: false,
	},
});
</script>

<template>
	<span
		v-if="props.separator"
		class="separator block border-t border-light m-4"
	></span>
	<div v-else class="coach-OR-divider my-6 text-base-100 italic text-center">
		<span class="px-[25px]" v-if="props.text">{{ props.text }}</span>
	</div>
</template>