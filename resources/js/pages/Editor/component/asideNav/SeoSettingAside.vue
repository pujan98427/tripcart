<script lang="ts" setup>
import { onMounted, ref } from "vue";
import ChevronRightSvg from "@/svgs/ChevronRightSvg.vue";
import { useBuilderStore } from "@/store/useBuilderStore.js";
import GoogleSvg from "@/svgs/GoogleSvg.vue";
import RankSvg from "@/svgs/RankSvg.vue";
import PageSeoSetting from "@/pages/PageSeoSetting/PageSeoSetting.vue";
import { useAuthStore } from "@/store/useAuthStore.ts";
import { useAccountStore } from "@/store/account.store.ts";
import { Image } from "@/services/gallery/types.ts";
import SelectFile from "@/pages/Gallery/SelectFile.vue";

const builderStore = useBuilderStore();
const authStore = useAuthStore();
const accountStore = useAccountStore();
const switchSeoSettingsTab = () => {
    builderStore.openSeoSettingTab = !builderStore.openSeoSettingTab;
    builderStore.showPageSettingTab = !builderStore.showPageSettingTab;
};
const emits = defineEmits([
    "updateColorSettings",
    "updateTypographySettings",
    "updateButtonSettings",
    "updateScrollToTopSettings"
]);

const homeSeo = ref(false);
let seoSocialType = ref(null);
let seoSelectedImage = ref({ facebook: null, twitter: null });
const seoImage = ref(null);
const selectedImage = ref(null);
const galleryFormData = ref({});
let seoData = ref({
    name: "",
    description: "",
    slug: "",
});

// onMounted(() => {
//   accountStore.dispatchGetAgencyProfile();
// });
function toggleSeoModal() {
  // if (accountStore.companyProfile.id == undefined) {
  //   accountStore.dispatchGetAgencyProfile();
  // }

  homeSeo.value = !homeSeo.value;
}

function closeSeoModal() {
    document.body.classList.remove("overflow-hidden");
    homeSeo.value = false;
    seoSocialType.value = null;
}

function toggleSeoImageDialog(socialType) {
    seoImage.value.openDialog(socialType);
}
const removeSeoSelectedImage = (socialType) => {
    seoSelectedImage.value[socialType] = null;
};
function selectThisImage(image: Image, socialType = null) {
  seoSocialType = socialType;
  if (seoSocialType) {
    seoSelectedImage.value[seoSocialType] = image;
  } else {
    selectedImage.value = image;
    galleryFormData.value = <Image>{};
  }
}
</script>

<template>
  <ul
    v-if="!builderStore.openSeoSettingTab"
    class="space-y-2 border-b border-base-30"
  >
    <li
      class="flex group justify-between text-sm font-medium gap-2 items-center cursor-pointer px-6 py-3.5 bg-base-10 hover:bg-[#F1F1F1]"
      @click="switchSeoSettingsTab"
    >
            <span class="w-5 relative">
                <span class="">
                  <GoogleSvg />
                </span>
            </span>
      <span class="w-full">SEO Settings</span>
      <span class="text-base-50 w-5">
                <ChevronRightSvg />
            </span>
    </li>
  </ul>
  <ul v-if="builderStore.openSeoSettingTab">
    <li
      class="flex justify-between items-center cursor-pointer text-sm font-medium py-3.5 px-6 bg-base-10 hover:bg-[#F1F1F1]"
      @click="switchSeoSettingsTab"
    >
            <span class="inline-block rotate-180">
                <ChevronRightSvg />
            </span>
      <span
        class="ml-3 pl-3 border-l border-base-30 w-full inline-flex items-center"
      >
                <span class="pr-2">
                    <GoogleSvg />
                </span>
                SEO Settings</span
      >
    </li>
    <div class="border-b border-base-30"></div>
    <li
      class="flex justify-between items-center cursor-pointer text-sm font-medium py-3.5 px-6 hover:bg-[#F1F1F1]"
      @click="toggleSeoModal"
    >
            <span class="w-10 h-5">
                <RankSvg />
            </span>

      <span class="pl-2 w-full">Configure SEO</span>
      <!--            <span class="text-base-50 w-5">-->
      <!--                <ChevronRightSvg />-->
      <!--            </span>-->
    </li>
  </ul>
  <template>
    <PageSeoSetting
      v-if="homeSeo"
      :description="seoData.description"
      :agency-id="accountStore.companyProfile.id"
      :seo-selected-image="seoSelectedImage"
      :slug="seoData.slug"
      :title="seoData.name"
      :url="`${authStore.user.agency_domain}/`"
      page-type="home"
      @close-modal="closeSeoModal"
      @open-seo-gallery="toggleSeoImageDialog"
      @remove-seo-selected-image="removeSeoSelectedImage"
      @select-seo-image="selectThisImage"
    />
    <select-file
      ref="seoImage"
      title="Featured Image"
      @file-selected="selectThisImage"
    />
  </template>
</template>
