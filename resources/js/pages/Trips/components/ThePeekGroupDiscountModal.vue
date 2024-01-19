<script setup lang="ts">
import VModal from '@/components/Modal.vue';
import VButton from '@/components/Button.vue';

interface PropsInterface {
    title?: string;
    toggle: boolean;
    structure: Array<T>;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    toggle: true,
    structure: [],
});

const emits = defineEmits<{
    (event: 'close'): void;
}>();

function emitCloseEvent(): void {
    emits('close');
}
</script>

<template>
    <v-modal
        v-if="props.toggle"
        :title="props.title"
        @close-modal="emitCloseEvent"
    >
        <div class="my-6">
            <template v-if="props.structure.length">
                <slot></slot>
            </template>
            <template v-else>
                <h4>
                    Please configure departure date(s) to view group discounts.
                </h4>
            </template>
        </div>
        <v-button classes="block py-2.5 px-6" @button-clicked="emitCloseEvent"
            >Okay
        </v-button>
    </v-modal>
</template>
