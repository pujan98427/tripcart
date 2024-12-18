<script lang="ts" setup>
import { onMounted, reactive, ref, watch } from "vue";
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
}

const props = withDefaults(defineProps<PropsInterface>(), {
    name: "Default Section",
    index: 0,
    userBlockId: null,
    layout_settings: null,
    style_settings: null,
});
const postsData = ref([]);
const styles = reactive<Style>({
    buttonType:
        props.style_settings &&
        props.style_settings[0] &&
        props.style_settings[0].value
            ? props.style_settings[0].value
            : "filled",
});

watch(props, () => {
    showDummyData.value = false;
    styles.buttonType =
        props.style_settings &&
        props.style_settings[0] &&
        props.style_settings[0].value
            ? props.style_settings[0].value
            : "filled";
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
        {{ props.style_settings[1] ? props.style_settings[1].value : "" }}
    </component>
    <div class="m-[var(--section-spacing)] relative blog-section">
        <h2
            class="text-center text-tc_5xl section-title max-w-[870px] mx-auto"
            v-if="
                props.layout_settings &&
                props.layout_settings[0] &&
                props.layout_settings[0].value
            "
        >
            {{ props.layout_settings[0].value }}
        </h2>
        <p
            class="mt-2 md:mt-4 text-center lg:text-tc_lg font-medium text-[rgb(var(--base-color-60))] section-description max-w-[870px] mx-auto"
            v-if="
                props.layout_settings &&
                props.layout_settings[1] &&
                props.layout_settings[1].value
            "
        >
            {{ props.layout_settings[1].value }}
        </p>
        <div
            class="container-1320 mx-auto grid md:grid-cols-2 gap-5 md:gap-8 lg:gap-14 mt-8 md:mt-14"
        >
            <template v-if="showDummyData">
                <div class="">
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
                    <div class=" ">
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
                        <div class="flex items-center" v-if="index !== 0">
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
                :class="
                    props.style_settings &&
                    props.style_settings[0] &&
                    props.style_settings[0].value &&
                    props.style_settings[0].value == 'filled'
                        ? 'border-2 hover:text-[rgb(var(--primary-color-100))] bg-[rgb(var(--primary-color-100))] hover:bg-transparent text-white border-[rgb(var(--primary-color-100))]'
                        : 'border-2 text-[rgb(var(--primary-color-100))] border-[rgb(var(--primary-color-100))] hover:bg-[rgb(var(--primary-color-100))] hover:text-white hover:border-[rgb(var(--primary-color-100))]'
                "
                :target="
                    props.layout_settings &&
                    props.layout_settings[5] &&
                    props.layout_settings[5].value
                        ? '_blank'
                        : '_self'
                "
                v-if="
                    props.layout_settings &&
                    props.layout_settings[4] &&
                    props.layout_settings[4].value
                "
                :href="
                    props.layout_settings &&
                    props.layout_settings[5] &&
                    props.layout_settings[5].value
                        ? props.layout_settings[5].value
                        : 'javascript:void(0);'
                "
            >
                {{ props.layout_settings[4].value }}
            </a>
        </div>
    </div>
</template>
