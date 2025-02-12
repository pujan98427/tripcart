<script setup lang="ts">
import Importing from "./Importing.vue";
import Finalizing from "./Finalizing.vue";
import ProgressBar from "@/components/ProgressBar.vue";
const emit = defineEmits(["next"]);
import { ref } from "vue";
const progress = ref(80);

setTimeout(() => {
    progress.value = 100;
}, 5000);

setTimeout(() => {
    emit("next");
}, 10000);

</script>

<template>
    <Importing v-if="progress < 100" />
    <Finalizing v-if="progress === 100" />
    <div class="mt-9 space-y-3">
        <div v-if="progress < 100" class="flex items-center justify-between text-base leading-6">
            <span class="text-base-100 font-medium">Importing...</span>
            <span class="text-base-70 font-normal">{{ progress }}%</span>
        </div>
        <ProgressBar :progress="progress" />
    </div>  
</template>