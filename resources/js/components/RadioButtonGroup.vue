<script setup>
import { ref, onMounted, nextTick, watch } from "vue";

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

// Template refs for measuring
const containerRef = ref(null);
const optionRefs = ref([]);

// Calculated dimensions
const optionWidth = ref(0);
const containerWidth = ref(0);

// Animation state
const isAnimating = ref(false);
const slideDirection = ref(""); // "left" or "right"

const updateValue = (value) => {
    // Determine slide direction
    const currentIndex = props.options.findIndex(option => option.value === props.modelValue);
    const newIndex = props.options.findIndex(option => option.value === value);
    
    if (newIndex > currentIndex) {
        slideDirection.value = "right";
    } else if (newIndex < currentIndex) {
        slideDirection.value = "left";
    }
    
    emit("update:modelValue", value);
    // Trigger bounce animation
    isAnimating.value = true;
    setTimeout(() => {
        isAnimating.value = false;
    }, 300);
};

// Calculate dimensions after component mounts
const calculateDimensions = async () => {
    await nextTick();
    if (containerRef.value && optionRefs.value.length > 0) {
        // Use getBoundingClientRect for more accurate measurements
        const rect = containerRef.value.getBoundingClientRect();
        
        // If the element is hidden (width is 0), try alternative methods
        if (rect.width === 0) {
            // Try using offsetWidth as fallback
            const offsetWidth = containerRef.value.offsetWidth;
            if (offsetWidth > 0) {
                containerWidth.value = offsetWidth;
            } else {
                // If still 0, schedule a retry
                setTimeout(calculateDimensions, 100);
                return;
            }
        } else {
            containerWidth.value = rect.width;
        }
        
        // Calculate option width (no gaps since space-x-1 was removed)
        optionWidth.value = (containerWidth.value - 8) / props.options.length; // Subtract container padding (4px on each side = 8px total)
    }
};

// Calculate the position and width of the sliding indicator
const getSliderStyle = () => {
    // Use hovered index if hovering, otherwise use selected index
    const selectedIndex = props.options.findIndex(option => option.value === props.modelValue);
    if (selectedIndex === -1) return {};
    
    // Calculate position including gaps and container padding
    const left = selectedIndex * optionWidth.value ;
    
    return {
        width: `${optionWidth.value}px`,
        left: `${left}px`,
        transform: "translateX(4px)",
    };
};

// Watch for modelValue changes to trigger animation
watch(() => props.modelValue, (newValue, oldValue) => {
    // Determine slide direction
    const oldIndex = props.options.findIndex(option => option.value === oldValue);
    const newIndex = props.options.findIndex(option => option.value === newValue);
    
    if (newIndex > oldIndex) {
        slideDirection.value = "right";
    } else if (newIndex < oldIndex) {
        slideDirection.value = "left";
    }
    
    isAnimating.value = true;
    setTimeout(() => {
        isAnimating.value = false;
    }, 300);
});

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
    
    // Use Intersection Observer to detect when component becomes visible
    if (typeof IntersectionObserver !== "undefined" && containerRef.value) {
        const intersectionObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    // Component became visible, recalculate dimensions
                    setTimeout(calculateDimensions, 50);
                }
            });
        }, {
            threshold: 0.1
        });
        intersectionObserver.observe(containerRef.value);
    }
    
    // Use Mutation Observer to detect DOM changes (like tab switching)
    if (typeof MutationObserver !== "undefined" && containerRef.value) {
        const mutationObserver = new MutationObserver((mutations) => {
            let shouldRecalculate = false;
            mutations.forEach(mutation => {
                if (mutation.type === "attributes" && 
                    (mutation.attributeName === "style" || mutation.attributeName === "class")) {
                    shouldRecalculate = true;
                }
                if (mutation.type === "childList") {
                    shouldRecalculate = true;
                }
            });
            
            if (shouldRecalculate) {
                setTimeout(calculateDimensions, 100);
            }
        });
        
        // Observe the parent element and its ancestors for changes
        let parent = containerRef.value.parentElement;
        while (parent && parent !== document.body) {
            mutationObserver.observe(parent, {
                attributes: true,
                childList: true,
                subtree: false
            });
            parent = parent.parentElement;
        }
    }
    
    // Initial retry mechanism for hidden elements
    let retryCount = 0;
    const maxRetries = 10;
    const retryInterval = setInterval(() => {
        if (containerWidth.value > 0 || retryCount >= maxRetries) {
            clearInterval(retryInterval);
        } else {
            retryCount++;
            calculateDimensions();
        }
    }, 200);
});

// Recalculate on window resize
if (typeof window !== "undefined") {
    window.addEventListener("resize", calculateDimensions);
}
</script>

<template>
    <fieldset
        ref="containerRef"
        :class="['p-1 rounded flex items-center bg-base-20  relative', props.class]"
        @mouseleave="handleMouseLeave"
    >
        <!-- Sliding background indicator -->
        <div
            class="absolute top-1 bottom-1 bg-white rounded shadow-17 transition-all duration-300 ease-in-out z-0"
            :class="{ 
                'animate-bounce-left': isAnimating && slideDirection === 'left',
                'animate-bounce-right': isAnimating && slideDirection === 'right'
            }"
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
                class="gap-2 py-2 inline-block rounded cursor-pointer text-sm font-medium transition-all duration-300 w-full text-center ease-in-out  relative z-10"
                :class="{
                    'text-primary-100 font-semibold': props.modelValue === option.value,
                    'text-base-100 hover:text-primary-100': props.modelValue !== option.value,
                }"
            >
                {{ option.label }}
            </label>
        </span>
    </fieldset>
</template>

<style scoped>

@keyframes bounce-left {
    0%, 100% {
        transform: translateX(4px) scale(1);
    }
    25% {
        transform: translateX(-2px) scale(1.05);
    }
    50% {
        transform: translateX(-6px) scale(0.95);
    }
    75% {
        transform: translateX(-3px) scale(1.02);
    }
}

@keyframes bounce-right {
    0%, 100% {
        transform: translateX(4px) scale(1);
    }
    25% {
        transform: translateX(10px) scale(1.05);
    }
    50% {
        transform: translateX(14px) scale(0.95);
    }
    75% {
        transform: translateX(11px) scale(1.02);
    }
}

.animate-bounce-left {
    animation: bounce-left 0.4s ease-in-out;
}

.animate-bounce-right {
    animation: bounce-right 0.4s ease-in-out;
}

</style>