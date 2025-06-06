<script lang="ts" setup>
import { onMounted, reactive, ref, watch, computed } from "vue";
import { getPost } from "@/services/editor";
import ArrowRightSvg from "@/svgs/ArrowRightSvg.vue";

const showDummyData = ref(true);
const defaultLayoutSettings = ref([
    {
        type: "text",
        name: "title",
        text: "Title",
        value: "Recent Articles",
        classes: "my-2",
    },
    {
        type: "description",
        name: "description",
        text: "Description",
        value: "You can change this section from Website Settings > Website Builder > Blog.",
        classes: "border-b my-4",
    },
    {
        type: "select",
        name: "posts_filter",
        text: "Posts Filter",
        value: "latest_posts",
        options: ["latest_posts", "choose_posts"],
        posts_id: null,
        classes: "border-b my-4",
    },
    {
        type: "text",
        name: "read_more_label",
        text: "Read More Label",
        value: "Read More",
        classes: "my-2",
    },
    {
        type: "text",
        name: "button_label",
        text: "Button Label",
        value: "View All Articles",
        classes: "my-2",
    },
    {
        type: "url",
        name: "button_url",
        text: "Button URL",
        value: null,
        classes: "border-b my-4",
    },
]);
const defaultStyleSettings = ref([
    {
        type: "selection_option",
        text: "Button Type",
        name: "button_type",
        value: "ghost",
        options: {
            filled: {
                text: "Filled",
                value: null,
            },
            ghost: {
                text: "Ghost",
                value: null,
            },
        },
        classes: "border-b my-4",
    },
    {
        type: "select",
        name: "animation",
        text: "Animation",
        value: "none",
        options: ["none",
            "slide_up_fade_in",
            "slide_down_fade_in",
            "slide_left_fade_in",
            "slide_right_fade_in",
            "clip_in",
            "zoom_in",
            "zoom_out",
            "zoom_in_up",
            "zoom_in_down",
            "zoom_in_left",
            "zoom_in_right",
            "zoom_out_up",
            "zoom_out_down",
            "zoom_out_left",
            "zoom_out_right",
            "flip_left",
            "flip_right",
            "flip_up",
            "flip_down"],
        classes: "mt-4"
    },
    {
        type: "selection_option",
        name: "animation_speed",
        text: "Animation Speed",
        value: "slow",
        options: {
            slow : {
                text: "Slow",
                value: "slow"
            },
            medium : {
                text: "Medium",
                value: "medium"
            },
            fast : {
                text: "Fast",
                value: "fast"
            },
        },
        classes: "mt-4"
    },
    {
        type: "select",
        name: "animation_delay",
        text: "Animation Delay",
        value: "none",
        options: ["none",
            "100ms",
            "200ms",
            "300ms",
            "400ms",
            "500ms",],
        classes: "mt-4"
    },
    {
        type: "select",
        name: "card_animation",
        text: "Card Animation",
        value: "none",
        options: ["none",
            "slide_up_fade_in",
            "slide_down_fade_in",
            "slide_left_fade_in",
            "slide_right_fade_in",
            "clip_in",
            "zoom_in",
            "zoom_out",
            "zoom_in_up",
            "zoom_in_down",
            "zoom_in_left",
            "zoom_in_right",
            "zoom_out_up",
            "zoom_out_down",
            "zoom_out_left",
            "zoom_out_right",
            "flip_left",
            "flip_right",
            "flip_up",
            "flip_down"],
        classes: "mt-4"
    },
    {
        name: "custom_css",
        type: "custom_css",
        text: "Custom CSS",
        value: null,
        classes: "",
    },
]);
interface PropsInterface {
    name: string;
    index: string | number;
    userBlockId: number;
    layout_settings: Object;
    style_settings: Object;
}
interface Style {
    buttonType: string;
    animation: string;
    animationSpeed: string;
    animationDelay: string;
    cardAnimation: string;
}

interface LayoutSetting {
    type: string;
    name: string;
    text: string;
    value: any;
    options?: Record<string, { text: string; value: any }>;
    classes?: string;
}

interface StyleSetting {
    type: string;
    text: string;
    name: string;
    value: any;
    options?: Record<string, { text: string; value: any }>;
    classes?: string;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    name: "Default Section",
    index: 0,
    userBlockId: null,
    layout_settings: null,
    style_settings: null,
});

// Helper function to safely get values from props
const getPropValue = (type: 'layout' | 'style', index: number, option?: string): any => {
    const settings = type === 'layout' ? props.layout_settings : props.style_settings;
    
    if (!settings || !Array.isArray(settings) || !settings[index]) {
        return null;
    }

    const setting = settings[index] as LayoutSetting | StyleSetting;
    
    if (option && setting.options) {
        return setting.options[option]?.value ?? null;
    }
    
    return setting.value ?? null;
};

const postsData = ref([]);
const styles = reactive<Style>({
    buttonType: getPropValue('style', 0) || "filled",
    animation: getPropValue('style', 1) || "none",
    animationSpeed: getPropValue('style', 2) || "slow",
    animationDelay: getPropValue('style', 3) || "none",
    cardAnimation: getPropValue('style', 4) || "none",
});

// Computed properties for layout values
const title = computed(() => getPropValue('layout', 0));
const description = computed(() => getPropValue('layout', 1));
const readMoreLabel = computed(() => getPropValue('layout', 3));
const buttonLabel = computed(() => getPropValue('layout', 4));
const buttonUrl = computed(() => getPropValue('layout', 5) || 'javascript:void(0);');
const customStyle = computed(() => getPropValue('style', 5));
const buttonType = computed(() => props.style_settings?.[0]?.value === 'filled' 
    ? 'border-2 hover:text-[rgb(var(--primary-color-100))] bg-[rgb(var(--primary-color-100))] hover:bg-transparent text-white border-[rgb(var(--primary-color-100))]'
    : 'border-2 text-[rgb(var(--primary-color-100))] border-[rgb(var(--primary-color-100))] hover:bg-[rgb(var(--primary-color-100))] hover:text-white hover:border-[rgb(var(--primary-color-100))]'
);

watch(props, () => {
    showDummyData.value = false;
    styles.buttonType = getPropValue('style', 0) || "filled";
    styles.animation = getPropValue('style', 1) || "none";
    styles.animationSpeed = getPropValue('style', 2) || "slow";
    styles.animationDelay = getPropValue('style', 3) || "none";
    styles.cardAnimation = getPropValue('style', 4) || "none";
    getPostsData();
}, { deep: true });

onMounted(() => {
    if (
        JSON.stringify(props.layout_settings) !==
        JSON.stringify(defaultLayoutSettings.value)
    ) {
        showDummyData.value = false;
    }
    if (
        JSON.stringify(props.style_settings) !==
        JSON.stringify(defaultStyleSettings.value)
    ) {
        showDummyData.value = false;
    }
    getPostsData();
});

const getPostsData = async () => {
    try {
        const response = await getPost({
            layout_settings: props.layout_settings,
            count: 3,
        });
        postsData.value = response.data.posts;
    } catch (error) {
        console.warn(error.message);
    }
};
</script>
<template>
    <component :is="'style'">
        {{ customStyle }}
    </component>
    <div class="m-[var(--section-spacing)] relative blog-section blog-default">
        <h2
            class="text-center text-tc_5xl section-title max-w-[870px] mx-auto"
            :class="[styles.animation !== 'none' ? `${styles.animation}-animation animation-duration-${styles.animationSpeed}` : '', ]"
            :style="styles.animation !== 'none' ? {
                '--animation-delay': `${parseFloat(styles.animationDelay)*0}ms`
            } : {}"
            v-if="title"
        >
            {{ title }}
        </h2>
        <p
            class="mt-2 md:mt-4 text-center lg:text-tc_lg font-medium text-[rgb(var(--base-color-60))] section-description max-w-[870px] mx-auto"
            :class="[styles.animation !== 'none' ? `${styles.animation}-animation animation-duration-${styles.animationSpeed}` : '', ]"
            :style="styles.animation !== 'none' ? {
                '--animation-delay': `${parseFloat(styles.animationDelay)*1}ms`
            } : {}"
            v-if="description"
        >
            {{ description }}
        </p>
        <div
            class="container-1320 mx-auto flex flex-wrap justify-center gap-5 md:gap-[22px] mt-8 md:mt-14"
        >
            <template v-if="showDummyData">
                <div
                    v-for="(item, index) in 3"
                    class="sm:max-w-[calc(50%_-_15px)] lg:max-w-[calc(33.33%_-_15px)]"
                    :class="[styles.cardAnimation !== 'none' ? `${styles.cardAnimation}-animation animation-duration-${styles.animationSpeed}` : '', ]"
                    :style="styles.cardAnimation !== 'none' ? {
                        '--animation-delay': `${parseFloat(styles.animationDelay)*(item+2)}ms`
                    } : {}"
                >
                    <figure>
                        <img
                            :src="`/images/blocks/blog/blog-${index}.jpg`"
                            alt="blog fallback image"
                            class="rounded-t-lg"
                        />
                    </figure>
                    <div
                        class="px-6 pt-4 pb-8 border border-[rgb(var(--base-color-30))] rounded-b-2xl"
                    >
                        <div
                            class="flex items-center flex-wrap gap-2 category-list"
                        >
                            <a
                                href="javascript:void(0);"
                                class="rounded-[30px] px-4 min-w-fit inline-block bg-[rgba(var(--primary-color-100),0.2)] text-[rgb(var(--primary-color-100))] text-sm font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]"
                                >Lifestyle</a
                            >
                            <a
                                href="javascript:void(0);"
                                class="rounded-[30px] min-w-fit px-4 inline-block bg-[rgba(var(--primary-color-100),0.2)] text-[rgb(var(--primary-color-100))] text-sm font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]"
                                >Hiking</a
                            >
                        </div>
                        <h3 class="text-tc_lg mt-4 blog-title">
                            <a
                                href="javascript:void(0)"
                                class="hover:text-[rgb(var(--primary-color-100))]"
                                >Maximizing Your Wanderlust: How We Enhances
                                Exploration</a
                            >
                        </h3>
                        <p class="mt-2 blog-description">
                            Learn how features like destination insights, local
                            recommendations, and interactive maps empower
                            travelers...
                        </p>
                        <a
                            href="javascript:void(0)"
                            class="mt-3 text-tc_sm inline-flex items-center gap-1 font-semibold text-[rgb(var(--primary-color-100))] group blog-btn"
                            v-if="readMoreLabel"
                        >
                            {{ readMoreLabel }}
                            <span
                                class="inline-block transition-all ease-in-out ml-0 group-hover:ml-1"
                            >
                                <svg
                                    width="14"
                                    height="10"
                                    viewBox="0 0 14 10"
                                    fill="none"
                                    xmlns="http://www.w3.org/2000/svg"
                                >
                                    <path
                                        d="M1.66732 5.06641H12.334M12.334 5.06641L8.33399 9.06641M12.334 5.06641L8.33399 1.06641"
                                        stroke="currentcolor"
                                        stroke-width="1.67"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                    />
                                </svg>
                            </span>
                        </a>
                    </div>
                </div>
            </template>
            <template v-else>
                <div
                    v-for="(post, index) in postsData"
                    :key="index"
                    class="sm:max-w-[calc(50%_-_15px)] lg:max-w-[calc(33.33%_-_15px)]"
                    :class="[styles.cardAnimation !== 'none' ? `${styles.cardAnimation}-animation animation-duration-${styles.animationSpeed}` : '', ]"
                    :style="styles.cardAnimation !== 'none' ? {
                        '--animation-delay': `${parseFloat(styles.animationDelay)*(index+2)}ms`
                    } : {}"
                >
                    <figure class="blog-thumbnail rounded-t-l overflow-hidden">
                        <img
                            v-if="post.featured_image"
                            :src="post.featured_image"
                            class="rounded-t-2xl object-cover aspect-[4/3]"
                            alt=""
                            srcset=""
                        />
                        <img
                            v-else
                            :src="`/images/blocks/blog/blog-${index}.jpg`"
                            alt="blog fallback image"
                            class="aspect-[4/3] object-cover rounded-t-lg"
                        />
                    </figure>
                    <div
                        class="px-6 pt-4 pb-8 border border-[rgb(var(--base-color-30))] rounded-b-2xl"
                    >
                        <div
                            class="flex items-center flex-wrap gap-2 category-list"
                        >
                            <a
                                href="javascript:void();"
                                class="rounded-[30px] text-tc_xs min-w-fit px-4 inline-block bg-[rgba(var(--primary-color-100),0.2)] text-[rgb(var(--primary-color-100))] font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]"
                                v-for="(
                                    category, category_index
                                ) in post.post_categories"
                                :key="category_index"
                            >
                                {{ category.title }}
                            </a>
                        </div>
                        <h3 class="text-tc_lg mt-4">
                            <a
                                href="javascript:void(0)"
                                class="hover:text-[rgb(var(--primary-color-100))] blog-title"
                                >{{ post.title }}</a
                            >
                        </h3>
                        <p class="mt-2 blog-description">
                            {{ post.short_description }}
                        </p>
                        <a
                            href="javascript:void(0)"
                            class="mt-3 text-tc_sm inline-flex items-center gap-1 font-semibold text-[rgb(var(--primary-color-100))] group blog-btn"
                            v-if="readMoreLabel"
                        >
                            {{ readMoreLabel }}
                            <span
                                class="inline-block transition-all ease-in-out ml-0 group-hover:ml-1"
                            >
                                <ArrowRightSvg />
                            </span>
                        </a>
                    </div>
                </div>
            </template>
        </div>
        <div class="mt-8 md:mt-14 text-center max-w-[326px] w-full mx-auto">
            <a
                class="inline-block group relative w-full overflow-hidden rounded font-medium transition-all py-3.5 px-6 section-btn"
                :class="[buttonType, styles.animation !== 'none' ? `${styles.animation}-animation animation-duration-${styles.animationSpeed}` : '']"
                :style="styles.animation !== 'none' ? {
                    '--animation-delay': `${parseFloat(styles.animationDelay)}ms`
                } : {}"
                :target="buttonUrl !== 'javascript:void(0);' ? '_blank' : '_self'"
                v-if="buttonLabel"
                :href="buttonUrl"
            >
                {{ buttonLabel }}
            </a>
        </div>
    </div>
</template>