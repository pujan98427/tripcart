<script setup lang="ts">
import VSelect from "vue-select";
import { currencySwitcher } from "@/store/currencySwitcher.store";
import Input from "@/components/Input.vue";
import SettingSvg from "@/svgs/SettingSvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import RefreshSvg from "@/svgs/RefreshSvg.vue";
import Button from "@/components/Button.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import DropdownCard from "@/components/DropdownCard.vue";
import { ref, onMounted, onUnmounted } from "vue";
import { useCurrencyStore } from "@/store/currency.store";

const currencySwitcherStore = currencySwitcher();
const currencyStore = useCurrencyStore();
const counter = ref<number>(1);
const expandDropdown = ref<boolean>(false);
const settingsButtonRef = ref<HTMLElement | null>(null);
const activeButtonRef = ref<HTMLElement | null>(null);
const dropdownPosition = ref({ x: 0, y: 0 });

const updateDropdownPosition = (button: HTMLElement) => {
    const rect = button.getBoundingClientRect();
    dropdownPosition.value = {
        x: rect.left,
        y: rect.bottom + window.scrollY,
    };
};

const toggleDropdown = (event: Event) => {
    const button = event.currentTarget as HTMLElement;

    if (!expandDropdown.value || activeButtonRef.value !== button) {
        // Opening dropdown or switching to different button
        activeButtonRef.value = button;
        updateDropdownPosition(button);
        expandDropdown.value = true;
    } else {
        // Closing dropdown
        activeButtonRef.value = null;
        expandDropdown.value = false;
        counter.value = 1;
    }
};

function outsideClicked() {
    if (expandDropdown.value) {
        if (counter.value > 1) {
            counter.value = 1;
            expandDropdown.value = false;
        } else {
            counter.value++;
        }
    }
}

onMounted(() => {
    window.addEventListener("resize", () => {
        if (activeButtonRef.value) {
            updateDropdownPosition(activeButtonRef.value);
        }
    });
});

onUnmounted(() => {
    window.removeEventListener("resize", () => {
        if (activeButtonRef.value) {
            updateDropdownPosition(activeButtonRef.value);
        }
    });
});
</script>

<template>
    <div
        class="text-left bg-white mt-8 border border-base-30 rounded-lg small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden"
    >
        <table class="w-full rounded-lg min-w-[900px]">
            <thead class="w-full">
                <tr class="rounded-t-2xl bg-base-10 overflow-hidden">
                    <th
                        class="px-6 py-3 border-b border-base-30 text-base-70 font-medium text-sm"
                    >
                        Currency
                    </th>
                    <th
                        class="px-6 py-3 border-b border-base-30 text-base-70 font-medium text-sm text-center"
                    >
                        Flag
                    </th>
                    <th
                        class="px-6 py-3 border-b border-base-30 text-base-70 font-medium text-sm"
                    >
                        Currency Rate
                    </th>
                    <th
                        class="px-6 py-3 border-b border-base-30 text-base-70 font-medium text-sm text-center"
                    >
                        Action
                    </th>
                </tr>
            </thead>
            <tbody class="w-full">
                <tr
                    v-for="i in 3"
                    :key="i"
                    class="border-2xl border-b border-base-30 last:border-b-0"
                >
                    <td class="px-6 py-3.5 w-[368px]">
                        <v-select
                            v-model="
                                currencySwitcherStore.currencySwitcherField
                                    .provider
                            "
                            :options="currencyStore.currencies"
                            label="label"
                            :reduce="(currency) => currency.id"
                            :clearable="true"
                            class="max-w-[320px] text-sm bg-white"
                            placeholder="Select"
                            required
                        >
                            <template #no-options>
                                <span></span>
                            </template>
                        </v-select>
                    </td>
                    <td class="px-6 py-3 5 w-[94px]">
                        <div
                            class="rounded border border-base-30 px-3.5 py-2.5 flex items-center justify-center"
                        >
                            <svg
                                width="20"
                                height="20"
                                viewBox="0 0 20 20"
                                fill="none"
                                xmlns="http://www.w3.org/2000/svg"
                            >
                                <g clip-path="url(#clip0_10794_7289)">
                                    <path
                                        d="M10 20C15.5228 20 20 15.5228 20 10C20 4.47715 15.5228 0 10 0C4.47715 0 0 4.47715 0 10C0 15.5228 4.47715 20 10 20Z"
                                        fill="#F0F0F0"
                                    />
                                    <path
                                        d="M9.56494 10H19.9997C19.9997 9.09743 19.8794 8.22305 19.6552 7.3913H9.56494V10Z"
                                        fill="#D80027"
                                    />
                                    <path
                                        d="M9.56494 4.78211H18.532C17.9198 3.78321 17.1371 2.90028 16.2245 2.1734H9.56494V4.78211Z"
                                        fill="#D80027"
                                    />
                                    <path
                                        d="M9.99975 20C12.3532 20 14.5164 19.1866 16.2246 17.8261H3.7749C5.48311 19.1866 7.64627 20 9.99975 20Z"
                                        fill="#D80027"
                                    />
                                    <path
                                        d="M1.46748 15.2166H18.532C19.0235 14.4147 19.4046 13.5381 19.6553 12.6079H0.344238C0.594902 13.5381 0.976035 14.4147 1.46748 15.2166Z"
                                        fill="#D80027"
                                    />
                                    <path
                                        d="M4.63219 1.56164H5.54348L4.69582 2.17746L5.01961 3.17391L4.17199 2.55809L3.32437 3.17391L3.60406 2.31309C2.85773 2.93477 2.20359 3.66313 1.66453 4.47469H1.95652L1.41695 4.86668C1.33289 5.00691 1.25227 5.14937 1.175 5.29395L1.43266 6.08695L0.951953 5.7377C0.832461 5.99086 0.723164 6.24973 0.624922 6.51398L0.908789 7.38773H1.95652L1.10887 8.00356L1.43266 9L0.585039 8.38418L0.0773047 8.75309C0.0264844 9.1616 0 9.57769 0 10H10C10 4.47719 10 3.82609 10 0C8.02453 0 6.18301 0.573047 4.63219 1.56164ZM5.01961 9L4.17199 8.38418L3.32437 9L3.64816 8.00356L2.80051 7.38773H3.84824L4.17199 6.39129L4.49574 7.38773H5.54348L4.69582 8.00356L5.01961 9ZM4.69582 5.09051L5.01961 6.08695L4.17199 5.47113L3.32437 6.08695L3.64816 5.09051L2.80051 4.47469H3.84824L4.17199 3.47824L4.49574 4.47469H5.54348L4.69582 5.09051ZM8.60656 9L7.75895 8.38418L6.91133 9L7.23512 8.00356L6.38746 7.38773H7.4352L7.75895 6.39129L8.0827 7.38773H9.13043L8.28277 8.00356L8.60656 9ZM8.28277 5.09051L8.60656 6.08695L7.75895 5.47113L6.91133 6.08695L7.23512 5.09051L6.38746 4.47469H7.4352L7.75895 3.47824L8.0827 4.47469H9.13043L8.28277 5.09051ZM8.28277 2.17746L8.60656 3.17391L7.75895 2.55809L6.91133 3.17391L7.23512 2.17746L6.38746 1.56164H7.4352L7.75895 0.565195L8.0827 1.56164H9.13043L8.28277 2.17746Z"
                                        fill="#0052B4"
                                    />
                                </g>
                                <defs>
                                    <clipPath id="clip0_10794_7289">
                                        <rect
                                            width="20"
                                            height="20"
                                            fill="white"
                                        />
                                    </clipPath>
                                </defs>
                            </svg>
                        </div>
                    </td>
                    <td class="px-6 py-3 5 w-[500px]">
                        <div class="flex items-center">
                            <div
                                class="flex-1 px-3.5 py-2.5 bg-base-10 border border-base-30 rounded-l border-r-0 h-[44px]"
                            >
                                <span class="text-base text-base-50 leading-6">
                                    USD $1 =
                                </span>
                            </div>
                            <div class="flex-1">
                                <Input
                                    class="rounded-l-none"
                                    placeholder="Enter Rate"
                                />
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-3 5">
                        <div class="flex items-center justify-center gap-4">
                            <button
                                ref="settingsButtonRef"
                                class="relative group text-base-50 hover:text-primary-100"
                                :aria-expanded="expandDropdown"
                                aria-controls="currency-settings"
                                @click="toggleDropdown($event)"
                            >
                                <SettingSvg />
                            </button>
                            <button
                                class="relative group text-base-50 hover:text-primary-100"
                            >
                                <RefreshSvg />
                                <span
                                    class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block custom-transition"
                                >
                                    <span
                                        class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                    ></span>
                                    Settings
                                </span>
                            </button>
                            <button
                                class="relative group text-base-50 hover:text-alert-red"
                            >
                                <DeleteSvg />
                                <span
                                    class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block custom-transition"
                                >
                                    <span
                                        class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                    ></span>
                                    Settings
                                </span>
                            </button>
                        </div>
                    </td>
                </tr>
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
            <DropdownCard
                v-if="expandDropdown"
                id="currency-settings"
                :pointedArrow="true"
                class="max-w-[295px] !py-0 mb-4 shadow-[0px_4px_16px_0px_#0000001F]"
                :left="true"
                :style="{
                    position: 'absolute',
                    left: `${dropdownPosition.x}px`,
                    top: `${dropdownPosition.y}px`,
                    transform: 'translateX(-252px) translateY(10px)',
                }"
                @outside="outsideClicked"
            >
                <div class="p-4 border-b border-base-20">
                    <h3 class="text-base-100 text-base font-semibold">
                        Settings
                    </h3>
                </div>
                <div class="p-4 space-y-4">
                    <div class="space-y-1.5">
                        <label class="text-base-100 text-sm font-medium">
                            Symbol Position
                        </label>
                        <v-select
                            :options="currencySwitcherStore.symbolPositions"
                            label="name"
                            :clearable="false"
                            class="max-w-[320px] text-sm bg-white"
                            placeholder="Select"
                            required
                        >
                            <template #no-options>
                                <span></span>
                            </template>
                        </v-select>
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-base-100 text-sm font-medium">
                            Decimal Separator
                        </label>
                        <Input placeholder="Enter Decimal Separator" />
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-base-100 text-sm font-medium">
                            Thousand Separator
                        </label>
                        <Input placeholder="Enter Separator" />
                    </div>
                    <Button>Save Settings</Button>
                </div>
            </DropdownCard>
        </transition>
    </div>

    <Button class="flex items-center gap-2 pl-4" :outline="true">
        <AddSvg />
        Add Currency
    </Button>
</template>
