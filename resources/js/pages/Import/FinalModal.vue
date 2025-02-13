<script setup lang="ts">
import ImportSuccessSvg from "@/svgs/ImportSuccessSvg.vue";
import ImportFailSvg from "@/svgs/ImportFailSvg.vue";
import Button from "@/components/Button.vue";
import { ref } from "vue";

const emit = defineEmits(["restart", "close-modal"]);

const success = ref(true);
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
        <div class="flex justify-center gap-4">
            <div>
                <Button v-if="success"> Go to Posts </Button>
                <Button v-else @click="emit('restart')">
                    Restart Import
                </Button>
            </div>
            <div>
                <Button
                    v-if="success"
                    :primaryOutline="true"
                    classes="py-[11px] gap-2 inline-flex  px-6  text-sm"
                >
                    Go to Pages
                </Button>
                <Button
                    v-else
                    :primaryOutline="true"
                    classes="py-[11px] gap-2 inline-flex  px-6  text-sm"
                >
                    Contact Support
                </Button>
            </div>
        </div>
    </div>
</template>
