<script lang="ts" setup>
import axios, { AxiosError, AxiosResponse } from 'axios';
import { onMounted, ref } from 'vue';
import EditorSelection from '../../Selection/EditorSelection.vue';
import FacebookSvgVue from '@/svgs/FacebookSvg.vue';
import TwitterSvgVue from '@/svgs/TwitterSvg.vue';

interface PropsInterface {
    name: string;
    index: string | number;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    name: 'Default Section',
    index: 0
});
const navigations = ref({});
const navigationLists = ref({});
onMounted(() => {
    getNavigationLists();
    getNavigations();
});

const getNavigations = (() => {
    axios
        .get('/api/v1/navigations/lists')
        .then((response: AxiosResponse) => {
            navigations.value = response.data;
        })
        .catch((error: AxiosError) => {
            console.log('Unable to fetch items please save your seo first.');
        });
});

const getNavigationLists = (() => {
    axios
        .get('/api/v1/navigations')
        .then((response: AxiosResponse) => {
            navigationLists.value = response.data.data;
        })
        .catch((error: AxiosError) => {
            console.log('Unable to fetch items please save your seo first.');
        });
});
</script>
<template>
    <footer class="p-[var(--section-spacing)] bottom-0 left-0 right-0 ">
        <div class="bg-[#101F37] text-[rgb(var(--white-color))] py-16">
            <div class="container-1320 mx-auto">
                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-10">
                    <div class="space-y-6">
                        <div class="">
                            <h1 class="text-5xl">
                                <a class="inline-block" href="#">
                                    <img
                                        alt="Travel SaaS Logo"
                                        class="mx-auto w-full"
                                        height="40}"
                                        src="/images/TravelSassLogo.svg"
                                        width="175"
                                    />
                                </a>
                            </h1>
                        </div>
                        <div class="flex items-center gap-2 text-lg">
                            <span class="inline-block align-middle"><svg fill="none" height="19" viewBox="0 0 18 19"
                                                                         width="18" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M16.95 18.4822C14.8667 18.4822 12.8083 18.028 10.775 17.1197C8.74167 16.2113 6.89167 14.9238 5.225 13.2572C3.55833 11.5905 2.27083 9.74051 1.3625 7.70718C0.454167 5.67384 0 3.61551 0 1.53218C0 1.23218 0.1 0.982178 0.3 0.782178C0.5 0.582178 0.75 0.482178 1.05 0.482178H5.1C5.33333 0.482178 5.54167 0.561344 5.725 0.719678C5.90833 0.878011 6.01667 1.06551 6.05 1.28218L6.7 4.78218C6.73333 5.04884 6.725 5.27384 6.675 5.45718C6.625 5.64051 6.53333 5.79884 6.4 5.93218L3.975 8.38218C4.30833 8.99884 4.70417 9.59468 5.1625 10.1697C5.62083 10.7447 6.125 11.2988 6.675 11.8322C7.19167 12.3488 7.73333 12.828 8.3 13.2697C8.86667 13.7113 9.46667 14.1155 10.1 14.4822L12.45 12.1322C12.6 11.9822 12.7958 11.8697 13.0375 11.7947C13.2792 11.7197 13.5167 11.6988 13.75 11.7322L17.2 12.4322C17.4333 12.4988 17.625 12.6197 17.775 12.7947C17.925 12.9697 18 13.1655 18 13.3822V17.4322C18 17.7322 17.9 17.9822 17.7 18.1822C17.5 18.3822 17.25 18.4822 16.95 18.4822Z"
                                        fill="#2A85FF" />
                                </svg>
                            </span>
                            <p>(+12) 123 456 7890</p>
                        </div>
                        <div class="flex items-baseline gap-2 ">
                            <span class="inline-block align-middle">
                                <svg fill="none" height="17" viewBox="0 0 20 17" width="20"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M2 16.4824C1.45 16.4824 0.979167 16.2866 0.5875 15.8949C0.195833 15.5033 0 15.0324 0 14.4824V2.48242C0 1.93242 0.195833 1.46159 0.5875 1.06992C0.979167 0.678255 1.45 0.482422 2 0.482422H18C18.55 0.482422 19.0208 0.678255 19.4125 1.06992C19.8042 1.46159 20 1.93242 20 2.48242V14.4824C20 15.0324 19.8042 15.5033 19.4125 15.8949C19.0208 16.2866 18.55 16.4824 18 16.4824H2ZM10 9.48242L18 4.48242V2.48242L10 7.48242L2 2.48242V4.48242L10 9.48242Z"
                                        fill="#2A85FF" />
                                </svg>

                            </span>
                            <p>email@companyname.com</p>
                        </div>
                        <div class="flex items-baseline gap-2 ">
                            <span class="inline-block align-middle">
                                <svg fill="none" height="21" viewBox="0 0 17 21" width="17"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M16.7801 9.93527L12.528 18.5753C12.3821 18.8725 12.1659 19.1333 11.9052 19.3321L10.775 20.1922C10.5228 20.3846 10.2238 20.4822 9.92123 20.4822C9.70725 20.4822 9.49185 20.433 9.29062 20.3332C8.80596 20.0924 8.50482 19.605 8.5027 19.0613L8.49703 17.6361C8.4949 17.3083 8.57072 16.9763 8.71739 16.6798L12.9695 8.03981C13.221 7.52817 13.656 7.14552 14.1945 6.9631C14.7309 6.77997 15.3077 6.81916 15.8171 7.07212C16.8672 7.59445 17.2994 8.87994 16.7801 9.93598V9.93527ZM9.84683 11.1709L7.44695 16.0464C7.21171 16.5245 7.08842 17.0561 7.08346 17.5841H2.12567C0.956554 17.5841 0 16.6221 0 15.4464V2.61992C0 1.44416 0.956554 0.482178 2.12567 0.482178H11.3369C12.5061 0.482178 13.4626 1.44416 13.4626 2.61992V5.73746C12.6981 6.07166 12.0731 6.64671 11.6997 7.40632L10.4349 9.97589C10.3053 9.83622 10.1239 9.74501 9.91982 9.74501H3.54279C3.15308 9.74501 2.83423 10.0657 2.83423 10.4576C2.83423 10.8495 3.15308 11.1702 3.54279 11.1702L9.84683 11.1709ZM2.83423 4.75766C2.83423 5.14958 3.15308 5.47024 3.54279 5.47024H9.91982C10.3095 5.47024 10.6284 5.14958 10.6284 4.75766C10.6284 4.36574 10.3095 4.04508 9.91982 4.04508H3.54279C3.15308 4.04508 2.83423 4.36574 2.83423 4.75766ZM2.83423 7.60798C2.83423 7.9999 3.15308 8.32056 3.54279 8.32056H9.91982C10.3095 8.32056 10.6284 7.9999 10.6284 7.60798C10.6284 7.21606 10.3095 6.8954 9.91982 6.8954H3.54279C3.15308 6.8954 2.83423 7.21606 2.83423 7.60798ZM8.5027 13.3086C8.5027 12.9167 8.18385 12.596 7.79414 12.596H3.54279C3.15308 12.596 2.83423 12.9167 2.83423 13.3086C2.83423 13.7005 3.15308 14.0212 3.54279 14.0212H7.79414C8.18385 14.0212 8.5027 13.7005 8.5027 13.3086Z"
                                        fill="#2A85FF" />
                                </svg>


                            </span>
                            <p>Registration no: ABC123456789</p>
                        </div>
                        <div class="flex items-baseline gap-2 ">
                            <span class="inline-block align-middle">
                                <svg fill="none" height="21" viewBox="0 0 16 21" width="16"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M8 10.4822C8.55 10.4822 9.02083 10.2863 9.4125 9.89468C9.80417 9.50301 10 9.03218 10 8.48218C10 7.93218 9.80417 7.46134 9.4125 7.06968C9.02083 6.67801 8.55 6.48218 8 6.48218C7.45 6.48218 6.97917 6.67801 6.5875 7.06968C6.19583 7.46134 6 7.93218 6 8.48218C6 9.03218 6.19583 9.50301 6.5875 9.89468C6.97917 10.2863 7.45 10.4822 8 10.4822ZM8 20.4822C5.31667 18.1988 3.3125 16.078 1.9875 14.1197C0.6625 12.1613 0 10.3488 0 8.68218C0 6.18218 0.804167 4.19051 2.4125 2.70718C4.02083 1.22384 5.88333 0.482178 8 0.482178C10.1167 0.482178 11.9792 1.22384 13.5875 2.70718C15.1958 4.19051 16 6.18218 16 8.68218C16 10.3488 15.3375 12.1613 14.0125 14.1197C12.6875 16.078 10.6833 18.1988 8 20.4822Z"
                                        fill="#2A85FF" />
                                </svg>
                            </span>
                            <p>G.P.O. Box:12589, Chandol Marg 2, </p>
                        </div>
                        <div class="flex items-center gap-2.5 text-lg">
                            <a class="w-11 h-11 rounded-full border border-white/60 text-[rgb(var(--white-color))]/60 flex items-center justify-center hover:border-[rgb(var(--primary-color-100))] hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]"
                               href="">
                                <FacebookSvgVue />
                            </a>
                            <a class="w-11 h-11 rounded-full border border-white/60 text-[rgb(var(--white-color))]/60 flex items-center justify-center hover:border-[rgb(var(--primary-color-100))] hover:bg-[rgb(var(--primary-color-100))]"
                               href="">
                                <TwitterSvgVue />
                            </a>
                            <a class="w-11 h-11 rounded-full border border-white/60 text-[rgb(var(--white-color))]/60 flex items-center justify-center hover:border-[rgb(var(--primary-color-100))] hover:bg-[rgb(var(--primary-color-100))]"
                               href="">
                                <FacebookSvgVue />
                            </a>
                            <a class="w-11 h-11 rounded-full border border-white/60 text-[rgb(var(--white-color))]/60 flex items-center justify-center hover:border-[rgb(var(--primary-color-100))] hover:bg-[rgb(var(--primary-color-100))]"
                               href="">
                                <FacebookSvgVue />
                            </a>
                            <a class="w-11 h-11 rounded-full border border-white/60 text-[rgb(var(--white-color))]/60 flex items-center justify-center hover:border-[rgb(var(--primary-color-100))] hover:bg-[rgb(var(--primary-color-100))]"
                               href="">
                                <FacebookSvgVue />
                            </a>

                        </div>
                    </div>
                    <div class="">
                        <h2 class="text-2xl text-[rgb(var(--white-color))]">Top Destinations</h2>
                        <ul class="mt-6 space-y-5">
                            <li v-for="item in 5">
                                <a class="hover:text-[rgb(var(--primary-color-100))]" href="">Newly Opened Trails</a>
                            </li>
                        </ul>
                    </div>
                    <div class="">
                        <h2 class="text-2xl text-[rgb(var(--white-color))]">Quick Links</h2>
                        <ul class="mt-6 space-y-5">
                            <li v-for="item in 5">
                                <a class="hover:text-[rgb(var(--primary-color-100))]" href="">Terms & Condition
                                    Policy</a>
                            </li>
                        </ul>
                    </div>
                    <div class="">
                        <h2 class="text-2xl text-[rgb(var(--white-color))]">Newsletter</h2>
                        <div>
                            <input id="" class="w-full border border-white/60 px-4 py-3 rounded-full mt-6" name="" placeholder="Enter your email"
                                   type="email">
                            <div class="flex items-center mt-4">
                                <span class="inline-flex items-center">
                                    <input id=""
                                           class="hidden simple-checkbox" type="checkbox" value="11">
                                    <label class="rounded-md border bg-[rgb(var(--white-color))] border-[rgb(var(--base-color-30))] w-5 h-5 cursor-pointer"
                                           for=""></label>
                                </span>
                                <label class="text-[rgb(var(--white-color))] ml-3 font-medium text-sm cursor-pointer"
                                       for="">
                                    I accept the terms & conditions
                                </label>
                            </div>
                            <button
                                class="mt-6  group rounded-lg   text-[rgb(var(--white-color))]    font-medium transition-all  bg-gradient-custom   py-3.5 px-6 ">
                                Subscribe
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-[rgb(var(--white-color))]   text-center md:text-left py-6 px-4  ">
            <div class="container-1320 mx-auto md:flex md:justify-between md:items-center md:gap-4 md:flex-wrap">
                <p>Copyright © Travel Engine. All Rights Reserved.</p>
                <div class="hidden md:flex items-center gap-4 font-semibold">
                    <span class="">We Accept:</span>
                    <figure class="">
                        <img alt="" src="/images/payByCard.png">
                    </figure>
                </div>

            </div>
        </div>
    </footer>
</template>
