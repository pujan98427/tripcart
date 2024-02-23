<script setup lang="ts">
import Button from "@/components/Button.vue";
import ButtonOutline from "@/components/ButtonOutline.vue";
import Heading from "@/components/Header.vue";
import Input from "@/components/Input.vue";
import Subdued from "@/components/Subdued.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import ArrowDownSvg from "@/svgs/ArrowDownSvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import { createToaster } from "@/toast";
import axios, { AxiosResponse } from "axios";
import { onMounted, ref } from "vue";
import { useRoute } from "vue-router";
import ValidationError from "@/components/ValidationError.vue";
import { useAuthStore } from "@/store/useAuthStore.js";

const toast = createToaster();
const route = useRoute();
const useAuth = useAuthStore();
const routeSlug = ref(null);
const extraService = ref([]);

interface extraServiceItemValidationError {
    title: Array<string>;
    price: Array<string>;
    description: Array<string>;
}

onMounted(() => {
    routeSlug.value = route.params.slug;
    fetchSingleExtraService();
});

const extraServiceItemValidationErrors = ref<extraServiceItemValidationError>({
    title: [],
    price: [],
    description: [],
});

const addExtraService = (): void => {
    extraService.value.extra_service_items.push({
        title: "",
        price: "",
        description: "",
    });
};

const fetchSingleExtraService = () => {
    axios
        .get(`/api/v1/single-extra-service/${routeSlug.value}`)
        .then((response) => {
            extraService.value = response.data;
            extraService.value.extra_service_items.map((item) => {
                item.price = (useAuth.user.currency ?? '') + item.price
                return item;
            });
        })
        .catch((error) => {});
};

const updateExtraServiceItem = () => {
    extraServiceItemValidationErrors.value = [];

    const temp = extraService.value.extra_service_items.map((item) => {
        if(item.price.includes(useAuth.user.currency)){
            item.price = item.price.replace(useAuth.user.currency, '');
        }
        return item;
    });

    axios
        .put(`/api/v1/extra-services/${extraService.value.slug}`, {
            title: extraService.value.title,
            serviceItems: temp,
        })
        .then((response: AxiosResponse) => {
            extraService.value.extra_service_items.map((item) => {
                item.price = (useAuth.user.currency ?? '') + item.price;
            })
            extraServiceItemValidationErrors.value = [];
            toast.success('Updated Successfully');
        })
        .catch((error) => {
            extraServiceItemValidationErrors.value = error.response.data.errors;
            extraService.value.extra_service_items.map((item) => {
                item.price = (useAuth.user.currency ?? '') + item.price;
            })
            toast.error('Error while creating extra service');
        });
};
const deleteServiceItem = (index, slug = null) => {
    if (slug) {
        axios
            .delete(`/api/v1/extra-services-item/${slug}`)
            .then((response: AxiosResponse) => {
                extraService.value.extra_service_items.splice(index, 1);
                toast.success("Deleted Successfully");
            })
            .catch((error) => {
                toast.error("Error while deleting extra service item");
            });
    } else {
        extraServiceItemValidationErrors.value = [];
        extraService.value.extra_service_items.splice(index, 1);
    }
};

/*
 *  Validation Error Message in Extra Service Item
 */
function errorMessage(index: number, field: string): Array<string | null> {
    if (
        extraServiceItemValidationErrors.value[`serviceItems.${index}.${field}`]
    ) {
        return extraServiceItemValidationErrors.value[
            `serviceItems.${index}.${field}`
        ];
    }
    return [];
}
const changeInput = (showUnit = true, price, index) => {
    if(showUnit){
        if(!extraService.value.extra_service_items[index].price.includes(useAuth.user.currency)){
            extraService.value.extra_service_items[index].price =  `${useAuth.user.currency ?? ''}${price}`
        }
    } else{
        if(extraService.value.extra_service_items[index].price.includes(useAuth.user.currency)) {
            extraService.value.extra_service_items[index].price = price.replace(useAuth.user.currency, '');
        }else{
            extraService.value.extra_service_items[index].price = price;
        }
    }
}
</script>

<template>
    <layout>
        <heading />
        <main>
            <aside-menu />
            <section class="pl-[298px]">
                <div class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto">
                    <form @submit.prevent="updateExtraServiceItem">
                        <h2 class="text-xl text-base-90">
                            Add New Extra Services
                        </h2>
                        <subdued>
                            Add one or more of this extra service. Traveller
                            will be able to selecct one of the option.
                        </subdued>
                        <div class="border-t border-base-20 mt-4 mb-10"></div>
                        <input
                            type="text"
                            class="text-4xl openInput text-base-100 font-medium p-1 w-full"
                            placeholder="Untitled"
                            autofocus
                            v-model="extraService.title"
                        />

                        <div class="border-t border-base-20 mb-6 mt-4"></div>
                        <div
                            class="text-left bg-white mt-8 border border-base-20 rounded-lg small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden"
                        >
                            <table class="w-full rounded-lg">
                                <thead class="w-full">
                                    <tr class="rounded-t-2xl bg-base-10">
                                        <th
                                            class="px-6 py-3 border-b border-base-20 text-base-70 text-left font-medium text-xs"
                                        >
                                            <span
                                                class="align-middle inline-flex items-center gap-1"
                                                >Title
                                                <span class="inline-block">
                                                    <ArrowDownSvg />
                                                </span>
                                            </span>
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b max-w-[461px] text-left border-base-20 text-base-70 font-medium text-xs"
                                        >
                                            Price
                                        </th>

                                        <th
                                            class="px-6 py-3 border-b max-w-[461px] text-left border-gray-200 text-base-70 font-medium text-xs"
                                        >
                                            Description
                                        </th>

                                        <th
                                            class="px-6 py-3 border-b border-gray-200 text-base-70 font-medium text-xs"
                                        >
                                            Actions
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="w-full">
                                    <template
                                        v-for="(
                                            service, index
                                        ) in extraService.extra_service_items"
                                        :key="index"
                                    >
                                        <tr
                                            class="odd:bg-base-150 rounded-2xl border-b border-light last:border-b-0"
                                        >
                                            <td
                                                class="px-6 py-4 tablet-md:min-w-[300px] whitespace-nowrap relative font-medium text-sm text-base-100 text-left align-middle"
                                            >
                                                <textarea
                                                    v-model="service.title"
                                                    placeholder="Title here"
                                                    class="XtraTitle openInput w-full resize-none text-sm font-medium pt-5"
                                                    v-autoResize
                                                ></textarea>
                                                <ValidationError
                                                    :errors="
                                                        errorMessage(
                                                            index,
                                                            'title',
                                                        )
                                                    "
                                                />
                                            </td>

                                            <td class="px-6 py-4 text-sm">
                                                <input
                                                    type="text"
                                                    @focusout="changeInput(true, service.price, index)"
                                                    @focusin="changeInput(false, service.price, index)"
                                                    class="openInput text-sm font-medium"
                                                    placeholder="250"
                                                    v-model="service.price"
                                                />
                                                <ValidationError
                                                    :errors="
                                                        errorMessage(
                                                            index,
                                                            'price',
                                                        )
                                                    "
                                                />
                                            </td>

                                            <td class="px-6 py-4 text-sm">
                                                <input
                                                    type="text"
                                                    class="openInput text-sm font-medium"
                                                    placeholder="Description here"
                                                    v-model="
                                                        service.description
                                                    "
                                                />
                                                <ValidationError
                                                    :errors="
                                                        errorMessage(
                                                            index,
                                                            'description',
                                                        )
                                                    "
                                                />
                                            </td>

                                            <td class="px-6 py-4">
                                                <span
                                                    class="inline-block relative hoverElement text-alert-red hover:text-alert-red/90 cursor-pointer"
                                                    @click="
                                                        deleteServiceItem(
                                                            index,
                                                            service.slug,
                                                        )
                                                    "
                                                >
                                                    <DeleteSvg />
                                                    <span
                                                        class="invisible absolute left-1/2 -translate-x-1/2 py-2 px-3 hoveringElement bg-base-50 text-white text-xs top-[calc(100%_+_20px)] rounded-lg transition-all duration-300"
                                                    >
                                                        <span
                                                            class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-50"
                                                        ></span>
                                                        Delete
                                                    </span>
                                                </span>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                        <ButtonOutline
                            class="py-[7px] px-6 mt-4"
                            @click="addExtraService"
                        >
                            Add More Options
                        </ButtonOutline>
                        <div class="border-t border-base-20 mb-6 mt-6"></div>
                        <div class="flex gap-4 mt-4">
                            <Button type="submit" class="py-[7px] px-6">
                                Save
                            </Button>

                            <router-link
                                class="inline-block relative hoverElement text-base-50 hover:text-primary-100 cursor-pointer"
                                :to="{
                                    name: 'trip-extra-services',
                                }"
                            >
                                <ButtonOutline class="py-[7px] px-6">
                                    Cancel
                                </ButtonOutline>
                            </router-link>
                        </div>
                    </form>
                </div>
            </section>
        </main>
    </layout>
</template>
