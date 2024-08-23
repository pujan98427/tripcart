<script setup lang="ts">


interface PropsInterface {
  
    recommendations: Array<Object>;
        imageSize: string;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    
    recommendations: [],
    imageSize: '',
});
</script>
<template>

        <div class="flex items-center flex-wrap gap-4 recommendations " v-if="props.recommendations">
            <figure :class="props.imageSize" v-for="(recommendation, recommendationindex) in props.recommendations" :key="recommendationindex">
                <a :href="recommendation[2].value?recommendation[2].value:'javascript:void(0);'" :target="recommendation[2].value?'_blank':'_self'">
                    <img :src="recommendation[0].value?recommendation[0].value.path:null" :alt="recommendation[1].value" :title="recommendation[1].value">
                </a>
            </figure>
        </div>
        <div class="flex items-center gap-4" v-else>
            <figure class="basis-[110px]">
                <img src="/images/tripCartLogoPng.png" alt="Recommended On" title="Recommended On">
            </figure>
            <figure class="basis-[110px]">
                <img src="/images/tripCartLogoPng.png" alt="Recommended On" title="Recommended On">
            </figure>
            <figure class="basis-[110px]">
                <img src="/images/tripCartLogoPng.png" alt="Recommended On" title="Recommended On">
            </figure>
            <figure class="basis-[110px]">
                <img src="/images/tripCartLogoPng.png" alt="Recommended On" title="Recommended On">
            </figure>
        </div>

</template>