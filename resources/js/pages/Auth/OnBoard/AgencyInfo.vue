<script setup lang="ts">
import Button from "@/components/Button.vue";
import Input from "@/components/Input.vue";
import ValidationError from "@/components/ValidationError.vue";
import { onMounted } from "vue";
import { TravelCategoryInterface } from "@/types/CategoryTypes.ts";
import { ref } from "vue";
import { getCategories } from "@/services/auth";
import CheckedCircleSvg from "@/svgs/CheckedCircleSvg.vue";
import CrossSvg from "@/svgs/CrossSvg.vue";
import { useRouter } from "vue-router";
import { useDebounceFn } from "@vueuse/core";
import { createToaster } from "@/toast";
import { useAccountStore } from "@/store/account.store.ts";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import { useEventBus } from "@/eventBus";
import { storeUserAgency } from "@/services/account";
const { emitEvent } = useEventBus();
interface AgencyInterface {
    agency_id: number | null;
    name: string;
    subdomain: string;
}
interface AgencyErrorInterface {
    name?: Array<string>;
    subdomain?: Array<string>;
}
const agency = ref<AgencyInterface>({
    agency_id: null,
    name: "",
    subdomain: "",
});
const agencyError = ref<AgencyErrorInterface>({});
const router = useRouter();
const categories = ref<Array<TravelCategoryInterface>>([]);
const toast = createToaster();
const subdomainResponseMessage = ref("");
const subdomainAvailable = ref(false);
const subdomainLoading = ref(false);
const store = useAccountStore();
const submitting = ref(false);

async function storeAgency() {
    submitting.value = true;
    try {
        const formData = {
            agency_id: store.companyProfile.id,
            name: store.companyProfile.title,
            subdomain: store.companyProfile.domain,
        };
        const response = await storeUserAgency(formData);
        if (response.data.status === "success") {
            emitEvent("enableLink");
            await getAgency();
            await router.push({ name: "website-info" });
        }
    } catch (error) {
        if (error.response.status === 422) {
            agencyError.value = error.response.data.errors;
        }
    } finally {
        submitting.value = false;
    }
}

function slugify(str) {
    return String(str)
        .normalize("NFKD") // split accented characters into their base characters and diacritical marks
        .replace(/[\u0300-\u036f]/g, "") // remove all the accents, which happen to be all in the \u03xx UNICODE block.
        .trim() // trim leading or trailing whitespace
        .toLowerCase() // convert to lowercase
        .replace(/[^a-z0-9 -]/g, "") // remove non-alphanumeric characters
        .replace(/\s+/g, "-") // replace spaces with hyphens
        .replace(/-+/g, "-"); // remove consecutive hyphens
}

const generateSlug = useDebounceFn(() => {
    store.companyProfile.domain = slugify(store.companyProfile.title);
    checkSubdomain();
}, 500);

const checkSubdomainDf = useDebounceFn(() => {
    checkSubdomain();
}, 500);

const checkSubdomain = async () => {
    if (!store.companyProfile.domain) {
        subdomainResponseMessage.value = null;
        subdomainAvailable.value = false;
        return;
    }
    store.companyProfile.domain = slugify(store.companyProfile.domain);
    subdomainLoading.value = true;
    subdomainResponseMessage.value = null;
    try {
        const payload = {
            agency_id: store.companyProfile.id,
            subdomain: store.companyProfile.domain,
        };
        const response =
            await store.dispatchCheckSubdomainAvailability(payload);
        if (response.data.status === "success") {
            subdomainResponseMessage.value = response.data.message;
            subdomainAvailable.value = true;
        } else {
            subdomainResponseMessage.value = response.data.message;
            subdomainAvailable.value = false;
        }
    } catch (error) {
        toast.error("Something went wrong.");
    } finally {
        subdomainLoading.value = false;
    }
};

const getAgency = async () => {
    store.dispatchGetAgencyProfile();
};

onMounted(async () => {
    // redirect if agency is configured
    if (store.companyProfile.id) {
        emitEvent("enableLink");
        // await router.push({ name: "website-info" });
    }
    await store.dispatchGetCurrentCountry();
});
</script>

<template>
    <div>
        <h2 class="text-3xl">Setup Your Website</h2>
        <div class="border-t-[3px] mt-4 border-secondary-100 w-16"></div>
        <form class="mt-8 space-y-6 xl:space-y-8" @submit.prevent="storeAgency">
            <div class="">
                <label class="text-base-100 text-sm font-medium"
                    >Company Name</label
                >
                <Input
                    type="text"
                    class="mt-1.5 openInput focus:border-secondary-100"
                    placeholder="eg: Explore Himalaya"
                    v-model="store.companyProfile.title"
                    @input="generateSlug"
                />
                <ValidationError :errors="agencyError.name ?? []" />
            </div>
            <div class=" ">
                <label class="text-base-100 text-sm font-medium"
                    >Subdomain Name
                </label>
                <div class="relative mt-1.5">
                    <Input
                        type="text"
                        class="pr-32 openInput"
                        :class="
                            subdomainAvailable && subdomainResponseMessage
                                ? ' !border-secondary-100 '
                                : !subdomainAvailable &&
                                    subdomainResponseMessage
                                  ? ' !border-[#F79009]'
                                  : ''
                        "
                        placeholder=""
                        v-model="store.companyProfile.domain"
                        @input="checkSubdomainDf"
                    /><span
                        class="absolute right-0 font-medium py-2.5 px-3.5 rounded-r-lg"
                        :class="
                            subdomainAvailable && subdomainResponseMessage
                                ? 'text-white bg-secondary-100'
                                : !subdomainAvailable &&
                                    subdomainResponseMessage
                                  ? 'text-white bg-[#F79009]'
                                  : 'bg-[#DCDFEA]'
                        "
                        >.tripcart.site</span
                    >
                </div>

                <span
                    v-if="subdomainLoading"
                    class="inline-flex font-medium items-center mt-2 gap-2 text-sm text-secondary-100"
                    ><SpinnerSvg1 /><span class="text-base-90"
                        >Checking</span
                    ></span
                >
                <span
                    class="inline-flex text-sm font-medium items-center mt-2 gap-2 text-secondary-100"
                    v-else-if="subdomainAvailable && subdomainResponseMessage"
                    ><CheckedCircleSvg class="" />
                    {{ subdomainResponseMessage }}</span
                >
                <span
                    class="inline-flex text-sm items-center font-medium mt-2 gap-2 text-[#F79009]"
                    v-else-if="!subdomainAvailable && subdomainResponseMessage"
                    ><CrossSvg class="" />{{ subdomainResponseMessage }}</span
                >
                <ValidationError :errors="agencyError.subdomain ?? []" />
            </div>

            <p class="text-sm text-base-90">
                This is the URL to live preview your website. You can use your
                custom domain like yourwebsite.com and connect it to this
                website.
            </p>
            <div class=" ">
                <Button
                    v-if="store.companyProfile.id"
                    button-type="submit"
                    classes="flex items-center justify-center w-full text-center py-[11px] !border-secondary-100 !bg-secondary-100 hover:!border-secondary-100 hover:!bg-white hover:!text-secondary-100"
                    :loading="submitting"
                >
                    Update My Website
                </Button>
                <Button
                    v-else
                    button-type="submit"
                    classes="flex items-center justify-center w-full text-center py-[11px] !border-secondary-100 !bg-secondary-100 hover:!border-secondary-100 hover:!bg-white hover:!text-secondary-100"
                    :disabled="!subdomainAvailable"
                    :loading="submitting"
                >
                    Create My Website
                </Button>
            </div>
        </form>
    </div>
</template>
