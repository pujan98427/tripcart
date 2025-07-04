<script lang="ts" setup>
import { reactive, watch, computed, ref } from "vue";
import ChevronDownSvg from '@/svgs/ChevronDownSvg.vue';
import Editor from "@/components/Editor.vue";
import { getSelectedTools } from "@/editorjs/editorTools.ts";
import { getAllTools } from "@/editorjs/editorTools.ts";
import IframeEditor from "@/components/IframeEditor.vue";

type PropsInterface = {
    name: string;
    index: string | number;
    userBlockId: number;
    layout_settings: Array<{
        name: string;
        value: any;
        options?: Record<string, { value: any }>;
        features?: any[];
    }>;
    style_settings: Array<{
        name: string;
        value: any;
        options?: Record<string, { value: any }>;
        features?: any[];
    }>;
};

type Styles = {
    questionFontSize: string;
    answerFontSize: string;
    animation: string;
    animationSpeed: string;
    animationDelay: string;
    cardAnimation: string;
}

type FeatureItem = {
    name: string;
    value: string;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    name: "Default Section",
    index: 0,
    userBlockId: null,
    layout_settings: null,
    style_settings: null,
});

function getPropValue<
    T extends {
        name: string;
        value?: any;
        options?: Record<string, { value: any }>;
        features?: any[];
    }
    >(settings: T[] | null | undefined, name: string, option?: string): any {
    if (!settings) return null;

    const setting = settings.find((setting) => setting.name === name);
    if (!setting) return null;

    if (name === "repeator") {
        return setting.features || null;
    }

    if (option && setting.options) {
        const optionValue = setting.options[option];
        return optionValue ? optionValue.value : null;
    }

    return setting.value ?? null;
}

const styles = reactive<Styles>({
    questionFontSize: getPropValue(props.style_settings, "font_size", "title") || "20px",
    answerFontSize:
        getPropValue(props.style_settings, "font_size", "description") || "18px",
    animation: getPropValue(props.style_settings, "animation") || "none",
    animationSpeed: getPropValue(props.style_settings, "animation_speed") || "slow",
    animationDelay: getPropValue(props.style_settings, "animation_delay") || "0",
    cardAnimation: getPropValue(props.style_settings, "card_animation") || "none",
});

const title = computed(() => getPropValue(props.layout_settings, "title"));
const description = computed(() => getPropValue(props.layout_settings, "description"));
const customStyle = computed(() => getPropValue(props.style_settings, "custom_css"));
const features = computed(() => getPropValue(props.layout_settings, "repeator")) || [];

watch(
    props,
    () => {
        styles.questionFontSize =
        getPropValue(props.style_settings, "font_size", "title") || "20px";
        styles.answerFontSize =
        getPropValue(props.style_settings, "font_size", "description") || "18px";
        styles.animation = getPropValue(props.style_settings, "animation") || "none";
        styles.animationSpeed =
        getPropValue(props.style_settings, "animation_speed") || "slow";
        styles.animationDelay = getPropValue(props.style_settings, "animation_delay") || "0";
        styles.cardAnimation = getPropValue(props.style_settings, "card_animation") || "none";
    },
    { deep: true }
);

const expandedItems = ref<boolean[]>([]);

// Initialize expandedItems array when features change
watch(features, (newFeatures) => {
    const featuresArray = Array.isArray(newFeatures) ? newFeatures : [];
    expandedItems.value = new Array(featuresArray.length).fill(false);
}, { immediate: true });

const toggleExpanded = (index: number) => {
    expandedItems.value[index] = !expandedItems.value[index];
};

// Helper function to create stable keys for editor content
const getEditorKey = (feature: any, index: number) => {
    const editorContent = getPropValue(feature, `editor_js_${index}`);
    if (!editorContent || !editorContent.blocks || editorContent.blocks.length === 0) {
        return `editor-${props.userBlockId}-${index}-empty`;
    }
    
    // Only recreate component when:
    // 1. Number of blocks changes
    // 2. Block types change
    // 3. Significant content length changes (every 50 characters)
    const blockSignature = editorContent.blocks.map((block: any) => {
        const textLength = block.data?.text?.length || 0;
        const lengthBucket = Math.floor(textLength / 50) * 50; // Group by 50 chars
        return `${block.type}-${lengthBucket}`;
    }).join('|');
    
    return `editor-${props.userBlockId}-${index}-${blockSignature}`;
};
</script>

<template>
    <component :is="'style'">
        #userBlockLayout-{{ index }} { --questionFontSize:{{ styles.questionFontSize }}px;
        --answerFontSize:{{ styles.answerFontSize }}px; }
        {{ customStyle }}
    </component>
    <div
        class="mt-10 pb-2 md:mt-24 relative faqs-section faqs-section-default"
    >
        <div class="container-1320 mx-auto" v-if="title || description">
            <h2
                class="text-center text-tc_5xl section-title max-w-[870px] mx-auto"
                :class="[
                styles.animation !== 'none'
                    ? `${styles.animation}-animation animation-duration-${styles.animationSpeed}`
                    : '',
                ]"
                :style="
                styles.animation !== 'none'
                    ? {
                        '--animation-delay': `${parseFloat(styles.animationDelay) * 0}ms`,
                    }
                    : {}
                "
                v-if="title"
            >
                {{ title }}
            </h2>
            <p
                class="mt-2 md:mt-4 text-center lg:text-tc_lg font-medium section-description max-w-[870px] mx-auto"
                :class="[
                styles.animation !== 'none'
                    ? `${styles.animation}-animation animation-duration-${styles.animationSpeed}`
                    : '',
                ]"
                :style="
                styles.animation !== 'none'
                    ? {
                        '--animation-delay': `${parseFloat(styles.animationDelay) * 1}ms`,
                    }
                    : {}
                "
                v-if="description"
            >
                {{ description }}
            </p>
        </div>
        <div
            v-if="features.length"
            class="w-[min(100%-32px,1118px)] mx-auto mt-8 md:mt-14 flex flex-col"
        >
        <div
            class="faq-item first:border-t border-b border-[rgb(var(--base-color-20))]"
            :class="[
            styles.cardAnimation !== 'none'
                ? `${styles.cardAnimation}-animation animation-duration-${styles.animationSpeed}`
                : '',
            ]"
            :style="
            styles.cardAnimation !== 'none'
                ? {
                    '--animation-delay': `${
                    parseFloat(styles.animationDelay) * (index + 2)
                    }ms`,
                }
                : {}
            "
            v-for="(feature, index) in features"
            :key="index"
        >
            <div
            class="overflow-hidden rounded-lg transition-all duration-300 ease-in-out"
            >
            <button
                :id="`controlsAccordionItem-${props.index}-${index}`"
                type="button"
                class="faq-title py-4 flex w-full items-center justify-between leading-7 text-left font-semibold text-tc_lg md:[font-size:var(--questionFontSize,24px)] group hover:text-[rgb(var(--primary-color-100))] focus-visible:text-[rgb(var(--primary-color-100))] focus-visible:outline-none"
                :aria-controls="`accordionItem-${props.index}-${index}`"
                :aria-expanded="expandedItems[index] ? 'true' : 'false'"
                @click="toggleExpanded(index)"
                :class="expandedItems[index] ? 'text-[rgb(var(--primary-color-100))]' : 'text-[rgb(var(--base-color-100))]'         "
            >
                {{ getPropValue(feature, "question") }}
                    <span class="transition-all duration-300 ease-in-out ml-auto group-hover:text-[rgb(var(--primary-color-100))] group-focus-visible:text-[rgb(var(--primary-color-100))]"
                        :class="expandedItems[index] ? 'rotate-0 text-[rgb(var(--primary-color-100))]' : 'rotate-180 text-[rgb(var(--base-color-100))]'">
                        <ChevronDownSvg />
                    </span>
            </button>
            <transition
                enter-active-class="transition-all duration-300 ease-in-out"
                leave-active-class="transition-all duration-300 ease-in-out"
                enter-from-class="max-h-0 opacity-0 overflow-hidden"
                leave-to-class="max-h-0 opacity-0 overflow-hidden"
            >
                <div
                v-show="expandedItems[index]"
                :id="`accordionItem-${props.index}-${index}`"  
                role="region"
                :aria-labelledby="`controlsAccordionItem-${props.index}-${index}`"
                >
                <div
                    class="faq-content text-tc_sm md:[font-size:var(--answerFontSize,18px)] text-pretty pb-4 leading-7"
                >
                    <div class="editor-content" v-if="getPropValue(feature, `editor_js_${index}`)">
                        <IframeEditor
                            :key="getEditorKey(feature, index)"
                            :note="getPropValue(feature, `editor_js_${index}`) || {}"
                            :tools="feature[1].tools ? getSelectedTools(feature[1].tools) : getAllTools(['nestedList'])"
                            :reusable-block="true"
                            :readonly="true"
                        />
                    </div>
                    <div v-else class="text-gray-500 italic p-4 text-sm">
                        No content available
                    </div>
                </div>
                </div>
            </transition>
            </div>
        </div>
        </div>
    </div>
</template>
<style lang="scss">
.faq-content .editor-content > *{
    pointer-events: none;
}
.faq-content .codex-editor__redactor {
    padding-bottom: 0 !important;
}
.faqs-section {
    .editorjs-table {
        tbody tr {
            &:nth-child(even) {
                @apply bg-[rgb(var(--primary-color-10))];
            }

            td {
                @apply py-4;
            }
        }
    }

    .cdx-block {
        padding: .4em 0;
    }
    .tc-table {
        font-size: inherit !important;
        border-left: 1px solid var(--color-border);
    }
    .tc-wrap {
        height: auto !important;
    }
    .editor-content {
        a {
            @apply text-[rgb(var(--primary-color-100))] underline hover:no-underline;
        }
    }

    blockquote {
        border-left-width: 8px !important;
        border-color: rgb(var(--primary-color-20)) !important;
        @apply border-8 relative  min-h-[unset] p-6 md:p-12;
        @apply my-3 p-4 md:p-8 #{!important};

        &::before {
            content: "";
            position: absolute;
            top: -15px;
            left: -15px;
            width: 32px;
            height: 32px;
            background-size: 100%;
            background-image: url("data:image/svg+xml,%3Csvg width='48' height='48' viewBox='0 0 48 48' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Crect x='4' y='4' width='40' height='40' fill='white'/%3E%3Crect x='4' y='4' width='40' height='40' stroke='white' stroke-width='8'/%3E%3Cpath d='M22.5054 13.8729C18.5684 16.3929 16.6004 19.4299 16.6004 22.9799C16.6004 24.0849 16.7934 24.6369 17.1774 24.6369L17.5734 24.5299C17.8854 24.4099 18.1364 24.3499 18.3294 24.3499C19.4564 24.3499 20.3994 24.7599 21.1544 25.5799C21.9104 26.3999 22.2884 27.4099 22.2884 28.6159C22.2884 29.7729 21.8784 30.7559 21.0634 31.5629C20.2474 32.3699 19.2634 32.7729 18.1114 32.7729C16.5034 32.7729 15.1764 32.1129 14.1314 30.7899C13.0884 29.4699 12.5674 27.8099 12.5674 25.8129C12.5674 23.5529 13.0094 21.4859 13.8974 19.6099C14.7874 17.7349 16.1414 16.0399 17.9654 14.5249C19.7894 13.0109 20.9534 12.2529 21.4574 12.2529C21.7934 12.2529 22.0694 12.4149 22.2854 12.7389C22.5014 13.0619 22.6094 13.3439 22.6094 13.5839L22.5024 13.8719L22.5054 13.8729ZM35.4654 13.8729C31.5284 16.3929 29.5614 19.4289 29.5614 22.9809C29.5614 24.0859 29.7544 24.6379 30.1384 24.6379L30.5344 24.5309C30.8464 24.4109 31.0974 24.3509 31.2904 24.3509C32.3934 24.3509 33.3304 24.7609 34.0974 25.5809C34.8674 26.4009 35.2494 27.4109 35.2494 28.6169C35.2494 29.7739 34.8394 30.7569 34.0244 31.5639C33.2084 32.3709 32.2244 32.7739 31.0724 32.7739C29.4644 32.7739 28.1374 32.1139 27.0924 30.7909C26.0494 29.4709 25.5284 27.8109 25.5284 25.8139C25.5284 23.5299 25.9764 21.4439 26.8784 19.5579C27.7784 17.6709 29.1334 15.9809 30.9454 14.4909C32.7604 12.9999 33.9174 12.2539 34.4204 12.2539C34.7574 12.2539 35.0334 12.4159 35.2504 12.7399C35.4654 13.0639 35.5734 13.3459 35.5734 13.5859L35.4654 13.8729Z' fill='%232A85FF'/%3E%3C/svg%3E%0A");
        }
        .cdx-input[contenteditable="false"] {
            @apply border-none shadow-none font-medium rounded-none min-h-[unset];
        }
        .cdx-quote__caption[contenteditable="false"] {
            @apply italic;
        }
    }

    .codex-editor .codex-editor__redactor {
        padding-bottom: 0 !important;
    }
    .break-word {
        word-break: break-word;
    }
    .editor-content {
        word-break: break-word;

        ul {
            @apply list-disc  ml-3;
        }

        ol {
            @apply list-decimal  ml-3;
        }

        :is(ul, ol) li {
            @apply pt-2;
        }

        h1 {
            font-size: clamp(1.78em, 5vw, var(--heading-h1-size, 2.67em)); // 32px to 48px
        }

        h2 {
            font-size: clamp(1.56em, 4vw, var(--heading-h2-size, 2.22em)); // 28px to 40px
        }

        h3 {
            font-size: clamp(1.33em, 3.5vw, var(--heading-h3-size, 1.78em)); // 24px to 32px
        }

        h4 {
            font-size: clamp(1.22em, 3vw, var(--heading-h4-size, 1.56em)); // 22px to 28px
        }

        h5 {
            font-size: clamp(1.11em, 2.5vw, var(--heading-h5-size, 1.33em)); // 20px to 24px
        }

        h6 {
            font-size:  var(--heading-h6-size, 1.11em); // 18px 
        }

        .editorjs-content {
            @apply space-y-6;
        }
    }

    .simple-image {
        padding: 20px 0;
    }

    .simple-image img {
        margin-bottom: 10px;
    }

    .simple-image.stretched img {
        max-width: none !important;
        width: 100%;
    }

    .simple-image.withBorder {
        border: 1px solid #e8e8eb;
        padding: 1px;
    }

    .simple-image [contenteditable] {
        text-align: center;
        font-style: italic;
        color: #5e5e5e;
        padding: 10px;
        font-size: 14px;
        outline: none;
    }
}

</style>