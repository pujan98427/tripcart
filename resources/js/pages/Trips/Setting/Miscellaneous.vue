<script setup lang="ts">
import { computed, onMounted, ref, watch } from "vue";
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
import { useAuthStore } from "@/store/useAuthStore";
import { debounce } from "lodash";
import { getSeoData, updateSeoData } from "@/services/seo";
import Editor from "@/components/Editor.vue";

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
    post_category: Array<string>;
    post: Array<string>;
    page: Array<string>;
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

const fetchSeo = async (): void => {
    try {
        isSeoDataFetched.value = false;
        const response = await getSeoData();
        seoData.value = response.data.data;
        isSeoDataFetched.value = true;
    } catch (error) {
        console.log(error.message);
    } finally {
        loading.value = false;
    }
};

onMounted(fetchSeo);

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
        .replace(/[^a-z0-9-]/g, "");
};

const updateSeoTrip = (type, slug) => {
    if (type == "trip") {
        seoData.value.trip = generateSlug(slug);
    } else if (type == "destination") {
        seoData.value.destination = generateSlug(slug);
    } else if (type == "post_category") {
        seoData.value.post_category = generateSlug(slug);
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
                    <h2 class="text-3xl text-base-90">
                        Miscellaneous Settings
                    </h2>
                    <div class="border-t border-base-20 my-6"></div>

                    <form @submit.prevent="updateSeo" class="space-y-6 ">
                       
                            <div class="flex flex-col tablet-md:flex-row gap-4">
                                <div
                                    class="basis-[248px] "
                                >
                                    <label
                                        class="text-sm font-semibold text-base-100 block"
                                        for="email_address"
                                    >
                                        Tour Highlight</label
                                    >
                                </div>
                                <div
                                    class="  min-h-[230px] relative z-[100]"
                                >
                                    <Editor class="" @save-note="saveNote" />
                                </div>
                            </div>

                      

                        <div class="border-t border-base-20 pb-2"></div>

                        <Button type="submit" classes="py-[11px] px-6 ">
                            Save
                        </Button>
                    </form>
                </div>
            </section>
        </main>
    </Layout>
</template>
