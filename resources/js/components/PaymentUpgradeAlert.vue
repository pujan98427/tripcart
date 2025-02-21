<script setup lang="ts">
const props = defineProps({
    padding: {
        type: Boolean,
        default: false,
        required: false,
    },
    margin: {
        type: String,
        default: "Upgrade Now",
        required: false,
    },
    buttonLabel: {
        type: String,
        default: "",
        required: false,
    },
});
</script>

<template>
    <div class="absolute inset-0 bg-white/60 z-[9997]">
        <div
            class="max-w-[1139px] mx-auto"
            :class="[
                props.padding ? '' : 'px-8',
                props.margin == '' ? 'mt-[144px]' : props.margin,
            ]"
        >
            <div
                class="flex items-center gap-4 p-4 border bg-[#FFF8F0] border-alert-yellow rounded-lg [box-shadow:_0px_12px_24px_0px_#00000014]"
            >
                <div class="flex-1 relative">
                    <span class="absolute top-0 left-0">
                        <svg
                            width="24"
                            height="25"
                            viewBox="0 0 24 25"
                            fill="none"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <circle cx="12" cy="12.5" r="8" fill="white" />
                            <path
                                d="M12 24.5C18.6177 24.5 24 19.1177 24 12.5C24 5.8823 18.6177 0.5 12 0.5C5.3823 0.5 0 5.8823 0 12.5C0 19.1177 5.3823 24.5 12 24.5ZM6.5286 12.173L11.6673 6.35C11.8443 6.14844 12.156 6.14844 12.3329 6.35L17.4716 12.173C17.7236 12.4613 17.5197 12.9113 17.1388 12.9113H14.5373V18.1847C14.5373 18.5233 14.2607 18.7999 13.922 18.7999H10.0736C9.73494 18.7999 9.45837 18.5233 9.45837 18.1847L9.45954 12.9113H6.85797C6.47712 12.9113 6.27315 12.4613 6.5286 12.173Z"
                                fill="#F79009"
                            />
                        </svg>
                    </span>
                    <span class="pl-9 inline-block"> <slot /> </span>
                </div>
                <router-link
                    :to="{ name: 'plans' }"
                    class="basis-[133px] bg-alert-yellow hover:opacity-90 text-white text-sm rounded py-2.5 px-5 font-semibold"
                >
                    {{ props.buttonLabel }}
                </router-link>
            </div>
        </div>
    </div>
</template>
