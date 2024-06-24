<script setup lang="ts">
interface PropsInterface {
    affiliation_label: string|null;
    affiliations: Array<Object>;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    affiliation_label: 'Affiliated With',
    affiliations: [],
});
</script>
<template>
    <div class="space-y-6">
        <label for="" class="text-2xl font-semibold">{{ props.affiliation_label }}:</label>
        <div class="flex items-center gap-4" v-if="props.affiliations">
            <figure class="basis-[110px]" v-for="(affiliation, affiliationindex) in props.affiliations" :key="affiliationindex">
                <a :href="affiliation[2].value?affiliation[2].value:'#'" target="_blank">
                    <img :src="affiliation[0].value?affiliation[0].value.path:null" :alt="affiliation[1].value">
                </a>
            </figure>
        </div>
        <div class="flex items-center gap-4" v-else>
            <figure class="basis-7">
                <img src="/images/travelLogo.svg" alt="">
            </figure>
            <figure class="basis-7">
                <img src="/images/travelLogo.svg" alt="">
            </figure>
            <figure class="basis-7">
                <img src="/images/travelLogo.svg" alt="">
            </figure>
            <figure class="basis-7">
                <img src="/images/travelLogo.svg" alt="">
            </figure>
        </div>
    </div>
</template>