<script setup lang="ts">
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import ArrowLeftSvg from "@/svgs/ArrowLeftSvg.vue";
import "vue-select/dist/vue-select.css";
import { ref, onMounted, onUnmounted } from "vue";
import { ColorPicker } from "vue-color-kit";
import "vue-color-kit/dist/vue-color-kit.css";
import Button from "@/components/Button.vue";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import { createToaster } from "@/toast";
import { fetchAltitudeChartConfig, storeAltitudeChartConfig } from "@/services/altitude-chart";
const toast = createToaster();
const altitudeChart = ref({
    title: "Altitude Chart",
    description: "Configure the settings for the Altitude chart for your tours.",
    position: "above-itinerary",
    altitude_unit: "feet",
    theme_color: "#2A85FF",
    showColorPicker: false,
});

const saveLoading = ref(false);

const positionOptions = [
    { name: "Above Itinerary", value: "above-itinerary" },
    { name: "Below Itinerary", value: "below-itinerary" },
];

const unitOptions = [
    { name: "Meter", value: "meter" },
    { name: "Feet", value: "feet" },
];

const defaultColors = [
    "#96c7fd",
    "#f3a8b3",
    "#e0a3ec",
    "#8ee2e7",
    "#8be0b4",
    "#cfde82",
    "#eee28e",
    "#f6c780",
    "#ffa381",
    "#dbb898",
    "#de8282",
    "#a97af4",
    "#a68656",
    "#4cb469",
    "#c98496",
    "#c7c7c7",
];

const emitAfterClickOutside = (event) => {
    if (
        !event.target.closest(".selected-color") &&
        !event.target.closest(".color-picker--wrapper")
    ) {
        altitudeChart.value.showColorPicker = false;
    }
};

onMounted(async () => {
    window.addEventListener("click", emitAfterClickOutside, false);
    try {
        const response = await fetchAltitudeChartConfig();
        if (response.data.status=='success') {
            const data = response.data.data[0];
            Object.keys(data).forEach(key => {
                altitudeChart.value[key] = data[key]??altitudeChart.value[key];
            });
        }
    } catch (error) {
        console.error('Failed to fetch altitude chart config:', error);
    }
});

onUnmounted(() => {
    window.removeEventListener("click", emitAfterClickOutside, false);
});

const changeColor = (colorVal) => {
    const { r, g, b, a } = colorVal.rgba;
    altitudeChart.value.theme_color = `rgba(${r}, ${g}, ${b}, ${a})`;
};

async function storeAltitudeChart() {
    saveLoading.value = true;
    try {
        const response = await storeAltitudeChartConfig(altitudeChart.value);
        if (response.data.status=='success') {
            toast.success(response.data.message);
        } else {
            toast.error(response.data.message);
        }
    } catch (error) {
        toast.error(error?.response?.data?.message);
    } finally {
        saveLoading.value = false;
    }
}
</script>

<template>
    <Layout>
        <Header />
        <main class="">
            <AsideMenu />
            <section class="pl-[282px] overflow-hidden min-h-[90dvh]">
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
                    <h2 class="text-3xl text-base-90">Altitude Chart</h2>
                    <p class="text-base-70 text-sm mt-2">
                        Configure the settings for the Altitude chart for your
                        tours.
                    </p>
                    <div class="border-t border-base-30 my-6"></div>
                    <form
                        class="space-y-8"
                        @submit.prevent="storeAltitudeChart"
                    >
                        <div
                            class="flex flex-col md:items-center md:flex-row gap-4"
                        >
                            <div class="max-w-[248px] w-full">
                                <label
                                    for="trip"
                                    class="text-sm font-semibold text-base-100"
                                    >Position</label
                                >
                            </div>
                            <div class="flex-1 max-w-[350px]">
                                <fieldset
                                    class="p-1 rounded flex items-center bg-base-20 space-x-1"
                                >
                                    <span
                                        v-for="option in positionOptions"
                                        :key="option.value"
                                        class="block flex-1"
                                    >
                                        <input
                                            :id="option.value"
                                            v-model="altitudeChart.position"
                                            name="position"
                                            class="sr-only peer"
                                            type="radio"
                                            :value="option.value"
                                        />
                                        <label
                                            :for="option.value"
                                            class="gap-2 py-2 inline-block rounded cursor-pointer text-sm peer-checked:bg-white font-medium peer-checked:font-semibold peer-checked:text-primary-100 peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 w-full text-center ease-in-out px-4"
                                        >
                                            {{ option.name }}
                                        </label>
                                    </span>
                                </fieldset>
                            </div>
                        </div>
                        <div
                            class="flex flex-col md:items-center md:flex-row gap-4"
                        >
                            <div class="max-w-[248px] w-full">
                                <label
                                    for="trip"
                                    class="text-sm font-semibold text-base-100"
                                    >Altitude Unit</label
                                >
                            </div>
                            <div class="flex-1 max-w-[350px]">
                                <fieldset
                                    class="p-1 rounded flex items-center bg-base-20 space-x-1"
                                >
                                    <span
                                        v-for="option in unitOptions"
                                        :key="option.value"
                                        class="block flex-1"
                                    >
                                        <input
                                            :id="option.value"
                                            v-model="altitudeChart.altitude_unit"
                                            name="unit"
                                            class="sr-only peer"
                                            type="radio"
                                            :value="option.value"
                                        />
                                        <label
                                            :for="option.value"
                                            class="gap-2 py-2 inline-block rounded cursor-pointer text-sm peer-checked:bg-white font-medium peer-checked:font-semibold peer-checked:text-primary-100 peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 w-full text-center ease-in-out px-4"
                                        >
                                            {{ option.name }}
                                        </label>
                                    </span>
                                </fieldset>
                            </div>
                        </div>
                        <div
                            class="flex flex-col md:items-center md:flex-row gap-4"
                        >
                            <div class="max-w-[248px] w-full">
                                <span
                                    for="trip"
                                    class="text-sm font-semibold text-base-100"
                                >
                                    Theme Color
                                </span>
                            </div>
                            <div class="relative inline-flex">
                                <span
                                    :style="`background-color: ${altitudeChart.theme_color}`"
                                    class="w-[26px] h-[26px] rounded-full inline-flex selected-color cursor-pointer border border-base-30"
                                    @click="
                                        altitudeChart.showColorPicker = true
                                    "
                                >
                                </span>
                                <div
                                    v-if="altitudeChart.showColorPicker"
                                    class="color-picker--wrapper right-0 top-[calc(100%_+_10px)]"
                                >
                                    <ColorPicker
                                        :color="altitudeChart.theme_color"
                                        :colors-default="defaultColors"
                                        :sucker-area="[]"
                                        :sucker-canvas="null"
                                        :sucker-hide="
                                            !altitudeChart.showColorPicker
                                        "
                                        theme="light"
                                        @change-color="changeColor"
                                    />
                                    <button
                                        @click="
                                            altitudeChart.showColorPicker = false
                                        "
                                    >
                                        Close
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="border-t border-base-20 mt-6 mb-8"></div>
                        <Button
                            classes="flex items-center"
                            type="submit"
                            :disabled="saveLoading"
                            @click="storeAltitudeChart"
                        >
                            <spinner-svg1
                                v-if="saveLoading"
                                class="mr-1 mt-0.5"
                            />
                            Save
                        </Button>
                    </form>
                </div>
            </section>
        </main>
    </Layout>
</template>
