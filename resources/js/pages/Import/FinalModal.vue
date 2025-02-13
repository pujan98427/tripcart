<script setup lang="ts">
import ImportSuccessSvg from "@/svgs/ImportSuccessSvg.vue";
import ImportFailSvg from "@/svgs/ImportFailSvg.vue";
import Button from "@/components/Button.vue";
import { onMounted, ref } from "vue";
import { useImportStore } from "@/store/import.store";
import router from "@/router/router";

const emit = defineEmits(["restart", "close-modal"]);
const importStore = useImportStore();
const success = ref(true);
onMounted(() => {
    importStore.clearData();
});
</script>

<template>
    <div class="space-y-6">
        <div class="space-y-1 text-center">
            <h3 class="text-base-100 text-xl font-semibold leading-8">
                {{
                    success
                        ? "Success! Your Data is Now Ready"
                        : "Oops! Something Went Wrong"
                }}
            </h3>
            <p class="text-base-70 text-sm leading-6 max-w-[436px] mx-auto">
                {{
                    success
                        ? "Your content has been imported successfully. You can now review and manage it as needed."
                        : "We encountered an issue while importing your content. Please try again or check for errors."
                }}
            </p>
        </div>
        <div class="flex justify-center">
            <ImportSuccessSvg v-if="success" />
            <ImportFailSvg v-else />
        </div>
        <div v-if="importStore.importType.type === 'wp-post-page'">
            <div v-if="success" class="flex justify-center gap-4">
                <Button @click.prevent="() => router.push({ name: 'post' })">
                    Go to Posts
                </Button>
                <Button
                    :primaryOutline="true"
                    classes="py-[11px] gap-2 inline-flex  px-6  text-sm"
                    @click.prevent="() => router.push({ name: 'blog-page' })"
                >
                    Go to Pages
                </Button>
            </div>
            <div v-else class="flex justify-center gap-4">
                <Button @click="emit('restart')"> Restart Import </Button>
                <Button
                    :primaryOutline="true"
                    classes="py-[11px] gap-2 inline-flex  px-6  text-sm"
                >
                    Contact Support
                </Button>
            </div>
        </div>
        <div
            class="flex justify-center gap-4"
            v-else-if="importStore.importType.type === 'wp-travel-engine'"
        >
            <div v-if="success">
                <Button
                    @click.prevent="() => router.push({ name: 'tour-listing' })"
                >
                    Go to Tours
                </Button>
            </div>
            <div v-else class="flex justify-center gap-4">
                <Button @click="emit('restart')"> Restart Import </Button>
                <Button
                    :primaryOutline="true"
                    classes="py-[11px] gap-2 inline-flex  px-6  text-sm"
                >
                    Contact Support
                </Button>
            </div>
        </div>
    </div>
</template>
