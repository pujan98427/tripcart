<script setup lang="ts">
import Modal from "@/components/Modal.vue";
import ImportURL from "./ImportURL.vue";
import ImportDataCount from "./ImportDataCount.vue";
import ImportProgress from "./ImportProgress/index.vue";
import FinalModal from "./FinalModal.vue";
import { useImportStore } from "@/store/import.store";

const importStore = useImportStore();

const props = defineProps({
    show: {
        type: Boolean,
        required: true,
    },
});

const steps = [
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
    {
        label: "Finalizing",
        component: FinalModal,
    },
];

const emit = defineEmits(["close"]);
const nextStep = () => {
    importStore.step++;
};

const restartImport = () => {
    importStore.step = 1;
};

const handleClose = () => {
    if (importStore.step !== 3) {
        importStore.step = 1; // Reset step when modal closes
        emit("close");
    }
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
                :max-width="'max-w-[760px]'"
                :title="
                    importStore.step === 1 || importStore.step === 2
                        ? importStore.importType?.title
                        : ''
                "
                @close-modal="handleClose"
            >
                <div
                    v-if="importStore.step === 1 || importStore.step === 2"
                    class="border-b border-base-20 pb-6 mb-6"
                >
                    <p class="text-base-70 text-sm font-normal leading-7 mt-1">
                        Please ensure that you have installed and activated our
                        <a
                            class="text-primary"
                            href="https://tripcart.com/wp-content/uploads/2025/03/wordpress-to-tripcart.zip"
                            >WordPress plugin</a
                        >.
                    </p>
                </div>
                <component
                    :is="steps[importStore.step - 1].component"
                    @next="nextStep"
                    @restart="restartImport"
                    @close-modal="handleClose"
                />
            </Modal>
        </transition>
    </div>
</template>
