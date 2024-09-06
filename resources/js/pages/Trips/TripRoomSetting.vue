<script setup lang="ts">
import { useTripStore } from "@/store/useTripStore";
import { createToaster } from "@/toast";
import { storeToRefs } from "pinia";
import { useRouter } from "vue-router";
import {
    checkTripExists, fetchTripRoomSetting,
    getSelectedGlobalRoomSettings,
    updateTripOtherInfo
} from "@/services/trip";
import { onMounted, onUnmounted, ref } from "vue";
import { useEventBus } from '@/eventBus';
import { apiResourceStatus } from "@/store/apiResourceStatus";
import { getAllTools } from "@/editorjs/editorTools.ts";
import SwitchToggle from "@/components/SwitchToggle.vue";
import EditSvg from "@/svgs/EditSvg.vue";
import Button from "@/components/Button.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import ValidationError from "@/components/ValidationError.vue";
import Modal from "@/components/Modal.vue";
import ButtonOutline from "@/components/ButtonOutline.vue";
import UploadSvg from "@/svgs/UploadSvg.vue";
const apiResource = apiResourceStatus();

const toast = createToaster();
const router = useRouter();
const tripStore = useTripStore();
const { generalTrip, tripCheckerStack } = storeToRefs(tripStore);
const { emitEvent, onEvent,offEvent } = useEventBus();
const emits = defineEmits<{
    (event: "saved", menu: string);
}>();
const globalRoomSettings = ref([]);
const validationErrors = ref({});
const currency = "USD";
const tripRooms = ref([
    {
        global_room_setting_id: 0,
        price: 0,
        status: 0,
    },
]);

onMounted(() => {
    fetchGlobalRoomSettings();
    if (tripCheckerStack.value.slug){
        fetchTripRooms(tripCheckerStack.value.slug);
    }
    onEvent('tripChangeEventHandler', (data) => {
        if(data.component== 'TripOthersSetting'){
            updateOtherInfo({...data,is_toster:true});
        }
    });
});
onUnmounted(() => {
    offEvent('tripChangeEventHandler');
    if (!tripCheckerStack.value.is_back) {
        updateOtherInfo({is_toster:false});
    }
});
const fetchTripRooms = async (tripSlug) => {
    try {
        const response = await fetchTripRoomSetting(tripSlug);
        tripRooms.value = response.data.data;
    } catch (error) {
        console.log(error.message);
    }
};

const fetchGlobalRoomSettings = async () => {
    try {
        const response = await getSelectedGlobalRoomSettings();
        globalRoomSettings.value = response.data.data;
        tripRooms.value = globalRoomSettings.value.map((room) => {
            return {
                global_room_setting_id: room.id,
                price: 0,
                status: room.status,
            };
        });
    } catch (error) {
        console.log(error.message);
    }
};
const checkIfTripExists = async (slug = "") => {
    try{
        const response = await checkTripExists(slug);
        if (response.status === 200) {
            await router.push({
                name: "trips-edit",
                params: {
                    slug: generalTrip.value.slug,
                },
            });
        }
    }catch (error) {
        console.log(error);
    }
};
const updateOtherInfo = async (payload:any) => {
    if(apiResource.hitStatus('tour-others-update')){
        return;
    }
    apiResource.keepHit('tour-others-update',{timeout:0,state:true})

    let showToast = true;
    try {
        const form = new FormData();
        form.append("other_info", JSON.stringify(generalTrip.value.other_info));
        let is_updated = false;
        if(typeof payload=='object'){
            const objectKeys = Object.keys(payload);
            showToast = objectKeys.includes('is_toster')?payload.is_toster:true;
            form.append("is_published", objectKeys.includes('is_published')?payload.is_published:tripCheckerStack.value.is_published);
            is_updated = objectKeys.includes('is_updated')?payload.is_updated:is_updated;
        }
        const response = await updateTripOtherInfo(tripStore.getOldSlug, form);
        apiResource.keepHit('tour-others-update',{timeout:1000,state:false})
        tripStore.setOldSlug(generalTrip.value.slug);
        tripStore.setInitialTripSaved();
        tripStore.markTripAsSaved();
        if(!is_updated){
            checkIfTripExists(generalTrip.value.slug);
        }
        if (showToast) {
            // toast.success("Saved successfully");
            emitEvent('tripSavedEventHandler');
        }
    } catch (error) {
        apiResource.keepHit('tour-others-update',{timeout:0,state:false})
        toast.error("Unable to save other info");
    }
};
const showEditModal = ref(false);
const currentRoomSetting = ref();
function editModal(roomSetting) {
    showEditModal.value = true;
    currentRoomSetting.value = roomSetting;
    console.log(roomSetting);
    // editingRoomSetting.value = globalRoomSettings.value.find(
    //     (roomSetting) => roomSetting.slug === slug
    // );
}

function closeModal() {
    document.body.classList.remove("overflow-hidden");
    showEditModal.value = false;
}

function update() {
    console.log("update");
}
</script>
<template>
    <div>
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
                                            Price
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
                    v-for="(globalRoomSetting, index) in globalRoomSettings"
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
                        {{ tripRooms[index].price}}
                    </td>

                    <td
                        class="px-6 py-4 text-center inline-flex items-center gap-4"
                    >
<!--                        <switch-toggle-->
<!--                            v-model="tripRooms[index].status"-->
<!--                        />-->

                        <span
                            class="inline-block relative hoverElement text-base-50 hover:text-primary-100 cursor-pointer"
                            @click="editModal(globalRoomSetting)"
                        >
                                            <EditSvg />
                                            <span
                                                class="invisible absolute left-1/2 -translate-x-1/2 py-2 px-3 hoveringElement bg-base-50 text-white text-xs top-[calc(100%_+_20px)] rounded-lg transition-all duration-300"
                                            >
                                                <span
                                                    class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-50"
                                                ></span>
                                                Edit
                                            </span>
                                        </span>
                    </td>
                </tr>
            </transition-group>
            </tbody>
        </table>
        <transition
            enter-active-class="transition ease-out duration-100"
            enter-from-class="transform opacity-0 scale-95"
            enter-to-class="transform opacity-100 scale-100"
            leave-active-class="transition ease-in duration-75"
            leave-from-class="transform opacity-100 scale-100"
            leave-to-class="transform opacity-0 scale-95"
        >
            <Modal
                v-if="showEditModal"
                title="Edit Room Setting"
                max-width="max-w-[1139px]"
                @close-modal="closeModal"
            >
                <form @submit.prevent="update">
                    <div class="border-t border-base-20 mb-6 mt-3"></div>
                    <div
                        class="text-left bg-white mt-8 border border-base-20 rounded-lg small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden"
                    >
                        <table class="w-full rounded-lg">
                            <thead class="w-full">
                            <tr class="rounded-t-2xl bg-base-10">
                                <th
                                    class="px-6 py-3 border-b border-base-20 text-base-70 text-left font-medium text-sm"
                                >
                                        <span
                                            class="align-middle inline-flex items-center gap-1"
                                        >Room Type
                                        </span>
                                </th>
                                <th
                                    class="px-6 py-3 border-b max-w-[461px] text-left border-base-20 text-base-70 font-medium text-sm"
                                >
                                    Price
                                    <span v-if="currency.length > 0"
                                    >({{ currency }})</span
                                    >
                                </th>
                                <th
                                    class="px-6 py-3 border-b border-base-20 text-base-70 font-medium text-sm"
                                >
                                    Actions
                                </th>
                            </tr>
                            </thead>
                            <tbody class="w-full">
                            <template
                            >
                                <tr
                                    class="odd:bg-base-150 rounded-2xl border-b border-base-20 last:border-b-0"
                                >
                                    <td
                                        class="px-6 py-4 tablet-md:min-w-[300px] whitespace-nowrap relative font-medium text-[14px] text-base-100 text-left align-middle"
                                    >
                                            <textarea
                                                type="text"
                                                class="XtraTitle openInput resize-none font-medium pt-5"
                                                placeholder="Title here"
                                                v-model="currentRoomSetting.room_type"
                                            ></textarea>
                                    </td>

                                    <td class="px-6 py-4 text-[14px]">
                                        <input
                                            type="text"
                                            class="openInput font-medium"
                                            placeholder="250"
                                            v-model="currentRoomSetting.price"
                                            v-numericOnly
                                        />
                                        <ValidationError
                                            :errors="validationErrors.price"
                                        />
                                    </td>

                                    <td class="px-6 py-4">
                                            <switch-toggle
                                                v-model="currentRoomSetting.status"
                                            />
                                    </td>
                                </tr>
                            </template>
                            </tbody>
                        </table>
                    </div>

                    <div class="flex gap-4 mt-6">
                        <Button type="submit" class="py-[11px] px-6">
                            Save</Button
                        >
                    </div>
                </form>
            </Modal>
        </transition>

    </div>
</template>
