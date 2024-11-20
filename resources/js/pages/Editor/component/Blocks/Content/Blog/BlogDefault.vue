<script lang="ts" setup>
import { onMounted, reactive, ref, watch } from "vue";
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
            class="container-1320 mx-auto flex flex-wrap justify-center gap-5 md:gap-[22px] mt-8 md:mt-14"
        >
            <template v-if="showDummyData">
                <div
                    class="sm:max-w-[calc(50%_-_15px)] lg:max-w-[calc(33.33%_-_15px)]"
                    v-for="(item, index) in 3"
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
                        <h2 class="text-tc_lg mt-4 blog-title">
                            <a
                                href="javascript:void(0)"
                                class="hover:text-[rgb(var(--primary-color-100))]"
                                >Maximizing Your Wanderlust: How We Enhances
                                Exploration</a
                            >
                        </h2>
                        <p class="mt-2 blog-description">
                            Learn how features like destination insights, local
                            recommendations, and interactive maps empower
                            travelers...
                        </p>
                        <a
                            href="javascript:void(0)"
                            class="mt-3 text-tc_sm inline-flex items-center gap-1 font-semibold text-[rgb(var(--primary-color-100))] group blog-btn"
                            v-if="
                                props.layout_settings &&
                                props.layout_settings[4] &&
                                props.layout_settings[4].value
                            "
                        >
                            {{ props.layout_settings[4].value }}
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
                    class="sm:max-w-[calc(50%_-_15px)] lg:max-w-[calc(33.33%_-_15px)]"
                    v-for="(post, index) in postsData"
                    :key="index"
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
                        <h2 class="text-tc_lg mt-4">
                            <a
                                href="javascript:void(0)"
                                class="hover:text-[rgb(var(--primary-color-100))] blog-title"
                                >{{ post.title }}</a
                            >
                        </h2>
                        <p class="mt-2 blog-description">
                            {{ post.short_description }}
                        </p>
                        <a
                            href="javascript:void(0)"
                            class="mt-3 text-tc_sm inline-flex items-center gap-1 font-semibold text-[rgb(var(--primary-color-100))] group blog-btn"
                            v-if="
                                props.layout_settings &&
                                props.layout_settings[4] &&
                                props.layout_settings[4].value
                            "
                        >
                            {{ props.layout_settings[3].value }}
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
                class="inline-block group relative w-full overflow-hidden rounded-lg font-medium transition-all py-3.5 px-6 section-btn"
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
