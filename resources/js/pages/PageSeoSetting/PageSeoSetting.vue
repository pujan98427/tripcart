<script lang="ts" setup>
import Modal from "@/components/Modal.vue";
import FacebookSvg from "@/svgs/FacebookSvg.vue";
import UploadSvg from "@/svgs/UploadSvg.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import ToolTip from "@/components/ToolTip.vue";
import TwitterSvg from "@/svgs/TwitterSvg.vue";
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
import { computed, onMounted, ref } from "vue";
import axios, { AxiosError, AxiosResponse } from "axios";
import { createToaster } from "@/toast";
import { integer } from "@vuelidate/validators";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import ValidationError from "@/components/ValidationError.vue";

let pageDescription = "";
const toast = createToaster();
const navigation = ref([
    { label: "General", href: "#", current: true },
    { label: "Social", href: "#", current: false },
    { label: "Advanced", href: "#", current: false },
]);

const props = defineProps({
    pageId: {
        type: Number,
        required: true,
    },
    pageType: {
        type: String,
        required: true,
    },
    title: {
        type: String,
        default: null,
    },
    slug: {
        type: String,
        default: null,
    },
    description: {
        type: String,
        default: null,
    },
    seoSelectedImage: {
        type: Object,
        default: null,
    },
    url: {
        type: String,
        default: null,
    },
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

interface SocialFormDataInterface {
    facebook: {
        id: number;
        type: string;
        title: string;
        description: string;
    };
    twitter: {
        id: number;
        type: string;
        title: string;
        description: string;
    };
}

interface ValidationErrorsInterface {
    title: Array<string>;
    description: Array<string>;
}

interface SocialValidationErrorsInterface {
    facebook: {
        title: Array<string>;
        description: Array<string>;
    };
    twitter: {
        title: Array<string>;
        description: Array<string>;
    };
}

const formData = ref<FormDataInterface>({
    title: null,
    description: null,
    index: true,
    no_index: false,
    no_follow: false,
    no_archive: false,
    no_image_index: false,
    no_snippet: false,
});

const validationErrors = ref<ValidationErrorsInterface>({
    title: [],
    description: [],
});

const socialValidationErrors = ref<SocialValidationErrorsInterface>({
    facebook: {
        title: [],
        description: [],
    },
    twitter: {
        title: [],
        description: [],
    },
});

const socialFormData = ref<SocialFormDataInterface>({
    facebook: {
        id: null,
        type: null,
        title: null,
        description: null,
    },
    twitter: {
        id: null,
        type: null,
        title: null,
        description: null,
    },
});

const generalTitleCount = computed<integer>(() => {
    return formData.value.title !== null ? formData.value.title.length : 0;
});

const generalPermalinkCount = computed<integer>(() => {
    return props.slug !== null ? props.slug.length : 0;
});

const generalDescriptionCount = computed<integer>(() => {
    return formData.value.description !== null
        ? formData.value.description.length
        : 0;
});

onMounted(() => {
    fetchSeoSetting();
});

const fetchSeoSetting = (): void => {
    axios
        .get(`/api/v1/page-seo-settings/${props.pageId}/${props.pageType}`)
        .then((response: AxiosResponse) => {
            if (!response.data.data) {
                pageDescription = "";
                if (props.description && props.description.blocks) {
                    props.description.blocks.forEach(function (block) {
                        if (block.data.text) {
                            const text = block.data.text.replace(
                                /(<([^>]+)>)/gi,
                                "",
                            );
                            pageDescription +=
                                text.replace(/&nbsp;/g, "") + " ";
                        }
                    });
                }
                formData.value.description = pageDescription;
                formData.value.title = props.title;
            } else {
                formData.value = response.data.data;
            }
        })
        .catch((error: AxiosError) => {
            toast.error(error.response.data.message);
        });
};

const fetchSocialSeoSetting = (): void => {
    const socialType = selectedOption.value.toLowerCase();
    axios
        .get(
            `/api/v1/page-social-seo-settings/${props.pageId}/${props.pageType}/${socialType}`,
        )
        .then((response: AxiosResponse) => {
            console.log(response);

            if (!response.data.data) {
                pageDescription = "";
                if (props.description && props.description.blocks) {
                    props.description.blocks.forEach(function (block) {
                        const text = block.data.text.replace(
                            /(<([^>]+)>)/gi,
                            "",
                        );
                        pageDescription += text.replace(/&nbsp;/g, "") + " ";
                    });
                }

                socialFormData.value[socialType].description = pageDescription;
                socialFormData.value[socialType].title = props.title;
            } else {
                socialFormData.value[socialType] = response.data.data;
                if (socialFormData.value[socialType].image) {
                    selectSeoImage(
                        {
                            id: socialFormData.value[socialType].image_id,
                            path: socialFormData.value[socialType].image,
                        },
                        selectedOption.value.toLowerCase(),
                    );
                }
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
    generalFormData.index = formData.value.index;

    axios
        .post(`/api/v1/page-seo-settings`, { ...generalFormData })
        .then((response: AxiosResponse) => {
            toast.success(response.data.message);
            validationErrors.value = {};
        })
        .catch((error: AxiosError) => {
            if (error.response?.status === 422) {
                toast.error("Please, validate your data before saving");
                validationErrors.value = error.response.data.errors;
            }
            toast.error(error.response.data.message);
        });
};

const saveAdvancedSeoSetting = (): void => {
    let advancedFormData = {};
    advancedFormData.seoable_id = props.pageId;
    advancedFormData.seoable_type = props.pageType;
    advancedFormData.title = formData.value.title;
    advancedFormData.index = formData.value.index;
    advancedFormData.no_index = formData.value.no_index;
    advancedFormData.no_follow = formData.value.no_follow;
    advancedFormData.no_archive = formData.value.no_archive;
    advancedFormData.no_image_index = formData.value.no_image_index;
    advancedFormData.no_snippet = formData.value.no_snippet;

    axios
        .post(`/api/v1/page-seo-settings`, { ...advancedFormData })
        .then((response: AxiosResponse) => {
            toast.success(response.data.message);
            validationErrors.value = {};
        })
        .catch((error: AxiosError) => {
            if (error.response?.status === 422) {
                toast.error("Please, validate your data before saving");
                validationErrors.value = error.response.data.errors;
            }
        });
};

const saveSocialSeoSetting = (): void => {
    const socialType = selectedOption.value.toLowerCase();
    let socialData = {};
    socialData.seoable_id = props.pageId;
    socialData.seoable_type = props.pageType;
    socialData.type = socialType;
    socialData.title = socialFormData.value[socialType].title;
    socialData.description = socialFormData.value[socialType].description;
    if (props.seoSelectedImage[socialType]) {
        socialData.gallery_id = props.seoSelectedImage[socialType].id;
    }

    axios
        .post(`/api/v1/page-social-seo-settings`, { ...socialData })
        .then((response: AxiosResponse) => {
            toast.success(response.data.message);
            socialValidationErrors.value[socialType] = {};
        })
        .catch((error: AxiosError) => {
            if (error.response?.status === 422) {
                toast.error("Please, validate your data before saving");
                socialValidationErrors.value[socialType] =
                    error.response.data.errors;
            }
            toast.error(error.response.data.message);
        });
};

const removeSocialImage = (socialId: number) => {
    const socialType = selectedOption.value.toLowerCase();
    if (!socialFormData.value[socialType].image) {
        removeSeoSelectedImage();
        toast.success("Image removed successfully");
        return;
    }

    axios
        .delete(`/api/v1/page-social-seo-settings/${socialId}`)
        .then((response: AxiosResponse) => {
            toast.success(response.data.message);
            removeSeoSelectedImage();
        })
        .catch((error) => {
            toast.error("Unable to delete image");
        });
};

function toggleHandler(index) {
    navigation.value.forEach((item) => {
        item.current = false;
    });
    navigation.value[index].current = true;
    if (navigation.value[index].label === "Social") {
        fetchSocialSeoSetting();
    }
}

const emits = defineEmits([
    "closeModal",
    "openSeoGallery",
    "removeSeoSelectedImage",
    "selectSeoImage",
]);

function closeModal() {
    emits("closeModal");
}

function openSeoGallery() {
    emits("openSeoGallery", selectedOption.value.toLowerCase());
}

const selectedOption: Ref<UnwrapRef<string>> = ref("Facebook");

function handleOptionChange(event) {
    selectedOption.value = event.target.value;
    fetchSocialSeoSetting();
}

const removeSeoSelectedImage = () => {
    const socialType = selectedOption.value.toLowerCase();

    emits("removeSeoSelectedImage", socialType);
};

const selectSeoImage = (image, socialType) => {
    emits("selectSeoImage", image, socialType);
};
const changeNoIndex = (): void => {
    if (formData.value.no_index == true) {
        formData.value.index = false;
    }
};
const changeIndex = (): void => {
    if (formData.value.index == true) {
        formData.value.no_index = false;
    }
};
const calculatePercentage = (value, total) =>
    ((value / total) * 100).toFixed(0);
const titlePercentage = computed(() =>
    calculatePercentage(generalTitleCount.value, 60),
);
const permalinkPercentage = computed(() =>
    calculatePercentage(generalPermalinkCount.value, 75),
);
const generalDescriptionPercentage = computed(() =>
    calculatePercentage(generalDescriptionCount.value, 1000),
);
</script>
<template>
    <Modal
        :max-height="'max-height-auto'"
        title="SEO Setting"
        @close-modal="closeModal"
    >
        <div class="border-b border-base-30 mt-4 mb-6"></div>
        <!-- toogle button -->
        <div class="border-b border-base-30 mb-6">
            <nav aria-label="Tabs" class="-mb-px flex space-x-5">
                <button
                    v-for="(item, index) in navigation"
                    :key="item.label"
                    :aria-current="item.current ? 'page' : undefined"
                    :class="[
                        item.current
                            ? 'border-primary-100 text-primary-100'
                            : ' border-base-30 hover:border-primary-100 hover:text-primary-100 text-base-50',
                        'inline-flex items-center border-b  px-3 pb-3 text-This is whatsm font-medium',
                    ]"
                    @click.prevent="toggleHandler(index)"
                >
                    {{ item.label }}
                </button>
            </nav>
        </div>

        <Transition name="popup">
            <template v-if="navigation">
                <div>
                    <div
                        v-for="(item, index) in navigation"
                        v-show="item.current"
                        :key="index"
                    >
                        <!-- general -->
                        <div v-if="item.label === 'General'" class="">
                            <form @submit.prevent="saveGeneralSeoSetting">
                                <a
                                    v-if="props.url"
                                    :href="props.url"
                                    class="text-lg block hover:text-primary-100"
                                    target="_blank"
                                >
                                    {{ props.url }}
                                </a>
                                <h3 class="text-xl text-primary-100 mt-2">
                                    {{ formData.title }}
                                </h3>

                                <p
                                    class="text-base-90 text-[0.812rem] mt-3 line-clamp-2"
                                >
                                    {{ formData.description }}
                                </p>
                                <div
                                    class="bg-primary-10 px-6 py-4 rounded-lg mt-6"
                                >
                                    <div
                                        class="flex items-center justify-between"
                                    >
                                        <label
                                            class="font-medium text-sm"
                                            for=""
                                            >Title</label
                                        >
                                        <div class="flex items-center">
                                            <span
                                                class="text-base-70 text-sm font-medium"
                                                >{{ generalTitleCount }} / 60
                                            </span>

                                            <span
                                                class="inline-block ml-4 relative overflow-hidden"
                                            >
                                                <span
                                                    class="space-x-0.5 w-[168px]"
                                                >
                                                    <span
                                                        class="inline-block bg-[#CCD4DD] rounded-tl-sm whitespace-nowrap rounded-bl-sm w-8 h-1.5"
                                                    ></span>
                                                    <span
                                                        class="inline-block bg-[#CCD4DD] w-8 h-1.5"
                                                    ></span>
                                                    <span
                                                        class="inline-block bg-[#CCD4DD] w-8 h-1.5"
                                                    ></span>
                                                    <span
                                                        class="inline-block bg-[#CCD4DD] w-8 h-1.5"
                                                    ></span>
                                                    <span
                                                        class="inline-block bg-[#CCD4DD] rounded-tr-sm rounded-br-sm w-8 h-1.5"
                                                    ></span>
                                                </span>
                                                <span
                                                    class="space-x-0.5 absolute top-0 left-0 inline-block whitespace-nowrap overflow-hidden"
                                                    :style="{
                                                        width: `${titlePercentage}%`,
                                                    }"
                                                >
                                                    <span
                                                        class="inline-block transition-all duration-300 rounded-tl-sm rounded-bl-sm w-8 h-1.5"
                                                        :class="
                                                            parseInt(
                                                                generalTitleCount,
                                                            ) > 60
                                                                ? 'bg-[#E33D2B]'
                                                                : 'bg-[linear-gradient(to_right,#E33E2B_0%,#F06818_100%)]'
                                                        "
                                                    ></span>
                                                    <span
                                                        class="inline-block transition-all duration-300 w-8 h-1.5"
                                                        :class="
                                                            parseInt(
                                                                generalTitleCount,
                                                            ) > 60
                                                                ? 'bg-[#E33D2B]'
                                                                : 'bg-[linear-gradient(to_right,#F16B17_0%,#F1A104_100%)]'
                                                        "
                                                    ></span>
                                                    <span
                                                        class="inline-block transition-all duration-300 w-8 h-1.5"
                                                        :class="
                                                            parseInt(
                                                                generalTitleCount,
                                                            ) > 60
                                                                ? 'bg-[#E33D2B]'
                                                                : 'bg-[linear-gradient(to_right,#F1A404_0%,#D9B507_100%)]'
                                                        "
                                                    ></span>
                                                    <span
                                                        class="inline-block transition-all duration-300 w-8 h-1.5"
                                                        :class="
                                                            parseInt(
                                                                generalTitleCount,
                                                            ) > 60
                                                                ? 'bg-[#E33D2B]'
                                                                : 'bg-[linear-gradient(to_right,#D4B509_0%,#7BB02C_100%)]'
                                                        "
                                                    ></span>
                                                    <span
                                                        class="inline-block transition-all duration-300 rounded-tr-sm rounded-br-sm w-8 h-1.5"
                                                        :class="
                                                            parseInt(
                                                                generalTitleCount,
                                                            ) > 60
                                                                ? 'bg-[#E33D2B]'
                                                                : 'bg-[linear-gradient(to_right,#76AE2E_0%,#2DA24C_100%)]'
                                                        "
                                                    ></span>
                                                </span>
                                            </span>
                                        </div>
                                    </div>

                                    <Input
                                        v-model="formData.title"
                                        class="text-base-70 mt-1.5"
                                        type="text"
                                    />
                                    <p
                                        class="text-base-70 text-[0.812rem] mt-1.5"
                                    >
                                        This is what will appear in the first
                                        line when this post shows up in the
                                        search results.
                                    </p>
                                </div>
                                <div
                                    class="bg-primary-10 px-6 py-4 rounded-lg mt-4"
                                >
                                    <div
                                        class="flex items-center justify-between"
                                    >
                                        <label
                                            class="font-medium text-sm"
                                            for=""
                                            >Description</label
                                        >
                                        <div class="flex items-center">
                                            <span
                                                class="text-base-70 font-medium text-sm"
                                                >{{ generalDescriptionCount }} /
                                                1000
                                            </span>
                                            <span
                                                class="inline-block ml-4 relative overflow-hidden"
                                            >
                                                
                                                <span
                                                    class="space-x-0.5 absolute top-0 left-0 inline-block whitespace-nowrap overflow-hidden"
                                                    :style="{
                                                        width: `${generalDescriptionPercentage}%`,
                                                    }"
                                                >
                                                    <span
                                                        class="inline-block bg-[linear-gradient(to_right,#E33E2B_0%,#F06818_100%)] rounded-tl-sm rounded-bl-sm w-8 h-1.5"
                                                    ></span>
                                                    <span
                                                        class="inline-block bg-[linear-gradient(to_right,#F16B17_0%,#F1A104_100%)] w-8 h-1.5"
                                                    ></span>
                                                    <span
                                                        class="inline-block bg-[linear-gradient(to_right,#F1A404_0%,#D9B507_100%)] w-8 h-1.5"
                                                    ></span>
                                                    <span
                                                        class="inline-block bg-[linear-gradient(to_right,#D4B509_0%,#7BB02C_100%)] w-8 h-1.5"
                                                    ></span>
                                                    <span
                                                        class="inline-block bg-[linear-gradient(to_right,#76AE2E_0%,#2DA24C_100%)] rounded-tr-sm rounded-br-sm w-8 h-1.5"
                                                    ></span>
                                                </span>
                                            </span>

                                            <span
                                                class="inline-block ml-4 relative overflow-hidden"
                                            >
                                                <span
                                                    class="space-x-0.5 w-[168px]"
                                                >
                                                    <span
                                                        class="inline-block bg-[#CCD4DD] rounded-tl-sm whitespace-nowrap rounded-bl-sm w-8 h-1.5"
                                                    ></span>
                                                    <span
                                                        class="inline-block bg-[#CCD4DD] w-8 h-1.5"
                                                    ></span>
                                                    <span
                                                        class="inline-block bg-[#CCD4DD] w-8 h-1.5"
                                                    ></span>
                                                    <span
                                                        class="inline-block bg-[#CCD4DD] w-8 h-1.5"
                                                    ></span>
                                                    <span
                                                        class="inline-block bg-[#CCD4DD] rounded-tr-sm rounded-br-sm w-8 h-1.5"
                                                    ></span>
                                                </span>
                                                <span
                                                    class="space-x-0.5 absolute top-0 left-0 inline-block whitespace-nowrap overflow-hidden"
                                                    :style="{
                                                        width: `${generalDescriptionPercentage}%`,
                                                    }"
                                                >
                                                    <span
                                                        class="inline-block transition-all duration-300 rounded-tl-sm rounded-bl-sm w-8 h-1.5"
                                                        :class="
                                                            parseInt(
                                                                generalDescriptionCount,
                                                            ) > 1000
                                                                ? 'bg-[#E33D2B]'
                                                                : 'bg-[linear-gradient(to_right,#E33E2B_0%,#F06818_100%)]'
                                                        "
                                                    ></span>
                                                    <span
                                                        class="inline-block transition-all duration-300 w-8 h-1.5"
                                                        :class="
                                                            parseInt(
                                                                generalDescriptionCount,
                                                            ) > 1000
                                                                ? 'bg-[#E33D2B]'
                                                                : 'bg-[linear-gradient(to_right,#F16B17_0%,#F1A104_100%)]'
                                                        "
                                                    ></span>
                                                    <span
                                                        class="inline-block transition-all duration-300 w-8 h-1.5"
                                                        :class="
                                                            parseInt(
                                                                generalDescriptionCount,
                                                            ) > 1000
                                                                ? 'bg-[#E33D2B]'
                                                                : 'bg-[linear-gradient(to_right,#F1A404_0%,#D9B507_100%)]'
                                                        "
                                                    ></span>
                                                    <span
                                                        class="inline-block transition-all duration-300 w-8 h-1.5"
                                                        :class="
                                                            parseInt(
                                                                generalDescriptionCount,
                                                            ) > 1000
                                                                ? 'bg-[#E33D2B]'
                                                                : 'bg-[linear-gradient(to_right,#D4B509_0%,#7BB02C_100%)]'
                                                        "
                                                    ></span>
                                                    <span
                                                        class="inline-block transition-all duration-300 rounded-tr-sm rounded-br-sm w-8 h-1.5"
                                                        :class="
                                                            parseInt(
                                                                generalDescriptionCount,
                                                            ) > 1000
                                                                ? 'bg-[#E33D2B]'
                                                                : 'bg-[linear-gradient(to_right,#76AE2E_0%,#2DA24C_100%)]'
                                                        "
                                                    ></span>
                                                </span>
                                            </span>
                                        </div>
                                    </div>
                                    <textarea
                                        v-model="formData.description"
                                        v-autoResize
                                        rows="2"
                                        class="mt-1.5 w-full border border-base-30 text-sm rounded shadow-1 py-2.5 px-4"
                                        placeholder="Description here"
                                    >
                                    </textarea>
                                    <p class="text-base-70 text-[0.812rem]">
                                        This is what will appear as the
                                        description when this post shows up in
                                        the search results.
                                    </p>
                                </div>
                                <Button
                                    class="py-[7px] px-6 mt-6"
                                    type="submit"
                                >
                                    Save
                                </Button>
                            </form>
                        </div>

                        <!-- social -->
                        <div v-if="item.label === 'Social'" class="">
                            <div
                                class="p-1 rounded-lg inline-block bg-base-10 space-x-1"
                            >
                                <span class="inline-block">
                                    <input
                                        id="facebook_toggle"
                                        v-model="selectedOption"
                                        class="hidden peer"
                                        name=""
                                        type="radio"
                                        value="Facebook"
                                        @change="handleOptionChange"
                                    />
                                    <label
                                        class="inline-flex gap-2 py-2 rounded-md cursor-pointer text-sm font-semibold peer-checked:bg-white peer-checked:text-primary-500 peer-checked:shadow-8 hover:text-primary-500 hover:shadow-8 hover:bg-white transition-all duration-300 ease-in-out px-12"
                                        for="facebook_toggle"
                                    >
                                        <span>
                                            <FacebookSvg />
                                        </span>
                                        Facebook
                                    </label>
                                </span>
                                <span class="inline-block">
                                    <input
                                        id="twitter_toggle"
                                        v-model="selectedOption"
                                        class="hidden peer"
                                        name=""
                                        type="radio"
                                        value="Twitter"
                                        @change="handleOptionChange"
                                    />
                                    <label
                                        class="inline-flex gap-2 py-2 rounded-md cursor-pointer text-sm font-semibold peer-checked:bg-white peer-checked:text-primary-500 peer-checked:shadow-8 hover:text-primary-500 hover:shadow-8 hover:bg-white transition-all duration-300 ease-in-out px-12"
                                        for="twitter_toggle"
                                    >
                                        <span>
                                            <TwitterSvg />
                                        </span>
                                        Twitter
                                    </label>
                                </span>
                            </div>
                            <!-- facebook -->
                            <transition
                                enter-active-class="transition ease-out duration-100"
                                enter-from-class="transform opacity-0 scale-95"
                                enter-to-class="transform opacity-100 scale-100"
                                leave-active-class="transition ease-in duration-75"
                                leave-from-class="transform opacity-100 scale-100"
                                leave-to-class="transform opacity-0 scale-95"
                            >
                                <div v-if="selectedOption === 'Facebook'">
                                    <form
                                        @submit.prevent="saveSocialSeoSetting"
                                    >
                                        <div
                                            class="border border-base-30 rounded-lg mt-6"
                                        >
                                            <div
                                                class="flex items-center gap-4 p-6"
                                            >
                                                <div
                                                    class="rounded-full w-16 h-16 bg-base-20"
                                                ></div>
                                                <div>
                                                    <h4 class="text-xl">
                                                        Elena Santiago Facebook
                                                    </h4>
                                                    <span class="text-base-70">
                                                        2 hrs
                                                    </span>
                                                </div>
                                            </div>
                                            <figure>
                                                <img
                                                    v-if="
                                                        props.seoSelectedImage
                                                            .facebook
                                                    "
                                                    :src="
                                                        props.seoSelectedImage
                                                            .facebook.path
                                                    "
                                                    alt=""
                                                />
                                            </figure>
                                            <div class="p-6">
                                                <a
                                                    v-if="props.url"
                                                    :href="props.url"
                                                    class="text-lg block hover:text-primary-100"
                                                    target="_blank"
                                                >
                                                    {{ props.url }}
                                                </a>
                                                <h4 class="text-3xl mt-1">
                                                    {{
                                                        socialFormData.facebook
                                                            .title
                                                    }}
                                                </h4>
                                                <p class="mt-1 text-lg">
                                                    {{
                                                        socialFormData.facebook
                                                            .description
                                                    }}
                                                </p>
                                            </div>
                                        </div>
                                        <div
                                            class="bg-[#FFF5EB] border border-[#E3B98E] py-3 px-4 rounded-md mt-6"
                                        >
                                            <div
                                                class="space-y-1 font-medium text-[#F79009]"
                                            >
                                                <label>
                                                    Customize the title,
                                                    description and images of
                                                    your post used while sharing
                                                    on Facebook and Twitter.
                                                </label>
                                                <router-link
                                                    class="text-inherit underline-offset-4 hover:underline-offset-[6px] underline"
                                                    to="/"
                                                    >Read More
                                                </router-link>
                                            </div>
                                        </div>
                                        <div class="mt-6">
                                            <div
                                                class="rounded-lg p-4 cursor-pointer text-center border border-base-30 w-full"
                                                @click="openSeoGallery"
                                            >
                                                <span
                                                    class="inline-block text-center text-primary-100"
                                                >
                                                    <UploadSvg />
                                                </span>
                                                <p class="text-sm">
                                                    <span
                                                        class="font-semibold text-primary-100"
                                                        >Open Image
                                                        Gallery</span
                                                    >
                                                </p>
                                            </div>
                                        </div>
                                        <div class="mt-4">
                                            <div
                                                v-if="
                                                    props.seoSelectedImage
                                                        .facebook
                                                "
                                                class="w-[82px] group h-[58px] mx-auto relative"
                                            >
                                                <img
                                                    :src="
                                                        props.seoSelectedImage
                                                            .facebook.path
                                                    "
                                                    class="rounded-md w-full h-full object-cover"
                                                />
                                                <button
                                                    class="bg-white group-hover:opacity-100 opacity-0 absolute top-2/4 left-2/4 -translate-x-2/4 -translate-y-2/4 w-8 h-8 rounded-full flex items-center justify-center text-base-50 hover:text-alert-red"
                                                    type="button"
                                                    @click="
                                                        removeSocialImage(
                                                            socialFormData
                                                                .facebook.id,
                                                        )
                                                    "
                                                >
                                                    <DeleteSvg />
                                                </button>
                                            </div>
                                        </div>
                                        <div
                                            class="bg-primary-10 p-6 rounded-lg mt-6"
                                        >
                                            <label
                                                class="font-medium text-sm"
                                                for=""
                                                >Title</label
                                            >
                                            <Input
                                                v-model="
                                                    socialFormData.facebook
                                                        .title
                                                "
                                                placeholder="Title"
                                                type="text"
                                            />
                                            <ValidationError
                                                :errors="
                                                    socialValidationErrors
                                                        .facebook.title
                                                "
                                            />
                                        </div>
                                        <div
                                            class="bg-primary-10 p-6 rounded-lg mt-6"
                                        >
                                            <label
                                                class="font-medium text-sm"
                                                for=""
                                                >Description</label
                                            >
                                            <textarea
                                                v-model="
                                                    socialFormData.facebook
                                                        .description
                                                "
                                                class="mt-1.5 w-full border border-base-30 text-sm rounded shadow-1 min-h-[92px] py-2.5 px-4"
                                                placeholder="Description"
                                            />
                                            <ValidationError
                                                :errors="
                                                    socialValidationErrors
                                                        .facebook.description
                                                "
                                            />
                                        </div>
                                        <Button
                                            class="py-[7px] px-6 mt-6"
                                            type="submit"
                                        >
                                            Save
                                        </Button>
                                    </form>
                                </div>
                            </transition>
                            <!-- twitter -->
                            <transition
                                enter-active-class="transition ease-out duration-100"
                                enter-from-class="transform opacity-0 scale-95"
                                enter-to-class="transform opacity-100 scale-100"
                                leave-active-class="transition ease-in duration-75"
                                leave-from-class="transform opacity-100 scale-100"
                                leave-to-class="transform opacity-0 scale-95"
                            >
                                <div v-if="selectedOption === 'Twitter'">
                                    <form
                                        @submit.prevent="saveSocialSeoSetting"
                                    >
                                        <div
                                            class="border border-base-30 rounded-lg mt-6"
                                        >
                                            <div
                                                class="flex items-center gap-4 p-6"
                                            >
                                                <div
                                                    class="rounded-full w-16 h-16 bg-base-20"
                                                ></div>
                                                <div>
                                                    <h4 class="text-xl">
                                                        Elena Santiago Twitter
                                                    </h4>
                                                    <span class="text-base-70">
                                                        2 hrs
                                                    </span>
                                                </div>
                                            </div>
                                            <figure>
                                                <img
                                                    v-if="
                                                        props.seoSelectedImage
                                                            .twitter
                                                    "
                                                    :src="
                                                        props.seoSelectedImage
                                                            .twitter.path
                                                    "
                                                    alt=""
                                                />
                                            </figure>
                                            <div class="p-6">
                                                <a
                                                    v-if="props.url"
                                                    :href="props.url"
                                                    class="text-lg block hover:text-primary-100"
                                                    target="_blank"
                                                >
                                                    {{ props.url }}
                                                </a>
                                                <h4 class="text-3xl mt-1">
                                                    {{
                                                        socialFormData.twitter
                                                            .title
                                                    }}
                                                </h4>
                                                <p class="mt-1 text-lg">
                                                    {{
                                                        socialFormData.twitter
                                                            .description
                                                    }}
                                                </p>
                                            </div>
                                        </div>
                                        <div
                                            class="bg-[#FFF5EB] border border-[#E3B98E] py-3 px-4 rounded-md mt-6"
                                        >
                                            <div
                                                class="space-y-1 font-medium text-[#F79009]"
                                            >
                                                <label>
                                                    Customize the title,
                                                    description and images of
                                                    your post used while sharing
                                                    on Facebook and Twitter.
                                                </label>
                                                <router-link
                                                    class="text-inherit underline-offset-4 hover:underline-offset-[6px] underline"
                                                    to="/"
                                                    >Read More
                                                </router-link>
                                            </div>
                                        </div>
                                        <div class="mt-6">
                                            <div
                                                class="rounded-lg p-4 cursor-pointer text-center border border-base-30 w-full"
                                                @click="openSeoGallery"
                                            >
                                                <span
                                                    class="inline-block text-center text-primary-100"
                                                >
                                                    <UploadSvg />
                                                </span>
                                                <p class="text-sm">
                                                    <span
                                                        class="font-semibold text-primary-100"
                                                        >Open Image
                                                        Gallery</span
                                                    >
                                                </p>
                                            </div>
                                        </div>
                                        <div class="mt-4">
                                            <div
                                                v-if="
                                                    props.seoSelectedImage
                                                        .twitter
                                                "
                                                class="w-[82px] group h-[58px] mx-auto relative"
                                            >
                                                <img
                                                    :src="
                                                        props.seoSelectedImage
                                                            .twitter.path
                                                    "
                                                    class="rounded-md w-full h-full object-cover"
                                                />
                                                <button
                                                    class="bg-white group-hover:opacity-100 opacity-0 absolute top-2/4 left-2/4 -translate-x-2/4 -translate-y-2/4 w-8 h-8 rounded-full flex items-center justify-center text-base-50 hover:text-alert-red"
                                                    type="button"
                                                    @click="
                                                        removeSocialImage(
                                                            socialFormData
                                                                .twitter.id,
                                                        )
                                                    "
                                                >
                                                    <DeleteSvg />
                                                </button>
                                            </div>
                                        </div>
                                        <div
                                            class="bg-primary-10 p-6 rounded-lg mt-6"
                                        >
                                            <label
                                                class="font-medium text-sm"
                                                for=""
                                                >Title</label
                                            >
                                            <Input
                                                v-model="
                                                    socialFormData.twitter.title
                                                "
                                                placeholder="Everest Base Camp Trek: See The Majestic Mt. Everest - 7 Days"
                                                type="text"
                                            />
                                            <ValidationError
                                                :errors="
                                                    socialValidationErrors
                                                        .twitter.title
                                                "
                                            />
                                        </div>
                                        <div
                                            class="bg-primary-10 p-6 rounded-lg mt-6"
                                        >
                                            <label
                                                class="font-medium text-sm"
                                                for=""
                                                >Description</label
                                            >
                                            <textarea
                                                v-model="
                                                    socialFormData.twitter
                                                        .description
                                                "
                                                class="mt-1.5 w-full border border-base-30 text-sm rounded-lg shadow-1 min-h-[92px] py-2.5 px-4"
                                                placeholder="Title here"
                                            ></textarea>
                                            <ValidationError
                                                :errors="
                                                    socialValidationErrors
                                                        .twitter.description
                                                "
                                            />
                                        </div>
                                        <Button
                                            class="py-[7px] px-6 mt-6"
                                            type="submit"
                                        >
                                            Save
                                        </Button>
                                    </form>
                                </div>
                            </transition>
                        </div>
                        <!-- advance -->
                        <div v-if="item.label === 'Advanced'" class="">
                            <form @submit.prevent="saveAdvancedSeoSetting">
                                <h4 class="text-lg font-semibold">
                                    ROBOTS META
                                </h4>
                                <div class="grid grid-cols-3 gap-4 mt-6">
                                    <div class="flex items-center gap-1.5">
                                        <div class="inline-flex items-center">
                                            <span
                                                class="inline-flex items-center"
                                            >
                                                <input
                                                    id="checkboxIndex"
                                                    v-model="formData.index"
                                                    class="hidden simple-checkbox"
                                                    type="checkbox"
                                                    value="true"
                                                    @change="changeIndex"
                                                />
                                                <label
                                                    class="rounded-md border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                    for="checkboxIndex"
                                                ></label>
                                            </span>
                                            <label
                                                class="text-base-100 ml-3 font-medium text-sm cursor-pointer"
                                                for="checkboxIndex"
                                            >
                                                Index
                                            </label>
                                        </div>
                                        <span
                                            class="inline-block text-base-50 group relative cursor-pointer"
                                        >
                                            <HelpToolSvg />
                                            <ToolTip
                                                >Allow search engines to index
                                                and show this page in the search
                                                results.
                                            </ToolTip>
                                        </span>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <div class="inline-flex items-center">
                                            <span
                                                class="inline-flex items-center"
                                            >
                                                <input
                                                    id="checkboxNoIndex"
                                                    v-model="formData.no_index"
                                                    class="hidden simple-checkbox"
                                                    type="checkbox"
                                                    @change="changeNoIndex"
                                                />
                                                <label
                                                    class="rounded-md border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                    for="checkboxNoIndex"
                                                ></label>
                                            </span>
                                            <label
                                                class="text-base-100 ml-3 font-medium text-sm cursor-pointer"
                                                for="checkboxNoIndex"
                                            >
                                                No Index
                                            </label>
                                        </div>
                                        <span
                                            class="inline-block text-base-50 group relative cursor-pointer"
                                        >
                                            <HelpToolSvg />
                                            <ToolTip
                                                >Prevent the page from being
                                                indexed and displayed in search
                                                results.
                                            </ToolTip>
                                        </span>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <div class="inline-flex items-center">
                                            <span
                                                class="inline-flex items-center"
                                            >
                                                <input
                                                    id="checkboxNoFollow"
                                                    v-model="formData.no_follow"
                                                    class="hidden simple-checkbox"
                                                    type="checkbox"
                                                />
                                                <label
                                                    class="rounded-md border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                    for="checkboxNoFollow"
                                                ></label>
                                            </span>
                                            <label
                                                class="text-base-100 ml-3 font-medium text-sm cursor-pointer"
                                                for="checkboxNoFollow"
                                            >
                                                No Follow
                                            </label>
                                        </div>
                                        <span
                                            class="inline-block text-base-50 group relative cursor-pointer"
                                        >
                                            <HelpToolSvg />
                                            <ToolTip
                                                class="max-w-[194px!important]"
                                                >Prevent search engines from
                                                following links on the page
                                            </ToolTip>
                                        </span>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <div class="inline-flex items-center">
                                            <span
                                                class="inline-flex items-center"
                                            >
                                                <input
                                                    id="checkboxNoArchive"
                                                    v-model="
                                                        formData.no_archive
                                                    "
                                                    class="hidden simple-checkbox"
                                                    type="checkbox"
                                                />
                                                <label
                                                    class="rounded-md border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                    for="checkboxNoArchive"
                                                ></label>
                                            </span>
                                            <label
                                                class="text-base-100 ml-3 font-medium text-sm cursor-pointer"
                                                for="checkboxNoArchive"
                                            >
                                                No Archive
                                            </label>
                                        </div>
                                        <span
                                            class="inline-block text-base-50 group relative cursor-pointer"
                                        >
                                            <HelpToolSvg />
                                            <ToolTip
                                                >Prevents search engines from
                                                showing cached links for the
                                                page
                                            </ToolTip>
                                        </span>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <div class="inline-flex items-center">
                                            <span
                                                class="inline-flex items-center"
                                            >
                                                <input
                                                    id="checkboxNoImageIndex"
                                                    v-model="
                                                        formData.no_image_index
                                                    "
                                                    class="hidden simple-checkbox"
                                                    type="checkbox"
                                                />
                                                <label
                                                    class="rounded-md border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                    for="checkboxNoImageIndex"
                                                ></label>
                                            </span>
                                            <label
                                                class="text-base-100 ml-3 font-medium text-sm cursor-pointer"
                                                for="checkboxNoImageIndex"
                                            >
                                                No Image Index
                                            </label>
                                        </div>
                                        <span
                                            class="inline-block text-base-50 group relative cursor-pointer"
                                        >
                                            <HelpToolSvg />
                                            <ToolTip
                                                >Prevent images on this page
                                                from being indexed by search
                                                engines
                                            </ToolTip>
                                        </span>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        <div class="inline-flex items-center">
                                            <span
                                                class="inline-flex items-center"
                                            >
                                                <input
                                                    id="checkboxNoSnippet"
                                                    v-model="
                                                        formData.no_snippet
                                                    "
                                                    class="hidden simple-checkbox"
                                                    type="checkbox"
                                                />
                                                <label
                                                    class="rounded-md border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                                    for="checkboxNoSnippet"
                                                ></label>
                                            </span>
                                            <label
                                                class="text-base-100 ml-3 font-medium text-sm cursor-pointer"
                                                for="checkboxNoSnippet"
                                            >
                                                No Snippet
                                            </label>
                                        </div>
                                        <span
                                            class="inline-block text-base-50 group relative cursor-pointer"
                                        >
                                            <HelpToolSvg />
                                            <ToolTip
                                                class="max-w-[185px!important]"
                                                >Prevent a snippet from being
                                                shown in the search results.
                                            </ToolTip>
                                        </span>
                                    </div>
                                </div>
                                <div class="border-b border-base-30 my-6"></div>
                                <div class="">
                                    <label class="font-semibold text-lg" for=""
                                        >Canonical URL
                                        <span
                                            class="inline-block text-base-50 group relative cursor-pointer"
                                        >
                                            <HelpToolSvg />
                                            <ToolTip
                                                >Add the preferred version of a
                                                webpage if you have double
                                                content.
                                            </ToolTip>
                                        </span>
                                    </label>
                                    <Input
                                        class="mt-6"
                                        disabled
                                        :placeholder="props.url"
                                        type="text"
                                    />
                                </div>
                                <Button
                                    class="py-[7px] px-6 mt-6"
                                    type="submit"
                                >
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
