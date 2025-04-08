<script setup lang="ts">
import { ref, onMounted, computed, watch } from "vue";
import ListLoader from "@/components/ListLoader.vue";
import Header from "./Header.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "./AsideMenu.vue";
import Field from "./Field.vue";
import Settings from "./Settings.vue";
import { useRoute,useRouter } from "vue-router";
import { customFormStore } from "@/store/customFormStore";
import { useAccountStore } from "@/store/account.store.ts";
const accountStore = useAccountStore();
const route = useRoute();
const currentSection = ref<string>("Field");
const ProfileControl = ref<boolean>(true);
const loading = ref(false);
const formStore = customFormStore();

onMounted(async () => {
  await formStore.getFormAddress(accountStore.companyProfile.id);
    if(route.name==='form-edit'){
        loading.value = true;
        await formStore.setFormDetail(route.params.slug);
        loading.value = false;
    }else{
      formStore.initializeFormSetting();
    }
});

const customizeField = computed(() => {
    switch (currentSection.value) {
        case "Field":
            return Field;
        case "Settings":
            return Settings;
        default:
            return Field;
    }
});

const selectedMenu = (menu: string) => {
    currentSection.value = menu;
};

function toggleProfileControl() {
    ProfileControl.value = !ProfileControl.value;
}

watch(() => accountStore.companyProfile.id, async () => {
    await formStore.getFormAddress(accountStore.companyProfile.id);
});
</script>

<template>
    <Layout>
        <Header />
        <div
            class="aside-overlay w-[265px] h-screen fixed top-0 z-[1] left-0 bottom-0"
        ></div>
        <aside
            class="w-[271px] fixed top-0 bg-primary-10 bottom-0 left-0 z-[9998] transition-all duration-300 ease-in-out"
        >
            <div class="pt-[104px] h-screen overflow-y-auto small-scroll">
                <AsideMenu
                    :active="currentSection"
                    @click="selectedMenu"
                    @toggle-control="toggleProfileControl"
                />
            </div>
        </aside>
        <main class="pl-[271px]">
            <section class="max-w-[1139px] p-8 bg-white  mx-auto">
                <div v-if="customizeField" class="transition-all duration-100">
                    <ListLoader v-if="loading" />
                    <transition name="slide-anim">
                        <component :is="customizeField" />
                    </transition>
                </div>
            </section>
        </main> 
    </Layout>
</template>
