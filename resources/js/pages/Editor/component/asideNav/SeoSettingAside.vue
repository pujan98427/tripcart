<script lang="ts" setup>
import ChevronRightSvg from "@/svgs/ChevronRightSvg.vue";
import { useBuilderStore } from "@/store/useBuilderStore.js";
import RankSvg from "@/svgs/RankSvg.vue";
import Button from "@/components/Button.vue";

const builderStore = useBuilderStore();
const switchSeoSettingsTab = () => {
    builderStore.openSeoSettingTab = !builderStore.openSeoSettingTab;
    builderStore.showGlobalSettingTab = !builderStore.showGlobalSettingTab;
    builderStore.showPageSettingTab = !builderStore.showPageSettingTab;
};

const emits = defineEmits([
    "toggleSeoModal",
]);

const toggleSeoModal = () =>{
    emits("toggleSeoModal");
};
</script>

<template>
  <ul
    v-if="!builderStore.openSeoSettingTab"
    class="space-y-2 border-b border-base-30"
  >
    <li
      class="flex group justify-between text-sm font-medium gap-2 items-center cursor-pointer px-6 py-3.5 bg-base-10 hover:bg-[#F1F1F1]"
      @click="switchSeoSettingsTab"
    >
            <span class="w-5 relative">
                <span class="">
                  <RankSvg />
                </span>
            </span>
      <span class="w-full">SEO Settings</span>
      <span class="text-base-50 w-5">
                <ChevronRightSvg />
            </span>
    </li>
  </ul>
  <ul v-if="builderStore.openSeoSettingTab">
    <li
      class="flex justify-between items-center cursor-pointer text-sm font-medium py-3.5 px-6 bg-base-10 hover:bg-[#F1F1F1]"
      @click="switchSeoSettingsTab"
    >
            <span class="inline-block rotate-180">
                <ChevronRightSvg />
            </span>
      <span
        class="ml-3 pl-3 border-l border-base-30 w-full inline-flex items-center"
      >
                <span class="pr-2">
                    <RankSvg />
                </span>
                SEO Settings</span
      >
    </li>
    <div class="border-b border-base-30"></div>
    <li
      class="py-6 px-6"

    >
      <Button class="px-6 py-3 inline-flex items-center justify-center w-full"  @click="toggleSeoModal">

            <span  >
                <RankSvg />
            </span>

        <span class="pl-2 ">Configure SEO</span>
      </Button>
      <!--            <span class="text-base-50 w-5">-->
      <!--                <ChevronRightSvg />-->
      <!--            </span>-->
    </li>
  </ul>
</template>
