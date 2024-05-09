<script lang="ts" setup>
import layout from "@/layouts/Layout.vue";
import Header from "./Header.vue";
import asideMenu from "@/layouts/aside/AsideMenu.vue";
import EditSvg from "@/svgs/EditSvg.vue";
import CheckedSvg from "@/svgs/CheckedSvg.vue";
import CrossSvg from "@/svgs/CrossSvg.vue";
import PrimaryButtonOutline from "@/components/ButtonOutlinePrimary.vue";
import Button from "@/components/Button.vue";
import HorizontalDotSvg from "@/svgs/HorizontalDotSvg.vue";
import Editor from "@/components/Editor.vue";
import { ref } from "vue";
import ValidationError from "@/components/ValidationError.vue";
import Input from "@/components/Input.vue";
const pageEditor = ref("");
const title = ref("");

const editTitle= ref(false)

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
    <div class="bg-white min-h-full ">
        <Header />
        <main>
          
            <section class="">
                <div class="max-w-[1127px] px-8 bg-white ml-auto 2xl:mx-auto">
                  
                    <div class="mt-14">
                        <h2 class="text-48  openInput postTitle" placeholder="Add title" :contenteditable="true" autofocus>Sample Page</h2>
                        <span class="inline-flex items-center gap-4">
                            <span>

                                <router-link class="text-base-50" to="https://localhost/excurlo/">
                                    https://localhost/excurlo/<span v-if="!editTitle">slug</span>
                                </router-link>
                                <span v-if="editTitle" class="inline-flex gap-4 ml-2">
                                    <span class="border border-base-30 shadow-1 py-2 rounded px-4 min-w-[212px] inline-block" :contenteditable="true">slug</span>
                                    <span class="inline-flex gap-4 items-center ">
                                        <span class="cursor-pointer"  @click="editTitle = !editTitle">
                                            <CheckedSvg class="w-4 h-4  text-alert-green hover:text-alert-green/90"/>

                                        </span>
                                        <span class="cursor-pointer"  @click="editTitle = !editTitle">
                                            <CrossSvg class="w-4 h-4 text-alert-red hover:text-alert-red/90" />
                                        </span>
                                    </span>
                                </span>
                            </span>
                            <span class="text-base-50 hover:text-primary-100 cursor-pointer"
                            v-if="!editTitle"
                            @click="editTitle = !editTitle"
                            >
                                <EditSvg />
                            </span>
                        </span>
                        <p class="text-base-50 mt-6 font-medium"> <strong >Amit Acharya</strong>  published this on  <strong >26th April 2024.</strong></p>
                        <div class="mt-14">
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
     
    </div>

</template>
<style lang="scss" scoped>
.postTitle:empty:before {
    content: "Add title";
    color: #7D89AF;
}
</style>
