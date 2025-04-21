<script setup lang="ts">
import VSelect from "vue-select";
import Input from "@/components/Input.vue";
import SettingSvg from "@/svgs/SettingSvg.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import RefreshSvg from "@/svgs/RefreshSvg.vue";
import Button from "@/components/Button.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import DropdownCard from "@/components/DropdownCard.vue";
import { ref, onMounted, onUnmounted, computed, watch } from "vue";
import { useCurrencyStore } from "@/store/currency.store";
import { ExchangeRate } from "@/services/currency/type";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import { createToaster } from "@/toast";
import { onClickOutside } from "@vueuse/core";
import draggable from "vuedraggable";
import DragSvg from "@/svgs/DragSvg.vue";

const props = defineProps<{
    exchangeRate: ExchangeRate[];
}>();
const currencyStore = useCurrencyStore();
const counter = ref<number>(1);
const expandDropdown = ref<boolean>(false);
const settingsButtonRef = ref<HTMLElement | null>(null);
const activeButtonRef = ref<HTMLElement | null>(null);
const dropdownPosition = ref({ x: 0, y: 0 });
const selectedColumn = ref<ExchangeRate | null>(null);
const drag = ref(false);

// Create a local copy of the exchangeRate prop
const localExchangeRate = ref(
    props.exchangeRate ? [...props.exchangeRate] : [],
);
// Watch for changes to the prop and update the local copy
watch(
    () => props.exchangeRate,
    (newVal) => {
        localExchangeRate.value = [...newVal];
    },
    { deep: true },
);

const symbolPositions = [
    {
        name: "Left",
        value: "left",
    },
    {
        name: "Right",
        value: "right",
    },
    {
        name: "Left with space",
        value: "left-space",
    },
    {
        name: "Right with space",
        value: "right-space",
    },
];
const toast = createToaster();
const updateCurrency = (column: ExchangeRate) => {
    if (column.currency_id) {
        const currency = currencyStore.currencies.find(
            (currency) => currency.id === column.currency_id,
        );
        if (currency) {
            column.flag = currency.flag;
        }
    } else {
        column.flag = null;
    }
};

const updateDropdownPosition = (button: HTMLElement) => {
    const rect = button.getBoundingClientRect();
    dropdownPosition.value = {
        x: rect.left,
        y: rect.top + window.scrollY,
    };
};

const toggleDropdown = (event: Event, index: number, column: ExchangeRate) => {
    const button = event.currentTarget as HTMLElement;
    selectedColumn.value = column;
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

// function outsideClicked() {
//     if (expandDropdown.value) {
//         if (counter.value > 1) {
//             counter.value = 1;
//             expandDropdown.value = false;
//         } else {
//             counter.value++;
//         }
//     }
// }
const dropdownRef = ref(null);
onClickOutside(dropdownRef, (event) => {
    expandDropdown.value = false;
});

// Function to handle when dragging ends
const arrangeExchangeRate = () => {
    drag.value = false;
    // Emit the updated array to the parent
    emits("update:exchange-rate", localExchangeRate.value);
};

const resetCurrencyLoading = ref(-1);
const emits = defineEmits(["currency-reset", "update:exchange-rate"]);
const resetCurrency = async (column: ExchangeRate, index: number) => {
    try {
        resetCurrencyLoading.value = index;
        const response = await currencyStore.dispatchResetCurrency(column);
        toast.success(response.message);
        emits("currency-reset");
    } catch (error) {
        console.log(error);
    } finally {
        resetCurrencyLoading.value = -1;
    }
};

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
// const currentPage = ref(1);
// const pageSize = ref(10);
// const paginatedExchangeRates = computed(() => {
//     const start = (currentPage.value - 1) * pageSize.value;
//     const end = start + pageSize.value;
//     return currencyStore.agencyCurrency.exchange_rate.slice(start, end);
// });
// const totalPages = computed(() =>
//     Math.ceil(
//         currencyStore.agencyCurrency.exchange_rate.length / pageSize.value,
//     ),
// );

// const changePage = (page: number) => {
//     if (page >= 1 && page <= totalPages.value) {
//         currentPage.value = page;
//     }
// };
</script>

<template>
    <div
        class="text-left bg-white mt-8 border border-base-30 rounded-lg small-v-scroll max-[1200px]:overflow-x-auto max-[1200px]:overflow-y-hidden"
    >
        <table
            class="w-full rounded-lg min-w-[900px]"
            v-if="props.exchangeRate"
        >
            <thead class="w-full">
                <tr class="rounded-t-2xl bg-base-10 overflow-hidden">
                    <th
                        class="px-6 py-3 border-b border-base-30 text-base-70 font-medium text-sm"
                    ></th>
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
            <draggable
                v-model="localExchangeRate"
                tag="tbody"
                item-key="currency_id"
                handle=".handle"
                @update="arrangeExchangeRate"
                @end="drag = false"
                @start="drag = true"
            >
                <template #item="{ element: column, index }">
                    <transition-group
                        class="border-2xl border-b border-base-30 last:border-b-0"
                        tag="tr"
                        name="slide-up"
                        :animation="200"
                        appear
                        :key="column.currency_id"
                    >
                        <td class="px-3 py-3.5">
                            <span
                                class="handle text-base-50 hover:text-primary-100 cursor-move"
                            >
                                <DragSvg />
                            </span>
                        </td>
                        <td class="pr-6 py-3.5 w-[368px]">
                            <v-select
                                v-model="column.currency_id"
                                :options="currencyStore.currencies"
                                label="label"
                                :reduce="(currency) => currency.id"
                                :clearable="true"
                                @update:model-value="updateCurrency(column)"
                                class="max-w-[320px] text-sm bg-white"
                                placeholder="Select Currency"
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
                                <span
                                    class="rounded-full w-5 h-5 aspect-square overflow-hidden flex items-center justify-center"
                                >
                                    <span class="text-[25px]">
                                        {{ column.flag ?? "-" }}
                                    </span>
                                </span>
                            </div>
                        </td>
                        <td class="px-6 py-3 5 w-[500px]">
                            <div class="flex items-center">
                                <div
                                    class="flex-1 px-3.5 py-2.5 bg-base-10 border border-base-30 rounded-l border-r-0 h-[44px]"
                                >
                                    <span
                                        class="text-base text-base-50 leading-6"
                                    >
                                        {{
                                            currencyStore.agencyCurrency
                                                ?.currency?.code
                                        }}
                                        {{
                                            currencyStore.agencyCurrency
                                                ?.currency?.symbol
                                        }}1 =
                                    </span>
                                </div>
                                <div class="flex-1">
                                    <Input
                                        class="rounded-l-none"
                                        v-model="column.exchange_rate"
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
                                    @click="
                                        toggleDropdown($event, index, column)
                                    "
                                >
                                    <SettingSvg />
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
                                    class="relative group text-base-50 hover:text-primary-100"
                                    @click.prevent="
                                        resetCurrency(column, index)
                                    "
                                >
                                    <SpinnerSvg1
                                        v-if="resetCurrencyLoading === index"
                                        class="w-5 h-5"
                                    />
                                    <RefreshSvg v-else />
                                    <span
                                        class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block custom-transition"
                                    >
                                        <span
                                            class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                        ></span>
                                        Reset
                                    </span>
                                </button>
                                <button
                                    class="relative group text-base-50 hover:text-alert-red"
                                    @click="
                                        currencyStore.removeExchangeRate(index)
                                    "
                                >
                                    <DeleteSvg />
                                    <span
                                        class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-sm font-normal top-[calc(100%_+_20px)] rounded-lg block custom-transition"
                                    >
                                        <span
                                            class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                                        ></span>
                                        Remove
                                    </span>
                                </button>
                            </div>
                        </td>
                    </transition-group>
                </template>
            </draggable>
        </table>
        <!-- <div class="flex justify-between items-center mt-4">
            <button
                @click="changePage(currentPage - 1)"
                :disabled="currentPage === 1"
                class="px-4 py-2 border rounded"
            >
                Prev
            </button>

            <span>Page {{ currentPage }} of {{ totalPages }}</span>

            <button
                @click="changePage(currentPage + 1)"
                :disabled="currentPage === totalPages"
                class="px-4 py-2 border rounded"
            >
                Next
            </button>
        </div> -->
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
                :pointedArrowBottom="true"
                :pointedArrow="false"
                class="max-w-[295px] !py-0 shadow-[0px_4px_16px_0px_#0000001F]"
                :left="true"
                :style="{
                    position: 'absolute',
                    left: `${dropdownPosition.x}px`,
                    top: `${dropdownPosition.y}px`,
                    transform:
                        'translateX(-252px) translateY(calc(-100% - 10px))',
                }"
                ref="dropdownRef"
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
                            v-model="selectedColumn.position"
                            :options="symbolPositions"
                            :reduce="(option) => option.value"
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
                        <Input
                            placeholder="Enter Decimal Separator"
                            v-model="selectedColumn.decimal_separator"
                        />
                    </div>
                    <div class="space-y-1.5">
                        <label class="text-base-100 text-sm font-medium">
                            Thousand Separator
                        </label>
                        <Input
                            placeholder="Enter Separator"
                            v-model="selectedColumn.thousand_separator"
                        />
                    </div>
                </div>
            </DropdownCard>
        </transition>
    </div>

    <Button
        class="flex items-center gap-2 pl-4"
        :outline="true"
        @click="currencyStore.addExchangeRate"
    >
        <AddSvg />
        Add Currency
    </Button>

    <!-- <pre>{{ selectedColumn }}</pre>
    <pre>{{ currencyStore.agencyCurrency.exchange_rate }}</pre> -->
</template>
<style scoped lang="scss">
.emoji-flag {
    font-family:
        "Segoe UI Emoji", "Noto Color Emoji", "Apple Color Emoji", sans-serif;
    /* Optional: Explicitly enable emoji rendering */
    font-feature-settings: "emoji";
}
</style>
