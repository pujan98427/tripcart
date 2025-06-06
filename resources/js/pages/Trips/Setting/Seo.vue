<script setup lang="ts">
import { computed, onMounted, ref, watch, onUnmounted } from "vue";
import { createToaster } from "@/toast";
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
import TableLoader from "@/components/TableLoader.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import ValidationError from "@/components/ValidationError.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import ToolTip from "@/components/ToolTip.vue";
import ChevronRightSvg from "@/svgs/ChevronRightSvg.vue";
import SlashDividerSvg from "@/svgs/SlashDividerSvg.vue";
import PreviewSvg from "@/svgs/PreviewSvg.vue";
import RadioHiddenToggle from "@/components/RadioHiddenToggle.vue";
import { useAuthStore } from "@/store/useAuthStore";
import { debounce } from "lodash";
import { getSeoData, updateSeoData } from "@/services/seo";
import PreviewLink from "@/components/PreviewLink.vue";
import RankSvg from "@/svgs/RankSvg.vue";
import PageSeoSetting from "@/pages/PageSeoSetting/PageSeoSetting.vue";
import { useAccountStore } from "@/store/account.store.ts";
import { useEventBus } from "@/eventBus";
import { Image } from "@/services/gallery/types.ts";
import SelectFile from "@/pages/Gallery/SelectFile.vue";

const { onEvent, offEvent } = useEventBus();

const authStore = useAuthStore();
const toast = createToaster();
const isSeoDataFetched = ref(false);
const loading = ref(true);
const activeSeoSettingTab = ref(null);
const defaultSeoModal = ref(false);
const accountStore = useAccountStore();
const defaultSeoSelectedImage = ref({ facebook: null, twitter: null });
const defaultSeoSocialType = ref(null);
const selectedImage = ref(null);
const seoImage = ref(null);
const customDefaultData = ref({});

interface seoDataInterface {
    trip: string;
    destination: string;
    activity: string;
    post_category: string;
    client_account: string;
    post: string;
    page: string;
    is_breadcrumb_enabled: boolean;
    breadcrumb_separator: string;
    homepage_label: string;
}

interface validationErrorInterface {
    trip: Array<string>;
    destination: Array<string>;
    activity: Array<string>;
    post_category: Array<string>;
    client_account: Array<string>;
    post: Array<string>;
    page: Array<string>;
    is_breadcrumb_enabled: Array<string>;
    breadcrumb_separator: Array<string>;
    homepage_label: Array<string>;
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

const seoData = ref<seoDataInterface>({
    trip: "",
    destination: "",
    activity: "",
    post_category: "",
    client_account: "",
    post: "",
    page: "",
    is_breadcrumb_enabled: true,
    breadcrumb_separator: "",
    homepage_label: "",
});

const galleryFormData = ref<galleryFormDataInterface>({
    id: null,
    title: "",
    caption: "",
    alt_text: "",
    height: "",
    width: "",
    size: "",
    path: "",
    created_at: "",
});

const validationErrors = ref<validationErrorInterface>({
    trip: [],
    destination: [],
    activity: [],
    post_category: [],
    client_account: [],
    post: [],
    page: [],
    is_breadcrumb_enabled: [],
    breadcrumb_separator: [],
    homepage_label: [],
});

const fetchSeo = async (): void => {
    try {
        isSeoDataFetched.value = false;
        const response = await getSeoData();
        seoData.value = response.data.data;
        isSeoDataFetched.value = true;
        customDefaultData.value = {
            tour: {
                url: `${finalUrl.value}/${seoData.value.trip ?? ''}/`,
                title: 'Tour',
                type: 'trip',
                description: 'tour',
                slug: seoData.value.trip,
            },
            blog: {
                url: `${finalUrl.value}/${seoData.value.post ?? ''}/`,
                title: 'Blog',
                type: 'post',
                description: 'blog',
                slug: seoData.value.post,
            },
            account: {
                url: `${finalUrl.value}/${seoData.value.client_account ?? ''}/`,
                title: 'Account',
                type: 'account',
                description: 'account',
                slug: seoData.value.client_account,
            },
        };
    } catch (error) {
        console.log(error.message);
    } finally {
        loading.value = false;
    }
};

const fetchAgencyProfile = async () => {
    await accountStore.dispatchGetAgencyProfile();
}

onMounted(() => {
    onEvent("removeDefaultSeoSelectedImage", (data) => {
        removeDefaultSeoSelectedImage(data?.socialType);
    });
    fetchSeo();
    fetchAgencyProfile();
});


onUnmounted(() => {
    offEvent("removeDefaultSeoSelectedImage");
});

const updateSeo = async (): void => {
    try {
        const response = await updateSeoData(seoData.value);
        toast.success("Updated successfully");
    } catch (error) {
        validationErrors.value = error.response.data.errors;
        toast.error("Error while updating SEO");
    }
};

const generateSlug = (name) => {
    return name
        .trim()
        .toLowerCase()
        .replace(/\s+/g, "-")
        .replace(/[^a-z0-9-]/g, "")
        .replace(/-{2,}/g, "-");
};

const updateSeoTrip = (type, slug) => {
    if (type == "trip") {
        seoData.value.trip = generateSlug(slug);
    } else if (type == "destination") {
        seoData.value.destination = generateSlug(slug);
    } else if (type == "post_category") {
        seoData.value.post_category = generateSlug(slug);
    }else if (type == "client_account") {
        seoData.value.client_account = generateSlug(slug);
    } else if (type == "post") {
        seoData.value.post = generateSlug(slug);
    } else if (type == "page") {
        seoData.value.page = generateSlug(slug);
    } else {
        seoData.value.activity = generateSlug(slug);
    }
};

watch(
    () => seoData.value.trip,
    debounce((newName) => {
        seoData.value.trip = generateSlug(newName);
    }, 600),
);

watch(
    () => seoData.value.destination,
    debounce((newName) => {
        seoData.value.destination = generateSlug(newName);
    }, 600),
);

watch(
    () => seoData.value.activity,
    debounce((newName) => {
        seoData.value.activity = generateSlug(newName);
    }, 600),
);

watch(
    () => seoData.value.post_category,
    debounce((newName) => {
        seoData.value.post_category = generateSlug(newName);
    }, 600),
);
watch(
    () => seoData.value.client_account,
    debounce((newName) => {
        seoData.value.client_account = generateSlug(newName);
    }, 600),
);

watch(
    () => seoData.value.post,
    debounce((newName) => {
        seoData.value.post = generateSlug(newName);
    }, 600),
);

watch(
    () => seoData.value.page,
    debounce((newName) => {
        seoData.value.page = generateSlug(newName);
    }, 600),
);

const finalUrl = computed<string>(() => {
    return authStore.user.agency_domain;
});

/*
* Default SEO Modal
*/

const toggleDefaultSeoModal = (type) => {
    activeSeoSettingTab.value = type;
    defaultSeoModal.value = !defaultSeoModal.value;
};

function closeDefaultSeoModal() {
    document.body.classList.remove("overflow-hidden");
    defaultSeoModal.value = false;
    defaultSeoSocialType.value = null;
    seoImage.value = null;
    // remove the selected image while closing the modal
    removeDefaultSeoSelectedImage('facebook');
    removeDefaultSeoSelectedImage('twitter');
}

const removeDefaultSeoSelectedImage = (socialType) => {
    defaultSeoSelectedImage.value[socialType] = null;
};

function selectThisImage(image: Image, socialType = null) {
    defaultSeoSocialType.value = socialType;
    if (defaultSeoSocialType.value) {
        defaultSeoSelectedImage.value[defaultSeoSocialType.value] = image;
    } else {
        selectedImage.value = image;
        galleryFormData.value = <Image>{};
    }
}

function toggleSeoImageDialog(socialType) {
    seoImage.value.openDialog(socialType);
}

</script>

<template>
    <Layout>
        <Header />
        <AsideMenu />
        <main class="pl-[282px] bg-white min-h-full overflow-hidden">
            <section class="max-w-[1139px] p-8 pr-16 laptop-md:pr-20 bg-white mx-auto">
                <div class="-mt-8" v-if="loading">
                    <TableLoader />
                </div>
                <div class="text-left" v-if="isSeoDataFetched">
                    <h2 class="text-3xl text-base-90">SEO</h2>
                    <div
                        class="border-t border-base-30 my-6 mx-[calc(50%_-_50vw)] w-screen"
                    ></div>
                    <h3 class="text-base-90">Permalink</h3>
                    <p class="text-base-70 text-sm mt-2">
                        Customize the unique URL structure for your listings.
                    </p>
                    <form @submit.prevent="updateSeo" class="space-y-6 mt-8">
                        <!--                            Permalink   -->
                        <div class="space-y-6">
                            <!-- field  -->
                            <div class="flex flex-col tablet-md:flex-row gap-4">
                                <div
                                    class="basis-[248px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        for="trip"
                                        class="text-sm font-semibold text-base-100"
                                    >
                                        Tour</label
                                    >
                                </div>
                                <div class="flex-1 flex items-center gap-1.5">
                                    <div class="flex items-center flex-1 max-w-[676px]">
                                        <Input
                                            type="url"
                                            class="text-base-40 pointer-events-none !border-r-0 basis-[286px] bg-base-10 rounded-tr-[0] rounded-br-[0]"
                                            :value="`${finalUrl}/`"
                                            readonly
                                        />
                                        <Input
                                            type="text"
                                            placeholder="permalink of trip"
                                            :value="`${seoData.trip}/`"
                                            @change="
                                                updateSeoTrip(
                                                    'trip',
                                                    $event.target.value,
                                                )
                                            "
                                            class="w-1/4 rounded-tl-[0] flex-1 rounded-bl-[0]"
                                        />
                                    </div>
                                    <button
                                    @click.prevent="toggleDefaultSeoModal('tour')"
                                    class="bg-[#ED807F] hover:bg-[#FF6F6D] rounded text-sm font-medium inline-flex items-center gap-2 hover:bg-[] text-white px-6 py-[11px]"
                                >
                                    <span><RankSvg /></span>
                                    SEO
                                </button>
                                    <PreviewLink
                                        :url="`${finalUrl}/${seoData.trip ?? ''}/`"
                                    />

                                    <ValidationError
                                        :errors="validationErrors.trip"
                                    />
                                </div>
                                
                            </div>
                            <!-- field  -->
                            <div class="flex flex-col tablet-md:flex-row gap-4">
                                <div
                                    class="basis-[248px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        for="destination"
                                        class="text-sm font-semibold text-base-100"
                                    >
                                        Destination</label
                                    >
                                </div>

                                <div class="flex-1 flex items-center gap-1.5">
                                    <div class="flex items-center flex-1 ">
                                        <Input
                                            type="url"
                                            class="text-base-40 pointer-events-none !border-r-0 basis-[286px] bg-base-10 rounded-tr-[0] rounded-br-[0]"
                                            :value="`${finalUrl}/`"
                                            readonly
                                        />
                                        <Input
                                            type="text"
                                            placeholder="permalink of trip"
                                            :value="`${seoData.destination}/`"
                                            @change="
                                                updateSeoTrip(
                                                    'destination',
                                                    $event.target.value,
                                                )
                                            "
                                            class="w-1/4 rounded-tl-[0] flex-1 rounded-bl-[0]"
                                        />
                                    </div>
                                    <PreviewLink
                                        :url="`${finalUrl}/${
                                            seoData.destination ?? ''
                                        }/`"
                                    />

                                    <ValidationError
                                        :errors="validationErrors.trip"
                                    />
                                </div>
                            </div>
                            <!-- field  -->
                            <div class="flex flex-col tablet-md:flex-row gap-4">
                                <div
                                    class="basis-[248px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        for="activity"
                                        class="text-sm font-semibold text-base-100"
                                    >
                                        Activities</label
                                    >
                                </div>

                                <div class="flex-1 flex items-center gap-1.5">
                                    <div class="flex items-center flex-1 ">
                                        <Input
                                            type="url"
                                            class="text-base-40 pointer-events-none !border-r-0 basis-[286px] bg-base-10 rounded-tr-[0] rounded-br-[0]"
                                            :value="`${finalUrl}/`"
                                            readonly
                                        />
                                        <Input
                                            type="text"
                                            placeholder="permalink of trip"
                                            :value="`${seoData.activity}/`"
                                            @change="
                                                updateSeoTrip(
                                                    'activity',
                                                    $event.target.value,
                                                )
                                            "
                                            class="w-1/4 rounded-tl-[0] flex-1 rounded-bl-[0]"
                                        />
                                    </div>
                                    <PreviewLink
                                        :url="`${finalUrl}/${
                                            seoData.activity ?? ''
                                        }/`"
                                    />
                                    <ValidationError
                                        :errors="validationErrors.destination"
                                    />
                                </div>
                            </div>

                            <!--Post-->
                            <div class="flex flex-col tablet-md:flex-row gap-4">
                                <div
                                    class="basis-[248px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        for="post_category"
                                        class="text-sm font-semibold text-base-100"
                                    >
                                        Blog Listing Page</label
                                    >
                                </div>

                                <div class="flex-1 flex items-center gap-1.5">
                                    <div class="flex items-center flex-1 max-w-[676px]">
                                        <Input
                                            type="url"
                                            class="text-base-40 pointer-events-none !border-r-0 basis-[286px] bg-base-10 rounded-tr-[0] rounded-br-[0]"
                                            :value="`${finalUrl}/`"
                                            readonly
                                        />
                                        <Input
                                            type="text"
                                            placeholder="permalink of trip"
                                            :value="`${seoData.post}/`"
                                            @change="
                                                updateSeoTrip(
                                                    'post',
                                                    $event.target.value,
                                                )
                                            "
                                            class="w-1/4 rounded-tl-[0] flex-1 rounded-bl-[0]"
                                        />
                                    </div>
                                    <button
                                    @click.prevent="toggleDefaultSeoModal('blog')"
                                    class="bg-[#ED807F] hover:bg-[#FF6F6D] rounded text-sm font-medium inline-flex items-center gap-2 hover:bg-[] text-white px-6 py-[11px]"
                                >
                                    <span><RankSvg /></span>
                                    SEO
                                </button>
                                    <PreviewLink
                                        :url="`${finalUrl}/${seoData.post ?? ''}/`"
                                    />

                                    <ValidationError
                                        :errors="validationErrors.post"
                                    />
                                </div>
                                
                            </div>
                            <!-- post category  -->
                            <div class="flex flex-col tablet-md:flex-row gap-4">
                                <div
                                    class="basis-[248px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        for="post_category"
                                        class="text-sm font-semibold text-base-100"
                                    >
                                        Post Category</label
                                    >
                                </div>

                                <div class="flex-1 flex items-center gap-1.5">
                                    <div class="flex items-center flex-1 ">
                                        <Input
                                            type="url"
                                            class="text-base-40 pointer-events-none !border-r-0 basis-[286px] bg-base-10 rounded-tr-[0] rounded-br-[0]"
                                            :value="`${finalUrl}/`"
                                            readonly
                                        />
                                        <Input
                                            type="text"
                                            placeholder="permalink of trip"
                                            :value="`${seoData.post_category}/`"
                                            @change="
                                                updateSeoTrip(
                                                    'post_category',
                                                    $event.target.value,
                                                )
                                            "
                                            class="w-1/4 rounded-tl-[0] flex-1 rounded-bl-[0] mr-6"
                                        />
                                    </div>

                                    <ValidationError
                                        :errors="validationErrors.post_category"
                                    />
                                </div>
                            </div>
                            <!-- Account  -->
                            <div class="flex flex-col tablet-md:flex-row gap-4">
                                <div
                                    class="basis-[248px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        for="client_account"
                                        class="text-sm font-semibold text-base-100"
                                    >
                                        Account</label
                                    >
                                </div>

                                <div class="flex-1 flex items-center gap-1.5">
                                    <div class="flex items-center flex-1 max-w-[676px]">
                                        <Input
                                            type="url"
                                            class="text-base-40 pointer-events-none !border-r-0 basis-[286px] bg-base-10 rounded-tr-[0] rounded-br-[0]"
                                            :value="`${finalUrl}/`"
                                            readonly
                                        />
                                        <Input
                                            type="text"
                                            placeholder="permalink of trip"
                                            :value="`${seoData.client_account}/`"
                                            @change="
                                                updateSeoTrip(
                                                    'client_account',
                                                    $event.target.value,
                                                )
                                            "
                                            class="w-1/4 rounded-tl-[0] flex-1 rounded-bl-[0]"
                                        />
                                    </div>
                                    <button
                                    @click.prevent="toggleDefaultSeoModal('account')"
                                    class="bg-[#ED807F] hover:bg-[#FF6F6D] rounded text-sm font-medium inline-flex items-center gap-2 hover:bg-[] text-white px-6 py-[11px]"
                                >
                                    <span><RankSvg /></span>
                                    SEO
                                </button>
                                    <PreviewLink
                                        :url="`${finalUrl}/${seoData.client_account ?? ''}/`"
                                    />

                                    <ValidationError
                                        :errors="validationErrors.client_account"
                                    />
                                </div>
                                
                            </div>
                        </div>

                        <div class="border-t border-base-20 my-6"></div>
                        <div class="">
                            <h3 class="text-base-90">Breadcrumb Settings</h3>
                            <p
                                class="text-base-70 text-sm mt-2 leading-[2] max-w-[889px]"
                            >
                                Enable clear navigation paths for users by
                                setting up and customizing breadcrumb trails,
                                enhancing user experience and site accessibility
                                across your travel agency website.
                            </p>

                            <div class="space-y-6 mt-6">
                                <!--    field -->
                                <div
                                    class="flex flex-col tablet-md:flex-row gap-4"
                                >
                                    <div
                                        class="basis-[248px] inline-flex items-center gap-1.5"
                                    >
                                        <label
                                            for="enable_breadcrumb"
                                            class="text-sm font-semibold text-base-100"
                                        >
                                            Enable Breadcrumb</label
                                        >
                                    </div>
                                    <div class="flex-1">
                                        <SwitchToggle
                                            v-model="
                                                seoData.is_breadcrumb_enabled
                                            "
                                        />
                                    </div>
                                </div>
                                <template v-if="seoData.is_breadcrumb_enabled">
                                    <!--    field -->
                                    <div class="space-y-5 p-6 bg-base-10 border border-base-20 rounded-lg">
                                        <div
                                            class="flex flex-col tablet-md:flex-row gap-4"
                                        >
                                            <div
                                                class="basis-[248px] inline-flex items-center gap-1.5"
                                            >
                                                <label
                                                    for="enable_breadcrumb"
                                                    class="text-sm font-semibold text-base-100"
                                                >
                                                    Separator</label
                                                >
                                            </div>
                                            <div
                                                class="flex content-between gap-4"
                                            >
                                                <RadioHiddenToggle
                                                    v-model="
                                                        seoData.breadcrumb_separator
                                                    "
                                                    value="chevron_right"
                                                    name="breadcrumb_separator"
                                                >
                                                    <ChevronRightSvg />
                                                </RadioHiddenToggle>
                                                <RadioHiddenToggle
                                                    v-model="
                                                        seoData.breadcrumb_separator
                                                    "
                                                    value="slash_divider"
                                                    name="breadcrumb_separator2"
                                                >
                                                    <SlashDividerSvg />
                                                </RadioHiddenToggle>
                                            </div>
                                        </div>
                                        <!--    field -->
                                        <div
                                            class="flex flex-col tablet-md:flex-row gap-4"
                                        >
                                            <div
                                                class="basis-[248px] inline-flex items-center gap-1.5"
                                            >
                                                <label
                                                    for="enable_breadcrumb"
                                                    class="text-sm font-semibold text-base-100"
                                                >
                                                    Homepage Settings</label
                                                >
                                            </div>
                                            <div class="flex-1">
                                                <Input
                                                    type="text"
                                                    placeholder="Home"
                                                    class="w-full max-w-[262px] w-full flex-1"
                                                    v-model="seoData.homepage_label"
                                                />
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                        <div class="border-t border-base-20 pb-2"></div>

                        <Button type="submit" classes="py-[11px] px-6 ">
                            Save
                        </Button>
                    </form>
                </div>
                <PageSeoSetting
                    v-if="defaultSeoModal && accountStore.companyProfile.id && activeSeoSettingTab"
                    :description="customDefaultData[activeSeoSettingTab].description"
                    :agency-id="accountStore.companyProfile.id"
                    :seoSelectedImage="defaultSeoSelectedImage"
                    :slug="customDefaultData[activeSeoSettingTab].slug"
                    :title="customDefaultData[activeSeoSettingTab].title"
                    :url="customDefaultData[activeSeoSettingTab].url"
                    :page-type="customDefaultData[activeSeoSettingTab].type"
                    @closeModal="closeDefaultSeoModal"
                    @openSeoGallery="toggleSeoImageDialog"
                    @selectSeoImage="selectThisImage"
                />
            </section>
        </main>
        <select-file
            ref="seoImage"
            title="Featured Image"
            @file-selected="selectThisImage"
        />
    </Layout>
</template>
