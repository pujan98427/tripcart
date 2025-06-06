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
import MultiDelete from "@/components/MultiDelete.vue";
import { onMounted, ref, computed } from "vue";
import { useRouter } from "vue-router";
import DeleteModal from "@/components/DeleteModal.vue";
import EmptyCase from "@/components/EmptyCase.vue";
import {
    deleteExtraServiceData,
    getExtraService,
    updateExtraServiceStatus
} from "@/services/trip";
import PlaceholderSvg from "@/svgs/PlaceholderSvg.vue";
import YoutubeSvg from "@/svgs/YoutubeSvg.vue";

const showModal = ref(false);
const serviceIndex = ref([]);
const checkedExtraServices = ref([]);
const isAllSelected = ref(false);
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


/**
 * Delete extra services methods
 */

const deleteExtraService = async () => {
    try{
        await deleteExtraServiceData(checkedExtraServices.value);
        fetchExtraServices();
        showModal.value = false;
        checkedExtraServices.value = [];
        toast.success("Deleted Successfully");
    }catch (error) {
        toast.error("Error while deleting add-ons");
    }
};

const cancelModal = () => {
    showModal.value = false;
    serviceIndex.value = [];
};

const toggleDeleteModal = (slug) => {
    showModal.value = !showModal.value;
    checkedExtraServices.value.push(slug);
};

const checkAllExtraServices = () => {
    isAllSelected.value = !isAllSelected.value;

    if (isAllSelected.value == true) {
        checkedExtraServices.value = extraService.value.map(
            (service) => service.slug,
        );
    } else {
        checkedExtraServices.value = [];
    }
};

const isAllChecked = computed(() => {
    return checkedExtraServices.value.length === extraService.value.length;
});

const cancelDeleteSelected = () => {
    checkedExtraServices.value = [];
    isAllSelected.value = false;
    showModal.value = false;
};

const confirmDeleteSelected = () => {
    showModal.value = true;
};
</script>

<template>
    <Layout>
        <heading />
            <aside-menu />
            <main class="pl-[282px] bg-white min-h-full overflow-hidden">
            <section class="max-w-[1139px] p-8 pr-16 laptop-md:pr-20 bg-white mx-auto">
               
                    <div class="flex items-center justify-between">
                        <h2 class="text-3xl text-base-90">Add-ons</h2>
                        <div class="flex items-center gap-6">
                            <a
                                href="https://www.youtube.com/watch?v=1XShSFohZB4"
                                rel="noopener noreferrer nofollow"
                                target="_blank"
                                class="font-medium inline-flex items-center gap-3 text-sm hover:opacity-75"
                            >
                                <span class="text-alert-red">
                                    <YoutubeSvg />
                                </span>
                                Video Tutorial
                            </a>
                            <Button
                                class="py-[11px] gap-2 inline-flex px-6 text-sm"
                                @click="handleNewExtraService"
                            >
                                <span>
                                    <AddSvg />
                                </span>
                                Add New Add-on
                            </Button>
                        </div>
                    </div>
                    <div class="border-t border-base-30 my-6 mx-[calc(50%_-_50vw)] w-screen "></div>
                    <div class="" v-if="loading">
                        <TableLoader />
                    </div>
                    <template v-else>
                        <EmptyCase
                            v-if="extraService.length < 1"
                            title="You don't have any Add-ons yet"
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
                                        class="px-6 py-3 flex items-center gap-3 border-b border-base-20 text-base-70 text-left font-medium text-sm"
                                    >
                                        <span
                                            class="inline-flex items-center"
                                        >
                                            <input
                                                id="checkAllExtraServices"
                                                v-model="isAllSelected"
                                                class="hidden select-all-checkbox"
                                                type="checkbox"
                                                :checked="isAllChecked"
                                                @click="checkAllExtraServices"
                                            />
                                            <label
                                                for="checkAllExtraServices"
                                                class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                            ></label>
                                        </span>
                                        <span
                                            class="align-middle inline-flex items-center gap-1"
                                            > Name
                                        </span>
                                    </th>

                                    <th
                                        class="px-6 py-3 border-b text-center border-base-20  text-base-70 font-medium text-sm"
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
                                        class="border-b border-base-20 last:border-b-0"
                                    >
                                    <td
                                                class="px-6 py-4 w-[400px] md:w-full relative font-medium text-sm text-base-100 text-left align-middle"
                                            >
                                                <span
                                                    class="mr-3 inline-block absolute top-2/4 -translate-y-2/4"
                                                >
                                                    <span
                                                        class="inline-flex items-center"
                                                    >
                                                        <input
                                                            :id="service.slug"
                                                            v-model="
                                                                checkedExtraServices
                                                            "
                                                            class="hidden simple-checkbox"
                                                            type="checkbox"
                                                            :value="
                                                                service.slug
                                                            "
                                                        />
                                                        <label
                                                            :for="service.slug"
                                                            class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                        ></label>
                                                    </span>
                                                </span>
                                                <div
                                                    class="flex items-center pl-8"
                                                >
                                                    <span
                                                        v-if="service.image"
                                                        class="align-middle basis-10 inline-block mr-3"
                                                    >
                                                        <img
                                                        :src="service.image"
                                                            alt="Add on image"
                                                            class="w-10 h-10 object-cover rounded-lg"
                                                        />
                                                    </span>
                                                    <span
                                                        class="align-middle basis-10 inline-block mr-3"
                                                        v-else
                                                    >
                                                        <PlaceholderSvg
                                                            class="w-10 h-10 rounded-lg"
                                                        />
                                                    </span>

                                                    <span
                                                        class="align-middle inline-block overflow-hidden flex-1"
                                                    >
                                                        <router-link
                                                            class="line-clamp-2 hover:text-primary-100"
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
                                                </div>
                                            </td>
                                        <td
                                            class="px-6 py-4 text-center w-[200px] "
                                        >
                                        <span class="inline-flex items-center justify-center gap-4">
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
                                                    class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block custom-transition"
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
                                                        class="cursor-pointer text-alert-red hover:text-alert-red/90 inline-block"
                                                        @click="
                                                            toggleDeleteModal(
                                                                service.slug,
                                                            )
                                                        "
                                                    />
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
                                    </tr>
                                </transition-group>
                                </tbody>
                            </table>
                        </div>
                    </template>
            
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
            <transition
                enter-active-class="transition-all ease duration-200"
                enter-from-class="opacity-0"
                enter-to-class="translate-y-0"
                leave-active-class="transition-all ease duration-200"
                leave-from-class="translate-y-0"
                leave-to-class="opacity-0 translate-y-10"
            >
                <MultiDelete
                    v-if="checkedExtraServices.length > 0"
                    :imageIds="checkedExtraServices"
                    @deleteClicked="confirmDeleteSelected"
                    @deleteCancelled="cancelDeleteSelected"
                ></MultiDelete>
            </transition>
        </main>
    </Layout>
</template>
