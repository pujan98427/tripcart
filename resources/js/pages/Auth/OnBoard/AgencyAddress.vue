<script setup lang="ts">
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
import { useAccountStore } from "@/store/account.store.ts";
import { onMounted, ref } from "vue";
import vSelect from "vue-select";
import "vue-select/dist/vue-select.css";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import { useRouter } from "vue-router";
import { useAuthStore } from "@/store/useAuthStore";

const store = useAccountStore();
const authStore = useAuthStore();
const submitting = ref(false);
const router = useRouter();

const formData = ref({
    country: null,
    streetAddress: "",
    state: "",
    city: "",
    zipCode: "",
});
const saveAgencyAddress = async () => {
    submitting.value = true;
    try {
        const response = await store.dispatchStoreAgencyAddress(formData.value);
        if (response.data.status === "success") {
            await authStore.fetchUser();
            await router.push({ name: "dashboard" });
        }
    } catch (error) {
        console.log(error);
    } finally {
        submitting.value = false;
    }
};
onMounted(async () => {
    await store.dispatchGetCountries();
    formData.value.country = store.companyProfile.country_id;
    formData.value.streetAddress = store.companyProfile.address1;
    formData.value.state = store.companyProfile.state;
    formData.value.city = store.companyProfile.city;
    formData.value.zipCode = store.companyProfile.zipcode;
});
</script>

<template>
    <div>
        <h2 class="text-3xl">Business Address</h2>
        <div class="border-t-[3px] mt-4 border-secondary-100 w-16"></div>
        <p class="text-base-90 text-sm mt-6">
            Please provide your business address. Displaying your business
            address is a legal requirement in many countries and helps build
            trust with travelers when booking trips.
        </p>
        <form
            class="mt-8 space-y-6 xl:space-y-8"
            @submit.prevent="saveAgencyAddress"
        >
            <div class="">
                <label class="text-base-100 text-sm font-medium">Country</label>
                <v-select
                    v-model="formData.country"
                    class="w-full text-sm mt-1 onboarding"
                    :options="store.countries"
                    clearable
                    label="name"
                    placeholder="Select country"
                    :reduce="(country) => country.id"
                >
                    <template v-slot:option="option">
                        <span class="mr-2">{{ option.flag_emoji }}</span
                        ><span>{{ option.name }}</span>
                    </template>
                    <template v-slot:selected-option="option">
                        <span class="mr-1 mb-1">{{ option.flag_emoji }}</span
                        ><span>{{ option.name }}</span>
                    </template>
                </v-select>
            </div>
            <div class="">
                <label class="text-base-100 text-sm font-medium"
                    >Street Address
                </label>
                <Input
                    v-model="formData.streetAddress"
                    placeholder=""
                    type="text"
                    class="mt-1.5 openInput focus:border-secondary-100"
                />
            </div>
            <div class="flex gap-8">
                <div class="flex-1">
                    <label class="text-base-100 text-sm font-medium"
                        >State/Province
                    </label>
                    <Input
                        v-model="formData.state"
                        type="text"
                        class="mt-1.5 openInput focus:border-secondary-100"
                    />
                </div>
                <div class="flex-1">
                    <label class="text-base-100 text-sm font-medium"
                        >City
                    </label>
                    <Input
                        v-model="formData.city"
                        type="text"
                        class="mt-1.5 openInput focus:border-secondary-100"
                    />
                </div>
            </div>
            <div class="mt-4 w-[calc(50%_-_16px)]">
                <label class="text-base-100 text-sm font-medium"
                    >Zip/Postal Code</label
                >
                <Input
                    v-model="formData.zipCode"
                    type="text"
                    class="mt-1.5 openInput focus:border-secondary-100"
                />
            </div>

            <div class="flex items-center justify-between gap-10 text-right">
                <Button
                    button-type="button"
                    :primary-outline="true"
                    classes="py-[11px] px-6 !border-secondary-100 !text-secondary-100  hover:border-secondary-100 hover:!text-white hover:!bg-secondary-100"
                    @click.prevent="router.push({ name: 'website-info' })"
                >
                    Back
                </Button>
                <Button
                    button-type="submit"
                    classes="py-[11px] px-6 flex !border-secondary-100 !bg-secondary-100 hover:!border-secondary-100 hover:!bg-white hover:!text-secondary-100"
                >
                    <SpinnerSvg1
                        v-if="submitting"
                        class="mr-1 mt-0.5"
                    />Complete
                </Button>
            </div>
        </form>
    </div>
</template>

<style>
.onboarding.vs--open .vs__dropdown-toggle {
    outline: 1px solid #0ab451;
    box-shadow: none !important;
}
</style>
