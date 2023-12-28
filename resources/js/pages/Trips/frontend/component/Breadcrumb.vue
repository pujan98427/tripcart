<script setup>
import ChevronDownSvg from '@/svgs/ChevronDownSvg.vue';


/**
 * Last item is used as props to support the reactivity when title changes
 */
const props = defineProps({
    items: {
        type: Array,
        required: true,
    },
    lastItem: {
        type: String,
        required: true,
    },
});
</script>

<template>
    <div class="text-base-100 text-sm ">
        <span class="inline-block align-middle">
            <a class="text-base-60 hover:text-primary-100" href="#">
                Home
            </a>
        </span>
    
            <span class="rotate-90 text-base-40 mx-1.5 inline-block">
                 <ChevronDownSvg />
            </span>
            <span class="inline-block text-base-60 align-middle">
                <a
                    class="cursor-pointer hover:text-primary-100"
                >
                Destination
                </a>
            </span>
            <span class="rotate-90 text-base-40 mx-1.5 inline-block">
                 <ChevronDownSvg />
            </span>
            <span class="inline-block text-base-60 align-middle">
                <a
                    class="cursor-pointer hover:text-primary-100"
                >
                Nepal
                </a>
            </span>
      
        <!-- separator -->
        <span class="inline-block rotate-90  text-base-40 mx-1.5 inline-block align-middle">
            <ChevronDownSvg />
        </span>
        <span
            class="inline-block align-middle font-medium text-primary-100 ">
            <span>Everest Base Camp Trek: See the Majestic Mt. Everest</span>
        </span>
    </div>
</template>
