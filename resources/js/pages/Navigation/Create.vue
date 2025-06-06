<script lang="ts" setup>
import { ref, computed, defineAsyncComponent, onMounted } from "vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Header from "@/components/Header.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
import TheNestedDraggable from "./component/TheNestedDraggable.vue";
import ValidationError from "@/components/ValidationError.vue";
import Subdued from "@/components/Subdued.vue";
import { useRouter } from "vue-router";
import { createToaster } from "@/toast";
import { getNavigationList, saveMenu } from "@/services/navigation";
import { isValidCustomLink } from "@/helpers/validatorHelper";

const router = useRouter();
const asyncOffcanvas = defineAsyncComponent(
    () => import("@/pages/Navigation/component/TheOffcanvas.vue"),
);

const availableMenuItem = ref<Array<MenuItemType>>([]);
const customLinkError = ref<string | null>(null);
const toast = createToaster();

async function fetchAvailableMenuItems() {
    try {
        const response = await getNavigationList();
        availableMenuItem.value = response.data;
    } catch (e) {
        toast.error("Unable to fetch items please save your seo first.");
    }
}

onMounted(fetchAvailableMenuItems);

const menuTitle = ref<string>("");
const menuItems = ref<Array<MenuItemType>>([]);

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
        custom_link: "",
        gid: "",
    };
    customLinkError.value = null;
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

const newMenu = ref<MenuItemType>({
    name: "",
    link: "",
    custom_link: "",
    gid: "",
});

const updateItemIndex = ref<Array<number | string> | false>(false);

function saveNewMenu(): void {
    if (newMenu.value.custom_link && !isValidCustomLink(newMenu.value.custom_link)) {
        customLinkError.value = "The custom link field must be a valid URL";
        return;
    }
    if (updateItemIndex.value === false) {
        menuItems.value.push({
            name: newMenu.value.name,
            link: newMenu.value.link,
            custom_link: newMenu.value.custom_link,
            gid: newMenu.value.gid,
            links: [],
        });
    } else {
        if (updateItemIndex.value.length === 1) {
            menuItems.value[updateItemIndex.value[0]].name = newMenu.value.name;
            menuItems.value[updateItemIndex.value[0]].link = newMenu.value.link;
            menuItems.value[updateItemIndex.value[0]].custom_link = newMenu.value.custom_link;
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
            ].custom_link = newMenu.value.custom_link;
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
            ].links[updateItemIndex.value[2]].custom_link =
                newMenu.value.custom_link;
            menuItems.value[updateItemIndex.value[0]].links[
                updateItemIndex.value[1]
            ].links[updateItemIndex.value[2]].gid = newMenu.value.gid;
        }
    }

    updateItemIndex.value = false;

    closeOffcanvas();
}

function updateImplementation(arrayIndexes: Array<number | string>): void {
    updateItemIndex.value = arrayIndexes;

    if (arrayIndexes.length === 1) {
        newMenu.value = {
            name: menuItems.value[arrayIndexes[0]].name,
            link: menuItems.value[arrayIndexes[0]].link,
            custom_link: menuItems.value[arrayIndexes[0]].custom_link,
            gid: menuItems.value[arrayIndexes[0]].gid,
        };
    }

    if (arrayIndexes.length === 2) {
        newMenu.value = {
            name: menuItems.value[arrayIndexes[0]].links[arrayIndexes[1]].name,
            link: menuItems.value[arrayIndexes[0]].links[arrayIndexes[1]].link,
            custom_link: menuItems.value[arrayIndexes[0]].links[arrayIndexes[1]].custom_link,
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
            custom_link: menuItems.value[arrayIndexes[0]].links[arrayIndexes[1]].links[
                arrayIndexes[2]
                ].custom_link,
            gid: menuItems.value[arrayIndexes[0]].links[arrayIndexes[1]].links[
                arrayIndexes[2]
            ].gid,
        };
    }

    toggleMenuEntry.value = true;
}

const menuError = ref({});

async function storeMenu(): void {
    try {
        const formData = {
            name: menuTitle.value,
            items: menuItems.value,
        };
        const response = await saveMenu(formData);
        router.push({
            name: "navigation-update",
            params: { slug: response.data.slug },
        });
        menuError.value = {};
        toast.success("Menu saved successfully");
    } catch (error) {
        if (error.response.status === 422) {
            menuError.value = error.response.data.errors;
        }
        toast.error(error.response.data.message);
    }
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
</script>

<template>
    <Layout>
        <Header />
        <main class="">
            <AsideMenu />
            <section class="pl-[282px]">
                <div class="max-w-[1139px] p-8 pr-16 laptop-md:pr-[92px] bg-white mx-auto">
                    <h2 class="text-3xl">
                        <router-link
                            :to="{ name: 'navigation' }"
                            class="inline-flex items-center border-r border-base-30 gap-4 mr-4 pr-4 hover:text-primary-100"
                        >
                            <ArrowLeftSvg />
                        </router-link>
                        {{ computedMenuTitle }}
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
                            <div
                                class="px-6 py-4 whitespace-nowrap text-center text-sm bg-base-150 rounded-2xl"
                                v-else
                            >
                                Menu doesn't have any items.
                            </div>
                        </div>
                        <Button
                            :outline="true"
                            class="py-[11px] px-6 mt-6 inline-flex items-center gap-1"
                            @click="toggleMenu"
                        >
                            <AddSvg />
                            Add Menu Item
                        </Button>
                    </div>
                    <div class="border-b border-base-20 mt-6 mb-8"></div>
                    <Button class="px-6 py-2" @button-clicked="storeMenu"
                        >Save</Button
                    >
                </div>
                <!-- translate-x-full -->
                <transition name="slide">
                    <asyncOffcanvas
                        v-if="toggleMenuEntry"
                        @close="closeOffcanvas"
                        v-model:name="newMenu.name"
                        v-model:link="newMenu.link"
                        v-model:custom_link="newMenu.custom_link"
                        v-model:gid="newMenu.gid"
                        :menu-items="availableMenuItem"
                        v-model:validation_error="customLinkError"
                        :error="menuError"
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
