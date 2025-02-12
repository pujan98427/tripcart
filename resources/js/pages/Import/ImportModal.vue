<script setup lang="ts">
import Modal from "@/components/Modal.vue";
import ImportURL from "./ImportURL.vue";
import ImportDataCount from "./ImportDataCount.vue";
import ImportProgress from "./ImportProgress/index.vue";
import { ExclamationTriangleIcon } from "@heroicons/vue/24/outline";
import { ref } from "vue";

const props = defineProps({
    show: {
        type: Boolean,
        required: true,
    },
    importType: {
        type: String,
        required: true,
    },
});

const step = ref(1);
const steps = ref([
    {
        label: "Import URL",
        component: ImportURL,
    },
    {
        label: "Import Data Count",
        component: ImportDataCount,
    },
    {
        label: "Import Progress",
        component: ImportProgress,
    },
]);

const emit = defineEmits(["close"]);

const nextStep = () => {
    step.value++;
};

const handleClose = () => {
    step.value = 1; // Reset step when modal closes
    emit("close");
};
</script>

<template>
    <div v-if="props.show">
        <transition
            enter-active-class="transition ease-out duration-100"
            enter-from-class="transform opacity-0 scale-95"
            enter-to-class="transform opacity-100 scale-100"
            leave-active-class="transition ease-in duration-75"
            leave-from-class="transform opacity-100 scale-100"
            leave-to-class="transform opacity-0 scale-95"
        >
            <Modal
                :max-height="'max-height-auto'"
                :overflow-true="'overflow-y-hidden'"
                :title="
                    importType === 'wp-travel-engine'
                        ? 'WP Travel Engine'
                        : 'WordPress Post & Page'
                "
                @close-modal="handleClose"
            >
                <div class="border-b border-base-20 pb-6 mb-6">
                    <p class="text-base-70 text-sm font-normal leading-7 mt-1">
                        Seamlessly import your WordPress content into Tripcart.
                    </p>
                    <div
                        v-if="step === 3"
                        class="rounded-xl border border-alert-yellow p-4 bg-[#F790090F] mt-4"
                    >
                        <div class="flex gap-4">
                            <ExclamationTriangleIcon
                                class="h-6 w-6 text-alert-yellow"
                            />
                            <p class="text-base text-base-100 leading-6">
                                <span class="font-semibold">Warning: </span>
                                Closing this window may cause the import to
                                fail. Please wait until the process is complete.
                            </p>
                        </div>
                    </div>
                </div>
                <component :is="steps[step - 1].component" @next="nextStep" />
            </Modal>
        </transition>
    </div>
</template>
