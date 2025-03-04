<script setup lang="ts">
import { useTripStore } from "@/store/useTripStore";
import { storeToRefs } from "pinia";
import Button from "@/components/Button.vue";
import { ref, watch } from "vue";
import Input from "@/components/Input.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import AddSvg from "@/svgs/AddSvg.vue";

const tripStore = useTripStore();
const { generalTrip, itinerariesList } = storeToRefs(tripStore);

const altitudePoints = ref([]);

const addLocation = (index) => {
    altitudePoints.value[index].locations.push({ name: "", altitude: "", delete: true });
}

const deleteLocation = (index, locationIndex) => {
    altitudePoints.value[index].locations.splice(locationIndex, 1);
}
watch(
    itinerariesList,
    (newList) => {
        if(newList?.length > 0){
            altitudePoints.value = newList.map((item) => {
                return {
                    indicator: generalTrip.value?.type=='single day'?item.day:`Day ${item.day}`,
                    locations: item?.altitude_chart?.locations ? 
                        item.altitude_chart.locations.map((loc, index) => ({
                            name: loc.name || "",
                            altitude: loc.altitude || "",
                            delete: index === 0 ? false : true
                        })) : [
                            { name: "", altitude: "", delete: false }
                        ]
                };
            });
        }else{
            altitudePoints.value = [];
        }
    },
    { deep: true, immediate: true }
);
</script>

<template>
    <div class="relative border border-base-20 rounded-2xl p-1">
        <div class="py-4 rounded-2xl bg-base-20 px-6">
            <h4 class="text-xl">Altitude Chart</h4>
            <Subdued class="mt-1 text-sm text-base-70">
                Add an altitude chart to show elevation changes along the tour
                route, helping travellers assess terrain and difficulty.
            </Subdued>
        </div>
        <div class="py-5 px-[19px]">
            <div
                v-for="(altitudePoint, index) in altitudePoints"
                :key="altitudePoint.indicator"
            >
                <div class="flex flex-col md:flex-row">
                    <div class="max-w-[280px] w-full gap-8">
                        <span class="text-sm text-base-100">
                            {{ altitudePoint.indicator }}
                        </span>
                    </div>
                    <div class="flex-1">
                        <div class="space-y-4">
                            <div
                                v-for="(location, locationIndex) in altitudePoint.locations"
                                :key="location.name"
                                class="flex items-center flex-col md:flex-row gap-5"
                            >
                                <div class="flex-1 space-y-1.5">
                                    <label
                                        :for="`location${index}`"
                                        class="text-sm font-medium text-base-70"
                                    >
                                        Location</label
                                    >
                                    <Input
                                        v-model="location.name"
                                        type="text"
                                        min="1"
                                        placeholder="Enter Location"
                                    />
                                </div>
                                <div class="flex-1 space-y-1.5">
                                    <label
                                        :for="`altitude${index}`"
                                        class="text-sm font-medium text-base-70"
                                    >
                                        Altitude</label
                                    >
                                    <div class="flex items-center gap-3">
                                        <div class="relative w-full">
                                            <Input
                                                v-model="location.altitude"
                                                v-numericOnly
                                                type="text"
                                                min="1"
                                                placeholder="Enter Altitude"
                                                class="pr-20"
                                            />
                                            <span class="absolute right-1 top-1/2 transform -translate-y-1/2 z-10 text-base-100 text-sm leading-6 bg-base-20 px-3 py-1.5">Meter</span>
                                        </div>
                                        <button v-if="location.delete" @click="deleteLocation(index, locationIndex)"
                                            class="flex items-center justify-center relative group text-alert-red hover:text-alert-red/90 cursor-pointer"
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
                                    </div>
                                </div>
                            </div>
                            <button @click="addLocation(index)" type="button" class="flex items-center justify-center gap-1 text-primary-100 text-sm font-medium underline-offset-4 underline hover:underline-offset-[6px]">
                                <AddSvg class="w-4 h-4"/>
                                <span>Add New</span>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="border-b border-base-20 my-5"></div>
            </div>
            <Button>Save</Button>
        </div>
    </div>
</template>
