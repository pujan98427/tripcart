<script setup lang="ts">
import EmailSvg from "@/svgs/EmailSvg.vue";
import PhoneSvg from "@/svgs/PhoneSvg.vue";
</script>
<template>
    <component :is="'style'">
       
    </component>
    <div class="trip_cart_Title">
        <div
            class="flex items-center [&>*:not(:first-child)]:border-l [&>*:not(:first-child)]:border-base-10 [&>*:not(:first-child)]:pl-3 [&>*:not(:first-child)]:ml-3"
        >
            <div
                class="inline-flex items-center gap-2 text-sm text-[var(--topHeaderTextColor)]"
            >
                <span class="inline-block align-middle text-primary-100">
                    <EmailSvg />
                </span>
                <p>email@domain.com</p>
            </div>

            <div
                class="inline-flex items-center gap-2 text-sm text-[var(--topHeaderTextColor)]"
            >
                <span
                    class="inline-block align-middle text-[var(--topHeaderIconColor)]"
                >
                    <PhoneSvg />
                </span>
                <p>(+12) 123 456 7890</p>
            </div>
        </div>
    </div>
</template>

<style scoped></style>
