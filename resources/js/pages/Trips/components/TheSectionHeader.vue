<script setup lang="ts">
import { ref } from "vue";
import Button from '@/components/Button.vue';
import HorizontalDotSvg from '@/svgs/HorizontalDotSvg.vue';
import FacebookSvg from '@/svgs/FacebookSvg.vue';
import TwitterSvg from '@/svgs/TwitterSvg.vue';
import ButtonOutlinePrimary from '@/components/ButtonOutlinePrimary.vue';
import { useTripStore } from '@/store/useTripStore';
import { createToaster } from '@/toast';
import axios, { AxiosError, AxiosResponse } from 'axios';
import { useRouter } from 'vue-router';
import RankSvg from '@/svgs/RankSvg.vue';
import Modal from '@/components/Modal.vue';
import Input from "@/components/Input.vue";
import Warning from "@/components/Warning.vue";
import UploadSvg from "@/svgs/UploadSvg.vue";
import CheckBox from "@/components/CheckBox.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import ToolTip from "@/components/ToolTip.vue";
const toast = createToaster();
const useTrip = useTripStore();
const route = useRouter();
const tripSeo = ref(false);

function savedAsPublished(): void {
    axios
        .post(`/api/v1/trip/${useTrip.getOldSlug}/publish`)
        .then((response: AxiosResponse) => {
            toast.success('Trip published successfully');
            route.push({
                name: 'trips-list',
            });
        })
        .catch((error: AxiosError) => {
            console.log(error);
            toast.error(error.response.data.message);
        });
}

function savedAsDraft(): void {
    axios
        .post(`/api/v1/trip/${useTrip.getOldSlug}/draft`)
        .then((response: AxiosResponse) => {
            toast.success('Trip saved as draft');
            route.push({
                name: 'trips-list',
            });
        })
        .catch((error: AxiosError) => {
            toast.error(error.response.data.message);
        });
}
function toggleSeoModal() {
    tripSeo.value = !tripSeo.value;
}
function closeModal() {
    document.body.classList.remove("overflow-hidden");
    tripSeo.value = false;
}
const navigation = ref([
    { label: 'General', href: '#', current: true },
    { label: 'Social', href: '#', current: false },
    { label: 'Advanced', href: '#', current: false }
]);
function toggleHandler(index) {
    navigation.value.forEach((item) => {
        item.current = false;
    });
    navigation.value[index].current = true;
}
</script>

<template>
    <div class="flex items-center justify-between">
        <h2 class="text-xl text-base-90 mb-4">
            <slot></slot>
        </h2>
        <div class="flex items-center justify-end gap-4">
            <button
                class="bg-[#ED807F] hover:bg-[#FF6F6D] rounded inline-flex items-center gap-2 hover:bg-[] text-white px-6 py-[6px]"
                @click.prevent="toggleSeoModal">
                <span>
                    <RankSvg />
                </span> 32 / 100
            </button>
            <ButtonOutlinePrimary classes="py-[6px] px-6" @button-clicked="savedAsDraft" :disabled="!useTrip.isTripSaved">
                Draft
            </ButtonOutlinePrimary>

            <Button classes="py-[6px] px-6" @button-clicked="savedAsPublished" :disabled="!useTrip.isTripSaved">Publish
            </Button>
            <span class="text-base-50 border-l border-base-30 pl-4">
                <HorizontalDotSvg />
            </span>
        </div>
    </div>
    <Modal v-if="tripSeo" title="Preview" :max-height="'max-height-auto'" @close-modal="closeModal">
        <div class="border-b border-base-30 mt-4 mb-6"></div>
        <!-- toogle button -->
        <div class="border-b border-base-30 mb-6">
            <nav aria-label="Tabs" class="-mb-px flex space-x-5">
                <button v-for="(item, index) in navigation" :key="item.label"
                    :aria-current="item.current ? 'page' : undefined"
                    :class="[item.current ? 'border-primary-100 text-primary-100' : ' border-base-30 hover:border-primary-100 hover:text-primary-100 text-base-50', 'inline-flex items-center border-b  px-3 pb-3 text-This is whatsm font-medium']"
                    @click.prevent="toggleHandler(index)">{{
                        item.label }}
                </button>
            </nav>
        </div>
        
        <Transition name="popup">
            <template v-if="navigation">
                <div>
                <div v-for="(item, index) in navigation" :key="index" v-show="item.current">
                    <!-- general -->
                    <div class="" v-if="item.label === 'General'">
                        <p class="text-base-90 text-[0.812rem]">
                            https://travelsaas.e.saas.com/everest-base-camp-trek:-see-the-majestic-mt...</p>
                        <h3 class="text-xl text-primary-100 mt-2">Everest Base Camp Trek: See the Majestic Mt. Everest - 7 Days</h3>
                        <p class="text-base-90 text-[0.812rem] mt-3">Travel is the movement of people between relatively distant
                            geographical locations, and
                            can involve travel by foot, bicycle, automobile, train, boat, bus, airplane, or other means...</p>
                        <div class="bg-primary-10 px-6 py-4 rounded-lg mt-6 ">
                            <div class="flex items-center justify-between">
                                <label for="" class="font-medium text-sm">Title</label>
                                <div class="flex items-center">
                                    <span class="text-base-70 text-sm font-medium">86 / 60 (761 / 580px)</span>
                                    <span class="inline-block ml-4 relative overflow-hidden">
                                        <span class="space-x-0.5 w-[168px]">
                                            <span
                                                class="inline-block bg-[#CCD4DD] rounded-tl-sm whitespace-nowrap rounded-bl-sm w-8 h-1.5"></span>
                                            <span class="inline-block bg-[#CCD4DD]  w-8 h-1.5"></span>
                                            <span class="inline-block bg-[#CCD4DD]  w-8 h-1.5"></span>
                                            <span class="inline-block bg-[#CCD4DD]  w-8 h-1.5"></span>
                                            <span class="inline-block bg-[#CCD4DD] rounded-tr-sm rounded-br-sm w-8 h-1.5"></span>
                                        </span>
                                        <span
                                            class="space-x-0.5 absolute top-0 left-0 inline-block  whitespace-nowrap overflow-hidden"
                                            style="width: 90%;">
                                            <span class="inline-block bg-[#E33D2B] rounded-tl-sm rounded-bl-sm w-8 h-1.5"></span>
                                            <span class="inline-block bg-[#E33D2B]  w-8 h-1.5"></span>
                                            <span class="inline-block bg-[#E33D2B]  w-8 h-1.5"></span>
                                            <span class="inline-block bg-[#E33D2B]  w-8 h-1.5"></span>
                                            <span class="inline-block bg-[#E33D2B] rounded-tr-sm rounded-br-sm w-8 h-1.5"></span>
                                        </span>
                                    </span>
                                </div>
                            </div>
                         
                            <Input type="text" class="text-base-50 mt-1.5" 
                                value="{title} {sep} Travel SaaS" />
                            <p class="text-base-70 text-[0.812rem] mt-1.5">This is what will appear in the first line when this post
                                shows up in the search results.</p>
                        </div>
                        <div class="bg-primary-10 px-6 py-4 rounded-lg mt-4 ">
                            <div class="flex items-center justify-between">
                                <label for="" class="font-medium text-sm">Permalink</label>
                                <div class="flex items-center">
                                    <span class="text-base-70  text-sm font-medium">108 / 75</span>
                                    <span class="inline-block ml-4 relative overflow-hidden">
                                        <span class="space-x-0.5 w-[168px]">
                                            <span
                                                class="inline-block bg-[#CCD4DD] rounded-tl-sm whitespace-nowrap rounded-bl-sm w-8 h-1.5"></span>
                                            <span class="inline-block bg-[#CCD4DD]  w-8 h-1.5"></span>
                                            <span class="inline-block bg-[#CCD4DD]  w-8 h-1.5"></span>
                                            <span class="inline-block bg-[#CCD4DD]  w-8 h-1.5"></span>
                                            <span class="inline-block bg-[#CCD4DD] rounded-tr-sm rounded-br-sm w-8 h-1.5"></span>
                                        </span>
                                        <span
                                            class="space-x-0.5 absolute top-0 left-0 inline-block  whitespace-nowrap overflow-hidden"
                                            style="width: 90%;">
                                            <span class="inline-block bg-[#E33D2B] rounded-tl-sm rounded-bl-sm w-8 h-1.5"></span>
                                            <span class="inline-block bg-[#E33D2B]  w-8 h-1.5"></span>
                                            <span class="inline-block bg-[#E33D2B]  w-8 h-1.5"></span>
                                            <span class="inline-block bg-[#E33D2B]  w-8 h-1.5"></span>
                                            <span class="inline-block bg-[#E33D2B] rounded-tr-sm rounded-br-sm w-8 h-1.5"></span>
                                        </span>
                                    </span>
                                </div>
                            </div>
                            <Input type="text" class="text-base-50 mt-1.5" readonly
                                value="everest-base-camp-trek-see-the-majestic-mt-everest-7-days" />
                            <p class="text-base-70 mt-1.5 text-[0.812rem]">This is the unique URL of this page, displayed below the
                                post
                                title in the search results.</p>
                        </div>
                        <div class="bg-primary-10 px-6 py-4 rounded-lg mt-4 ">
                            <div class="flex items-center justify-between">
                                <label class="font-medium text-sm" for="">Description</label>
                                <div class="flex items-center">
                                    <span class="text-base-70 font-medium  text-sm">133 / 160 (807px / 920px)</span>
                                    <span class="inline-block ml-4 relative overflow-hidden">
                                        <span class="space-x-0.5 w-[168px]">
                                            <span
                                                class="inline-block bg-[#CCD4DD] rounded-tl-sm whitespace-nowrap rounded-bl-sm w-8 h-1.5"></span>
                                            <span class="inline-block bg-[#CCD4DD]  w-8 h-1.5"></span>
                                            <span class="inline-block bg-[#CCD4DD]  w-8 h-1.5"></span>
                                            <span class="inline-block bg-[#CCD4DD]  w-8 h-1.5"></span>
                                            <span class="inline-block bg-[#CCD4DD] rounded-tr-sm rounded-br-sm w-8 h-1.5"></span>
                                        </span>
                                        <span
                                            class="space-x-0.5 absolute top-0 left-0 inline-block  whitespace-nowrap overflow-hidden "
                                            style="width: 90%;">
                                            <span
                                                class="inline-block bg-[linear-gradient(to_right,#E33E2B_0%,#F06818_100%)] rounded-tl-sm rounded-bl-sm w-8 h-1.5"></span>
                                            <span
                                                class="inline-block bg-[linear-gradient(to_right,#F16B17_0%,#F1A104_100%)]  w-8 h-1.5"></span>
                                            <span
                                                class="inline-block bg-[linear-gradient(to_right,#F1A404_0%,#D9B507_100%)]  w-8 h-1.5"></span>
                                            <span
                                                class="inline-block bg-[linear-gradient(to_right,#D4B509_0%,#7BB02C_100%)]  w-8 h-1.5"></span>
                                            <span
                                                class="inline-block bg-[linear-gradient(to_right,#76AE2E_0%,#2DA24C_100%)] rounded-tr-sm rounded-br-sm w-8 h-1.5"></span>
                                        </span>
                                    </span>
                                </div>
                            </div>
                            <textarea placeholder="Title here"
                                class="mt-1.5 w-full border border-base-30 text-sm rounded-lg shadow-1 py-2.5 px-4"
                                v-autoResize></textarea>
                            <p class="text-base-70  text-[0.812rem]">This is what will appear as the description when this
                                post
                                shows up in the search results.</p>
                        </div>
                        <Button class="py-[7px] px-6 mt-6">
                            Save
                        </Button>
                    </div>
                    <!-- social -->
                    <div class="" v-if="item.label === 'Social'">
                        <div class="p-1 rounded-lg inline-block bg-base-10 space-x-1">
                            <span class="inline-block">
                                <input type="radio" name="" id="" class="hidden peer" value="Facebook">
                                <label for=""
                                    class="inline-flex gap-2 py-2 rounded-md cursor-pointer  text-sm font-semibold peer-checked:bg-white peer-checked:text-primary-500 peer-checked:shadow-8 hover:text-primary-500 hover:shadow-8 hover:bg-white transition-all duration-300 ease-in-out px-12">
                                    <span>
                                        <FacebookSvg />
                                    </span> Facebook </label>
                            </span>
                            <span class="inline-block">
                                <input type="radio" name="" id="" class="hidden peer" value=" Twitter">
                                <label for="y1gpo8nldgn"
                                    class="inline-flex gap-2 py-2 rounded-md cursor-pointer text-sm font-semibold peer-checked:bg-white peer-checked:text-primary-500 peer-checked:shadow-8 hover:text-primary-500 hover:shadow-8 hover:bg-white transition-all duration-300 ease-in-out px-12">
                                    <span>
                                        <TwitterSvg />
                                    </span> Twitter </label>
                            </span>

                        </div>
                        <figure class="mt-6">
                            <img src="https://img.freepik.com/premium-photo/fackbook-post-screen-design-facebook-reactions_41204-3159.jpg?w=1380"
                                alt="">
                        </figure>

                        <div class="bg-[#FFF5EB] border border-[#E3B98E] py-3 px-4  rounded-md mt-6">
                            <div class="space-y-1  text-center font-medium text-[#F79009]">
                                <label>

                                    Customize the title, description and images of your post used while sharing on Facebook and
                                    Twitter.
                                </label>
                                <router-link class=" text-inherit  underline-offset-4 hover:underline-offset-[6px] underline"
                                    to="/">Read More</router-link>
                            </div>
                        </div>
                        <div class="mt-6">
                            <div class="rounded-lg p-4 cursor-pointer text-center border border-base-30 w-full">
                                <span class="inline-block text-center text-primary-100">
                                    <UploadSvg />
                                </span>
                                <p class="text-sm">
                                    <span class="font-semibold text-primary-100">Open Image Gallery</span>
                                </p>
                            </div>
                            <div class="grid tablet-md:grid-cols-6 mt-4 gap-2">
                                <div class="w-[82px] group h-[58px] mx-auto relative">
                                    <img class="rounded-md w-full h-full object-cover"
                                        src="https://img.freepik.com/free-photo/painting-representing-krishna_23-2151073080.jpg?t=st=1708489222~exp=1708492822~hmac=fb211c2877f5f86b2b684b1ef18c918ac2f9a8165bbbc992b2b9d7fc775b24d3&w=1380" />
                                    <button type="button"
                                        class="bg-white absolute opacity-0 group-hover:opacity-100 top-2/4 left-2/4 -translate-x-2/4 -translate-y-2/4 w-8 h-8 rounded-full flex items-center justify-center text-base-50 hover:text-alert-red">
                                        <DeleteSvg />
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="bg-primary-10 p-6 rounded-lg mt-6 ">
                            <label for="" class="font-medium text-sm">Title</label>
                            <Input type="text" placeholder="Everest Base Camp Trek: See The Majestic Mt. Everest - 7 Days" />
                        </div>
                        <div class="bg-primary-10 p-6 rounded-lg mt-6 ">

                            <label class="font-medium text-sm" for="">Description</label>
                            <textarea placeholder="Title here"
                                class="mt-1.5 w-full border border-base-30 text-sm rounded-lg shadow-1 py-2.5 px-4"
                                v-autoResize></textarea>

                        </div>
                        <Button class="py-[7px] px-6 mt-6">
                            Save
                        </Button>
                    </div>
                    <!-- advance -->
                    <div class="" v-if="item.label === 'Advanced'">
                        <h4 class="text-lg font-semibold">ROBOTS META</h4>
                        <div class="grid grid-cols-3 gap-4 mt-6">
                            <div class="flex items-center gap-1.5 ">
                                <CheckBox label="Index" name="Index" />
                                <span class="inline-block text-base-50 group relative cursor-pointer">
                                    <HelpToolSvg />
                                    <ToolTip>Enable clear navigation paths for users by setting up and customizing breadcrumb trails
                                    </ToolTip>
                                </span>
                            </div>
                            <div class="flex items-center gap-1.5 ">
                                <CheckBox label="No Index" name="No Index" />
                                <span class="inline-block text-base-50 group relative cursor-pointer">
                                    <HelpToolSvg />
                                    <ToolTip>Enable clear navigation paths for users by setting up and customizing breadcrumb trails
                                    </ToolTip>
                                </span>
                            </div>
                            <div class="flex items-center gap-1.5 ">
                                <CheckBox label="No Follow" name="No Follow" />
                                <span class="inline-block text-base-50 group relative cursor-pointer">
                                    <HelpToolSvg />
                                    <ToolTip>Enable clear navigation paths for users by setting up and customizing breadcrumb trails
                                    </ToolTip>
                                </span>
                            </div>
                            <div class="flex items-center gap-1.5 ">
                                <CheckBox label="No Archive" name="No Archive" />
                                <span class="inline-block text-base-50 group relative cursor-pointer">
                                    <HelpToolSvg />
                                    <ToolTip>Enable clear navigation paths for users by setting up and customizing breadcrumb trails
                                    </ToolTip>
                                </span>
                            </div>
                            <div class="flex items-center gap-1.5 ">
                                <CheckBox label="No Image Index" name="No Image Index" />
                                <span class="inline-block text-base-50 group relative cursor-pointer">
                                    <HelpToolSvg />
                                    <ToolTip>Enable clear navigation paths for users by setting up and customizing breadcrumb trails
                                    </ToolTip>
                                </span>
                            </div>
                            <div class="flex items-center gap-1.5 ">
                                <CheckBox label="No Snippet" name="No Snippet" />
                                <span class="inline-block text-base-50 group relative cursor-pointer">
                                    <HelpToolSvg />
                                    <ToolTip>Enable clear navigation paths for users by setting up and customizing breadcrumb trails
                                    </ToolTip>
                                </span>
                            </div>


                        </div>
                        <div class="border-b border-base-30 my-6"></div>
                        <div class="">
                            <label for="" class="font-semibold text-lg">Canonical URL
                                <span class="inline-block text-base-50 group relative cursor-pointer">
                                    <HelpToolSvg />
                                    <ToolTip>Enable clear navigation paths for users by setting up and customizing breadcrumb trails
                                    </ToolTip>
                                </span>
                            </label>
                            <Input type="text" class="mt-6"
                                placeholder="https://travelsaas.e.saas.com/everest-base-camp-trek-see-the-majestic-mt-everest-7-days" />
                        </div>
                    </div>
                </div>
            </div>
            </template>
        </Transition>
    </Modal>
</template>
<style>.bg-custom {
    background: linear-gradient(to right, #E33E2B 0%, #F06818 18%, #fff 19%, #fff 19%, #F16B17 20%, #F1A104 38%, #fff 39%, #fff 39%, #F1A404 40%, #D9B507 58%, #fff 59%, #fff 59%, #D4B509 60%, #7BB02C 78%, #fff 79%, #fff 79%, #76AE2E 80%, #2DA24C 100%);
}
.popup-enter-active, .popup-leave-active {

  transition: all .2s cubic-bezier(0.5,0,0,1.25),opacity .15s ease-out;
  
}
.popup-enter, .popup-leave-to {
  opacity: 0;
  transform: scale(0.1) ;

}
</style>
