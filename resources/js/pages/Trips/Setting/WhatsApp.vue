<script setup lang="ts">
import { ref, watch } from "vue";
import Input from "@/components/Input.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import ValidationError from "@/components/ValidationError.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import ToolTip from "@/components/ToolTip.vue";
import SelectFile from "@/pages/Gallery/SelectFile.vue";
import UploadSvg from "@/svgs/UploadSvg.vue";
import Button from "@/components/Button.vue";
import Subdued from "@/components/Subdued.vue";

const props = defineProps({
    modelValue: {
        type: Boolean,
        required: true
    },
    whatsAppInfo: {
        type: Object,
        required: true
    },
    validationErrors: {
        type: Object,
        required: true
    }
});

const emit = defineEmits(["update:modelValue", "update:whatsAppInfo"]);

const selectedImage = ref(props.whatsAppInfo.photo);
const agentImage = ref(null);

// Watch for changes in props.whatsAppInfo.photo and update selectedImage accordingly
watch(() => props.whatsAppInfo.photo, (newPhoto) => {
    selectedImage.value = newPhoto;
}, { immediate: true });

function selectAgentPhoto(image) {
    selectedImage.value = image;
    emit("update:whatsAppInfo", {
        ...props.whatsAppInfo,
        photoId: image.id,
        photo: image
    });
}

const removeSelectedImage = () => {
    selectedImage.value = null;
    emit("update:whatsAppInfo", {
        ...props.whatsAppInfo,
        photoId: "",
        photo: null
    });
};
</script>

<template>
    <div class="flex flex-col items-center tablet-md:flex-row gap-4">
        <div class="basis-[248px]">
            <label
                class="text-sm font-semibold text-base-100 block"
                for="email_address"
            >
                Display WhatsApp Info
            </label>
        </div>
        <div class="flex-1">
            <switch-toggle
                :model-value="modelValue"
                @update:model-value="emit('update:modelValue', $event)"
            />
        </div>
    </div>

    <template v-if="modelValue">
        <div class="space-y-5 p-6 bg-base-10 border border-base-20 rounded-lg">
            <div>
                <span class="text-base font-semibold text-base-100 block">
                    WhatsApp Quick Help
                </span>
                <subdued>
                    These information display below the pricing section display
                    on the right on the tour page.
                </subdued>
            </div>
            <div class="flex flex-col items-center tablet-md:flex-row gap-4">
                <div class="basis-[224px]">
                    <label
                        class="text-sm font-semibold text-base-100 block"
                        for="email_address"
                    >
                        Name
                    </label>
                </div>
                <div class="flex-1">
                    <Input
                        :model-value="whatsAppInfo.name"
                        @update:model-value="emit('update:whatsAppInfo', { ...whatsAppInfo, name: $event })"
                        type="text"
                        placeholder="Sophia Reynolds"
                    />
                    <ValidationError
                        :errors="validationErrors['whatsAppInfo.name']"
                    />
                </div>
            </div>
            <div class="flex flex-col items-center tablet-md:flex-row gap-4">
                <div class="basis-[224px]">
                    <label
                        class="text-sm font-semibold text-base-100 block"
                        for="email_address"
                    >
                        Tagline
                    </label>
                </div>
                <div class="flex-1">
                    <Input
                        :model-value="whatsAppInfo.tagline"
                        @update:model-value="emit('update:whatsAppInfo', { ...whatsAppInfo, tagline: $event })"
                        type="text"
                        placeholder="Need help? Talk to an expert."
                    />
                    <span class="mt-2 inline-block text-xs text-base-70">
                        A short and catchy sentence that introduces or
                        highlights the contact person's role or availability,
                        designed to grab attention.
                    </span>
                    <ValidationError
                        :errors="validationErrors['whatsAppInfo.tagline']"
                    />
                </div>
            </div>
            <div class="flex flex-col items-center tablet-md:flex-row gap-4">
                <div class="basis-[224px]">
                    <label
                        class="text-sm font-semibold text-base-100 block"
                        for="email_address"
                    >
                        Greeting Message
                    </label>
                </div>
                <div class="flex-1">
                    <Input
                        :model-value="whatsAppInfo.initial_message"
                        @update:model-value="emit('update:whatsAppInfo', { ...whatsAppInfo, initial_message: $event })"
                        type="text"
                        placeholder="Hello, how can I help you?"
                    />
                    <span class="mt-2 inline-block text-xs text-base-70">
                        Here you can add the default greetings message for
                        Whatsapp.
                    </span>
                    <ValidationError
                        :errors="validationErrors['whatsAppInfo.initial_message']"
                    />
                </div>
            </div>
            <div class="flex flex-col items-center tablet-md:flex-row gap-4">
                <div class="basis-[224px]">
                    <label
                        class="text-sm font-semibold text-base-100 block"
                        for="email_address"
                    >
                        WhatsApp Number
                    </label>
                </div>
                <div class="flex-1">
                    <Input
                        :model-value="whatsAppInfo.number"
                        @update:model-value="emit('update:whatsAppInfo', { ...whatsAppInfo, number: $event })"
                        type="text"
                        placeholder="+1-2345678901"
                    />
                    <span class="mt-2 inline-block text-xs text-base-70">
                        Please add the phone number with country code like
                        +1-2345679081
                    </span>
                    <ValidationError
                        :errors="validationErrors['whatsAppInfo.number']"
                    />
                </div>
            </div>

            <div class="flex flex-col items-center tablet-md:flex-row gap-4">
                <div class="basis-[224px]">
                    <label
                        class="flex items-center gap-1 text-sm font-semibold text-base-100"
                    >
                        Make Sticky
                        <span
                            class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                        >
                            <HelpToolSvg />
                            <ToolTip
                                class="!z-[99999]"
                                :centerMode="true"
                                :bottomMode="true"
                            >
                                This feature makes the WhatsApp section sticky
                                along with the pricing widget on your tour page.
                            </ToolTip>
                        </span>
                    </label>
                </div>
                <div class="flex-1">
                    <switch-toggle
                        :model-value="whatsAppInfo.sticky"
                        @update:model-value="emit('update:whatsAppInfo', { ...whatsAppInfo, sticky: $event })"
                    />
                    <ValidationError
                        :errors="validationErrors['whatsAppInfo.sticky']"
                    />
                </div>
            </div>
            <div class="flex flex-col items-center tablet-md:flex-row gap-4">
                <div class="basis-[224px]">
                    <label
                        class="text-sm font-semibold text-base-100 block"
                        for="email_address"
                    >
                        Photo
                    </label>
                </div>
                <div class="flex-1">
                    <select-file
                        ref="agentImage"
                        class="!z-[9999999]"
                        @file-selected="selectAgentPhoto"
                    />
                    <div v-if="!selectedImage && modelValue">
                        <div
                            class="rounded shadow-1 p-4 cursor-pointer text-center border border-base-30 w-full"
                            @click="agentImage?.openDialog()"
                        >
                            <span
                                class="inline-block text-center text-primary-100"
                            >
                                <UploadSvg />
                            </span>
                            <p class="text-sm">
                                <span class="font-semibold text-primary-100"
                                    >Open Image Gallery</span
                                >
                            </p>
                        </div>
                    </div>
                    <div
                        v-if="selectedImage && modelValue"
                        class="flex items-center justify-start gap-3"
                    >
                        <div class="group">
                            <img
                                :src="selectedImage.path"
                                class="rounded-full w-14 h-14 object-cover object-center aspect-square"
                            />
                        </div>
                        <div class="flex items-center justify-center gap-4">
                            <Button @click="agentImage?.openDialog()">
                                Replace
                            </Button>
                            <Button :danger="true" @click="removeSelectedImage">
                                Delete
                            </Button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </template>
</template>
