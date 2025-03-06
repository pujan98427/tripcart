<script setup lang="ts">
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
import TableLoader from "@/components/TableLoader.vue";
import Input from "@/components/Input.vue";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import IconList from "@/components/IconList.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import Button from "@/components/Button.vue";
import ButtonOutline from "@/components/ButtonOutline.vue";
import ValidationError from "@/components/ValidationError.vue";
import { fetchItineraryInfo, storeItineraryInfo, destroyItineraryInfo } from "@/services/itinerary-info";
import { ref, onMounted } from "vue";
import { createToaster } from "@/toast";
const toast = createToaster();
interface ItineraryInfoInterface {
    name?: string;
    slug?: string;
    icon?: string;
    placeholder?: string;
    status?: boolean;
}

interface ItineraryInfoError {
    [key: string]: Array<string>;
}

const loading = ref(true);
const saveLoading = ref(false);

onMounted(async () => {
    await getItineraryInfo();
});

const itineraryInfo = ref<ItineraryInfoInterface[]>([]);

const getItineraryInfo = async () => {
    try {
        loading.value = true;
        const response = await fetchItineraryInfo();
        if (response.data.status=='success') {
            const data = response.data.data;
            itineraryInfo.value = data;
        }else{
            itineraryInfo.value = [];
        }
    } catch (error) {
        console.error('Failed to fetch itinerary info:', error);
    }finally{
        loading.value = false;
    }
};

const addItineraryInfo = (): void => {
    itineraryInfo.value.push({
        name: "",
        slug: "",
        icon: "",
        placeholder: "",
        status: true,
    });
    setTimeout(() => {
        const itineraryInfoTitle = document.querySelectorAll(
            ".itineraryInfoTitle",
        );
        if (itineraryInfoTitle.length > 0) {
            const lastElement =
                itineraryInfoTitle[itineraryInfoTitle.length - 1];
            lastElement.classList.add("lastElementStyle");
            lastElement.focus();
        }
    }, 100);
};

const saveItineraryInfo = async (): Promise<void> => {
    saveLoading.value = true;
    try {
        itineraryInfoError.value = {};
        const response = await storeItineraryInfo({info:itineraryInfo.value});
        if (response.data.status=='success') {
            toast.success('Itinerary info saved successfully.');
        }else{
            toast.error(response.data.message || 'Failed to save itinerary info.');
        }
    } catch (error) {
        if (error.response?.data?.errors) {
            itineraryInfoError.value = error.response.data.errors;
        }
        toast.error(error.response.data.message || 'Failed to save itinerary info.');
    } finally {
        saveLoading.value = false;
    }
};

const deleteItineraryInfo = async (slug: string, index: number): Promise<void> => {
    try {
        if(itineraryInfo.value[index]?.id){
            const response = await destroyItineraryInfo(itineraryInfo.value[index].id);
            if (response.data.status=='success') {
                toast.success('Itinerary info deleted successfully.');
            }else{
                toast.error(response.data.message || 'Failed to delete itinerary info.');
            }
        }
        itineraryInfo.value.splice(index, 1);
    } catch (error) {
        toast.error(error.response.data.message || 'Failed to delete itinerary info.');
    }
};

const itineraryInfoError = ref<ItineraryInfoError>({});
/**
 * Infos error method
 */
function errorMessage(index: number, field: string): Array<string> {
    const errorKey = `info.${index}.${field}`;
    return itineraryInfoError.value[errorKey] || [];
}
</script>

<template>
    <Layout>
        <Header />
        <main class="">
            <AsideMenu />
            <section class="pl-[282px]">
                <div class="max-w-[1139px] px-8 py-4 bg-white mx-auto">
                    <div class="flex items-center text-base-90 font-medium">
                        <router-link
                            :to="{ name: 'features' }"
                            class="hover:text-primary-100 border-r border-base-30 mr-4 pr-4"
                        >
                            <ArrowLeftSvg />
                        </router-link>
                        Back
                    </div>
                    <div
                        class="border-t border-base-30 mt-4 mb-6 mx-[calc(50%_-_50vw)] w-screen"
                    ></div>
                    <h2 class="text-3xl text-base-90">Itinerary Info</h2>
                    <p class="text-base-70 text-sm mt-2">
                        Configure the settings for the Itinerary info for your
                        tours.
                    </p>
                    <div class="border-t border-base-30 my-6"></div>
                    <transition name="slide-up" appear>
                        <div v-if="loading" class="-mt-6">
                            <TableLoader />
                        </div>
                    </transition>
                    <transition name="slide-up" appear>
                        <div class="mt-8" v-if="true && !loading">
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
                                                class="px-6 py-3 border-b text-left border-base-20 text-base-70 font-medium text-[14px]"
                                            >
                                                Status
                                            </th>
                                            <th
                                                class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-[14px] text-right"
                                            >
                                                Action
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="w-full">
                                        <TransitionGroup name="slide-up" appear>
                                            <tr v-if="!itineraryInfo?.length">
                                                <td colspan="4" class="text-center text-base-70 py-4">No itinerary information available</td>
                                            </tr>
                                            <tr v-else
                                                v-for="(
                                                    info, index
                                                ) in itineraryInfo"
                                                :key="info.slug || index"
                                                class="odd:bg-base-150 rounded-2xl border-b border-base-20 last:border-b-0"
                                            >
                                                <td
                                                    class="px-6 py-4 md:w-[350px] relative font-medium text-base-100 text-left align-middle"
                                                >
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
                                                </td>
                                                <td
                                                    class="px-6 py-4 whitespace-nowrap"
                                                >
                                                    <SwitchToggle v-model="info.status"/>
                                                </td>
                                                <td
                                                    class="px-6 py-4 text-right whitespace-nowrap"
                                                >
                                                    <span
                                                        class="space-x-6 min-w-[48px] mx-auto text-center inline-block"
                                                    >
                                                        <button
                                                            class="inline-block relative group text-alert-red hover:text-alert-red/90 cursor-pointer"
                                                            @click="
                                                                deleteItineraryInfo(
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
                                                        </button>
                                                    </span>
                                                </td>
                                            </tr>
                                        </TransitionGroup>
                                    </tbody>
                                </table>
                            </div>
                            <ButtonOutline
                                classes="py-[11px] gap-2 inline-flex  px-6 mt-6  text-sm"
                                @click="addItineraryInfo"
                            >
                                <span class="inline-flex">
                                    <AddSvg />
                                </span>
                                Add Info
                            </ButtonOutline>

                            <div
                                class="border-t border-base-20 mt-6 mb-8"
                            ></div>
                            <Button
                                classes="flex items-center"
                                @click="saveItineraryInfo"
                                :disabled="saveLoading"
                            >
                                <spinner-svg1
                                    class="mr-1 mt-0.5"
                                    v-if="saveLoading"
                                />
                                Save
                            </Button>
                        </div>
                    </transition>
                </div>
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
