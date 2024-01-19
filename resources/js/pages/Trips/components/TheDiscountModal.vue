<script setup lang="ts">
import Modal from '@/components/Modal.vue';
import VButton from '@/components/Button.vue';

interface PropsInterface {
    priceCategoryTitle: string;
    toggle: boolean;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    priceCategoryTitle: 'Adult',
    toggle: true,
});

const emits = defineEmits<{
    (event: 'closeModal'): void;
}>();

function emitCloseModel(): void {
    emits('closeModal');
}
</script>

<template>
    <modal
        v-if="props.toggle"
        :title="`${props.priceCategoryTitle} - Group Discount`"
        @close-modal="emitCloseModel"
    >
        <div class="border-b border-base-20 mt-6" />
        <div class="my-6">
            <slot></slot>
        </div>
        <v-button classes="block py-2.5 px-6" @button-clicked="emitCloseModel"
            >Save</v-button
        >
    </modal>
</template>
