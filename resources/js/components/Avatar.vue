<script setup lang="ts">
import axios, { AxiosResponse, AxiosError } from "axios";
import DropdownCard from "./DropdownCard.vue";
import { useRouter } from "vue-router";
import { ref } from "vue";
import { useAuthStore } from "@/store/useAuthStore";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";

const router = useRouter();

const authStore = useAuthStore();
const counter = ref<number>(1);
const expandDropdown = ref<boolean>(false);
const submitting = ref<boolean>(false);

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
            href="javascript:void(0);"
            class="block w-10 h-10 rounded-full cursor-pointer overflow-hidden border-2 border-white"
            :aria-expanded="expandDropdown"
            :aria-controls="cardId"
            @click.prevent="showDropdown"
        >
            <img
                v-if="authStore.getAvatar"
                :src="authStore.getAvatar"
                alt="profile image"
                loading="lazy"
                referrerpolicy="no-referrer"
                class="rounded-full aspect-[1] aspect-h-[1] object-cover"
                draggable="false"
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
                class="min-w-[250px] -right-5"
                :left="true"
                @outside="outsideClicked"
            >
                <div class="mx-2.5">
                    <router-link
                        :to="{ name: 'personal-info' }"
                        class="px-3 cursor-pointer w-full text-left py-2 rounded-md flex items-center font-semibold text-sm text-base-50 hover:bg-primary-100 hover:text-white"
                    >
                        <span class="inline-block mr-3.5">
                            <svg
                                width="18"
                                height="20"
                                viewBox="0 0 18 20"
                                fill="none"
                                xmlns="http://www.w3.org/2000/svg"
                            >
                                <path
                                    d="M4 8V6C4 3.23858 6.23858 1 9 1C11.0503 1 12.8124 2.2341 13.584 4M9 12.5V14.5M5.8 19H12.2C13.8802 19 14.7202 19 15.362 18.673C15.9265 18.3854 16.3854 17.9265 16.673 17.362C17 16.7202 17 15.8802 17 14.2V12.8C17 11.1198 17 10.2798 16.673 9.63803C16.3854 9.07354 15.9265 8.6146 15.362 8.32698C14.7202 8 13.8802 8 12.2 8H5.8C4.11984 8 3.27976 8 2.63803 8.32698C2.07354 8.6146 1.6146 9.07354 1.32698 9.63803C1 10.2798 1 11.1198 1 12.8V14.2C1 15.8802 1 16.7202 1.32698 17.362C1.6146 17.9265 2.07354 18.3854 2.63803 18.673C3.27976 19 4.11984 19 5.8 19Z"
                                    stroke="currentcolor"
                                    stroke-width="2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                ></path>
                            </svg>
                        </span>
                        <span>Account Setting</span>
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
