<script setup lang="ts">
import { useTripStore } from "@/store/useTripStore";
import { createToaster } from "@/toast";
import { storeToRefs } from "pinia";
import { useRouter } from "vue-router";
import {
    fetchTripRoomSetting,
    getCurrency,
    getSelectedGlobalRoomSettings,
    updateTripRoomSetting,
} from "@/services/trip";
import { onMounted, onUnmounted, ref } from "vue";
import { useEventBus } from "@/eventBus";
import Subdued from "@/components/Subdued.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import { useAuthStore } from "@/store/useAuthStore.ts";
import TableLoader from "@/components/TableLoader.vue";
import Input from "@/components/Input.vue";
import AlertBox from "@/components/AlertBox.vue";
import PaymentUpgradeAlert from "@/components/PaymentUpgradeAlert.vue";
import YoutubeSvg from "@/svgs/YoutubeSvg.vue";
import moment from "moment";
import { withDataLoading, safeTripSave } from "@/utils/tripDataLoader";
import TripLoader from "@/components/TripLoader.vue";

const useAuth = useAuthStore();

const toast = createToaster();
const router = useRouter();
const tripStore = useTripStore();
const { generalTrip, tripCheckerStack } = storeToRefs(tripStore);
const { onEvent, offEvent } = useEventBus();
const emits = defineEmits<{
    (event: "saved", menu: string);
}>();
const globalRoomSettings = ref([]);
const currency = ref("");
const loading = ref(true);
const tripSlug = tripStore.getOldSlug;

const tripRooms = ref([
    {
        global_room_setting_id: 0,
        room_type: "",
        trip_id: 0,
        no_of_guests: 0,
        price: 0,
        status: 0,
    },
]);

onMounted(async () => {
    loading.value = true;
    await fetchGlobalRoomSettings();
    await getCurrencies();
    if (tripCheckerStack.value.slug) {
        await fetchTripRooms(tripSlug);
    }

    onEvent("tripChangeEventHandler", async (data) => {
        if (data.component == "TripRoomSetting") {
            await safeTripSave(update, tripStore, "TripRoomSetting", data);
        }
    });
});

onUnmounted(async () => {
    offEvent("tripChangeEventHandler");
    if (!tripCheckerStack.value.is_back) {
        await safeTripSave(update, tripStore, "TripRoomSetting", { is_toster: false });
    }
});

const getCurrencies = async () => {
    currency.value = useAuth.user.currency;
};

const fetchTripRooms = async (tripSlug) => {
    try {
        await withDataLoading(async () => {
            const response = await fetchTripRoomSetting(tripSlug);
            if (response.data.data.rooms.length > 0) {
                tripRooms.value = globalRoomSettings.value.map((room) => {
                    let tripRoom = response.data.data.rooms.find(
                        (tripRoom) => tripRoom.global_room_setting_id === room.id,
                    );
                    return {
                        global_room_setting_id: room.id,
                        room_type: room.room_type,
                        trip_id: generalTrip.value.id,
                        price: tripRoom.price,
                        no_of_guests: room.no_of_guests,
                        status: tripRoom.status,
                    };
                });
            }
        }, tripStore);
    } catch (error) {
        console.log(error.message);
    } finally {
        loading.value = false;
    }
};

const fetchGlobalRoomSettings = async () => {
    try {
        const response = await getSelectedGlobalRoomSettings();
        globalRoomSettings.value = response.data.data;
        tripRooms.value = globalRoomSettings.value.map((room) => {
            return {
                global_room_setting_id: room.id,
                room_type: room.room_type,
                trip_id: generalTrip.value.id,
                price: 0,
                no_of_guests: room.no_of_guests,
                status: room.status,
            };
        });
    } catch (error) {
        console.log(error.message);
    }
};

async function update(is_toaster = true) {
    try {
        const response = await updateTripRoomSetting(
            tripSlug,
            {tripRooms:tripRooms.value, published_on: generalTrip.value.published_on?moment(generalTrip.value.published_on).format('YYYY-MM-DD'):''},
        );
        if (is_toaster) {
            toast.success("Room setting updated successfully");
        }
    } catch (e) {
        if (is_toaster) {
            if (e.response.status === 422) {
                toast.error(e.response.data.message);
            } else {
                toast.error("Unable to save room setting");
            }
        }
    }
}
</script>
<template>
    <!-- Trip Loader Component -->
    <TripLoader
        :data-loading="tripCheckerStack.data_loading"
        :draft-loading="tripCheckerStack.draft_loading"
        :save-loading="tripCheckerStack.save_loading"
        :show-overlay="true"
        :show-inline="true"
    />
    
    <div class="relative">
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
            Provide flexible lodging options to suit every guest's preference.
            From budget to luxury, let customers upgrade their experience at
            checkout and increase your revenue with upsells. You can add
            accommodation from
            <router-link
                :to="{ name: 'trip-global-room-setting' }"
                class="text-primary-100"
                target="_blank"
            >
                <b>Global Accommodation Settings</b> </router-link
            >.
        </Subdued>
        <AlertBox class="mt-4">
            The price you set here is for the entire room. However, on the
            website, the price is displayed per person. For example, if you set
            $200 for a twin room here, the website will display it as $100 per
            person.
        </AlertBox>

        <PaymentUpgradeAlert
            :padding="true"
            :buttonLabel="'Upgrade Now'"
            v-if="!useAuth.user.plansAndUsages.accommodation"
            >Accommodation feature is not available in your current plan.
            Upgrade your plan to use this feature.</PaymentUpgradeAlert
        >

        <div class="" v-if="loading">
            <TableLoader />
        </div>
        <div
            class="text-left mt-6 bg-white border border-base-30 rounded-lg small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden"
            v-else
        >
            <table class="w-full rounded-lg">
                <thead class="w-full">
                    <tr class="rounded-t-2xl bg-base-10">
                        <th
                            class="px-6 py-3 border-b border-base-30 text-left text-base-70 font-medium text-sm"
                        >
                            <span
                                class="align-middle whitespace-nowrap inline-flex items-center gap-1 cursor-pointer"
                            >
                                Room Type
                            </span>
                        </th>

                        <th
                            class="px-6 py-3 whitespace-nowrap border-b border-base-30 text-center text-base-70 font-medium text-sm"
                        >
                            <span
                                class="align-middle inline-flex items-center gap-1 cursor-pointer"
                            >
                                No of Guests
                            </span>
                        </th>

                        <th
                            class="px-6 py-3 border-b whitespace-nowrap border-base-30 text-center text-base-70 font-medium text-sm"
                        >
                            <span
                                class="align-middle inline-flex items-center gap-1 cursor-pointer"
                            >
                                Price({{ currency }})
                            </span>
                        </th>

                        <th
                            class="px-6 py-3 border-b whitespace-nowrap border-base-30 text-center text-base-70 font-medium text-sm"
                        >
                            Action
                        </th>
                    </tr>
                </thead>
                <tbody class="w-full">
                    <transition-group name="slide-up" appear>
                        <tr
                            v-for="(tripRoom, index) in tripRooms"
                            :key="index"
                            class="border-b border-base-30 last:border-b-0"
                        >
                            <td
                                class="px-6 py-4 font-medium w-[300px] sm:w-[416px] text-base-100 text-left align-middle"
                            >
                                {{ tripRoom.room_type }}
                            </td>

                            <td
                                class="px-6 py-4 font-medium w-[240px] text-base-100 text-center align-middle"
                            >
                                {{ tripRoom.no_of_guests }}
                            </td>

                            <td
                                class="px-6 py-4 font-medium w-[240px] text-base-100 text-center align-middle"
                            >
                                <Input
                                    type="number"
                                    class="w-[192px] font-medium remove-spin-button"
                                    placeholder="250"
                                    v-model="tripRoom.price"
                                    v-numericOnly
                                />
                            </td>

                            <td class="px-6 py-4 text-center w-[208px] gap-4">
                                <switch-toggle v-model="tripRoom.status" />
                            </td>
                        </tr>
                    </transition-group>
                </tbody>
            </table>
        </div>
    </div>
</template>
<style scoped>
.remove-spin-button::-webkit-outer-spin-button,
.remove-spin-button::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

.remove-spin-button[type="number"] {
    -moz-appearance: textfield;
}
</style>
