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
import { onMounted, ref } from "vue";
import { useRoute } from "vue-router";
import ValidationError from "@/components/ValidationError.vue";
import { useAuthStore } from "@/store/useAuthStore";
import { deleteExtraServiceItem,deleteExtraServiceItemImage, getCurrency, getExtraServiceBySlug, updateExtraService } from "@/services/trip";
import AddSvg from "@/svgs/AddSvg.vue";
import UploadSvg from "@/svgs/UploadSvg.vue";
import SelectFile from "@/pages/Gallery/SelectFile.vue";
const toast = createToaster();
const route = useRoute();
const useAuth = useAuthStore();
const routeSlug = ref(null);
const extraService = ref([]);
const currency = ref("");
const serviceIndex = ref("");

interface extraServiceItemValidationError {
    title: Array<string>;
    price: Array<string>;
    description: Array<string>;
}

onMounted(() => {
    routeSlug.value = route.params.slug;
    fetchSingleExtraService();
    getCurrencies();
});

const extraServiceItemValidationErrors = ref<extraServiceItemValidationError>({
    title: [],
    price: [],
    description: [],
});

const addExtraService = (): void => {
    extraService.value.extra_service_items.push({
        gallery_id:"",
        image:"",
        title: "",
        price: "",
        description: ""
    });
};
function selectThisImage(image, socialType = null) {
    extraService.value.extra_service_items[serviceIndex.value].gallery_id=image.id;
    extraService.value.extra_service_items[serviceIndex.value].image=image.path;
}

const deleteImage= async (index, image_id): void => {
    try{
        await deleteExtraServiceItemImage(image_id);
        extraService.value.extra_service_items[index].gallery_id=null;
        extraService.value.extra_service_items[index].image=null;
        toast.success("Deleted Successfully");
    }catch (error) {
        toast.error("Error while deleting extra service item");
    }
}
const getCurrencies = async () => {
    try{
        const response = await getCurrency();
        let currencies = response.data;

        if (useAuth.user.currency != null) {
            currencies.map((data) => {
                if (data.symbol === useAuth.user.currency) {
                    currency.value =
                        data.code.toUpperCase() + " " + data.symbol;
                }
            });
        }
    }catch (error) {
        console.log(error.message);
    }
};

const fetchSingleExtraService = async () => {
    try{
        const response = await getExtraServiceBySlug(routeSlug.value);
        extraService.value = response.data;
    }catch (error) {
        console.log(error.message);
    }
};

const updateExtraServiceItem = async () => {
    try{
        extraServiceItemValidationErrors.value = [];
        await updateExtraService(extraService.value.slug, {
            title: extraService.value.title,
            serviceItems: extraService.value.extra_service_items,
        });
        extraServiceItemValidationErrors.value = [];
        toast.success("Updated Successfully");
    }catch (error) {
        extraServiceItemValidationErrors.value = error.response.data.errors;
        toast.error("Error while creating extra service");
    }
};
const deleteServiceItem = async (index, slug = null) => {
    if (slug) {
        try{
            await deleteExtraServiceItem(slug);
            extraService.value.extra_service_items.splice(index, 1);
            toast.success("Deleted Successfully");
        }catch (error) {
            toast.error("Error while deleting extra service item");
        }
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
</script>

<template>
    <layout>
        <heading />
        <main>
            <aside-menu />
            <section class="pl-[298px]">
                <div class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto">
                    <form @submit.prevent="updateExtraServiceItem">
                        <h2 class="text-xl text-base-90">Edit New Add-ons</h2>
                        <subdued>
                            Edit one or more of this add-on. Traveller will be
                            able to select one of the option.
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
                                        class="px-6 py-3 border-b w-[202px] text-left border-base-20 text-base-70 font-medium text-sm"
                                    >
                                        Uploads
                                    </th>
                                    <th
                                        class="px-6 py-3 border-b border-base-20 text-base-70 text-left font-medium text-sm"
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
                                        class="px-6 py-3  text-center border-b max-w-[461px] text-left border-base-20 text-base-70 font-medium text-sm"
                                    >
                                        Price
                                        <span v-if="currency.length > 0"
                                        >({{ currency }})</span
                                        >
                                    </th>

                                    <th
                                        class="px-6 py-3 border-b w-[400px] text-left border-base-20 text-base-70 font-medium text-sm"
                                    >
                                        Description
                                    </th>

                                    <th
                                        class="px-6 py-3 text-center w-[150px] border-b border-base-20 text-base-70 font-medium text-sm"
                                    >
                                        Actions
                                    </th>
                                </tr>
                                </thead>
                                <tbody class="w-full">
                                    <transition-group name="slide-up" appear>
                                        <tr
                                            v-for="(
                                                service, index
                                            ) in extraService.extra_service_items"
                                            :key="index"
                                            class="odd:bg-base-150 rounded-2xl border-b border-light last:border-b-0"
                                        >

                                        <td class="px-6 py-4 text-sm">  
                                            <div class="w-16 h-16 overflow-hidden group rounded-lg relative" v-if="service?.image">
                                                <img  class="w-full h-full " :src="service.image" alt="" srcset="">
                                                <span @click="deleteImage(index, service.image_id)" class="absolute opacity-0 group-hover:opacity-100  transition-all duration-300 ease-in-out top-2/4 left-2/4 -translate-x-2/4 -translate-y-2/4 bg-white rounded-full p-1 text-alert-red hover:text-alert-red/90 cursor-pointer"><DeleteSvg  /></span>
                                            </div>
                                            <div v-else
                                                    class="rounded-lg  cursor-pointer text-center  w-full"
                                                    @click="$refs.featuredImage.openDialog(); serviceIndex = index"
                                                >
                                                    <span
                                                        class="inline-block text-center text-primary-100"
                                                    >
                                                        
                                                        <UploadSvg />
                                                    </span>
                                                    <p class="text-sm">
                                                        <span class="font-semibold text-primary-100"> Click to upload </span>
                                                    </p>
                                                </div>
                                            </td>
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

                                            <td class="px-6 py-4  text-center text-sm">
                                                <input
                                                    type="text"
                                                    class="openInput text-sm text-center font-medium"
                                                    placeholder="250"
                                                    v-model="service.price"
                                                    v-numericOnly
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
                                                <textarea
                                                    type="text"
                                                    class="w-full openInput text-sm "
                                                    placeholder="Description here"
                                                    v-model="
                                                        service.description
                                                    "
                                                ></textarea>
                                                <ValidationError
                                                    :errors="
                                                        errorMessage(
                                                            index,
                                                            'description',
                                                        )
                                                    "
                                                />
                                            </td>

                                            <td class="px-6 py-4 text-center">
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
                                    </transition-group>
                                </tbody>
                            </table>
                        </div>
                        <ButtonOutline
                            class="py-[11px] px-6 mt-4"
                            @click="addExtraService"
                        >
                        <AddSvg />
                            Add More Options
                        </ButtonOutline>
                        <div class="border-t border-base-20 mb-6 mt-6"></div>
                        <div class="flex gap-4 mt-4">
                            <Button type="submit" class="py-2.5 px-6">
                                Save
                            </Button>

                            <router-link
                                class="inline-block relative hoverElement text-base-50 hover:text-primary-100 cursor-pointer"
                                :to="{
                                    name: 'trip-extra-services',
                                }"
                            >
                                <ButtonOutline class="py-2.5 px-6">
                                    Cancel
                                </ButtonOutline>
                            </router-link>
                        </div>
                    </form>
                </div>
            </section>
        </main>
        <select-file ref="featuredImage" title="Featured Image apple" @file-selected="selectThisImage"/>
    </layout>
</template>
