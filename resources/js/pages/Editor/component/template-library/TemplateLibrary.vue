<script lang="ts" setup>
import { computed, onMounted, ref, watch } from "vue";
import CrossSvg from "@/svgs/CrossSvg.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import SearchField from "@/components/SearchField.vue";
import PlaceHolderBlockSvg from "@/svgs/PlaceholderBlockSvg.vue";
import { useBuilderStore } from "@/store/useBuilderStore.js";
import Button from "@/components/Button.vue";
const selectedOption = ref("library-blocks");
const selectedBlockId = ref(null);
const builderStore = useBuilderStore();
const blockLayouts = computed(() => {
    let layouts = [];
    builderStore.blocks.forEach((block) => {
        if (block.type === builderStore.userBlockType) {
            block.layouts.forEach((layout) => {
                layout.isLoaded = false;

                if (selectedBlockId.value === block.id) {
                    layouts.push(layout);
                } else if (selectedBlockId.value === null) {
                    layouts.push(layout);
                }
            });
        }
    });

    return layouts;
});

function handleTabChange(event) {
    selectedOption.value = event.target.value;
}
function closeModal() {
    selectedBlockId.value = null;
    document.body.style.overflow = "auto";
    builderStore.closePredefineBlock();
}

function setSelectedBlockId(blockId) {
    selectedBlockId.value = blockId;
}

function onImgLoad(index) {
    blockLayouts.value[index].isLoaded = true;
}
</script>
<template>
    <transition
        enter-active-class="transition ease-out duration-100"
        enter-from-class="transform opacity-0 scale-95"
        enter-to-class="transform opacity-100 scale-100"
        leave-active-class="transition ease-in duration-75"
        leave-from-class="transform opacity-100 scale-100"
        leave-to-class="transform opacity-0 scale-95"
    >
        <div
            v-if="builderStore.togglePredefineBlock"
            class="fixed z-[99999] top-0 left-0 bottom-0 right-0"
        >
            <div class="relative z-1 h-full w-full p-16">
                <div
                    class="overlay absolute z-0 top-0 left-0 right-0 bottom-0 bg-base-100 opacity-80 transition-all duration-300 ease-in-out"
                    @click.prevent="closeModal"
                ></div>
                <div
                    class="w-full rounded-2xl relative bg-white small-scroll overflow-y-auto h-full max-h-[calc(100vh_-_80px)] max-w-full"
                >
                    <div class="  ">
                        <!-- header -->
                        <div class="bg-white sticky z-[9999] top-0">
                            <div class="flex items-center justify-between px-6">
                                <div class="text-xl inline-flex gap-2">
                                    <img
                                        :src="'/images/travelLogo.svg'"
                                        alt=""
                                    />
                                    <h3>Template Library</h3>
                                </div>
                                <div class="rounded-lg flex">
                                    <span class="flex-1">
                                        <input
                                            id="library-block"
                                            v-model="selectedOption"
                                            class="hidden peer"
                                            name=""
                                            type="radio"
                                            value="library-blocks"
                                            @change="handleTabChange"
                                        />
                                        <label
                                            class="block gap-2 py-6 cursor-pointer whitespace-nowrap text-sm font-semibold peer-checked:bg-primary-10 border-b-2 border-white peer-checked:border-primary-100 hover:border-primary-100 peer-checked:text-primary-100 hover:text-primary-500 hover:bg-primary-10 transition-all duration-300 w-full text-center ease-in-out px-6"
                                            for="library-block"
                                        >
                                            Blocks
                                        </label>
                                    </span>
                                    <!-- please don't remove this <span class="flex-1">
                                        <input
                                            id="library-pages"
                                            v-model="selectedOption"
                                            class="hidden peer"
                                            name=""
                                            type="radio"
                                            value="library-page"
                                            @change="handleTabChange"
                                        />
                                        <label
                                            class="block gap-2 py-6 cursor-pointer text-sm font-semibold peer-checked:bg-primary-10 border-b-2 border-white peer-checked:border-primary-100 hover:border-primary-100 peer-checked:text-primary-100 hover:text-primary-500 hover:bg-primary-10 transition-all duration-300 w-full text-center ease-in-out px-6"
                                            for="library-pages"
                                        >
                                            Pages
                                        </label>
                                    </span> -->
                                </div>
                                <button
                                    class="admin text-base-90 hover:text-alert-red"
                                    @click.prevent="closeModal"
                                >
                                    <CrossSvg class="w-4 h-4" />
                                </button>
                            </div>
                            <div class="border-b border-base-30"></div>
                        </div>
                        <transition
                            enter-active-class="transition ease-out duration-100"
                            enter-from-class="transform opacity-0 scale-95"
                            enter-to-class="transform opacity-100 scale-100"
                            leave-active-class="transition ease-in duration-75"
                            leave-from-class="transform opacity-100 scale-100"
                            leave-to-class="transform opacity-0 scale-95"
                        >
                            <div
                                v-if="selectedOption === 'library-blocks'"
                                class="h-full flex"
                            >

                                <!-- asidenav -->

                                <div
                                    class="max-w-[250px] xl:max-w-[328px] w-full"
                                >
                                    <div class="p-6 space-y-6 sticky top-20">
                                        <SearchField class="!w-full" />
                                        <ul class="space-y-1">
                                            <li>
                                                <button
                                                    :class="
                                                        selectedBlockId === null
                                                            ? 'bg-primary-100 text-white'
                                                            : ''
                                                    "
                                                    class="admin text-medium w-full text-left px-4 py-2.5 hover:bg-primary-100 hover:text-white rounded-lg"
                                                    @click="
                                                        setSelectedBlockId(null)
                                                    "
                                                >
                                                    All
                                                </button>
                                            </li>
                                            <li
                                                v-for="(
                                                    block, index
                                                ) in builderStore.blocks"
                                                :key="index"
                                            >
                                                <button
                                                    v-if="
                                                        block.type ===
                                                        builderStore.userBlockType
                                                    "
                                                    :class="
                                                        selectedBlockId ===
                                                        block.id
                                                            ? 'bg-primary-100 text-white'
                                                            : ''
                                                    "
                                                    class="admin text-medium font-normal w-full text-left px-4 py-2.5 hover:bg-primary-100 hover:font-medium hover:text-white rounded-lg"
                                                    @click="
                                                        setSelectedBlockId(
                                                            block.id,
                                                        )
                                                    "
                                                >
                                                    {{ block.name }}
                                                </button>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div
                                    class="p-8 border-l border-base-30 min-h-screen w-full"
                                >
                                    <!-- grid grid-cols-3 gap-4 auto-rows-min -->
                                    <div
                                        class="[column-count:3] laptop-md:[column-count:3] [column-gap:16px] [&>*:not(:nth-child(1))]:mt-4"
                                    >
                                    
                                        <div
                                            v-for="(
                                                blockLayout, index
                                            ) in blockLayouts"
                                            :key="index"
                                            class="break-inside-avoid [page-break-inside:avoid] page-break-avoid [counter-increment:brick-counter] shadow-[0px_4px_24px_0px_#1B354B29] rounded-lg overflow-hidden relative group h-fit"
                                        >
                                            <div
                                                class="p-4 text-center mx-auto"
                                            >
                                                <img
                                                    v-show="
                                                        blockLayout.isLoaded
                                                    "
                                                    class="rounded-lg w-full h-full object-cover"
                                                    :src="`/images/blocks/${blockLayout.identifier}.jpg`"
                                                    @load="onImgLoad(index)"
                                                />
                                                
                                                <div class="relative" v-if="!blockLayout.isLoaded">
                                                    <PlaceHolderBlockSvg class="w-full h-full object-cover"/>

                                                    <span class="absolute text-sm font-semibold text-primary-100 top-3 w-full left-0">{{ blockLayout.name }} </span>
                                                </div>
                                            </div>
                                            <div
                                                class="absolute invisible opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:auto group-hover:scale-100 group-hover:translate-y-0 scale-[0.97] translate-y-16 property left-0 bottom-0 z-10 w-full rounded-2xl drop-shadow-1 ring-1 ring-base-20 ring-opacity-5 focus:outline-none transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
                                            >
                                                <div
                                                    class="flex items-center justify-between rounded-b-lg py-2 px-4 relative backdrop-blur bg-white/80"
                                                >
                                                    <div
                                                        class="text-center text-sm font-semibold"
                                                    >
                                                        {{ blockLayout.name }}
                                                    </div>
                                                    <Button
                                                        class="admin py-1.5 px-4 group text-sm flex item-center gap-2"
                                                        @click="
                                                            builderStore.addUserPageBlockLayout(
                                                                blockLayout,
                                                            )
                                                        "
                                                    >
                                                        <span>
                                                            <AddSvg />
                                                        </span>
                                                        Insert
                                                    </Button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </transition>
                        <transition
                            enter-active-class="transition ease-out duration-100"
                            enter-from-class="transform opacity-0 scale-95"
                            enter-to-class="transform opacity-100 scale-100"
                            leave-active-class="transition ease-in duration-75"
                            leave-from-class="transform opacity-100 scale-100"
                            leave-to-class="transform opacity-0 scale-95"
                        >
                            <div
                                v-if="selectedOption === 'library-page'"
                                class="h-full flex"
                            >
                                <!-- asidenav -->
                                <div
                                    class="max-w-[250px] xl:max-w-[328px] w-full"
                                >
                                    <div class="p-6 space-y-6 sticky top-20">
                                        <SearchField class="!w-full " />
                                        <ul class="space-y-1">
                                            <li>
                                                <button
                                                    class="admin text-medium w-full text-left px-4 py-2.5 hover:bg-primary-100 hover:text-white bg-primary-100 text-white rounded-lg"
                                                >
                                                    All
                                                </button>
                                            </li>
                                            <li>
                                                <button
                                                    class="admin text-medium font-normal w-full text-left px-4 py-2.5 hover:bg-primary-100 hover:font-medium hover:text-white rounded-lg"
                                                >
                                                    Header
                                                </button>
                                            </li>
                                            <li>
                                                <button
                                                    class="admin text-medium font-normal w-full text-left px-4 py-2.5 hover:bg-primary-100 hover:font-medium hover:text-white rounded-lg"
                                                >
                                                    Hero
                                                </button>
                                            </li>
                                            <li>
                                                <button
                                                    class="admin text-medium font-normal w-full text-left px-4 py-2.5 hover:bg-primary-100 hover:font-medium hover:text-white rounded-lg"
                                                >
                                                    Featured Services
                                                </button>
                                            </li>
                                            <li>
                                                <button
                                                    class="admin text-medium font-normal w-full text-left px-4 py-2.5 hover:bg-primary-100 hover:font-medium hover:text-white rounded-lg"
                                                >
                                                    Trip Collection
                                                </button>
                                            </li>
                                            <li>
                                                <button
                                                    class="admin text-medium font-normal w-full text-left px-4 py-2.5 hover:bg-primary-100 hover:font-medium hover:text-white rounded-lg"
                                                >
                                                    About
                                                </button>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div
                                    class="p-8 border-l border-base-30 min-h-screen flex-1"
                                >
                                    <div class="grid grid-cols-3 gap-4">
                                        <div
                                            v-for="i in 6"
                                            class="shadow-[0px_4px_24px_0px_#1B354B29] rounded-lg overflow-hidden relative group"
                                        >
                                            <div class="p-4">
                                                <img
                                                    class="rounded-lg"
                                                    src="https://img.freepik.com/free-vector/flat-cms-landing-page-template_23-2148807390.jpg"
                                                />
                                            </div>
                                            <div
                                                class="absolute invisible opacity-0 origin-[50%_0] group-hover:visible group-hover:opacity-100 group-hover:auto group-hover:scale-100 group-hover:translate-y-0 scale-[0.97] translate-y-16 property left-0 bottom-0 z-10 w-full rounded-2xl drop-shadow-1 ring-1 ring-base-20 ring-opacity-5 focus:outline-none transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]"
                                            >
                                                <div
                                                    class="flex items-center justify-between rounded-b-lg py-2 px-4 relative backdrop-blur bg-white/80"
                                                >
                                                    <div
                                                        class="text-center text-sm font-semibold"
                                                    >
                                                        {Page Name}
                                                    </div>
                                                    <Button
                                                        class="admin !py-1.5 px-4 group text-sm flex item-center gap-2"
                                                    >
                                                        <span>
                                                            <AddSvg />
                                                        </span>
                                                        Insert
                                                    </Button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </transition>
                    </div>
                </div>
            </div>
        </div>
    </transition>
</template>
