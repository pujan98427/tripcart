<script setup>
import { ref, onBeforeMount, watch } from 'vue';
import AppMenuItem from './AppMenuItem.vue';
import { useRoute } from 'vue-router';
import { useLayout } from './composables/layout';
import ChevronDownSvg from "@/svgs/ChevronDownSvg.vue";

const route = useRoute();

const { layoutConfig, layoutState, setActiveMenuItem, onMenuToggle } = useLayout();

const props = defineProps({
    item: {
        type: Object,
        default: () => ({})
    },
    index: {
        type: Number,
        default: 0
    },
    root: {
        type: Boolean,
        default: true
    },
    parentItemKey: {
        type: String,
        default: null
    }
});

const isActiveMenu = ref(false);
const itemKey = ref(null);

onBeforeMount(() => {
    itemKey.value = props.parentItemKey ? props.parentItemKey + '-' + props.index : String(props.index);

    const activeItem = layoutState.activeMenuItem;

    isActiveMenu.value = activeItem === itemKey.value || activeItem ? activeItem.startsWith(itemKey.value + '-') : false;
});

watch(
    () => layoutConfig.activeMenuItem.value,
    (newVal) => {
        isActiveMenu.value = newVal === itemKey.value || newVal.startsWith(itemKey.value + '-');
    }
);
const itemClick = (event, item) => {
    if (item.disabled) {
        event.preventDefault();
        return;
    }

    const { overlayMenuActive, staticMenuMobileActive } = layoutState;

    if ((item.to || item.url) && (staticMenuMobileActive.value || overlayMenuActive.value)) {
        onMenuToggle();
    }

    if (item.command) {
        item.command({ originalEvent: event, item: item });
    }

    const foundItemKey = item.items ? (isActiveMenu.value ? props.parentItemKey : itemKey) : itemKey.value;

    setActiveMenuItem(foundItemKey);
};

const checkActiveRoute = (item) => {
    return route.path === item.to;
};
</script>

<template>
    	<!-- <li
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
	</li> -->
    <li class="d-menu-list-content px-4 relative cursor-pointer font-semibold text-sm text-base-200 hyphen" :class="{ 'layout-root-menuitem': root, 'active-menuitem': isActiveMenu }">
        <div v-if="root && item.visible !== false" class="layout-menuitem-root-text">{{ item.label }}</div>
        <a class=" flex items-center justify-between transition-all duration-300 rounded-md ease-in-out py-2.5 px-3 hover:text-primary-500 hover:bg-primary-100" v-if="(!item.to || item.items) && item.visible !== false" :href="item.url" @click="itemClick($event, item, index)" :class="item.class" :target="item.target" tabindex="0">
            <!-- <i :class="item.icon" class="layout-menuitem-icon"></i> -->
            
            <span class="inline-flex items-center gap-2">
                <item.icon/>
                <span class="layout-menuitem-text">{{ item.label }}</span>
            </span>
            <span
					class="d-menu-toggle  layout-submenu-toggler  text-[#667085] hover:text-inherit" v-if="item.items"
				>
					<ChevronDownSvg />
			</span>
        </a>
        <router-link class=" flex items-center gap-4 transition-all duration-300 rounded-md ease-in-out py-2.5 px-3 hover:text-primary-500 hover:bg-primary-100" v-if="item.to && !item.items && item.visible !== false" @click="itemClick($event, item, index)" :class="[item.class, { 'active-route': checkActiveRoute(item) }]" tabindex="0" :to="item.to">
            <!-- <i :class="item.icon" class="layout-menuitem-icon"></i> -->
            
            <span class="inline-flex items-center gap-2">
                <item.icon/>
                <span class="layout-menuitem-text">{{ item.label }}</span>
            </span>
            <span
					class="d-menu-toggle layout-submenu-toggler absolute right-0 top-1.5 text-[#667085] hover:text-inherit" v-if="item.items"
				>
					<ChevronDownSvg />
			</span>
        </router-link>
        <Transition v-if="item.items && item.visible !== false" name="layout-submenu">
            <ul v-show="root ? true : isActiveMenu" class="layout-submenu">
                <app-menu-item v-for="(child, i) in item.items" :key="child" :index="i" :item="child" :parentItemKey="itemKey" :root="false"></app-menu-item>
            </ul>
        </Transition>
    </li>
</template>

<style  >
.d-menu-list .layout-root-menuitem>a {
    display: none;
}
</style>