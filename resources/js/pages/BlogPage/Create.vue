<script lang="ts" setup>
import Header from "./Header.vue";
import EditSvg from "@/svgs/EditSvg.vue";
import CheckedSvg from "@/svgs/CheckedSvg.vue";
import CrossSvg from "@/svgs/CrossSvg.vue";
import { computed, onMounted, ref, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import { debounce } from "lodash";
import { createToaster } from "@/toast";
import { useAuthStore } from "@/store/useAuthStore";
import Input from "@/components/Input.vue";
import ValidationError from "@/components/ValidationError.vue";
import PageSeoSetting from "@/pages/PageSeoSetting/PageSeoSetting.vue";
import TableLoader from "@/components/TableLoader.vue";
import { useSeoStore } from "@/store/seo.store.ts";
import Api from "@/services/Api.ts";
import SelectFile from "@/pages/Gallery/SelectFile.vue";
import NewPostEditor from "@/components/NewPostEditor.vue";
import { useAccountStore } from "@/store/account.store.ts";
import Modal from "@/components/Modal.vue";
import RadioToggle from "@/components/RadioToggle.vue";
import Button from "@/components/Button.vue";

const editTitle = ref(false);
const slug = ref(null);
const route = useRoute();
const btnText = ref("Publish");
const fileUploadUrl = ref("");
const createMode = ref(true);
const loaded = ref(false);
const parentSlug = ref(null);
const router = useRouter();
const toast = createToaster();
const seoData = ref<Array<any>>([]);
const authStore = useAuthStore();
const seoStore = useSeoStore();
const accountStore = useAccountStore();
const pageSeo = ref(false);
let seoSocialType = ref(null);
const originalImageId = ref(null);
const selectedImage = ref(null);
const showTempPreviewLink = ref(false);
const tempPreviewMessage = ref("");
const customFormModal = ref(false);
const customForms = ref([]);
const selectedCustomForm = ref(null);
const addCustomForm = ref(null);

let seoSelectedImage = ref({
  facebook: null,
  twitter: null
});
const insertImageToEditor = ref(false);
let editorImage = ref(null);

const selectCustomForm = async (form) => {
  selectedCustomForm.value = form;
  customFormModal.value = false;
  let customFormHtml = [],
    customFormId = null;
  await Api()
    .post("blog-page/get-custom-form", { slug: form })
    .then((response: AxiosResponse) => {
      customFormHtml = response.data.data.customFormHtml;
      customFormId = response.data.data.customFormId;
    })
    .catch((error: AxiosError) => {
      // @ts-expect-error
      toast.error(error.response.data.message);
    });
  addCustomForm.value.addCustomForm(customFormHtml, customFormId);
};

function toggleSeoModal() {
  pageSeo.value = !pageSeo.value;
}

const removeSelectedImage = () => {
  selectedImage.value = null;
};
const pageUrl = computed(() => {
  const { agency_domain } = authStore.user;
  const { slug } = formData.value;
  const parentSlugValue = parentSlug.value;

  if (parentSlugValue != null) {
    return `${agency_domain}/${parentSlugValue}/${slug}/`;
  } else {
    return `${agency_domain}/${slug}/`;
  }
});

interface FormDataInterface {
  id: number;
  title: string;
  slug: string;
  status: boolean;
  published: boolean;
  description: object;
  gallery_id: string;
  parent_id: number;
  published_on: string;
}

interface ValidationErrorsInterface {
  title?: Array<string>;
  slug?: Array<string>;
  description?: Array<string>;
  parent_id?: Array<string>;
  images?: Array<string>;
}


const defaultPublishedDate = () => {
  // Get today's date
  let today = new Date();

  // Extract day, month, and year
  let day = today.getDate();
  let month = today.toLocaleString("default", { month: "long" });
  let year = today.getFullYear();

  // Add "th" to day if it's 1st, 2nd, 3rd, or 21st, 22nd, 23rd, 31st
  let daySuffix = "";
  if (day === 1 || day === 21 || day === 31) {
    daySuffix = "st";
  } else if (day === 2 || day === 22) {
    daySuffix = "nd";
  } else if (day === 3 || day === 23) {
    daySuffix = "rd";
  } else {
    daySuffix = "th";
  }

  // Format the date
  return day + daySuffix + " " + month + " " + year;
};


const formData = ref<FormDataInterface>({
  id: null,
  title: "",
  slug: "",
  status: true,
  published: false,
  description: {},
  gallery_id: "",
  parent_id: null,
  published_on: defaultPublishedDate()
});

const validationErrors = ref<ValidationErrorsInterface>(<ValidationErrorsInterface>{});

onMounted(() => {
  slug.value = route.params.slug;
  fetchSeo();
  if (typeof slug.value != "undefined") {
    fetchParentData(slug.value);
    fetchBlogPage(slug.value);
    btnText.value = "Update";
    createMode.value = false;
  } else {
    fetchParentData();
    loaded.value = true;
  }
});

// generate slug from title and skip other characters than alphabets, numbers and hyphen
const generateSlug = (title: string): string => {
  return title.trim().toLowerCase().replace(/\s+/g, "-").replace(/[^a-z0-9-]/g, "").replace(/-{2,}/g, "-");
};

watch(
  () => formData.value.title,
  debounce((newTitle) => {
    if (typeof slug.value == "undefined") {
      formData.value.slug = generateSlug(newTitle);
    }
  }, 600)
);

// watch(
//     () => formData.value.parent_id,
//     debounce((parentId) => {
//             parentSlug.value = pages.value.find((page) => page.id == parentId).slug;
//     }, 600)
// );

watch(
  () => formData.value.slug,
  debounce((newTitle) => {
    formData.value.slug = generateSlug(newTitle);
  }, 600)
);

const fetchBlogPage = (slug: string): void => {
  loaded.value = false;
  Api()
    .get(`/blog-pages/${slug}`)
    .then((response: AxiosResponse) => {
      formData.value = response.data.data.page;
      loaded.value = true;
      parentSlug.value = response.data.data.parentSlug;
      if (response.data.data.page.image_id) {
        const imageId = response.data.data.page.image_id;
        selectedImage.value = {
          id: imageId,
          path: response.data.data.page.image
        };
        originalImageId.value = imageId;
      }
    })
    .catch((error: AxiosError) => {
      /**
       * @ts-expect-error
       */
      toast.error("Unable to fetch data");
    });
};

const createPage = (): void => {
  // JSON.stringify the description object if it is not a string
  if (typeof formData.value.description !== "string") {
    formData.value.description = JSON.stringify(formData.value.description);
  }

  formData.value.gallery_id = selectedImage.value?.id ?? "";
  Api()
    .post("/blog-pages", { ...formData.value })
    .then((response: AxiosResponse) => {

      // toast.success("Created successfully");
      showTempPreviewLink.value = true;
      tempPreviewMessage.value = "Page created successfully";
      setTimeout(() => {
        showTempPreviewLink.value = false;
      }, 10000);

      router.push({
        name: "update-blog-page",
        params: { slug: formData.value.slug }
      });
      createMode.value = false;
      slug.value = formData.value.slug;
      fetchBlogPage(slug.value);
      btnText.value = "Update";
    })
    .catch((error: AxiosError) => {
      if (error.response?.status === 422) {
        // @ts-expect-error
        validationErrors.value = error.response.data.errors;
      }
    });
};

const updatePage = (): void => {
  if (typeof formData.value.description !== "string") {
    formData.value.description = JSON.stringify(formData.value.description);
  }
  formData.value.gallery_id = selectedImage.value?.id ?? "";
  if (
    originalImageId.value &&
    originalImageId.value != selectedImage.value?.id
  ) {
    formData.value.previous_image_id = originalImageId.value ?? "";
  }
  Api()
    .put(`/blog-pages/${slug.value}`, { ...formData.value })
    .then((response: AxiosResponse) => {
      router.push({
        name: "update-blog-page",
        params: { slug: formData.value.slug }
      });
      slug.value = formData.value.slug;
      fetchBlogPage(slug.value);
      showTempPreviewLink.value = true;
      tempPreviewMessage.value = "Page updated successfully";
      setTimeout(() => {
        showTempPreviewLink.value = false;
      }, 10000);
      // toast.success("Updated successfully");
    })
    .catch((error: AxiosError) => {
      // @ts-expect-error
      validationErrors.value = error.response.data.errors;
    });
};

const fetchSeo = (): void => {
  seoData.value = seoStore.seoData;
};
const saveNote = (note) => {
  formData.value.description = note;
};

const submitForm = (publishedVal) => {
  formData.value.published = publishedVal;
  validationErrors.value = [];
  if (typeof route.params.slug != "undefined") {
    updatePage();
  } else {
    createPage();
  }
};

const pages = ref();

const fetchParentData = (slug = null) => {
  Api()
    .post("blog-page/get-parent-data", { slug: slug })
    .then((response: AxiosResponse) => {
      pages.value = response.data.data.pages;
      fileUploadUrl.value = response.data.data.fileUploadUrl;
      customForms.value = response.data.data.customForms;
    })
    .catch((error: AxiosError) => {
      // @ts-expect-error
      toast.error(error.response.data.message);
    });
};

const removeImageFromGallery = (id): void => {
  if (originalImageId.value && originalImageId.value == id) {
    Api()
      .post(`/delete-blog-page-image`, {
        image_id: id,
        slug: slug.value
      })
      .then((response: AxiosResponse) => {
        originalImageId.value = "";
        toast.success("Deleted successfully");
      })
      .catch((error: AxiosError) => {
        // @ts-expect-error
        toast.error("Unable to delete image");
      });
  }
  removeSelectedImage();
  validationErrors.value.images = [];
};

/**
 * Modal functions
 */
const pageCover = ref(null);
const toggleImageModalPost = (args = null): void => {
  //check if socialType is object
  if (typeof args == "object" && args != null) {
    seoSocialType = args.socialType;
    editorImage = args;
    insertImageToEditor.value = true;
  } else {
    seoSocialType = args;
  }
  validationErrors.value.images = [];
  pageCover.value.openDialog(seoSocialType);
};

const addForm = (args = null) => {
  customFormModal.value = true;
  addCustomForm.value = args;
};

function closeSeoModal() {
  document.body.classList.remove("overflow-hidden");
  pageSeo.value = false;
}

interface galleryFormDataInterface {
  id: number | null;
  title: string;
  caption: string;
  alt_text: string;
  size: string;
  height: string;
  width: string;
  path: string;
  created_at: string;
}

const galleryFormData = ref<galleryFormDataInterface>({
  id: null,
  title: "",
  caption: "",
  alt_text: "",
  height: "",
  width: "",
  size: "",
  path: "",
  created_at: ""
});


function selectThisImage(image, socialType = null) {
  seoSocialType = socialType;

  if (seoSocialType && socialType != "image") {
    seoSelectedImage.value[seoSocialType] = image;
  } else {
    // check if image is being inserted to editor
    if (insertImageToEditor.value) {
      editorImage.showImage(image.path, image.caption);
      insertImageToEditor.value = false;
    } else {
      selectedImage.value = image;
    }
    galleryFormData.value = {
      id: null,
      title: "",
      caption: "",
      alt_text: "",
      height: "",
      width: "",
      size: "",
      path: "",
      created_at: ""
    };
  }
}

const removeSeoSelectedImage = (socialType) => {
  seoSelectedImage.value[socialType] = null;
};

const imageId = ref(null);

function PageTitle(text) {
  formData.value.title = text;
}

function closeModal() {
  customFormModal.value = false;
}

function fileSelected(file) {
  console.log(file);
}

</script>
<template>
  <div class="max-w-[1127px] mt-16  mx-auto px-8" v-if="!loaded">

    <TableLoader />
  </div>

  <div v-else class="bg-white min-h-full">
    <select-file ref="pageCover" title="Featured Image" @file-selected="selectThisImage" />
    <Header
      @image-selected="fileSelected"
      :selectedImage="selectedImage"
      :formData="formData"
      :validationErrors="validationErrors"
      :btnText="btnText"
      :createMode="createMode"
      :pageSeo="pageSeo"
      :pageUrl="pageUrl"
      :pages="pages"
      @submit="submitForm"
      @toggleSeoModal="toggleSeoModal"
      @toggleImageModalPost="toggleImageModalPost"
      @removeImageFromGallery="removeImageFromGallery"
    />
    <main>

      <section class="">
        <div class="max-w-[1127px] px-8 bg-white ml-auto 2xl:mx-auto">

          <div class="mt-14">
            <h2
              class="text-48 openInput pageTitle"
              placeholder="Add title"
              contenteditable="true"
              @input="PageTitle($event.target.innerText)"
              autofocus
            >
              {{ formData.title }}
            </h2>
            <!-- <input
                v-model="formData.title"
                autofocus
                class="text-48 openInput postTitle block"
                placeholder="Add Title"
                type="text"
            /> -->
            <ValidationError
              :errors="validationErrors.title"
            />
            <span class="inline-flex items-center gap-4">
                            <span>
                                <a
                                  target="_blank"
                                  class="text-base-50"
                                  :href="pageUrl"
                                >
                                    {{ pageUrl }}
                                </a>
                                <span
                                  v-if="editTitle"
                                  class="inline-flex gap-4 ml-2"
                                >
                                    <input
                                      class="border border-base-30 shadow-1 py-2 rounded px-4 min-w-[212px] inline-block"
                                      v-model="formData.slug"
                                      type="text"
                                    />
                                    <span
                                      class="inline-flex gap-4 items-center"
                                    >
                                        <span
                                          class="cursor-pointer"
                                          @click="editTitle = !editTitle"
                                        >
                                            <CheckedSvg
                                              class="w-4 h-4 text-alert-green hover:text-alert-green/90"
                                            />
                                        </span>
                                        <span
                                          class="cursor-pointer"
                                          @click="editTitle = !editTitle"
                                        >
                                            <CrossSvg
                                              class="w-4 h-4 text-alert-red hover:text-alert-red/90"
                                            />
                                        </span>
                                    </span>
                                </span>
                            </span>
                            <span
                              class="text-base-50 hover:text-primary-100 cursor-pointer"
                              v-if="!editTitle"
                              @click="editTitle = !editTitle"
                            >
                                <EditSvg />
                            </span>
                        </span>
            <ValidationError
              :errors="validationErrors.slug"
            />
            <p class="text-base-50 mt-6 font-medium"><strong>{{ authStore.user.name }}</strong> published
              this on <strong>{{ formData.published_on }}.</strong></p>
            <div class="py-14">
              <!--                            <PostEditor-->
              <!--                                v-if="loaded"-->
              <!--                                :note="formData.description"-->
              <!--                                :fileUploadUrl="fileUploadUrl"-->
              <!--                                @save-note="saveNote"-->
              <!--                            />-->
              <NewPostEditor
                v-if="loaded"
                :note="formData.description"
                :customForm="true"
                @save-note="saveNote"
                :selectedImage="selectedImage"
                @toggleImageModalPost="toggleImageModalPost"
                @showCustomFormModal="addForm"
              />
            </div>
            <!--                        <transition-->
            <!--                            enter-active-class="transition ease-out duration-100"-->
            <!--                            enter-from-class="transform opacity-0 scale-95"-->
            <!--                            enter-to-class="transform opacity-100 scale-100"-->
            <!--                            leave-active-class="transition ease-in duration-75"-->
            <!--                            leave-from-class="transform opacity-100 scale-100"-->
            <!--                            leave-to-class="transform opacity-0 scale-95"-->
            <!--                        >-->
            <!--                            <Modal-->
            <!--                                v-if="imageModal"-->
            <!--                                title="Featured Image"-->
            <!--                                :max-width="'max-w-screen relative bg-white rounded-2xl'"-->
            <!--                                :max-height="'!static pb-24'"-->
            <!--                                :fullHeight="true"-->
            <!--                                @closeModal="closeFeaturedImageModal"-->
            <!--                                class="post-image-modal"-->
            <!--                            >-->
            <!--                                <div class="flex mt-6">-->
            <!--                                    <span class="">-->
            <!--                                        <input-->
            <!--                                            id="galleryLibrary"-->
            <!--                                            v-model="-->
            <!--                                                galleryDirective.selectedOption-->
            <!--                                            "-->
            <!--                                            class="hidden peer"-->
            <!--                                            name=""-->
            <!--                                            type="radio"-->
            <!--                                            value="library"-->
            <!--                                            @change="handleTabChange"-->
            <!--                                        />-->
            <!--                                        <label-->
            <!--                                            class="block pb-3.5 cursor-pointer text-sm font-semibold border-b-2 text-base-50 border-white peer-checked:border-primary-100 hover:border-primary-100 peer-checked:text-primary-100 hover:text-primary-100 transition-all duration-300 w-full text-center ease-in-out px-1"-->
            <!--                                            for="galleryLibrary"-->
            <!--                                        >-->
            <!--                                            Media Library-->
            <!--                                        </label>-->
            <!--                                    </span>-->
            <!--                                    <span class="">-->
            <!--                                        <input-->
            <!--                                            id="galleryUpload"-->
            <!--                                            v-model="-->
            <!--                                                galleryDirective.selectedOption-->
            <!--                                            "-->
            <!--                                            class="hidden peer"-->
            <!--                                            name=""-->
            <!--                                            type="radio"-->
            <!--                                            value="upload"-->
            <!--                                            @change="handleTabChange"-->
            <!--                                        />-->
            <!--                                        <label-->
            <!--                                            class="block pb-3.5 cursor-pointer text-sm font-semibold text-base-50 border-b-2 border-white peer-checked:border-primary-100 hover:border-primary-100 peer-checked:text-primary-100 hover:text-primary-100 transition-all duration-300 w-full text-center ease-in-out px-6"-->
            <!--                                            for="galleryUpload"-->
            <!--                                        >-->
            <!--                                            Upload Files-->
            <!--                                        </label>-->
            <!--                                    </span>-->
            <!--                                </div>-->
            <!--                                <div class="border-b border-base-30 mb-6"></div>-->
            <!--                                <div-->
            <!--                                    class=""-->
            <!--                                    v-if="-->
            <!--                                        galleryDirective.selectedOption ===-->
            <!--                                        'library'-->
            <!--                                    "-->
            <!--                                >-->
            <!--                                    <template v-if="images.length > 0">-->
            <!--                                        <div class="flex gap-6">-->
            <!--                                            <div class="flex-1">-->
            <!--                                                <ul-->
            <!--                                                    class="flex flex-wrap gap-4"-->
            <!--                                                >-->
            <!--                                                    <li-->
            <!--                                                        v-for="(image, key) in images"-->
            <!--                                                        :key="key"-->
            <!--                                                        class="h-full w-full cursor-pointer rounded-xl"-->
            <!--                                                        :class="galleryDirective.attachmentDetail && imageModal ? 'flex-[1_0_calc(100%_/_8)] max-w-[calc(100%_/_7)]' : 'flex-[1_0_calc(100%_/_10)] max-w-[calc(100%_/_10)]'"-->
            <!--                                                    >-->
            <!--                                                        <div-->
            <!--                                                            class="relative rounded-lg"-->
            <!--                                                            @click="toggleAttachmentDetail(image)"-->
            <!--                                                        >-->
            <!--                                                            <div-->
            <!--                                                                class="absolute top-0 right-0 left-0 bottom-0 z-10"-->
            <!--                                                            >-->
            <!--                                                                <input-->
            <!--                                                                    name="destinationImage"-->
            <!--                                                                    :id="image.id"-->
            <!--                                                                    :value="image"-->
            <!--                                                                    v-model="clickedImage"-->
            <!--                                                                    class="peer hidden"-->
            <!--                                                                    type="radio"-->
            <!--                                                                />-->
            <!--                                                                <label-->
            <!--                                                                    :for="image.id"-->
            <!--                                                                    class="rounded-lg peer-checked:border-primary-100 peer-checked:border-[5px] cursor-pointer absolute top-0 left-0 right-0 bottom-0"-->
            <!--                                                                    :class="clickedImage == image.id ? 'border-primary-100 border-[5px] ': ''"-->
            <!--                                                                ></label>-->
            <!--                                                            </div>-->
            <!--                                                            <div-->
            <!--                                                                class="before:content-[''] before:block before:pt-[70%] rounded-lg"-->
            <!--                                                            >-->
            <!--                                                                <div-->
            <!--                                                                    class="absolute top-0 left-0 bottom-0 right-0 rounded-lg overflow-hidden"-->
            <!--                                                                >-->
            <!--                                                                    <div-->
            <!--                                                                        class="absolute top-0 left-0 w-full h-full translate-x-2/4 rounded-lg translate-y-2/4"-->
            <!--                                                                    >-->
            <!--                                                                        <img-->
            <!--                                                                            :src="image.path"-->
            <!--                                                                            :alt="key +'image'"-->
            <!--                                                                            class="absolute top-0 left-0 -translate-x-2/4 -translate-y-2/4 rounded-lg"-->
            <!--                                                                        />-->
            <!--                                                                    </div>-->
            <!--                                                                </div>-->
            <!--                                                            </div>-->
            <!--                                                        </div>-->
            <!--                                                    </li>-->
            <!--                                                </ul>-->
            <!--                                            </div>-->
            <!--                                            <transition enter-active-class="transition ease-out duration-100"-->
            <!--                                                        enter-from-class="transform opacity-0 scale-95"-->
            <!--                                                        enter-to-class="transform opacity-100 scale-100"-->
            <!--                                                        leave-active-class="transition ease-in duration-75"-->
            <!--                                                        leave-from-class="transform opacity-100 scale-100"-->
            <!--                                                        leave-to-class="transform opacity-0 scale-95">-->

            <!--                                                <div-->
            <!--                                                    class="bg-primary-10 max-w-[352px] w-full rounded-lg p-6"-->
            <!--                                                    v-if="-->
            <!--                                                    galleryDirective.attachmentDetail &&-->
            <!--                                                    imageModal-->
            <!--                                                "-->
            <!--                                                >-->
            <!--                                                    <div class="flex items-center justify-between">-->
            <!--                                                        <h4 class="text-lg text-base-90">-->
            <!--                                                            Details-->
            <!--                                                        </h4>-->
            <!--                                                        <button class="text-alert-red hover:opacity-70 "-->
            <!--                                                                @click="galleryDirective.attachmentDetail = false"-->
            <!--                                                        >-->
            <!--                                                            <CrossSvg />-->
            <!--                                                        </button>-->
            <!--                                                    </div>-->
            <!--                                                    <div-->
            <!--                                                        class="my-4 border-base-30 border-b"-->
            <!--                                                    ></div>-->
            <!--                                                    <div class="space-y-3">-->
            <!--                                                        <div-->
            <!--                                                            class="flex text-sm justify-between gap-3"-->
            <!--                                                        >-->
            <!--                                                            <label-->
            <!--                                                                class="basis-[102px]"-->
            <!--                                                            >File name:</label-->
            <!--                                                            >-->
            <!--                                                            <strong-->
            <!--                                                                class="flex-1 text-right"-->
            <!--                                                            >-->
            <!--                                                                {{ galleryFormData.title }}-->
            <!--                                                            </strong>-->
            <!--                                                        </div>-->
            <!--                                                        <div-->
            <!--                                                            class="flex text-sm justify-between gap-3"-->
            <!--                                                        >-->
            <!--                                                            <label-->
            <!--                                                                class="basis-[102px]"-->
            <!--                                                            >File size:</label-->
            <!--                                                            >-->
            <!--                                                            <strong-->
            <!--                                                                class="flex-1 text-right"-->
            <!--                                                            >-->
            <!--                                                                {{ galleryFormData.size }}-->
            <!--                                                            </strong>-->
            <!--                                                        </div>-->
            <!--                                                        <div-->
            <!--                                                            class="flex text-sm justify-between gap-3"-->
            <!--                                                        >-->
            <!--                                                            <label-->
            <!--                                                                class="basis-[102px]"-->
            <!--                                                            >Uploaded on:</label-->
            <!--                                                            >-->
            <!--                                                            <strong-->
            <!--                                                                class="flex-1 text-right"-->
            <!--                                                            >-->
            <!--                                                                {{ galleryFormData.created_at }}-->
            <!--                                                            </strong-->
            <!--                                                            >-->
            <!--                                                        </div>-->
            <!--                                                        <div-->
            <!--                                                            class="flex text-sm justify-between gap-3"-->
            <!--                                                        >-->
            <!--                                                            <label-->
            <!--                                                                class="basis-[102px]"-->
            <!--                                                            >Dimensions:</label-->
            <!--                                                            >-->
            <!--                                                            <strong-->
            <!--                                                                class="flex-1 text-right"-->
            <!--                                                                v-if="-->
            <!--                                                                galleryFormData.width &&-->
            <!--                                                                galleryFormData.height-->
            <!--                                                            "-->
            <!--                                                            >-->
            <!--                                                                {{-->
            <!--                                                                    galleryFormData.width-->
            <!--                                                                }}x-->
            <!--                                                                {{-->
            <!--                                                                    galleryFormData.height-->
            <!--                                                                }}-->
            <!--                                                            </strong>-->
            <!--                                                        </div>-->
            <!--                                                    </div>-->
            <!--                                                    <div-->
            <!--                                                        class="my-6 border-base-30 border-b"-->
            <!--                                                    ></div>-->
            <!--                                                    <form @submit.prevent="updateImageInfo">-->
            <!--                                                        <div class="">-->
            <!--                                                            <div class="space-y-4">-->
            <!--                                                                <div class="">-->
            <!--                                                                    <label-->
            <!--                                                                        for="title"-->
            <!--                                                                        class="text-sm font-medium text-base-100"-->
            <!--                                                                    >File-->
            <!--                                                                        Name</label-->
            <!--                                                                    >-->
            <!--                                                                    <Input-->
            <!--                                                                        type="text"-->
            <!--                                                                        placeholder="Enter Image Alt Text"-->
            <!--                                                                        class="w-full mt-1.5"-->
            <!--                                                                        v-model="-->
            <!--                                                                        galleryFormData.title-->
            <!--                                                                    "-->
            <!--                                                                    />-->
            <!--                                                                    <ValidationError-->
            <!--                                                                        :errors="-->
            <!--                                                                validationErrors.title-->
            <!--                                                            "-->
            <!--                                                                    />-->
            <!--                                                                </div>-->
            <!--                                                                <div class="">-->
            <!--                                                                    <label-->
            <!--                                                                        for="title"-->
            <!--                                                                        class="text-sm font-medium text-base-100"-->
            <!--                                                                    >Alternative-->
            <!--                                                                        Text</label-->
            <!--                                                                    >-->
            <!--                                                                    <Input-->
            <!--                                                                        type="text"-->
            <!--                                                                        placeholder="Enter Image Alt Text"-->
            <!--                                                                        class="w-full mt-1.5"-->
            <!--                                                                        v-model="-->
            <!--                                                                        galleryFormData.alt_text-->
            <!--                                                                    "-->
            <!--                                                                    />-->
            <!--                                                                    &lt;!&ndash; <ValidationError-->
            <!--                                                                :errors="-->
            <!--                                                                    ValidationErrors.title-->
            <!--                                                                "-->
            <!--                                                            /> &ndash;&gt;-->
            <!--                                                                </div>-->
            <!--                                                                <div class="">-->
            <!--                                                                    <label-->
            <!--                                                                        for="title"-->
            <!--                                                                        class="text-sm font-medium text-base-100"-->
            <!--                                                                    >Caption</label-->
            <!--                                                                    >-->

            <!--                                                                    <textarea-->
            <!--                                                                        class="mt-1.5 w-full border border-base-30 rounded shadow-1 py-2.5 px-4 resize-none min-h-[68px]"-->
            <!--                                                                        v-model="-->
            <!--                                                                        galleryFormData.caption-->
            <!--                                                                    "-->
            <!--                                                                        cols="50"-->
            <!--                                                                        placeholder="Enter Image Caption"-->
            <!--                                                                        v-autoResize-->
            <!--                                                                    ></textarea>-->
            <!--                                                                    &lt;!&ndash; <ValidationError-->
            <!--                                                                :errors="-->
            <!--                                                                    ValidationErrors.caption-->
            <!--                                                                "-->
            <!--                                                            /> &ndash;&gt;-->
            <!--                                                                </div>-->
            <!--                                                                <div-->
            <!--                                                                    class="text-right"-->
            <!--                                                                >-->
            <!--                                                                    <Button-->
            <!--                                                                        classes="py-[7px] px-6 inline-flex"-->
            <!--                                                                        type="submit"-->
            <!--                                                                    >Update-->
            <!--                                                                    </Button-->
            <!--                                                                    >-->
            <!--                                                                </div>-->
            <!--                                                            </div>-->
            <!--                                                        </div>-->
            <!--                                                    </form>-->
            <!--                                                </div>-->
            <!--                                            </transition>-->
            <!--                                        </div>-->
            <!--                                    </template>-->
            <!--                                </div>-->
            <!--                                <div-->
            <!--                                    class=""-->
            <!--                                    v-if="-->
            <!--                                        galleryDirective.selectedOption ===-->
            <!--                                        'upload'-->
            <!--                                    "-->
            <!--                                >-->
            <!--                                    <form>-->
            <!--                                        <div class="">-->
            <!--                                            <div class="">-->
            <!--                                                <div class="mt-4">-->
            <!--                                                    <input-->
            <!--                                                        id="gallery-upload"-->
            <!--                                                        ref="fileInput"-->
            <!--                                                        accept="image/*"-->
            <!--                                                        multiple-->
            <!--                                                        name="gallery-upload"-->
            <!--                                                        style="display: none"-->
            <!--                                                        type="file"-->
            <!--                                                        @change="previewImages"-->
            <!--                                                    />-->

            <!--                                                    <label for="gallery-upload">-->
            <!--                                                        <div-->
            <!--                                                            class="rounded-lg p-4 cursor-pointer text-center border border-dark w-full"-->
            <!--                                                        >-->
            <!--                                                            <span-->
            <!--                                                                class="inline-block text-center text-primary-100"-->
            <!--                                                            >-->
            <!--                                                                <UploadSvg />-->
            <!--                                                            </span>-->
            <!--                                                            <p-->
            <!--                                                                class="text-sm mt-3"-->
            <!--                                                            >-->
            <!--                                                                <span-->
            <!--                                                                    class="font-semibold text-primary-100"-->
            <!--                                                                >Click to-->
            <!--                                                                    upload</span-->
            <!--                                                                >-->
            <!--                                                                or drag and drop-->
            <!--                                                            </p>-->
            <!--                                                            <p-->
            <!--                                                                class="text-xs mt-1"-->
            <!--                                                            >-->
            <!--                                                                PNG, JPG, Max-->
            <!--                                                                upload size 2MB.-->
            <!--                                                            </p>-->
            <!--                                                        </div>-->
            <!--                                                    </label>-->
            <!--                                                </div>-->
            <!--                                                <template-->
            <!--                                                    v-if="imageUrls.length > 0"-->
            <!--                                                >-->
            <!--                                                    <ul-->
            <!--                                                        class="flex flex-wrap gap-4 mt-4"-->
            <!--                                                    >-->
            <!--                                                        <li-->
            <!--                                                            v-for="(-->
            <!--                                                                url, index-->
            <!--                                                            ) in imageUrls"-->
            <!--                                                            :key="url"-->
            <!--                                                            class="flex-[0_0_165px] h-full w-full cursor-pointer rounded-xl"-->

            <!--                                                        >-->
            <!--                                                            <div-->
            <!--                                                                class="relative rounded-lg"-->
            <!--                                                            >-->
            <!--                                                                <button-->
            <!--                                                                    class="bg-white absolute top-2/4 z-10 left-2/4 -translate-x-2/4 -translate-y-2/4 w-8 h-8 rounded-full flex items-center justify-center text-alert-red hover:text-alert-red/90"-->
            <!--                                                                    type="button"-->
            <!--                                                                    @click="-->
            <!--                                                                        removeUploadedImagePostCategory(-->
            <!--                                                                            index,-->
            <!--                                                                        )-->
            <!--                                                                    "-->
            <!--                                                                >-->
            <!--                                                                    <DeleteSvg />-->
            <!--                                                                </button>-->
            <!--                                                                <div-->
            <!--                                                                    class="before:content-[''] before:block before:pt-[70%] rounded-lg"-->
            <!--                                                                >-->
            <!--                                                                    <div-->
            <!--                                                                        class="absolute top-0 left-0 bottom-0 right-0 rounded-lg overflow-hidden"-->
            <!--                                                                    >-->
            <!--                                                                        <div-->
            <!--                                                                            class="absolute top-0 left-0 w-full h-full translate-x-2/4 rounded-lg translate-y-2/4"-->
            <!--                                                                        >-->
            <!--                                                                            <img-->
            <!--                                                                                :src="-->
            <!--                                                                                    url-->
            <!--                                                                                "-->
            <!--                                                                                alt="Preview"-->
            <!--                                                                                class="absolute top-0 left-0 -translate-x-2/4 -translate-y-2/4 rounded-lg"-->
            <!--                                                                            />-->
            <!--                                                                        </div>-->
            <!--                                                                    </div>-->
            <!--                                                                </div>-->
            <!--                                                            </div>-->
            <!--                                                        </li>-->
            <!--                                                    </ul>-->
            <!--                                                </template>-->
            <!--                                            </div>-->
            <!--                                        </div>-->
            <!--                                    </form>-->
            <!--                                </div>-->
            <!--                                <div-->
            <!--                                    class="fixed  w-full left-[25px] bottom-4 max-w-[calc(100%_-_43px)] mx-auto bg-white rounded-b-2xl py-6 text-right  border-t border-base-30 pr-16"-->
            <!--                                    v-if="-->
            <!--                                        galleryDirective.selectedOption ===-->
            <!--                                        'library'-->
            <!--                                    "-->
            <!--                                >-->
            <!--                                    <Button-->
            <!--                                        classes="py-[7px] px-6 inline-flex"-->
            <!--                                        @click="-->
            <!--                                            selectThisImage(-->
            <!--                                                galleryFormData,-->
            <!--                                            )-->
            <!--                                        "-->
            <!--                                    >Insert-->
            <!--                                    </Button>-->
            <!--                                </div>-->
            <!--                                <div-->
            <!--                                    class="fixed  w-full left-[25px] bottom-4 max-w-[calc(100%_-_43px)] mx-auto bg-white rounded-b-2xl py-6 text-right  border-t border-base-30 pr-16"-->
            <!--                                    v-if="-->
            <!--                                        galleryDirective.selectedOption ===-->
            <!--                                            'upload' && imageUrls.length > 0-->
            <!--                                    "-->
            <!--                                >-->
            <!--                                    <Button-->
            <!--                                        classes="py-[7px] px-6 "-->
            <!--                                        type="submit"-->
            <!--                                        @click="uploadInGalleryDestination"-->
            <!--                                    >-->
            <!--                                        Insert-->
            <!--                                    </Button>-->
            <!--                                </div>-->
            <!--                            </Modal>-->
            <!--                        </transition>-->
            <!--                        <template-->
            <!--                            v-for="(-->
            <!--                                errors, index, position-->
            <!--                            ) in validationErrors.images"-->
            <!--                        >-->
            <!--                            <Modal-->
            <!--                                v-if="ErrorModal"-->
            <!--                                title=""-->
            <!--                                @closeModal="closeModal2"-->
            <!--                                :maxHeight="'max-h-auto'"-->
            <!--                                :max-width="'max-w-[444px]'"-->
            <!--                            >-->
            <!--                                <div class="text-center">-->
            <!--                                    <span-->
            <!--                                        class="inline-block p-2.5 rounded-full text-red-500 bg-red-200 pulse-alert shadow-[0_0_8px_8px_#fee2e2]"-->
            <!--                                    >-->
            <!--                                        <DeleteAlertSvg />-->
            <!--                                    </span>-->
            <!--                                    <ul class="mt-6 space-y-3 inline-block">-->
            <!--                                        <li-->
            <!--                                            class=""-->
            <!--                                            v-for="error in errors"-->
            <!--                                            :key="error"-->
            <!--                                        >-->
            <!--                                            <span-->
            <!--                                                class="border-b font-medium border-alert-red"-->
            <!--                                            >-->
            <!--                                                -{{ error }}</span-->
            <!--                                            >-->
            <!--                                        </li>-->
            <!--                                    </ul>-->
            <!--                                </div>-->
            <!--                            </Modal>-->
            <!--                        </template>-->

          </div>
        </div>
        <PageSeoSetting
          v-if="pageSeo"
          :page-id="formData.id"
          :agency-id="accountStore.companyProfile.id"
          :seoSelectedImage="seoSelectedImage"
          :slug="formData.slug"
          :title="formData.title"
          :url="`${authStore.user.agency_domain}/${formData.slug}/`"
          page-type="page"
          style="z-index: 9999"
          @closeModal="closeSeoModal"
          @openSeoGallery="toggleImageModalPost"
          @removeSeoSelectedImage="removeSeoSelectedImage"
          @selectSeoImage="selectThisImage"
        />
        <Modal
          @addForm="addForm"
          title="Select form"
          v-if="customFormModal"
          :maxHeight="'min-h-[300px]'"
          @close-modal="closeModal"
        >
          <div class="border-b border-base-30 my-6"></div>
          <div class="">

            <div class="space-y-6 pb-20 ">
              <div class="flex items-center gap-2  " v-for="(customForm,index) in customForms">
                <RadioToggle name="customForm" :label="customForm.title" :value="customForm.slug"
                             @click="selectedCustomForm = customForm.slug"></RadioToggle>
              </div>
            </div>

            <div class="absolute bg-white text-right p-4 left-0 bottom-3 right-0">
              <Button type="button" class="" @click="selectCustomForm(selectedCustomForm)">Select</Button>
            </div>
          </div>
        </Modal>
        <div
          class="fixed bottom-6 right-8 text-white text-sm bg-[#000000d9] rounded-lg py-3 px-6"
          v-if="showTempPreviewLink"
        >
          <p class="inline-flex items-center">
            {{ tempPreviewMessage }}
            <a
              :href="pageUrl"
              class="ml-6 underline-offset-4 font-normal hover:underline-offset-[6px] underline text-white hover:text-white/90 rounded-lg"
              target="_blank"
            >View Page</a
            >
          </p>
        </div>
      </section>
    </main>

  </div>

</template>
<style lang="scss" scoped>
.pageTitle:empty:before {
  content: "Add title";
  color: #7D89AF;
}
</style>
