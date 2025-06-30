<script setup lang="ts">
import Button from "@/components/Button.vue";
import ButtonOutline from "@/components/ButtonOutline.vue";
import Header from "@/components/Header.vue";
import IconList from "@/components/IconList.vue";
import TableLoader from "@/components/TableLoader.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import ValidationError from "@/components/ValidationError.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import { createToaster } from "@/toast";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import { onMounted, ref, onBeforeUnmount } from "vue";
import AddSvg from "@/svgs/AddSvg.vue";
import ToolTip from "@/components/ToolTip.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";

import {
    deleteTripInformation,
    getTripInfo,
    saveTripInfo,
} from "@/services/trip";
import Input from "@/components/Input.vue";

const toast = createToaster();
const tripinfos = ref<TripInfoInterface>({});
const loading = ref(true);
const saveLoading = ref(false);
const globalInfos = ref([
    "duration",
    "age-range",
    "destination",
    "group-size",
    "activities",
    "difficulty",
]);
interface TripInfoInterface {
    name?: string;
    slug?: string;
    order?: number;
    icon?: string;
    status?: boolean;
    show_in_trip_list?: boolean;

}
onMounted(() => {
    fetchTripInfos();
});

const fetchTripInfos = async (): void => {
    try {
        loading.value = true;
        const response = await getTripInfo();
        tripinfos.value = response.data.data;
    } catch (error) {
        toast.error(error.response.data.message);
    } finally {
        loading.value = false;
    }
};

const deleteTripInfo = async (slug: string, index?: number): void => {
    if (slug) {
        try {
            const response = await deleteTripInformation(slug);
            toast.success("Deleted successfully");
            fetchTripInfos();
        } catch (error) {
            toast.error(error.response.data.message);
        }
    } else {
        tripinfos.value.splice(index, 1);
    }
};
const saveInfo = async (): void => {
    saveLoading.value = true
    try {
        infoError.value = [];
        const response = await saveTripInfo({ infos: tripinfos.value });
        toast.success("Saved successfully");
        fetchTripInfos();
    } catch (error) {
        toast.error("Please, validate your data before saving");
        infoError.value = error.response.data.errors;
    } finally{
        saveLoading.value = false
    }
};
const addTripInfo = (): void => {
    tripinfos.value.push({
        name: "",
        slug: "",
        icon: "",
        status: 1,
        show_in_trip_list: 0,
    });
    setTimeout(() => {
        const tripInfoTitle = document.querySelectorAll(".tripInfoTitle");
        if (tripInfoTitle.length > 0) {
            const lastElement = tripInfoTitle[tripInfoTitle.length - 1];
            lastElement.classList.add("lastElementStyle");
            lastElement.focus();
        }
    }, 100);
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
        <Header />
        <AsideMenu />
        <main class="pl-[282px] bg-white overflow-hidden">
            <section class="max-w-[1139px] p-8 pr-16 laptop-md:pr-20 bg-white mx-auto">
                <h2 class="text-3xl">Tour Info</h2>
                <div
                    class="border-t border-base-30 mt-6 mx-[calc(50%_-_50vw)] w-screen"
                ></div>
                <transition name="slide-up" appear>
                    <div class="-mt-6" v-if="loading">
                        <TableLoader />
                    </div>
                </transition>
                <transition name="slide-up" appear>
                    <div class="mt-8" v-if="tripinfos.length > 0 && !loading">
                        <div
                            class="text-left mt-8 border border-base-20 rounded-lg small-v-scroll max-md:overflow-x-auto max-md:overflow-y-hidden"
                        >
                            <table class="w-full rounded-lg">
                                <thead class="w-full rounded-lg">
                                    <tr class="rounded-t-2xl bg-base-10">
                                        <th
                                            class="px-6 py-3 border-b text-left border-base-20 text-base-70 font-medium text-[14px]"
                                        >
                                            Title
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b text-left border-base-20 text-base-70 font-medium text-[14px]"
                                        >
                                            Icon
                                        </th>

                                        <th
                                            class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-[14px] text-right"
                                        >
                                            Action
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-[14px] text-right"
                                        >
                                            Show in Tour Search
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="w-full">
                                    <template
                                        v-for="(info, index) in tripinfos"
                                        :key="index"
                                    >
                                        <transition-group
                                            name="slide-up"
                                            appear
                                        >
                                            <tr
                                                class="odd:bg-base-150 rounded-2xl border-b border-base-20 last:border-b-0"
                                            >
                                                <td
                                                    class="px-6 py-4 md:w-[350px] relative font-medium  text-base-100 text-left align-middle"
                                                >
                                                    <!-- <input type="text" class="tripInfoTitle openInput  text-sm font-medium flex-1"
                                                placeholder="Enter info text" v-model="info.name" /> -->
                                                
                                                    <Input
                                                    class="min-w-[200px]"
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
                                                        class="rounded-lg w-full twelve-cols"
                                                    />
                                                    <ValidationError
                                                        :errors="
                                                            errorMessage(
                                                                index,
                                                                'icon',
                                                            )
                                                        "
                                                    />

                                                    <span
                                                        v-if="
                                                            info.slug ==
                                                            'difficulty'
                                                        "
                                                        class="inline-block text-base-50 group relative cursor-pointer"
                                                    >
                                                        <HelpToolSvg />
                                                        <ToolTip
                                                            >Different
                                                            difficulty levels
                                                            have different
                                                            icons. The icon is
                                                            set from the
                                                            difficulty level.
                                                        </ToolTip>
                                                    </span>
                                                </td>

                                                <td
                                                    class="px-6 py-4 text-right whitespace-nowrap"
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
                                                        class="space-x-6 min-w-[48px] mx-auto text-center inline-block"
                                                        v-else
                                                    >
                                                        <span
                                                            class="inline-block relative group text-alert-red hover:text-alert-red/90 cursor-pointer"
                                                            @click="
                                                                deleteTripInfo(
                                                                    info.slug,
                                                                    index,
                                                                )
                                                            "
                                                        >
                                                            <DeleteSvg />
                                                            <span
                                                                class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block custom-transition"
                                                            >
                                                                <span
                                                                    class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                                ></span>
                                                                Delete
                                                            </span>
                                                        </span>
                                                    </span>
                                                </td>
                                                <td
                                                    class="px-6 py-4 text-right whitespace-nowrap"
                                                >
                                                    <span
                                                        class="space-x-6"
                                                       
                                                    >
                                                        <SwitchToggle
                                                            v-model="
                                                                info.show_in_trip_list
                                                            "
                                                            :disabled=" globalInfos.indexOf(
                                                                info.slug,
                                                            ) !== -1"
                                                        />
                                                    </span>
                                                   
                                                </td>
                                            </tr>
                                        </transition-group>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                        <ButtonOutline
                            classes="py-[11px] gap-2 inline-flex  px-6 mt-6  text-sm"
                            @click="addTripInfo"
                        >
                            <span class="inline-flex">
                                <AddSvg />
                            </span>
                            Add Tour Info
                        </ButtonOutline>

                        <div class="border-t border-base-20 mt-6 mb-8"></div>
                        <Button classes="flex mt-1 py-[7px] px-6" @click="saveInfo" :disabled="saveLoading">
                            <spinner-svg1 class="mr-1 mt-0.5" v-if="saveLoading"/> Save
                        </Button>
                    </div>
                </transition>
            </section>
        </main>
    </Layout>
</template>
<style scoped>
.slide-up-enter {
    transform: translateX(10px);
    opacity: 0;
}
.slide-up-enter-active,
.slide-up-leave-active {
    transition: all 0.2s ease;
}
.slide-up-leave-to {
    transform: translateX(-10px);
    opacity: 0;
}
.slide-up-move {
    transition: transform 0.5s ease-out;
}
</style>
