<script setup lang="ts">
import FinalizingSvg from "@/svgs/FinalizingSvg.vue";
import { onMounted } from "vue";
const emit = defineEmits(["next", "restart", "close-modal"]);

onMounted(() => {
    // setTimeout(() => {
    //     emit("next");
    // }, 500);
});
</script>

<template>
    <div class="space-y-6">
        <div class="text-center">
            <div class="space-y-1">
                <h3 class="text-base-100 text-xl font-semibold leading-8">
                    Finalizing Import...
                </h3>
            </div>
        </div>
        <div class="flex justify-center">
            <FinalizingSvg />
        </div>
    </div>
</template>
