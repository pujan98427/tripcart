<script setup lang="ts">
import Button from '@/components/Button.vue';
import ButtonOutline from '@/components/ButtonOutline.vue';
import Input from '@/components/Input.vue';
import ValidationError from '@/components/ValidationError.vue';
import { useTripStore } from '@/store/useTripStore.js';
import DeleteSvg from '@/svgs/DeleteSvg.vue';
import AddSvg from '@/svgs/AddSvg.vue';
import HelpToolSvg from '@/svgs/HelpToolSvg.vue';
import { createToaster } from '@/toast';
import { storeToRefs } from 'pinia';
import { onMounted, ref } from 'vue';

const toast = createToaster();
const useTrip = useTripStore();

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

const emits = defineEmits<{
    (event: 'saved', menu: string);
}>();

function save(): void {
    if (!useTrip.isTripSaved) {
        toast.warning('Please save the trip first');
        return;
    }
    infoError.value = [];
    useTrip
        .saveInfo()
        .then((response) => {
            toast.success(response.data.message);
            emits('saved', 'TripMapSetting');
        })
        .catch((error) => {
            if (error.response.status === 422) {
                toast.error('Please, validate your data before saving');
                infoError.value = error.response.data.errors;
            } else {
                toast.error('Unable to save Trip Info.');
            }
        });
}


</script>
<template>
    <div class="">
        <div class=" ">
            <div class=" ">
                <h2 class="text-xl text-base-90 mb-4">Trip Info</h2>
                <div class="border-b border-base-20 mb-4"></div>
            </div>
            <div
                v-if="infos.length"
                class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-6"
            >
                <div
                    class="flex flex-col md:flex-row gap-4 w-full"
                    v-for="(info, index) in infos"
                    :key="index"
                >
                    <div class="basis-[248px] inline-flex items-center gap-1.5">
                        <label
                            for="name"
                            class="text-sm font-semibold text-base-500"
                        >
                            {{ info.name }}</label
                        >
                    
                    </div>
                    <div class="flex items-center gap-4 flex-1">
                    
                        <Input
                            v-model="info.value"
                            type="text"
                            placeholder="Write you text..."
                            class="w-full"
                        />
                        <ValidationError
                            :errors="errorMessage(index, 'value')"
                        />
                     
                    </div>
                </div>
            </div>
            <ButtonOutline classes="py-[11px] gap-2 inline-flex  px-6  text-sm mt-6" @click="save">
                <span class="inline-flex">
                        <AddSvg />
                    </span>
                    Add TripInfo
            </ButtonOutline>
            <div class="border-b border-base-20 mt-6"></div>
            <Button classes="py-[7px] px-6 px-6 mt-8" @click="save">
                Save & Continue
            </Button>
        </div>
    </div>
</template>
