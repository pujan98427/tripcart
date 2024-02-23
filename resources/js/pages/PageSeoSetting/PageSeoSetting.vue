<script lang="ts" setup>
import Modal from '@/components/Modal.vue';
import FacebookSvg from '@/svgs/FacebookSvg.vue';
import UploadSvg from '@/svgs/UploadSvg.vue';
import HelpToolSvg from '@/svgs/HelpToolSvg.vue';
import ToolTip from '@/components/ToolTip.vue';
import TwitterSvg from '@/svgs/TwitterSvg.vue';
import Input from '@/components/Input.vue';
import Button from '@/components/Button.vue';
import CheckBox from '@/components/CheckBox.vue';
import { computed, onMounted, ref } from 'vue';
import axios, { AxiosError, AxiosResponse } from 'axios';
import { createToaster } from '@/toast';
import { integer } from '@vuelidate/validators';
import { formatDate } from '@vueuse/core';
const facebookOn = ref(true);
const twitterOn = ref(false);
let pageDescription = '';
const toast = createToaster();
const navigation = ref([
    { label: 'General', href: '#', current: true },
    { label: 'Social', href: '#', current: false },
    { label: 'Advanced', href: '#', current: false }
]);

const props = defineProps({
    pageId: {
        type: Number,
        required: true
    },
    pageType: {
        type: String,
        required: true
    },
    title: {
        type: String,
        default: null
    },
    slug: {
        type: String,
        default: null
    },
    description: {
        type: String,
        default: null
    }
});

interface FormDataInterface {
    title: string;
    description: string;
    index: boolean;
    no_index: boolean;
    no_follow: boolean;
    no_archive: boolean;
    no_image_index: boolean;
    no_snippet: boolean;
}

interface ValidationErrorsInterface {
    title: Array<string>;
    description: Array<string>;
}

const formData = ref<FormDataInterface>({
    title: null,
    description: null,
    index: false,
    no_index: false,
    no_follow: false,
    no_archive: false,
    no_image_index: false,
    no_snippet: false
});

const validationErrors = ref<ValidationErrorsInterface>({
    title: [],
    description: []
});
const title = 's dfsd fsd f';

const generalTitleCount = computed<integer>(() => {
    return (formData.value.title !== null) ? formData.value.title.length : 0;
});

const generalPermalinkCount = computed<integer>(() => {
    return (props.slug !== null) ? props.slug.length : 0;
});

const generalDescriptionCount = computed<integer>(() => {
    return (formData.value.description !== null) ? formData.value.description.length : 0;
});

onMounted(() => {
    fetchSeoSetting();
});

const fetchSeoSetting = (): void => {
    axios
        .get(`/api/v1/page-seo-settings/${props.pageId}/${props.pageType}`)
        .then((response: AxiosResponse) => {
            if (!response.data.data) {
                if (props.description && props.description.blocks) {
                    props.description.blocks.forEach(function(block) {
                        const text = block.data.text.replace(/(<([^>]+)>)/gi, '');
                        pageDescription += text.replace(/&nbsp;/g, '') + ' ';
                    });
                }

                formData.value.description = pageDescription;
                formData.value.title = '{title} {sep} ' + props.title;
            } else {
                formData.value = response.data.data;
            }
        })
        .catch((error: AxiosError) => {
            toast.error(error.response.data.message);
        });
};

const saveGeneralSeoSetting = (): void => {
    let generalFormData = {};
    generalFormData.seoable_id = props.pageId;
    generalFormData.seoable_type = props.pageType;
    generalFormData.title = formData.value.title;
    generalFormData.description = formData.value.description;

    axios
        .post(`/api/v1/page-seo-settings`, { ...generalFormData })
        .then((response: AxiosResponse) => {
            toast.success(response.data.message);
            validationErrors.value = {};
        })
        .catch((error: AxiosError) => {
            if (error.response?.status === 422) {
                toast.error('Please, validate your data before saving');
                validationErrors.value = error.response.data.errors;
            }
            toast.error(error.response.data.message);
        });
};

const saveAdvancedSeoSetting = (): void => {
    let advancedFormData = {};
    advancedFormData.seoable_id = props.pageId;
    advancedFormData.seoable_type = props.pageType;
    advancedFormData.index = formData.value.index;
    advancedFormData.no_index = formData.value.no_index;
    advancedFormData.no_follow = formData.value.no_follow;
    advancedFormData.no_archive = formData.value.no_archive;
    advancedFormData.no_image_index = formData.value.no_image_index;
    advancedFormData.no_snippet = formData.value.no_snippet;
    console.log('advancedFormData', advancedFormData);

    axios
        .post(`/api/v1/page-seo-settings`, { ...advancedFormData })
        .then((response: AxiosResponse) => {
            toast.success(response.data.message);
            validationErrors.value = {};
        })
        .catch((error: AxiosError) => {
            if (error.response?.status === 422) {
                toast.error('Please, validate your data before saving');
                validationErrors.value = error.response.data.errors;
            }
        });
};

function toggleHandler(index) {
    navigation.value.forEach((item) => {
        item.current = false;
    });
    navigation.value[index].current = true;
}

const emits = defineEmits(['closeModal']);

function closeModal() {
    emits('closeModal');
}
const selectedOption = ref('Facebook');

function handleOptionChange(event) {
  selectedOption.value = event.target.value;
}


</script>
<template>
    <Modal :max-height="'max-height-auto'" title="SEO Setting" @close-modal="closeModal">
        <div class="border-b border-base-30 mt-4 mb-6"></div>
        <!-- toogle button -->
        <div class="border-b border-base-30 mb-6">
            <nav aria-label="Tabs" class="-mb-px flex space-x-5">
                <button
                    v-for="(item, index) in navigation" :key="item.label"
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
                    <div v-for="(item, index) in navigation" v-show="item.current" :key="index">
                        <!-- general -->
                        <div v-if="item.label === 'General'" class="">
                            <form @submit.prevent="saveGeneralSeoSetting">
                                <p class="text-base-90 text-[0.812rem]">
                                    https://travelsaas.e.saas.com/everest-base-camp-trek:-see-the-majestic-mt...</p>
                                <h3 class="text-xl text-primary-100 mt-2">Everest Base Camp Trek: See the Majestic Mt.
                                    Everest - 7
                                    Days</h3>
                                <p class="text-base-90 text-[0.812rem] mt-3">Travel is the movement of people between
                                    relatively
                                    distant
                                    geographical locations, and
                                    can involve travel by foot, bicycle, automobile, train, boat, bus, airplane, or
                                    other
                                    means...</p>
                                <div class="bg-primary-10 px-6 py-4 rounded-lg mt-6 ">
                                    <div class="flex items-center justify-between">
                                        <label class="font-medium text-sm" for="">Title</label>
                                        <div class="flex items-center">
                                            <span class="text-base-70 text-sm font-medium">{{ generalTitleCount
                                                }} / 60 </span>
                                            <span class="inline-block ml-4 relative overflow-hidden">
                                        <span class="space-x-0.5 w-[168px]">
                                            <span
                                                class="inline-block bg-[#CCD4DD] rounded-tl-sm whitespace-nowrap rounded-bl-sm w-8 h-1.5"></span>
                                            <span class="inline-block bg-[#CCD4DD]  w-8 h-1.5"></span>
                                            <span class="inline-block bg-[#CCD4DD]  w-8 h-1.5"></span>
                                            <span class="inline-block bg-[#CCD4DD]  w-8 h-1.5"></span>
                                            <span
                                                class="inline-block bg-[#CCD4DD] rounded-tr-sm rounded-br-sm w-8 h-1.5"></span>
                                        </span>
                                        <span
                                            class="space-x-0.5 absolute top-0 left-0 inline-block  whitespace-nowrap overflow-hidden"
                                            style="width: 90%;">
                                            <span
                                                class="inline-block bg-[#E33D2B] rounded-tl-sm rounded-bl-sm w-8 h-1.5"></span>
                                            <span class="inline-block bg-[#E33D2B]  w-8 h-1.5"></span>
                                            <span class="inline-block bg-[#E33D2B]  w-8 h-1.5"></span>
                                            <span class="inline-block bg-[#E33D2B]  w-8 h-1.5"></span>
                                            <span
                                                class="inline-block bg-[#E33D2B] rounded-tr-sm rounded-br-sm w-8 h-1.5"></span>
                                        </span>
                                    </span>
                                        </div>
                                    </div>

                                    <!-- <Input
                                        v-model="formData.title" class="text-base-50 mt-1.5"
                                        type="text" /> -->
                                        <select class="sass-ui mt-1.5 text-sm border-2 border-base-30 pl-4 py-2.5 pr-8  rounded w-full  block ">
                                            <option value="" v-for="items in 5">Everest Base Camp Trek: See The Majestic Mt. Everest - 7 Days</option>
                                        
                                    
                                   
                                </select>  
                                    <p class="text-base-70 text-[0.812rem] mt-1.5">This is what will appear in the first
                                        line when
                                        this post
                                        shows up in the search results.</p>
                                </div>
                                <div class="bg-primary-10 px-6 py-4 rounded-lg mt-4 ">
                                    <div class="flex items-center justify-between">
                                        <label class="font-medium text-sm" for="">Permalink</label>
                                        <div class="flex items-center">
                                            <span class="text-base-70  text-sm font-medium">{{ generalPermalinkCount }} / 75</span>
                                            <span class="inline-block ml-4 relative overflow-hidden">
                                        <span class="space-x-0.5 w-[168px]">
                                            <span
                                                class="inline-block bg-[#CCD4DD] rounded-tl-sm whitespace-nowrap rounded-bl-sm w-8 h-1.5"></span>
                                            <span class="inline-block bg-[#CCD4DD]  w-8 h-1.5"></span>
                                            <span class="inline-block bg-[#CCD4DD]  w-8 h-1.5"></span>
                                            <span class="inline-block bg-[#CCD4DD]  w-8 h-1.5"></span>
                                            <span
                                                class="inline-block bg-[#CCD4DD] rounded-tr-sm rounded-br-sm w-8 h-1.5"></span>
                                        </span>
                                        <span
                                            class="space-x-0.5 absolute top-0 left-0 inline-block  whitespace-nowrap overflow-hidden"
                                            style="width: 90%;">
                                            <span
                                                class="inline-block bg-[#E33D2B] rounded-tl-sm rounded-bl-sm w-8 h-1.5"></span>
                                            <span class="inline-block bg-[#E33D2B]  w-8 h-1.5"></span>
                                            <span class="inline-block bg-[#E33D2B]  w-8 h-1.5"></span>
                                            <span class="inline-block bg-[#E33D2B]  w-8 h-1.5"></span>
                                            <span
                                                class="inline-block bg-[#E33D2B] rounded-tr-sm rounded-br-sm w-8 h-1.5"></span>
                                        </span>
                                    </span>
                                        </div>
                                    </div>
                                    <Input
                                        :value="props.slug" class="text-base-50 mt-1.5" readonly
                                        type="text" />
                                    <p class="text-base-70 mt-1.5 text-[0.812rem]">This is the unique URL of this page,
                                        displayed
                                        below the
                                        post
                                        title in the search results.</p>
                                </div>
                                <div class="bg-primary-10 px-6 py-4 rounded-lg mt-4 ">
                                    <div class="flex items-center justify-between">
                                        <label class="font-medium text-sm" for="">Description</label>
                                        <div class="flex items-center">
                                            <span
                                                class="text-base-70 font-medium  text-sm">{{ generalDescriptionCount }} / 1000 </span>
                                            <span class="inline-block ml-4 relative overflow-hidden">
                                        <span class="space-x-0.5 w-[168px]">
                                            <span
                                                class="inline-block bg-[#CCD4DD] rounded-tl-sm whitespace-nowrap rounded-bl-sm w-8 h-1.5"></span>
                                            <span class="inline-block bg-[#CCD4DD]  w-8 h-1.5"></span>
                                            <span class="inline-block bg-[#CCD4DD]  w-8 h-1.5"></span>
                                            <span class="inline-block bg-[#CCD4DD]  w-8 h-1.5"></span>
                                            <span
                                                class="inline-block bg-[#CCD4DD] rounded-tr-sm rounded-br-sm w-8 h-1.5"></span>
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
                                    <textarea
                                        v-model="formData.description"
                                        v-autoResize
                                        class="mt-1.5 w-full border border-base-30 text-sm rounded-lg shadow-1 py-2.5 px-4"
                                        placeholder="Description here"
                                    >

                                </textarea>
                                    <p class="text-base-70  text-[0.812rem]">This is what will appear as the description
                                        when this
                                        post
                                        shows up in the search results.</p>
                                </div>
                                <Button class="py-[7px] px-6 mt-6" type="submit">
                                    Save
                                </Button>
                            </form>
                        </div>

                        <!-- social -->
                        <div v-if="item.label === 'Social'" class="">
                            <div class="p-1 rounded-lg inline-block bg-base-10 space-x-1">
                            <span class="inline-block">
                                <input id="facebook_toggle" class="hidden peer" name="" type="radio" v-model="selectedOption" value="Facebook"  >
                                <label
                                    class="inline-flex gap-2 py-2 rounded-md cursor-pointer  text-sm font-semibold peer-checked:bg-white peer-checked:text-primary-500 peer-checked:shadow-8 hover:text-primary-500 hover:shadow-8 hover:bg-white transition-all duration-300 ease-in-out px-12"
                                    for="facebook_toggle">
                                    <span>
                                        <FacebookSvg />
                                    </span> Facebook </label>
                            </span>
                                <span class="inline-block">
                                <input id="twitter_toggle" class="hidden peer" name="" type="radio"  @change="handleOptionChange" v-model="selectedOption" value="Twitter">
                                <label
                                    class="inline-flex gap-2 py-2 rounded-md cursor-pointer text-sm font-semibold peer-checked:bg-white peer-checked:text-primary-500 peer-checked:shadow-8 hover:text-primary-500 hover:shadow-8 hover:bg-white transition-all duration-300 ease-in-out px-12"
                                    for="twitter_toggle">
                                    <span>
                                        <TwitterSvg />
                                    </span> Twitter </label>
                            </span>

                            </div>
                            <!-- facebook -->
                            <div v-if="selectedOption === 'Facebook'" >
                                <div class="border border-base-30 rounded-lg mt-6">
                                    <div class="flex  items-center gap-4 p-6">
                                        <figure>
                                            <img
                                                alt=""
                                                class="rounded-full w-16 h-16 "
                                                src="https://img.freepik.com/premium-photo/fackbook-post-screen-design-facebook-reactions_41204-3159.jpg?w=1380">
                                        </figure>
                                        <div>
                                            <h4 class="text-xl">Elena Santiago
                                
                                            </h4>
                                            <span class="text-base-70">
                                                2 hrs
                                            </span>
                                        </div>
                                    </div>
                                    <figure >
                                        <img
                                            alt=""
                                            src="https://img.freepik.com/premium-photo/fackbook-post-screen-design-facebook-reactions_41204-3159.jpg?w=1380">
                                    </figure>
                                    <div class=" p-6">
                                            <router-link class="text-lg block hover:text-primary-100" to="/">
                                                https://pujan.codewingproducts.com/trip/trip-title/
                                            </router-link>
                                            <h4 class="text-3xl mt-1">Everest Base Camp Trek: See The Majestic Mt. Everest - 7 Days
                                
                                            </h4>
                                            <p class="mt-1 text-lg">Travel is the movement of people between relatively distant geographical locations, and can involve travel by foot, bicycle, automobile, train, boat, bus, airplane...</p>
                                
                                    </div>
                                </div>
                                <div class="bg-[#FFF5EB] border border-[#E3B98E] py-3 px-4  rounded-md mt-6">
                                    <div class="space-y-1  text-center font-medium text-[#F79009]">
                                        <label>
                                            Customize the title, description and images of your post used while sharing on
                                            Facebook
                                            and
                                            Twitter.
                                        </label>
                                        <router-link
                                            class=" text-inherit  underline-offset-4 hover:underline-offset-[6px] underline"
                                            to="/">Read More
                                        </router-link>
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
                                </div>
                                <div class="bg-primary-10 p-6 rounded-lg mt-6 ">
                                    <label class="font-medium text-sm" for="">Title</label>
                                    <Input
                                        placeholder="Everest Base Camp Trek: See The Majestic Mt. Everest - 7 Days"
                                        type="text" />
                                </div>
                                <div class="bg-primary-10 p-6 rounded-lg mt-6 ">
                                    <label class="font-medium text-sm" for="">Description</label>
                                    <textarea
                                        class="mt-1.5 w-full border border-base-30 text-sm rounded-lg shadow-1  min-h-[92px] py-2.5 px-4"
                                        placeholder="Title here"></textarea>
                                </div>
                                <Button class="py-[7px] px-6 mt-6">
                                    Save
                                </Button>
                            </div>

                              <!-- twitter -->
                              <div v-if="selectedOption === 'Twitter'">
                                <div class="border border-base-30 rounded-lg mt-6">
                                    <div class="flex  items-center gap-4 p-6">
                                        <figure>
                                            <img
                                                alt=""
                                                class="rounded-full w-16 h-16 "
                                                src="https://img.freepik.com/premium-photo/fackbook-post-screen-design-facebook-reactions_41204-3159.jpg?w=1380">
                                        </figure>
                                        <div>
                                            <h4 class="text-xl">Elena Santiago
                                
                                            </h4>
                                            <span class="text-base-70">
                                                2 hrs
                                            </span>
                                        </div>
                                    </div>
                                    <figure >
                                        <img
                                            alt=""
                                            src="https://img.freepik.com/premium-photo/fackbook-post-screen-design-facebook-reactions_41204-3159.jpg?w=1380">
                                    </figure>
                                    <div class=" p-6">
                                            <router-link class="text-lg block hover:text-primary-100" to="/">
                                                https://pujan.codewingproducts.com/trip/trip-title/
                                            </router-link>
                                            <h4 class="text-3xl mt-1">Everest Base Camp Trek: See The Majestic Mt. Everest - 7 Days
                                
                                            </h4>
                                            <p class="mt-1 text-lg">Travel is the movement of people between relatively distant geographical locations, and can involve travel by foot, bicycle, automobile, train, boat, bus, airplane...</p>
                                
                                    </div>
                                </div>
                                <div class="bg-[#FFF5EB] border border-[#E3B98E] py-3 px-4  rounded-md mt-6">
                                    <div class="space-y-1  text-center font-medium text-[#F79009]">
                                        <label>
                                            Customize the title, description and images of your post used while sharing on
                                            Facebook
                                            and
                                            Twitter.
                                        </label>
                                        <router-link
                                            class=" text-inherit  underline-offset-4 hover:underline-offset-[6px] underline"
                                            to="/">Read More
                                        </router-link>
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
                                </div>
                                <div class="bg-primary-10 p-6 rounded-lg mt-6 ">
                                    <label class="font-medium text-sm" for="">Title</label>
                                    <Input
                                        placeholder="Everest Base Camp Trek: See The Majestic Mt. Everest - 7 Days"
                                        type="text" />
                                </div>
                                <div class="bg-primary-10 p-6 rounded-lg mt-6 ">
                                    <label class="font-medium text-sm" for="">Description</label>
                                    <textarea
                                        class="mt-1.5 w-full border border-base-30 text-sm rounded-lg shadow-1  min-h-[92px] py-2.5 px-4"
                                        placeholder="Title here"></textarea>
                                </div>
                                <Button class="py-[7px] px-6 mt-6">
                                    Save
                                </Button>
                            </div>
                        </div>
                        <!-- advance -->
                        <div v-if="item.label === 'Advanced'" class="">
                            <form @submit.prevent="saveAdvancedSeoSetting">
                                <h4 class="text-lg font-semibold">ROBOTS META</h4>
                                <div class="grid grid-cols-3 gap-4 mt-6">
                                    <div class="flex items-center gap-1.5 ">
                                        <div class="inline-flex items-center">
                                            <span class="inline-flex items-center">
                                                <input
                                                    id="checkboxIndex"
                                                    v-model="formData.index"
                                                    class="hidden simple-checkbox"
                                                    type="checkbox"
                                                    value="true"
                                                />
                                                <label
                                                    class="rounded-md border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                    for="checkboxIndex"></label>
                                            </span>
                                            <label
                                                class="text-base-100 ml-3 font-medium text-sm cursor-pointer"
                                                for="checkboxIndex"
                                            >
                                                Index
                                            </label>
                                        </div>
                                        <span class="inline-block text-base-50 group relative cursor-pointer">
                                        <HelpToolSvg />
                                        <ToolTip>Enable clear navigation paths for users by setting up and customizing breadcrumb trails
                                        </ToolTip>
                                    </span>
                                    </div>
                                    <div class="flex items-center gap-1.5 ">
                                        <div class="inline-flex items-center">
                                        <span class="inline-flex items-center">
                                            <input
                                                id="checkboxNoIndex"
                                                v-model="formData.no_index"
                                                class="hidden simple-checkbox"
                                                type="checkbox"
                                            />
                                            <label
                                                class="rounded-md border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                for="checkboxNoIndex"></label>
                                        </span>
                                            <label
                                                class="text-base-100 ml-3 font-medium text-sm cursor-pointer"
                                                for="checkboxNoIndex"
                                            >
                                                No Index
                                            </label>
                                        </div>
                                        <span class="inline-block text-base-50 group relative cursor-pointer">
                                        <HelpToolSvg />
                                        <ToolTip>Enable clear navigation paths for users by setting up and customizing breadcrumb trails
                                        </ToolTip>
                                    </span>
                                    </div>
                                    <div class="flex items-center gap-1.5 ">
                                        <div class="inline-flex items-center">
                                        <span class="inline-flex items-center">
                                            <input
                                                id="checkboxNoFollow"
                                                v-model="formData.no_follow"
                                                class="hidden simple-checkbox"
                                                type="checkbox"
                                            />
                                            <label
                                                class="rounded-md border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                for="checkboxNoFollow"></label>
                                        </span>
                                            <label
                                                class="text-base-100 ml-3 font-medium text-sm cursor-pointer"
                                                for="checkboxNoFollow"
                                            >
                                                No Follow
                                            </label>
                                        </div>
                                        <span class="inline-block text-base-50 group relative cursor-pointer">
                                        <HelpToolSvg />
                                        <ToolTip>Enable clear navigation paths for users by setting up and customizing breadcrumb trails
                                        </ToolTip>
                                    </span>
                                    </div>
                                    <div class="flex items-center gap-1.5 ">
                                        <div class="inline-flex items-center">
                                        <span class="inline-flex items-center">
                                            <input
                                                id="checkboxNoArchive"
                                                v-model="formData.no_archive"
                                                class="hidden simple-checkbox"
                                                type="checkbox"
                                            />
                                            <label
                                                class="rounded-md border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                for="checkboxNoArchive"></label>
                                        </span>
                                            <label
                                                class="text-base-100 ml-3 font-medium text-sm cursor-pointer"
                                                for="checkboxNoArchive"
                                            >
                                                No Archive
                                            </label>
                                        </div>
                                        <span class="inline-block text-base-50 group relative cursor-pointer">
                                        <HelpToolSvg />
                                        <ToolTip>Enable clear navigation paths for users by setting up and customizing breadcrumb trails
                                        </ToolTip>
                                    </span>
                                    </div>
                                    <div class="flex items-center gap-1.5 ">
                                        <div class="inline-flex items-center">
                                        <span class="inline-flex items-center">
                                            <input
                                                id="checkboxNoImageIndex"
                                                v-model="formData.no_image_index"
                                                class="hidden simple-checkbox"
                                                type="checkbox"
                                            />
                                            <label
                                                class="rounded-md border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                for="checkboxNoImageIndex"></label>
                                        </span>
                                            <label
                                                class="text-base-100 ml-3 font-medium text-sm cursor-pointer"
                                                for="checkboxNoImageIndex"
                                            >
                                                No Image Index
                                            </label>
                                        </div>
                                        <span class="inline-block text-base-50 group relative cursor-pointer">
                                        <HelpToolSvg />
                                        <ToolTip>Enable clear navigation paths for users by setting up and customizing breadcrumb trails
                                        </ToolTip>
                                    </span>
                                    </div>
                                    <div class="flex items-center gap-1.5 ">
                                        <div class="inline-flex items-center">
                                        <span class="inline-flex items-center">
                                            <input
                                                id="checkboxNoSnippet"
                                                v-model="formData.no_snippet"
                                                class="hidden simple-checkbox"
                                                type="checkbox"
                                            />
                                            <label
                                                class="rounded-md border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                for="checkboxNoSnippet"></label>
                                        </span>
                                            <label
                                                class="text-base-100 ml-3 font-medium text-sm cursor-pointer"
                                                for="checkboxNoSnippet"
                                            >
                                                No Snippet
                                            </label>
                                        </div>
                                        <span class="inline-block text-base-50 group relative cursor-pointer">
                                        <HelpToolSvg />
                                        <ToolTip>Enable clear navigation paths for users by setting up and customizing breadcrumb trails
                                        </ToolTip>
                                    </span>
                                    </div>
                                </div>
                                <div class="border-b border-base-30 my-6"></div>
                                <div class="">
                                    <label class="font-semibold text-lg" for="">Canonical URL
                                        <span class="inline-block text-base-50 group relative cursor-pointer">
                                    <HelpToolSvg />
                                    <ToolTip>Enable clear navigation paths for users by setting up and customizing breadcrumb trails
                                    </ToolTip>
                                </span>
                                    </label>
                                    <Input
                                        class="mt-6"
                                        placeholder="https://travelsaas.e.saas.com/everest-base-camp-trek-see-the-majestic-mt-everest-7-days"
                                        type="text" />
                                </div>
                                <Button class="py-[7px] px-6 mt-6" type="submit">
                                    Save
                                </Button>
                            </form>
                        </div>
                    </div>
                </div>
            </template>
        </Transition>
    </Modal>
</template>
