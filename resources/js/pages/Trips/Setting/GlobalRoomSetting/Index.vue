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

const globalRoomSettings = ref([]);
const toast = createToaster();
const loading = ref(true);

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
                                </subdued>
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
                                            class="px-6 py-4 font-medium text-sm text-base-100 text-left align-middle"
                                        >
                                            {{ globalRoomSetting.room_type }}
                                        </td>

                                        <td
                                            class="px-6 py-4 font-medium text-sm text-base-100 text-left align-middle"
                                        >
                                            {{ globalRoomSetting.no_of_guests }}
                                        </td>

                                        <td
                                            class="px-6 py-4 font-medium text-sm text-base-100 text-left align-middle"
                                        >
                                            {{ globalRoomSetting.description }}
                                        </td>

                                        <td
                                            class="px-6 py-4 text-center inline-flex items-center gap-4"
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
                                        </td>
                                    </tr>
                                </transition-group>
                            </tbody>
                        </table>
                    </div>
                </template>
            </section>
        </main>
    </Layout>
</template>
