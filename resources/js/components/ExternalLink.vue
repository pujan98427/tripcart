<script setup lang="ts">
import DropdownCard from "./DropdownCard.vue";
import { ref } from "vue";
import ChevronDownSvg from "@/svgs/ChevronDownSvg.vue";
import { useAuthStore } from "@/store/useAuthStore.ts";
import LockSvg from "@/svgs/LockSvg.vue";
import Input from "./Input.vue";
import CopySvg from "@/svgs/CopySvg.vue";
import LinkSvg from "@/svgs/LinkSvg.vue";
import ExternalLinkSvg from "@/svgs/ExternalLinkSvg.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";

const authStore = useAuthStore();
const counter = ref<number>(1);
const expandDropdown = ref<boolean>(false);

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
function copyToClipboard() {
    const inputText = document.querySelector(".site-pwd");
    inputText.select();
    navigator.clipboard.writeText(inputText.value);
}
</script>

<template>
    <div class="relative">
        <button
          
            class="block  rounded-full text-white  cursor-pointer scale-100 overflow-hidden hover:scale-110 "
            :aria-expanded="expandDropdown"
            aria-controls="website-info"
            @click.prevent="showDropdown"
        >
        <HelpToolSvg />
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
                id="website-list"
                class="min-w-[200px] top-[calc(100%_+_17px)] !py-0 -right-5"
                :left="true"
                @outside="outsideClicked"
            >
                <div class="m-2">
                    <a
                        href="https://docs.tripcart.com"
                        target="_blank"
<<<<<<< HEAD
                        class="px-3 cursor-pointer w-full text-left py-2.5 rounded-md flex items-center text-base-60 gap-2 font-semibold text-sm    hover:text-primary-100"
=======
                        class="px-3 cursor-pointer w-full text-left py-2 rounded-md flex items-center font-semibold text-sm text-base-50 hover:bg-primary-100 hover:text-white"
>>>>>>> e8b25706 (style: added website info)
                    >
                        Documentation
                        
                    </a>
                    <a
                        href="https://tripcart.com/roadmap/"
                        target="_blank"
<<<<<<< HEAD
                        class="px-3 cursor-pointer w-full text-left py-2.5 rounded-md flex items-center text-base-60 gap-2 font-semibold text-sm    hover:text-primary-100"
=======
                        class="px-3 cursor-pointer w-full text-left py-2 rounded-md flex items-center font-semibold text-sm text-base-50 hover:bg-primary-100 hover:text-white"
>>>>>>> e8b25706 (style: added website info)
                    >
                       Roadmap
                        
                    </a>
              
                  
                </div>
            </DropdownCard>
        </transition>
    </div>
</template>
