<script setup lang="ts">
import { computed, onMounted, ref, watch } from "vue";
import axios, { AxiosError, AxiosResponse } from "axios";
import { createToaster } from "@/toast";
import Layout from "@/layouts/Layout.vue";
import Header from "@/components/Header.vue";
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
import { useAuthStore } from "@/store/useAuthStore.js";
import { debounce } from "lodash";

const authStore = useAuthStore();
const toast = createToaster();
const isSeoDataFetched = ref(false);
const loading = ref(true);

interface seoDataInterface {
    trip: string;
    destination: string;
    activity: string;
    post_category: string;
    post: string;
    page: string;
    is_breadcrumb_enabled: boolean;
    breadcrumb_separator: string;
    homepage_label: string;
    is_trip_schema_enabled: boolean;
    is_post_schema_enabled: boolean;
    is_faq_schema_enabled: boolean;
}

interface validationErrorInterface {
    trip: Array<string>;
    destination: Array<string>;
    activity: Array<string>;
    post_category :  Array<string>;
    post :  Array<string>;
    page :  Array<string>;
    is_breadcrumb_enabled: Array<string>;
    breadcrumb_separator: Array<string>;
    homepage_label: Array<string>;
    is_trip_schema_enabled: Array<string>;
    is_post_schema_enabled: Array<string>;
    is_faq_schema_enabled: Array<string>;
}

const seoData = ref<seoDataInterface>({
    trip: "",
    destination: "",
    activity: "",
    post_category: "",
    post: "",
    page: "",
    is_breadcrumb_enabled: true,
    breadcrumb_separator: "",
    homepage_label: "",
    is_trip_schema_enabled: true,
    is_post_schema_enabled: true,
    is_faq_schema_enabled: true,
});

const validationErrors = ref<validationErrorInterface>({
    trip: [],
    destination: [],
    activity: [],
    post_category: [],
    post: [],
    page: [],
    is_breadcrumb_enabled: [],
    breadcrumb_separator: [],
    homepage_label: [],
    is_trip_schema_enabled: [],
    is_post_schema_enabled: [],
    is_faq_schema_enabled: [],
});

const fetchSeo = (): void => {
    isSeoDataFetched.value = false;
    axios
        .get("/api/v1/get-seo")
        .then((response) => {
            seoData.value = response.data.data;
            isSeoDataFetched.value = true;
        })
        .catch((error) => {})
        .finally(() => {
            loading.value = false;
        });
};

onMounted(fetchSeo);

const updateSeo = (): void => {
    axios
        .put("/api/v1/seo", seoData.value)
        .then((response: AxiosResponse) => {
            toast.success("Updated successfully");
        })
        .catch((error: AxiosError) => {
            validationErrors.value = error.response.data.errors;
            toast.error("Error while updating SEO");
        });
};

const generateSlug = (name) => {
    return name
        .trim()
        .toLowerCase()
        .replace(/\s+/g, "-")
        .replace(/[^a-z0-9-]/g, "");
};

const updateSeoTrip = (type, slug) => {
    if(type == 'trip'){
        seoData.value.trip = generateSlug(slug);
    }else if(type == 'destination'){
        seoData.value.destination = generateSlug(slug);
    }else if(type == 'post_category'){
        seoData.value.post_category = generateSlug(slug);
    }else if(type == 'post'){
        seoData.value.post = generateSlug(slug);
    }else if(type == 'page'){
        seoData.value.page = generateSlug(slug);
    }else {
        seoData.value.activity = generateSlug(slug);
    }
}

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
</script>

<template>
    <Layout>
        <Header />
        <main class="">
            <AsideMenu />
            <section class="pl-[298px]">
                <div class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto">
                    <div class="mt-8" v-if="loading">
                        <TableLoader />
                    </div>
                    <div class="text-left" v-if="isSeoDataFetched">
                        <h2 class="text-3xl text-base-90">SEO</h2>
                        <div class="border-t border-base-20 my-6"></div>
                        <h3 class="text-base-90">Permalink</h3>
                        <p class="text-base-70 text-sm mt-2">
                            Customize the unique URL structure for your
                            listings.
                        </p>
                        <form
                            @submit.prevent="updateSeo"
                            class="space-y-6 mt-8"
                        >
                            <!--                            Permalink   -->
                            <div class="space-y-6">
                                <!-- field  -->
                                <div
                                    class="flex flex-col tablet-md:flex-row gap-4"
                                >
                                    <div
                                        class="basis-[248px] inline-flex items-center gap-1.5"
                                    >
                                        <label
                                            for="trip"
                                            class="text-sm font-semibold text-base-100"
                                        >
                                            Tour</label
                                        >
                                        <span
                                            class="inline-block text-base-50 group relative cursor-pointer"
                                        >
                                            <HelpToolSvg />
                                            <ToolTip
                                                >Enable clear navigation paths
                                                for users by setting up and
                                                customizing breadcrumb
                                                trails</ToolTip
                                            >
                                        </span>
                                    </div>
                                    <div
                                        class="flex-1 flex items-center gap-1.5"
                                    >
                                        <div class="flex items-center flex-1">
                                            <Input
                                                type="url"
                                                class="w-1/2 max-w-[262px] text-base-40 flex-1 rounded-tr-[0] rounded-br-[0]"
                                                :value="`${finalUrl}/`"
                                                readonly
                                            />
                                            <Input
                                                type="text"
                                                placeholder="permalink of trip"
                                                :value="`${seoData.trip}/`"
                                                @change="updateSeoTrip('trip', $event.target.value)"
                                                class="w-1/4 rounded-tl-[0] flex-1 rounded-bl-[0]"
                                            />
                                        </div>

                                        <a
                                            class="text-base-50 hover:text-primary-100"
                                            :href="`${finalUrl}/${
                                                seoData.trip ?? ''
                                            }/`"
                                            target="_blank"
                                        >
                                            <PreviewSvg />
                                        </a>

                                        <ValidationError
                                            :errors="validationErrors.trip"
                                        />
                                    </div>
                                </div>
                                <!-- field  -->
                                <div
                                    class="flex flex-col tablet-md:flex-row gap-4"
                                >
                                    <div
                                        class="basis-[248px] inline-flex items-center gap-1.5"
                                    >
                                        <label
                                            for="destination"
                                            class="text-sm font-semibold text-base-100"
                                        >
                                            Destination</label
                                        >
                                        <span
                                            class="inline-block text-base-50 group relative cursor-pointer"
                                        >
                                            <HelpToolSvg />
                                            <ToolTip
                                                >Enable clear navigation paths
                                                for users by setting up and
                                                customizing breadcrumb
                                                trails</ToolTip
                                            >
                                        </span>
                                    </div>

                                    <div
                                        class="flex-1 flex items-center gap-1.5"
                                    >
                                        <div class="flex items-center flex-1">
                                            <Input
                                                type="url"
                                                class="w-1/2 max-w-[262px] text-base-40 flex-1 rounded-tr-[0] rounded-br-[0]"
                                                :value="`${finalUrl}/`"
                                                readonly
                                            />
                                            <Input
                                                type="text"
                                                placeholder="permalink of trip"
                                                :value="`${seoData.destination}/`"
                                                @change="updateSeoTrip('destination', $event.target.value)"
                                                class="w-1/4 rounded-tl-[0] flex-1 rounded-bl-[0]"
                                            />
                                        </div>

                                        <a
                                            class="text-base-50 hover:text-primary-100"
                                            :href="`${finalUrl}/${
                                                seoData.destination ?? ''
                                            }/`"
                                            target="_blank"
                                        >
                                            <PreviewSvg />
                                        </a>

                                        <ValidationError
                                            :errors="validationErrors.trip"
                                        />
                                    </div>
                                </div>
                                <!-- field  -->
                                <div
                                    class="flex flex-col tablet-md:flex-row gap-4"
                                >
                                    <div
                                        class="basis-[248px] inline-flex items-center gap-1.5"
                                    >
                                        <label
                                            for="activity"
                                            class="text-sm font-semibold text-base-100"
                                        >
                                            Activity</label
                                        >
                                        <span class="inline-block text-base-50">
                                            <HelpToolSvg />
                                        </span>
                                    </div>

                                    <div
                                        class="flex-1 flex items-center gap-1.5"
                                    >
                                        <div class="flex items-center flex-1">
                                            <Input
                                                type="url"
                                                class="w-1/2 max-w-[262px] text-base-40 flex-1 rounded-tr-[0] rounded-br-[0]"
                                                :value="`${finalUrl}/`"
                                                readonly
                                            />
                                            <Input
                                                type="text"
                                                placeholder="permalink of trip"
                                                :value="`${seoData.activity}/`"
                                                @change="updateSeoTrip('activity', $event.target.value)"
                                                class="w-1/4 rounded-tl-[0] flex-1 rounded-bl-[0]"
                                            />
                                        </div>

                                        <a
                                            class="text-base-50 hover:text-primary-100"
                                            :href="`${finalUrl}/${
                                                seoData.activity ?? ''
                                            }/`"
                                            target="_blank"
                                        >
                                            <PreviewSvg />
                                        </a>

                                        <ValidationError
                                            :errors="
                                                validationErrors.destination
                                            "
                                        />
                                    </div>
                                </div>
                                <!-- field  -->
                                <div
                                    class="flex flex-col tablet-md:flex-row gap-4"
                                >
                                    <div
                                        class="basis-[248px] inline-flex items-center gap-1.5"
                                    >
                                        <label
                                            for="post_category"
                                            class="text-sm font-semibold text-base-100"
                                        >
                                            Post Category</label
                                        >
                                        <span class="inline-block text-base-50">
                                            <HelpToolSvg />
                                        </span>
                                    </div>

                                    <div
                                        class="flex-1 flex items-center gap-1.5"
                                    >
                                        <div class="flex items-center flex-1">
                                            <Input
                                                type="url"
                                                class="w-1/2 max-w-[262px] text-base-40 flex-1 rounded-tr-[0] rounded-br-[0]"
                                                :value="`${finalUrl}/`"
                                                readonly
                                            />
                                            <Input
                                                type="text"
                                                placeholder="permalink of trip"
                                                :value="`${seoData.post_category}/`"
                                                @change="updateSeoTrip('post_category', $event.target.value)"
                                                class="w-1/4 rounded-tl-[0] flex-1 rounded-bl-[0]"
                                            />
                                        </div>

                                        <a
                                            class="text-base-50 hover:text-primary-100"
                                            :href="`${finalUrl}/${
                                                seoData.post_category ?? ''
                                            }/`"
                                            target="_blank"
                                        >
                                            <PreviewSvg />
                                        </a>

                                        <ValidationError
                                            :errors="
                                                validationErrors.post_category
                                            "
                                        />
                                    </div>
                                </div>
                                <!--Post-->
                                <div
                                    class="flex flex-col tablet-md:flex-row gap-4"
                                >
                                    <div
                                        class="basis-[248px] inline-flex items-center gap-1.5"
                                    >
                                        <label
                                            for="post_category"
                                            class="text-sm font-semibold text-base-100"
                                        >
                                            Post</label
                                        >
                                        <span class="inline-block text-base-50">
                                            <HelpToolSvg />
                                        </span>
                                    </div>

                                    <div
                                        class="flex-1 flex items-center gap-1.5"
                                    >
                                        <div class="flex items-center flex-1">
                                            <Input
                                                type="url"
                                                class="w-1/2 max-w-[262px] text-base-40 flex-1 rounded-tr-[0] rounded-br-[0]"
                                                :value="`${finalUrl}/`"
                                                readonly
                                            />
                                            <Input
                                                type="text"
                                                placeholder="permalink of trip"
                                                :value="`${seoData.post}/`"
                                                @change="updateSeoTrip('post', $event.target.value)"
                                                class="w-1/4 rounded-tl-[0] flex-1 rounded-bl-[0]"
                                            />
                                        </div>

                                        <a
                                            class="text-base-50 hover:text-primary-100"
                                            :href="`${finalUrl}/${
                                                seoData.post ?? ''
                                            }/`"
                                            target="_blank"
                                        >
                                            <PreviewSvg />
                                        </a>

                                        <ValidationError
                                            :errors="
                                                validationErrors.post
                                            "
                                        />
                                    </div>
                                </div>

                                <!--Page-->
                                <div
                                    class="flex flex-col tablet-md:flex-row gap-4"
                                >
                                    <div
                                        class="basis-[248px] inline-flex items-center gap-1.5"
                                    >
                                        <label
                                            for="post_category"
                                            class="text-sm font-semibold text-base-100"
                                        >
                                            Page</label
                                        >
                                        <span class="inline-block text-base-50">
                                            <HelpToolSvg />
                                        </span>
                                    </div>

                                    <div
                                        class="flex-1 flex items-center gap-1.5"
                                    >
                                        <div class="flex items-center flex-1">
                                            <Input
                                                type="url"
                                                class="w-1/2 max-w-[262px] text-base-40 flex-1 rounded-tr-[0] rounded-br-[0]"
                                                :value="`${finalUrl}/`"
                                                readonly
                                            />
                                            <Input
                                                type="text"
                                                placeholder="permalink of trip"
                                                :value="`${seoData.page}/`"
                                                @change="updateSeoTrip('page', $event.target.value)"
                                                class="w-1/4 rounded-tl-[0] flex-1 rounded-bl-[0]"
                                            />
                                        </div>

                                        <a
                                            class="text-base-50 hover:text-primary-100"
                                            :href="`${finalUrl}/${
                                                seoData.page ?? ''
                                            }/`"
                                            target="_blank"
                                        >
                                            <PreviewSvg />
                                        </a>

                                        <ValidationError
                                            :errors="validationErrors.page"
                                        />
                                    </div>
                                </div>
                            </div>

                            <div class="border-t border-base-20 my-6"></div>
                            <div class="">
                                <h3 class="text-base-90">
                                    Breadcrumb Settings
                                </h3>
                                <p class="text-base-70 text-sm mt-2">
                                    Enable clear navigation paths for users by
                                    setting up and customizing breadcrumb
                                    trails, enhancing user experience and site
                                    accessibility across your travel agency
                                    website.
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
                                            <span
                                                class="inline-block text-base-50 group relative cursor-pointer"
                                            >
                                                <HelpToolSvg />
                                                <ToolTip
                                                    >Enable clear navigation
                                                    paths for users by setting
                                                    up and customizing
                                                    breadcrumb trails</ToolTip
                                                >
                                            </span>
                                        </div>
                                        <div class="flex-1">
                                            <SwitchToggle
                                                v-model="
                                                    seoData.is_breadcrumb_enabled
                                                "
                                            />
                                        </div>
                                    </div>
                                    <!--    field -->
                                    <div
                                        class="flex flex-col tablet-md:flex-row gap-4"
                                        v-if="seoData.is_breadcrumb_enabled"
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
                                            <span
                                                class="inline-block text-base-50"
                                            >
                                                <HelpToolSvg />
                                            </span>
                                        </div>
                                        <div
                                            class="flex content-between gap-4 mt-4"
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
                                        v-if="seoData.is_breadcrumb_enabled"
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
                                            <span
                                                class="inline-block text-base-50 group relative cursor-pointer"
                                            >
                                                <HelpToolSvg />
                                                <ToolTip
                                                    >Enable clear navigation
                                                    paths for users by setting
                                                    up and customizing
                                                    breadcrumb trails</ToolTip
                                                >
                                            </span>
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
                            </div>
                            <div class="border-t border-base-20"></div>
                            <div class="">
                                <h3 class="text-base-90">Schema Settings</h3>
                                <p class="text-base-70 text-sm mt-2">
                                    Structured data markup, ensuring rich and
                                    informative snippets in search results for
                                    improved user engagement.
                                </p>
                            </div>

                            <!--    field -->
                            <div class="flex flex-col tablet-md:flex-row gap-4">
                                <div
                                    class="basis-[248px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        for="enable_breadcrumb"
                                        class="text-sm font-semibold text-base-100"
                                    >
                                        Enable Tour Schema</label
                                    >
                                    <span
                                        class="inline-block text-base-50 group relative cursor-pointer"
                                    >
                                        <HelpToolSvg />
                                        <ToolTip
                                            >Enable clear navigation paths for
                                            users by setting up and customizing
                                            breadcrumb trails</ToolTip
                                        >
                                    </span>
                                </div>
                                <div class="flex-1">
                                    <SwitchToggle
                                        v-model="seoData.is_trip_schema_enabled"
                                    />
                                </div>
                            </div>

                            <!--    field -->
                            <div class="flex flex-col tablet-md:flex-row gap-4">
                                <div
                                    class="basis-[248px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        for="enable_breadcrumb"
                                        class="text-sm font-semibold text-base-100"
                                    >
                                        Enable Post Schema</label
                                    >
                                    <span
                                        class="inline-block text-base-50 group relative cursor-pointer"
                                    >
                                        <HelpToolSvg />
                                        <ToolTip
                                            >Enable clear navigation paths for
                                            users by setting up and customizing
                                            breadcrumb trails</ToolTip
                                        >
                                    </span>
                                </div>
                                <div class="flex-1">
                                    <SwitchToggle
                                        v-model="seoData.is_post_schema_enabled"
                                    />
                                </div>
                            </div>

                            <!--    field -->
                            <div class="flex flex-col tablet-md:flex-row gap-4">
                                <div
                                    class="basis-[248px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        for="enable_breadcrumb"
                                        class="text-sm font-semibold text-base-100"
                                    >
                                        Enable FAQ's Schema</label
                                    >
                                    <span
                                        class="inline-block text-base-50 group relative cursor-pointer"
                                    >
                                        <HelpToolSvg />
                                        <ToolTip
                                            >Enable clear navigation paths for
                                            users by setting up and customizing
                                            breadcrumb trails</ToolTip
                                        >
                                    </span>
                                </div>
                                <div class="flex-1">
                                    <SwitchToggle
                                        v-model="seoData.is_faq_schema_enabled"
                                    />
                                </div>
                            </div>

                            <div class="border-t border-base-20"></div>

                            <Button type="submit" classes="py-[7px] px-6 ">
                                Save
                            </Button>
                        </form>
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>
