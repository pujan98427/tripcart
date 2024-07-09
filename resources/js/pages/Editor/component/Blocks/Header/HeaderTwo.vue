<script lang="ts" setup>
import { reactive, computed, watch } from "vue";
import SiteTitle from "./components/SiteTitle.vue";
import Contact from "./components/Contact.vue";
import SocialIcon from "./components/SocialIcon.vue";
import HeaderButton from "./components/HeaderButton.vue";
import Navigation from "./components/Navigation.vue";
import StickyHeader from "@/pages/Editor/component/Blocks/Header/components/StickyHeader.vue";


interface PropsInterface {
    name: string;
    index: string | number;
    userBlockId: number;
    layout_settings: Object;
    style_settings: Object;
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
    hex = hex.replace(
        shorthandRegex,
        (m, r, g, b) => r + r + g + g + b + b
    );
    const result = /^#?([a-f\d]{2})([a-f\d]{2})([a-f\d]{2})$/i.exec(hex);
    return result
        ? `${parseInt(result[1], 16)},${parseInt(result[2], 16)}, ${parseInt(result[3], 16)}`
        : null;
};

interface Styles {
    siteTitleFont: string;
    siteTaglineFont: string;
    siteNavigationMenuFont: string;
    siteTitleColor: string;
    siteTaglineColor: string;
    navigationMenuColor: string;
    topBackgroundColor: string;
    topTextColor: string;
    topIconColor: string;
    topSocialColor: string;
    mainBackgroundColor: string;
    mainBackgroundTextColor: string;
    buttonBackgroundColor: string;
    buttonTextColor: string;
}
const styles = reactive<Styles>({
    siteTitleFont:props.style_settings && props.style_settings[0] && props.style_settings[0].options?props.style_settings[0].options['site_title_font'].value+'px':'26px',
    siteTaglineFont: props.style_settings && props.style_settings[0] && props.style_settings[0].options?props.style_settings[0].options['site_tagline_font'].value+'px':'14px',
    siteNavigationMenuFont: props.style_settings && props.style_settings[0] && props.style_settings[0].options?props.style_settings[0].options['navigation_menu_font'].value+'px':'16px',
    siteTitleColor:props.style_settings && props.style_settings[1] && props.style_settings[1].value?hexToRgb(props.style_settings[1].value):"0 ,0 ,0",
    siteTaglineColor: props.style_settings && props.style_settings[2] && props.style_settings[2].value?hexToRgb(props.style_settings[2].value):"0,0,0",
    navigationMenuColor: props.style_settings && props.style_settings[3] && props.style_settings[3].value?hexToRgb(props.style_settings[3].value):"0,0,0",
    topBackgroundColor:props.style_settings && props.style_settings[4] && props.style_settings[4].value?hexToRgb(props.style_settings[4].value):"48, 55, 79",
    topTextColor: props.style_settings && props.style_settings[5] && props.style_settings[5].value?hexToRgb(props.style_settings[5].value):"255,255,255",
    topIconColor:props.style_settings && props.style_settings[6] && props.style_settings[6].value?hexToRgb(props.style_settings[6].value):"42, 133, 255",
    topSocialColor:props.style_settings && props.style_settings[7] && props.style_settings[7].value?hexToRgb(props.style_settings[7].value):"217, 217, 217",
    mainBackgroundColor:props.style_settings && props.style_settings[8] && props.style_settings[8].value?hexToRgb(props.style_settings[8].value):"217, 217, 217",
    mainBackgroundTextColor:props.style_settings && props.style_settings[9] && props.style_settings[9].value?hexToRgb(props.style_settings[9].value):"0,0,0",
    buttonBackgroundColor:props.style_settings && props.style_settings[10] && props.style_settings[10].value?hexToRgb(props.style_settings[10].value):"42, 133, 255",
    buttonTextColor: props.style_settings && props.style_settings[11] && props.style_settings[11].value?hexToRgb(props.style_settings[11].value):"255,255,255",

});

watch( props, () => {
        styles.siteTitleFont = props.style_settings && props.style_settings[0] && props.style_settings[0].options?props.style_settings[0].options['site_title_font'].value+'px':'26px';
        styles.siteTaglineFont= props.style_settings && props.style_settings[0] && props.style_settings[0].options?props.style_settings[0].options['site_tagline_font'].value+'px':'14px';
        styles.siteNavigationMenuFont= props.style_settings && props.style_settings[0] && props.style_settings[0].options?props.style_settings[0].options['navigation_menu_font'].value+'px':'16px';
        styles.siteTitleColor= props.style_settings && props.style_settings[1] && props.style_settings[1].value?hexToRgb(props.style_settings[1].value):hexToRgb(styles.siteTitleColor);
        styles.siteTaglineColor= props.style_settings && props.style_settings[2] && props.style_settings[2].value?hexToRgb(props.style_settings[2].value):hexToRgb(styles.siteTaglineColor);
        styles.navigationMenuColor= props.style_settings && props.style_settings[3] && props.style_settings[3].value?hexToRgb(props.style_settings[3].value):hexToRgb(styles.navigationMenuColor);
        styles.topBackgroundColor= props.style_settings && props.style_settings[4] && props.style_settings[4].value?hexToRgb(props.style_settings[4].value):hexToRgb(styles.topBackgroundColor);
        styles.topTextColor= props.style_settings && props.style_settings[5] && props.style_settings[5].value?hexToRgb(props.style_settings[5].value):hexToRgb(styles.topTextColor);
        styles.topIconColor= props.style_settings && props.style_settings[6] && props.style_settings[6].value?hexToRgb(props.style_settings[6].value):hexToRgb(styles.topIconColor);
        styles.topSocialColor= props.style_settings && props.style_settings[7] && props.style_settings[7].value?hexToRgb(props.style_settings[7].value):hexToRgb(styles.topSocialColor);
        styles.mainBackgroundColor= props.style_settings && props.style_settings[8] && props.style_settings[8].value?hexToRgb(props.style_settings[8].value):hexToRgb(styles.mainBackgroundColor);
        styles.mainBackgroundTextColor= props.style_settings && props.style_settings[9] && props.style_settings[9].value?hexToRgb(props.style_settings[9].value):hexToRgb(styles.mainBackgroundTextColor);
        styles.buttonBackgroundColor= props.style_settings && props.style_settings[10] && props.style_settings[10].value?hexToRgb(props.style_settings[10].value):hexToRgb(styles.buttonBackgroundColor);
        styles.buttonTextColor= props.style_settings && props.style_settings[11] && props.style_settings[11].value?hexToRgb(props.style_settings[11].value):hexToRgb(styles.buttonTextColor);
    });
</script>
<template>
    <component :is="'style'">
        #userBlockLayout-{{index}} {
            --siteTitleFontSize:{{ styles.siteTitleFont }};
            --siteTaglineFontSize:{{styles.siteTaglineFont}};
            --siteNavigationMenuFontSize:{{styles.siteNavigationMenuFont}};
            --siteTitleColor:{{ styles.siteTitleColor }};
            --siteTaglineColor:{{ styles.siteTaglineColor }};
            --navigationMenuColor:{{ styles.navigationMenuColor }};
            --topHeaderBackgroundColor:{{ styles.topBackgroundColor }};
            --headerIconTextColor: {{ styles.topTextColor}};
            --headerIconColor: {{ styles.topIconColor}};
            --headerIconTextColor: {{ styles.topTextColor}};
            --socialIconColor: {{ styles.topSocialColor}};
            --mainHeaderBackgroundColor:{{ styles.mainBackgroundColor }};
            --mainHeaderTextColor:{{ styles.mainBackgroundTextColor }};
            --header-nav-text-color:{{ styles.navigationMenuColor }};
            --headerButtonBackgroundColor:{{ styles.buttonBackgroundColor }};
            --headerButtonTextColor:{{ styles.buttonTextColor }};
        }
        {{ props.style_settings[12]?props.style_settings[12].value:'' }}
    </component>
    <header class="relative site-header">
        <div class="bg-[rgb(var(--topHeaderBackgroundColor))]">
            <div class="container-1320 mx-auto">
                <div
                    class="flex items-center justify-between flex-wrap gap-4 py-5"
                >
                    <!-- logo -->
                    <SiteTitle
                        :centered="false"
                        :site_logo="props.layout_settings && props.layout_settings[0] && props.layout_settings[0].options && props.layout_settings[0].options.image && props.layout_settings[0].options.image.value ?props.layout_settings[0].options.image.value.path:null"
                        :site_logo_width="props.layout_settings && props.layout_settings[1] && props.layout_settings[1].value?props.layout_settings[1].value:null"
                        :site_title="props.layout_settings && props.layout_settings[2] && props.layout_settings[2].value?props.layout_settings[2].value:null"
                        :site_tagline="props.layout_settings && props.layout_settings[3] && props.layout_settings[3].value?props.layout_settings[3].value:null"
                        :show_title="props.layout_settings && props.layout_settings[4] && props.layout_settings[4].value?props.layout_settings[4].value:false"
                        :show_tagline="props.layout_settings && props.layout_settings[5] && props.layout_settings[5].value?props.layout_settings[5].value:false"
                    />
                    <!-- contact & social icon -->
                    <div
                        class="flex items-center [&>*:not(:first-child)]:border-l [&>*:not(:first-child)]:border-[rgb(var(--base-color-30))] [&>*:not(:first-child)]:pl-3 [&>*:not(:first-child)]:ml-3"
                    >
                    <Contact  :email_text="(props.layout_settings && props.layout_settings[9] && props.layout_settings[9].fields)?props.layout_settings[9].fields[0].value:null" :contact_text="(props.layout_settings && props.layout_settings[9] && props.layout_settings[9].fields)?props.layout_settings[9].fields[1].value:null"  />
                    <SocialIcon :social_icons="(props.layout_settings && props.layout_settings[10] && props.layout_settings[10].value)?props.layout_settings[10].value:null" :urls="(props.layout_settings && props.layout_settings[10] && props.layout_settings[10].url)?props.layout_settings[10].url:null"/>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-[rgb(var(--mainHeaderBackgroundColor))]">
            <div class="container-1320 mx-auto">
                <div class="hidden lg:flex lg:items-center lg:justify-between lg:gap-x-8"
                :class="(props.layout_settings && props.layout_settings[11] && props.layout_settings[11].fields && props.layout_settings[11].fields[1] && props.layout_settings[11].fields[1].value)? '':'py-3'"
                >
                    <Navigation
                        :navigation_id="props.layout_settings && props.layout_settings[7] && props.layout_settings[7].menu_id?props.layout_settings[7].menu_id.slug:'default'"
                    />
                    <HeaderButton :button_text="(props.layout_settings && props.layout_settings[11] && props.layout_settings[11].fields)?props.layout_settings[11].fields[0].value:'Departure Calendar'" :button_link="(props.layout_settings && props.layout_settings[11] && props.layout_settings[11].fields)?props.layout_settings[11].fields[1].value:'#'"/>

                </div>
            </div>
        </div>
    </header>
    <StickyHeader v-if="props.layout_settings && props.layout_settings[8] && props.layout_settings[8].value && props.layout_settings[8].value ==true ">
        <div class="flex lg:flex-1" v-if=" (props.layout_settings && props.layout_settings[0] && props.layout_settings[0].options && props.layout_settings[0].options.image && props.layout_settings[0].options.image.value) || (props.layout_settings && props.layout_settings[1] && props.layout_settings[1].value)|| (props.layout_settings && props.layout_settings[2] && props.layout_settings[2].value)">
            <SiteTitle
                :site_logo="props.layout_settings && props.layout_settings[0] && props.layout_settings[0].options && props.layout_settings[0].options.image && props.layout_settings[0].options.image.value ?props.layout_settings[0].options.image.value.path:null"
                :site_logo_width="props.layout_settings && props.layout_settings[1] && props.layout_settings[1].value?props.layout_settings[1].value:null"
                :site_title="props.layout_settings && props.layout_settings[2] && props.layout_settings[2].value?props.layout_settings[2].value:null"
                :site_tagline="props.layout_settings && props.layout_settings[3] && props.layout_settings[3].value?props.layout_settings[3].value:null"
                :show_title="props.layout_settings && props.layout_settings[4] && props.layout_settings[4].value?props.layout_settings[4].value:false"
                :show_tagline="props.layout_settings && props.layout_settings[5] && props.layout_settings[5].value?props.layout_settings[5].value:false"
                 :stickyMenu="true"
            />
        </div>
        <Navigation
            :navigation_id="props.layout_settings && props.layout_settings[7] && props.layout_settings[7].menu_id?props.layout_settings[7].menu_id.slug:'default'"
        />
    </StickyHeader>
</template>
<style scoped>
.has-children:hover > .sub-menu {
    opacity: 1;
    visibility: visible;
}

.desktop-menu ul ul {
    left: 100%;
    right: auto;
    top: 0;
}

.mobile-menu,
.mobile-menu ul {
    list-style: none;
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

.mobile-menu ul {
    margin-left: 15px;
    transition: max-height 0.3s ease-in-out;
}

.mobile-menu ul ul {
    margin-left: 15px;
    transition: max-height 0.3s ease-in-out;
}

.mobile-menu li ul {
    max-height: 0 !important;
    transition: max-height 0.5s ease-in-out;
    animation-iteration-count: infinite;
    animation-direction: alternate;
}

.mobile-menu ul ul ul {
    margin-left: 15px;
    transition: max-height 0.3s ease-out;
}

.mobile-menu .sub-menu.show-list {
    max-height: 500px !important;
    transition: max-height 0.5s ease-in-out;
    animation-iteration-count: infinite;
    animation-direction: alternate;
}
</style>
