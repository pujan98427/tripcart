<script setup>
import { ref } from "vue";
import Button from "@/components/Button.vue";
import ArrowCircleRightSvg from "@/svgs/ArrowCircleRightSvg.vue";
import ButtonOutlinePrimary from "@/components/ButtonOutlinePrimary.vue";
import vSelect from "vue-select";
import "vue-select/dist/vue-select.css";

const navigation = ref([
    { label: "Jan 2024", href: "#jan2024", current: false },
    { label: "Feb 2024", href: "#feb2024", current: false },
    { label: "Mar 2024", href: "#", current: false },
    { label: "Apr 2024", href: "#", current: true },
    { label: "Jan 2024", href: "#", current: false },
    { label: "Feb 2024", href: "#", current: false },
    { label: "Mar 2024", href: "#", current: false },
    { label: "Apr 2024", href: "#", current: false },
    { label: "Jan 2024", href: "#", current: false },
    { label: "Feb 2024", href: "#", current: false },
    { label: "Mar 2024", href: "#", current: false },
    { label: "Apr 2024", href: "#", current: false },
    { label: "Apr 2024", href: "#", current: false },
    { label: "Jan 2024", href: "#", current: false },
    { label: "Feb 2024", href: "#", current: false },
    { label: "Mar 2024", href: "#", current: false },
    { label: "Apr 2024", href: "#", current: false },
    { label: "Apr 2024", href: "#", current: false },
    { label: "Jan 2024", href: "#", current: false },
    { label: "Feb 2024", href: "#", current: false },
    { label: "Mar 2024", href: "#", current: false },
    { label: "Apr 2024", href: "#", current: false },
]);

function toggleHandler(index) {
    navigation.value.forEach((item) => {
        item.current = false;
    });
    navigation.value[index].current = true;
}
</script>
<template>
    <div class="">
        <h2 class="text-5xl">Departures & Availability</h2>
        <div class="mt-8">
            <div class="lg:flex items-center flex-wrap gap-4 hidden">
                <button
                    v-for="(item, index) in navigation"
                    :key="item.label"
                    :class="[
                        item.current
                            ? 'bg-primary-100 text-white'
                            : ' border-base-30 hover:bg-primary-100 hover:text-white text-base-50',
                        'inline-flex items-center border rounded-lg px-5 py-3 text-sm font-medium',
                    ]"
                    @click="toggleHandler(index)"
                    :aria-current="item.current ? 'page' : undefined"
                >
                    {{ item.label }}
                </button>
            </div>
            <v-select
                class="w-full block lg:hidden"
                :options="navigation"
                clearable
                selectOnTab
                placeholder="Select Departure Dates"
            >
                <template v-slot:no-options>
                    <span></span>
                </template>
            </v-select>

            <div class="mt-14 space-y-6 lg:space-y-10">
                <template v-for="(item, index) in navigation" :key="item.label">
                    <TransitionGroup name="fency-fade">
                        <div
                            class="shadow-4 relative px-6 transition-all duration-1000 pt-10 pb-6 rounded-2xl"
                            v-if="item.current"
                        >
                            <span
                                class="absolute -top-2.5 inline-block text-xs font-medium px-3 py-0.5 text-primary-100 rounded-2xl capitalize bg-primary-10"
                                >Get Instant Confirmation</span
                            >
                            <span
                                class="absolute -top-2.5 right-6 inline-block text-sm font-bold px-3 py-0.5 text-white rounded-2xl capitalize bg-[#FF754C]"
                                >$436 off</span
                            >
                            <div
                                class="flex flex-col lg:flex-row lg:items-center lg:gap-12"
                            >
                                <div class="flex justify-between gap-8">
                                    <div class="pr-14 relative">
                                        <div class="space-y-1">
                                            <span
                                                class="text-base-70 block font-semibold"
                                                >Wednesday</span
                                            >
                                            <strong class="text-2xl block"
                                                >20 {{ item.name }}</strong
                                            >
                                        </div>
                                        <span
                                            class="text-base-40 absolute top-2/4 -translate-y-2/4 right-0"
                                        >
                                            <ArrowCircleRightSvg />
                                        </span>
                                    </div>
                                    <div class="relative">
                                        <div class="space-y-1">
                                            <span
                                                class="text-base-70 block font-semibold"
                                                >Tuesday</span
                                            >
                                            <strong class="text-2xl block"
                                                >20 Dec 2023</strong
                                            >
                                        </div>
                                    </div>
                                </div>
                                <div
                                    class="flex max-[1024px]:border-t max-[1024px]:border-base-30 max-[1024px]:mt-4 max-[1024px]:pt-4 lg:items-center flex-row-reverse justify-between lg:flex-row gap-12"
                                >
                                    <div class="space-y-1 text-center">
                                        <strong class="text-3xl block"
                                            >USD $1459</strong
                                        >
                                        <span
                                            class="inline-block text-lg font-semibold relative before:content-[''] before:w-[calc(100%_+_20px)] before:absolute before:h-0.5 before:bg-[#F54D4D] before:left-2/4 before:top-2/4 before:-translate-y-2/4 before:-translate-x-2/4"
                                            >USD $1895</span
                                        >
                                    </div>
                                    <div class="space-y-1 md:text-center">
                                        <span
                                            class="text-base-70 block font-semibold"
                                            >10</span
                                        >
                                        <span class="block">Available</span>
                                    </div>
                                </div>
                                <div class="">
                                    <Button
                                        class="px-6 py-2.5 max-[1024px]:w-full max-[1024px]:mt-5"
                                        >Book Now</Button
                                    >
                                </div>
                            </div>
                        </div>
                    </TransitionGroup>
                </template>
            </div>
        </div>
        <div class="text-center">
            <ButtonOutlinePrimary class="mt-6 lg:mt-8 py-3 px-10"
                >Show More Upcoming Dates</ButtonOutlinePrimary
            >
        </div>
    </div>
</template>
