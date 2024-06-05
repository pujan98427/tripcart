<script lang="ts" setup>
import { onMounted, reactive, ref, watch } from "vue";
import { getPost } from "@/services/editor";

const showDummyData = ref(true);
const defaultLayoutSettings = ref([
    {
        type: "text",
        name: "title",
        text: "Title",
        value: null,
        classes: "my-2",
    },
    {
        type: "description",
        name: "description",
        text: "Description",
        value: null,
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
        value: null,
        classes: "my-2",
    },
    {
        type: "text",
        name: "button_label",
        text: "Button Label",
        value: null,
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
});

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
    try{
        const response = await getPost({
            layout_settings: props.layout_settings,count:3
        });
        postsData.value = response.data.posts;
    }catch (error) {
        console.log(error);
    }
};
</script>
<template>
    <component :is="'style'">
        {{ props.style_settings[1]?props.style_settings[1].value:'' }}
    </component>
    <div class="m-[var(--section-spacing)] relative">
    <h2 class=" text-center text-6xl ">
        {{
            props.layout_settings &&
            props.layout_settings[0] &&
            props.layout_settings[0].value
                ? props.layout_settings[0].value
                : "Travelling With Our Thoughts"
        }}
    </h2>
    <p class="mt-2 md:mt-4 text-center lg:text-xl font-medium text-[rgb(var(--base-color-60))]">{{
            props.layout_settings &&
            props.layout_settings[1] &&
            props.layout_settings[1].value
                ? props.layout_settings[1].value
                : "Recent Articles"
        }}</p>
    <div class="container-1320 mx-auto grid md:grid-cols-2 lg:grid-cols-3 gap-5 md:gap-[22px] mt-8 md:mt-14">
        <template v-if="showDummyData">
            <div class=" "
            v-for="item in 3" >
                <figure>
                    <div
                        class="rounded-t-lg bg-[rgba(var(--primary-color-20),1)] aspect-video"
                    ></div>
                </figure>
                <div class="px-6 pt-4 pb-8 border border-[rgb(var(--base-color-30))] rounded-b-2xl">
                    <div class=" inline-flex items-center gap-6">
                        <span class="inline-flex items-center gap-2           ">
                            <a href="" class="rounded-[30px] px-4 inline-block bg-primary-20 text-[rgb(var(--primary-color-100))] text-sm font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]">Lifestyle</a>
                            <a href="" class="rounded-[30px] px-4 inline-block bg-primary-20 text-[rgb(var(--primary-color-100))] text-sm font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]">Hiking</a>
                        </span>
                    </div>
                    <h2 class="text-3xl mt-4 "><a href="" class="hover:text-[rgb(var(--primary-color-100))]">Maximizing Your Wanderlust: How We Enhances Exploration</a></h2>
                    <p class="mt-2 text-lg">
                        Learn how features like destination insights, local recommendations, and interactive maps empower travelers...
                    </p>
                    <a href="" class="mt-3 inline-flex items-center gap-1 font-semibold text-[rgb(var(--primary-color-100))] hover:text-primary-90 group">
                        {{
                        props.layout_settings &&
                        props.layout_settings[4] &&
                        props.layout_settings[4].value
                            ? props.layout_settings[4].value
                            : "Read More"
                        }}
                        <span class="inline-block transition-all ease-in-out ml-0 group-hover:ml-1">
                            <svg width="14" height="10" viewBox="0 0 14 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M1.66732 5.06641H12.334M12.334 5.06641L8.33399 9.06641M12.334 5.06641L8.33399 1.06641" stroke="currentcolor" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                        </span>
                    </a>
                </div>
            </div>
        </template>
        <template v-else>
            <div class=" "
            v-for="(post,index) in postsData" :key="index" >
                <figure>
                    <img
                        v-if="post.featured_image"
                        :src="post.featured_image"
                        class="rounded-t-2xl" alt="" srcset="">
                    <div
                        v-else
                        class="rounded-t-lg bg-[rgba(var(--primary-color-20),1)] aspect-video"
                    ></div>
                </figure>
                <div class="px-6 pt-4 pb-8 border border-[rgb(var(--base-color-30))] rounded-b-2xl">
                    <div class=" inline-flex items-center gap-6">
                        <span class="inline-flex items-center gap-2">
                            <a href="" class="rounded-[30px] px-4 inline-block bg-primary-20 text-[rgb(var(--primary-color-100))] text-sm font-medium py-1.5 hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))]"
                                v-for="(category,category_index) in post.post_categories" :key="category_index"
                                >
                                {{ category.title }}
                            </a>
                        </span>
                    </div>
                    <h2 class="text-3xl mt-4 "><a href="" class="hover:text-[rgb(var(--primary-color-100))]">{{ post.title }}</a></h2>
                    <p class="mt-2 text-lg">
                        {{ post.short_description }}
                    </p>
                    <a href="" class="mt-3 inline-flex items-center gap-1 font-semibold text-[rgb(var(--primary-color-100))] hover:text-primary-90 group">
                        {{
                        props.layout_settings &&
                        props.layout_settings[3] &&
                        props.layout_settings[3].value
                            ? props.layout_settings[3].value
                            : "Read More"
                        }}
                        <span class="inline-block transition-all ease-in-out ml-0 group-hover:ml-1">
                            <svg width="14" height="10" viewBox="0 0 14 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M1.66732 5.06641H12.334M12.334 5.06641L8.33399 9.06641M12.334 5.06641L8.33399 1.06641" stroke="currentcolor" stroke-width="1.67" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                        </span>
                    </a>
                </div>
            </div>
        </template>
    </div>
    <div class="mt-8 md:mt-14 text-center max-w-[326px] w-full mx-auto">
        <a
                    class=" inline-block group relative w-full overflow-hidden rounded-lg font-medium transition-all py-3.5 px-6"
                    :class="
                        props.style_settings &&
                        props.style_settings[0] &&
                        props.style_settings[0].value &&
                        props.style_settings[0].value == 'filled'
                            ? 'text-white bg-gradient-custom'
                            : 'border-2 text-[rgb(var(--primary-color-100))] border-[rgb(var(--primary-color-100))] hover:bg-[rgb(var(--primary-color-100))] hover:text-[rgb(var(--white-color))] hover:border-[rgb(var(--primary-color-100))]'
                    "
                    :href="
                        props.layout_settings &&
                        props.layout_settings[5] &&
                        props.layout_settings[5].value
                            ? props.layout_settings[5].value
                            : '#'
                    "
                >
                    {{
                        props.layout_settings &&
                        props.layout_settings[4] &&
                        props.layout_settings[4].value
                            ? props.layout_settings[4].value
                            : "View All Articles"
                    }}
                </a>
    </div>
</div>
</template>
