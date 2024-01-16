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
    <div class=" min-h-full ">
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
        <!-- flex items-center justify-center -->
        <div class="  min-h-[calc(_100vh_-_(var(--checkoutHeaderHeight)_+_(var(--checkoutFooterHeight))))] ">
            <div class="text-center max-w-[332px] m-auto">
                <span class="inline-block">
                    <svg width="50" height="50" viewBox="0 0 50 50" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M14.4998 24.9158L21.4998 31.9158L35.4998 17.9158M48.3332 24.9158C48.3332 37.8024 37.8865 48.2491 24.9998 48.2491C12.1132 48.2491 1.6665 37.8024 1.6665 24.9158C1.6665 12.0291 12.1132 1.58244 24.9998 1.58244C37.8865 1.58244 48.3332 12.0291 48.3332 24.9158Z"
                            stroke="#12B76A" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </span>
                <h2 class="text-6xl mt-6">Thank You!</h2>
                <p class="text-base-90 text-lg mt-2">You trip has been booked! 🎉</p>
                
            </div>
            <div class="max-w-[603px] mt-10 w-full mx-auto   bg-[#F5F6F7]  p-8 rounded-xl ">
               
                <h3 class="text-lg mb-6">Payment Summary:</h3>
                <div class="space-y-4">
                    <div class="flex  justify-between">
                        <p class=" ">
                            Base Price
                            <span class="block text-base-70 mt-1">2 Travelers x $1,120</span>
                        </p>
                        <strong class=" font-semibold">$2,240</strong>
                    </div>
                    <div class="flex  justify-between">
                        <p class=" ">
                            Single Supplement
                            <span class="block text-base-70 mt-1">2 Travelers x $2,500</span>
                        </p>
                        <strong class=" font-semibold">$5,000</strong>
                    </div>
                    <div class="flex items-center  text-alert-yellow justify-between">
                        <p class="  ">Discount</p>
                        <p class="font-semibold ">- $1,240</p>
                      
                    </div>
                 
                </div>
                <div class="block border-t  border-base-30 mt-6 mb-8"></div>
                <div class="flex items-center text-lg font-semibold justify-between">
                    <p class="  ">Total Price</p>
                    <p class=" ">US$ 6,000</p>
                </div>
                <div class="block border-t  border-base-30 mt-6 mb-8"></div>
                <div class="flex items-center text-lg font-semibold justify-between">
                    <p class="  ">Deposit Today:</p>
                    <p class=" ">US$ 1,200</p>
                </div>
                
            </div>

            <!-- <div class="max-w-[603px] w-full text-center mt-8 mx-auto">
                <a href=""
                    class="rounded-lg border  shadow-1 inline-block max-w-[400px] align-middle border-primary-100 bg-primary-100 cursor-pointer text-white hover:bg-transparent hover:text-primary-100 w-full py-[15px] px-4 font-semibold">
                    Return to Home
                </a>
            </div> -->


        </div>
        <footer class="bg-base-70 footer absolute bottom-0 w-full text-white text-center py-6 px-4 ">
            <p>Copyright © WP Travel Engine. All Rights Reserved.</p>
        </footer>
    </div>
</template>

