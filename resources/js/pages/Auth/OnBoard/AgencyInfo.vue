<script setup lang="ts">
import Button from '@/components/Button.vue';
import Input from '@/components/Input.vue';
import ValidationError from '@/components/ValidationError.vue';
import { onMounted } from 'vue';
import { TravelCategoryInterface } from '@/types/CategoryTypes.ts';
import { ref } from 'vue';
import { getCategories } from '@/services/auth';
import CheckedCircleSvg from "@/svgs/CheckedCircleSvg.vue";
import CrossSvg from "@/svgs/CrossSvg.vue";
import { useRouter } from "vue-router";
import { useDebounceFn } from "@vueuse/core";
import { createToaster } from "@/toast";
import { useAccountStore } from "@/store/account.store.ts";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import { useEventBus } from "@/eventBus";
import { storeUserAgency } from '@/services/account';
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
    name: '',
    subdomain: '',
});
const agencyError = ref<AgencyErrorInterface>({});
const router = useRouter();
const categories = ref<Array<TravelCategoryInterface>>([]);
const toast = createToaster();
const subdomainResponseMessage = ref('');
const subdomainAvailable = ref(false);
const subdomainLoading = ref(false);
const store = useAccountStore();
const submitting = ref(false);

async function storeAgency(){
    submitting.value = true;
    try{
        const formData = {
            agency_id: store.companyProfile.id,
            name: store.companyProfile.title,
            subdomain: store.companyProfile.domain
        };
        const response = await storeUserAgency(formData);
        if(response.data.status === 'success'){
            emitEvent('enableLink');
            await getAgency();
            await router.push({name: 'website-info'});
        }
    }catch (error){
        if (error.response.status === 422) {
            agencyError.value = error.response.data.errors;
        }
    } finally {
        submitting.value = false;
    }
}

async function fetchCategories() {
    try {
        const response = await getCategories();
        categories.value = response.data.data;
        categories.value.unshift({
            title: 'Select a category',
            slug: ''
        });
    } catch (error) {
    }
}

function slugify(str) {
    return String(str)
        .normalize('NFKD') // split accented characters into their base characters and diacritical marks
        .replace(/[\u0300-\u036f]/g, '') // remove all the accents, which happen to be all in the \u03xx UNICODE block.
        .trim() // trim leading or trailing whitespace
        .toLowerCase() // convert to lowercase
        .replace(/[^a-z0-9 -]/g, '') // remove non-alphanumeric characters
        .replace(/\s+/g, '-') // replace spaces with hyphens
        .replace(/-+/g, '-'); // remove consecutive hyphens
}

const generateSlug = useDebounceFn(() => {
    agency.value.subdomain = slugify(agency.value.name);
    checkSubdomain();
}, 500);

const checkSubdomainDf = useDebounceFn(() => {
    checkSubdomain();
}, 500)

const checkSubdomain = async () => {
    if(!agency.value.subdomain) {
        subdomainResponseMessage.value = null;
        subdomainAvailable.value = false;
        return;
    }
    subdomainLoading.value = true;
    subdomainResponseMessage.value = null;
    try {
        const payload = {
            agency_id: store.companyProfile.id,
            subdomain: store.companyProfile.domain
        };
        const response = await store.dispatchCheckSubdomainAvailability(payload);
        if(response.data.status === 'success'){
            subdomainResponseMessage.value = response.data.message;
            subdomainAvailable.value = true;
        }else{
            subdomainResponseMessage.value = response.data.message;
            subdomainAvailable.value = false;
        }
    } catch (error) {
        toast.error("Something went wrong.");
    } finally {
        subdomainLoading.value = false;
    }
};

const getAgency = async() =>{
    store.dispatchGetAgencyProfile();
}

onMounted(async () => {
    await fetchCategories();
    // await getAgency(); 
    agency.value.agency_id = store.companyProfile.id;
    agency.value.name = store.companyProfile.title;
    agency.value.subdomain = store.companyProfile.domain;

});
</script>

<template>
    <div>
        <h2>Setup Your Website</h2>
        <form class="mt-10" @submit.prevent="storeAgency">
            <div class="">
                <label class="text-base-100 text-sm font-medium">Company Name
                    <span class="text-alert-red">*</span>
                </label>
                <Input
                    type="text"
                    class="mt-1.5"
                    placeholder="eg: Explore Himalaya"
                    v-model="store.companyProfile.title"
                    @input="generateSlug"
                />
                <ValidationError :errors="agencyError.name ?? []" />
            </div>
            <div class=" mt-4">
                <label class="text-base-100 text-sm font-medium">Subdomain Name
                    <span class="text-alert-red">*</span>
                </label>
                <Input
                    type="text"
                    class="mt-1.5"
                    placeholder=""
                    v-model="store.companyProfile.domain"
                    @input="checkSubdomainDf"
                />.tripcart.site
                <br>
                <span v-if="subdomainLoading"><SpinnerSvg1/>Checking</span>
                <span class="flex text-green-700" v-else-if="subdomainAvailable && subdomainResponseMessage"><CheckedCircleSvg class=""/> {{ subdomainResponseMessage }}</span>
                <span class="flex text-danger" v-else-if="!subdomainAvailable && subdomainResponseMessage"><CrossSvg class=""/>{{ subdomainResponseMessage }}</span>
                <ValidationError :errors="agencyError.subdomain ?? []" />
            </div>

            <p>
                This is the URL to live preview your website. You can use
                your custom domain like yourwebsite.com and connect it to
                this website.
            </p>
            <div class=" text-center mt-14">
                <Button v-if="store.companyProfile" button-type="submit" classes="flex" :loading="submitting">
                    Update My Website
                </Button>
                <Button v-else button-type="submit" classes="flex" :disabled="!subdomainAvailable" :loading="submitting">
                   Create My Website
                </Button>
            </div>
        </form>
    </div>
</template>
