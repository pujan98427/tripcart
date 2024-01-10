<script setup lang="ts">
import { ref, onMounted } from 'vue';
import HelpToolSvg from '@/svgs/HelpToolSvg.vue';
import Input from '@/components/Input.vue';
import Button from '@/components/Button.vue';
import RadioToggle from '@/components/RadioToggle.vue';
import Checkbox from '@/components/CheckBox.vue';
import SelectField from '@/components/SelectField.vue';
import SwitchToggle from '@/components/SwitchToggle.vue';
import ButtonOutline from '@/components/ButtonOutline.vue';
import AddSvg from '@/svgs/AddSvg.vue';
import DeleteSvg from '@/svgs/DeleteSvg.vue';
import Accordion from '@/components/Accordion.vue';
import ValidationError from '@/components/ValidationError.vue';
import Warning from '@/components/Warning.vue';
import VueDatePicker from '@vuepic/vue-datepicker';
import '@vuepic/vue-datepicker/dist/main.css';
import { weeks, months } from '@/helpers/dateProvider.ts';
import { useTripStore } from '@/store/useTripStore';
import { createToaster } from '@/toast';
import { storeToRefs } from 'pinia';
import axios, { AxiosError, AxiosResponse } from 'axios';
import monthToReadableLabel from '@/helpers/monthProvider';

const bufferTime = ref([
    {
        title: 'Select a time duration',
        slug: '',
    },
    {
        title: 'Day(s)',
        slug: 'day',
    },
    {
        title: 'Hour(s)',
        slug: 'hour',
    },
]);

const duration = ref([
    {
        title: 'Per Person',
        slug: 'per_person',
    },
    {
        title: 'Per Group',
        slug: 'per_group',
    },
]);

/**
 * Date selection from first
 */

const emits = defineEmits<{
    (event: 'saved', menu: string);
}>();

const useTrip = useTripStore();
const toast = createToaster();
const localDate = ref<string>('');

interface DateInterface {
    id?: number;
    startingDate: string;
    totalPax: number;
    sellingPrice?: string;
    sellingType?: 'per_person' | 'per_group';
    crossedPrice: string;
    enableRepeat: boolean;
    repeatIn?: 'daily' | 'weekly' | 'monthly' | 'yearly';
    repeatSpecific: string[];
    repeatUntil: string;
}

interface DateErrorInterface {
    id?: string[];
    startingDate?: string[];
    totalPax?: string[];
    sellingPrice?: string[];
    sellingType?: string[];
    enableRepeat?: string[];
    repeatIn?: string[];
    repeatSpecific?: string[];
    repeatUntil?: string[];
}

interface GeneralTripDestructedInterface {
    bufferTime: {
        time: string;
        duration: string;
    };
}

interface PriceCategoryInterface {
    name: string;
    slug: string;
}

const {
    dates,
    generalTrip,
    priceCategories,
}: {
    dates: Array<DateInterface>;
    generalTrip: GeneralTripDestructedInterface;
    priceCategories: Array<PriceCategoryInterface>;
} = storeToRefs(useTrip);
const datesError = ref<DateErrorInterface>({});

function __formatFromDatepicker(selectedDate: Date): string {
    return `${selectedDate.getFullYear()}-${
        selectedDate.getMonth() + 1
    }-${selectedDate.getDate()}`;
}

function __formatLocalDate(selectedDate: string): string {
    const date = new Date(selectedDate);

    return `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(
        2,
        '0',
    )}-${date.getDate()}`;
}

function createDate(date: string): void {
    const selectedDate = __formatLocalDate(date);

    dates.value.push({
        startingDate: selectedDate,
        totalPax: useTrip?.pricing[0]?.maxPax ?? null,
        sellingPrice: useTrip?.pricing[0]?.sellingPrice ?? null,
        sellingType: 'per_person',
        crossedPrice: useTrip?.pricing[0]?.crossedPrice ?? null,
        enableRepeat: false,
        repeatIn: 'daily',
        repeatSpecific: [],
        repeatUntil: '',
    });

    localDate.value = '';
}

function selectOption(option) {
    const radioInput = document.querySelector(`#${option}`);
    console.log(radioInput);
    if (radioInput) {
        radioInput.click();
    }
}

function saveDate(): void {
    if (!useTrip.isTripSaved) {
        toast.warning('Please, save trip first');
        return;
    }

    axios
        .post(`/api/v1/trip/${useTrip.getOldSlug}/dates`, {
            bufferTime: generalTrip.value.bufferTime.time,
            bufferDuration: generalTrip.value.bufferTime.duration,
            dates: dates.value,
        })
        .then((response: AxiosResponse) => {
            datesError.value = {};
            toast.success('Saved successfully');
            emits('saved', 'TripInfoSetting');
        })
        .catch((error: AxiosError) => {
            if (error.response.status === 422) {
                // @ts-expect-error
                datesError.value = error.response.data.errors;
            }
            toast.error('Unable to save trip date');
        });
}

function formatSelectedDate(
    selectedDate: Date,
    index: number | string,
    field: string = 'startingDate',
) {
    dates.value[index][field] = `${selectedDate.getFullYear()}-${String(
        selectedDate.getMonth() + 1,
    ).padStart(2, '0')}-${selectedDate.getDate()}`;
}

function errorMessage(
    index: number | string,
    field: string,
): Array<string | null> {
    if (datesError.value[`dates.${index}.${field}`]) {
        return datesError.value[`dates.${index}.${field}`];
    }
    return [];
}

function maxDateForRepeatUntil(startPoint: string): Date {
    const startDate = new Date(startPoint);

    return new Date(
        startDate.getFullYear() + 2,
        startDate.getMonth(),
        startDate.getDate(),
    );
}

function warningIfRepeatDateExceeds(
    startPoint: string,
    endPoint?: string,
): boolean {
    if (endPoint) {
        return false;
    }
    const startDate = new Date(startPoint);
    const endDate = new Date(endPoint);
    const diffInMilliseconds = Math.abs(endDate - startDate);
    const days = Math.ceil(diffInMilliseconds / (1000 * 60 * 60 * 24));

    if (days > 731) {
        return true;
    }
    return false;
}

onMounted(useTrip.fetchCategories);

/**
 * Remove date
 */
function removeDateFromList(index: string | number) {
    dates.value = dates.value.filter((date, __index) => index !== __index);
}
</script>

<template>
    <div class="">
        <div class="">
            <div class=" ">
                <h2 class="text-xl text-base-90 mb-4">Departure Dates</h2>
                <div class="border-b border-base-20 mb-6"></div>
            </div>
            <div class="space-y-6">
                <!-- field -->
                <div class="flex flex-col tablet-md:flex-row gap-4">
                    <div class="basis-[248px] inline-flex items-center gap-1.5">
                        <label
                            for="email_address"
                            class="text-sm font-semibold text-base-500"
                        >
                            Buffer Time</label
                        >
                    </div>
                    <div class="flex items-center gap-1.5 w-full max-w-[336px]">
                        <Input
                            type="number"
                            placeholder="2"
                            class="w-full"
                            v-model="generalTrip.bufferTime.time"
                        />
                        <SelectField
                            :lists="bufferTime"
                            valueKey="slug"
                            nameKey="title"
                            class="max-w-[205px] w-full"
                            v-model="generalTrip.bufferTime.duration"
                        />
                    </div>
                </div>
                <!-- field -->
                <div class="flex flex-col tablet-md:flex-row gap-4">
                    <div class="basis-[248px] inline-flex items-center gap-1.5">
                        <label
                            for="email_address"
                            class="text-sm font-semibold text-base-500"
                        >
                            Starting Dates</label
                        >
                    </div>
                    <div class="flex items-center gap-1.5 flex-1">
                        <vue-date-picker
                            :min-date="new Date()"
                            placeholder="Select starting date..."
                            :enable-time-picker="false"
                            class="w-full max-w-[336px]"
                            v-model="localDate"
                            format="yyyy-MM-dd"
                            @update:model-value="createDate"
                        />
                    </div>
                </div>
                <!-- field -->
                <template v-if="dates.length">
                    <div
                        class="flex items-start gap-4"
                        v-for="(date, index) in dates"
                        :key="index"
                    >
                        <div
                            class="border border-base-30 flex-1 shadow-1 rounded-xl p-5"
                        >
                            <Accordion>
                                <template #AccodionTitle>
                                    <Checkbox
                                        class="gap-3"
                                        :label="
                                            monthToReadableLabel(
                                                date.startingDate,
                                            )
                                        "
                                    />
                                </template>
                                <div class="mt-6">
                                    <div class="space-y-6">
                                        <!-- field -->
                                        <div>
                                            <div
                                                class="flex flex-col tablet-md:flex-row gap-4"
                                            >
                                                <div
                                                    class="basis-[248px] inline-flex items-center gap-1.5"
                                                >
                                                    <label
                                                        for="email_address"
                                                        class="text-sm font-semibold text-base-500"
                                                        >Starting Dates</label
                                                    >
                                                </div>
                                                <div
                                                    class="flex items-center gap-1.5 flex-1"
                                                >
                                                    <vue-date-picker
                                                        :min-date="new Date()"
                                                        :placeholder="
                                                            date.startingDate
                                                        "
                                                        :enable-time-picker="
                                                            false
                                                        "
                                                        class="w-full max-w-[336px]"
                                                        v-model="
                                                            date.startingDate
                                                        "
                                                        format="yyyy-MM-dd"
                                                        @update:model-value="
                                                            (date: Date) =>
                                                                formatSelectedDate(
                                                                    date,
                                                                    index,
                                                                )
                                                        "
                                                    />
                                                </div>
                                            </div>
                                            <ValidationError
                                                :errors="
                                                    errorMessage(
                                                        index,
                                                        'startingDate',
                                                    )
                                                "
                                            />
                                        </div>
                                        <!-- field -->
                                        <div>
                                            <div
                                                class="flex flex-col tablet-md:flex-row gap-4"
                                            >
                                                <div
                                                    class="basis-[248px] inline-flex items-center gap-1.5"
                                                >
                                                    <label
                                                        for="email_address"
                                                        class="text-sm font-semibold text-base-500"
                                                    >
                                                        No. of Pax</label
                                                    >
                                                </div>
                                                <div
                                                    class="flex items-center gap-1.5 flex-1"
                                                >
                                                    <Input
                                                        type="number"
                                                        class="w-full max-w-[152px]"
                                                        v-model.number="
                                                            date.totalPax
                                                        "
                                                        min="0"
                                                        placeholder="Unlimited"
                                                    />
                                                </div>
                                            </div>
                                            <ValidationError
                                                :errors="
                                                    errorMessage(
                                                        index,
                                                        'totalPax',
                                                    )
                                                "
                                            />
                                        </div>

                                        <div>
                                            <div
                                                class="flex flex-col tablet-md:flex-row gap-4 mt-4"
                                            >
                                                <div
                                                    class="basis-[248px] inline-flex items-center gap-1.5"
                                                >
                                                    <label
                                                        for="email_address"
                                                        class="text-sm font-semibold text-base-500"
                                                    >
                                                        Selling Price
                                                    </label>
                                                </div>
                                                <div
                                                    class="flex items-center gap-1.5 flex-1"
                                                >
                                                    <Input
                                                        type="text"
                                                        placeholder="$ 250"
                                                        class="w-full"
                                                        v-model="
                                                            date.sellingPrice
                                                        "
                                                    />
                                                    <SelectField
                                                        :lists="duration"
                                                        valueKey="slug"
                                                        nameKey="title"
                                                        class="max-w-[144px] w-full"
                                                        v-model="
                                                            date.sellingType
                                                        "
                                                    />
                                                </div>
                                            </div>
                                            <ValidationError
                                                :errors="
                                                    errorMessage(
                                                        index,
                                                        'sellingPrice',
                                                    )
                                                "
                                            />
                                            <ValidationError
                                                :errors="
                                                    errorMessage(
                                                        index,
                                                        'sellingType',
                                                    )
                                                "
                                            />
                                        </div>

                                        <div>
                                            <div
                                                class="flex flex-col tablet-md:flex-row gap-4 mt-4"
                                            >
                                                <div
                                                    class="basis-[248px] inline-flex items-center gap-1.5"
                                                >
                                                    <label
                                                        for="email_address"
                                                        class="text-sm font-semibold text-base-500"
                                                    >
                                                        Crossed Price
                                                    </label>
                                                </div>
                                                <div
                                                    class="flex items-center gap-1.5 flex-1"
                                                >
                                                    <Input
                                                        type="text"
                                                        placeholder="$ 250"
                                                        class="w-full"
                                                        v-model="
                                                            date.crossedPrice
                                                        "
                                                    />
                                                </div>
                                            </div>
                                            <ValidationError
                                                :errors="
                                                    errorMessage(
                                                        index,
                                                        'sellingPrice',
                                                    )
                                                "
                                            />
                                            <ValidationError
                                                :errors="
                                                    errorMessage(
                                                        index,
                                                        'sellingType',
                                                    )
                                                "
                                            />
                                        </div>
                                        <div
                                            class="border-b border-base-20 my-4"
                                        ></div>
                                        <div
                                            class="flex flex-col tablet-md:flex-row gap-4"
                                        >
                                            <div
                                                class="basis-[248px] inline-flex items-center gap-1.5"
                                            >
                                                <label
                                                    for="email_address"
                                                    class="text-sm font-semibold text-base-500"
                                                >
                                                    Enable Repeat</label
                                                >
                                            </div>
                                            <div
                                                class="flex items-center gap-1.5 flex-1"
                                            >
                                                <SwitchToggle
                                                    v-model="date.enableRepeat"
                                                />
                                            </div>
                                        </div>
                                        <ValidationError
                                            :errors="
                                                errorMessage(
                                                    index,
                                                    'enableRepeat',
                                                )
                                            "
                                        />
                                        <template v-if="date.enableRepeat">
                                            <!-- field -->
                                            <div
                                                @click="
                                                    selectOption('dateDaily')
                                                "
                                                class="border border-primary-60 bg-primary-10 flex-1 shadow-1 rounded-xl py-5 px-6 cursor-pointer"
                                            >
                                                <span
                                                    class="inline-flex items-center gap-3"
                                                >
                                                    <input
                                                        type="radio"
                                                        v-model="date.repeatIn"
                                                        value="daily"
                                                        id="dateDaily"
                                                        class="h-5 w-5 cursor-pointer align-middle accent-primary-100 radioUI focus:outline-none focus:ring-2 focus:ring-primary-100 focus:ring-offset-2"
                                                    />
                                                    <label
                                                        for="dateDaily"
                                                        class="inline-block cursor-pointer text-sm font-medium text-base-100"
                                                    >
                                                        Daily
                                                    </label>
                                                </span>
                                            </div>
                                            <!-- field -->
                                            <div
                                                @click="
                                                    selectOption('dateWeekly')
                                                "
                                                class="border border-primary-60 bg-primary-10 flex-1 shadow-1 rounded-xl py-5 px-6 cursor-pointer"
                                            >
                                                <!-- <RadioToggle class="gap-3" name="repeat_condition" value="weekly"
v-model="date.repeatIn">
Weekly
</RadioToggle> -->
                                                <span
                                                    class="inline-flex items-center gap-3"
                                                >
                                                    <input
                                                        type="radio"
                                                        value="weekly"
                                                        v-model="date.repeatIn"
                                                        id="dateWeekly"
                                                        class="h-5 w-5 cursor-pointer align-middle accent-primary-100 radioUI focus:outline-none focus:ring-2 focus:ring-primary-100 focus:ring-offset-2"
                                                    />
                                                    <label
                                                        for="dateWeekly"
                                                        class="inline-block cursor-pointer text-sm font-medium text-base-100"
                                                    >
                                                        Weekly
                                                    </label>
                                                </span>
                                                <template
                                                    v-if="
                                                        date.repeatIn ===
                                                        'weekly'
                                                    "
                                                >
                                                    <div
                                                        class="border border-primary-60 mt-4 mb-6"
                                                    ></div>
                                                    <label
                                                        for=""
                                                        class="text-primary-100 text-sm font-medium"
                                                        >Select Weekdays:</label
                                                    >
                                                    <div
                                                        class="flex items-center gap-8 mt-4"
                                                    >
                                                        <div
                                                            class="inline-flex items-center"
                                                            v-for="week in weeks"
                                                            :key="week.value"
                                                        >
                                                            <span
                                                                class="inline-flex items-center"
                                                            >
                                                                <input
                                                                    class="hidden simple-checkbox1"
                                                                    type="checkbox"
                                                                    :id="
                                                                        week.value
                                                                    "
                                                                    :value="
                                                                        week.value
                                                                    "
                                                                    v-model="
                                                                        date.repeatSpecific
                                                                    "
                                                                />
                                                                <label
                                                                    :for="
                                                                        week.value
                                                                    "
                                                                    class="rounded-md border bg-white border-base-20 w-5 h-5 cursor-pointer"
                                                                ></label>
                                                            </span>
                                                            <label
                                                                :for="
                                                                    week.value
                                                                "
                                                                class="text-base-100 ml-3 font-medium text-sm cursor-pointer"
                                                            >
                                                                {{ week.name }}
                                                            </label>
                                                        </div>
                                                    </div>
                                                </template>
                                            </div>
                                            <!-- field -->
                                            <div
                                                @click="
                                                    selectOption('dateMonthly')
                                                "
                                                class="border border-primary-60 bg-primary-10 flex-1 shadow-1 rounded-xl py-5 px-6 cursor-pointer"
                                            >
                                                <!-- <RadioToggle class="gap-3" name="repeat_condition" value="monthly"
v-model="date.repeatIn">
Monthly
</RadioToggle> -->
                                                <span
                                                    class="inline-flex items-center gap-3"
                                                >
                                                    <input
                                                        type="radio"
                                                        v-model="date.repeatIn"
                                                        value="monthly"
                                                        id="dateMonthly"
                                                        class="h-5 w-5 cursor-pointer align-middle accent-primary-100 radioUI focus:outline-none focus:ring-2 focus:ring-primary-100 focus:ring-offset-2"
                                                    />
                                                    <label
                                                        for="dateMonthly"
                                                        class="inline-block cursor-pointer text-sm font-medium text-base-100"
                                                    >
                                                        Monthly
                                                    </label>
                                                </span>
                                            </div>
                                            <!-- field -->
                                            <div
                                                class="border border-primary-60 bg-primary-10 flex-1 shadow-1 rounded-xl py-5 px-6 cursor-pointer"
                                                @click="
                                                    selectOption('dateYearl')
                                                "
                                            >
                                                <span
                                                    class="inline-flex items-center gap-3"
                                                >
                                                    <input
                                                        type="radio"
                                                        v-model="date.repeatIn"
                                                        value="yearly"
                                                        id="dateYearly"
                                                        class="h-5 w-5 cursor-pointer align-middle accent-primary-100 radioUI focus:outline-none focus:ring-2 focus:ring-primary-100 focus:ring-offset-2"
                                                    />
                                                    <label
                                                        for="dateMonthly"
                                                        class="inline-block cursor-pointer text-sm font-medium text-base-100"
                                                    >
                                                        Yearly
                                                    </label>
                                                </span>
                                            </div>
                                            <ValidationError
                                                :errors="
                                                    errorMessage(
                                                        index,
                                                        'repeatIn',
                                                    )
                                                "
                                            />
                                            <ValidationError
                                                :errors="
                                                    errorMessage(
                                                        index,
                                                        'repeatSpecific',
                                                    )
                                                "
                                            />

                                            <!-- field -->
                                            <div>
                                                <div
                                                    class="flex flex-col tablet-md:flex-row gap-4"
                                                >
                                                    <div
                                                        class="basis-[248px] inline-flex items-center gap-1.5"
                                                    >
                                                        <label
                                                            for="email_address"
                                                            class="text-sm font-semibold text-base-500"
                                                            >Repeat Until</label
                                                        >
                                                    </div>
                                                    <div
                                                        class="flex items-center gap-1.5 flex-1"
                                                    >
                                                        <vue-date-picker
                                                            :min-date="
                                                                new Date()
                                                            "
                                                            :max-date="
                                                                maxDateForRepeatUntil(
                                                                    date.startingDate,
                                                                )
                                                            "
                                                            :placeholder="
                                                                date.startingDate
                                                            "
                                                            :enable-time-picker="
                                                                false
                                                            "
                                                            class="w-full max-w-[336px]"
                                                            v-model="
                                                                date.repeatUntil
                                                            "
                                                            format="yyyy-MM-dd"
                                                            @update:model-value="
                                                                (date: Date) =>
                                                                    formatSelectedDate(
                                                                        date,
                                                                        index,
                                                                        'repeatUntil',
                                                                    )
                                                            "
                                                        />
                                                    </div>
                                                </div>
                                                <ValidationError
                                                    :errors="
                                                        errorMessage(
                                                            index,
                                                            'repeatUntil',
                                                        )
                                                    "
                                                />
                                            </div>
                                            <Warning
                                                v-if="
                                                    warningIfRepeatDateExceeds(
                                                        date.startingDate,
                                                        date.repeatUntil,
                                                    )
                                                "
                                                title="You cannot set the repeat until date for more than 2 years."
                                            />
                                        </template>
                                    </div>
                                </div>
                            </Accordion>
                        </div>
                        <button
                            class="text-base-50 hover:text-primary-100 mt-6"
                            @click="removeDateFromList(index)"
                        >
                            <DeleteSvg />
                        </button>
                    </div>
                </template>
            </div>
            <div class="border-b border-base-20 mt-6"></div>
            <Button
                @button-clicked="saveDate"
                classes="py-[7px] px-6 px-6 mt-8"
            >
                Save & Continue
            </Button>
        </div>
    </div>
</template>
