<script lang="ts" setup>
import Modal from "@/components/Modal.vue";
import FacebookSvg from "@/svgs/FacebookSvg.vue";
import UploadSvg from "@/svgs/UploadSvg.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import ToolTip from "@/components/ToolTip.vue";
import TwitterSvg from "@/svgs/TwitterSvg.vue";
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
import { computed, onMounted, ref, watch } from "vue";
import { createToaster } from "@/toast";
import { integer } from "@vuelidate/validators";
import ValidationError from "@/components/ValidationError.vue";
import { useEventBus } from '@/eventBus';
import { useAccountStore} from "@/store/account.store.ts";
import {
    deleteSocialSeo,
    getSeoSetting,
    getSocialSeoSetting,
    saveGeneralSeo,
    saveSocialSeo,
} from "@/services/seo";
import SettingSvg from "@/svgs/SettingSvg.vue";
import ShareSvg from "@/svgs/ShareSvg.vue";
import RocketSvg from "@/svgs/RocketSvg.vue";
import HorizontalDotSvg from "@/svgs/HorizontalDotSvg.vue";

const accountStore = useAccountStore();
const { emitEvent } = useEventBus();
let pageDescription = "";
const toast = createToaster();
const navigation = ref([
    { label: "General", href: "#", icon: SettingSvg, current: true },
    { label: "Social", href: "#", icon: ShareSvg, current: false },
    { label: "Advanced", href: "#", icon: RocketSvg, current: false },
]);

const props = defineProps({
    agencyId: {
        //for listing pages like destination and activity listing pages
        type: Number,
        required: false,
        default: 0,
    },
    pageId: {
        type: Number,
        required: false,
        default: 0,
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
    canonical_url: string;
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
    canonical_url: null,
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

const generalSeoDetails= ref({
    title: "",
    description: "",
    width:{
        titleWidth: 0,
        maxTitleWidth: 580,
        descriptionWidth: 0,
        maxDescriptionWidth: 920
    },
    preview:{
        title: "",
        description: ""
    }
});

onMounted(() => {
    fetchSeoSetting();
    accountStore.dispatchGetAgencyProfile();
});
watch(() => formData.value.title, (newTitle, oldTitle) => {
    if(newTitle && oldTitle){
        generalSeoDetails.value.title = newTitle;
    }
    ensureFontLoaded();
});

watch(() => formData.value.description, (newDescription, oldDescription) => {
    if(newDescription && oldDescription){
        generalSeoDetails.value.description = newDescription;
    }
    ensureFontLoaded();
});
watch(
    formData,
    () => {
        emitEvent("seo-synchronizer", {title:formData.value.title, description:formData.value.description});
    },
    { deep: true },
);
// Function to measure text width with specified font properties
const getTextWidth = (text, fontStyle) => {
  const canvas = document.createElement('canvas');
  const context = canvas.getContext('2d');
  context.font = fontStyle;
  return Math.ceil(context.measureText(text).width);
};

// Function to check text width
const checkTextWidth = (title, description) => {
    const titleFontStyle = 'normal 400 20px Arial, sans-serif';
    const descriptionFontStyle = 'normal 400 14px Arial, sans-serif';

    generalSeoDetails.value.width.titleWidth = getTextWidth(title, titleFontStyle);
    generalSeoDetails.value.width.descriptionWidth = getTextWidth(description, descriptionFontStyle);

    if (generalSeoDetails.value.width.titleWidth > generalSeoDetails.value.width.maxTitleWidth) {
        // console.info(`Title width : ${generalSeoDetails.value.width.titleWidth}px`);
        // console.warn('Title exceeds maximum width of 580px');
        generalSeoDetails.value.preview.title = truncateTextToFit(title, generalSeoDetails.value.width.maxTitleWidth, titleFontStyle);
    }else{
        // console.info(`Title width : ${generalSeoDetails.value.width.titleWidth}px`);
        generalSeoDetails.value.preview.title = title;
    }

    if (generalSeoDetails.value.width.descriptionWidth > generalSeoDetails.value.width.maxDescriptionWidth) {
        // console.info(`Description width : ${generalSeoDetails.value.width.descriptionWidth}px`);
        // console.warn('Description exceeds maximum width of 920px');
        generalSeoDetails.value.preview.description = truncateTextToFit(description, generalSeoDetails.value.width.maxDescriptionWidth, descriptionFontStyle);
    }else{
        // console.info(`Description width : ${generalSeoDetails.value.width.descriptionWidth}px`);
        generalSeoDetails.value.preview.description = description;
    }
};

// Function to truncate text to fit within the maximum width
const truncateTextToFit = (text, maxWidth, fontStyle) => {
  let truncatedText = text;
  let width = getTextWidth(truncatedText, fontStyle);

  while (width > maxWidth && truncatedText.length > 0) {
    truncatedText = truncatedText.slice(0, -1); // Remove last character
    width = getTextWidth(truncatedText + " ...", fontStyle); // Measure with ellipsis
  }

  return truncatedText + (width > maxWidth ? "" : " ...");
};
// Ensure that font loading does not interfere with measurement accuracy
const ensureFontLoaded = async () => {
  if (document.fonts) {
    await document.fonts.ready;
  }
  checkTextWidth(formData.value.title, formData.value.description);
};
const fetchSeoSetting = async (): void => {
    try {
        const response = await getSeoSetting(
            props.pageId,
            props.pageType,
            props.agencyId,
        );
        if (!response.data.data) {
            pageDescription = "";
            if (props.description && props.description.blocks) {
                props.description.blocks.forEach(function (block) {
                    if (block.data.text) {
                        const text = block.data.text.replace(
                            /(<([^>]+)>)/gi,
                            "",
                        );
                        pageDescription += text.replace(/&nbsp;/g, "") + " ";
                    }
                });
            }
            formData.value.description = takeDescription(pageDescription);

            formData.value.title = props.title;
        } else {
            formData.value = response.data.data;
        }
        // formData.value.canonical_url = formData.value.canonical_url?formData.value.canonical_url:props.url;
    } catch (error) {
        toast.error(error.response.data.message);
    }
};

const takeDescription = (newDescription) => {
      // Limit the description to 160 characters
      let truncatedDescription = newDescription.substring(0, 160);

      // Check for the last full stop within the truncated description
      const lastFullStopIndex = truncatedDescription.lastIndexOf('.');

      // If a full stop exists within the truncated text, truncate at the full stop
      if (lastFullStopIndex !== -1 && lastFullStopIndex < 160) {
        truncatedDescription = truncatedDescription.substring(0, lastFullStopIndex + 1);
      }

      return truncatedDescription;
    }

const fetchSocialSeoSetting = async (): void => {
    try {
        const socialType = selectedOption.value.toLowerCase();
        const response = await getSocialSeoSetting(
            props.pageId,
            props.agencyId,
            props.pageType,
            socialType,
        );
        if (!response.data.data) {
            pageDescription = "";
            if (props.description && props.description.blocks) {
                props.description.blocks.forEach(function (block) {
                    const text = block.data.text.replace(/(<([^>]+)>)/gi, "");
                    pageDescription += text.replace(/&nbsp;/g, "") + " ";
                });
            }

            socialFormData.value[socialType].description = pageDescription?takeDescription(pageDescription):takeDescription(formData.value.description);
            socialFormData.value[socialType].title = props.title?props.title:formData.value.title;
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
            if(generalSeoDetails.value.title && !socialFormData.value[socialType].title){
                socialFormData.value[socialType].title = generalSeoDetails.value.title;
            }
            if(generalSeoDetails.value.description && !socialFormData.value[socialType].description){
                socialFormData.value[socialType].description = generalSeoDetails.value.description;
            }
        }
    } catch (error) {
        toast.error(error.response.data.message);
    }
};

const saveGeneralSeoSetting = async (): void => {
    try {
        let generalFormData = {};
        generalFormData.seoable_id = props.pageId;
        generalFormData.agency_id = props.agencyId;
        generalFormData.seoable_type = props.pageType;
        generalFormData.title = formData.value.title;
        generalFormData.description = formData.value.description;
        generalFormData.index = formData.value.index;

        const response = await saveGeneralSeo({ ...generalFormData });

        toast.success(response.data.message);
        validationErrors.value = {};
    } catch (error) {
        if (error.response?.status === 422) {
            toast.error("Please, validate your data before saving");
            validationErrors.value = error.response.data.errors;
        }
        toast.error(error.response.data.message);
    }
};

const saveAdvancedSeoSetting = async (): void => {
    try {
        let advancedFormData = {};
        advancedFormData.seoable_id = props.pageId;
        advancedFormData.agency_id = props.agencyId;
        advancedFormData.seoable_type = props.pageType;
        advancedFormData.title = formData.value.title;
        advancedFormData.index = formData.value.index;
        advancedFormData.canonical_url = formData.value.canonical_url;
        advancedFormData.no_index = formData.value.no_index;
        advancedFormData.no_follow = formData.value.no_follow;
        advancedFormData.no_archive = formData.value.no_archive;
        advancedFormData.no_image_index = formData.value.no_image_index;
        advancedFormData.no_snippet = formData.value.no_snippet;
        const response = await saveGeneralSeo({ ...advancedFormData });

        toast.success(response.data.message);
        validationErrors.value = {};
    } catch (error) {
        if (error.response?.status === 422) {
            toast.error("Please, validate your data before saving");
            validationErrors.value = error.response.data.errors;
        }
    }
};

const saveSocialSeoSetting = async (): void => {
    const socialType = selectedOption.value.toLowerCase();
    try {
        let socialData = {};
        socialData.seoable_id = props.pageId;
        socialData.agency_id = props.agencyId;
        socialData.seoable_type = props.pageType;
        socialData.type = socialType;
        socialData.title = socialFormData.value[socialType].title;
        socialData.description = socialFormData.value[socialType].description;
        if (props.seoSelectedImage[socialType]) {
            socialData.gallery_id = props.seoSelectedImage[socialType].id;
        }

        const response = await saveSocialSeo({ ...socialData });

        toast.success(response.data.message);
        socialValidationErrors.value[socialType] = {};
    } catch (error) {
        if (error.response?.status === 422) {
            toast.error("Please, validate your data before saving");
            socialValidationErrors.value[socialType] =
                error.response.data.errors;
        }
        toast.error(error.response.data.message);
    }
};

const removeSocialImage = async (socialId: number) => {
    try {
        const socialType = selectedOption.value.toLowerCase();
        if (!socialFormData.value[socialType].image) {
            removeSeoSelectedImage();
            toast.success("Image removed successfully");
            return;
        }

        const response = await deleteSocialSeo(socialId);
        toast.success(response.data.message);
        removeSeoSelectedImage();
    } catch (error) {
        toast.error("Unable to delete image");
    }

    const socialType = selectedOption.value.toLowerCase();
    if (!socialFormData.value[socialType].image) {
        removeSeoSelectedImage();
        toast.success("Image removed successfully");
        return;
    }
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
    emitEvent('removeSeoSelectedImage', { socialType:socialType });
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
const previewTitle = computed(() =>
    // replace {site_name} with the actual site name i.e accountStore.companyProfile.title
    generalSeoDetails.value.preview.title.replace("{site_name}", accountStore.companyProfile.title),
);

const getPreviewSocialTitle = (socialType) => {
    if (socialFormData.value[socialType].title) {
        return socialFormData.value[socialType].title.replace("{site_name}", accountStore.companyProfile.title);
    } else {
        return socialFormData.value[socialType].title;
    }
};
const titlePercentage = computed(() =>
    calculatePercentage(generalTitleCount.value, 60),
);
const permalinkPercentage = computed(() =>
    calculatePercentage(generalPermalinkCount.value, 75),
);
const generalDescriptionPercentage = computed(() =>
    calculatePercentage(generalDescriptionCount.value, 160),
);
</script>
<template>
    <Modal
        :max-height="'max-height-auto'"
        :smallPadding="true"
        title="SEO Settings"
        class="!z-[9999999]"
        @close-modal="closeModal"
    >
        <div class="border-b border-base-30 my-4"></div>
        <!-- toogle button -->
        <div class="border-b border-base-30 ">
            <nav aria-label="Tabs" class="-mb-px flex space-x-5">
                <button
                    v-for="(item, index) in navigation"
                    :key="item.label"
                    :aria-current="item.current ? 'page' : undefined"
                    :class="[
                        item.current
                            ? 'border-primary-100 text-primary-100'
                            : ' border-base-30 hover:border-primary-100 hover:text-primary-100 text-base-50',
                        'inline-flex items-center border-b gap-1  px-1 pb-2 text-sm font-semibold',
                    ]"
                    @click.prevent="toggleHandler(index)"
                >
                    <span>
                        <component :is="item.icon" />
                    </span>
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
                            <form class="mt-4" @submit.prevent="saveGeneralSeoSetting">
                                <a
                                    v-if="props.url"
                                    :href="props.url"
                                    class="text-[13px] block truncate text-base-90 hover:text-primary-100"
                                    target="_blank"
                                >
                                    {{ props.url }}
                                </a>
                                <h3 class="text-base ">
                                    {{ previewTitle }}
                                </h3>

                                <p
                                    class="text-base-90 text-sm mt-1 line-clamp-2"
                                >
                                    {{ generalSeoDetails.preview.description }}
                                </p>
                                <div class="border-t border-base-30 my-4"></div>
                                <div
                                    class=" "
                                >
                                    <div
                                        class="flex items-center justify-between"
                                    >
                                        <label
                                            class="font-medium text-sm"
                                            for=""
                                            >SEO Title</label
                                        >
                                        <div class="flex items-center">
                                            <span class="text-base-70 text-sm font-medium">
                                                {{ generalTitleCount }} / 60
                                                ({{ generalSeoDetails.width.titleWidth }}px / {{ generalSeoDetails.width.maxTitleWidth }}px)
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
                                        class="text-base-100 mt-1.5"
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
                                <div class="border-t border-base-30 my-4"></div>
                                <div
                                    class="  "
                                >
                                    <div
                                        class="flex items-center justify-between"
                                    >
                                        <label
                                            class="font-medium text-sm"
                                            for=""
                                            >SEO Meta Description</label
                                        >
                                        <div class="flex items-center">
                                            <span class="text-base-70 font-medium text-sm">
                                                {{ generalDescriptionCount }} / 160
                                                ({{ generalSeoDetails.width.descriptionWidth }}px / {{ generalSeoDetails.width.maxDescriptionWidth }}px)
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
                                                            ) > 160
                                                                ? 'bg-[#E33D2B]'
                                                                : 'bg-[linear-gradient(to_right,#E33E2B_0%,#F06818_100%)]'
                                                        "
                                                    ></span>
                                                    <span
                                                        class="inline-block transition-all duration-300 w-8 h-1.5"
                                                        :class="
                                                            parseInt(
                                                                generalDescriptionCount,
                                                            ) > 160
                                                                ? 'bg-[#E33D2B]'
                                                                : 'bg-[linear-gradient(to_right,#F16B17_0%,#F1A104_100%)]'
                                                        "
                                                    ></span>
                                                    <span
                                                        class="inline-block transition-all duration-300 w-8 h-1.5"
                                                        :class="
                                                            parseInt(
                                                                generalDescriptionCount,
                                                            ) > 160
                                                                ? 'bg-[#E33D2B]'
                                                                : 'bg-[linear-gradient(to_right,#F1A404_0%,#D9B507_100%)]'
                                                        "
                                                    ></span>
                                                    <span
                                                        class="inline-block transition-all duration-300 w-8 h-1.5"
                                                        :class="
                                                            parseInt(
                                                                generalDescriptionCount,
                                                            ) > 160
                                                                ? 'bg-[#E33D2B]'
                                                                : 'bg-[linear-gradient(to_right,#D4B509_0%,#7BB02C_100%)]'
                                                        "
                                                    ></span>
                                                    <span
                                                        class="inline-block transition-all duration-300 rounded-tr-sm rounded-br-sm w-8 h-1.5"
                                                        :class="
                                                            parseInt(
                                                                generalDescriptionCount,
                                                            ) > 160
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
                                        class="mt-1.5 w-full border min-h-[92px] border-base-30 text-sm rounded shadow-1 py-2.5 px-4"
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
                                    class="py-[10px] px-6 mt-4"
                                    type="submit"
                                >
                                    Save
                                </Button>
                            </form>
                        </div>

                        <!-- social -->
                        <div v-if="item.label === 'Social'" class="">
                            <div
                                class="mt-2 p-1 rounded-lg inline-block bg-[#F9FAFB] space-x-1"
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
                                        class="inline-flex gap-2 py-2 rounded-md cursor-pointer text-sm font-semibold peer-checked:bg-white peer-checked:text-primary-100 peer-checked:shadow-8 hover:text-primary-100 hover:shadow-8 hover:bg-white transition-all duration-300 ease-in-out px-12"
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
                                        class="inline-flex gap-2 py-2 rounded-md cursor-pointer text-sm font-semibold peer-checked:bg-white peer-checked:text-primary-100 peer-checked:shadow-8 hover:text-primary-100 hover:shadow-8 hover:bg-white transition-all duration-300 ease-in-out px-12"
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
                                            class=" bg-primary-10 py-6 rounded-lg mt-2"
                                        >
                                        <div class="border rounded-lg bg-white pb-6 border-base-30 max-w-[685px] mx-auto">
                                           <div class="flex items-center justify-between p-4 rounded-t-lg bg-white">
                                               <div
                                                   class="flex items-center  gap-4 "
                                               >
                                                   <img
                                                       class="rounded-full w-12 h-12 bg-base-20"
                                                       src="/images/avatar.png"
                                                       alt=""
                                                   />
                                                   <div>
                                                       <h4
                                                           class=" text-base-100"
                                                       >
                                                           Elena Santiago
                                                       </h4>
                                                       <span class="text-base-70 text-sm"
                                                           >November 18</span
                                                       >
                                                   </div>
                                               </div>
                                               <span class="text-base-50">
                                                <HorizontalDotSvg />
                                               </span>
                                           </div>
                                           <div class="flex items-center bg-primary-10">
                                               <figure
                                                   class="w-[180px]  h-[180px] overflow-hidden "
                                                   v-if="
                                                       props.seoSelectedImage
                                                           .facebook
                                                   "
                                               >
                                                   <img
                                                       class="w-full h-full object-cover"
                                                       :src="
                                                           props.seoSelectedImage
                                                               .facebook.path
                                                       "
                                                       alt=""
                                                   />
                                               </figure>
                                               <div class="p-4  overflow-hidden "
                                               :class="{
                                                   'max-w-[calc(100%_-_180px)]': props.seoSelectedImage.facebook,
                                               }"
                                               >
                                                   <a
                                                       v-if="props.url"
                                                       :href="props.url"
                                                       class="text-[13px] text-base-100 opacity-50 block truncate  hover:text-primary-100"
                                                       target="_blank"
                                                   >
                                                       {{ props.url }}
                                                   </a>
                                                   <h4 class="">
                                                       {{
                                                           getPreviewSocialTitle(
                                                               'facebook',
                                                           )
                                                       }}
                                                   </h4>
                                                   <p class="text-sm text-base-90 mt-1">
                                                       <span class="line-clamp-2">
                                                           {{
                                                               socialFormData
                                                                   .facebook
                                                                   .description
                                                           }}
                                                       </span>
                                                   </p>
                                               </div>

                                           </div>
                                        </div>
                                        </div>
                                        
                                        <div
                                            class="mt-3"
                                            v-if="
                                                !props.seoSelectedImage.facebook
                                            "
                                        >
                                            <div
                                                class="rounded p-4 cursor-pointer text-center border border-base-30 w-full"
                                                @click.prevent="openSeoGallery"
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
                                                    ><br/>
                                                    <span class="text-xs font-medium text-base-50">PNG or JPG (max. 1200 x 630px)</span>
                                                </p>
                                            </div>
                                        </div>
                                        <div
                                            class="mt-3"
                                            v-if="
                                                props.seoSelectedImage.facebook
                                            "
                                        >
                                            <div
                                                class="w-[212px] group h-[128px] mx-auto relative"
                                            >
                                                <img
                                                    :src="
                                                        props.seoSelectedImage
                                                            .facebook.path
                                                    "
                                                    class="rounded-md w-full h-full object-cover"
                                                />
                                            </div>
                                            <div
                                                class="mt-3 flex items-center justify-center gap-4"
                                            >
                                                <Button
                                                    @click.prevent="
                                                        openSeoGallery
                                                    "
                                                >
                                                    Replace
                                                </Button>

                                                <Button
                                                    :danger="true"
                                                    @click.prevent="
                                                        removeSocialImage(
                                                            socialFormData
                                                                .facebook.id,
                                                        )
                                                    "
                                                >
                                                    Delete
                                                </Button>
                                            </div>
                                        </div>
                                        <div
                                            class="  mt-4 "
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
                                                class="mt-1.5"
                                            />
                                            <ValidationError
                                                :errors="
                                                    socialValidationErrors
                                                        .facebook.title
                                                "
                                            />
                                        </div>
                                        <div class=" my-4 border-t border-base-30"></div>
                                        <div
                                            class=""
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
                                            class="py-[11px] px-6 mt-3"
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
                                    <div class="bg-primary-10 py-6 rounded-lg mt-2">
                                        <div
                                            class="border rounded-lg bg-white pt-0 p-4  border-base-30 max-w-[685px] mx-auto "
                                        >
                                        <div class="flex items-center justify-between p-4 rounded-t-lg bg-white">
                                               <div
                                                   class="flex items-center  gap-4 "
                                               >
                                                   <img
                                                       class="rounded-full w-12 h-12 bg-base-20"
                                                       src="/images/avatar.png"
                                                       alt=""
                                                   />
                                                   <div>
                                                       <h4
                                                           class=" text-base-100"
                                                       >
                                                           Elena Santiago
                                                       </h4>
                                                       <span class="text-base-70 text-sm"
                                                           >November 18</span
                                                       >
                                                   </div>
                                               </div>
                                               <span class="text-base-50">
                                                <HorizontalDotSvg />
                                               </span>
                                           </div>
                                            <figure
                                                class="max-h-[400px] overflow-hidden mb-4"
                                                v-if="
                                                    props.seoSelectedImage
                                                        .twitter
                                                "
                                            >
                                                <img
                                                    class="object-center max-h-[400px] w-full object-cover"
                                                    :src="
                                                        props.seoSelectedImage
                                                            .twitter.path
                                                    "
                                                    alt=""
                                                />
                                            </figure>
                                            <div class="">
                                                <a
                                                    v-if="props.url"
                                                    :href="props.url"
                                                    class="text-[13px] text-base-100 opacity-50 block truncate hover:text-primary-100"
                                                    target="_blank"
                                                >
                                                    {{ props.url }}
                                                </a>
                                                <h4 class="">
                                                    {{
                                                        getPreviewSocialTitle(
                                                            'twitter',
                                                        )
                                                    }}
                                                </h4>
                                                <p class="text-sm mt-1 text-base-90">
                                                    <span class="line-clamp-2">
                                                        {{
                                                            socialFormData
                                                                .twitter
                                                                .description
                                                        }}
                                                    </span>
                                                </p>
                                            </div>
                                        </div>

                                    </div>
                                        <!-- <div
                                            class="bg-[#FFF5EB] border border-[#E3B98E] py-3 px-4 rounded-md mt-2"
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
                                                    class="underline-offset-4 hover:underline-offset-[6px] underline"
                                                    to="/"
                                                    >Read More
                                                </router-link>
                                            </div>
                                        </div> -->
                                        <div
                                            class="mt-3"
                                            v-if="
                                                !props.seoSelectedImage.twitter
                                            "
                                        >
                                            <div
                                                class="rounded p-4 cursor-pointer text-center border border-base-30 w-full"
                                                @click.prevent="openSeoGallery"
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
                                                    <br/>
                                                    <span class="text-xs font-medium text-base-50">PNG or JPG (max. 1600 x 900px)</span>
                                                </p>
                                            </div>
                                        </div>
                                        <div
                                            class="mt-3"
                                            v-if="
                                                props.seoSelectedImage.twitter
                                            "
                                        >
                                            <div
                                                class="w-[212px] group h-[128px] mx-auto relative"
                                            >
                                                <img
                                                    :src="
                                                        props.seoSelectedImage
                                                            .twitter.path
                                                    "
                                                    class="rounded-lg w-full h-full object-cover"
                                                />
                                            </div>
                                            <div
                                                class="mt-3 flex items-center justify-center gap-4"
                                            >
                                                <Button
                                                    @click.prevent="
                                                        openSeoGallery
                                                    "
                                                >
                                                    Replace
                                                </Button>

                                                <Button
                                                    :danger="true"
                                                    @click.prevent="
                                                        removeSocialImage(
                                                            socialFormData
                                                                .twitter.id,
                                                        )
                                                    "
                                                >
                                                    Delete
                                                </Button>
                                            </div>
                                        </div>
                                        <div
                                            class="mt-4"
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
                                        <div  class="my-4 border-t border-base-30"></div>
                                        <div
                                            class=""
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
                                                class="mt-1.5 w-full border border-base-30 text-sm rounded shadow-1 min-h-[92px] py-2.5 px-4"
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
                                            class="py-[11px] px-6 mt-3"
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
                            <form class="mt-4" @submit.prevent="saveAdvancedSeoSetting">
                                <h4 class=" font-semibold">
                                    ROBOTS Meta
                                </h4>
                                <div class="grid grid-cols-3 gap-4 mt-3">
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
                                                    class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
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
                                                    class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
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
                                                    class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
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
                                                    class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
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
                                                    class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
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
                                                    class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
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
                                <div
                                    class="border-b border-base-30 my-4"
                                ></div>
                                <div class="">
                                    <label class="font-semibold " for=""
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
                                        class="mt-3"
                                        v-model="formData.canonical_url"
                                        :placeholder="props.url"
                                        type="text"
                                    />
                                </div>
                                <Button
                                    class="py-[11px ] px-6 mt-4"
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
<style lang="scss" scoped>
@use "../../../scss/font/arial.scss";
</style>
