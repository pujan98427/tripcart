<script setup lang="ts">
import Modal from "@/components/Modal.vue";
import ImportURL from "./ImportURL.vue";
import ImportDataCount from "./ImportDataCount.vue";
import ImportProgress from "./ImportProgress/index.vue";
import { ExclamationTriangleIcon } from "@heroicons/vue/24/outline";
import { ref } from "vue";
import ValidationError from "@/components/ValidationError.vue";
import { useAccountStore } from "@/store/account.store";
import { createToaster } from "@/toast";
import {
    importWordpressPosts,
    importWordpressPages,
    importWordpressTrips,
} from "@/services/import";

const store = useAccountStore();
const toast = createToaster();
const loading = ref(false);

export interface ImportUrl {
    post_url: string[];
}

const validationErrors = ref<ImportUrl>(<ImportUrl>{});
const successMessage = ref({ post_url: "" });
const post_url = ref("");
const enablePostImport = ref(false);
const buttonLabel = ref("Import");
const totalPostsData = ref([]);
const totalPostsCount = ref(0);

const totalPagesData = ref([]);
const totalPagesCount = ref(0);

const totalTripsData = ref([]);
const totalTripsCount = ref(0);

const importProgress = ref(0);

const props = defineProps({
    show: {
        type: Boolean,
        required: true,
    },
    importType: {
        type: Object,
        required: true,
    },
});

const step = ref(1);
const steps = ref([
    {
        label: "Import URL",
        component: ImportURL,
    },
    {
        label: "Import Data Count",
        component: ImportDataCount,
    },
    {
        label: "Import Progress",
        component: ImportProgress,
    },
]);

const emit = defineEmits(["close"]);
const nextStep = () => {
    step.value++;
};

const handleClose = () => {
    step.value = 1; // Reset step when modal closes
    emit("close");
};

const POST_IMPORT_ENDPOINT = "/api/import/post";
const PAGE_IMPORT_ENDPOINT = "/api/import/page";
const TRIP_IMPORT_ENDPOINT = "/api/import/trip";

async function checkEndpoint(e) {
    loading.value = true;

    importProgress.value = 0;
    successMessage.value.post_url = "";
    enablePostImport.value = false;
    buttonLabel.value = "Fetching...";

    const url = post_url.value;
    if (!url) {
        this.loading = false;
        this.buttonLabel = "Import";

        return;
    }
    const trimmedUrl = new URL(url);
    const rootDomain = `${trimmedUrl.protocol}//${trimmedUrl.hostname}`;
    const postEndpoint = `${rootDomain}/wp-json/tripcart/v1/posts`;
    const pageEndpoint = `${rootDomain}/wp-json/tripcart/v1/pages`;
    const tripEndpoint = `${rootDomain}/wp-json/tripcart/v1/trips`;
    try {
        await fetchPosts(postEndpoint);
        await fetchPages(pageEndpoint);
        await fetchTrips(tripEndpoint);
        if (totalPostsCount.value !== 0) {
            successMessage.value.post_url = `Successfully fetched ${totalPostsCount.value} posts, ${totalPagesCount.value} pages and ${totalTripsCount.value} trips`;
        }
        enablePostImport.value = true;
        validationErrors.value = <ImportUrl>{};
    } catch (error) {
        validationErrors.value = <ImportUrl>{
            post_url: ["Failed to fetch data from the endpoint"],
        };
        toast.error("Failed to fetch data from the endpoint");
    } finally {
        loading.value = false;
        buttonLabel.value = "Import";
    }
}

const fetchPosts = async (url) => {
    let posts = [];
    const response = await fetch(`${url}`);
    posts = await response.json();
    totalPostsData.value = posts;
    totalPostsCount.value = posts.length;
};

const fetchPages = async (url) => {
    let pages = [];
    const response = await fetch(`${url}`);
    pages = await response.json();
    totalPagesData.value = pages;
    totalPagesCount.value = pages.length;
};

const fetchTrips = async (url) => {
    let trips = [];
    const response = await fetch(`${url}`);
    trips = await response.json();
    totalTripsData.value = trips;
    totalTripsCount.value = trips.length;
};

const importData = async () => {
    loading.value = true;
    enablePostImport.value = false;
    buttonLabel.value = "Importing...";

    await importPosts();
    await importPages();
    await importTrips();

    loading.value = false;
    enablePostImport.value = true;
    buttonLabel.value = "Import";
};

async function importPosts() {
    const posts = totalPostsData.value;
    const importedCount = ref(0);
    const importErrors = ref([]);
    const batchSize = 5; // Define batch size

    for (let i = 0; i < posts.length; i += batchSize) {
        const batch = posts.slice(i, i + batchSize);
        try {
            const response = await importWordpressPosts({
                posts: batch,
            });
            importedCount.value += batch.length;
            importProgress.value = Math.round(
                (importedCount.value / posts.length) * 100,
            );
        } catch (error) {
            importErrors.value.push({
                batch,
                error: error.response?.data?.message || "Batch import failed",
            });
        } finally {
            if (importedCount.value === posts.length) {
                toast.success("All posts imported successfully");
            } else if (importErrors.value.length > 0) {
                toast.error("Some posts failed to import");
            }
        }
    }
}

async function importPages() {
    const pages = totalPagesData.value;
    const importedCount = ref(0);
    const importErrors = ref([]);
    const batchSize = 5; // Define batch size

    for (let i = 0; i < pages.length; i += batchSize) {
        const batch = pages.slice(i, i + batchSize);
        try {
            const response = await importWordpressPages({
                pages: batch,
            });
            importedCount.value += batch.length;
            importProgress.value = Math.round(
                (importedCount.value / pages.length) * 100,
            );
        } catch (error) {
            importErrors.value.push({
                batch,
                error: error.response?.data?.message || "Batch import failed",
            });
        } finally {
            if (importedCount.value === pages.length) {
                toast.success("All pages imported successfully");
            } else if (importErrors.value.length > 0) {
                toast.error("Some pages failed to import");
            }
        }
    }
}

async function importTrips() {
    const trips = totalTripsData.value;
    const importedCount = ref(0);
    const importErrors = ref([]);
    const batchSize = 5; // Define batch size

    for (let i = 0; i < trips.length; i += batchSize) {
        const batch = trips.slice(i, i + batchSize);
        try {
            const response = await importWordpressTrips({
                trips: batch,
            });
            importedCount.value += batch.length;
            importProgress.value = Math.round(
                (importedCount.value / trips.length) * 100,
            );
        } catch (error) {
            importErrors.value.push({
                batch,
                error: error.response?.data?.message || "Batch import failed",
            });
        } finally {
            if (importedCount.value === trips.length) {
                toast.success("All trips imported successfully");
            } else if (importErrors.value.length > 0) {
                toast.error("Some trips failed to import");
            }
        }
    }
}
</script>

<template>
    <div v-if="props.show">
        <transition
            enter-active-class="transition ease-out duration-100"
            enter-from-class="transform opacity-0 scale-95"
            enter-to-class="transform opacity-100 scale-100"
            leave-active-class="transition ease-in duration-75"
            leave-from-class="transform opacity-100 scale-100"
            leave-to-class="transform opacity-0 scale-95"
        >
            <Modal
                :max-height="'max-height-auto'"
                :overflow-true="'overflow-y-hidden'"
                :title="importType.title"
                @close-modal="handleClose"
            >
                <div class="border-b border-base-20 pb-6 mb-6">
                    <p class="text-base-70 text-sm font-normal leading-7 mt-1">
                        {{ importType.description }}
                    </p>
                    <div
                        v-if="step === 3"
                        class="rounded-xl border border-alert-yellow p-4 bg-[#F790090F] mt-4"
                    >
                        <div class="flex gap-4">
                            <ExclamationTriangleIcon
                                class="h-6 w-6 text-alert-yellow"
                            />
                            <p class="text-base text-base-100 leading-6">
                                <span class="font-semibold">Warning: </span>
                                Closing this window may cause the import to
                                fail. Please wait until the process is complete.
                            </p>
                        </div>
                    </div>
                </div>
                <component :is="steps[step - 1].component" @next="nextStep" />
            </Modal>
        </transition>
    </div>
</template>
