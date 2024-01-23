<script setup lang="ts">
import VModal from '@/components/Modal.vue';
import VButton from '@/components/Button.vue';
import monthToReadableLabel from '@/helpers/monthProvider';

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
                <template
                    v-for="(structure, index) in props.structure"
                    :key="index"
                >
                    <h2 v-if="structure.type === 'date'">
                        {{ monthToReadableLabel(structure.value) }}
                    </h2>
                    <table
                        v-if="structure.type === 'table'"
                        class="w-full rounded-lg mt-4"
                    >
                        <thead class="w-full">
                            <tr class="rounded-t-2xl bg-base-10">
                                <th
                                    class="py-3 px-4 border-b border-base-20 text-base-70 text-left font-medium text-xs"
                                >
                                    Min Pax
                                </th>
                                <th
                                    class="py-3 px-4 border-b border-base-20 text-base-70 text-left font-medium text-xs"
                                >
                                    Max Pax
                                </th>
                                <th
                                    class="py-3 px-4 border-b border-base-20 text-base-70 text-left font-medium text-xs"
                                >
                                    Amount
                                </th>
                            </tr>
                        </thead>
                        <tbody class="w-full">
                            <tr
                                v-for="data in structure.value"
                                class="odd:bg-base-150 rounded-2xl border-b border-light last:border-b-0"
                            >
                                <td
                                    class="px-6 py-4 tablet-md:min-w-[300px] whitespace-nowrap relative font-medium text-sm text-base-500 text-left align-middle"
                                >
                                    {{ data.min }}
                                </td>
                                <td
                                    class="px-6 py-4 tablet-md:min-w-[300px] whitespace-nowrap relative font-medium text-sm text-base-500 text-left align-middle"
                                >
                                    {{ data.max ?? '-' }}
                                </td>
                                <td
                                    class="px-6 py-4 tablet-md:min-w-[300px] whitespace-nowrap relative font-medium text-sm text-base-500 text-left align-middle"
                                >
                                    {{ data.amount }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </template>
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
