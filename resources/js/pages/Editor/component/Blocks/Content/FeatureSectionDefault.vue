<script lang="ts" setup>
import EditorSelection from '../../Selection/EditorSelection.vue';

interface PropsInterface {
    name: string;
    index: string | number;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    name: 'Default Section',
    index: 0
});
</script>
<template>
    <section class="relative group">
        <editor-selection :index="props.index">{{
                props.name
            }}
        </editor-selection>
        <div class="mt-10 md:mt-24">
            <div
                class="container-1320 mx-auto grid md:grid-cols-3 gap-10 md:gap-20"
            >
                <div v-for="i in 3" :key="i" class="text-center">
                    <span class="inline-block">
                        <svg
                            fill="none"
                            height="70"
                            viewBox="0 0 70 70"
                            width="70"
                            xmlns="http://www.w3.org/2000/svg"
                        >
                            <rect
                                fill="#F2F2FF"
                                height="70"
                                rx="16"
                                width="70"
                            />
                            <path
                                d="M28.1337 41.8666L23.8671 39.5332L25.2671 38.1332L28.6004 38.5999L33.8004 33.3999L23.4004 27.7332L25.2671 25.8666L38.0004 29.1332L43.2337 23.9666C43.6115 23.5888 44.0839 23.3999 44.6511 23.3999C45.2182 23.3999 45.6902 23.5888 46.0671 23.9666C46.4448 24.3443 46.6337 24.8168 46.6337 25.3839C46.6337 25.951 46.4448 26.423 46.0671 26.7999L40.8671 31.9999L44.1337 44.7332L42.2671 46.5999L36.6004 36.1999L31.4004 41.3999L31.8671 44.7332L30.4671 46.1332L28.1337 41.8666Z"
                                fill="#878CFF"
                            />
                        </svg>
                    </span>
                    <h2 class="text-3xl mt-4 md:mt-8">Best Price Guarantee</h2>
                    <p class="mt-2">
                        Discover diverse destinations tailored to your interests
                        through our user-friendly platform.
                    </p>
                </div>
            </div>
        </div>
    </section>
</template>
