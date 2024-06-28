<script setup lang="ts">
import Button from '@/components/Button.vue';


</script>

<template>
    <div class=" ">
        <h2 class="text-3xl text-base-90">Clean Up</h2>
        <div
            class="border-t border-base-30 my-6 mx-[calc(50%_-_50vw)] w-screen"
        ></div>
        <form class="space-y-6" @submit.prevent="saveAgencyProfile">
            <div class="flex flex-col md:items-center md:flex-row gap-4">
                <div class="basis-[248px]">
                    <label for="trip" class="text-sm font-semibold text-base-100">Cloudflare Cache</label>
                </div>
                <div class="flex-1">
                   <Button>Purge</Button>
                </div>
            </div>

            <div class="flex md:items-center flex-col md:flex-row gap-4">
                <div class="basis-[248px]">
                    <label for="trip" class="text-sm font-semibold text-base-100">Unused Skills</label>
                </div>
                <div class="flex-1 ">
                    <Button>Clean Up</Button>
                </div>
            </div>
        </form>
    </div>
</template>

<style scoped></style>
