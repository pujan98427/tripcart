<script lang="ts" setup>
import { ref, computed, defineAsyncComponent, onMounted } from "vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Header from "@/components/Header.vue";
import ButtonOutline from "@/components/ButtonOutline.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
import Subdued from "@/components/Subdued.vue";
import ValidationError from "@/components/ValidationError.vue";
import TheNestedDraggable from "./component/TheNestedDraggable.vue";
import axios, { AxiosError, AxiosResponse } from "axios";
import { createToaster } from "@/toast";
import { useRouter, useRoute } from "vue-router";

const asyncOffcanvas = defineAsyncComponent(
    () => import("@/pages/Navigation/component/TheOffcanvas.vue"),
);

interface AvailableMenuItems {
    label: string;
    link: string;
    gid: string;
    links?: Array<AvailableMenuItems>;
}

const availableMenuItem = ref<Array<AvailableMenuItems>>([]);
const toast = createToaster();
const router = useRouter();
const location = useRoute();
const menuSlug = location.params.slug;

interface MenuItemsInterface {
    name: string;
    link?: string;
    gid?: string;
    links?: Array<MenuItemsInterface>;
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
        updateItemIndex.value = false;
        toggleMenuEntry.value = !toggleMenuEntry.value;
    }
}

function closeOffcanvas(): void {
    newMenu.value = {
        name: "",
        link: "",
        gid: "",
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

interface NewMenuInterface {
    name: string;
    link: string;
    gid: string;
}

const newMenu = ref<NewMenuInterface>({
    name: "",
    link: "",
    gid: "",
});

const updateItemIndex = ref<Array<number | string> | false>(false);

function saveNewMenu(): void {
    if (updateItemIndex.value === false) {
        menuItems.value.push({
            name: newMenu.value.name,
            link: newMenu.value.link,
            gid: newMenu.value.gid,
            links: [],
        });
    } else {
        if (updateItemIndex.value.length === 1) {
            menuItems.value[updateItemIndex.value[0]].name = newMenu.value.name;
            menuItems.value[updateItemIndex.value[0]].link = newMenu.value.link;
            menuItems.value[updateItemIndex.value[0]].gid = newMenu.value.gid;
        }

        if (updateItemIndex.value.length === 2) {
            menuItems.value[updateItemIndex.value[0]].links[
                updateItemIndex.value[1]
            ].name = newMenu.value.name;
            menuItems.value[updateItemIndex.value[0]].links[
                updateItemIndex.value[1]
            ].link = newMenu.value.link;
            menuItems.value[updateItemIndex.value[0]].links[
                updateItemIndex.value[1]
            ].gid = newMenu.value.gid;
        }

        if (updateItemIndex.value.length === 3) {
            menuItems.value[updateItemIndex.value[0]].links[
                updateItemIndex.value[1]
            ].links[updateItemIndex.value[2]].name = newMenu.value.name;
            menuItems.value[updateItemIndex.value[0]].links[
                updateItemIndex.value[1]
            ].links[updateItemIndex.value[2]].link = newMenu.value.link;
            menuItems.value[updateItemIndex.value[0]].links[
                updateItemIndex.value[1]
            ].links[updateItemIndex.value[2]].gid = newMenu.value.gid;
        }
    }

    updateItemIndex.value = false;

    closeOffcanvas();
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

function updateImplementation(arrayIndexes: Array<number | string>): void {
    updateItemIndex.value = arrayIndexes;

    if (arrayIndexes.length === 1) {
        newMenu.value = {
            name: menuItems.value[arrayIndexes[0]].name,
            link: menuItems.value[arrayIndexes[0]].link,
            gid: menuItems.value[arrayIndexes[0]].gid,
        };
    }

    if (arrayIndexes.length === 2) {
        newMenu.value = {
            name: menuItems.value[arrayIndexes[0]].links[arrayIndexes[1]].name,
            link: menuItems.value[arrayIndexes[0]].links[arrayIndexes[1]].link,
            gid: menuItems.value[arrayIndexes[0]].links[arrayIndexes[1]].gid,
        };
    }

    if (arrayIndexes.length === 3) {
        newMenu.value = {
            name: menuItems.value[arrayIndexes[0]].links[arrayIndexes[1]].links[
                arrayIndexes[2]
            ].name,
            link: menuItems.value[arrayIndexes[0]].links[arrayIndexes[1]].links[
                arrayIndexes[2]
            ].link,
            gid: menuItems.value[arrayIndexes[0]].links[arrayIndexes[1]].links[
                arrayIndexes[2]
            ].gid,
        };
    }

    toggleMenuEntry.value = true;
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
                    <subdued class="mt-4">
                        The menu can have up to 3 layers.
                    </subdued>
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
                            <div
                                class="flex items-center border-b border-base-20 bg-base-10 text-sm font-medium justify-between"
                            >
                                <div class="px-6 py-3 flex items-center gap-2">
                                    Menu Items
                                </div>
                                <div class="px-6 py-3">Actions</div>
                            </div>
                            <template v-if="menuItems.length">
                                <the-nested-draggable
                                    v-model="menuItems"
                                    @on-update="
                                        (value) => updateImplementation(value)
                                    "
                                />
                            </template>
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
                        v-model:gid="newMenu.gid"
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
