<script setup lang="ts">
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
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
import {
    deleteExtraServiceItem,
    deleteExtraServiceItemImage,
    getCurrency,
    getExtraServiceBySlug,
    updateExtraService,
    arrangeExtraService
} from "@/services/trip";
import AddSvg from "@/svgs/AddSvg.vue";
import UploadSvg from "@/svgs/UploadSvg.vue";
import SelectFile from "@/pages/Gallery/SelectFile.vue";
import draggable from "vuedraggable";
import DragSvg from "@/svgs/DragSvg.vue";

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
        gallery_id: "",
        image: "",
        title: "",
        price: "",
        description: "",
    });
};
function selectThisImage(image, socialType = null) {
    extraService.value.extra_service_items[serviceIndex.value].gallery_id =
        image.id;
    extraService.value.extra_service_items[serviceIndex.value].image =
        image.path;
}

const deleteImage = async (index, image_id): void => {
    try {
        await deleteExtraServiceItemImage(image_id);
        extraService.value.extra_service_items[index].gallery_id = null;
        extraService.value.extra_service_items[index].image = null;
        toast.success("Deleted Successfully");
    } catch (error) {
        toast.error("Error while deleting add-on item");
    }
};
const getCurrencies = async () => {
    try {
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
    } catch (error) {
        console.log(error.message);
    }
};

const fetchSingleExtraService = async () => {
    try {
        const response = await getExtraServiceBySlug(routeSlug.value);
        extraService.value = response.data;
    } catch (error) {
        console.log(error.message);
    }
};

const updateExtraServiceItem = async () => {
    try {
        extraServiceItemValidationErrors.value = [];
        await updateExtraService(extraService.value.slug, {
            title: extraService.value.title,
            serviceItems: extraService.value.extra_service_items,
        });
        extraServiceItemValidationErrors.value = [];
        toast.success("Updated Successfully");
    } catch (error) {
        extraServiceItemValidationErrors.value = error.response.data.errors;
        toast.error("Error while creating add-on item");
    }
};
const deleteServiceItem = async (index, slug = null) => {
    if (slug) {
        try {
            await deleteExtraServiceItem(slug);
            extraService.value.extra_service_items.splice(index, 1);
            toast.success("Deleted Successfully");
        } catch (error) {
            toast.error("Error while deleting add-on item");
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

const arrangeItemServices = async (event: any): void => {
    try {
        await arrangeExtraService(extraService.value.extra_service_items.map((item) => item.slug));
        toast.success("Services arranged successfully.");
    } catch (error) {
        toast.error("Error while arranging addon services.");
    }
};

</script>

<template>
    <layout>
        <heading />
        <main>
            <aside-menu />
            <section class="pl-[282px]">
                <div class="max-w-[1139px] p-8 bg-white mx-auto">
                    <form @submit.prevent="updateExtraServiceItem">
                        <div class="flex items-baseline justify-left">
                            <router-link
                                :to="{ name: 'trip-extra-services' }"
                                class="hover:text-primary-100 border-r border-base-30 mr-4 pr-4"
                            >
                                <ArrowLeftSvg />
                            </router-link>
                            <div class="">
                                <h2 class="text-xl text-base-90">
                                    Edit New Add-ons
                                </h2>
                                <subdued>
                                    Add one or more of this add-on. Traveller
                                    will be able to select one of the option.
                                </subdued>
                            </div>
                        </div>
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
                            <table class="w-full  rounded-lg table">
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
                                            >
                                                Title
                                            </span>
                                        </th>
                                        <th
                                            class="px-6 py-3 text-center border-b   border-base-20 text-base-70 font-medium text-sm"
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

                                <draggable
                                    tag="tbody"
                                    v-model="extraService.extra_service_items"
                                    class="w-full"
                                    group="userBlockLayouts"
                                    item-key="id"
                                    @update="arrangeItemServices"
                                    @end="drag = false"
                                    @start="drag = true"
                                    handle=".handle"
                                >
                                    <template
                                        #item="{ element: service, index }"
                                    >
                                        <transition-group
                                            tag="tr"
                                            class="odd:bg-base-150 relative rounded-2xl border-b border-base-20 last:border-b-0"
                                            name="slide-up"
                                            appear
                                        >
                                            <td
                                                class="px-6 py-4 text-sm w-[180px] whitespace-nowrap"
                                            >
                                                <span
                                                    class="text-base-50 handle hover:text-primary-100 absolute left-0 top-2/4 -translate-x-2/4 -translate-y-2/4 bg-white cursor-pointer"
                                                >
                                                    <DragSvg />
                                                </span>
                                                <div
                                                    class="w-16 h-16 overflow-hidden group rounded-lg relative"
                                                    v-if="service?.image"
                                                >
                                                    <img
                                                        class="w-full h-full object-cover"
                                                        :src="service.image"
                                                        alt=""
                                                        srcset=""
                                                    />
                                                    <span
                                                        @click="
                                                            deleteImage(
                                                                index,
                                                                service.image_id,
                                                            )
                                                        "
                                                        class="absolute opacity-0 group-hover:opacity-100 transition-all duration-300 ease-in-out top-2/4 left-2/4 -translate-x-2/4 -translate-y-2/4 bg-white rounded-full p-1 text-alert-red hover:text-alert-red/90 cursor-pointer"
                                                        ><DeleteSvg
                                                    /></span>
                                                </div>
                                                <div
                                                    v-else
                                                    class="rounded-lg cursor-pointer text-center w-full"
                                                    @click="
                                                        $refs.featuredImage.openDialog();
                                                        serviceIndex = index;
                                                    "
                                                >
                                                    <span
                                                        class="inline-block text-center text-primary-100"
                                                    >
                                                        <UploadSvg />
                                                    </span>
                                                    <p class="text-sm">
                                                        <span
                                                            class="font-semibold text-primary-100"
                                                        >
                                                            Click to upload
                                                        </span>
                                                    </p>
                                                </div>
                                            </td>
                                            <td
                                                class="px-6 py-4 tablet-md:min-w-[300px] whitespace-nowrap relative font-medium text-[14px] text-base-100 text-left align-middle"
                                            >
                                                <textarea
                                                    v-model="service.title"
                                                    placeholder="Title here"
                                                    class="XtraTitle   w-full py-2.5 px-4 rounded shadow-1  border border-base-30  resize-none [field-sizing:content]"
                                                  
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

                                            <td
                                                class="px-6 py-4 w-[155px] text-center text-[14px]"
                                            >
                                                <Input
                                                    type="text"
                                                    class="text-center font-medium !w-16"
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

                                            <td class="px-6 py-4 text-[14px]">
                                                <textarea
                                                    type="text"
                                                    class="w-full py-2.5 px-4 rounded shadow-1  border border-base-30  resize-none [field-sizing:content]"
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
                                                        class="invisible absolute left-1/2 -translate-x-1/2 py-2 px-3 hoveringElement bg-base-100 text-white text-xs top-[calc(100%_+_20px)] rounded-lg transition-all duration-300"
                                                    >
                                                        <span
                                                            class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-100"
                                                        ></span>
                                                        Delete
                                                    </span>
                                                </span>
                                            </td>
                                        </transition-group>
                                    </template>
                                </draggable>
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
                        </div>
                    </form>
                </div>
            </section>
        </main>
        <select-file
            ref="featuredImage"
            title="Featured Image apple"
            @file-selected="selectThisImage"
        />
    </layout>
</template>
