<script setup lang="ts">
import { onMounted, ref, watch } from "vue";
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
import ButtonOutline from "@/components/ButtonOutline.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import SelectFile from "@/pages/Gallery/SelectFile.vue";
import { Profile, UpdateProfileValidation } from "@/services/account/types.ts";
import { Image } from "@/services/gallery/types.ts";
import { useAccountStore } from "@/store/account.store.ts";
import { useAuthStore } from "@/store/useAuthStore";
import { createToaster } from "@/toast";
import { useDebounceFn } from "@vueuse/core";
import CheckedSvg from "@/svgs/CheckedSvg.vue";
import CrossSvg from "@/svgs/CrossSvg.vue";
import ValidationError from "@/components/ValidationError.vue";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import vSelect from "vue-select";
import { useRouter } from "vue-router";
import "vue-select/dist/vue-select.css";
import ToolTip from "@/components/ToolTip.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import Pagination from "@/components/Pagination.vue";

const authStore = useAuthStore();
const store = useAccountStore();
const toast = createToaster();
const router = useRouter();

const profile = ref<Profile>(<Profile>{});
const validationErrors = ref<UpdateProfileValidation>(
    <UpdateProfileValidation>{},
);
const usernameLoading = ref(false);
const usernameResponseMessage = ref(null);
const usernameAvailable = ref(false);
const profileSubmitting = ref(false);
const deleteSubmitting = ref(false);
const showDeleteModal = ref(false);
const securityKey = ref("");

const checkUsernameDf = useDebounceFn(() => {
    checkUsername();
}, 500);

async function checkUsername() {
    if (!profile.value.username) {
        usernameResponseMessage.value = null;
        usernameAvailable.value = false;
        return;
    }
    usernameLoading.value = true;
    usernameResponseMessage.value = null;
    try {
        const formData = {
            username: profile.value.username,
        };
        const response = await store.dispatchCheckUsername(formData);
        if (response.data.status === "success") {
            usernameResponseMessage.value = response.data.message;
            usernameAvailable.value = true;
        } else {
            usernameResponseMessage.value = response.data.message;
            usernameAvailable.value = false;
        }
    } catch (error) {
        toast.error("something went wrong.");
    } finally {
        usernameLoading.value = false;
    }
}

async function fileSelection(file: Image) {
    profile.value.avatar = file.path;
}

async function updateProfile() {
    profileSubmitting.value = true;
    try {
        const formData = { ...profile.value };
        const response = await store.dispatchUpdateProfile(formData);
        validationErrors.value = {};
        usernameLoading.value = false;
        usernameResponseMessage.value = null;
        usernameAvailable.value = false;
        await authStore.fetchUser();
        profile.value.email = authStore.user.email;
        profile.value.new_user_email = authStore.user.new_user_email;
        profile.value.new_user_email_verified =
            authStore.user.new_user_email_verified;
        toast.success(response.data.message);
    } catch (error) {
        validationErrors.value = error.response.data.errors;
        toast.error(error.response.data.message);
    } finally {
        profileSubmitting.value = false;
    }
}

const toggleDeleteModal = (): void => {
    showDeleteModal.value = !showDeleteModal.value;
};
const confirmDelete = async () => {
    deleteSubmitting.value = true;
    try {
        const formData = {
            security_key: securityKey.value,
        };
        const response = await store.dispatchDeleteAgencyProfile(formData);
        if (response) {
            toast.success(response.data.message);
            window.location.reload();
        }
    } catch (error) {
        toast.error(error.response.data.message);
    } finally {
        deleteSubmitting.value = false;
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

onMounted(() => {
    profile.value = authStore.user;
});

watch(
    () => store.timezones,
    (newVal, oldVal) => {
        if (newVal.length > 0) {
            if (!profile.value.timezone_id) {
                const timeZone = userTimezoneFormatted();
                const matchedTimezone = newVal.find((el) =>
                    el.text.includes(timeZone),
                );
                if (matchedTimezone) {
                    profile.value.timezone_id = matchedTimezone.id;
                } else {
                    profile.value.timezone_id = 38;
                }
            }
        }
    },
    { immediate: true },
);
const selectedCode = ref(null);
const companyProfile = ref<Agency>(<Agency>{});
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
        companyProfile.value.phone_code = "+" + input;
    }
}
</script>

<template>
    <div class=" ">
        
        <h2 class="text-3xl text-base-90">Translation</h2>
        <p class="text-base-70 text-sm mt-2">
            You can translate the text into your local language here.
        </p>
        <div
            class="border-t border-base-30 my-6 mx-[calc(50%_-_50vw)] w-screen"
        ></div>
        <form class="space-y-6" >
            <div class="flex items-center flex-col md:flex-row gap-4">
                <div class="basis-[248px]">
                    <label
                        for="trip"
                        class="text-sm font-semibold text-base-100"
                        >Site Language
                   
                    </label>
                </div>
                <div class="flex-1 5">
                    <v-select
                                class="w-full max-w-[391px] text-sm "
                                :options="store.countries"
                                clearable
                                label="name"
                                placeholder="Select country"
                                v-model="companyProfile.country_id"
                                :reduce="(country) => country.id"
                            >
                                <template v-slot:option="option">
                                    <span class="mr-2">{{
                                        option.flag_emoji
                                    }}</span
                                    ><span>{{ option.name }}</span>
                                </template>
                                <template v-slot:selected-option="option">
                                    <span class="mr-1 mb-1">{{
                                        option.flag_emoji
                                    }}</span
                                    ><span>{{ option.name }}</span>
                                </template>
                            </v-select>
        
                    <ValidationError
                        v-if="validationErrors.timezone"
                        :errors="validationErrors.timezone"
                    />
                </div>
            </div>
            <!-- form field -->
            <div class="flex items-center flex-col md:flex-row gap-4">
                <div class="basis-[248px]">
                    <label
                        for="trip"
                        class="text-sm font-semibold text-base-100"
                        >Additional Language
                   
                    </label>
                </div>
                <div class="flex-1 5">
                    <v-select
                                class="w-full max-w-[391px] text-sm "
                                :options="store.countries"
                                clearable
                                label="name"
                                placeholder="Select country"
                                v-model="companyProfile.country_id"
                                :reduce="(country) => country.id"
                            >
                                <template v-slot:option="option">
                                    <span class="mr-2">{{
                                        option.flag_emoji
                                    }}</span
                                    ><span>{{ option.name }}</span>
                                </template>
                                <template v-slot:selected-option="option">
                                    <span class="mr-1 mb-1">{{
                                        option.flag_emoji
                                    }}</span
                                    ><span>{{ option.name }}</span>
                                </template>
                            </v-select>
        
                    <ValidationError
                        v-if="validationErrors.timezone"
                        :errors="validationErrors.timezone"
                    />
                </div>
            </div>
            <div class="border-t border-base-30"></div>
            <!-- form field -->
            <div class="flex flex-col md:items-center md:flex-row gap-4">
                <div class="basis-[248px]">
                    <label
                        for="trip"
                        class="text-sm font-semibold text-base-100"
                        >Username</label
                    >
                </div>
                <div class="flex-1">
                    <Input
                        v-model="profile.username"
                        type="text"
                        class=""
                        placeholder="Enter username"
                        @input="checkUsernameDf"
                    />
                    <ValidationError
                        v-if="validationErrors.username"
                        :errors="validationErrors.username"
                    />
                    <small v-if="usernameLoading" class="flex mt-1"
                        ><spinner-svg1
                            class="mr-1 mt-0.5"
                            v-if="!profileSubmitting"
                        />Checking...</small
                    >
                    <small
                        v-if="usernameResponseMessage && usernameAvailable"
                        class="flex text-green-700 mt-1"
                        ><span><checked-svg class="mr-1 mt-0.5 h-5" /></span
                        >{{ usernameResponseMessage }}</small
                    >
                    <small
                        v-if="usernameResponseMessage && !usernameAvailable"
                        class="flex text-red-500 mt-1"
                        ><span><cross-svg class="mr-1 mt-0.5 h-5" /></span
                        >{{ usernameResponseMessage }}</small
                    >
                </div>
            </div>
          
            <div class="border border-[#EAECF0] rounded-lg">
                <div class="px-6 py-2 bg-base-10 rounded-t-lg border-b border-[#EAECF0]">
                    <span class="text-sm font-medium text-base-70">Text</span>
                </div>
                <div class="[&>*:not(:last-child)]:border-b [&>*:not(:last-child)]:border-[#EAECF0]  ">
                    <div class="flex items-center py-3 px-4 " v-for="items in 5">
                        <label class="text-sm font-semibold text-base-100 basis-[536px]">Add Tour</label>
                        <Input
                            type="text"
                            placeholder="Your text here..." />
                    </div>

                </div>
            </div>
        </form>
        <Pagination  :meta="''"  :class="'pb-0 !px-0'"
        :links="''"/>
  
    </div>
</template>

<style scoped></style>
