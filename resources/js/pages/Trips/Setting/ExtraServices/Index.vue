<script setup lang="ts">
import TableLoader from "@/components/TableLoader.vue";
import Button from "@/components/Button.vue";
import Heading from "@/components/Header.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import EditSvg from "@/svgs/EditSvg.vue";
import { createToaster } from "@/toast";
import { onMounted, ref } from "vue";
import { useRouter } from "vue-router";
import DeleteModal from "@/components/DeleteModal.vue";
import EmptyCase from "@/components/EmptyCase.vue";
import {
    deleteExtraServiceData,
    getExtraService,
    updateExtraServiceStatus
} from "@/services/trip";
import PlaceholderSvg from "@/svgs/PlaceholderSvg.vue";

const showModal = ref(false);
const serviceSlug = ref([]);
const serviceIndex = ref([]);
const router = useRouter();
const toast = createToaster();
const extraService = ref([]);
const loading = ref(true);
function handleNewExtraService() {
    router.push({
        name: "trip-extra-services-create",
    });
}

onMounted(() => {
    fetchExtraServices();
});
const updateStatus = async (slug) => {
    try{
        await updateExtraServiceStatus(slug);
        toast.success("Status updated");
    }catch (error) {
        toast.error("Error in updating status");
    }
};
const fetchExtraServices = async () => {
    try{
        const response = await getExtraService();
        extraService.value = response.data.data;
    }catch (error) {
        console.log(error.message);
    }finally {
        loading.value = false;
    }
};

const deleteExtraService = async () => {
    try{
        await deleteExtraServiceData(serviceSlug.value);
        extraService.value.splice(serviceIndex.value, 1);
        showModal.value = false;
        toast.success("Deleted Successfully");
    }catch (error) {
        toast.error("Error while deleting extra service");
    }
};

const modalShow = (slug, index) => {
    showModal.value = true;
    serviceSlug.value = slug;
    serviceIndex.value = index;
};

const cancelModal = () => {
    showModal.value = false;
    serviceSlug.value = [];
    serviceIndex.value = [];
};
</script>

<template>
    <layout>
        <heading />
        <main>
            <aside-menu />
            <section class="pl-[298px]">
                <div class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto">
                    <div class="flex items-center justify-between">
                        <h2 class="text-3xl text-base-90">Add-ons</h2>
                        <Button
                            class="py-[11px] gap-2 inline-flex px-6 text-sm"
                            @click="handleNewExtraService"
                        >
                            <span>
                                <AddSvg />
                            </span>
                            Add New Add-ons
                        </Button>
                    </div>
                    <div class="border-b mt-8 mb-9 border-base-30" ></div>
                    <div class="" v-if="loading">
                        <TableLoader />
                    </div>
                    <template v-else>
                        <EmptyCase
                            v-if="extraService.length < 1"
                            title="You don't have any Extra Service yet"
                        >
                        </EmptyCase>
                        <div
                            class="text-left  border border-base-20 rounded-lg small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden"
                            v-if="extraService.length > 0"
                        >
                            <table class="w-full rounded-lg">
                                <thead class="w-full">
                                <tr class="rounded-t-2xl bg-base-10">
                                    <th
                                        class="px-6 py-3 border-b border-base-20 text-left text-base-70 font-medium text-sm"
                                    >
                                            <span
                                                class="align-middle inline-flex items-center gap-1 cursor-pointer"
                                            >
                                            
                                            Name
                                            </span>
                                    </th>

                                    <th
                                        class="px-6 py-3 border-b text-center border-base-20 w-24 text-base-70 font-medium text-sm"
                                    >
                                        Action
                                    </th>
                                </tr>
                                </thead>
                                <tbody class="w-full">
                                <transition-group name="slide-up" appear>
                                    <tr
                                        v-for="(
                                                service, index
                                            ) in extraService"
                                        :key="index"
                                        class="border-b border-light last:border-b-0"
                                    >
                                        <td
                                            class="px-6 py-4 font-medium  text-sm text-base-100 text-left align-middle"
                                        >

                                        <span
                                                class="align-middle  inline-block mr-3"
                                            >
                                                    <!-- <img
                                                        v-if=""
                                                        src=""
                                                        alt="extra services image"
                                                        class="w-10 h-10 object-cover rounded-lg"
                                                    /> -->

                                                    <PlaceholderSvg
                                                        class="w-10 h-10 rounded-lg"
                                                    />
                                                </span>

                                            <span
                                                class="align-middle inline-block overflow-hidden"
                                            >
                                            <router-link
                                                class="inline-block relative hoverElement text-base-100 hover:text-primary-100 cursor-pointer"
                                                :to="{
                                                        name: 'trip-extra-services-edit',
                                                        params: {
                                                            slug: service.slug,
                                                        },
                                                    }"
                                            >
                                                {{ service.title }}
                                            </router-link>
                                                </span>

                                        
                                        </td>

                                        <td
                                            class="px-6 py-4 text-center inline-flex items-center gap-4"
                                        >
                                            <switch-toggle
                                                v-model="service.status"
                                                @update:model-value="
                                                        updateStatus(
                                                            service.slug,
                                                        )
                                                    "
                                            />
                                            <router-link
                                                :to="{
                                                        name: 'trip-extra-services-edit',
                                                        params: {
                                                            slug: service.slug,
                                                        },
                                                    }"
                                                class="group relative"
                                            >
                                                <EditSvg
                                                    class="cursor-pointer text-base-50 hover:text-primary-100 inline-block"
                                                />
                                                <span
                                                    class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
                                                >
                                                        <span
                                                            class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                                        ></span>
                                                        Edit
                                                    </span>
                                            </router-link>
                                            <span
                                                class="inline-block relative group"
                                            >
                                                    <delete-svg
                                                        @click="
                                                            modalShow(
                                                                service.slug,
                                                                index,
                                                            )
                                                        "
                                                        class="cursor-pointer text-alert-red hover:text-alert-red/90 inline-block"
                                                    />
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
                    </template>
                </div>
            </section>
            <transition
                enter-active-class="transition ease-out duration-100"
                enter-from-class="transform opacity-0 scale-95"
                enter-to-class="transform opacity-100 scale-100"
                leave-active-class="transition ease-in duration-75"
                leave-from-class="transform opacity-100 scale-100"
                leave-to-class="transform opacity-0 scale-95"
            >
                <DeleteModal
                    v-if="showModal"
                    @confirmDelete="deleteExtraService()"
                    @cancelDelete="cancelModal"
                />
            </transition>
        </main>
    </layout>
</template>
