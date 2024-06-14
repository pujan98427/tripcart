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
    textAlignment: string;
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
    textAlignment:
        props.style_settings && props.style_settings[0]
            ? props.style_settings[0].value
            : "center",
    titleFontSize:
        props.style_settings && props.style_settings[1].options["title"]
            ? props.style_settings[1].options["title"].value + "px"
            : 40 + "px",
    descriptionFontSize:
        props.style_settings && props.style_settings[1].options["description"]
            ? props.style_settings[1].options["description"].value + "px"
            : 18 + "px",
});

watch(props, () => {
    styles.textAlignment =
        props.style_settings && props.style_settings[0]
            ? props.style_settings[0].value
            : "center";
    styles.titleFontSize =
        props.style_settings && props.style_settings[1].options["title"]
            ? props.style_settings[1].options["title"].value + "px"
            : 40 + "px";
    styles.descriptionFontSize =
        props.style_settings && props.style_settings[1].options["description"]
            ? props.style_settings[1].options["description"].value + "px"
            : 18 + "px";
});
</script>
<template>
    <component :is="'style'">
        #userBlockLayout-{{ index }} .cta{ --titleFontSize:{{
            styles.titleFontSize
        }}; --descriptionFontSize:{{ styles.descriptionFontSize }}; }
        {{ props.style_settings[2] ? props.style_settings[2].value : "" }}
    </component>

    <div
        aria-labelledby="cta-section"
        class="m-[var(--section-spacing)] relative rounded-[32px] cta"
        :alignment="styles.textAlignment"
    >
        <div
            class="relative overflow-hidden rounded-[32px] bg-fixed bg-cover"
            :style="
                props.layout_settings[0].options['image'].value &&
                props.layout_settings[0].options['image'].value.path
                    ? `background-image: url(${props.layout_settings[0].options['image'].value.path});`
                    : 'background-image:url(/images/static/hero_bg.jpg)'
            "
        >
            <div
                class="relative bg-[linear-gradient(90deg,rgba(0,0,0,0.8)_0%,rgba(0,0,0,0)_69.03%)] rounded-[32px]"
            >
                <div class="relative container-1320 mx-auto py-32 text-center">
                    <!-- alignment default class text-left for left align, center align:text-center mx-auto, ml-auto text-right -->
                    <div class="relative max-w-[874px] cta-alignment" style="">
                        <h2
                            class="text-[clamp(28px,5vw,_var(--titleFontSize))]/[1.3] text-[rgb(var(--white-color))]"
                        >
                            {{
                                props.layout_settings &&
                                props.layout_settings[2] &&
                                props.layout_settings[2].value
                                    ? props.layout_settings[2].value
                                    : "Embark on Your Next Adventure: Where Every Journey Begins!"
                            }}
                        </h2>
                        <div
                            class="space-y-6 mt-6 text-[rgb(var(--white-color))] text-lg"
                        >
                            <p
                                class="text-[clamp(16px,45.07vw,_var(--descriptionFontSize))]"
                                v-if="
                                    props.layout_settings &&
                                    props.layout_settings[3] &&
                                    props.layout_settings[3].value
                                "
                            >
                                {{ props.layout_settings[3].value }}
                            </p>
                            <p
                                class="text-[clamp(16px,45.07vw,_var(--descriptionFontSize))]"
                                v-else
                            >
                                Start your next adventure with Travel Engine –
                                your ultimate travel companion. Let your
                                wanderlust soar! Start exploring today and let
                                unforgettable experiences await!
                            </p>
                        </div>
                        <a
                            :href="
                                props.layout_settings &&
                                props.layout_settings[5] &&
                                props.layout_settings[5].value
                                    ? props.layout_settings[5].value
                                    : '#'
                            "
                            class="inline-block rounded-lg mt-8 font-medium transition-all bg-[rgb(var(--white-color))] text-[rgb(var(--base-color-100))] hover:text-[rgb(var(--white-color))] hover:bg-[rgb(var(--primary-color-100))] py-3.5 px-6"
                        >
                            {{
                                props.layout_settings &&
                                props.layout_settings[4] &&
                                props.layout_settings[4].value
                                    ? props.layout_settings[4].value
                                    : "Plan Your Trip"
                            }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
<style lang="scss" scoped>
.cta {
    &[alignment="left"] .cta-alignment {
        @apply text-left;
    }
    &[alignment="center"] .cta-alignment {
        @apply mx-auto text-center;
    }
    &[alignment="right"] .cta-alignment {
        @apply ml-auto text-right;
    }
}
</style>
