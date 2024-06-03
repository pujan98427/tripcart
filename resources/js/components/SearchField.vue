<script setup>
import SearchSvg from "@/svgs/SearchSvg.vue";
import { ref } from "vue";
import { useDebounceFn } from "@vueuse/shared";

const props = defineProps({
    placeholder: {
        type: String,
        required: false,
        default: "Search",
    },
    modelValue: {
        required: false,
    },
});

const emits = defineEmits(["update:modelValue", "buttonClicked"]);

const referenceInput = ref(null);

const keywordChanged = useDebounceFn(
    (event) => {
        emits("update:modelValue", event.target.value);
    },
    500,
    { maxWait: 1500 }
);

const clicked = () => {
    return emits("buttonClicked", referenceInput.value.value);
};
</script>

<template>
    <form  class="relative xl:w-[440px]" v-on:keydown.enter.prevent="clicked">
        <input
            class="h-11 text-sm shadow-1 rounded-lg py-3 border border-base-30 w-full pr-3.5 pl-[38px] inline-block placeholder-base-50"
            type="search"
            name="search"
            :value="props.modelValue"
            :placeholder="props.placeholder"
            @input="keywordChanged"
            ref="referenceInput"
        />
        <button
            type="button"
            class="admin absolute top-[14px] left-4 text-base-50 hover:text-primary-100"
            @click.prevent="clicked"
        >
            <SearchSvg />
        </button>
    </form>
</template>
