<script setup lang="ts">
import fonts from "@/helpers/googleFonts.js";

interface PropsInterface {
    modelValue: string;
}

const props = defineProps<PropsInterface>();
defineEmits(["update:modelValue"]);
</script>

<template>
    <div class="tablet-md:max-w-[420px] xl:max-w-[645px] w-full space-y-6">
        <select
            class="sass-ui h-11 rounded-lg pr-[42px] pl-4 py-1 border border-dark inline-block w-full"
            name="font_family"
            id="font_family"
            :value="props.modelValue"
            @change="
                $emit(
                    'update:modelValue',
                    ($event.target as HTMLSelectElement).value
                )
            "
        >
            <option value="" disabled>Select Font</option>
            <option
                :value="`${font.family}, ${font.category}`"
                v-for="font in fonts"
                :key="font.family"
            >
                {{ font.family }}
            </option>
        </select>
    </div>
</template>
