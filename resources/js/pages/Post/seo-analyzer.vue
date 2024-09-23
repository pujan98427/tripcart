<script setup lang="ts">
import SettingSvg from "@/svgs/SettingSvg.vue";
import { ref } from "vue";

const expandDropdown = ref<boolean>(false);
</script>
<template>
    <span
        class="border-l border-base-30 pl-4 relative"
        @click="expandDropdown = !expandDropdown"
    >
        <span
            class="text-base-50 postSettingIcon cursor-pointer"
            :class="expandDropdown ? 'text-primary-100' : ''"
        >
            <SettingSvg />
        </span>
        <transition
            enter-active-class="transition ease-out duration-100"
            enter-from-class="transform opacity-0 scale-95"
            enter-to-class="transform opacity-100 scale-100"
            leave-active-class="transition ease-in duration-75"
            leave-from-class="transform opacity-100 scale-100"
            leave-to-class="transform opacity-0 scale-95"
        >
            <DropdownCard
                v-if="expandDropdown"
                :left="true"
                class="min-w-[295px] postSetting showSetting right-0 z-10 px-4 transition-[max-height] duration-10000 ease-in-out"
                :class="expandDropdown ? '' : 'hideSetting'"
            >
                <div class="post-sidebar">
                    <div class="border-b border-base-20 my-4"></div>
                    <fieldset>
                        <label
                            class="text-sm inline-flex gap-3 font-semibold text-base-100"
                        >
                            Focus Keyword
                        </label>
                        <v-select
                            clearable
                            class="w-full mt-2 text-sm"
                            placeholder="Focus Keyword"
                            selectOnTab
                            multiple
                        >
                            <template v-slot:no-options>
                                <span></span>
                            </template>
                        </v-select>
                    </fieldset>
                    <div class="border-b border-base-20 my-4"></div>
                </div>
            </DropdownCard>
        </transition>
    </span>
</template>
