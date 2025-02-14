<script setup lang="ts">
import Importing from "./Importing.vue";
import Finalizing from "./Finalizing.vue";
import ProgressBar from "@/components/ProgressBar.vue";
const emit = defineEmits(["next", "restart", "close-modal"]);
import { onMounted, ref } from "vue";
import { useImportStore } from "@/store/import.store";
import { watch } from "vue";

const importStore = useImportStore();
onMounted(() => {});

watch(
    () => importStore.getImportProgress,
    (newProgress) => {
        if (newProgress === 100) {
            setTimeout(() => {
                emit("next");
            }, 2000);
        }
    },
);
</script>

<template>
    <Importing v-if="importStore.getImportProgress < 100" />
    <Finalizing v-if="importStore.getImportProgress === 100" />
    <div class="mt-9 space-y-3">
        <div
            v-if="importStore.getImportProgress <= 100"
            class="flex items-center justify-between text-base leading-6"
        >
            <span class="text-base-100 font-medium">Importing...</span>
            <span class="text-base-70 font-normal"
                >{{ importStore.getImportProgress }}%</span
            >
        </div>
        <ProgressBar :progress="importStore.getImportProgress" />
    </div>
</template>
