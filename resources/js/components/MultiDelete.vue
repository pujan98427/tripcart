<script setup>
import Button from "./Button.vue";
import ButtonOutline from "./ButtonOutline.vue";

const props = defineProps({
    imageIds: Array,
});

const emits = defineEmits(["deleteClicked", "deleteCancelled"]);
</script>
<template>
    <div class="fixed bottom-0 w-full left-[280px]">
        <div class="bg-white border-top border-light space-x-4 px-8 py-4">
            <span
                >{{ props.imageIds.length }} Item{{
                    props.imageIds.length > 1 ? "s" : ""
                }}
                Selected</span
            >
            <Button class="py-[7px] px-6" @click="$emit('deleteClicked')">
                Delete
            </Button>
            <ButtonOutline
                class="py-[7px] px-6"
                @click="$emit('deleteCancelled')"
                >Cancel</ButtonOutline
            >
        </div>
    </div>
</template>
