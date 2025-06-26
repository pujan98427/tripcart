<script lang="ts" setup>
import { ref, computed, defineAsyncComponent, onMounted } from "vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Header from "@/components/Header.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
import Subdued from "@/components/Subdued.vue";
import ValidationError from "@/components/ValidationError.vue";
import TheNestedDraggable from "./component/TheNestedDraggable.vue";
import { createToaster } from "@/toast";
import { useRoute } from "vue-router";
import {getMenuBySlug, updateMenuItem, getNavigationList} from '@/services/navigation'
import { MenuItem } from "@/services/navigation/types.ts";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import { isValidCustomLink } from "@/helpers/validatorHelper";

const asyncOffcanvas = defineAsyncComponent(
    () => import("@/pages/Navigation/component/TheOffcanvas.vue"),
);

const availableMenuItem = ref<Array<MenuItem>>([]);
const toast = createToaster();
const location = useRoute();
const menuSlug = location.params.slug;

const menuTitle = ref<string>("");
const menuItems = ref<Array<MenuItem>>([]);

const updateItemIndex = ref<Array<number | string> | false>(false);
const menuError = ref({});
const submitting = ref(false);

const toggleMenuEntry = ref(false);

const newMenu = ref<MenuItem>({
    name: "",
    link: "",
    custom_link: "",
    gid: "",
});
const customLinkError = ref<string | null>(null);

const computedMenuTitle = computed<string>(() => {
    if (menuTitle.value.trim() === "") {
        return "Add Menu";
    }
    return menuTitle.value;
});

async function fetchAvailableMenuItems(): Promise<void> {
    try{
        const response = await getNavigationList();
        availableMenuItem.value = response.data;
    }catch (e){
        toast.error("Unable to fetch items please save your seo first.");
    }
}

async function fetchMenu(): Promise<void> {
    try{
        const response = await getMenuBySlug(menuSlug);
        menuTitle.value = response.data.name;
        menuItems.value = response.data.items;
    }catch (e){
        toast.error("Unable to fetch items.");
    }
}

/**
 * Menu off canvas
 */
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

/**
 * Adding new menu item
 */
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
            menuItems.value[updateItemIndex.value[0]].links[updateItemIndex.value[1]].name = newMenu.value.name;
            menuItems.value[updateItemIndex.value[0]].links[updateItemIndex.value[1]].link = newMenu.value.link;
            menuItems.value[updateItemIndex.value[0]].links[updateItemIndex.value[1]].custom_link = newMenu.value.custom_link;
            menuItems.value[updateItemIndex.value[0]].links[updateItemIndex.value[1]].gid = newMenu.value.gid;
        }

        if (updateItemIndex.value.length === 3) {
            menuItems.value[updateItemIndex.value[0]].links[updateItemIndex.value[1]].links[updateItemIndex.value[2]].name = newMenu.value.name;
            menuItems.value[updateItemIndex.value[0]].links[updateItemIndex.value[1]].links[updateItemIndex.value[2]].link = newMenu.value.link;
            menuItems.value[updateItemIndex.value[0]].links[updateItemIndex.value[1]].links[updateItemIndex.value[2]].custom_link = newMenu.value.custom_link;
            menuItems.value[updateItemIndex.value[0]].links[updateItemIndex.value[1]].links[updateItemIndex.value[2]].gid = newMenu.value.gid;
        }
    }

    updateItemIndex.value = false;

    closeOffcanvas();
}

async function updateMenu(verbose: boolean = true): void {
    try{
        submitting.value = true;
        const formData = {
            name: menuTitle.value,
            items: menuItems.value
        };
        const response = await updateMenuItem(menuSlug, formData);
        menuError.value = {};
        toast.success("Menu updated successfully");
    }catch (error){
        if (error.response.status === 422) {
            menuError.value = error.response.data.errors;
        }
        toast.error(error.response.data.message ?? "Unable to update menu.");
    }finally {
        submitting.value = false;
    }
}

function errorMessage(index: number | string, field: string,): Array<string | null> {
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
            custom_link: menuItems.value[arrayIndexes[0]].custom_link,
            gid: menuItems.value[arrayIndexes[0]].gid,
        };
    }

    if (arrayIndexes.length === 2) {
        newMenu.value = {
            name: menuItems.value[arrayIndexes[0]].links[arrayIndexes[1]].name,
            link: menuItems.value[arrayIndexes[0]].links[arrayIndexes[1]].link,
            gid: menuItems.value[arrayIndexes[0]].links[arrayIndexes[1]].gid,
            custom_link: menuItems.value[arrayIndexes[0]].links[arrayIndexes[1]].custom_link,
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
            custom_link: menuItems.value[arrayIndexes[0]].links[arrayIndexes[1]].links[
                arrayIndexes[2]
                ].custom_link,
        };
    }

    toggleMenuEntry.value = true;
}

onMounted(() => {
    fetchAvailableMenuItems();
    fetchMenu();
});

</script>

<template>
    <Layout>
        <Header />
        <main class="">
            <AsideMenu />
            <section class="pl-[282px]">
                <div class="max-w-[1139px] p-8 pr-16 laptop-md:pr-[80px] bg-white mx-auto">
                    <h2 class="text-3xl">
                        <router-link
                            :to="{ name: 'navigation' }"
                            class="inline-flex items-center gap-4 border-r border-base-30 mr-4 pr-4 hover:text-primary-100"
                        >
                            <ArrowLeftSvg />
                        </router-link>
                        {{ computedMenuTitle }}
                    </h2>

                    <div class="border-b border-base-20 my-6"></div>
                    <div>
                        <div class="flex flex-col tablet-md:flex-row gap-4">
                            <div class="basis-[200px] inline-flex items-center gap-1.5">
                                <label for="email_address" class="text-sm font-semibold text-base-100">Title</label>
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
                            <div class="flex items-center border-b border-base-20 bg-base-10 text-sm font-medium justify-between">
                                <div class="px-6 py-3 flex items-center gap-2">
                                    Menu Items
                                </div>
                                <div class="px-6 py-3">Actions</div>
                            </div>
                            <template v-if="menuItems.length">
                                <the-nested-draggable
                                    v-model="menuItems"
                                    @on-update="(value) => updateImplementation(value)"
                                />
                            </template>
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
                    <Button class="px-6 py-2 inline-flex" @button-clicked="updateMenu"><spinner-svg1 v-if="submitting" class="mt-0.5 mr-1"/>Update</Button>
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
