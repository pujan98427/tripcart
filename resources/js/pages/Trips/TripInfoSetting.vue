<script setup lang="ts">
import Button from '@/components/Button.vue';
import Input from '@/components/Input.vue';
import ValidationError from '@/components/ValidationError.vue';
import { useTripStore } from '@/store/useTripStore.js';
import DeleteSvg from '@/svgs/DeleteSvg.vue';
import DragSvg from '@/svgs/DragSvg.vue';
import HelpToolSvg from '@/svgs/HelpToolSvg.vue';
import { createToaster } from '@/toast';
import { storeToRefs } from 'pinia';
import { onMounted, ref } from 'vue';
import draggable from 'vuedraggable';

const toast = createToaster();
const useTrip = useTripStore();
const trip_slug = ref('dasia-senger');
interface Info {
    id?: number;
    name: string;
    type: string;
    value?: string;
    order?: string;
    slug: string;
}
const { infos }: Info = storeToRefs(useTrip);
onMounted(() => {
    useTrip.fetchInfos();
});
interface InfoError {
    value?: Array<string>;
    order?: Array<string>;
}
const dragConfig = {
    animation: 200,
    group: 'description',
    disabled: false,
    ghostClass: 'ghost',
    handle: '.info-drag',
};
const infoError = ref<Array<InfoError>>([]);

/**
 * Infos error method
 */
function errorMessage(index: number, field: string): Array<string | null> {
    if (infoError.value[`infos.${index}.${field}`]) {
        return infoError.value[`infos.${index}.${field}`];
    }
    return [];
}
function save(): void {
    infoError.value = [];
    useTrip
        .saveInfo()
        .then((response) => toast.success(response.data.message))
        .catch((error) => {
            if (error.response.status === 422) {
                toast.error('Please, validate your data before saving');
                infoError.value = error.response.data.errors;
            } else {
                toast.error('Unable to save Trip Info.');
            }
        });
}
function delteteInfo(index) {
    infos.value.splice(index, 1);
}
</script>
<template>
    <div class="">
        <div class="bg-white rounded-tl-2xl rounded-bl-2xl mt-2 p-8">
            <div class=" ">
                <h2 class="text-xl text-base-90 mb-4">Trip Info</h2>
                <div class="border-b border-base-20 mb-4"></div>
            </div>
            <div
                v-if="infos.length"
                class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-6"
            >
                <draggable
                    item-key="info-list"
                    v-bind="dragConfig"
                    class="space-y-4"
                    v-model="infos"
                >
                    <template #item="{ element, index }">
                        <div class="flex flex-col md:flex-row gap-4 w-full">
                            <div
                                class="basis-[165px] inline-flex items-center gap-1.5"
                            >
                                <label
                                    for="name"
                                    class="text-sm font-semibold text-base-500"
                                >
                                    {{ element.name }}</label
                                >
                                <span class="inline-block text-base-50">
                                    <HelpToolSvg />
                                </span>
                            </div>
                            <div class="flex items-center gap-4 flex-1">
                                <span class="text-base-50 info-drag">
                                    <DragSvg />
                                </span>
                                <Input
                                    v-model="element.value"
                                    type="text"
                                    placeholder="Write you text..."
                                    class="w-full"
                                />
                                <ValidationError
                                    :errors="errorMessage(index, 'value')"
                                />
                                <span
                                    class="text-base-50 cursor-pointer hover:text-primary-100"
                                    @click="delteteInfo(index)"
                                >
                                    <DeleteSvg />
                                </span>
                            </div>
                        </div>
                    </template>
                </draggable>
            </div>
            <div class="border-b border-base-20 mt-6"></div>
            <Button classes="py-[7px] px-6 px-6 mt-8" @click="save">
                Save & Continue
            </Button>
        </div>
    </div>
</template>
