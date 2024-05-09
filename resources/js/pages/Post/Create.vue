<script lang="ts" setup>
import layout from "@/layouts/Layout.vue";
import Header from "./Header.vue";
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
    <div class="bg-white min-h-full ">
        <Header />
        <main>
          
            <section class="">
                <div class="max-w-[1127px] px-8 bg-white ml-auto 2xl:mx-auto">
                  
                    <div class="mt-14">
                        <h2 class="text-48  openInput postTitle" placeholder="Add title" :contenteditable="true" autofocus>Sample Page</h2>
                        <div class="">
                            <router-link to="https://localhost/excurlo/">
                                https://localhost/excurlo/
                            </router-link>
                        </div>
                        <div class="">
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
