<script setup lang="ts">
import { onMounted, ref } from "vue";
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
import vSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import { useAccountStore } from "@/store/account.store";
import {
    Agency,
    UpdateAgencyValidation,
    UpdateProfileValidation,
} from "@/services/account/types.ts";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import { createToaster } from "@/toast";
import ValidationError from "@/components/ValidationError.vue";
import ChevronDownSvg from "@/svgs/ChevronDownSvg.vue";
const toast = createToaster();
const store = useAccountStore();
const selectedCode = ref(null);
const submitting = ref(false);
const companyProfile = ref<Agency>(<Agency>{});
const validationErrors = ref<UpdateAgencyValidation>(
    <UpdateAgencyValidation>{},
);
const phoneCode = ref("");
const isDropdownOpen = ref(false);

async function getCountryCode(e = null, value = null) {
    let input;
    if (value) {
        input = value;
    } else if (e) {
        input = e.target.value;
    } else {
        return;
    }
    if (input.charAt(0) === "+") {
        input = input.substring(1);
    }

    selectedCode.value = store.countries.filter((i) => input === i.phone_code);

    if (selectedCode.value.length) {
        if (e !== null) {
            companyProfile.value.phone_code_id = selectedCode.value[0].id;
        }
        phoneCode.value = "+" + input;
    } else {
        companyProfile.value.phone_code_id = null;
    }
}

async function saveAgencyProfile() {
    try {
        submitting.value = true;
        const response = await store.dispatchUpdateAgencyProfile(
            companyProfile.value,
        );
        validationErrors.value = <UpdateAgencyValidation>{};
        toast.success(response.data.message);
    } catch (error) {
        validationErrors.value = error.response.data.errors;
        toast.error(error.response.data.message);
    } finally {
        submitting.value = false;
    }
}

function toggleDropdown() {
    isDropdownOpen.value = !isDropdownOpen.value;
}

function selectOption(item) {
    companyProfile.value.phone_code_id = item.id;
    isDropdownOpen.value = false;
}

function getSelectedOption() {
    if (selectedCode.value && selectedCode.value.length) {
        const selected = selectedCode.value.find(item => item.id === companyProfile.value.phone_code_id);
        return selected ? selected.iso2 : selectedCode.value[0].iso2;
    }
    return '';
}

onMounted(async () => {
    await store.dispatchGetCountries();
    await store.dispatchGetAgencyProfile();
    companyProfile.value = store.companyProfile;
    // companyProfile.value.phone_code_id = store.companyProfile.phone_code.id;
    console.log(companyProfile.value);
    await getCountryCode(null, companyProfile.value.phone_code.code);
});

</script>

<template>
    <div class="companyInfo">
        <h2 class="text-3xl text-base-90">Company Profile</h2>

        <p class="text-base-70 text-sm mt-2">
            Settings and options for your company.
        </p>
        <div
            class="border-t border-base-30 my-6 mx-[calc(50%_-_50vw)] w-screen"
        ></div>
        <form class="space-y-6" @submit.prevent="saveAgencyProfile">
            <div class="flex flex-col md:items-center md:flex-row gap-4">
                <div class="md:basis-[248px]">
                    <label
                        for="trip"
                        class="text-sm font-semibold text-base-100"
                        >Business Name</label
                    >
                </div>
                <div class="md:flex-1">
                    <Input
                        v-model="companyProfile.title"
                        type="text"
                        class=""
                        placeholder="Enter company name"
                    />
                    <ValidationError
                        v-if="validationErrors.title"
                        :errors="validationErrors.title"
                    />
                </div>
            </div>

            <div class="flex md:items-center flex-col md:flex-row gap-4">
                <div class="md:basis-[248px]">
                    <label
                        for="trip"
                        class="text-sm font-semibold text-base-100"
                        >Phone Number</label
                    >
                </div>
                <div class="flex-1 5">
                    <div class="md:max-w-[48%] w-full">
                        <div class="relative mt-1.5">
                            <div class="absolute">
                                <Input
                                    v-model="phoneCode"
                                    type="text"
                                    name="hs-leading-icon"
                                    class="max-w-[100px] w-full !rounded-r-[0] rounded text-sm"
                                    :class="
                                        selectedCode?.length > 1
                                            ? '!pl-14 !pr-2'
                                            : '!pl-9 !pr-4'
                                    "
                                    placeholder="Code"
                                    @keyup="getCountryCode"
                                    @keydown="getCountryCode"
                                    @keypress="getCountryCode"
                                />
                                <div
                                    class="absolute inset-y-0 start-0 flex items-center z-20 ps-3"
                                    :class="
                                        selectedCode && selectedCode.length > 1
                                            ? 'ps-1'
                                            : 'pointer-events-none'
                                    "
                                >
                                    <div
                                        class=""
                                        v-if="
                                            selectedCode && selectedCode.length
                                        "
                                    >
                                        <div
                                            v-if="selectedCode.length === 1"
                                            v-for="(
                                                item, index
                                            ) in selectedCode"
                                            :key="index"
                                            @click="companyProfile.phone_code_id = item.id"
                                            class="cursor-pointer hover:bg-gray-100 p-1 flex items-center"
                                            :class="{ 'font-bold': index === 0 }"
                                        >
                                            <div :class="`mr-2 fflag fflag-${item.iso2} ff-round ff-md`" :title="`${item.name} (${item.iso2})`" :style="{ backgroundImage: `url('/images/flagSprite42.png')` }"></div>
                                        </div>
                                        <div
                                            v-if="selectedCode.length > 1"
                                            class="relative"
                                        >
                                            <button
                                                type="button"
                                                @click="toggleDropdown"
                                                class="bg-transparent focus:outline-none text-sm flex items-center justify-between cursor-pointer"
                                            >
                                                <span v-if="getSelectedOption() === 'UM'" class="mr-2 text-xs font-medium">{{getSelectedOption()}}</span>
                                                <span v-else :class="`mr-2 fflag fflag-${getSelectedOption()} ff-round ff-md`" :title="`${getSelectedOption()} (${getSelectedOption()})`" :style="{ backgroundImage: `url('/images/flagSprite42.png')` }"></span>
                                                <span
                                                    class="text-base-50 -rotate-180 group-hover:text-primary-100 transition-transform duration-300"
                                                    :class="{ '!rotate-0': isDropdownOpen }"
                                                >
                                                    <ChevronDownSvg />
                                                </span>
                                            </button>
                                            <div
                                                v-if="isDropdownOpen"
                                                class="absolute top-full left-0 mt-1 bg-white border border-gray-200 rounded-md shadow-lg z-50 min-w-[80px]"
                                            >
                                                <div
                                                    v-for="(item, index) in selectedCode"
                                                    :key="index"
                                                    @click="selectOption(item)"
                                                    class="px-3 py-2 text-sm cursor-pointer hover:bg-gray-100 first:rounded-t-md last:rounded-b-md"
                                                    :class="{ 'bg-gray-50 font-medium': item.id === companyProfile.phone_code_id }"
                                                >
                                                    <span v-if="item.iso2 === 'UM'" class="mr-2 text-xs font-medium">{{item.iso2}}</span>
                                                    <span v-else :class="`mr-2 fflag fflag-${item.iso2} ff-round ff-md`" :title="`${item.name} (${item.iso2})`" :style="{ backgroundImage: `url('/images/flagSprite42.png')` }"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <Input
                                v-model="companyProfile.phone_number"
                                type="number"
                                class="pl-[115px] phone-number"
                                placeholder="Enter phone number"
                            />
                        </div>
                    </div>
                    <ValidationError
                        v-if="validationErrors.phone_number"
                        :errors="validationErrors.phone_number"
                    />
                </div>
            </div>
            <!-- form field -->
            <div class="flex flex-col md:flex-row gap-4">
                <div class="md:basis-[248px]">
                    <label
                        for="trip"
                        class="text-sm font-semibold text-base-100"
                        >Address</label
                    >
                </div>
                <div class="flex-1 space-y-4">
                    <div class="flex flex-col md:flex-row gap-6">
                        <div class="flex-1">
                            <label
                                for="trip"
                                class="text-sm font-medium text-base-90"
                                >Address 1</label
                            >
                            <Input
                                v-model="companyProfile.address1"
                                type="text"
                                class="mt-1.5"
                                placeholder="Enter address"
                            />
                            <ValidationError
                                v-if="validationErrors.address1"
                                :errors="validationErrors.address1"
                            />
                        </div>
                        <div class="flex-1">
                            <label
                                for="trip"
                                class="text-sm font-medium text-base-90"
                                >Address 2</label
                            >
                            <Input
                                v-model="companyProfile.address2"
                                type="text"
                                class="mt-1.5"
                                placeholder="Enter address"
                            />
                            <ValidationError
                                v-if="validationErrors.address2"
                                :errors="validationErrors.address2"
                            />
                        </div>
                    </div>
                    <div class="flex flex-col md:flex-row gap-6">
                        <div class="flex-1">
                            <label
                                for="trip"
                                class="text-sm font-medium text-base-90"
                                >City</label
                            >
                            <Input
                                v-model="companyProfile.city"
                                type="text"
                                class="mt-1.5"
                                placeholder="Enter city name"
                            />
                            <ValidationError
                                v-if="validationErrors.city"
                                :errors="validationErrors.city"
                            />
                        </div>
                        <div class="flex-1">
                            <label
                                for="trip"
                                class="text-sm font-medium text-base-90"
                                >State</label
                            >
                            <Input
                                v-model="companyProfile.state"
                                type="text"
                                class="mt-1.5"
                                placeholder="Enter state"
                            />
                            <ValidationError
                                v-if="validationErrors.state"
                                :errors="validationErrors.state"
                            />
                        </div>
                    </div>
                    <div class="flex flex-col md:flex-row gap-6">
                        <div class="flex-1">
                            <label
                                for="trip"
                                class="text-sm font-medium text-base-90"
                                >Country</label
                            >
                            <v-select
                                class="w-full text-sm mt-1"
                                :options="store.countries"
                                clearable
                                label="name"
                                placeholder="Select country"
                                v-model="companyProfile.country_id"
                                :reduce="(country) => country.id"
                            >
                                <template v-slot:option="option">
                                    <div :class="`mr-2 fflag fflag-${option.iso2} ff-round ff-md`" :title="`${option.name} (${option.iso2})`" :style="{ backgroundImage: `url('/images/flagSprite42.png')` }"></div>
                                    <span>{{ option.name }}</span>
                                </template>
                                <template v-slot:selected-option="option">
                                    <div :class="`mr-1 fflag fflag-${option.iso2} ff-round ff-md`" :title="`${option.name} (${option.iso2})`" :style="{ backgroundImage: `url('/images/flagSprite42.png')` }"></div>
                                    <span>{{ option.name }}</span>
                                </template>
                            </v-select>
                            <ValidationError
                                v-if="validationErrors.country_id"
                                :errors="validationErrors.country_id"
                            />
                        </div>
                        <div class="flex-1 gap-6">
                            <label
                                for="trip"
                                class="text-sm font-medium text-base-90"
                                >Zip Code</label
                            >
                            <Input
                                v-model="companyProfile.zipcode"
                                type="text"
                                class="mt-1.5"
                                placeholder="Enter zipcode"
                            />
                            <ValidationError
                                v-if="validationErrors.zipcode"
                                :errors="validationErrors.zipcode"
                            />
                        </div>
                    </div>
                </div>
            </div>
            <!-- form field -->
            <div class="border-t border-base-30 pb-2"></div>

            <Button type="submit" class="px-6 py-1.5 flex"
                ><spinner-svg1 class="mr-1 mt-0.5" v-if="submitting" /> Update
            </Button>
        </form>
    </div>
</template>

<style>
#app:has(.companyInfo) {
    height: 100%;
}
.phone-number::-webkit-outer-spin-button,
.phone-number::-webkit-inner-spin-button {
    -webkit-appearance: none;
    margin: 0;
}

.phone-number[type="number"] {
    -moz-appearance: textfield;
}
</style>
