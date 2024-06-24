<script setup lang="ts">
interface PropsInterface {
    recommendation_label: string|null;
    recommendations: Array<Object>;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    recommendation_label: 'Recommended On',
    recommendations: [],
});
</script>
<template>
    <div class="space-y-6">
        <label for="" class="text-2xl font-semibold">{{ props.recommendation_label }}:</label>
        <div class="flex items-center gap-4" v-if="props.recommendations">
            <figure class="basis-[110px]" v-for="(recommendation, recommendationindex) in props.recommendations" :key="recommendationindex">
                <a :href="recommendation[2].value?recommendation[2].value:'#'" target="_blank">
                    <img :src="recommendation[0].value?recommendation[0].value.path:null" :alt="recommendation[1].value">
                </a>
            </figure>
        </div>
        <div class="flex items-center gap-4" v-else>
            <figure class="basis-[110px]">
                <img src="/images/TravelSassLogoPng.png" alt="">
            </figure>
            <figure class="basis-[110px]">
                <img src="/images/TravelSassLogoPng.png" alt="">
            </figure>
            <figure class="basis-[110px]">
                <img src="/images/TravelSassLogoPng.png" alt="">
            </figure>
            <figure class="basis-[110px]">
                <img src="/images/TravelSassLogoPng.png" alt="">
            </figure>
        </div>
    </div>
</template>