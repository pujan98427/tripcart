<script setup lang="ts">
import { onMounted } from "vue";
import PreviewSvg from "@/svgs/PreviewSvg.vue";
import { useAuthStore } from "@/store/useAuthStore";

defineProps({
    url: String,
    darkColor: Boolean,
});

const authStore = useAuthStore();
</script>

<template>
    <a
        :href="`${url}?sessionId=${authStore.user?.agency?.session_id}&agencyKey=${authStore.user?._agency_key}`"
        target="_blank"
        class="inline-block relative group hover:text-primary-100 cursor-pointer"
        :class="darkColor ? 'text-base-100' : ' text-base-50'"
    >
        <slot name="linkContent">
            <PreviewSvg />
            <span
                class="invisible z-10 absolute opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:scale-100 group-hover:translate-y-0 scale-[0.75] translate-y-[19px] left-1/2 -translate-x-1/2 w-max max-w-[300px] shadow-9 py-2 px-3 text-white bg-base-90 text-base-100 text-[14px] font-normal top-[calc(100%_+_20px)] rounded-lg block transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
            >
                <span
                    class="border-8 -top-4 inline-block w-[7.08px] h-2.5] absolute left-1/2 -translate-x-1/2 border-transparent border-b-base-90"
                ></span>
                Preview
            </span>
        </slot>
    </a>
</template>
