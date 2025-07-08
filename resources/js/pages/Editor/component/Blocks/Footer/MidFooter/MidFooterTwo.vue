<script lang="ts" setup>
import { computed, reactive, watch } from "vue";
import EmailSvg from "@/svgs/EmailSvg.vue";
import PhoneSvg from "@/svgs/PhoneSvg.vue";
import Navigation from "@/pages/Editor/component/Blocks/Footer/MidFooter/Navigation.vue";
import Recommendations from "@/pages/Editor/component/Blocks/Footer/MidFooter/Recommendations.vue";
import Affiliations from "@/pages/Editor/component/Blocks/Footer/MidFooter/Affiliations.vue";
import FollowUs from "@/pages/Editor/component/Blocks/Footer/MidFooter/FollowUs.vue";
import { useBuilderStore } from "@/store/useBuilderStore.js";
const builderStore = useBuilderStore();

interface PropsInterface {
    name: string;
    index: string | number;
    userBlockId: number;
    layout_settings: Object;
    style_settings: Object;
}
interface Styles {
    backgroundColor: string;
    textColor: string;
    socialIconColor: string;
    footerMenuFontSize: string;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    name: "Default Section",
    index: 0,
    userBlockId: null,
    layout_settings: null,
    style_settings: null,
});

//function to convert hex color code to rgb
const hexToRgb = (hex: string) => {
    if (!hex) {
        return null;
    }
    const shorthandRegex = /^#?([a-f\d])([a-f\d])([a-f\d])$/i;
    hex = hex.replace(shorthandRegex, (m, r, g, b) => r + r + g + g + b + b);
    const result = /^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i.exec(hex);
    return result
        ? `${parseInt(result[1], 16)},${parseInt(result[2], 16)}, ${parseInt(result[3], 16)}`
        : null;
};
const shouldApplyGridClass = computed(() => {
    const layoutSettings = props.layout_settings;
    const indicesToCheck = [5, 6, 7, 8];
    let nullCount = 0;

    for (let i of indicesToCheck) {
        if (!layoutSettings[i] || !layoutSettings[i].menu_id) {
            nullCount++;
        }
        if (nullCount >= 2) {
            return false;
        }
    }
    return true;
});
const styles = reactive<Styles>({
    backgroundColor:
        props.style_settings &&
        props.style_settings[0] &&
        props.style_settings[0].value
            ? hexToRgb(props.style_settings[0].value)
            : "rgb(16,31,55)",
    textColor:
        props.style_settings &&
        props.style_settings[1] &&
        props.style_settings[1].value
            ? hexToRgb(props.style_settings[1].value)
            : "rgb(255,255,255)",
    socialIconColor:
        props.style_settings &&
        props.style_settings[2] &&
        props.style_settings[2].value
            ? hexToRgb(props.style_settings[2].value)
            : "rgb(255,255,255)",
    footerMenuFontSize:
        props.style_settings &&
        props.style_settings[3] &&
        props.style_settings[3].options
            ? props.style_settings[3].options["menu"].value + "px"
            : "16px",
});

watch(props, () => {
    styles.footerMenuFontSize =
        props.style_settings &&
        props.style_settings[3] &&
        props.style_settings[3].options
            ? props.style_settings[3].options["menu"].value + "px"
            : "16px";
    styles.backgroundColor =
        props.style_settings &&
        props.style_settings[0] &&
        props.style_settings[0].value
            ? hexToRgb(props.style_settings[0].value)
            : "rgb(16,31,55)";
    styles.socialIconColor =
        props.style_settings &&
        props.style_settings[2] &&
        props.style_settings[2].value
            ? hexToRgb(props.style_settings[2].value)
            : "rgb(255,255,255)";
    styles.textColor =
        props.style_settings &&
        props.style_settings[1] &&
        props.style_settings[1].value
            ? hexToRgb(props.style_settings[1].value)
            : "rgb(255,255,255)";
},{deep:true});
</script>
<template>
    <component :is="'style'">
        #userBlockLayout-{{index}} {
            --socialIconColor: {{ styles.socialIconColor }};
        }
        {{ props.style_settings[4] ? props.style_settings[4].value : "" }}
        .mid-footer{ --footerTextColor: {{ styles.textColor }}; --footerBgColor:
        {{ styles.backgroundColor }}; --logoMaxWidth:
        {{
            props.layout_settings &&
            props.layout_settings[2] &&
            props.layout_settings[2].value
                ? props.layout_settings[2].value
                : "120"
        }}px; --footerMenuFontSize: {{ styles.footerMenuFontSize }}
        }
    </component>
    <div
        class="bg-[rgb(var(--footerBgColor))] text-[rgb(var(--footerTextColor))] mid-footer mid-footer-two relative"
        v-if="(props.layout_settings && props.layout_settings[0] && props.layout_settings[0].value==true && props.layout_settings[1] && props.layout_settings[1].options && props.layout_settings[1].options.image) || 
            (props.layout_settings && props.layout_settings[3] && props.layout_settings[3].value) || 
            props.layout_settings && props.layout_settings[4] && props.layout_settings[4].features && props.layout_settings[4].features.length >0 ||
            props.layout_settings && props.layout_settings[5] && props.layout_settings[5].menu_id ||
            props.layout_settings && props.layout_settings[6] && props.layout_settings[6].menu_id ||
            props.layout_settings && props.layout_settings[7] && props.layout_settings[7].menu_id ||
            props.layout_settings && props.layout_settings[8] && props.layout_settings[8].menu_id ||
            (props.layout_settings && props.layout_settings[11] && props.layout_settings[11].fields && props.layout_settings[11].fields[0] && props.layout_settings[11].fields[0].value) || (props.layout_settings && props.layout_settings[11] && props.layout_settings[11].fields && props.layout_settings[11].fields[1] && props.layout_settings[11].fields[1].features.length)
            ||(props.layout_settings && props.layout_settings[10] && props.layout_settings[10].fields && props.layout_settings[10].fields[0] && props.layout_settings[10].fields[0].value) || (props.layout_settings && props.layout_settings[10] && props.layout_settings[10].fields && props.layout_settings[10].fields[1] && $props.layout_settings[10].fields[1].features.length)
            || (props.layout_settings && props.layout_settings[9] && props.layout_settings[9].fields && props.layout_settings[9].fields[1] && props.layout_settings[9].fields[1].value && props.layout_settings[9].fields[0].value==true) || (builderStore.userBlockLayouts[0].layout_settings && builderStore.userBlockLayouts[0].layout_settings[10] && builderStore.userBlockLayouts[0].layout_settings[10].value.length)"
    >
        <div
            class="py-10 border-y border-white/[0.08]"
            v-if="
                (props.layout_settings &&
                    props.layout_settings[11] &&
                    props.layout_settings[11].fields &&
                    props.layout_settings[11].fields[0] &&
                    props.layout_settings[11].fields[0].value) ||
                (props.layout_settings &&
                    props.layout_settings[11] &&
                    props.layout_settings[11].fields &&
                    props.layout_settings[11].fields[1] &&
                    props.layout_settings[11].fields[1].features.length)
            "
        >
            <div class="container-1320 mx-auto">
                <div class="text-center">
                    <label
                        for=""
                        class="text-tc_xl font-semibold"
                        v-if="
                            props.layout_settings &&
                            props.layout_settings[11] &&
                            props.layout_settings[11].fields &&
                            props.layout_settings[11].fields[0]
                        "
                        >{{
                            props.layout_settings[11].fields[0].value
                                ? props.layout_settings[11].fields[0].value +
                                  ":"
                                : null
                        }}</label
                    >
                    <Recommendations
                        :recommendations="
                            props.layout_settings &&
                            props.layout_settings[11] &&
                            props.layout_settings[11].fields &&
                            props.layout_settings[11].fields[1]
                                ? props.layout_settings[11].fields[1].features
                                : null
                        "
                        :imageSize="'basis-[130px] mt-10'"
                        class="justify-center tablet-md:gap-20 flex-wrap"
                    />
                </div>
            </div>
        </div>

        <div class="container-1320 mx-auto">
            <div
                class="grid gap-7 grid-cols-[repeat(auto-fit,_minmax(225px,_1fr))] py-16"
                :class="
                    shouldApplyGridClass
                        ? 'md:grid-cols-[400px,repeat(auto-fit,_minmax(180px,_1fr))]'
                        : ''
                "
            >
                <!-- column 1 -->
                <div class="space-y-6" v-if=" props.layout_settings &&
                            props.layout_settings[0] &&
                            props.layout_settings[0].value == true || props.layout_settings &&
                            props.layout_settings[4] &&
                            props.layout_settings[4].features &&
                            props.layout_settings[4].features.length > 0 ">
                    <div
                        class=""
                        v-if="
                            props.layout_settings &&
                            props.layout_settings[0] &&
                            props.layout_settings[0].value == true
                        "
                    >
                        <figure class="site-logo">
                            <a
                                class="inline-block no-underline max-w-[var(--logoMaxWidth)]"
                                href="javascript:void(0);"
                                v-if="
                                    props.layout_settings &&
                                    props.layout_settings[1] &&
                                    props.layout_settings[1].options &&
                                    props.layout_settings[1].options.image &&
                                    props.layout_settings[1].options.image.value
                                "
                            >
                                <img
                                    alt=" Logo"
                                    class="mx-auto"
                                    :src="
                                        props.layout_settings &&
                                        props.layout_settings[1] &&
                                        props.layout_settings[1].options &&
                                        props.layout_settings[1].options
                                            .image &&
                                        props.layout_settings[1].options.image
                                            .value
                                            ? props.layout_settings[1].options
                                                  .image.value.path
                                            : null
                                    "
                                />
                            </a>
                            <template v-else>
                                <a
                                    href="javascript:void(0);)"
                                    class="inline-block no-underline max-w-[var(--logoMaxWidth)]"
                                    v-if="
                                        builderStore.userBlockLayouts[0]
                                            .layout_settings &&
                                        builderStore.userBlockLayouts[0]
                                            .layout_settings[0] &&
                                        builderStore.userBlockLayouts[0]
                                            .layout_settings[0].options &&
                                        builderStore.userBlockLayouts[0]
                                            .layout_settings[0].options.image &&
                                        builderStore.userBlockLayouts[0]
                                            .layout_settings[0].options.image
                                            .value
                                    "
                                >
                                    <img
                                        alt=" Logo"
                                        class="mx-auto"
                                        :src="
                                            builderStore.userBlockLayouts[0]
                                                .layout_settings &&
                                            builderStore.userBlockLayouts[0]
                                                .layout_settings[0] &&
                                            builderStore.userBlockLayouts[0]
                                                .layout_settings[0].options &&
                                            builderStore.userBlockLayouts[0]
                                                .layout_settings[0].options
                                                .image &&
                                            builderStore.userBlockLayouts[0]
                                                .layout_settings[0].options
                                                .image.value
                                                ? builderStore
                                                      .userBlockLayouts[0]
                                                      .layout_settings[0]
                                                      .options.image.value.path
                                                : null
                                        "
                                    />
                                </a>
                            </template>
                        </figure>
                        <p
                            class="mt-2 logo-description"
                            v-if="
                                props.layout_settings &&
                                props.layout_settings[3] &&
                                props.layout_settings[3].value
                            "
                        >
                            {{ props.layout_settings[3].value }}
                        </p>
                    </div>

                    <div
                        class="space-y-5"
                        v-if="
                            props.layout_settings &&
                            props.layout_settings[4] &&
                            props.layout_settings[4].features &&
                            props.layout_settings[4].features.length > 0
                        "
                    >
                        <div
                            class="flex items-baseline gap-2 text-tc_sm text-[rgb(var(--footerTextColor))]"
                            v-for="(field, contactindex) in props
                                .layout_settings[4].features"
                            :key="contactindex"
                        >
                            <span
                                class="inline-block align-middle text-[rgb(var(--footerTextColor))] icon"
                            >
                                <i
                                    :class="`fas fa-${field && field[0].value ? field[0].value : 'phone-volume'}`"
                                ></i>
                            </span>
                            <a
                                :href="
                                    field && field[2].value
                                        ? field[2].value
                                        : 'javascript:void(0);'
                                "
                                :target="
                                    field && field[2].value ? '_blank' : '_self'
                                "
                                class="field-title"
                                >{{
                                    field && field[1].value
                                        ? field[1].value
                                        : ""
                                }}</a
                            >
                        </div>
                    </div>
                </div>
                <!-- column 2 -->
                <Navigation
                    v-if="
                        props.layout_settings &&
                        props.layout_settings[5] &&
                        props.layout_settings[5].menu_id
                    "
                    :navigation_id="
                        props.layout_settings &&
                        props.layout_settings[5] &&
                        props.layout_settings[5].menu_id
                            ? props.layout_settings[5].menu_id.slug
                            : 'default'
                    "
                    :navigation_name="
                        props.layout_settings &&
                        props.layout_settings[5] &&
                        props.layout_settings[5].menu_id
                            ? props.layout_settings[5].menu_id.name
                            : 'Default'
                    "
                />
                <Navigation
                    v-if="
                        props.layout_settings &&
                        props.layout_settings[6] &&
                        props.layout_settings[6].menu_id
                    "
                    :navigation_id="
                        props.layout_settings &&
                        props.layout_settings[6] &&
                        props.layout_settings[6].menu_id
                            ? props.layout_settings[6].menu_id.slug
                            : 'default'
                    "
                    :navigation_name="
                        props.layout_settings &&
                        props.layout_settings[6] &&
                        props.layout_settings[6].menu_id
                            ? props.layout_settings[6].menu_id.name
                            : 'Default'
                    "
                />
                <Navigation
                    v-if="
                        props.layout_settings &&
                        props.layout_settings[7] &&
                        props.layout_settings[7].menu_id
                    "
                    :navigation_id="
                        props.layout_settings &&
                        props.layout_settings[7] &&
                        props.layout_settings[7].menu_id
                            ? props.layout_settings[7].menu_id.slug
                            : 'default'
                    "
                    :navigation_name="
                        props.layout_settings &&
                        props.layout_settings[7] &&
                        props.layout_settings[7].menu_id
                            ? props.layout_settings[7].menu_id.name
                            : 'Default'
                    "
                />
                <Navigation
                    v-if="
                        props.layout_settings &&
                        props.layout_settings[8] &&
                        props.layout_settings[8].menu_id
                    "
                    :navigation_id="
                        props.layout_settings &&
                        props.layout_settings[8] &&
                        props.layout_settings[8].menu_id
                            ? props.layout_settings[8].menu_id.slug
                            : 'default'
                    "
                    :navigation_name="
                        props.layout_settings &&
                        props.layout_settings[8] &&
                        props.layout_settings[8].menu_id
                            ? props.layout_settings[8].menu_id.name
                            : 'Default'
                    "
                />
            </div>
        </div>
        <div
            class="py-10 border-t border-white/[0.08] footer-client-section"
            v-if="
                (props.layout_settings &&
                    props.layout_settings[10] &&
                    props.layout_settings[10].fields &&
                    props.layout_settings[10].fields[0] &&
                    props.layout_settings[10].fields[0].value) ||
                (props.layout_settings &&
                    props.layout_settings[10] &&
                    props.layout_settings[10].fields &&
                    props.layout_settings[10].fields[1] &&
                    $props.layout_settings[10].fields[1].features.length) ||
                (props.layout_settings &&
                    props.layout_settings[9] &&
                    props.layout_settings[9].fields &&
                    props.layout_settings[9].fields[1] &&
                    props.layout_settings[9].fields[1].value &&
                    props.layout_settings[9].fields[0].value==true) ||
                (builderStore.userBlockLayouts[0].layout_settings &&
                    builderStore.userBlockLayouts[0].layout_settings[10] &&
                    builderStore.userBlockLayouts[0].layout_settings[10].value
                        .length)
            "
        >
            <div class="container-1320 mx-auto">
                <div
                    class="flex items-center flex-wrap tablet-md:flex-nowrap gap-6"
                >
                    <!-- //recommended -->
                    <div
                        class="flex items-center flex-wrap gap-6 tablet-md:flex-1"
                    >
                        <div
                            for=""
                            class="text-tc_lg shrink-0"
                            v-if="
                                props.layout_settings &&
                                props.layout_settings[10] &&
                                props.layout_settings[10].fields &&
                                props.layout_settings[10].fields[0]
                            "
                        >
                            {{
                                props.layout_settings[10].fields[0].value
                                    ? props.layout_settings[10].fields[0]
                                          .value + ":"
                                    : null
                            }}
                        </div>
                        <Affiliations
                            :affiliations="
                                props.layout_settings &&
                                props.layout_settings[10] &&
                                props.layout_settings[10].fields &&
                                props.layout_settings[10].fields[1]
                                    ? props.layout_settings[10].fields[1]
                                          .features
                                    : null
                            "
                            class="flex-1"
                            :imageSize="'max-w-[110px]'"
                        />
                    </div>
                    <!-- follows: -->
                    <div
                        class="flex items-center flex-wrap tablet-md:flex-nowrap gap-6 tablet-md:justify-end tablet-md:flex-1"
                        v-if="
                            props.layout_settings &&
                            props.layout_settings[9] &&
                            props.layout_settings[9].fields &&
                            props.layout_settings[9].fields[0] &&
                            props.layout_settings[9].fields[0].value == true
                        "
                    >
                        <div
                            for=""
                            class="text-tc_lg shrink-0"
                            v-if="
                                props.layout_settings &&
                                props.layout_settings[9] &&
                                props.layout_settings[9].fields &&
                                props.layout_settings[9].fields[1]
                            "
                        >
                            {{
                                props.layout_settings[9].fields[1].value
                                    ? props.layout_settings[9].fields[1].value +
                                      ":"
                                    : null
                            }}
                        </div>
                        <FollowUs
                            :social_icons="
                                builderStore.userBlockLayouts[0]
                                    .layout_settings &&
                                builderStore.userBlockLayouts[0]
                                    .layout_settings[12] &&
                                builderStore.userBlockLayouts[0]
                                    .layout_settings[12].value
                                    ? builderStore.userBlockLayouts[0]
                                          .layout_settings[12].value
                                    : null
                            "
                            :urls="
                                builderStore.userBlockLayouts[0]
                                    .layout_settings &&
                                builderStore.userBlockLayouts[0]
                                    .layout_settings[12] &&
                                builderStore.userBlockLayouts[0]
                                    .layout_settings[12].url
                                    ? builderStore.userBlockLayouts[0]
                                          .layout_settings[12].url
                                    : null
                            "
                        />
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
