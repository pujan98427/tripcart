<script setup lang="ts">
import ButtonOutline from "@/components/ButtonOutline.vue";
import Button from "@/components/Button.vue";
import CrossSvg from "@/svgs/CrossSvg.vue";

interface PropsInterface {
    title: string;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    title: "Off canvas title",
});

const emits = defineEmits<{
    (e: "close"): void;
}>();
</script>

<template>
    <div
        class="pointer-events-none fixed inset-y-0 right-0 flex max-w-full z-[99999] transition-all ease-in-out duration-300 translate-x-0"
    >
        <div
            class="max-w-[384px] w-screen pointer-events-auto small-scroll mt-[82px] shadow-14 overflow-y-auto"
        >
            <div class="bg-white pb-9 h-full">
                <div
                    class="flex items-center p-4 justify-between bg-white sticky top-0 border-b border-base-30"
                >
                    <h3 class="font-semibold">{{ props.title }}</h3>
                    <button
                        class="text-alert-red hover:text-alert-red/90"
                        @click="emits('close')"
                    >
                        <CrossSvg />
                    </button>
                </div>
                <slot></slot>
            </div>
        </div>
    </div>
</template>
