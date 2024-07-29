<script setup lang="ts">
interface PropsInterface {
    affiliations: Array<Object>;
        imageSize: string;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    affiliations: [],
    imageSize: '',
});
</script>
<template>
        <div class="flex items-center flex-wrap gap-4 affiliations" v-if="props.affiliations">
            <figure :class="props.imageSize"  v-for="(affiliation, affiliationindex) in props.affiliations" :key="affiliationindex">
                <a class="inline-block" :href="affiliation[2].value?affiliation[2].value:'#'" target="_blank">
                    <img :src="affiliation[0].value?affiliation[0].value.path:null" :alt="affiliation[1].value" :title="affiliation[1].value">
                </a>
            </figure>
        </div>
        <div class="flex items-center gap-4" v-else>
            <figure class="basis-7">
                <img src="/images/travelLogo.svg" alt="Affiliated With" title="Affiliated With">
            </figure>
            <figure class="basis-7">
                <img src="/images/travelLogo.svg" alt="Affiliated With" title="Affiliated With">
            </figure>
            <figure class="basis-7">
                <img src="/images/travelLogo.svg" alt="Affiliated With" title="Affiliated With">
            </figure>
            <figure class="basis-7">
                <img src="/images/travelLogo.svg" alt="Affiliated With" title="Affiliated With">
            </figure>
        </div>

</template>