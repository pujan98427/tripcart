<script lang="ts" setup>
import layout from "@/layouts/Layout.vue";
import Heading from "@/components/Header.vue";
import asideMenu from "@/layouts/aside/AsideMenu.vue";
import PrimaryButtonOutline from "@/components/ButtonOutlinePrimary.vue";
import Button from "@/components/Button.vue";
import HorizontalDotSvg from "@/svgs/HorizontalDotSvg.vue";
import Editor from "@/components/Editor.vue";
import { ref } from "vue";
import ValidationError from "@/components/ValidationError.vue";
import Input from "@/components/Input.vue";
const pageEditor = ref("");
const title = ref("");

interface ValidationErrorsInterface {
    title?: Array<string>;
    description?: Array<string>;
    author_id?: Array<string>;
}

const validationErrors = ref<ValidationErrorsInterface>({
    title: [],
    description: [],
    author_id: [],
});

const saveNote = (note) => {
    generalTrip.value.description = note;
};

</script>
<template>
    <layout>
        <Heading />
        <main>
            <aside-menu />
            <section class="pl-[298px]">
                <div class="max-w-[1139px] p-8 bg-white ml-auto 2xl:mx-auto">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-6">
                            <h1
                                v-pre
                                class="inline-flex text-2xl text-base-90 items-center gap-2"

                            >
<!--                                {{ Sample Page }}-->
                            </h1>
                            <Button
                                classes="py-[11px] gap-2 inline-flex items-center  px-6  text-sm"
                            >
                                <span
                                    class="inline-flex justify-center items-center font-bold text-base bg-white w-6 h-6 text-primary-100 rounded-full group-hover:bg-primary-100 group-hover:text-white transition-all duration-300 ease-in-out"
                                >
                                    B
                                </span>
                                Edit With Builder
                            </Button>
                        </div>
                        <div class="flex justify-center items-center gap-4">
                            <router-link to="/" class="text-base-100 hover:text-primary-100">
                                <svg
                                    width="18"
                                    height="17"
                                    viewBox="0 0 18 17"
                                    fill="none"
                                    xmlns="http://www.w3.org/2000/svg"
                                >
                                    <path
                                        d="M16.5 6L16.5 1M16.5 1H11.5M16.5 1L9.83333 7.66667M7.33333 2.66667H5.5C4.09987 2.66667 3.3998 2.66667 2.86502 2.93915C2.39462 3.17883 2.01217 3.56129 1.77248 4.03169C1.5 4.56647 1.5 5.26654 1.5 6.66667V12C1.5 13.4001 1.5 14.1002 1.77248 14.635C2.01217 15.1054 2.39462 15.4878 2.86502 15.7275C3.3998 16 4.09987 16 5.5 16H10.8333C12.2335 16 12.9335 16 13.4683 15.7275C13.9387 15.4878 14.3212 15.1054 14.5608 14.635C14.8333 14.1002 14.8333 13.4001 14.8333 12V10.1667"
                                        stroke="currentcolor"
                                        stroke-width="1.67"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    />
                                </svg>
                            </router-link>
                            <Button
                                classes="py-[11px]  inline-flex   px-6  text-sm"
                            >

                                Publish
                            </Button>
                            <PrimaryButtonOutline
                                classes="py-[11px] gap-2 inline-flex  px-6  text-sm"
                            >
                            Copy this
                            </PrimaryButtonOutline>
                            <span class="text-base-70 border-l border-base-30 pl-4">
                                <HorizontalDotSvg />
                            </span>
                        </div>
                    </div>
                    <div class="border-b border-base-30 pt-6"></div>
                    <div class="mt-14">
<!--                        <h2 class="text-48 text-center openInput" :contenteditable="true" autofocus>Sample Page</h2>-->
                        <div class="flex flex-col tablet-md:flex-row gap-4">
                            <div class="basis-[200px] inline-flex items-center gap-1.5">
                                <label
                                    class="text-sm font-semibold text-base-100"
                                    for="email_address"
                                >
                                    Title</label
                                >
                            </div>
                            <div class="flex-1">
                                <Input
                                    v-model="title"
                                    class="w-full"
                                    placeholder="Title goes here..."
                                    type="string"
                                />
                                <ValidationError :errors="validationErrors.title" />
                            </div>
                        </div>

                        <div class="flex flex-col tablet-md:flex-row gap-4 mt-6">
                            <div class="basis-[200px] inline-flex items-center gap-1.5">
                                <label
                                    class="text-sm font-semibold text-base-100"
                                    for="email_address"
                                >
                                    Post</label
                                >
                            </div>
                        </div>

                        <div class="border-t border-b border-base-20 mt-4 p-6 min-h-[230px] relative z-[100]">
                            <Editor
                                :note="pageEditor"
                                class=""
                                @save-note="saveNote"
                            />

                        </div>
                    </div>
                </div>
            </section>
        </main>
    </layout>
</template>
<style lang="scss" scoped></style>
