<script setup lang="ts">
import Button from '@/components/Button.vue';
import ButtonOutline from '@/components/ButtonOutline.vue';
import Heading from '@/components/Header.vue';
import Input from '@/components/Input.vue';
import Subdued from '@/components/Subdued.vue';
import ValidationError from '@/components/ValidationError.vue';
import Layout from '@/layouts/Layout.vue';
import AsideMenu from '@/layouts/aside/AsideMenu.vue';
import ArrowDownSvg from '@/svgs/ArrowDownSvg.vue';
import DeleteSvg from '@/svgs/DeleteSvg.vue';
import { createToaster } from '@/toast';
import axios, { AxiosResponse } from 'axios';
import { ref, onMounted } from 'vue';
import { useRouter } from 'vue-router';
import AddSvg from "@/svgs/AddSvg.vue";

const router = useRouter();
const toast = createToaster();
const formData = ref<extraServiceItemInterface>([]);

interface ExtraServiceInterface {
    title: string;
}

interface extraServiceValidationErrorsInterface {
    title: string;
}

const extraService = ref<ExtraServiceInterface>({
    title: '',
});

const extraServiceValidationErrors = ref<extraServiceValidationErrorsInterface>(
    {
        title: '',
    },
);

onMounted(() => {
    addExtraService();
})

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
        title: '',
        price: '',
        description: '',
    });
};

const createExtraService = () => {
    axios
        .post('/api/v1/extra-services', {
            title: extraService.value.title,
            serviceItems: formData.value,
        })
        .then((response: AxiosResponse) => {
            // console.log('extra services created successfully');
            router.push({name:'trip-extra-services'});
            toast.success('Created Successfully');
        })
        .catch((error) => {
            extraServiceValidationErrors.value = error.response.data.errors;
            toast.error('Error while creating extra service');
        });
};
const deleteServiceItem = (index) => {
    formData.value.splice(index, 1);
}
</script>

<template>
    <layout>
        <heading />
        <main>
            <aside-menu />
            <section class="pl-[298px]">
                <div class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto">
                    <form @submit.prevent="createExtraService">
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
                        <!--                       TODO: validation not coming in single line-->
                        <subdued>
                            Organize and categorize your listings based on
                            pricing tiers.
                        </subdued>

                        <div class="border-t border-base-20 mb-6 mt-3"></div>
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
                                        v-for="(service, index) in formData"
                                        :key="index"
                                    >
                                        <tr
                                            class="odd:bg-base-150 rounded-2xl border-b border-light last:border-b-0"
                                        >
                                            <td
                                                class="px-6 py-4 tablet-md:min-w-[300px] whitespace-nowrap relative font-medium text-sm text-base-100 text-left align-middle"
                                            >
                                                <input
                                                    type="text"
                                                    class="XtraTitle openInput text-sm font-medium"
                                                    placeholder="Airport Pickup in Taxi"
                                                    v-model="service.title"
                                                />
                                            </td>

                                            <td class="px-6 py-4 text-sm">
                                                <input
                                                    type="text"
                                                    class="openInput text-sm font-medium"
                                                    placeholder="$ 250"
                                                    v-model="service.price"
                                                />
                                            </td>

                                            <td class="px-6 py-4 text-sm">
                                                <textarea
                                                    v-model="
                                                        service.description
                                                    "
                                                    class="w-full border p-2"
                                                ></textarea>
                                            </td>

                                            <td class="px-6 py-4">
                                                <span
                                                    class="inline-block relative hoverElement text-alert-red hover:text-alert-red/90 cursor-pointer"
                                                    @click="deleteServiceItem(index)"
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
                            <AddSvg />
                            Add More Options
                        </ButtonOutline>

                        <div class="border-t border-base-20 mb-6 mt-6"></div>

                        <div class="flex gap-4 mt-6">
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
