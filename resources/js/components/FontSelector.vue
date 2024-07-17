<script setup lang="ts">
import {ref, watch} from 'vue';
import fonts from "@/helpers/googleFonts.js";
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";

interface PropsInterface {
    modelValue?: string;
}
const props = defineProps<PropsInterface>();
const selectedFontFamily = ref(props.modelValue);
const emits = defineEmits(["update:modelValue"]);

watch(() => selectedFontFamily.value, (newValue) => {
    if(newValue){
        emits('update:modelValue', newValue.family + ', ' + newValue.category);
    }
});
</script>

<template>
    <div class="tablet-md:max-w-[420px] xl:max-w-[645px] w-full space-y-6">
        <v-select
            v-model="selectedFontFamily"
            class="  w-full"
            :options="fonts"
            clearable
            label="family"
            selectOnTab
            placeholder="Choose Font Family"
        >
            <template #search="{ attributes, events }">
                <input
                    v-bind="attributes"
                    v-on="events"
                    placeholder="Search font family"
                    class="vs__search !bg-white"

                />
            </template>
        </v-select>
    </div>
</template>
