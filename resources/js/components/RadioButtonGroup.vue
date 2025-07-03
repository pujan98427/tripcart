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

// Template refs
const containerRef = ref(null);

// Calculated dimensions
const optionWidth = ref(0);
const containerWidth = ref(0);

// Animation state
const isAnimating = ref(false);
const slideDirection = ref("");

const updateValue = (value) => {
    const currentIndex = props.options.findIndex(option => option.value === props.modelValue);
    const newIndex = props.options.findIndex(option => option.value === value);
    
    slideDirection.value = newIndex > currentIndex ? "right" : "left";
    emit("update:modelValue", value);
    
    isAnimating.value = true;
    setTimeout(() => {
        isAnimating.value = false;
    }, 300);
};

const calculateDimensions = async () => {
    await nextTick();
    if (!containerRef.value) return;
    
    const rect = containerRef.value.getBoundingClientRect();
    const width = rect.width || containerRef.value.offsetWidth;
    
    if (width > 0) {
        containerWidth.value = width;
        optionWidth.value = (width - 8) / props.options.length;
    } else {
        // Retry if element is hidden
        setTimeout(calculateDimensions, 100);
    }
};

const getSliderStyle = () => {
    const selectedIndex = props.options.findIndex(option => option.value === props.modelValue);
    if (selectedIndex === -1) return {};
    
    return {
        width: `${optionWidth.value}px`,
        left: `${selectedIndex * optionWidth.value}px`,
        transform: "translateX(4px)",
    };
};

// Watch for modelValue changes
watch(() => props.modelValue, (newValue, oldValue) => {
    const oldIndex = props.options.findIndex(option => option.value === oldValue);
    const newIndex = props.options.findIndex(option => option.value === newValue);
    
    slideDirection.value = newIndex > oldIndex ? "right" : "left";
    isAnimating.value = true;
    setTimeout(() => {
        isAnimating.value = false;
    }, 300);
});

onMounted(() => {
    calculateDimensions();
    
    // ResizeObserver for responsive behavior
    if (typeof ResizeObserver !== "undefined" && containerRef.value) {
        const resizeObserver = new ResizeObserver(calculateDimensions);
        resizeObserver.observe(containerRef.value);
    }
    
    // IntersectionObserver for visibility detection
    if (typeof IntersectionObserver !== "undefined" && containerRef.value) {
        const intersectionObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    setTimeout(calculateDimensions, 50);
                }
            });
        }, { threshold: 0.1 });
        intersectionObserver.observe(containerRef.value);
    }
    
    // MutationObserver for DOM changes
    if (typeof MutationObserver !== "undefined" && containerRef.value) {
        const mutationObserver = new MutationObserver((mutations) => {
            const hasRelevantChanges = mutations.some(mutation => 
                mutation.type === "attributes" && 
                (mutation.attributeName === "style" || mutation.attributeName === "class") ||
                mutation.type === "childList"
            );
            
            if (hasRelevantChanges) {
                setTimeout(calculateDimensions, 100);
            }
        });
        
        // Observe parent elements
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
    
    // Initial retry for hidden elements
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

// Window resize listener
if (typeof window !== "undefined") {
    window.addEventListener("resize", calculateDimensions);
}
</script>

<template>
    <fieldset
        ref="containerRef"
        :class="['p-1 rounded flex items-center bg-base-20 relative', props.class]"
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
            v-for="option in props.options" 
            :key="option.id"
            class="block flex-1 relative z-10"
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
                class="py-2 inline-block rounded cursor-pointer text-sm font-medium transition-all duration-300 w-full text-center ease-in-out relative z-10"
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