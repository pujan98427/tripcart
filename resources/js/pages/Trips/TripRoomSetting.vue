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
import SwitchToggle from "@/components/SwitchToggle.vue";
import { useAuthStore } from "@/store/useAuthStore.ts";
import TableLoader from "@/components/TableLoader.vue";
import Input from "@/components/Input.vue";
import AlertCircleSvg from "@/svgs/AlertCircleSvg.vue";
import Subdued from "@/components/Subdued.vue";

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

onMounted(() => {
    fetchGlobalRoomSettings();
    getCurrencies();
    if (tripCheckerStack.value.slug) {
        fetchTripRooms(tripCheckerStack.value.slug);
    }
    loading.value = false;

    onEvent("tripChangeEventHandler", (data) => {
        if (data.component == "TripRoomSetting") {
            update();
        }
    });
});
onUnmounted(() => {
    offEvent("tripChangeEventHandler");
    if (!tripCheckerStack.value.is_back) {
        update(false);
    }
});

const getCurrencies = async () => {
    try {
        const response = await getCurrency();
        let currencies = response.data;

        if (useAuth.user.currency != null) {
            currencies.map((data) => {
                if (data.symbol === useAuth.user.currency) {
                    currency.value =
                        data.code.toUpperCase() + " " + data.symbol;
                }
            });
        }
    } catch (error) {
        // console.log(error);
    }
};
const fetchTripRooms = async (tripSlug) => {
    try {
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
            tripCheckerStack.value.slug,
            tripRooms.value,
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
    <div>
        <div class="">
            <h2 class="text-3xl text-base-100">Accommodation</h2>
            <Subdued>
                Provide flexible lodging options to suit every guest's preference. From budget to luxury, let customers upgrade their experience at checkout and increase your revenue with upsells. You can add accommodation from
                <router-link class="text-primary-100" :to="{ name: 'trip-global-room-setting' }" >global accommodation </router-link> setting.
            </Subdued>
        </div>
        <div
            class="bg-blue-50 border border-blue-500 px-6 py-4 rounded-2xl mb-6 mt-6"

        >
            <div class="space-y-1">
                <p class="text-sm pl-9 relative text-base-100">
                    <span
                        class=" inline-block mr-4 align-text-bottom absolute text-primary-100 left-0 top-0"
                    >
                    <AlertCircleSvg />
                    </span>
                    The price you set here is for the entire room. However, on the website, the price is displayed per person. For example, if you set $200 for a twin room here, the website will display it as $100 per person.
                </p>

            </div>
        </div>
        <div class="" v-if="loading">
            <TableLoader />
        </div>
        <div
            class="text-left mt-6 bg-white  border border-base-30 rounded-lg small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden"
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
                            class="px-6 py-3 border-b whitespace-nowrap  border-base-30 text-center text-base-70 font-medium text-sm"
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
                                class="px-6 py-4 font-medium w-[300px] sm:w-[416px] text-sm text-base-100 text-left align-middle"
                            >
                                {{ tripRoom.room_type }}
                            </td>

                            <td
                                class="px-6 py-4 font-medium w-[240px] text-sm text-base-100 text-center align-middle"
                            >
                                {{ tripRoom.no_of_guests }}
                            </td>

                            <td
                                class="px-6 py-4 font-medium text-sm w-[240px] text-base-100 text-center align-middle"
                            >
                                <Input
                                    type="number"
                                    class="w-[192px] font-medium remove-spin-button"
                                    placeholder="250"
                                    v-model="tripRoom.price"
                                    v-numericOnly
                                />
                            </td>

                            <td
                                class="px-6 py-4 text-center w-[208px]  gap-4"
                            >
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
