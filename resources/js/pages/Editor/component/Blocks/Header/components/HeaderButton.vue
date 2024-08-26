<script setup lang="ts">
import { reactive } from "vue";

interface PropsInterface {
    button_text: string;
    button_link: string;
    radius: boolean;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    button_text: "Departure Calendar",
    button_link: "#",
    radius: false,
});
</script>
<template>
    <a
        v-if="props.button_text"
        class="header_button text-tc_sm inline-block group bg-[rgb(var(--headerButtonBackgroundColor))] text-[rgb(var(--headerButtonTextColor))] font-medium transition-all px-6 hover:bg-[rgb(var(--headerButtonBackgroundColor))] hover:text-[rgb(var(--white-color))] hover:shadow-lg"
        :href="props.button_link ? props.button_link : 'javascript:void(0);'"
        :target="props.button_link ? '_blank' : '_self'"
        :class="props.radius ? 'rounded-lg py-[11px]' : 'py-3.5'"
    >
        {{ props.button_text ?? "Departure Calendar" }}
        <span class="inline-block transition-all ease-in-out ml-0">
            <svg
                fill="none"
                height="10"
                viewBox="0 0 14 10"
                width="14"
                xmlns="http://www.w3.org/2000/svg"
            >
                <path
                    d="M1.66732 5.06641H12.334M12.334 5.06641L8.33399 9.06641M12.334 5.06641L8.33399 1.06641"
                    stroke="currentcolor"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="1.67"
                ></path>
            </svg>
        </span>
    </a>
</template>

<style>
.header_button {
    background: linear-gradient(
            rgba(0, 0, 0, 0),
            rgb(var(--headerButtonBackgroundColor))
        ),
        linear-gradient(
            rgb(var(--headerButtonBackgroundColor)),
            rgb(var(--headerButtonBackgroundColor))
        );
}

.header_button:hover {
    background: linear-gradient(
            rgba(0, 0, 0, 0.2),
            rgb(var(--headerButtonBackgroundColor))
        ),
        linear-gradient(
            rgb(var(--headerButtonBackgroundColor)),
            rgb(var(--headerButtonBackgroundColor))
        );
}
</style>
