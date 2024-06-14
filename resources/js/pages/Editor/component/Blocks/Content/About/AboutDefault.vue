<script lang="ts" setup>
import { reactive, watch } from "vue";

interface PropsInterface {
    name: string;
    index: string | number;
    userBlockId: number;
    layout_settings: Object;
    style_settings: Object;
}

interface Styles {
    buttonType: string;
    imageAlignment: string;
    titleFontSize: string;
    descriptionFontSize: string;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    name: "",
    index: 0,
    userBlockId: null,
    layout_settings: null,
    style_settings: null,
});

const styles = reactive<Styles>({
    imageAlignment:
        props.style_settings && props.style_settings[0]
            ? props.style_settings[0].value
            : "left",
    buttonType:
        props.style_settings && props.style_settings[1]
            ? props.style_settings[1].value
            : "ghost",
    titleFontSize:
        props.style_settings && props.style_settings[2].options["title"]
            ? props.style_settings[2].options["title"].value + "px"
            : 40 + "px",
    descriptionFontSize:
        props.style_settings && props.style_settings[2].options["description"]
            ? props.style_settings[2].options["description"].value + "px"
            : 18 + "px",
});

watch(props, () => {
    styles.imageAlignment =
        props.style_settings && props.style_settings[0]
            ? props.style_settings[0].value
            : "left";
    styles.buttonType =
        props.style_settings && props.style_settings[1]
            ? props.style_settings[1].value
            : "ghost";
    styles.titleFontSize =
        props.style_settings && props.style_settings[2].options["title"]
            ? props.style_settings[2].options["title"].value + "px"
            : 40 + "px";
    styles.descriptionFontSize =
        props.style_settings && props.style_settings[2].options["description"]
            ? props.style_settings[2].options["description"].value + "px"
            : 18 + "px";
});
</script>
<template>
    <component :is="'style'">
        #userBlockLayout-{{ index }} .about-section{ --titleFontSize:{{
            styles.titleFontSize
        }}; --descriptionFontSize:{{ styles.descriptionFontSize }}; }
        {{ props.style_settings[3] ? props.style_settings[3].value : "" }}
    </component>
    <div
        class="m-[var(--section-spacing)] relative about-section"
        :alignment="styles.imageAlignment"
    >
        <div
            class="container-1320 mx-auto flex items-center gap-10 md:gap-24 about-alignment"
        >
            <figure class="md:basis-[572px]">
                <img
                    class="md:max-h-[672px] w-full h-full object-cover rounded-3xl"
                    :src="props.layout_settings[0].options['image'].value.path"
                    :alt="
                        props.layout_settings[0].options['image'].value.alt_text
                    "
                    v-if="
                        props.layout_settings &&
                        props.layout_settings[0] &&
                        props.layout_settings[0].options['image'] &&
                        props.layout_settings[0].options['image'].value
                    "
                />
                <div
                    class="bg-[rgba(var(--primary-color-100),0.2)] md:h-[672px] object-cover rounded-3xl"
                    v-else
                ></div>
            </figure>
            <div class="flex-1">
                <h2 class="text-[clamp(28px,5vw,_var(--titleFontSize))]/[1.3]">
                    {{
                        props.layout_settings &&
                        props.layout_settings[3] &&
                        props.layout_settings[3].value
                            ? props.layout_settings[3].value
                            : "Unleashing the Power of Your Wanderlust"
                    }}
                </h2>
                <div
                    class="space-y-6 mt-6 text-base-80 text-[clamp(16px,45.07vw,_var(--descriptionFontSize))]"
                >
                    <p
                        v-if="
                            props.layout_settings &&
                            props.layout_settings[4] &&
                            props.layout_settings[4].value
                        "
                    >
                        {{ props.layout_settings[4].value }}
                    </p>
                    <div v-else>
                        <p>
                            Welcome to Travel Engine, where every journey is an
                            exploration of passion, discovery, and the boundless
                            beauty our world has to offer. Established with the
                            vision of simplifying travel, we are not just a
                            travel agency; we are your ultimate partner in
                            crafting unforgettable experiences.
                        </p>
                        <p>
                            Welcome to Travel Engine, where every journey is an
                            exploration of passion, discovery, and the boundless
                            beauty our world has to offer. Established with the
                            vision of simplifying travel, we are not just a
                            travel agency; we are your ultimate partner in
                            crafting unforgettable experiences.
                        </p>
                    </div>
                </div>
                <a
                    :href="
                        props.layout_settings &&
                        props.layout_settings[6] &&
                        props.layout_settings[6].value
                            ? props.layout_settings[6].value
                            : '#'
                    "
                    class="inline-block group rounded-lg mt-10 py-3.5 px-6"
                    :class="
                        props.style_settings &&
                        props.style_settings[1] &&
                        props.style_settings[1].value &&
                        props.style_settings[1].value == 'filled'
                            ? 'border-2 hover:text-[rgb(var(--primary-color-100))] bg-[rgb(var(--primary-color-100))] hover:bg-transparent text-white border-[rgb(var(--primary-color-100))]'
                            : 'border-2 text-[rgb(var(--primary-color-100))] border-[rgb(var(--primary-color-100))] hover:bg-[rgb(var(--primary-color-100))] hover:text-white hover:border-[rgb(var(--primary-color-100))]'
                    "
                    >{{
                        props.layout_settings &&
                        props.layout_settings[5] &&
                        props.layout_settings[5].value
                            ? props.layout_settings[5].value
                            : "More About Us"
                    }}</a
                >

            </div>
        </div>
    </div>
</template>
<style lang="scss" scoped>
.about-section {
    &[alignment="right"] .about-alignment {
        @apply flex-col-reverse md:flex-row-reverse;
    }

    &[alignment="left"] .about-alignment {
        @apply flex-col-reverse md:flex-row;
    }
}
</style>
