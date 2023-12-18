<script setup lang="ts">
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import Input from '@/components/Input.vue';
import Button from "@/components/Button.vue";
import ButtonOutline from "@/components/ButtonOutline.vue";
import CheckBox from "@/components/CheckBox.vue";
import {onMounted, ref} from "vue";
import axios, {AxiosError, AxiosResponse} from "axios";

interface formInterface {
    title: string;
    slug: string;
    day: string;
    accommodation: string;
    description: string;
    meals: Array<number>;
}

interface validationErrorInterface {
    title: Array<string>;
    slug: Array<string>;
    day: Array<string>;
    accommodation: Array<string>;
    description: Array<string>;
    meals: Array<string>;
}

const formData = ref<formInterface>({
    title: '',
    slug: '',
    day: '',
    accommodation: '',
    description: '',
    meals: [],
});

const validationErrors = ref<validationErrorInterface>({
    title: [],
    slug: [],
    day: [],
    accommodation: [],
    description: [],
    meals: [],
});

const mealList = ref([]);

const selectedMeals = ref([]);

const itinerariesList = ref([{key: 1, index: 0, day: 1, accommodation: '', meals: []}]);

onMounted(() => {
    fetchMeals();
});

const addItinerary = () => {
    const newKey = itinerariesList.value.length + 1;
    const newDay = itinerariesList.value.length + 1;
    itinerariesList.value.push({key: newKey, index: itinerariesList.value.length, day: newDay, accommodation: '', meals: []});
};

const removeItinerary = (key) => {
    if (itinerariesList.value.length > 1) {
        itinerariesList.value = itinerariesList.value.filter((itinerary) => itinerary.key !== key);
    }
};

const fetchMeals = () => {
    axios
        .get('/api/v1/trip/get-meal-list')
        .then((response: AxiosResponse) => {
            mealList.value = response.data.data.meals
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            toast.error("Unable to fetch meals")
        });
}

const resetValidationErrors = () => {
    for (const key in validationErrors.value) {
        validationErrors.value[key] = [];
    }
};

const handleValidationErrors = (errorResponse) => {
    if (errorResponse && errorResponse.response && errorResponse.response.status === 422) {
        const errors = errorResponse.response.data.errors;

        for (const key in errors) {
            if (validationErrors.value.hasOwnProperty(key)) {
                validationErrors.value[key] = errors[key];
            }
        }
    }
};

const selectAllMeals = (itinerary) => {
    itinerary.meals = mealList.value.map(meal => meal.id);
};

const toggleMealSelection = (itinerary, mealId) => {
    const index = itinerary.meals.findIndex(id => id === mealId);

    if (index !== -1) {
        itinerary.meals.splice(index, 1);
    } else {
        itinerary.meals.push(mealId);
    }
};

const saveItineraries = () => {
    resetValidationErrors();
    axios
        .post('/api/v1/trip/itineraries', itinerariesList.value)
        .then((response: AxiosResponse) => {
            console.log(response.data.data);
        })
        .catch((error: AxiosError) => {
            // @ts-expect-error
            handleValidationErrors(error)
        });
}

</script>
<template>
    <div class="">
        <form @submit.prevent="saveItineraries">
            <div class="bg-white rounded-tl-2xl mt-2 rounded-bl-2xl p-8">

                <div class=" ">
                    <h2 class="text-xl text-base-90   mb-4">Itinerary
                    </h2>
                    <div class="border-b border-base-20 mb-4"></div>
                </div>
                <div class="flex items-start" v-for="(itinerary, index) in itinerariesList" :key="itinerary.key">

                    <div class="flex flex-col  tablet-md:flex-row gap-4 max-w-[181px]  ">

                        <div class=" inline-flex items-center gap-1.5 ">
                            <label for="email_address" class="text-sm font-semibold text-base-500">Day</label>
                            <span class="inline-block text-base-50">
                            <HelpToolSvg/>
                        </span>
                        </div>
                        <div class="flex items-center gap-1.5">

                            <div class="border-b border-base-20 pb-4"></div>
                            <Input type="text" class="max-w-[100px] " value="1" v-model="formData.day"/>
                            <div v-if="validationErrors.day.length > 0">{{ validationErrors.day[0] }}</div>

                            <button type="button" @click="removeItinerary(itinerary.key)" class="text-base-50" v-if="index !== 0">Delete</button>

                        </div>
                    </div>
                    <div class="flex-1 tablet-md:border-l border-base-20 pl-4 ml-4">
                        <input class="text-base text-base-40 font-medium  p-2" contenteditable="" placeholder="Untitled" v-model="formData.title">
                        <div v-if="validationErrors.title.length > 0">{{ validationErrors.title[0] }}</div>

                        <div class="  mb-6 border-t border-base-20 mt-4 "></div>
                        <!-- field -->
                        <Input type="text" class="w-full min-h-[253px]" v-model="formData.description"/>
                        <div v-if="validationErrors.description.length > 0">{{ validationErrors.description[0] }}</div>

                        <div class="  my-6 border-t border-base-20  "></div>
                        <div class="space-y-6">
                            <!-- field -->
                            <div class="flex flex-col  tablet-md:flex-row gap-4">
                                <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                                    <label for="email_address" class="text-sm font-semibold text-base-500"> Accommodation</label>
                                    <span class="inline-block text-base-50">
                                    <HelpToolSvg/>
                                </span>
                                </div>
                                <div class="flex items-center gap-1.5 flex-1">
                                    <Input type="text" placeholder="Write you text..." class="w-full" v-model="formData.accommodation"/>
                                    <div v-if="validationErrors.accommodation.length > 0">{{ validationErrors.accommodation[0] }}</div>

                                </div>
                            </div>
                            <!-- field -->
                            <div class="flex flex-col  tablet-md:flex-row gap-4">
                                <div class="basis-[165px] inline-flex items-center gap-1.5 ">
                                    <label for="email_address" class="text-sm font-semibold text-base-500"> Meals</label>
                                    <span class="inline-block text-base-50">
                                    <HelpToolSvg/>
                                </span>
                                </div>
                                <div class="flex items-center gap-1.5 flex-1">
                                    <fieldset>
                                        <div class="space-y-5">
                                            <div class="flex gap-8 items-center">
                                                <CheckBox v-for="meal in mealList"
                                                          v-model="formData.meals"
                                                          :key="meal.id"
                                                          :label="meal.name"
                                                          :value="itinerary.meals.indexOf(meal.id) !== -1"
                                                          @input="() => toggleMealSelection(itinerary, meal.id)"/>

                                                <!--   TODO: make select all work   -->
                                                <!--   <Button classes="px-6" @click="() => selectAllMeals(itinerary)">select all</Button>-->
                                            </div>
                                            <div v-if="validationErrors.meals.length > 0">{{ validationErrors.meals[0] }}</div>
                                        </div>
                                    </fieldset>
                                </div>
                            </div>
                            <!--                        <div class="">
                                                        <div class="flex flex-col  tablet-md:flex-row gap-4">
                                                            <div class="basis-[165px] inline-flex items-center gap-1.5 ">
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

                <div class="border-b border-base-20 my-6"></div>
                <ButtonOutline classes="py-[11px] gap-2 inline-flex  px-6 mt-8 text-sm" @click="addItinerary">
                <span class="inline-flex">
                    <AddSvg/>
                </span>
                    Add Itinerary
                </ButtonOutline>

            </div>
            <Button classes="py-[11px] px-6 mt-8" type="submit">
                Save & Continue
            </Button>
        </form>
    </div>
</template>
