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
}, { deep: true });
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
        <div class="bg-primary-10 mx-5 rounded-[32px] py-6 md:py-14">
            <div
                class="container-1320 mx-auto flex items-center about-section-alignment gap-10 lg:gap-24"
            >
                <div class="flex-1">
                    <h2
                        class="text-5xl md:[font-size:var(--titleFontSize,40px)] about-title"
                        v-if="props.layout_settings &&
                        props.layout_settings[3] &&
                        props.layout_settings[3].value">
                        {{props.layout_settings[3].value}}
                    </h2>
                    <div class="space-y-6 mt-6 text-base md:[font-size:var(--descriptionFontSize,18px)]">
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
                            <p
                                class=" about-description"
                            >
                                Start your next adventure with Travel Engine –
                                your ultimate travel companion. Let your
                                wanderlust soar! Start exploring today and let
                                unforgettable experiences await!
                            </p>
                        </div>
                    </div>
                    <a
                        :href="
                            props.layout_settings &&
                            props.layout_settings[6] &&
                            props.layout_settings[6].value
                                ? props.layout_settings[6].value
                                :'javascript:void(0);'
                        "
                        v-if="props.layout_settings &&
                        props.layout_settings[5] &&
                        props.layout_settings[5].value"
                        class="inline-block text-tc_sm group rounded mt-10 py-3.5 px-6 section-btn"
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
                                : "Plan Your Trip"
                        }}</a
                    >
                </div>
                <figure class="md:max-w-[561px] flex-1 thumbnail">
                    <img
                        class="max-h-[450px] w-full h-full object-cover rounded-3xl primary"
                        :src="
                            props.layout_settings[0].options['image'].value.path
                        "
                        :alt="
                            props.layout_settings[0].options['image'].value
                                .alt_text
                        "
                        v-if="
                            props.layout_settings &&
                            props.layout_settings[0] &&
                            props.layout_settings[0].options['image'] &&
                            props.layout_settings[0].options['image'].value
                        "
                    />
                 
                    <img v-else
                            src="/images/blocks/about/about-3.jpg"
                            alt="about fallback image"
                            class="rounded-3xl  fallback-img"
                        />
                </figure>
            </div>
        </div>
    </div>
</template>
<style lang="scss" scoped>
.about-section {
    &[alignment="left"] .about-section-alignment {
        @apply flex-col-reverse md:flex-row-reverse;
    }

    &[alignment="right"] .about-section-alignment {
        @apply flex-col-reverse md:flex-row;
    }
}
</style>
