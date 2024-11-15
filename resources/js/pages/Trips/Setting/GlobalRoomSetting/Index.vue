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
const globalRoomSettings = ref([]);
const toast = createToaster();
const loading = ref(true);
const AccommodationModal = ref(false);
const selectedEditorTools = getSelectedTools(["header"]);
const currentRoom = ref({});
const longDescription = ref("");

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
    }else{
        currentRoom.value.long_description = longDescription.value;
        currentRoom.value = {};
    }
    AccommodationModal.value = !AccommodationModal.value;
};
</script>

<template>
    <Layout>
        <heading />
        <aside-menu />
        <main class="pl-[282px] bg-white min-h-full overflow-hidden">
            <section class="max-w-[1139px] p-8 bg-white mx-auto">
                <div class="">
                    <h2 class="text-3xl text-base-90">Accommodation</h2>
                    <Subdued>
                        Effortlessly manage room types & bookings
                    </Subdued>
                </div>
                <div
                    class="border-t border-base-30 my-6 mx-[calc(50%_-_50vw)] w-screen"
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
                                            class="px-6 py-4 w-[232px] font-medium text-sm text-base-100 text-left align-middle"
                                        >
                                            <Input
                                                class="min-w-[200px]"
                                                v-model="
                                                    globalRoomSetting.room_type
                                                "
                                            />
                                        </td>

                                        <td
                                            class="px-6 py-4 w-[140px] font-medium text-sm text-base-100 text-center align-middle"
                                        >
                                            <Input
                                                v-model="
                                                    globalRoomSetting.no_of_guests
                                                "
                                                class="!w-16"
                                            />
                                        </td>

                                        <td
                                            class="px-6 py-4 font-medium w-[389px] text-sm text-base-100 text-left align-middle"
                                        >
                                            {{}}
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
                                                    @button-clicked="toggleModal(globalRoomSetting)"
                                                    >Add Details</Button
                                                >
                                                <switch-toggle
                                                    v-model="globalRoomSetting.status"
                                                />
                                                <span
                                                    class="inline-block relative group text-alert-red hover:text-alert-red/90 cursor-pointer"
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
                                            </span>
                                        </td>
                                    </tr>
                                </transition-group>
                            </tbody>
                        </table>
                    </div>
                    <ButtonOutline class="py-[11px] px-6 mt-6"
                        @button-clicked="globalRoomSettings.push({ room_type: '', no_of_guests: '', description: '', status: true })"
                    >
                        <AddSvg />
                        Add More Options
                    </ButtonOutline>
                    <div class="border-t border-base-30 mt-6 mb-8"></div>
                    <div class="flex gap-4">
                        <Button type="submit" class="py-2.5 px-6">
                            Save
                        </Button>
                        <Button :outline="true" class="py-2.5 px-6">
                            Cancel
                        </Button>
                    </div>
                    <Modal
                        v-if="AccommodationModal"
                        :title="currentRoom.room_type"
                        @close-modal="AccommodationModal = !AccommodationModal"
                    >
                        <div class="mt-6">
                            <Editor
                                :gallery-image-tool="true"
                                :autofocus="true"
                                :tools="selectedEditorTools"
                                :note="currentRoom.long_description"
                                @save-note="saveDescription"
                            />
                            <Button type="submit" class="py-2.5 px-6 mt-10" @button-clicked="toggleModal()">
                                Save & Continue
                            </Button>
                        </div>
                    </Modal>
                </template>
            </section>
        </main>
    </Layout>
</template>
