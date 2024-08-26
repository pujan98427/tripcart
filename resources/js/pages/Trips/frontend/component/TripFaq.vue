<script setup >
import { ref } from "vue";
import Accordion from "@/components/Accordion.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
const expandFaq = ref(false);
</script>
<template>
    <div class="flex items-center justify-between mb-10">
        <h2 class="text-5xl ">Frequently Asked Questions</h2>
        <div class="lg:flex items-center gap-2 hidden">
            <span class="text-base-70 text-sm font-medium">Expand all</span>
            <SwitchToggle v-model="expandFaq"/>
        </div>
    </div>

    <div
        class="space-y-4">
        <template v-for="items in 3">
            <Accordion class=" relative  " :is-active="expandFaq">
                <template #AccodionTitle>
                    <h3>
                        Is the Everest base camp trek worth it?</h3>
                </template>

                <div class="mt-6 md:pr-8">
                    <div class="space-y-6">
                        <p>Yes! It is worth it to trek to Everest Base Camp. The views are spectacular, particularly in October and November. The base camp is busy with climbers during the expedition period from April to May. If you feel you can do this trek in the winter, there will be fewer other trekkers and climbers, and the views will be clear. However, it will be more challenging and cold!
                        </p>
                    </div>
                </div>
            </Accordion>
            <div class="border-b border-base-20-16 hidden md:block "></div>
        </template>


</div></template>

