<script setup lang="ts">
interface PropsInterface {
    follow_label: string|null;
}

const props = withDefaults(defineProps<PropsInterface>(), {
    follow_label: 'Follow Us',
});
</script>

<template>
    <div class="space-y-6">
        <label for="" class="text-2xl font-semibold">{{ props.follow_label }}:</label>
        <div class="flex items-center gap-4">
            <figure class="basis-7" >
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