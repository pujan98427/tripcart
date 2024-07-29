<script lang="ts" setup>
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

</script>
<template>
    <component :is="'style'">
        {{ props.style_settings[0]?props.style_settings[0].value:'' }}
    </component>
   
    <div class=" footer m-[var(--section-spacing)] top-footer-img" v-if="(props.layout_settings && props.layout_settings[0] && props.layout_settings[0].value==true)"
    >
        <img :src="props.layout_settings && props.layout_settings[1] && props.layout_settings[1].options && props.layout_settings[1].options.image && props.layout_settings[1].options.image.value ?props.layout_settings[1].options.image.value.path:'/images/footer/TopFooterDefault.png'" alt="Travel Image" title="Travel Image">
    </div>
    <div class="m-[var(--section-spacing)]" v-else></div>
</template>
