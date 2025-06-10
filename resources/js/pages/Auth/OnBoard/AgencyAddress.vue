<script setup lang="ts">
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
import { useAccountStore } from "@/store/account.store.ts";
import { onMounted, ref } from "vue";
import vSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import { useRouter } from "vue-router";
import { useAuthStore } from "@/store/useAuthStore";
import ValidationError from "@/components/ValidationError.vue";
import ChevronDownSvg from "@/svgs/ChevronDownSvg.vue";

const store = useAccountStore();
const authStore = useAuthStore();
const submitting = ref(false);
const router = useRouter();
const phoneCode = ref("");

interface ErrorInterface {
    country?: Array<string>;
    streetAddress?: Array<string>;
    phone_code?: Array<string>;
    phone_number?: Array<string>;
    state?: Array<string>;
    city?: Array<string>;
    zipCode?: Array<string>;
}
const validationError = ref<ErrorInterface>({});
const selectedPhoneCode = ref(null);
const formData = ref({
    country: null,
    streetAddress: "",
    state: "",
    city: "",
    zipCode: "",
    timezone_id: 38,
    phone_code: "",
    phone_code_id: null,
    phone_number: "",
});

const isDropdownOpen = ref(false);

const saveAgencyAddress = async () => {
    submitting.value = true;
    try {
        const response = await store.dispatchStoreAgencyAddress(formData.value);
        if (response.data.status === "success") {
            await authStore.fetchUser();
            await router.push({ name: "dashboard" });
        }
    } catch (error) {
        validationError.value = error.response.data.errors;
    } finally {
        submitting.value = false;
    }
};

const userTimezoneFormatted = () => {
    // Get the UTC offset in minutes and convert it to hours and minutes
    const offset = new Date().getTimezoneOffset();
    const offsetHours = Math.floor(Math.abs(offset) / 60);
    const offsetMinutes = Math.abs(offset) % 60;
    const sign = offset <= 0 ? "+" : "-";
    // Format the UTC offset as (UTC±hh:mm)
    const utcOffset = `UTC${sign}${String(offsetHours).padStart(2, "0")}:${String(offsetMinutes).padStart(2, "0")}`;
    return utcOffset;
};
const setUserCountry = async (data) => {
    const result = await store.dispatchGetCurrentCountry(data.ip);
    if (result.data.data.country) {
        formData.value.country = result.data.data.country.id;
        getCountryCode(null, result.data.data.country.phone_code);
    }
};

onMounted(async () => {
    await store.dispatchGetCountries();
    await store.dispatchGetTimezones();
    formData.value.country = store.companyProfile.country_id;
    formData.value.streetAddress = store.companyProfile.address1;
    formData.value.state = store.companyProfile.state;
    formData.value.city = store.companyProfile.city;
    formData.value.zipCode = store.companyProfile.zipcode;
    formData.value.phone_number = store.companyProfile.phone_number;
    formData.value.phone_code_id = store.companyProfile.phone_code.id;
    getCountryCode(null, store.companyProfile.phone_code.code);
    /**
     * Set Current country of user
     * Set phone code of user
     */
    if (!formData.value.country) {
        fetch("https://api.ipify.org?format=json")
            .then((response) => response.json())
            .then(async (data) => {
                if (data) {
                    setUserCountry(data);
                }
            })
            .catch((error) => {
                console.warn("Error fetching IP address");
            });
    }

    /**
     * Set current timezone of user
     */
    const timeZone = userTimezoneFormatted();
    const matchedTimezone = await store.timezones.find((el) =>
        el.text.includes(timeZone),
    );

    if (matchedTimezone) {
        formData.value.timezone_id = matchedTimezone.id;
    }
});

const selectedCode = ref(null);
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
        formData.value.phone_code_id = selectedCode.value[0].id;
        phoneCode.value = "+" + input;
    } else {
        formData.value.phone_code_id = null;
    }
}

function toggleDropdown() {
    isDropdownOpen.value = !isDropdownOpen.value;
}

function selectOption(item) {
    formData.value.phone_code_id = item.id;
    isDropdownOpen.value = false;
}

function getSelectedOption() {
    if (selectedCode.value && selectedCode.value.length) {
        const selected = selectedCode.value.find(item => item.id === formData.value.phone_code_id);
        return selected ? selected.iso2 : selectedCode.value[0].iso2;
    }
    return '';
}
</script>

<template>
    <div>
        <h2 class="text-3xl">Business Address</h2>
        <div class="border-t-[3px] mt-4 border-secondary-100 w-16"></div>
        <p class="text-base-90 text-sm mt-6">
            Please provide your business address. Displaying your business
            address is a legal requirement in many countries and helps build
            trust with travelers when booking trips.
        </p>
        <form
            class="mt-8 space-y-6 xl:space-y-8"
            @submit.prevent="saveAgencyAddress"
        >
            <div class="">
                <label class="text-base-100 text-sm font-medium">Country</label>
                <v-select
                    v-model="formData.country"
                    class="w-full text-sm mt-1 onboarding"
                    :options="store.countries"
                    clearable
                    label="name"
                    placeholder="Select country"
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
                <ValidationError :errors="validationError.country ?? []" />
            </div>
            <div class="">
                <label class="text-base-100 text-sm font-medium"
                    >Street Address
                </label>
                <Input
                    v-model="formData.streetAddress"
                    placeholder=""
                    type="text"
                    class="mt-1.5 openInput focus:border-secondary-100"
                />
                <ValidationError
                    :errors="validationError.streetAddress ?? []"
                />
            </div>
            <div class="flex flex-col sm:flex-row gap-6 sm:gap-8">
                <div class="flex-1 sm:max-w-[419px] w-full">
                    <label class="text-base-100 text-sm font-medium"
                        >Phone Number
                    </label>
                    <div class="relative mt-1.5">
                        <div class="absolute">
                            <Input
                                v-model="phoneCode"
                                type="text"
                                name="hs-leading-icon"
                                class="max-w-[90px] w-full text-center !rounded-r-[0] py-3 rounded text-sm openInput focus:border-secondary-100"
                                :class="
                                    selectedCode?.length > 1
                                        ? '!pl-11 !pr-2'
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
                                    v-if="selectedCode && selectedCode.length"
                                >
                                    <div
                                        class="bg-transparent focus:!outline-none text-sm focus:!shadow-none"
                                        :class="
                                            selectedCode.length > 1
                                                ? ''
                                                : 'appearance-none '
                                        "
                                    >
                                        <div
                                            v-if="selectedCode.length === 1"
                                            v-for="(
                                                item, index
                                            ) in selectedCode"
                                            :key="index"
                                            @click="formData.phone_code_id = item.id"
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
                                                    :class="{ 'bg-gray-50 font-medium': item.id === formData.phone_code_id }"
                                                >
                                                    <span v-if="item.iso2 === 'UM'" class="mr-2 text-xs font-medium">{{item.iso2}}</span>
                                                    <span v-else :class="`mr-2 fflag fflag-${item.iso2} ff-round ff-md`" :title="`${item.name} (${item.iso2})`" :style="{ backgroundImage: `url('/images/flagSprite42.png')` }"></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <Input
                            v-model="formData.phone_number"
                            type="number"
                            class="pl-[115px] phone-number openInput focus:border-secondary-100"
                            placeholder="phone number"
                        />
                        <ValidationError
                            :errors="validationError.phone_code_id ?? []"
                        />
                        <ValidationError
                            :errors="validationError.phone_number ?? []"
                        />
                    </div>
                </div>

                <div class="flex-1">
                    <label class="text-base-100 text-sm font-medium"
                        >State/Province
                    </label>
                    <Input
                        v-model="formData.state"
                        type="text"
                        class="mt-1.5 openInput focus:border-secondary-100"
                    />
                    <ValidationError :errors="validationError.state ?? []" />
                </div>
            </div>

            <div class="flex flex-col sm:flex-row gap-6 sm:gap-8">
                <div class="flex-1">
                    <label class="text-base-100 text-sm font-medium"
                        >City
                    </label>
                    <Input
                        v-model="formData.city"
                        type="text"
                        class="mt-1.5 openInput focus:border-secondary-100"
                    />
                    <ValidationError :errors="validationError.city ?? []" />
                </div>
                <div class="flex-1">
                    <label class="text-base-100 text-sm font-medium"
                        >Zip/Postal Code</label
                    >
                    <Input
                        v-model="formData.zipCode"
                        type="text"
                        class="mt-1.5 openInput focus:border-secondary-100"
                    />
                    <ValidationError :errors="validationError.zipCode ?? []" />
                </div>
            </div>

            <!-- <div class="mt-4 w-[calc(50%_-_16px)]">
                <label class="text-base-100 text-sm font-medium"
                    >Zip/Postal Code</label
                >
                <Input
                    v-model="formData.zipCode"
                    type="text"
                    class="mt-1.5 openInput focus:border-secondary-100"
                />
            </div> -->

            <div class="flex items-center justify-between gap-10 text-right">
                <Button
                    button-type="button"
                    :primary-outline="true"
                    classes="py-[11px] px-6 !border-secondary-100 !text-secondary-100  hover:border-secondary-100 hover:!text-white hover:!bg-secondary-100"
                    @click.prevent="router.push({ name: 'website-info' })"
                >
                    Back
                </Button>
                <Button
                    :loading="submitting"
                    button-type="submit"
                    classes="py-[11px] px-6 flex items-center  !border-secondary-100 !bg-secondary-100 hover:!border-secondary-100 hover:!bg-white hover:!text-secondary-100"
                >
                    Complete
                </Button>
            </div>
        </form>
    </div>
</template>
<style>
.onboarding.vs--open .vs__dropdown-toggle {
    outline: 1px solid #0ab451;
    box-shadow: none !important;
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
