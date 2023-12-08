<script setup>
import { ref } from "vue";
import ChevronDownSvg from "@/svgs/ChevronDownSvg.vue";

const props = defineProps({
	label: {
		type: String,
		required: true,
	},
	showMenu: {
		type: Boolean,
		required: false,
		default: false,
	},
});

let isShown = ref(props.showMenu);

const showSubmenu = () => {
	isShown.value = !isShown.value;
};

const handleBlur = () => {
	isShown.value = !isShown.value;
};
</script>

<template>
	<li
		class="d-menu-list-item px-4 relative cursor-pointer font-semibold text-sm text-base-200 hyphen"
		:class="props.showMenu ? 'active' : ''"
	>
		<span
			class="highlight invisible absolute transition-all duration-300 ease-in-out top-0 left-0 bg-primary-500 rounded-r-3 h-10 w-0 bg rounded-tr-[3px] rounded-br-[3px]"
		></span>
		<div
			class="d-menu-list-content transition-all duration-300 rounded-md ease-in-out py-2.5 px-3 hover:bg-primary-100"
			:class="isShown ? 'open' : ''"
		>
			<div class="relative hover:text-primary-500" @click="showSubmenu">
				<slot name="icon"></slot>
				<span class="align-middle">{{ props.label }}</span>
				<button
					class="d-menu-toggle absolute right-0 top-1.5 text-[#667085] hover:text-inherit"
				>
					<ChevronDownSvg />
				</button>
			</div>
			<slot v-if="isShown"></slot>
		</div>
	</li>
</template>