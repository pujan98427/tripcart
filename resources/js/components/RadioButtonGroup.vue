<script setup>
import { ref, onMounted, nextTick } from "vue";

const props = defineProps({
    modelValue: {
        type: [String, Number],
        required: true
    },
    options: {
        type: Array,
        required: true
    },
    name: {
        type: String,
        required: true
    },
    class: {
        type: String,
        default: ""
    }
});

const emit = defineEmits(["update:modelValue"]);

// Track hover state
const hoveredIndex = ref(-1);

// Template refs for measuring
const containerRef = ref(null);
const optionRefs = ref([]);

// Calculated dimensions
const optionWidth = ref(0);
const containerWidth = ref(0);

const updateValue = (value) => {
    emit("update:modelValue", value);
};

// Calculate dimensions after component mounts
const calculateDimensions = async () => {
    await nextTick();
    if (containerRef.value && optionRefs.value.length > 0) {
        // Use getBoundingClientRect for more accurate measurements
        const rect = containerRef.value.getBoundingClientRect();
        containerWidth.value = rect.width;
        // Calculate option width (accounting for gaps)
        const totalGapWidth = (props.options.length - 1) * 4; // 4px gap between options
        optionWidth.value = (containerWidth.value - totalGapWidth - 5) / props.options.length; // Subtract container padding (4px on each side)
    }
};

// Calculate the position and width of the sliding indicator
const getSliderStyle = () => {
    // Use hovered index if hovering, otherwise use selected index
    const targetIndex = hoveredIndex.value !== -1 ? hoveredIndex.value : 
        props.options.findIndex(option => option.value === props.modelValue);
    
    if (targetIndex === -1 || optionWidth.value === 0) return {};
    
    // Calculate position including gaps and container padding

    const left = targetIndex * optionWidth.value ;
    
    return {
        width: `${optionWidth.value}px`,
        left: `${left}px`,
        transform: "translateX(4px)",
    };
};

const handleMouseEnter = (index) => {
    hoveredIndex.value = index;
};

const handleMouseLeave = () => {
    hoveredIndex.value = -1;
};

// Initialize dimensions on mount
onMounted(() => {
    calculateDimensions();
    
    // Use ResizeObserver for better performance and accuracy
    if (typeof ResizeObserver !== "undefined" && containerRef.value) {
        const resizeObserver = new ResizeObserver(() => {
            calculateDimensions();
        });
        resizeObserver.observe(containerRef.value);
    }
});

// Recalculate on window resize
if (typeof window !== "undefined") {
    window.addEventListener("resize", calculateDimensions);
}
</script>

<template>
    <fieldset
        ref="containerRef"
        :class="['p-1 rounded flex items-center bg-base-20 space-x-1 relative', props.class]"
        @mouseleave="handleMouseLeave"
    >
        <!-- Sliding background indicator -->
        <div
            class="absolute top-1 bottom-1 bg-white rounded shadow-17 transition-all duration-300 ease-in-out z-0"
            :style="getSliderStyle()"
        ></div>
        
        <span 
            v-for="(option, index) in props.options" 
            :key="option.id"
            :ref="el => optionRefs[index] = el"
            class="block flex-1 relative z-10"
            @mouseenter="handleMouseEnter(index)"
        >
            <input
                :id="option.id"
                :name="props.name"
                :value="option.value"
                :checked="props.modelValue === option.value"
                @change="updateValue(option.value)"
                class="hidden peer"
                type="radio"
            />
            <label
                :for="option.id"
                class="gap-2 py-2 inline-block rounded cursor-pointer text-sm font-medium transition-all duration-300 w-full text-center ease-in-out px-4 relative z-10"
                :class="{
                    'text-primary-100 font-semibold': props.modelValue === option.value,
                    'text-gray-600 hover:text-gray-800': props.modelValue !== option.value
                }"
            >
                {{ option.label }}
            </label>
        </span>
    </fieldset>
</template>