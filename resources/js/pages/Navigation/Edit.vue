<script lang="ts" setup>
import { ref, computed, defineAsyncComponent, onMounted } from "vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Header from "@/components/Header.vue";
import ArrowDownSvg from "@/svgs/ArrowDownSvg.vue";
import ButtonOutline from "@/components/ButtonOutline.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
import DragSvg from "@/svgs/DragSvg.vue";
import EditSvg from "@/svgs/EditSvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import ValidationError from "@/components/ValidationError.vue";
import draggable from "vuedraggable";
import axios, { AxiosError, AxiosResponse } from "axios";
import { createToaster } from "@/toast";
import { useRouter, useRoute } from "vue-router";

const asyncOffcanvas = defineAsyncComponent(
    () => import("@/pages/Navigation/component/TheOffcanvas.vue"),
);

interface AvailableMenuItems {
    label: string;
    link: string;
    links?: Array<AvailableMenuItems>;
}

const availableMenuItem = ref<Array<AvailableMenuItems>>([]);
const toast = createToaster();
const router = useRouter();
const location = useRoute();
const menuSlug = location.params.slug;

interface MenuItemsInterface {
    slug?: string;
    name: string;
    link: string;
    links: Array<MenuItemsInterface>;
}

const menuTitle = ref<string>("");
const menuItems = ref<Array<MenuItemsInterface>>([]);

function fetchAvailableMenuItems(): void {
    axios
        .get("/api/v1/navigations/lists")
        .then((response: AxiosResponse) => {
            availableMenuItem.value = response.data;
        })
        .catch((error: AxiosError) => {
            toast.error("Unable to fetch items please save your seo first.");
        });
}

function fetchMenu(): void {
    axios
        .get(`/api/v1/navigations/${menuSlug}`)
        .then((response: AxiosResponse) => {
            menuTitle.value = response.data.data.name;
            menuItems.value = response.data.data.items;
        })
        .catch((error: AxiosError) => {
            console.log(error);
        });
}

onMounted(() => {
    fetchAvailableMenuItems();
    fetchMenu();
});

/**
 * Menu off canvas
 */
const toggleMenuEntry = ref(false);

function toggleMenu() {
    if (!toggleMenuEntry.value) {
        toggleMenuEntry.value = !toggleMenuEntry.value;
    }
}

function closeOffcanvas(): void {
    newMenu.value = {
        name: "",
        link: "",
    };

    toggleMenuEntry.value = false;
}

const computedMenuTitle = computed<string>(() => {
    if (menuTitle.value.trim() === "") {
        return "Add Menu";
    }

    return menuTitle.value;
});

/**
 * Adding new menu item
 */
const newMenu = ref({
    name: "",
    link: "",
});

function saveNewMenu(): void {
    if (updateItemIndex.value === false) {
        menuItems.value.push({
            name: newMenu.value.name,
            link: newMenu.value.link,
            links: [],
        });
    } else {
        menuItems.value[updateItemIndex.value].name = newMenu.value.name;
        menuItems.value[updateItemIndex.value].link = newMenu.value.link;
    }

    updateItemIndex.value = false;

    closeOffcanvas();
}

function deleteMenuItem(index: number | string): void {
    if (menuItems.value.length === 1) {
        toast.error("At least two menu item is required to delete.");
        return;
    }
    menuItems.value = menuItems.value.filter(
        (item, __index) => __index !== index,
    );

    updateMenu(false);
}

const updateItemIndex = ref<number | string | false>(false);

function updateMenuItem(index: number | string): void {
    newMenu.value = {
        name: menuItems.value[index].name,
        link: menuItems.value[index].link,
    };
    updateItemIndex.value = index;

    toggleMenuEntry.value = true;
}

const menuError = ref({});

function updateMenu(verbose: boolean = true): void {
    axios
        .put(`/api/v1/navigations/${menuSlug}`, {
            name: menuTitle.value,
            items: menuItems.value,
        })
        .then((response: AxiosResponse) => {
            if (verbose) {
                toast.success("Menu updated successfully");
                router.push({
                    name: "navigation",
                });
            }
        })
        .catch((error: AxiosError) => {
            if (error.response.status === 422) {
                // @ts-expect-error
                menuError.value = error.response.data.errors;
            }
            toast.error("Unable to store menu.");
        });
}

function errorMessage(
    index: number | string,
    field: string,
): Array<string | null> {
    if (menuError.value[`items.${index}.${field}`]) {
        return menuError.value[`items.${index}.${field}`];
    }
    return [];
}

/**
 * Drag menus
 */

const dragConfig = {
    animation: 200,
    group: "navigationMenus",
    disabled: false,
    ghostClass: "ghost",
    handle: ".menu-drag",
};

function arrangeMenus(): void {
    console.log(menuItems.value);
}
</script>

<template>
    <Layout>
        <Header />
        <main class="">
            <AsideMenu />
            <section class="pl-[298px]">
                <div class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto">
                    <h2 class="text-3xl">
                        <router-link
                            :to="{ name: 'navigation' }"
                            class="inline-flex items-center gap-4 hover:text-primary-100"
                        >
                            <ArrowLeftSvg />
                            {{ computedMenuTitle }}
                        </router-link>
                    </h2>
                    <div class="border-b border-base-20 my-6"></div>
                    <div>
                        <div class="flex flex-col tablet-md:flex-row gap-4">
                            <div
                                class="basis-[200px] inline-flex items-center gap-1.5"
                            >
                                <label
                                    for="email_address"
                                    class="text-sm font-semibold text-base-100"
                                    >Title</label
                                >
                            </div>
                            <div class="flex-1">
                                <Input
                                    type="string"
                                    placeholder="Main Menu"
                                    class="w-full"
                                    v-model="menuTitle"
                                />
                            </div>
                        </div>
                        <ValidationError :errors="menuError?.name ?? []" />
                    </div>
                    <div class="border-b border-base-20 my-6"></div>
                    <div class="max-w-[860px] ml-auto">
                        <div class="border border-base-20 rounded-lg">
                            <table class="w-full rounded-lg shadow-1">
                                <thead class="w-full">
                                    <tr class="rounded-t-2xl bg-base-10">
                                        <th
                                            class="px-6 py-3 border-b border-base-20 text-base-70 text-left font-medium text-xs"
                                        >
                                            <span
                                                class="align-middle inline-flex items-center gap-1"
                                            >
                                                Menu Items
                                                <span class="inline-block">
                                                    <ArrowDownSvg />
                                                </span>
                                            </span>
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b max-w-[461px] text-right border-base-20 text-base-70 font-medium text-xs"
                                        >
                                            Actions
                                        </th>
                                    </tr>
                                </thead>
                                <template v-if="menuItems.length">
                                    <draggable
                                        item-key="menu-list"
                                        v-bind="dragConfig"
                                        v-model="menuItems"
                                        @end="arrangeMenus"
                                        tag="tbody"
                                        class="w-full"
                                    >
                                        <template #item="{ element, index }">
                                            <tr
                                                class="odd:bg-base-150 rounded-2xl border-b border-light last:border-b-0"
                                            >
                                                <td
                                                    class="px-6 py-4 whitespace-nowrap relative font-medium text-sm text-base-100 text-left align-middle"
                                                >
                                                    <span
                                                        class="inline-flex items-center gap-4"
                                                        ><span
                                                            class="menu-drag inline-block text-base-50 hover:text-primary-100 cursor-pointer"
                                                        >
                                                            <DragSvg />
                                                        </span>
                                                        {{ element.name }}</span
                                                    >
                                                    <ValidationError
                                                        :errors="
                                                            errorMessage(
                                                                index,
                                                                'name',
                                                            )
                                                        "
                                                    />
                                                    <ValidationError
                                                        :errors="
                                                            errorMessage(
                                                                index,
                                                                'link',
                                                            )
                                                        "
                                                    />
                                                </td>
                                                <td
                                                    class="px-6 py-4 whitespace-nowrap text-right"
                                                >
                                                    <span class="space-x-6">
                                                        <span
                                                            class="inline-block relative group text-base-50 hover:text-primary-100 cursor-pointer"
                                                        >
                                                            <EditSvg
                                                                @click="
                                                                    updateMenuItem(
                                                                        index,
                                                                    )
                                                                "
                                                            />
                                                            <span
                                                                class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
                                                            >
                                                                <span
                                                                    class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                                ></span>
                                                                Edit
                                                            </span>
                                                        </span>
                                                        <span
                                                            class="inline-block relative group text-base-50 hover:text-alert-red cursor-pointer"
                                                        >
                                                            <DeleteSvg
                                                                @click="
                                                                    deleteMenuItem(
                                                                        index,
                                                                    )
                                                                "
                                                            />
                                                            <span
                                                                class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
                                                            >
                                                                <span
                                                                    class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                                ></span>
                                                                Delete
                                                            </span>
                                                        </span>
                                                    </span>
                                                </td>
                                            </tr>
                                        </template>
                                    </draggable>
                                </template>
                                <tfoot class="w-full" v-else>
                                    <tr
                                        class="bg-base-150 rounded-2xl border-light border-b-0"
                                    >
                                        <td
                                            class="px-6 py-4 whitespace-nowrap text-center"
                                            colspan="2"
                                        >
                                            Menu doesn't have any items.
                                        </td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                        <ButtonOutline
                            class="py-[7px] px-6 mt-6"
                            @click="toggleMenu"
                        >
                            <AddSvg />
                            Add Menu Item
                        </ButtonOutline>
                    </div>
                    <div class="border-b border-base-20 mt-6 mb-8"></div>
                    <Button class="px-6 py-2" @button-clicked="updateMenu"
                        >Update</Button
                    >
                </div>
                <!-- translate-x-full -->
                <transition name="slide">
                    <asyncOffcanvas
                        v-if="toggleMenuEntry"
                        @close="closeOffcanvas"
                        v-model:name="newMenu.name"
                        v-model:link="newMenu.link"
                        :menu-items="availableMenuItem"
                        @save="saveNewMenu"
                    />
                </transition>
            </section>
        </main>
    </Layout>
</template>
<style>
.slide-enter-active,
.slide-leave-active {
    transition: transform 0.3s ease;
}

.slide-enter-from,
.slide-leave-to {
    transform: translateX(100%);
}

.slide-enter-to,
.slide-leave-from {
    transform: translateX(0);
}
</style>
