<script setup lang="ts">
import { reactive } from "vue";

interface PropsInterface {
    button_text:string;
    button_link:string;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    button_text: "Departure Calendar",
    button_link: "#",
});
</script>
<template>
    <a
    v-if="props.button_link"
        class="header_button inline-block group w-full text-[rgb(var(--headerButtonTextColor))] font-medium transition-all  py-3.5 px-6"
        :href="props.button_link"
    >
        {{ props.button_text??'Departure Calendar'}}
        <span
            class="inline-block transition-all ease-in-out ml-0 group-hover:ml-1"
        >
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

<style >

.header_button {
    background: linear-gradient(rgba(0, 0, 0, 0), rgb(var(--headerButtonBackgroundColor))),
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
