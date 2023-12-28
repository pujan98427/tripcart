<script setup lang="ts">
import Button from '@/components/Button.vue';
import ButtonOutline from '@/components/ButtonOutline.vue';
import Header from '@/components/Header.vue';
import IconList from '@/components/IconList.vue';
import Input from '@/components/Input.vue';
import SwitchToggle from '@/components/SwitchToggle.vue';
import ValidationError from '@/components/ValidationError.vue';
import Layout from '@/layouts/Layout.vue';
import AsideMenu from '@/layouts/aside/AsideMenu.vue';
import DeleteSvg from '@/svgs/DeleteSvg.vue';
import { createToaster } from '@/toast';
import axios, { AxiosError, AxiosResponse } from 'axios';
import { onMounted, ref } from 'vue';
import AddSvg from '@/svgs/AddSvg.vue'

const toast = createToaster();
const tripinfos = ref<TripInfoInterface>({});
const globalInfos = ref([
    'minimum-age',
    'maximum-age',
    'group-size',
    'activities',
    'difficulty',
]);
interface TripInfoInterface {
    name?: string;
    slug?: string;
    order?: number;
    icon?: string;
    status?: boolean;
}
onMounted(() => {
    fetchTripInfos();
});

const fetchTripInfos = (): void => {
    axios
        .get('/api/v1/trip/trip-infos')
        .then((response: AxiosResponse) => {
            tripinfos.value = response.data.data;
        })
        .catch((error: AxiosError) => {
            toast.error(error.response.data.message);
        });
};

const deleteTripInfo = (slug: string, index?: number): void => {
    if (slug) {
        axios
            .delete(`/api/v1/trip/trip-infos/${slug}`)
            .then((response: AxiosResponse) => {
                toast.success('Trip Info deleted successfully');
                fetchTripInfos();
            })
            .catch((error: AxiosError) => {
                toast.error(error.response.data.message);
                console.log(error);
            });
    } else {
        tripinfos.value.splice(index, 1);
    }
};
const saveInfo = (): void => {
    infoError.value = [];
    axios
        .post(`/api/v1/trip/trip-infos`, { infos: tripinfos.value })
        .then((response: AxiosResponse) => {
            toast.success('Trip Info saved successfully');
            fetchTripInfos();
        })
        .catch((error: AxiosError) => {
            toast.error('Please, validate your data before saving');
            infoError.value = error.response.data.errors;
        });
};
const addTripInfo = (): void => {
    tripinfos.value.push({
        name: '',
        slug: '',
        icon: '',
        status: 1,
    });
};
interface InfoError {
    name?: Array<string>;
    icon?: Array<string>;
}
const infoError = ref<Array<InfoError>>([]);
/**
 * Infos error method
 */
function errorMessage(index: number, field: string): Array<string | null> {
    if (infoError.value[`infos.${index}.${field}`]) {
        return infoError.value[`infos.${index}.${field}`];
    }
    return [];
}
</script>

<template>
    <Layout>
        <main class="flex h-full relative">
            <AsideMenu />
            <div class="flex-1 h-full">
                <Header class="border-l border-[#f4f4f4] justify-end" />
                <section class="pl-8 relative p-8 overflow-hidden">
                    <div class="max-w-[1200px] ml-auto mr-auto">
                        <div class="bg-white  rounded-lg p-8">
                            <div class="flex items-center justify-between">
                                <h1>Trip Info</h1>
                            <Button classes="py-[7px] px-6" @click="saveInfo">
                                Save
                            </Button>
                            
                            </div>
                            
                            <div
                                class="text-left  mt-8 border border-gray-200 rounded-lg    small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden"
                                v-if="tripinfos.length"
                            >
                                <table
                                    class="w-full rounded-lg border-collapse table-fixed"
                                >
                                    <thead class="w-full">
                                        <tr class="rounded-t-2xl bg-gray-25">
                                            <th
                                                class="px-6 py-3 rounded-t-2xl border-b text-left border-gray-200 text-base-70 font-normal text-xs"
                                            >
                                                Title
                                            </th>
                                            <th
                                                class="px-6 py-3 rounded-t-2xl border-b text-left border-gray-200 text-base-70 font-normal text-xs"
                                            >
                                                Icon
                                            </th>

                                            <th
                                                class="px-6 py-3 border-b rounded-t-2xl border-gray-200 text-base-70 font-normal text-xs text-center"
                                            >
                                                Action
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="w-full">
                                        <template
                                            v-for="(info, index) in tripinfos"
                                            :key="index"
                                        >
                                            <tr
                                                class="odd:bg-base-150 rounded-2xl border-b border-light last:border-b-0"
                                            >
                                                <td
                                                    class="px-6 py-4 relative font-medium text-sm text-base-500 text-left align-middle"
                                                >
                                                    <Input
                                                        type="text"
                                                        class="rounded-tl-[0] flex-1 rounded-bl-[0]"
                                                        placeholder="Enter info text"
                                                        v-model="info.name"
                                                    />
                                                    <ValidationError
                                                        :errors="
                                                            errorMessage(
                                                                index,
                                                                'name',
                                                            )
                                                        "
                                                    />
                                                </td>

                                                <td class="px-6 py-4 text-sm">
                                                    <IconList
                                                    
                                                        v-model="info.icon"
                                                        v-if="
                                                            info.slug !==
                                                            'difficulty'
                                                        "
                                                    />
                                                    <ValidationError
                                                        :errors="
                                                            errorMessage(
                                                                index,
                                                                'icon',
                                                            )
                                                        "
                                                    />
                                                </td>

                                                <td
                                                    class="px-6 py-4 text-center whitespace-nowrap"
                                                >
                                                    <span
                                                        class="space-x-6"
                                                        v-if="
                                                            globalInfos.indexOf(
                                                                info.slug,
                                                            ) !== -1
                                                        "
                                                    >
                                                        <SwitchToggle
                                                            v-model="
                                                                info.status
                                                            "
                                                        />
                                                    </span>
                                                    <span
                                                        class="space-x-6"
                                                        v-else
                                                    >
                                                        <span
                                                            class="inline-block relative hoverElement text-base-50 hover:text-primary-100 cursor-pointer"
                                                            @click="
                                                                deleteTripInfo(
                                                                    info.slug,
                                                                    index,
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
                                                    </span>
                                                </td>
                                            </tr>
                                        </template>
                                        <ButtonOutline
                                            classes="py-[11px] gap-2 inline-flex  px-6 m-6  text-sm"
                                            @click="addTripInfo"
                                        >
                                            <span class="inline-flex">
                                                <AddSvg />
                                            </span>
                                            Add Trip Info
                                        </ButtonOutline>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </main>
    </Layout>

</template>
