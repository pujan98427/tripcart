 <script setup>
import { useRouter } from "vue-router";
import { computed } from "@vue/reactivity";

const router = useRouter();

const props = defineProps({
	to: {
		type: [String, Object],
		required: true,
	},
	label: {
		type: String,
		required: true,
	},
	showcount: {
		type: Boolean,
		required: false,
		default: false,
	},
	count: {
		type: String,
		required: false,
		default: "0",
	},
	away: {
		type: Boolean,
		required: false,
		default: false,
	},
});

const linkActiveClass = computed(() => {
	if (typeof props.to === "string") {
		return {
			active: router.currentRoute.value.path === props.to,
		};
	}
	if (typeof props.to === "object") {
		return {
			active: router.currentRoute.value.name === props.to.name,
		};
	}
	return "";
});
</script>

<template>
	<li
		class="d-menu-list-item px-4 relative cursor-pointer font-semibold text-sm text-base-200 hyphen"
		:class="linkActiveClass"
	>
		<span
			class="highlight invisible absolute transition-all duration-300 ease-in-out top-0 left-0 bg-primary-500 rounded-r-3 h-10 w-0 bg rounded-tr-[3px] rounded-br-[3px]"
		></span>
		<a
			:href="props.to"
			target="_blank"
			rel="noopener noreferrer nofollow"
			v-if="props.away"
		>
			<div
				class="d-menu-list-content transition-all duration-300 rounded-md ease-in-out py-2.5 px-3 hover:text-primary-500 hover:bg-primary-100"
				:class="
					linkActiveClass && linkActiveClass.active ? 'bg-primary-100' : ''
				"
			>
				<div>
					<span class="inline-block align-middle mr-3.5">
						<slot></slot>
					</span>
					<span class="align-middle"
						>{{ props.label }}
						<span
							v-if="props.showcount"
							class="rounded-2xl bg-light-grey text-xs text-base-500 ml-2 px-2 py-1"
							>{{ props.count }}</span
						>
					</span>
				</div>
			</div>
		</a>
		<router-link :to="props.to" v-else>
			<div
				class="d-menu-list-content transition-all duration-300 rounded-md ease-in-out py-2.5 px-3 hover:text-primary-500 hover:bg-primary-100"
				:class="
					linkActiveClass && linkActiveClass.active ? 'bg-primary-100' : ''
				"
			>
				<div>
					<span class="inline-block align-middle mr-3.5">
						<slot></slot>
					</span>
					<span class="align-middle"
						>{{ props.label }}
						<span
							v-if="props.showcount"
							class="rounded-2xl bg-light-grey text-xs text-base-500 ml-2 px-2 py-1"
							>{{ props.count }}</span
						>
					</span>
				</div>
			</div>
		</router-link>
	</li>
</template>