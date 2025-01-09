<script setup lang="ts">
import Button from "@/components/Button.vue";
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import SearchField from "@/components/SearchField.vue";
import { useAuthStore } from "@/store/useAuthStore";
import { ref, watch } from "vue";
import { switchAgency } from "@/services/auth";
import SpinnerSvg1 from "@/svgs/SpinnerSvg1.vue";
import router from "@/router/router";
import Avatar from "@/components/Avatar.vue";
import SiteBranding from "@/components/SiteBranding.vue";
import AuthorWebsite from "@/components/AuthorWebsite.vue";
import ExternalLink from "@/components/ExternalLink.vue";
import useAuthHelper from "@/composables/useAuthHelper";
import { useAccountStore } from "@/store/account.store";

const authStore = useAuthStore();
const accountStore = useAccountStore();
const switch_agency_submitting = ref(-1);
const agencies = ref(authStore.user?.agencies);
const filterQuery = ref("");
const filteredAgencies = ref([]);
const { redirectIfAuthenticated } = useAuthHelper();
const add_agency_submitting = ref(false);

const openWebsite = (domain) => {
    window.open(domain, "_blank");
};

const filter = async () => {
    filteredAgencies.value = await agencies.value.filter(
        (agency) =>
            agency.title &&
            agency.title
                .toLowerCase()
                .includes(filterQuery.value.toLowerCase()),
    );
};

const openDashboard = async (agency, index) => {
    switch_agency_submitting.value = index;
    const payload = {
        agency_id: agency.id,
    };
    const response = await switchAgency(payload);
    await authStore.fetchUser();
    await router.push({ name: "dashboard" });
    switch_agency_submitting.value = false;
};

const addNewAgency = async () => {
    add_agency_submitting.value = true;
    const payload = {};
    const response = await switchAgency(payload);
    await authStore.fetchUser();
    accountStore.companyProfile = {};
    redirectIfAuthenticated();
    add_agency_submitting.value = false;
};
watch(
    filterQuery,
    () => {
        filter();
    },
    { immediate: true },
);
</script>

<template>
    <Layout>
        <header
            class="bg-extraPrimary-100 px-8 py-2 flex sticky top-0 items-center justify-between z-[9999]"
        >
            <SiteBranding
                :show-agency="false"
                classes="max-w-[120px]"
                :location="{ name: 'dashboard' }"
                white
            />
            <div class="flex items-center gap-6">
                <ExternalLink />
                <Avatar />
            </div>
        </header>
        <main class="">
            <section class="">
                <div class="max-w-[1139px] p-8 bg-white mx-auto">
                    <div>
                        <div class="flex items-center justify-between">
                            <h2 class="text-3xl">Your Agencies</h2>
                            <div class="flex justify-center items-center gap-3">
                                <SearchField
                                    v-model="filterQuery"
                                    class="max-w-[320px]"
                                />
                                <Button
                                    classes="py-[11px] gap-2 inline-flex  px-6  text-sm"
                                    @click.prevent="addNewAgency"
                                >
                                    <span class="inline-flex">
                                        <SpinnerSvg1
                                            class="mt-1"
                                            v-if="add_agency_submitting"
                                        />
                                        <AddSvg v-else />
                                    </span>
                                    Add Agency
                                </Button>
                            </div>
                        </div>
                        <div class="mt-6 space-y-4">
                            <div
                                class="flex items-center px-4 py-3 border border-base-20 rounded-xl"
                                v-for="(agency, index) in filteredAgencies"
                                :key="index"
                            >
                                <div class="flex gap-4 items-center flex-1">
                                    <figure>
                                        <img
                                            :src="`https://ui-avatars.com/api/?name=${agency?.title}&amp;size=48&amp;rounded=true&amp;background=EEF4F9&amp;color=111322`"
                                            alt=""
                                            class="rounded-lg"
                                        />
                                    </figure>
                                    <div class="">
                                        <h3
                                            class="text-lg leading-[28px] hover:text-primary-100"
                                        >
                                            <a
                                                href="#"
                                                @click.prevent="
                                                    openDashboard(agency, index)
                                                "
                                                >{{ agency.title }}
                                            </a>
                                        </h3>
                                        <span
                                            class="mt-1 text-base-50 hover:text-primary-100 text-sm inline-block leading-[20px]"
                                        >
                                            <a
                                                href="#"
                                                @click.prevent="
                                                    openWebsite(
                                                        agency.full_domain,
                                                    )
                                                "
                                                >{{ agency.full_domain }}</a
                                            >
                                        </span>
                                    </div>
                                </div>
                                <div class="inline-flex gap-4 items-center">
                                    <Button
                                        class="inline-flex"
                                        :outline="true"
                                        @click.prevent="
                                            openDashboard(agency, index)
                                        "
                                    >
                                        <spinner-svg1
                                            v-if="
                                                switch_agency_submitting ===
                                                index
                                            "
                                            class="mt-0.5 mr-1"
                                        />Open Dashboard
                                    </Button>
                                    <Button
                                        :outline="true"
                                        @click.prevent="
                                            openWebsite(agency.full_domain)
                                        "
                                    >
                                        Visit Website
                                    </Button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>
