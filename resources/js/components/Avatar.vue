<script setup lang="ts">
import axios, { AxiosResponse, AxiosError } from "axios";
import DropdownCard from "./DropdownCard.vue";
import { useRouter } from "vue-router";
import { ref, watch } from "vue";
import { useAuthStore } from "@/store/useAuthStore";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import UserCircleSvg from "@/svgs/UserCircleSvg.vue";
import LayoutAltSvg from "@/svgs/LayoutAltSvg.vue";
import { getImageUrl } from "@/services/image/imageService";

const router = useRouter();

const authStore = useAuthStore();
const counter = ref<number>(1);
const expandDropdown = ref<boolean>(false);
const submitting = ref<boolean>(false);
const avatarLoaded = ref(false);

function showDropdown() {
    if (expandDropdown.value) {
        expandDropdown.value = false;
        counter.value = 1;
    } else {
        expandDropdown.value = true;
    }
}

function outsideClicked() {
    if (expandDropdown.value) {
        if (counter.value > 1) {
            counter.value = 1;
            expandDropdown.value = false;
        } else {
            counter.value++;
        }
    }
}

const cardId = ref<string>("travel-header-card");

const logoutUser = async () => {
    submitting.value = true;
    await axios({
        method: "post",
        headers: {
            Accept: "application/json",
        },
        url: "/logout",
        baseURL: "/",
    })
        .then(async (response: AxiosResponse) => {
            await authStore.clearAuthSession();
        })
        .catch((error: AxiosError) => {
            console.warn("Error logging out", error.message);
        })
        .finally(() => {
            submitting.value = false;
            window.location.href = "/login";
        });
};
</script>

<template>
    <div class="relative">
        <button
            class="block w-10 h-10 rounded-full cursor-pointer overflow-hidden border-2 border-white"
            :aria-expanded="expandDropdown"
            :aria-controls="cardId"
            @click.prevent="showDropdown"
        >
            <img
                :src="authStore.getAvatar"
                alt="profile image"
                loading="lazy"
                referrerpolicy="no-referrer"
                class="rounded-full aspect-[1] aspect-h-[1] object-cover"
                draggable="false"
                v-if="authStore.getAvatar"
            />
            <img
                v-else
                :src="
                    getImageUrl(
                        `${authStore.user.first_name} ${authStore.user.last_name}`,
                    )
                "
                class="rounded-full aspect-[1] aspect-h-[1] object-cover"
                alt="Rounded avatar"
            />
        </button>
        <!-- drop down -->
        <transition
            enter-active-class="transition ease-out duration-100"
            enter-from-class="transform opacity-0 scale-95"
            enter-to-class="transform opacity-100 scale-100"
            leave-active-class="transition ease-in duration-75"
            leave-from-class="transform opacity-100 scale-100"
            leave-to-class="transform opacity-0 scale-95"
        >
            <DropdownCard
                v-if="expandDropdown"
                :id="cardId"
                class="min-w-[250px] top-[calc(100%_+_11px)] -right-5"
                :left="true"
                @outside="outsideClicked"
            >
                <div class="mx-2.5">
                    <router-link
                        :to="{ name: 'personal-info' }"
                        class="px-3 cursor-pointer w-full text-left py-2 rounded-md flex items-center font-semibold text-sm text-base-50 hover:bg-primary-100 hover:text-white"
                    >
                        <span class="inline-block mr-3.5">
                            <UserCircleSvg />
                        </span>
                        <span>Account Settings</span>
                    </router-link>
                </div>
                <div class="mx-2.5">
                    <router-link
                        :to="{ name: 'my-agencies' }"
                        class="px-3 cursor-pointer w-full text-left py-2 rounded-md flex items-center font-semibold text-sm text-base-50 hover:bg-primary-100 hover:text-white"
                    >
                        <span class="inline-block mr-3.5">
                            <LayoutAltSvg />
                        </span>
                        <span>My Agencies</span>
                    </router-link>
                </div>
                <div class="mx-2.5">
                    <button
                        class="px-3 cursor-pointer w-full text-left py-2 rounded-md inline-block font-semibold text-sm text-alert-red hover:bg-red-100/30"
                        @click.prevent="logoutUser"
                    >
                        <spinner-svg1
                            class="inline-block mr-3.5 ml-1"
                            v-if="submitting"
                        />
                        <span v-else class="inline-block mr-3.5">
                            <svg
                                width="20"
                                height="20"
                                class="inline-block"
                                viewBox="0 0 20 20"
                                fill="none"
                                xmlns="http://www.w3.org/2000/svg"
                            >
                                <path
                                    d="M14.0556 14.9444L18.5 10.5M18.5 10.5L14.0556 6.05556M18.5 10.5H7.83333M7.83333 2.5H6.76667C5.27319 2.5 4.52646 2.5 3.95603 2.79065C3.45426 3.04631 3.04631 3.45426 2.79065 3.95603C2.5 4.52646 2.5 5.27319 2.5 6.76667V14.2333C2.5 15.7268 2.5 16.4735 2.79065 17.044C3.04631 17.5457 3.45426 17.9537 3.95603 18.2093C4.52646 18.5 5.27319 18.5 6.76667 18.5H7.83333"
                                    stroke="#D92D20"
                                    stroke-width="1.66667"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>
                        </span>
                        <span>Log out</span>
                    </button>
                </div>
            </DropdownCard>
        </transition>
    </div>
</template>
