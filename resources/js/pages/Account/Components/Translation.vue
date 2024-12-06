<script setup lang="ts">
import { onMounted, ref, watch } from "vue";
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
import ButtonOutline from "@/components/ButtonOutline.vue";
import DeleteSvg from "@/svgs/DeleteSvg.vue";
import SelectFile from "@/pages/Gallery/SelectFile.vue";
import { Profile, UpdateProfileValidation } from "@/services/account/types.ts";
import { Image } from "@/services/gallery/types.ts";
import { useAccountStore } from "@/store/account.store.ts";
import { useAuthStore } from "@/store/useAuthStore";
import { createToaster } from "@/toast";
import { useDebounceFn } from "@vueuse/core";
import CheckedSvg from "@/svgs/CheckedSvg.vue";
import CrossSvg from "@/svgs/CrossSvg.vue";
import ValidationError from "@/components/ValidationError.vue";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import vSelect from "vue-select";
import { useRouter } from "vue-router";
import "vue-select/dist/vue-select.css";
import ToolTip from "@/components/ToolTip.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import Pagination from "@/components/Pagination.vue";
import SearchField from "@/components/SearchField.vue";

const authStore = useAuthStore();
const store = useAccountStore();
const toast = createToaster();
const router = useRouter();

const profile = ref<Profile>(<Profile>{});
const validationErrors = ref<UpdateProfileValidation>(
    <UpdateProfileValidation>{},
);
const usernameLoading = ref(false);
const usernameResponseMessage = ref(null);
const usernameAvailable = ref(false);
const profileSubmitting = ref(false);

onMounted(() => {
    profile.value = authStore.user;
});

const selectedCode = ref(null);
const companyProfile = ref<Agency>(<Agency>{});


const navigation = ref([
    { label: "Untranslated", value: "204", key: "Untranslated" },
    { label: "Translated", value: "304", key: "Translated" },
]);
const currentIntegration = ref(
    navigation.value.find((item) => item.key === "Untranslated"),
);
console.log(store.countries);

</script>

<template>
    <div class=" ">
        <h2 class="text-3xl text-base-90">Translation</h2>
        <p class="text-base-70 text-sm mt-2">
            You can translate the text into your local language here.
        </p>
        <div
            class="border-t border-base-20 my-6 mx-[calc(50%_-_50vw)] w-screen"
        ></div>
        <form class="">
            <div class="flex items-center flex-col md:flex-row gap-4">
                <div class="basis-[248px]">
                    <label
                        for="trip"
                        class="text-sm font-semibold text-base-100"
                        >Site Language
                    </label>
                </div>
                <div class="flex-1 5">
                    <v-select
                        class="w-full max-w-[200px] text-sm"
                        :options="store.countries"
                        label="name"
                        placeholder="Select country"
                        v-model="companyProfile.country_id"
                        :reduce="(country) => country.id"
                    >
                        <template v-slot:option="option">
                            <span class="mr-2">{{ option.flag_emoji }}</span
                            ><span>{{ option.name }}</span>
                        </template>
                        <template v-slot:selected-option="option">
                            <span class="mr-1 mb-1">{{
                                option.flag_emoji
                            }}</span
                            ><span>{{ option.name }}</span>
                        </template>
                    </v-select>

                    <ValidationError
                        v-if="validationErrors.timezone"
                        :errors="validationErrors.timezone"
                    />
                </div>
            </div>

            <div class="border-t border-base-20 mt-6 mb-2.5"></div>
            <div class="border-b border-base-20 mb-8 flex justify-between">
                <nav aria-label="Tabs" class="-mb-px flex gap-1">
                    <button
                        v-for="(item, index) in navigation"
                        :key="`tab-${index}`"
                        @click.prevent="currentIntegration = item"
                        :class="[
                            currentIntegration.key == item.key
                                ? 'bg-primary-100 text-white'
                                : '  hover:bg-primary-100 hover:text-white ',
                            'inline-flex items-center b rounded-t-md  p-3 text-sm font-medium transition-all duration-300 ease-in-out',
                        ]"
                    >
                        {{ item.label }}({{ item.value }})
                    </button>
                </nav>
                <SearchField class="max-w-[265px] mb-2.5"/>
            </div>

            <!-- untranslated -->
            <div v-if="currentIntegration.key == 'Untranslated'">
                <div class="border border-base-30 rounded-lg">
                    <div
                        class="px-6 py-2 bg-base-10 rounded-t-lg border-b border-base-30"
                    >
                        <span class="text-sm font-medium text-base-70"
                            >Text</span
                        >
                    </div>
                    <div
                        class="[&>*:not(:last-child)]:border-b [&>*:not(:last-child)]:border-base-30"
                    >
                        <div
                            class="flex items-center py-3 px-4"
                            v-for="items in 5"
                        >
                            <label
                                class="text-sm font-semibold text-base-100 basis-[536px]"
                                >Add Tour</label
                            >
                            <Input
                                type="text"
                                placeholder="Your text here..."
                            />
                        </div>
                    </div>
                </div>
            </div>
            <!-- untranslated -->
            <div v-if="currentIntegration.key == 'Translated'">
                <div class="border border-base-30 rounded-lg">
                    <div
                        class="px-6 py-2 bg-base-10 rounded-t-lg border-b border-base-30"
                    >
                        <span class="text-sm font-medium text-base-70"
                            >Text</span
                        >
                    </div>
                    <div
                        class="[&>*:not(:last-child)]:border-b [&>*:not(:last-child)]:border-base-30"
                    >
                        <div
                            class="flex items-center py-3 px-4"
                            v-for="items in 5"
                        >
                            <label
                                class="text-sm font-semibold text-base-100 basis-[536px]"
                                >Add Tour</label
                            >
                            <Input
                                type="text"
                                placeholder="Your text here..."
                            />
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <Pagination :meta="''" :class="'pb-0 !px-0'" :links="''" />
    </div>
</template>

<style scoped></style>
