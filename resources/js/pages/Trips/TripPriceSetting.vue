<script setup lang="ts">
import ToolTip from "@/components/ToolTip.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import TripSinglePackage from "./TripSinglePackage.vue";
import TripMultiPackage from "./TripMultiPackage.vue";
import {usePackageStore} from "@/store/usePackageStore";

const packageStore = usePackageStore();
</script>

<template>
    <div>
        <div
            class="flex md:items-center flex-col tablet-md:flex-row gap:4 md:gap-8"
        >
            <div class="basis-[280px] inline-flex items-center gap-1.5">
                <label
                    class="text-sm font-medium text-base-100"
                    for="package_type"
                    >Select Package Type</label
                >
                <span
                    class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                >
                    <HelpToolSvg />
                    <ToolTip
                        class="!z-[99999]"
                        :centerMode="true"
                        :bottomMode="true"
                        >You can set multiple dates to specify when this tour is
                        unavailable for booking.</ToolTip
                    >
                </span>
            </div>
            <div class="basis-[399px]">
                <fieldset
                    class="p-1 rounded flex items-center bg-base-20 space-x-1"
                >
                    <span class="block flex-1">
                        <input
                            id="package_type_single"
                            v-model="packageStore.packageType"
                            name="package_type"
                            class="hidden peer"
                            type="radio"
                            value="single"
                        />
                        <label
                            for="package_type_single"
                            class="gap-2 py-2 inline-block rounded cursor-pointer text-sm peer-checked:bg-white font-medium peer-checked:font-semibold peer-checked:text-primary-100 peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 w-full text-center ease-in-out px-4"
                        >
                            Single
                        </label>
                    </span>
                    <span class="block flex-1">
                        <input
                            id="package_type_multiple"
                            v-model="packageStore.packageType"
                            name="package_type"
                            class="hidden peer"
                            type="radio"
                            value="multiple"
                        />
                        <label
                            for="package_type_multiple"
                            class="gap-2 py-2 inline-block rounded cursor-pointer text-sm font-medium peer-checked:font-semibold peer-checked:text-primary-100 peer-checked:bg-white peer-checked:shadow-17 hover:shadow-17 hover:bg-white transition-all duration-300 w-full text-center ease-in-out px-4"
                        >
                            Multiple
                        </label>
                    </span>
                </fieldset>
            </div>
        </div>

        <TripSinglePackage v-if="packageStore.packageType === 'single'" />
        <TripMultiPackage v-if="packageStore.packageType === 'multiple'" />


    </div>
</template>

