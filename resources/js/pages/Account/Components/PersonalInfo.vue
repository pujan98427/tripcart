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

const authStore = useAuthStore();
const store = useAccountStore();
const toast = createToaster();
const router = useRouter();
const profilePictureLoaded = ref(false);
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
</script>

<template>
    <div class=" ">
        <!--Delete Modal-->
        <div
            class="fixed z-[9999] top-0 left-0 bottom-0 right-0"
            v-if="showDeleteModal"
        >
            <div
                class="overlay absolute z-0 top-0 left-0 right-0 bottom-0 bg-base-90 opacity-50"
                @click.prevent="toggleDeleteModal"
            ></div>
            <div class="flex justify-center items-center h-full w-full p-4">
                <div class="z-1 w-full max-w-[631px]">
                    <!-- 504 -->
                    <div class="bg-white relative rounded-2xl p-6">
                        <div class="flex items-center justify-between pb-4">
                            <h2 class="text-xl text-base-100">
                                Are you sure you want to delete?
                            </h2>
                            <button
                                class="text-alert-red hover:opacity-70"
                                @click.prevent="toggleDeleteModal"
                            >
                                <CrossSvg />
                            </button>
                        </div>
                        <div
                            class="text-[#C53C32] mt-6 border-y font-medium border-[#F17168] py-3.5 px-6 -ml-6 w-[calc(100%_+_48px)] bg-[#FEE8E7]"
                        >
                            This action
                            <span class="font-medium">CANNOT</span> be undone!
                        </div>
                        <p class="mt-6">
                            It will permanently delete your website. Please type
                            <strong class="font-medium uppercase">{{
                                store.companyProfile.title
                            }}</strong>
                            in the box to confirm.
                        </p>
                        <Input
                            type="text"
                            class="mt-6 min-h-[56px]"
                            :placeholder="
                                store.companyProfile.title ?? 'Type here...'
                            "
                            v-model="securityKey"
                        />

                        <div
                            class="flex items-center justify-end mt-6 space-x-4"
                        >
                            <Button
                                class="w-full flex justify-center"
                                :danger="true"
                                @click="confirmDelete"
                            >
                                <spinner-svg1
                                    class="mr-1 mt-0.5"
                                    v-if="deleteSubmitting"
                                />
                                <span>I Understand, Delete My Account</span>
                            </Button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <select-file
            ref="selectAvatar"
            title="Select Avatar"
            @file-selected="fileSelection"
        />
        <h2 class="text-3xl text-base-90">Profile</h2>
        <p class="text-base-70 text-sm mt-2">
            Manage settings for your personal profile.
        </p>
        <div
            class="border-t border-base-30 my-6 mx-[calc(50%_-_50vw)] w-screen"
        ></div>
        <form class="space-y-6" @submit.prevent="updateProfile">
            <div class="flex flex-col md:flex-row gap-4">
                <div class="basis-[248px]">
                    <label
                        for="trip"
                        class="text-sm font-semibold text-base-100"
                        >Profile Picture
                        <span
                            class="align-middle inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                        >
                            <HelpToolSvg />
                            <ToolTip
                                class="max-w-[200px!important] !z-[99999]"
                                :centerMode="true"
                                >Recommended image size 200px x 200px</ToolTip
                            >
                        </span>
                    </label>
                </div>
                <div class="flex-1">
                    <div class="flex items-center gap-4">
                        <img
                            v-if="profile.avatar && profilePictureLoaded"
                            @load="profilePictureLoaded = true"
                            class="w-20 h-20 rounded-lg object-cover"
                            :src="profile.avatar"
                            alt="Rounded avatar"
                        />                        
                        <img
                            v-else
                            class="w-20 h-20 rounded-lg"
                            :src="`https://ui-avatars.com/api/?name=${profile.first_name}+${profile.last_name}&size=40&rounded=true&background=EAECF0&color=556575`"
                            alt="Rounded avatar"
                        />
                        <ButtonOutline
                            class="px-6 py-3 text-sm"
                            @click.prevent="$refs.selectAvatar.openDialog()"
                            >Upload Avatar</ButtonOutline
                        >
                    </div>
                </div>
            </div>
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
            <!-- form field -->
            <div class="flex flex-col md:items-center md:flex-row gap-4">
                <div class="basis-[248px]">
                    <label
                        for="trip"
                        class="text-sm font-semibold text-base-100"
                        >First Name</label
                    >
                </div>
                <div class="flex-1">
                    <Input
                        v-model="profile.first_name"
                        type="text"
                        placeholder="Enter first name"
                    />
                    <ValidationError
                        v-if="validationErrors.first_name"
                        :errors="validationErrors.first_name"
                    />
                </div>
            </div>
            <div class="flex flex-col md:items-center md:flex-row gap-4">
                <div class="basis-[248px]">
                    <label
                        for="trip"
                        class="text-sm font-semibold text-base-100"
                        >Last Name</label
                    >
                </div>
                <div class="flex-1">
                    <Input
                        v-model="profile.last_name"
                        type="text"
                        placeholder="Enter last name"
                    />
                    <ValidationError
                        v-if="validationErrors.last_name"
                        :errors="validationErrors.last_name"
                    />
                </div>
            </div>
            <!-- form field -->
            <div class="flex flex-col md:items-center md:flex-row gap-4">
                <div class="basis-[248px]">
                    <label
                        for="trip"
                        class="text-sm font-semibold text-base-100"
                        >Email</label
                    >
                </div>
                <div class="flex-1">
                    <Input
                        v-model="profile.email"
                        type="email"
                        placeholder="Enter email address"
                    />
                    <div
                        class="bg-[#FFF5EB] border border-[#E3B98E] px-6 py-4 mt-2 rounded-lg"
                        v-if="
                            profile.new_user_email &&
                            !profile.new_user_email_verified
                        "
                    >
                        <div class="space-y-1">
                            <p class="text-sm pl-9 relative text-base-100">
                                <span
                                    class="inline-block mr-4 align-text-bottom absolute left-0 top-0"
                                >
                                    <svg
                                        width="22"
                                        height="19"
                                        viewBox="0 0 22 19"
                                        fill="none"
                                        xmlns="http://www.w3.org/2000/svg"
                                    >
                                        <path
                                            d="M0 19L11 0L22 19H0ZM11 16C11.2833 16 11.5208 15.9042 11.7125 15.7125C11.9042 15.5208 12 15.2833 12 15C12 14.7167 11.9042 14.4792 11.7125 14.2875C11.5208 14.0958 11.2833 14 11 14C10.7167 14 10.4792 14.0958 10.2875 14.2875C10.0958 14.4792 10 14.7167 10 15C10 15.2833 10.0958 15.5208 10.2875 15.7125C10.4792 15.9042 10.7167 16 11 16ZM10 13H12V8H10V13Z"
                                            fill="#F2983E"
                                        />
                                    </svg>
                                </span>
                                A verification email has been sent to
                                <span class="text-primary-100 font-semibold">
                                    {{ profile.new_user_email }}
                                </span>
                                Please check your inbox and click the
                                verification link to verify your new email
                                address.
                            </p>
                        </div>
                    </div>
                    <ValidationError
                        v-if="validationErrors.email"
                        :errors="validationErrors.email"
                    />
                </div>
            </div>
            <!-- form field -->
            <div class="flex flex-col md:flex-row gap-4">
                <div class="basis-[248px]">
                    <label
                        for="trip"
                        class="text-sm font-semibold text-base-100"
                        >Bio</label
                    >
                </div>
                <div class="flex-1 5">
                    <textarea
                        v-model="profile.bio"
                        v-autoResize
                        rows="2"
                        class="mt-1.5 w-full border border-base-30 min-h-[180px] text-sm rounded-lg shadow-1 py-2.5 px-4"
                        placeholder="Enter your bio here..."
                    ></textarea>
                    <ValidationError
                        v-if="validationErrors.bio"
                        :errors="validationErrors.bio"
                    />
                </div>
            </div>
            <!-- form field -->
            <div class="flex md:items-center flex-col md:flex-row gap-4">
                <div class="basis-[248px]">
                    <label
                        for="trip"
                        class="text-sm font-semibold text-base-100"
                        >Timezone</label
                    >
                </div>
                <div class="flex-1 5">
                    <v-select
                        class="w-full text-sm mt-1"
                        :options="store.timezones"
                        clearable
                        label="text"
                        placeholder="Select timezone"
                        v-model="profile.timezone_id"
                        :reduce="(timezone) => timezone.id"
                    >
                        <template v-slot:option="option">
                            <span>{{ option.text }}</span>
                        </template>
                    </v-select>
                    <ValidationError
                        v-if="validationErrors.timezone"
                        :errors="validationErrors.timezone"
                    />
                </div>
            </div>
            <!-- form field -->
            <div class="flex flex-col md:flex-row gap-4">
                <div class="basis-[248px]">
                    <label
                        for="trip"
                        class="text-sm font-semibold text-base-100"
                        >Social Media Profiles</label
                    >
                </div>
                <div class="flex-1 space-y-4">
                    <div class=" ">
                        <label
                            for="trip"
                            class="text-sm font-medium text-base-90"
                            >Facebook</label
                        >
                        <Input
                            v-model="profile.facebook_link"
                            type="url"
                            class="mt-1.5"
                            placeholder="Paste link here..."
                        />
                        <ValidationError
                            v-if="validationErrors.facebook_link"
                            :errors="validationErrors.facebook_link"
                        />
                    </div>
                    <div class="">
                        <label
                            for="trip"
                            class="text-sm font-medium text-base-90"
                            >LinkedIn</label
                        >
                        <Input
                            v-model="profile.linkedin_link"
                            type="url"
                            class="mt-1.5"
                            placeholder="Paste link here..."
                        />
                        <ValidationError
                            v-if="validationErrors.linkedin_link"
                            :errors="validationErrors.linkedin_link"
                        />
                    </div>
                    <div class=" ">
                        <label
                            for="trip"
                            class="text-sm font-medium text-base-90"
                            >Instagram</label
                        >
                        <Input
                            v-model="profile.instagram_link"
                            type="url"
                            class="mt-1.5"
                            placeholder="Paste link here..."
                        />
                        <ValidationError
                            v-if="validationErrors.instagram_link"
                            :errors="validationErrors.instagram_link"
                        />
                    </div>
                    <div class=" ">
                        <label
                            for="trip"
                            class="text-sm font-medium text-base-90"
                            >Twitter(X)</label
                        >
                        <Input
                            v-model="profile.twitter_link"
                            type="url"
                            class="mt-1.5"
                            placeholder="Paste link here..."
                        />
                        <ValidationError
                            v-if="validationErrors.twitter_link"
                            :errors="validationErrors.twitter_link"
                        />
                    </div>
                    <div class=" ">
                        <label
                            for="trip"
                            class="text-sm font-medium text-base-90"
                            >Youtube</label
                        >
                        <Input
                            v-model="profile.youtube_link"
                            type="url"
                            class="mt-1.5"
                            placeholder="Paste link here..."
                        />
                        <ValidationError
                            v-if="validationErrors.youtube_link"
                            :errors="validationErrors.youtube_link"
                        />
                    </div>
                </div>
            </div>
            <!-- form field -->
            <div class="border-t border-base-30 pb-2"></div>

            <Button type="submit" class="px-6 py-1.5 flex"
                ><spinner-svg1 class="mr-1 mt-0.5" v-if="profileSubmitting" />
                Update
            </Button>
        </form>
        <div
            v-if="can('travel_admin')"
            class="bg-[#FCF1F0] rounded-lg p-8 flex justify-between items-center mt-8"
        >
            <div class="">
                <h3 class="text-alert-red tex-lg">Danger Zone</h3>
                <p class="text-sm text-base-70 mt-2">
                    Be Careful. Account deletion cannot be undone.
                </p>
            </div>
            <ButtonOutline
                @click.prevent="toggleDeleteModal"
                class="px-6 py-3 text-sm bg-white text-base-70 group hover:!text-white hover:!border-alert-red hover:!bg-alert-red"
            >
                <span class="text-alert-red group-hover:text-inherit"
                    ><DeleteSvg
                /></span>
                Delete Account
            </ButtonOutline>
        </div>
    </div>
</template>

<style scoped></style>
