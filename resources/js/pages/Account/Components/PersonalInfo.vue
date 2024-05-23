<script setup lang="ts">
import { ref } from "vue";
import Input from "@/components/Input.vue";
import SelectField from "@/components/SelectField.vue";
import Button from "@/components/Button.vue";
import ButtonOutline from "@/components/ButtonOutline.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import SelectFile from "@/pages/Gallery/SelectFile.vue";
import { Profile } from "@/services/account/types.ts";
import { Image } from "@/services/gallery/types.ts";
import { useAccountStore } from "@/store/account.store.ts";

const store = useAccountStore();
const profile = ref<Profile>({
    id: 0,
    timezone: "",
    twitterLink: "",
    username: "",
    avatar: "",
    firstName: "",
    lastName: "",
    email: "",
    bio: "",
    facebookLink: "",
    instagramLink: "",
    youtubeLink: "",
    linkedinLink: ""
});

const timeZone = ref([
    {
        title: "Select TimeZone",
        slug: "",
    },
    {
        title: " Pacific Standard Time (PST) UTC−08:00",
        slug: "UTC−08:00",
    },
    {
        title: " Pacific Standard Time (PST) UTC−08:00",
        slug: "UTC−08:00",
    },
]);

const avatar = ref<Image>(null);

async function fileSelection(file: Image) {
    avatar.value = file;
    const formData = new FormData();
    formData.append('avatar', avatar.value);
    try{
        await store.dispatchUploadAvatar(formData)
        toast.success("Avatar uploaded successfully");
    }catch (error){
        // ValidationErrors.value = error.response.data.errors;
        toast.error("Unable to update image info.");
    }
}

async function updateProfile(){
        const formData = {
            username: profile.value.username,
            first_name: profile.value.firstName,
            last_name: profile.value.lastName,
            email: profile.value.email,
            bio: profile.value.bio,
            timezone: profile.value.timezone,
            facebook: profile.value.facebookLink,
            linkedin: profile.value.linkedinLink,
            twitter: profile.value.twitterLink,
            youtube: profile.value.youtubeLink,
        }
    try{
        await store.dispatchUpdateProfile(formData)
        toast.success("Image Info updated successfully");
    }catch (error){
        // ValidationErrors.value = error.response.data.errors;
        toast.error("Unable to update image info.");
    }
}
</script>

<template>
    <div class=" ">
        <select-file ref="selectAvatar" title="Select Avatar" :full-height="true" @file-selected="fileSelection"/>
        <h2 class="text-3xl text-base-90">Profile</h2>
        <p class="text-base-70 text-sm mt-2">
            Manage settings for your personal profile.
        </p>
        <div class="border-t border-base-30 my-6 w-[calc(100%_+_64px)] -ml-[32px]"></div>
        <form class="space-y-6" @submit.prevent="updateProfile">
            <div class="flex flex-col md:flex-row gap-4">
                <div class="basis-[248px]">
                    <label for="trip" class="text-sm font-semibold text-base-100">Profile Picture</label>
                </div>
                <div class="flex-1">
                    <div class="flex items-center gap-4">
                        <img v-if="avatar" class="w-20 h-20 rounded-full" :src="avatar.path" alt="Rounded avatar" />
                        <img v-else class="w-20 h-20 rounded-full" src="/images/avatar.png" alt="Rounded avatar" />
                        <ButtonOutline class="px-6 py-3 text-sm" @click.prevent="$refs.selectAvatar.openDialog()">Upload Avatar</ButtonOutline>
                    </div>
                </div>
            </div>
            <!-- form field -->
            <div class="flex flex-col md:items-center md:flex-row gap-4">
                <div class="basis-[248px]">
                    <label for="trip" class="text-sm font-semibold text-base-100">Username</label>
                </div>
                <div class="flex-1">
                    <Input v-model="profile.username" type="text" class="" placeholder="Username"/>
                </div>
            </div>
            <!-- form field -->
            <div class="flex flex-col md:items-center md:flex-row gap-4">
                <div class="basis-[248px]">
                    <label for="trip" class="text-sm font-semibold text-base-100">Full Name</label>
                </div>
                <div class="flex-1">
                    <Input v-model="profile.firstName" type="text" placeholder="Name here..."/>
                </div>
            </div>
            <!-- form field -->
            <div class="flex flex-col md:items-center md:flex-row gap-4">
                <div class="basis-[248px]">
                    <label for="trip" class="text-sm font-semibold text-base-100">Email</label>
                </div>
                <div class="flex-1">
                    <Input v-model="profile.email" type="url" placeholder="Email" />
                </div>
            </div>
            <!-- form field -->
            <div class="flex flex-col md:flex-row gap-4">
                <div class="basis-[248px]">
                    <label for="trip" class="text-sm font-semibold text-base-100">Bio</label>
                </div>
                <div class="flex-1 5">
                    <textarea v-model="profile.bio" v-autoResize rows="2"
                              class="mt-1.5 w-full border border-base-30 min-h-[180px] text-sm rounded-lg shadow-1 py-2.5 px-4"
                              placeholder="Your bio here..."></textarea>
                </div>
            </div>
            <!-- form field -->
            <div class="flex md:items-center flex-col md:flex-row gap-4">
                <div class="basis-[248px]">
                    <label for="trip" class="text-sm font-semibold text-base-100">Timezone</label>
                </div>
                <div class="flex-1 5">
                    <SelectField v-model="profile.timezone" :lists="timeZone" value-key="slug" name-key="title" class="" />
                </div>
            </div>
            <!-- form field -->
            <div class="flex flex-col md:flex-row gap-4">
                <div class="basis-[248px]">
                    <label for="trip" class="text-sm font-semibold text-base-100">Social Media Profiles</label>
                </div>
                <div class="flex-1 space-y-4">
                    <div class=" ">
                        <label for="trip" class="text-sm font-medium text-base-90">Facebook</label>
                        <Input v-model="profile.facebookLink" type="url" class="mt-1.5" placeholder="Paste link here..." />
                    </div>
                    <div class=" ">
                        <label for="trip" class="text-sm font-medium text-base-90">Linkedin</label>
                        <Input v-model="profile.linkedinLink" type="url" class="mt-1.5" placeholder="Paste link here..." />
                    </div>
                    <div class=" ">
                        <label for="trip" class="text-sm font-medium text-base-90">Instagram</label>
                        <Input v-model="profile.instagramLink" type="url" class="mt-1.5" placeholder="Paste link here..." />
                    </div>
                    <div class=" ">
                        <label for="trip" class="text-sm font-medium text-base-90">Twitter(X)</label>
                        <Input v-model="profile.twitterLink" type="url" class="mt-1.5" placeholder="Paste link here..." />
                    </div>
                    <div class=" ">
                        <label for="trip" class="text-sm font-medium text-base-90">Youtube</label>
                        <Input v-model="profile.youtubeLink" type="url" class="mt-1.5" placeholder="Paste link here..." />
                    </div>
                </div>
            </div>
            <!-- form field -->
            <div class="border-t border-base-30 pb-2"></div>

            <Button type="submit" class="px-6 py-1.5"> Update </Button>
        </form>
        <div class="bg-[#FCF1F0] rounded-lg p-8 flex justify-between items-center mt-8">
            <div class="">
                <h3 class="text-alert-red tex-lg">Danger Zone</h3>
                <p class="text-sm text-base-70 mt-2">
                    Be Careful. Account deletion cannot be undone.
                </p>
            </div>
            <ButtonOutline class="px-6 py-3 text-sm bg-white text-base-70 group hover:!text-white hover:!border-alert-red hover:!bg-alert-red">
                <span class="text-alert-red group-hover:text-inherit"><DeleteSvg /></span>
                Delete Account
            </ButtonOutline>
        </div>
    </div>
</template>

<style scoped></style>
