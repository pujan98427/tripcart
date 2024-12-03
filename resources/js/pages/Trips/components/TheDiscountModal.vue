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
    <transition enter-active-class="transition ease-out duration-100"
                            enter-from-class="transform opacity-0 scale-95"
                            enter-to-class="transform opacity-100 scale-100"
                            leave-active-class="transition ease-in duration-75"
                            leave-from-class="transform opacity-100 scale-100"
                            leave-to-class="transform opacity-0 scale-95">
    <modal
        v-if="props.toggle"
         :maxHeight="'h-auto'"
        :title="`${props.priceCategoryTitle} - Group Discount`"
        @close-modal="emitCloseModel"
    >
        <div class="border-b border-base-20 mt-6" />
        <div class="my-6">
            <slot></slot>
        </div>
        <v-button classes="block py-2.5 px-6" @button-clicked="emitCloseModel"
            >Save
        </v-button>
    </modal>
    </transition>
</template>
