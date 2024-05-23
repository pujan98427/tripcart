<script setup>
import { ref } from "vue";
import Input from "@/components/Input.vue";
import InputDelete from "@/components/InputDelete.vue";
import SelectField from "@/components/SelectField.vue";
import Button from "@/components/Button.vue";
import ButtonOutline from "@/components/ButtonOutline.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";

const deleteAccount = ref(false);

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
const cancelDelete = () => {
    deleteAccount.value = false;
};
</script>

<template>
    <div class=" ">
        <h2 class="text-3xl text-base-90">Profile</h2>

        <p class="text-base-70 text-sm mt-2">
            Manage settings for your personal profile.
        </p>
        <div
            class="border-t border-base-30 my-6 w-[calc(100%_+_64px)] -ml-[32px]"
        ></div>
        <form class="space-y-6">
            <div class="flex flex-col md:flex-row gap-4">
                <div class="basis-[248px]">
                    <label
                        for="trip"
                        class="text-sm font-semibold text-base-100"
                    >
                        Profile Picture</label
                    >
                </div>
                <div class="flex-1">
                    <div class="flex items-center gap-4">
                        <img
                            class="w-20 h-20 rounded-full"
                            src="/images/avatar.png"
                            alt="Rounded avatar"
                        />
                        <ButtonOutline class="px-6 py-3 text-sm"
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
                    >
                        Username</label
                    >
                </div>
                <div class="flex-1">
                    <Input type="text" class="" placeholder="Username" />
                </div>
            </div>
            <!-- form field -->
            <div class="flex flex-col md:items-center md:flex-row gap-4">
                <div class="basis-[248px]">
                    <label class="text-sm font-semibold text-base-100">
                        Full Name</label
                    >
                </div>
                <div class="flex-1 flex flex-col md:flex-row gap-4">
                    <div class="flex-1">
                        <label class="text-sm font-medium text-base-100">
                            Full Name</label
                        >
                        <Input
                            type="text"
                            class="mt-1.5"
                            placeholder="Fist Name here..."
                        />
                    </div>
                    <div class="flex-1">
                        <label class="text-sm font-medium text-base-100">
                            Last Name</label
                        >
                        <Input
                            type="text"
                            class="mt-1.5"
                            placeholder="Last Name here..."
                        />
                    </div>
                </div>
            </div>
            <!-- form field -->
            <div class="flex flex-col md:items-center md:flex-row gap-4">
                <div class="basis-[248px]">
                    <label
                        for="trip"
                        class="text-sm font-semibold text-base-100"
                    >
                        Email</label
                    >
                </div>
                <div class="flex-1">
                    <Input type="url" placeholder="Email" />
                </div>
            </div>
            <!-- form field -->
            <div class="flex flex-col md:flex-row gap-4">
                <div class="basis-[248px]">
                    <label
                        for="trip"
                        class="text-sm font-semibold text-base-100"
                    >
                        Bio</label
                    >
                </div>
                <div class="flex-1 5">
                    <textarea
                        v-autoResize
                        rows="2"
                        class="mt-1.5 w-full border border-base-30 min-h-[180px] text-sm rounded-lg shadow-1 py-2.5 px-4"
                        placeholder="Your bio here..."
                    >
                    </textarea>
                </div>
            </div>
            <!-- form field -->
            <div class="flex md:items-center flex-col md:flex-row gap-4">
                <div class="basis-[248px]">
                    <label
                        for="trip"
                        class="text-sm font-semibold text-base-100"
                    >
                        Timezone</label
                    >
                </div>
                <div class="flex-1 5">
                    <SelectField
                        :lists="timeZone"
                        valueKey="slug"
                        nameKey="title"
                        v-model="timeZone.title"
                        class=""
                    />
                </div>
            </div>
            <!-- form field -->
            <div class="flex flex-col md:flex-row gap-4">
                <div class="basis-[248px]">
                    <label
                        for="trip"
                        class="text-sm font-semibold text-base-100"
                    >
                        Social Media Profiles</label
                    >
                </div>
                <div class="flex-1 space-y-4">
                    <div class=" ">
                        <label
                            for="trip"
                            class="text-sm font-medium text-base-90"
                        >
                            Facebook</label
                        >
                        <Input
                            type="url"
                            class="mt-1.5"
                            placeholder="Paste link here..."
                        />
                    </div>
                    <div class=" ">
                        <label
                            for="trip"
                            class="text-sm font-medium text-base-90"
                        >
                            Linkedin</label
                        >
                        <Input
                            type="url"
                            class="mt-1.5"
                            placeholder="Paste link here..."
                        />
                    </div>
                    <div class=" ">
                        <label
                            for="trip"
                            class="text-sm font-medium text-base-90"
                        >
                            Instagram</label
                        >
                        <Input
                            type="url"
                            class="mt-1.5"
                            placeholder="Paste link here..."
                        />
                    </div>
                    <div class=" ">
                        <label
                            for="trip"
                            class="text-sm font-medium text-base-90"
                        >
                            Twitter(X)
                        </label>
                        <Input
                            type="url"
                            class="mt-1.5"
                            placeholder="Paste link here..."
                        />
                    </div>
                    <div class=" ">
                        <label
                            for="trip"
                            class="text-sm font-medium text-base-90"
                        >
                            Youtube
                        </label>
                        <Input
                            type="url"
                            class="mt-1.5"
                            placeholder="Paste link here..."
                        />
                    </div>
                </div>
            </div>
            <!-- form field -->
            <div class="border-t border-base-30 pb-2"></div>

            <Button type="submit" class="px-6 py-1.5"> Update </Button>
        </form>
        <div
            class="bg-[#FCF1F0] rounded-lg p-8 flex justify-between items-center mt-8"
        >
            <div class="">
                <h3 class="text-alert-red tex-lg">Danger Zone</h3>
                <p class="text-sm text-base-70 mt-2">
                    Be Careful. Account deletion cannot be undone.
                </p>
            </div>
            <ButtonOutline
                class="px-6 py-3 text-sm bg-white text-base-70 group hover:!text-white hover:!border-alert-red hover:!bg-alert-red"
                @click="deleteAccount = true"
            >
                <span class="text-alert-red group-hover:text-inherit"
                    ><DeleteSvg
                /></span>
                Delete Account</ButtonOutline
            >
        </div>
    </div>
    <InputDelete
        v-if="deleteAccount"
        @confirmDelete="confirmDelete"
        @cancelDelete="cancelDelete"
    />
</template>

<style scoped></style>
