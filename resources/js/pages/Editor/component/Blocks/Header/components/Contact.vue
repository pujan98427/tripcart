<script setup lang="ts">
import EmailSvg from "@/svgs/EmailSvg.vue";
import PhoneSvg from "@/svgs/PhoneSvg.vue";
import WhatsappSvg from "@/svgs/WhatsappSvg.vue";

interface PropsInterface {
    email_text: string;
    contact_text: string;
    icon_color: string;
    linkWhatsapp: boolean;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    email_text: "",
    contact_text: "",
    icon_color: "",
    linkWhatsapp: false,
});
</script>
<template>
    <div class="trip_cart_Title contact"  v-if="props.email_text || props.contact_text">
        <div
            class="flex items-center [&>*:not(:first-child)]:border-l [&>*:not(:first-child)]:border-base-10 [&>*:not(:first-child)]:pl-3 [&>*:not(:first-child)]:ml-3"
           
            >
            <div
                class="inline-flex items-center gap-2 text-tc_xs text-[rgb(var(--headerIconTextColor))]"
                v-if="props.email_text"
            >
                <span class="inline-block align-middle text-[rgb(var(--headerIconColor))]">
                    <EmailSvg />
                </span>
                <p>{{ props.email_text }}</p>
            </div>

            <div
                class="inline-flex items-center gap-2 text-tc_xs text-[rgb(var(--headerIconTextColor))]"
                v-if="props.contact_text"
            >
                <span
                    class="inline-block align-middle text-[rgb(var(--headerIconColor))]"
                >
                    <WhatsappSvg v-if="props.linkWhatsapp" />
                    <PhoneSvg v-else />
                </span>
                <p>{{ props.contact_text }}</p>
            </div>
        </div>
    </div>
</template>

