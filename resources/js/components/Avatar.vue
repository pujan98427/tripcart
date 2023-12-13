<script setup>
import axios from "axios";
import DropdownCard from "./DropdownCard.vue";

import { useRouter } from "vue-router";
import { ref } from "vue";
import { useAuthStore } from "@/store/useAuthStore.js";

const router = useRouter();

const authStore = useAuthStore();
const counter = ref(1);
const expandDropdown = ref(false);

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

const cardId = ref("header-card");

const logoutUser = () => {
    axios
        .post("logout")
        .then((response) => {
            router.push({
                name: "login",
            });
            authStore.deAuthenticateUser();
        })
        .catch((error) => {
            console.log(error);
        });
};
</script>

<template>
    <div class="relative">
        <button
            href="javascript:void(0);"
            class="block w-11 h-11 rounded-full border-white border-2 cursor-pointer"
            :aria-expanded="expandDropdown"
            :aria-controls="cardId"
            @click="showDropdown"
        >
            <img
                :src="authStore.getAvatar"
                alt="profile image"
                loading="lazy"
                referrerpolicy="no-referrer"
                class="rounded-full"
                draggable="false"
            />
        </button>
        <!-- drop down -->
        <Transition>
            <DropdownCard
                class="min-w-[250px] -right-5"
                :id="cardId"
                v-if="expandDropdown"
                :left="true"
                @outside="outsideClicked"
            >
                <div class="mx-2.5">
                    <router-link
                        to="change-password"
<<<<<<< HEAD
                        class="px-3 cursor-pointer w-full text-left py-2 rounded-md flex items-center   font-semibold text-sm text-base-20  hover:bg-primary-100"
=======
                        class="px-3 cursor-pointer w-full text-left py-2 rounded-md flex items-center font-semibold text-sm text-base-200 hover:bg-primary-100"
>>>>>>> 344dff88d28efa529850f2811fce2e0e4d01fb02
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
                            </svg> </span
                        ><span>Change Password</span>
                    </router-link>
                </div>
                <div class="mx-2.5">
                    <button
                        @click="logoutUser"
                        class="px-3 cursor-pointer w-full text-left py-2 rounded-md inline-block font-semibold text-sm text-alert-red hover:bg-red-100/30"
                    >
                        <span class="inline-block mr-3.5">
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
                            </svg> </span
                        ><span>Log out</span>
                    </button>
                </div>
            </DropdownCard>
        </Transition>
    </div>
</template>
