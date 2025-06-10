<script lang="ts" setup>
import { onMounted, reactive, ref, watch, computed } from "vue";
import { getPost } from "@/services/editor";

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

const props = withDefaults(defineProps<PropsInterface>(), {
    name: "Default Section",
    index: 0,
    userBlockId: null,
    layout_settings: null,
    style_settings: null,
});

// Helper function to safely get values from props
const getPropValue = (type: 'layout' | 'style', index: number, option?: string) => {
    const settings = type === 'layout' ? props.layout_settings : props.style_settings;
    if (!settings || !settings[index]) return null;
    
    if (option && settings[index].options) {
        return settings[index].options[option]?.value;
    }
    return settings[index].value;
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
            count: 5,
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
    <div class="m-[var(--section-spacing)] relative blog-section blog-one">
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
            class="container-1320 mx-auto grid md:grid-cols-2 gap-5 md:gap-8 lg:gap-14 mt-8 md:mt-14"
        >
            <template v-if="showDummyData">
                <div class=""
                :class="[styles.cardAnimation !== 'none' ? `${styles.cardAnimation}-animation animation-duration-${styles.animationSpeed}` : '', ]"
                :style="styles.cardAnimation !== 'none' ? {
                    '--animation-delay': `${parseFloat(styles.animationDelay)*2}ms`
                } : {}"
                >
                    <div class=" ">
                        <figure class="elative blog-thumbnail">
                            <img
                                src="/images/blocks/blog/blog-l-3.jpg"
                                alt="blog fallback-image"
                                class="rounded-2xl"
                            />
                            <div class="absolute top-6 left-6">
                                <span
                                    class="inline-flex items-center gap-2 category-list"
                                >
                                    <a
                                        href="javascript:void(0);"
                                        class="rounded-[30px] px-4 inline-block bg-[rgba(var(--white-color),0.8)] text-[rgb(var(--text-color-100))] text-sm font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]"
                                        >Lifestyle</a
                                    >
                                    <a
                                        href="javascript:void(0);"
                                        class="rounded-[30px] px-4 inline-block bg-[rgba(var(--white-color),0.8)] text-[rgb(var(--text-color-100))] text-sm font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]"
                                        >Hiking</a
                                    >
                                </span>
                            </div>
                        </figure>
                        <div class="pt-6 px-6">
                            <h3 class="text-tc_4xl blog-title">
                                <a
                                    href="javascript:void(0);"
                                    class="hover:text-[rgb(var(--primary-color-100))]"
                                    >Maximizing Your Wanderlust: How We Enhances
                                    Exploration</a
                                >
                            </h3>
                            <p class="mt-2 blog-description">
                                Learn how features like destination insights,
                                local recommendations, and interactive maps
                                empower travelers to make the most out of every
                                journey.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="space-y-8">
                    <div
                        class="flex items-center"
                        :class="[styles.cardAnimation !== 'none' ? `${styles.cardAnimation}-animation animation-duration-${styles.animationSpeed}` : '', ]"
                        :style="styles.cardAnimation !== 'none' ? {
                            '--animation-delay': `${parseFloat(styles.animationDelay)*(index+3)}ms`
                        } : {}"
                        v-for="(i, index) in 4"
                        :key="i"
                    >
                        <figure
                            class="max-w-[135px] md:max-w-[202px] h-[135px] rounded-2xl overflow-hidden w-full"
                        >
                            <img
                                :src="`/images/blocks/blog/blog-${index}.jpg`"
                                alt="blog fallback-image"
                                class="rounded-2xl"
                            />
                        </figure>
                        <div class="px-6 flex-1">
                            <div
                                class="inline-flex items-center gap-6 category-list"
                            >
                                <span class="inline-flex items-center gap-2">
                                    <a
                                        href="javascript:void(0);"
                                        class="rounded-[30px] px-4 inline-block bg-[rgba(var(--primary-color-100),0.2)] text-[rgb(var(--primary-color-100))] text-sm font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]"
                                        >Lifestyle</a
                                    >
                                    <a
                                        href="javascript:void(0);"
                                        class="rounded-[30px] px-4 inline-block bg-[rgba(var(--primary-color-100),0.2)] text-[rgb(var(--primary-color-100))] text-sm font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]"
                                        >Hiking</a
                                    >
                                </span>
                            </div>
                            <h3 class="text-xl mt-3">
                                <a
                                    href="javascript:void(0);"
                                    class="hover:text-[rgb(var(--primary-color-100))]"
                                    >Maximizing Your Wanderlust: How We Enhances
                                    Exploration</a
                                >
                            </h3>
                        </div>
                    </div>
                </div>
            </template>
            <template v-else>
                <div class="" v-if="postsData.length > 0">
                    <div class=""
                    :class="[styles.cardAnimation !== 'none' ? `${styles.cardAnimation}-animation animation-duration-${styles.animationSpeed}` : '', ]"
                    :style="styles.cardAnimation !== 'none' ? {
                        '--animation-delay': `${parseFloat(styles.animationDelay)*2}ms`
                    } : {}"
                    >
                        <figure class="relative blog-thumbnail">
                            <img
                                :src="postsData[0].featured_image"
                                v-if="postsData[0].featured_image"
                                class="rounded-2xl max-h-[411px] w-full object-cover"
                                alt=""
                                srcset=""
                            />
                            <img
                                v-else
                                src="/images/blocks/blog/blog-l-3.jpg"
                                alt="blog fallback-image"
                                class="rounded-2xl"
                            />
                            <div class="absolute top-6 left-6">
                                <div
                                    class="flex items-center flex-wrap gap-2 category-list"
                                >
                                    <a
                                        href="javascript:void(0);"
                                        class="rounded-[30px] text-tc_xs px-4 inline-block bg-[rgba(var(--white-color),0.8)] text-[rgb(var(--text-color-100)) font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]"
                                        v-for="(
                                            category, category_index
                                        ) in postsData[0].post_categories"
                                        :key="category_index"
                                        >{{ category.title }}</a
                                    >
                                </div>
                            </div>
                        </figure>
                        <div class="pt-6 px-6">
                            <h3 class="text-tc_4xl blog-title">
                                <a
                                    href="javascript:void(0);"
                                    class="hover:text-[rgb(var(--primary-color-100))]"
                                    >{{ postsData[0].title }}</a
                                >
                            </h3>

                            <p
                                class="mt-2 blog-description"
                                v-if="postsData[0].short_description"
                            >
                                {{ postsData[0].short_description }}
                            </p>
                        </div>
                    </div>
                </div>
                <div class="space-y-6 sm:space-y-8">
                    <template v-for="(post, index) in postsData" :key="index">
                        <div class="flex items-center"
                        :class="[styles.cardAnimation !== 'none' ? `${styles.cardAnimation}-animation animation-duration-${styles.animationSpeed}` : '', ]"
                        :style="styles.cardAnimation !== 'none' ? {
                            '--animation-delay': `${parseFloat(styles.animationDelay)*(index+2)}ms`
                        } : {}"
                        >
                            <figure
                                class="max-w-[150px] sm:max-w-[202px] h-[135px] rounded-2xl overflow-hidden blog-thumbnail"
                                :class="post.featured_image ? '' : 'w-full  '"
                            >
                                <img
                                    :src="post.featured_image"
                                    class="rounded-2xl object-cover"
                                    alt=""
                                    srcset=""
                                    v-if="post.featured_image"
                                />
                                <img
                                    v-else
                                    :src="`/images/blocks/blog/blog-${index}.jpg`"
                                    alt="blog fallback-image"
                                    class="rounded-2xl"
                                />
                            </figure>
                            <div class="px-6 flex-1">
                                <div
                                    class="inline-flex items-center gap-6"
                                    v-if="post.post_categories.length > 0"
                                >
                                    <div
                                        class="flex items-center flex-wrap gap-2 category-list"
                                    >
                                        <a
                                            href="javascript:void(0);"
                                            class="rounded-[30px] text-tc_xs px-4 inline-block bg-[rgba(var(--primary-color-100),0.2)] text-[rgb(var(--primary-color-100))] font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]"
                                            v-for="(
                                                category, category_index
                                            ) in post.post_categories"
                                            :key="category_index"
                                            >{{ category.title }}</a
                                        >
                                    </div>
                                </div>
                                <h3
                                    class="text-tc_lg"
                                    :class="
                                        post.post_categories.length > 0
                                            ? 'mt-3'
                                            : ''
                                    "
                                >
                                    <a
                                        href="javascript:void(0);"
                                        class="hover:text-[rgb(var(--primary-color-100))] blog-title"
                                        >{{ post.title }}</a
                                    >
                                </h3>
                            </div>
                        </div>
                    </template>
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