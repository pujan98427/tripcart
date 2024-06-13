<script setup>
import { ref, onBeforeMount, watch } from "vue";
import AppMenuItem from "./AppMenuItem.vue";
import { useRoute } from "vue-router";
import { useLayout } from "./composables/layout";
import ChevronDownSvg from "@/svgs/ChevronDownSvg.vue";

const route = useRoute();

const { layoutConfig, layoutState, setActiveMenuItem, onMenuToggle } =
    useLayout();

const props = defineProps({
    item: {
        type: Object,
        default: () => ({}),
    },
    index: {
        type: Number,
        default: 0,
    },
    root: {
        type: Boolean,
        default: true,
    },
    parentItemKey: {
        type: String,
        default: null,
    },
});
const permission = ref();

async function checkPermission(val){
    console.log(val);
    if (val === undefined) return;
    // permission.value =  "'"+val+"'";
    permission.value =  `${val}`;
}
const isActiveMenu = ref(false);
const itemKey = ref(null);
onBeforeMount(async () => {
    // permission.value = props.item.permission;
    // await checkPermission(props.item.permission);
    itemKey.value = props.parentItemKey
        ? props.parentItemKey + "-" + props.index
        : String(props.index);

    const activeItem = layoutState.activeMenuItem;

    isActiveMenu.value =
        activeItem === itemKey.value || activeItem
            ? activeItem.startsWith(itemKey.value + "-")
            : false;
});

watch(
    () => layoutConfig.activeMenuItem.value,
    (newVal) => {
        isActiveMenu.value =
            newVal === itemKey.value || newVal.startsWith(itemKey.value + "-");
    },
);
const itemClick = (event, item) => {
    if (item.disabled) {
        event.preventDefault();
        return;
    }

    const { overlayMenuActive, staticMenuMobileActive } = layoutState;

    if (
        (item.to || item.url) &&
        (staticMenuMobileActive.value || overlayMenuActive.value)
    ) {
        onMenuToggle();
    }

    if (item.command) {
        item.command({ originalEvent: event, item: item });
    }

    const foundItemKey = item.items
        ? isActiveMenu.value
            ? props.parentItemKey
            : itemKey
        : itemKey.value;

    setActiveMenuItem(foundItemKey);
};

const checkActiveRoute = (item) => {
    return route.path === item.to;
};
</script>

<template>
    <li
        class="d-menu-list-content relative cursor-pointer font-semibold text-sm text-base-70 hyphen"
        :class="{
            'layout-root-menuitem': root,
            'active-menuitem ': isActiveMenu,
        }"
    >
        <div
            v-if="root && item.visible !== false"
            class="layout-menuitem-root-text"
            :class="
                item.label ? 'px-3 py-2.5 text-primary-100 uppercase' : 'hidden'
            "
        >
            {{ item.label }}
        </div>
        <a
            class="flex items-center justify-between transition-all duration-300 rounded-lg ease-in-out py-2.5 px-3 hover:text-primary-100 hover:bg-primary-20 group"
            v-if="(!item.to || item.items) && (item.visible !== false) && can(`${item.permission}`)"
            :href="item.url"
            @click="itemClick($event, item, index)"
            :class="item.class"
            :target="item.target"
            tabindex="0"
        >
            <!-- <i :class="item.icon" class="layout-menuitem-icon"></i> -->
            <span class="inline-flex items-center gap-3">
                <template v-if="item.icon">
                    <item.icon
                        class="text-base-50 group-hover:text-primary-100"
                    />
                </template>
                <span class="layout-menuitem-text">{{ item.label }}</span>
            </span>
            <span
                class="d-menu-toggle layout-submenu-toggler text-base-50 group-hover:text-primary-100"
                v-if="item.items"
                :class="[
                    item.class,
                    { ' text-primary-100': checkActiveRoute(item) },
                ]"
            >
                <ChevronDownSvg />
            </span>
        </a>
        <router-link
            class="flex items-center gap-4 transition-all duration-300 rounded-lg ease-in-out py-2.5 px-3 hover:text-primary-100 hover:bg-primary-20 group"
            v-if="item.to && !item.items && item.visible !== false"
            @click="itemClick($event, item, index)"
            :class="[
                item.class,
                {
                    'active-route bg-primary-20 text-primary-100':
                        checkActiveRoute(item),
                },
            ]"
            tabindex="0"
            :to="item.to"
        >
            <!-- <i :class="item.icon" class="layout-menuitem-icon"></i> -->

            <span class="inline-flex items-center gap-3">
                <template v-if="item.icon">
                    <item.icon
                        class="text-base-50 group-hover:text-primary-100"
                        :class="[
                            item.class,
                            { ' text-primary-100': checkActiveRoute(item) },
                        ]"
                    />
                </template>
                <span class="layout-menuitem-text">{{ item.label }}</span>
            </span>
            <span
                class="d-menu-toggle layout-submenu-toggler absolute right-0 top-1.5 text-base-100 hover:text-inherit"
                :class="[
                    item.class,
                    { ' text-primary-100': checkActiveRoute(item) },
                ]"
                v-if="item.items"
            >
                <ChevronDownSvg />
            </span>
        </router-link>
        <transition
                    enter-active-class="transition ease-out duration-300"
                    enter-from-class="transform opacity-0 scale-95"
                    enter-to-class="transform opacity-100 scale-100"
                    leave-active-class="transition ease-in duration-100"
                    leave-from-class="transform opacity-100 scale-100"
                    leave-to-class="transform opacity-0 scale-95"

            v-if="item.items && item.visible !== false"
            name="layout-submenu"
        >
            <ul v-show="root ? true : isActiveMenu" class="layout-submenu"

            >
                <app-menu-item
                    v-for="(child, i) in item.items"
                    :key="child"
                    :index="i"
                    :item="child"
                    :parentItemKey="itemKey"
                    :root="false"
                ></app-menu-item>
            </ul>
        </transition>
    </li>
</template>

<style lang="scss">
.d-menu-list .layout-root-menuitem > a {
    display: none;
}

.active-menuitem > a {
    @apply text-base-100 bg-primary-20;
}

.d-menu-list .layout-submenu .layout-submenu {
    @apply px-4 my-2 mx-6 relative;

    &:before {
        @apply absolute content-[''] h-[calc(100%_-_30px)] top-[47%] -left-[4px] -translate-y-2/4 border-l w-1 border-primary-20;
    }

    li {
        @apply relative;

        &:before {
            @apply absolute content-[''] h-5 top-[3px] -left-[20px] rounded-lg border-b-2 w-4 border-primary-20;
        }
    }
}

.d-menu-list .layout-submenu :has(.router-link-exact-active) {
    display: block !important;
}
.layout-submenu.show{

   overflow-y: hidden;
   max-height: 1500px !important;
   transition: max-height 200ms ease-in-out;
    animation-iteration-count: infinite;
    animation-direction: alternate;
}
.layout-submenu.hide {
   animation: 200ms ease 0s 1 normal none running cySQeB;
   max-height: 0 !important;
   transition: max-height 200ms ease-in-out;
   animation-iteration-count: infinite;
   animation-direction: alternate;
}
</style>
