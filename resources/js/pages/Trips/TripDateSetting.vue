<script setup lang="ts">
import { ref } from 'vue';
import HelpToolSvg from '@/svgs/HelpToolSvg.vue';
import Input from '@/components/Input.vue';
import Button from '@/components/Button.vue';
import RadioToggle from '@/components/RadioToggle.vue';
import SelectField from '@/components/SelectField.vue';
import SwitchToggle from '@/components/SwitchToggle.vue';
import ButtonOutline from '@/components/ButtonOutline.vue';
import AddSvg from '@/svgs/AddSvg.vue';
import DeleteSvg from '@/svgs/DeleteSvg.vue';
import Accordion from '@/components/Accordion.vue';
import CheckBox from '@/components/CheckBox.vue';
import Warning from '@/components/Warning.vue';
import VueDatePicker from '@vuepic/vue-datepicker';
import '@vuepic/vue-datepicker/dist/main.css';
import { weeks, months } from '@/helpers/dateProvider.ts';

const duration = ref([
    {
        title: 'Per person',
        slug: 'per_person',
    },
    {
        title: 'Per group',
        slug: 'per_group',
    },
]);

/**
 * Date selection from first
 */

 const emits = defineEmits<{
    (event: 'saved', menu: string);
}>();

function saveDate(): void {
    emits('saved', 'TripInfoSetting');
}
</script>

<template>
    <div class="">
        <div class="bg-white rounded-tl-2xl rounded-bl-2xl mt-2 p-8">
            <div class=" ">
                <h2 class="text-xl text-base-90 mb-4">Departure Dates</h2>
                <div class="border-b border-base-20 mb-6"></div>
            </div>
            <div class="space-y-6">
                <!-- field -->
                <div class="flex flex-col tablet-md:flex-row gap-4">
                    <div class="basis-[165px] inline-flex items-center gap-1.5">
                        <label
                            for="email_address"
                            class="text-sm font-semibold text-base-500"
                        >
                            Starting Dates</label
                        >
                        <span class="inline-block text-base-50">
                            <HelpToolSvg />
                        </span>
                    </div>
                    <div class="flex items-center gap-1.5 flex-1">
                        <vue-date-picker
                            :min-date="new Date()"
                            placeholder="Select starting date..."
                            :enable-time-picker="false"
                            class="w-full max-w-[336px]"
                        />
                        <ButtonOutline
                            classes="py-[11px] gap-2 inline-flex  px-6  text-sm"
                        >
                            <span class="inline-flex">
                                <AddSvg />
                            </span>
                            Add Itinerary
                        </ButtonOutline>
                    </div>
                </div>
                <!-- field -->
                <div class="flex items-start gap-4">
                    <div
                        class="border border-base-30 flex-1 shadow-1 rounded-xl p-5"
                    >
                        <Accordion>
                            <template #AccodionTitle>
                                <RadioToggle class="gap-3">
                                    2023-12-13
                                </RadioToggle>
                            </template>
                            <div class="mt-6">
                                <div class="space-y-6">
                                    <!-- field -->
                                    <div
                                        class="flex flex-col tablet-md:flex-row gap-4"
                                    >
                                        <div
                                            class="basis-[165px] inline-flex items-center gap-1.5"
                                        >
                                            <label
                                                for="email_address"
                                                class="text-sm font-semibold text-base-500"
                                            >
                                                Starting Dates</label
                                            >
                                            <span
                                                class="inline-block text-base-50"
                                            >
                                                <HelpToolSvg />
                                            </span>
                                        </div>
                                        <div
                                            class="flex items-center gap-1.5 flex-1"
                                        >
                                            <Input
                                                type="date"
                                                placeholder="Write you text..."
                                                class="w-full max-w-[152px]"
                                            />
                                        </div>
                                    </div>
                                    <!-- field -->
                                    <div
                                        class="flex flex-col tablet-md:flex-row gap-4"
                                    >
                                        <div
                                            class="basis-[165px] inline-flex items-center gap-1.5"
                                        >
                                            <label
                                                for="email_address"
                                                class="text-sm font-semibold text-base-500"
                                            >
                                                No. of Pax</label
                                            >
                                            <span
                                                class="inline-block text-base-50"
                                            >
                                                <HelpToolSvg />
                                            </span>
                                        </div>
                                        <div
                                            class="flex items-center gap-1.5 flex-1"
                                        >
                                            <Input
                                                type="number"
                                                class="w-full max-w-[152px]"
                                            />
                                        </div>
                                    </div>

                                    <!-- field -->
                                    <div
                                        class="flex flex-col tablet-md:flex-row gap-4"
                                    >
                                        <div
                                            class="basis-[165px] inline-flex items-center gap-1.5"
                                        >
                                            <label
                                                for="email_address"
                                                class="text-sm font-semibold text-base-500"
                                            >
                                                Selling Price</label
                                            >
                                            <span
                                                class="inline-block text-base-50"
                                            >
                                                <HelpToolSvg />
                                            </span>
                                        </div>
                                        <div
                                            class="flex items-center gap-1.5 flex-1"
                                        >
                                            <Input
                                                type="number"
                                                placeholder="Write you text..."
                                                class="w-full"
                                            />
                                            <SelectField
                                                :lists="duration"
                                                valueKey="slug"
                                                nameKey="title"
                                                class="w-full"
                                            />
                                        </div>
                                    </div>
                                    <!-- field -->

                                    <div
                                        class="flex flex-col tablet-md:flex-row gap-4"
                                    >
                                        <div
                                            class="basis-[165px] inline-flex items-center gap-1.5"
                                        >
                                            <label
                                                for="email_address"
                                                class="text-sm font-semibold text-base-500"
                                            >
                                                Enable Repeat</label
                                            >
                                            <span
                                                class="inline-block text-base-50"
                                            >
                                                <HelpToolSvg />
                                            </span>
                                        </div>
                                        <div
                                            class="flex items-center gap-1.5 flex-1"
                                        >
                                            <SwitchToggle />
                                        </div>
                                    </div>
                                    <!-- field -->
                                    <div
                                        class="border border-primary-60 bg-primary-10 flex-1 shadow-1 rounded-xl py-5 px-6"
                                    >
                                        <RadioToggle class="gap-3">
                                            Daily
                                        </RadioToggle>
                                    </div>
                                    <!-- field -->
                                    <div
                                        class="border border-primary-60 bg-primary-10 flex-1 shadow-1 rounded-xl py-5 px-6"
                                    >
                                        <RadioToggle class="gap-3">
                                            Weekly
                                        </RadioToggle>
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
                                            <CheckBox label="Sun" />
                                            <CheckBox label="Mon" />
                                            <CheckBox label="Tue" />
                                            <CheckBox label="Wed" />
                                            <CheckBox label="Thu" />
                                            <CheckBox label="Fri" />
                                            <CheckBox label="Sat" />
                                        </div>
                                    </div>
                                    <!-- field -->
                                    <div
                                        class="border border-primary-60 bg-primary-10 flex-1 shadow-1 rounded-xl py-5 px-6"
                                    >
                                        <RadioToggle class="gap-3">
                                            Monthly
                                        </RadioToggle>
                                    </div>
                                    <!-- field -->
                                    <div
                                        class="border border-primary-60 bg-primary-10 flex-1 shadow-1 rounded-xl py-5 px-6"
                                    >
                                        <RadioToggle class="gap-3">
                                            Yearly
                                        </RadioToggle>
                                    </div>
                                    <!-- field -->
                                    <div
                                        class="flex flex-col tablet-md:flex-row gap-4"
                                    >
                                        <div
                                            class="basis-[165px] inline-flex items-center gap-1.5"
                                        >
                                            <label
                                                for="email_address"
                                                class="text-sm font-semibold text-base-500"
                                                >Repeat Until</label
                                            >
                                            <span
                                                class="inline-block text-base-50"
                                            >
                                                <HelpToolSvg />
                                            </span>
                                        </div>
                                        <div
                                            class="flex items-center gap-1.5 flex-1"
                                        >
                                            <Input
                                                type="date"
                                                placeholder="Write you text..."
                                                class="w-full max-w-[336px]"
                                            />
                                        </div>
                                    </div>
                                    <Warning
                                        :title="'Trip Booking Limit Exceeded'"
                                    />
                                </div>
                            </div>
                        </Accordion>
                    </div>
                    <button class="text-base-50 hover:text-primary-100 mt-6">
                        <DeleteSvg />
                    </button>
                </div>
            </div>
            <div class="border-b border-base-20 mt-6"></div>
            <Button classes="py-[7px] px-6 px-6 mt-8"> Save & Continue</Button>
        </div>
    </div>
</template>
