<script lang="ts" setup>
import { reactive, watch, computed, ref } from "vue";
import ChevronDownSvg from '@/svgs/ChevronDownSvg.vue';
import Editor from "@/components/Editor.vue";
import { getSelectedTools } from "@/editorjs/editorTools.ts";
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
                            :tools="getSelectedTools(['nestedList', 'header'])"
                            :readonly="true"
                        />
                    </div>
                    <div v-else class="text-gray-500 italic p-4">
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
<style>
.faq-content .editor-content > *{
    pointer-events: none;
}
.faq-content .codex-editor__redactor {
    padding-bottom: 0 !important;
}
</style>