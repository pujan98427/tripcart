<script setup lang="ts">
import Button from '@/components/Button.vue';
import ButtonOutline from '@/components/ButtonOutline.vue';
import Editor from '@/components/Editor.vue';
import Input from '@/components/Input.vue';
import ValidationError from '@/components/ValidationError.vue';
import { useTripStore } from '@/store/useTripStore';
import AddSvg from '@/svgs/AddSvg.vue';
import DeleteSvg from '@/svgs/DeleteSvg.vue';
import { createToaster } from '@/toast';
import axios, { AxiosError, AxiosResponse } from 'axios';
import { storeToRefs } from 'pinia';
import { onMounted, ref } from 'vue';
import { useRouter } from 'vue-router';

const toast = createToaster();
const tripStore = useTripStore();
const { itinerariesList, generalTrip } = storeToRefs(tripStore);
const tripSlug = tripStore.getOldSlug;

const router = useRouter();

interface validationErrorInterface {
    title: Array<string>;
    day: Array<string>;
    accommodation: Array<string>;
    description: Array<string>;
    meals: Array<string>;
}

const validationErrors = ref<validationErrorInterface>({
    title: [],
    day: [],
    accommodation: [],
    description: [],
    meals: [],
});

interface validationTitleErrorInterface {
    itinerary_title: Array<string>;
}

const validationTitleErrors = ref<validationTitleErrorInterface>({
    itinerary_title: [],
});

const mealList = ref([]);

/**
 * Mounted hooks
 */

const fetchTripItineraries = (): void => {
    axios
        .get(`/api/v1/trip/${tripSlug}/get-trip-itineraries`)
        .then((response: AxiosResponse) => {
            const res = response.data.data.trip_itineraries;
            if (res.length === 0) {
                itinerariesList.value = [
                    {
                        key: 0,
                        index: 0,
                        day: '',
                        title: '',
                        description: '',
                        accommodation: '',
                        meals: [],
                    },
                ];
            } else {
                itinerariesList.value = res;
            }
        })
        .catch((error: AxiosError) => {
            console.log(error.message);
        });
};

const fetchMeals = () => {
    axios
        .get('/api/v1/trip/get-meal-list')
        .then((response: AxiosResponse) => {
            mealList.value = response.data.data.meals;
        })
        .catch((error: AxiosError) => {
            toast.error('Unable to fetch meals');
        });
};

onMounted(() => {
    fetchMeals();
    fetchTripItineraries();
});

const addItinerary = (): void => {
    const itinerariesListLength = itinerariesList.value.length;
    const newKey = itinerariesListLength + 1;
    const newDay = itinerariesListLength + 1;
    itinerariesList.value.push({
        key: newKey,
        index: itinerariesListLength,
        day: '',
        title: '',
        description: '',
        accommodation: '',
        meals: [],
    });
};

const removeItinerary = (key): void => {
    if (itinerariesList.value.length > 1) {
        itinerariesList.value = itinerariesList.value.filter(
            (itinerary) => itinerary.key !== key,
        );
    }
};

const resetValidationErrors = () => {
    validationErrors.value = {
        title: [],
        day: [],
        accommodation: [],
        description: [],
        meals: [],
    };
};

const getError = (index, field): any => {
    let property = `itineraries.${index}.${field}`;
    if (!validationErrors.value.hasOwnProperty(property)) {
        return [];
    }
    return validationErrors.value[property];
};

const toggleSelectAll = (itinerary): void => {
    if (itinerary.meals.length === mealList.value.length) {
        itinerary.meals = [];
    } else {
        itinerary.meals = mealList.value.map((meal) => meal.id);
    }
};

const toggleMealSelection = (itinerary, mealId): void => {
    const index = itinerary.meals.findIndex((id) => id === mealId);

    if (index !== -1) {
        itinerary.meals.splice(index, 1);
    } else {
        itinerary.meals.push(mealId);
    }
};

const emits = defineEmits<{
    (event: 'saved', menu: string);
}>();

const saveItineraries = (): void => {
    axios
        .post(`/api/v1/trip/${tripSlug}/update-itinerary-title`, {
            itinerary_title: generalTrip.value.itinerary_title,
        })
        .then((response: AxiosResponse) => {
            axios
                .post(`/api/v1/trip/${tripSlug}/itineraries`, {
                    itineraries_title: generalTrip.value.itinerary_title,
                    itineraries: itinerariesList.value,
                })
                .then((response: AxiosResponse) => {
                    toast.success('Itineraries saved successfully');
                    emits('saved', 'IncludesSetting');
                })
                .catch((error: AxiosError) => {
                    toast.error('Unable to save itineraries');
                    // @ts-expect-error
                    validationErrors.value = error.response.data.errors;
                });
        })
        .catch((error: AxiosError) => {
            toast.error('Unable to save itinerary title');
            // @ts-expect-error
            validationTitleErrors.value = error.response.data.errors;
        });
};

const getButtonLabel = (itinerary) => {
    return itinerary.meals.length === mealList.value.length
        ? 'Deselect All'
        : 'Select All';
};

function updateDescription(index: string | number, data: object) {
    itinerariesList.value[index].description = data;
}
</script>

<template>
    <div class="">
        <form @submit.prevent="saveItineraries">
            <div class="">
                <div class=" ">
                    <input
                        type="text"
                        class="text-4xl text-base-100 font-medium p-1 w-full"
                        v-model="generalTrip.itinerary_title"
                    />
                    <ValidationError
                        :errors="validationTitleErrors.itinerary_title"
                    />

                    <div class="border-b border-base-20 my-4"></div>
                </div>
                <div
                    class=""
                    v-for="(itinerary, index) in itinerariesList"
                    :key="itinerary.key"
                >
                    <div class="flex items-start">
                        <div
                            class="flex flex-col tablet-md:flex-row gap-4 max-w-[181px]"
                        >
                            <div class="inline-flex items-center gap-1.5">
                                <label
                                    for="email_address"
                                    class="text-sm font-semibold text-base-500"
                                    >Day</label
                                >
                            </div>
                            <div class="flex items-center gap-1.5">
                                <div class="border-b border-base-20 pb-4"></div>
                                <div class="">
                                    <div class="">
                                        <Input
                                            type="text"
                                            class="max-w-[100px]"
                                            v-model="itinerariesList[index].day"
                                        />
                                        <ValidationError
                                            :errors="getError(index, 'day')"
                                            field="day"
                                        />
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div
                            class="flex-1 tablet-md:border-l border-base-20 pl-4 ml-4"
                        >
                            <div class="flex gap-4">
                                <div class="w-full">
                                    <input
                                        class="text-base text-base-100 font-medium h-[unset] w-full px-2 py-1"
                                        contenteditable=""
                                        placeholder="Title goes here..."
                                        v-model="itinerariesList[index].title"
                                    />
                                    <ValidationError
                                        :errors="getError(index, 'title')"
                                        field="title"
                                    />
                                </div>

                                <button
                                    type="button"
                                    @click="removeItinerary(itinerary.key)"
                                    class="text-alert-red hover:text-alert-red/80"
                                    v-if="index !== 0"
                                >
                                    <DeleteSvg />
                                </button>
                            </div>

                            <div
                                class="border-t border-b py-6 border-base-20 mt-4 rounded-lg min-h-[230px]"
                            >
                                <Editor
                                    class=""
                                    :note="itinerariesList[index].description"
                                    @saveNote="
                                        (data) => updateDescription(index, data)
                                    "
                                />
                            </div>

                            <div class="space-y-6 mt-6">
                                <!-- field -->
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
                                            Accommodation</label
                                        >
                                    </div>
                                    <div
                                        class="flex items-center gap-1.5 flex-1"
                                    >
                                        <Input
                                            type="text"
                                            placeholder="Write you text..."
                                            class="w-full"
                                            v-model="
                                                itinerariesList[index]
                                                    .accommodation
                                            "
                                        />
                                        <ValidationError
                                            :errors="
                                                getError(index, 'accommodation')
                                            "
                                            field="accommodation"
                                        />
                                    </div>
                                </div>
                                <!-- field -->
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
                                            Meals</label
                                        >
                                    </div>
                                    <div
                                        class="flex items-center gap-1.5 flex-1"
                                    >
                                        <fieldset>
                                            <div class="space-y-5">
                                                <div
                                                    class="flex gap-4 items-center"
                                                >
                                                    <template
                                                        v-for="(
                                                            meal, keyindex
                                                        ) in mealList"
                                                        :key="keyindex"
                                                    >
                                                        <span
                                                            class="inline-flex items-center"
                                                        >
                                                            <input
                                                                class="hidden simple-checkbox1"
                                                                type="checkbox"
                                                                :id="
                                                                    meal.id +
                                                                    '-' +
                                                                    index +
                                                                    '-' +
                                                                    keyindex
                                                                "
                                                                :value="meal.id"
                                                                v-model="
                                                                    itinerary.meals
                                                                "
                                                            />
                                                            <label
                                                                :for="
                                                                    meal.id +
                                                                    '-' +
                                                                    index +
                                                                    '-' +
                                                                    keyindex
                                                                "
                                                                class="rounded-md border bg-white border-base-20 w-5 h-5 cursor-pointer"
                                                            ></label>
                                                        </span>
                                                        <label
                                                            :for="
                                                                meal.id +
                                                                '-' +
                                                                index +
                                                                '-' +
                                                                keyindex
                                                            "
                                                            class="text-base-100 ml-3 font-medium text-sm cursor-pointer"
                                                        >
                                                            {{ meal.name }}
                                                        </label>
                                                    </template>

                                                    <!-- <CustomCheckbox
                                                        v-for="meal in mealList"
                                                        :key="meal.id"
                                                        :label="meal.name"
                                                        :value="meal.id"
                                                        v-model="
                                                            itinerary.meals
                                                        "
                                                        @input="
                                                            () =>
                                                                toggleMealSelection(
                                                                    itinerary,
                                                                    meal.id,
                                                                )
                                                        "
                                                    />  -->
                                                    <ValidationError
                                                        :errors="
                                                            getError(
                                                                index,
                                                                'meals',
                                                            )
                                                        "
                                                        field="meals"
                                                    />

                                                    <Button
                                                        classes="px-6"
                                                        @click="
                                                            () =>
                                                                toggleSelectAll(
                                                                    itinerary,
                                                                )
                                                        "
                                                    >
                                                        {{
                                                            getButtonLabel(
                                                                itinerary,
                                                            )
                                                        }}
                                                    </Button>
                                                </div>
                                            </div>
                                        </fieldset>
                                    </div>
                                </div>
                                <!--    <div class="">
<div class="flex flex-col  tablet-md:flex-row gap-4">
<div class="basis-[248px] inline-flex items-center gap-1.5 ">
    <label for="email_address" class="text-sm font-semibold text-base-500"> Add
        Gallery</label>
    <span class="inline-block text-base-50">
        <HelpToolSvg />
    </span>
</div>
<div class="flex items-center gap-1.5 flex-1">
    <SwitchToggle />
</div>
</div>
<p class="mt-4 text-sm text-base-70">Enable this if you want to add photos. Explore our dynamic
gallery feature!</p>
</div>-->
                            </div>
                        </div>
                    </div>
                    <div
                        class="border-b border-base-20 my-6"
                        v-if="index !== itinerariesList.length - 1"
                    ></div>
                </div>
                <div class="border-b border-base-20 my-6"></div>

                <ButtonOutline
                    classes="py-[11px] gap-2 inline-flex  px-6  text-sm"
                    @click="addItinerary"
                >
                    <span class="inline-flex">
                        <AddSvg />
                    </span>
                    Add Itinerary
                </ButtonOutline>
                <div class="border-b border-base-20 mt-6 mb-8"></div>
                <Button classes="py-[7px] px-6 inline-flex" type="submit">
                    Save & Continue
                </Button>
            </div>
        </form>
    </div>
</template>

