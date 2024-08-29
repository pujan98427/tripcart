<script setup lang="ts">
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
import Button from "@/components/Button.vue";
import ButtonOutline from "@/components/ButtonOutline.vue";
import Heading from "@/components/Header.vue";
import Input from "@/components/Input.vue";
import Subdued from "@/components/Subdued.vue";
import ValidationError from "@/components/ValidationError.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import ArrowDownSvg from "@/svgs/ArrowDownSvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import { createToaster } from "@/toast";
import { ref, onMounted } from "vue";
import { useRouter } from "vue-router";
import AddSvg from "@/svgs/AddSvg.vue";
import { useAuthStore } from "@/store/useAuthStore";
import { getCurrency, saveExtraService } from "@/services/trip";
import UploadSvg from "@/svgs/UploadSvg.vue";
import SelectFile from "@/pages/Gallery/SelectFile.vue";

const router = useRouter();
const toast = createToaster();
const useAuth = useAuthStore();
const formData = ref<extraServiceItemInterface>([]);
const currency = ref("");
const serviceIndex = ref("");

interface ExtraServiceInterface {
    title: string;
}

interface extraServiceValidationErrorsInterface {
    title: string;
}

const extraService = ref<ExtraServiceInterface>({
    title: "",
});

const extraServiceValidationErrors = ref<extraServiceValidationErrorsInterface>(
    {
        title: "",
    },
);

onMounted(() => {
    addExtraService();
    getCurrencies();
});

interface extraServiceItemInterface {
    title?: string;
    price?: number;
    description?: string;
}

interface extraServiceItemValidationError {
    title: Array<string>;
    price: Array<string>;
    description: Array<string>;
}

const extraServiceItemValidationErrors = ref<extraServiceItemValidationError>({
    title: [],
    price: [],
    description: [],
});

const addExtraService = (): void => {
    formData.value.push({
        gallery_id:"",
        image:"",
        title: "",
        price: "",
        description: "",
    });
};
function selectThisImage(image, socialType = null) {
    formData.value[serviceIndex.value].gallery_id=image.id;
    formData.value[serviceIndex.value].image=image.path;
}
const deleteImage= async (index): void => {
    try{
        formData.value[index].gallery_id=null;
        formData.value[index].image=null;
        toast.success("Deleted Successfully");
    }catch (error) {
        toast.error("Error while deleting add-on item");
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
    }catch (e) {}
};

const createExtraService = async () => {
    try{
        if (extraService.value.title == '') {
            extraServiceValidationErrors.value.title = ['The title is required'];
            return;
        }
        extraServiceValidationErrors.value = [];
        extraServiceItemValidationErrors.value = [];
        const response = await saveExtraService({
            title: extraService.value.title,
            serviceItems: formData.value,
        });
        if(response?.data?.data?.extraService?.slug){
            await router.push({
                name: "trip-extra-services-edit",
                params: { slug: response?.data?.data?.extraService?.slug },
            });
        }
        toast.success("Created Successfully");
    }catch (error) {
        extraServiceValidationErrors.value = error?.response?.data?.errors;
        extraServiceItemValidationErrors.value = error?.response?.data?.errors;
        // toast.error("Error while creating extra service");        
    }
};
const deleteServiceItem = (index) => {
    extraServiceItemValidationErrors.value = [];
    formData.value.splice(index, 1);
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
            <section class="pl-[282px]">
                <div class="max-w-[1139px] p-8 bg-white mx-auto">
                    <form @submit.prevent="createExtraService">
                        <div class="flex items-baseline justify-left">
                            <router-link :to="{ name: 'trip-extra-services' }" class="hover:text-primary-100 border-r border-base-30 mr-4 pr-4">
                                <ArrowLeftSvg />
                            </router-link>
                            <div class="">
                                <h2 class="text-xl text-base-90">Add New Add-ons</h2>
                                <subdued>
                                    Add one or more of this add-on. Traveller will be
                                    able to select one of the option.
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
                        <ValidationError
                            :errors="extraServiceValidationErrors.title"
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
                                        class="px-6 py-3 border-b  text-center border-base-20 text-base-70 font-medium text-sm"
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
                                        class="px-6 text-center w-[150px] py-3 border-b border-base-20 text-base-70 font-medium text-sm"
                                    >
                                        Actions
                                    </th>
                                </tr>
                                </thead>
                                <tbody class="w-full">
                                <transition-group name="slide-up" appear>
                                    <tr
                                        v-for="(service, index) in formData"
                                        :key="index"
                                        class="odd:bg-base-150 rounded-2xl border-b border-base-20 last:border-b-0"
                                    >
                                    <td class="px-6 py-4 text-sm">
                                        <div class="w-16 h-16 overflow-hidden group rounded-lg relative" v-if="service?.image">
                                                <img  class="w-full h-full object-cover" :src="service.image" alt="" srcset="">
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
                                                    placeholder="Title here"
                                                    class="XtraTitle openInput w-full resize-none  font-medium pt-5 "
                                                    v-model="service.title"
                                                    v-autoResize
                                                ></textarea>
                                            <!-- <div contenteditable="true" v-model="service.title" class="XtraTitle openInput w-full max-w-[300px] text-sm font-medium " placeholder="Title here" ></div>     -->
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
                                                class="openInput   text-center "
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
                                                
                                                 placeholder="Description here"
                                                    v-model="
                                                        service.description
                                                    "
                                                    class="w-full openInput"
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
                                                    class="inline-block relative group text-alert-red hover:text-alert-red/90 cursor-pointer"
                                                    @click="
                                                        deleteServiceItem(index)
                                                    "
                                                >
                                                    <DeleteSvg />
                                                    <span
                                                        class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
                                                    >
                                                        <span
                                                            class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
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

                        <div class="border-t border-base-20 mb-8 mt-6"></div>

                        <div class="flex gap-4 ">
                            <Button type="submit" class="py-2.5 px-6">
                                Save
                            </Button>

                        </div>
                    </form>
                </div>
            </section>
        </main>
        <select-file ref="featuredImage" title="Featured Image apple" @file-selected="selectThisImage"/>
    </layout>
</template>
<style>
[contenteditable="true"]:empty:before {
    content: attr(placeholder);
    pointer-events: none;
    color: rgb(185, 192, 212, 1);
    display: block; /* For Firefox */
}
</style>
