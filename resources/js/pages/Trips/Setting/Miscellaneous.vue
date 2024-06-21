<script setup lang="ts">
import { ref } from "vue";
import { createToaster } from "@/toast";
import Layout from "@/layouts/Layout.vue";
import Header from "@/components/Header.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Button from "@/components/Button.vue";
import Editor from "@/components/Editor.vue";
import { saveTourHighlight } from "@/services/trip";

const toast = createToaster();
const submitting = ref(true);
const description = ref(null);

async function submitForm() {
    try {
        submitting.value = true;
        const response = await saveTourHighlight({
            description: description.value,
        });
        if (response) {
            toast.success(response.data.message);
        }
    } catch (e) {
        submitting.value = false;
        toast.error("Error submitting form");
    } finally {
        submitting.value = false;
    }
}
async function updateValue(value) {
    description.value = value;
}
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
                    <form class="space-y-6" @submit.prevent="submitForm">
                        <div class="flex flex-col tablet-md:flex-row gap-4">
                            <div class="basis-[248px]">
                                <label
                                    class="text-sm font-semibold text-base-100 block"
                                    for="email_address"
                                >
                                    Tour Highlight
                                </label>
                            </div>
                            <div class="min-h-[230px] relative z-[100]">
                                <Editor
                                    :note="description"
                                    class=""
                                    @save-note="updateValue"
                                />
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
