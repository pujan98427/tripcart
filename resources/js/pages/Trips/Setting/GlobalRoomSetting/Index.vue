<script setup lang="ts">
import TableLoader from "@/components/TableLoader.vue";
import Heading from "@/components/Header.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import { createToaster } from "@/toast";
import { onMounted, ref } from "vue";
import EmptyCase from "@/components/EmptyCase.vue";
import {
    getGlobalRoomSettings,
    removeGlobalRoomSetting,
    saveGlobalRoomSettings,
    updateGlobalRoomSettingStatus,
} from "@/services/trip";
import Subdued from "@/components/Subdued.vue";
import Input from "@/components/Input.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import Button from "@/components/Button.vue";
import ButtonOutline from "@/components/ButtonOutline.vue";
import Modal from "@/components/Modal.vue";
import Editor from "@/components/Editor.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import { getSelectedTools } from "@/editorjs/editorTools.ts";
import DeleteModal from "@/components/DeleteModal.vue";
import { useAuthStore } from "@/store/useAuthStore.ts";
import PaymentUpgradeAlert from "@/components/PaymentUpgradeAlert.vue";
import YoutubeSvg from "@/svgs/YoutubeSvg.vue";

const globalRoomSettings = ref([]);
const toast = createToaster();
const loading = ref(true);
const AccommodationModal = ref(false);
const selectedEditorTools = getSelectedTools(["header", "nestedList"]);
const currentRoom = ref({});
const longDescription = ref("");
const authStore = useAuthStore();

onMounted(() => {
    fetchGlobalRoomSettings();
});
const updateStatus = async (slug) => {
    try {
        await updateGlobalRoomSettingStatus(slug);
        toast.success("Status updated");
    } catch (error) {
        toast.error("Error in updating status");
    }
};

const storeGlobalRoomSettings = async () => {
    try {
        // copying the object and converting the long_description to string
        const clonedSettings = globalRoomSettings.value.map((setting) => ({
            ...setting,
            long_description: JSON.stringify(setting.long_description),
        }));

        await saveGlobalRoomSettings(clonedSettings);
        const response = await getGlobalRoomSettings();
        globalRoomSettings.value = response.data.data;
        toast.success("Saved!");
    } catch (error) {
        if (error.response.status === 422) {
            toast.error(error.response.data.message);
            return;
        }
        toast.error("Error in updating data");
    }
};
const fetchGlobalRoomSettings = async () => {
    try {
        const response = await getGlobalRoomSettings();
        globalRoomSettings.value = response.data.data;
    } catch (error) {
        console.log(error.message);
    } finally {
        loading.value = false;
    }
};

const saveDescription = (description) => {
    longDescription.value = description;
};

const toggleModal = (globalRoomSetting = "") => {
    if (!AccommodationModal.value) {
        currentRoom.value = globalRoomSetting;
        longDescription.value = globalRoomSetting.long_description;
    } else {
        currentRoom.value.long_description = longDescription.value;
        currentRoom.value = {};
    }
    AccommodationModal.value = !AccommodationModal.value;
};

const deleteGlobalRoomSetting = async (index, slug = null): void => {
    if (slug) {
        try {
            await removeGlobalRoomSetting(slug);
            globalRoomSettings.value.splice(index, 1);
            toast.success("Deleted successfully");
        } catch (error) {
            toast.error("Can not delete!!!");
        }
    }
};

const show_delete_modal = ref(false);
const roomSettingIndex = ref("");
const deleteSlug = ref("");

const toggleDeleteModal = (index, slug: string): void => {
    if (slug) {
        show_delete_modal.value = !show_delete_modal.value;
        deleteSlug.value = slug;
        roomSettingIndex.value = index;
    } else {
        globalRoomSettings.value.splice(index, 1);
    }
};

const confirmDelete = (): void => {
    show_delete_modal.value = false;
    deleteGlobalRoomSetting(roomSettingIndex.value, deleteSlug.value);
};

const cancelDelete = (): void => {
    show_delete_modal.value = false;
};
</script>

<template>
    <Layout>
        <heading />
        <aside-menu />
        <main class="pl-[282px] bg-white min-h-full overflow-hidden">
            <section class="relative">
                <div class="max-w-[1139px] w-full mx-auto p-8">
                    <div class="">
                        <div class="flex items-center justify-between">
                            <h2 class="text-3xl text-base-90">Accommodation</h2>
                            <a
                                href="https://www.youtube.com/watch?v=kCnDy45o6uc"
                                rel="noopener noreferrer nofollow"
                                target="_blank"
                                class="font-medium inline-flex items-center gap-3 text-sm hover:opacity-75"
                            >
                                <span class="text-alert-red">
                                    <YoutubeSvg />
                                </span>
                                Video Tutorial
                            </a>
                        </div>
                        <div class="border-t border-base-30 my-2"></div>
                        <Subdued>
                            Provide flexible lodging options to suit every
                            guest's preference. From budget to luxury, let
                            customers upgrade their experience at checkout and
                            increase your revenue with upsells.
                        </Subdued>
                    </div>
                    <div
                        class="border-t border-base-30 my-6"
                    ></div>
                    <div v-if="loading" class="">
                        <TableLoader />
                    </div>
                    <template v-else>
                        <EmptyCase
                            v-if="globalRoomSettings.length < 1"
                            title="No Global Room Settings"
                        >
                        </EmptyCase>
                        <PaymentUpgradeAlert class="mt-6"
                          :buttonLabel="'Upgrade Now'"
                            v-if="!authStore.user.plansAndUsages.accommodation"
                            >Accommodation feature is not available in your
                            current plan. Upgrade your plan to use this
                            feature.</PaymentUpgradeAlert
                        >
                        <div
                            v-if="globalRoomSettings.length > 0"
                            class="text-left border border-base-20 rounded-lg small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden"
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
                                                Room Type
                                            </span>
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b border-base-20 text-left text-base-70 font-medium text-sm"
                                        >
                                            <span
                                                class="align-middle inline-flex items-center gap-1 cursor-pointer"
                                            >
                                                No of Guests
                                            </span>
                                        </th>
                                        <th
                                            class="px-6 py-3 border-b border-base-20 text-left text-base-70 font-medium text-sm"
                                        >
                                            <span
                                                class="align-middle inline-flex items-center gap-1 cursor-pointer"
                                            >
                                                Description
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
                                                globalRoomSetting, index
                                            ) in globalRoomSettings"
                                            :key="index"
                                            class="border-b border-base-20 last:border-b-0"
                                        >
                                            <td
                                                class="px-6 py-4 w-[232px] font-medium  text-base-100 text-left align-middle"
                                            >
                                                <Input
                                                    class="min-w-[200px]"
                                                    v-model="
                                                        globalRoomSetting.room_type
                                                    "
                                                />
                                            </td>
                                            <td
                                                class="px-6 py-4 w-[140px] font-medium  text-base-100 text-center align-middle"
                                            >
                                                <Input
                                                    type="number"
                                                    v-model="
                                                        globalRoomSetting.no_of_guests
                                                    "
                                                    min="1"
                                                    class="!w-16"
                                                    min="1"
                                                />
                                            </td>
                                            <td
                                                class="px-6 py-4 font-medium w-[389px]  text-base-100 text-left align-middle"
                                            >
                                                <Input
                                                    class="text-base-90 font-normal min-w-[300px]"
                                                    v-model="
                                                        globalRoomSetting.description
                                                    "
                                                />
                                            </td>
                                            <td
                                                class="px-6 py-4 w-[200px] text-center"
                                            >
                                                <span
                                                    class="space-x-4 inline-flex items-center"
                                                >
                                                    <Button
                                                        class="whitespace-nowrap"
                                                        :outline="true"
                                                        @button-clicked="
                                                            toggleModal(
                                                                globalRoomSetting,
                                                            )
                                                        "
                                                        >Add Details</Button
                                                    >
                                                    <switch-toggle
                                                        v-model="
                                                            globalRoomSetting.status
                                                        "
                                                        @update:model-value="
                                                            updateStatus(
                                                                globalRoomSetting.slug,
                                                            )
                                                        "
                                                    />
                                                    <span
                                                        class="inline-block relative group text-alert-red hover:text-alert-red/90"
                                                        :class="
                                                            globalRoomSetting.is_deletable
                                                                ? 'cursor-pointer'
                                                                : 'cursor-default'
                                                        "
                                                        @click="
                                                            globalRoomSetting.is_deletable &&
                                                                toggleDeleteModal(
                                                                    index,
                                                                    globalRoomSetting.slug,
                                                                )
                                                        "
                                                    >
                                                        <DeleteSvg
                                                            :class="{
                                                                'opacity-50':
                                                                    !globalRoomSetting.is_deletable,
                                                            }"
                                                        />
                                                        <span
                                                            class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] right-[-28px] w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block custom-transition"
                                                        >
                                                            <span
                                                                class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute  border-transparent border-b-base-90"
                                                                :class=" globalRoomSetting.is_deletable ? 'left-1/2 -translate-x-1/2':'right-[10%]'
                                                                "
                                                                ></span>
                                                            {{
                                                                globalRoomSetting.is_deletable
                                                                    ? "Delete"
                                                                    : "Accommodation is linked to an existing trip or booking."
                                                            }}
                                                        </span>
                                                    </span>
                                                </span>
                                            </td>
                                        </tr>
                                    </transition-group>
                                </tbody>
                                <transition
                                    enter-active-class="transition ease-out duration-100"
                                    enter-from-class="transform opacity-0 scale-95"
                                    enter-to-class="transform opacity-100 scale-100"
                                    leave-active-class="transition ease-in duration-75"
                                    leave-from-class="transform opacity-100 scale-100"
                                    leave-to-class="transform opacity-0 scale-95"
                                >
                                    <DeleteModal
                                        v-if="show_delete_modal"
                                        @confirmDelete="confirmDelete"
                                        @cancelDelete="cancelDelete"
                                    />
                                </transition>
                            </table>
                        </div>
                        <ButtonOutline
                            class="py-[11px] px-6 mt-6"
                            @button-clicked="
                                globalRoomSettings.push({
                                    room_type: '',
                                    no_of_guests: '',
                                    description: '',
                                    status: true,
                                    is_deletable: true,
                                })
                            "
                        >
                            <AddSvg />
                            Add Room Type
                        </ButtonOutline>
                        <div class="border-t border-base-30 mt-6 mb-8"></div>
                        <div class="flex gap-4">
                            <Button
                                type="submit"
                                class="py-2.5 px-6"
                                @button-clicked="storeGlobalRoomSettings"
                            >
                                Save
                            </Button>
                            <!--                        <Button :outline="true" class="py-2.5 px-6">-->
                            <!--                            Cancel-->
                            <!--                        </Button>-->
                        </div>
                        <Modal
                            v-if="AccommodationModal"
                            :sticky="true"
                            :maxHeight="'h-auto'"
                            :title="currentRoom.room_type"
                            @close-modal="
                                AccommodationModal = !AccommodationModal
                            "
                        >
                            <div
                                class="border-t border-base-30 mt-1.5 mb-4"
                            ></div>
                            <div class="accommodation-editor">
                                <Editor
                                    :gallery-image-tool="true"
                                    :autofocus="true"
                                    :tools="selectedEditorTools"
                                    :note="currentRoom.long_description"
                                    @save-note="saveDescription"
                                />
                                <Button
                                    type="submit"
                                    class="py-2.5 px-6 mt-10"
                                    @button-clicked="toggleModal()"
                                >
                                    Save
                                </Button>
                            </div>
                        </Modal>
                    </template>
                </div>
            </section>
        </main>
    </Layout>
</template>
<style>
.accommodation-editor .codex-editor__redactor {
    padding-bottom: 30px !important;
}

.accommodation-editor .ce-popover {
    --popover-left: 34px;
}
.accommodation-editor .ce-toolbar__actions.ce-toolbar__actions--opened {
    right: 97%;
}
.accommodation-editor .ce-block__content {
    padding-left: 30px;
}
.ct.ct--bottom {
    display: none;
}
</style>
