<script setup >
import { onMounted } from "vue";
import SiteBranding from "@/components/SiteBranding.vue";

import Button from '@/components/Button.vue';


onMounted(() => {
    let headerHeight = `${document.querySelector(".header").scrollHeight
        }px`;
    let footerHeight = `${document.querySelector(".footer").scrollHeight
        }px`;
    document.documentElement.style.setProperty(
        "--checkoutHeaderHeight",
        headerHeight
    );
    document.documentElement.style.setProperty(
        "--checkoutFooterHeight",
        footerHeight
    );
});

</script>
<template>
    <div class="bg-base-20 min-h-full ">
        <div class="py-4  border-b border-base-20 bg-white header">
            <div class="flex items-center justify-between gap-4 container-1320 mx-auto ">
                <SiteBranding class="inline-flex" main />
                <div class=" text-lg text-alert-green inline-flex gap-2">
                    <span>
                        <svg width="24" height="25" viewBox="0 0 24 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M17 10.9579V8.95789C17 6.19646 14.7614 3.95789 12 3.95789C9.23858 3.95789 7 6.19646 7 8.95789V10.9579M12 15.4579V17.4579M8.8 21.9579H15.2C16.8802 21.9579 17.7202 21.9579 18.362 21.6309C18.9265 21.3433 19.3854 20.8843 19.673 20.3199C20 19.6781 20 18.838 20 17.1579V15.7579C20 14.0777 20 13.2376 19.673 12.5959C19.3854 12.0314 18.9265 11.5725 18.362 11.2849C17.7202 10.9579 16.8802 10.9579 15.2 10.9579H8.8C7.11984 10.9579 6.27976 10.9579 5.63803 11.2849C5.07354 11.5725 4.6146 12.0314 4.32698 12.5959C4 13.2376 4 14.0777 4 15.7579V17.1579C4 18.838 4 19.6781 4.32698 20.3199C4.6146 20.8843 5.07354 21.3433 5.63803 21.6309C6.27976 21.9579 7.11984 21.9579 8.8 21.9579Z"
                                stroke="currentcolor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                    Secure Payment
                </div>
            </div>

        </div>

        <div
            class=" flex items-center justify-center flex-column min-h-[calc(_100vh_-_(var(--checkoutHeaderHeight)_+_(var(--checkoutFooterHeight))))] ">
            <div class="text-center max-w-[332px] m-auto">
                <span class="inline-block">
                    <svg width="56" height="57" viewBox="0 0 56 57" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M28.0003 19.5824V28.9157M28.0003 38.2491H28.0237M51.3337 28.9157C51.3337 41.8024 40.887 52.2491 28.0003 52.2491C15.1137 52.2491 4.66699 41.8024 4.66699 28.9157C4.66699 16.0291 15.1137 5.5824 28.0003 5.5824C40.887 5.5824 51.3337 16.0291 51.3337 28.9157Z"
                            stroke="#F04438" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </span>
                <h2 class="text-6xl mt-6">Payment Failed!</h2>
                <p class="text-base-90 text-lg mt-2">Booking unsuccessful.</p>
                <Button class="mt-8 py-2.5 w-full px-4">Try Again Now</Button>
                <router-link
                    class="  inline-flex items-center font-semibold relative before:content-[''] before:absolute before:border-b before:w-full before:h-1 before:border-base-100 before:left-0  before:-bottom-1 hover:before:-bottom-1.5 before:block hover:text-primary-100 hover:text-primary-100 hover:before:border-primary-100 before:transition-all before:duration-300 before:ease-in-out mt-6"
                    to="/">
                    Go back to home
                    <span class="ml-1.5">
                        <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M3.16634 8.91577H13.833M13.833 8.91577L9.83301 12.9158M13.833 8.91577L9.83301 4.91577"
                                stroke="currentcolor" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                </router-link>
            </div>
        </div>
        <footer class="bg-base-70 footer absolute bottom-0 w-full text-white text-center py-6 px-4 ">
            <p>Copyright © WP Travel Engine. All Rights Reserved.</p>
        </footer>
    </div>
</template>

